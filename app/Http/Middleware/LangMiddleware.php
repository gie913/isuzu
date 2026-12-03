<?php

namespace App\Http\Middleware;

use App\Services\BaseSetupService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class LangMiddleware
{
    /**
     * Get available language keys dynamically from lang/ directory (matching lang/{key}/general.php).
     *
     * @return array
     */
    public function getSupportedLocales(): array
    {
        $langPath = lang_path();
        if (!is_dir($langPath)) {
            return ['en', 'id'];
        }

        $locales = [];
        $items = glob($langPath . '/*');
        foreach ($items as $item) {
            if (is_dir($item)) {
                $key = basename($item);
                // Locale is supported if lang/{key}/general.php or directory exists
                if (file_exists($item . '/general.php') || file_exists($item . '/label.php')) {
                    $locales[] = $key;
                }
            }
        }

        return !empty($locales) ? array_values(array_unique($locales)) : ['en', 'id'];
    }

    /**
     * Resolve default language from m_base_setup.default_lang with fallback to config.
     *
     * @return string
     */
    public function resolveDefaultLanguage(): string
    {
        try {
            if (Schema::hasTable('m_base_setup')) {
                $baseSetupService = app(BaseSetupService::class);
                $defaultLang = $baseSetupService->getDefaultLanguage();
                if (!empty($defaultLang)) {
                    return $defaultLang;
                }
            }
        } catch (\Throwable $e) {
            // Fallback gracefully during migrations, setup, or DB disconnect
        }

        return config('app.locale', 'en');
    }

    /**
     * Handle an incoming request.
     * Sets default localization from m_base_setup.default_lang.
     * When switched via ?lang= or session, adjusts to the language key in "lang/{key}".
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = $this->getSupportedLocales();
        $defaultLang = $this->resolveDefaultLanguage();

        // Ensure default language is a valid supported locale or fallback to first available
        if (!in_array($defaultLang, $supportedLocales, true)) {
            $defaultLang = in_array('en', $supportedLocales, true) ? 'en' : ($supportedLocales[0] ?? 'en');
        }

        $activeLocale = $defaultLang;

        if ($request->has('lang')) {
            $lang = (string) $request->query('lang');
            if (in_array($lang, $supportedLocales, true)) {
                if ($request->hasSession()) {
                    $request->session()->put('locale', $lang);
                }
                $activeLocale = $lang;
            }
        } elseif ($request->hasSession() && $request->session()->has('locale')) {
            $lang = (string) $request->session()->get('locale');
            if (in_array($lang, $supportedLocales, true)) {
                $activeLocale = $lang;
            }
        }

        App::setLocale($activeLocale);

        return $next($request);
    }
}

