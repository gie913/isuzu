<?php

namespace App\Http\Middleware;

use App\Models\THttpLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class HttpLogMiddleware
{
    /**
     * Route patterns excluded from HTTP logging.
     *
     * @var array<int, string>
     */
    protected array $except = [
        'up',
        'favicon.ico',
        'assets/*',
        'plugins/*',
        'storage/*',
    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if ($this->excludedRoutes($request)) {
                $user = Auth::user();
                $data = new THttpLog();
                $data->id = time() . mt_rand(1000, 9999);
                $data->header = json_encode($request->header());
                $data->body = json_encode($request->getContent());
                $file = $request->file();
                if (!empty($file)) {
                    $data->file = json_encode($file);
                } else {
                    $data->file = null;
                }
                $data->user_id = ($user !== null) ? $user->id : null;
                $data->method = $request->method();
                $data->ip = $request->getClientIp() ?? '';
                $data->full_url = $request->fullUrl();
                $data->path = $request->path();
                $data->path_index = substr($request->path(), 0, 255);
                $data->title = $this->resolveTitle($request, $response);
                $data->domain = $request->root();
                $data->created_at = date('Y-m-d H:i:s');
                $data->save();
            }
        } catch (\Throwable $e) {
            Log::warning('HttpLogMiddleware failed to persist log', [
                'error' => $e->getMessage(),
                'path'  => $request->path(),
            ]);
        }

        return $response;
    }

    /**
     * Return true if the request should be logged (not in excluded routes).
     */
    protected function excludedRoutes(Request $request): bool
    {
        foreach ($this->except as $pattern) {
            if ($request->is($pattern)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Resolve a human-readable title from the HTML response <title>, route name, or method + path.
     */
    protected function resolveTitle(Request $request, Response $response): string
    {
        $contentType = (string) $response->headers->get('Content-Type', '');
        if (str_contains($contentType, 'text/html')) {
            $content = $response->getContent();
            if (is_string($content) && preg_match('/<title[^>]*>(.*?)<\/title>/is', $content, $matches)) {
                $htmlTitle = trim(html_entity_decode(strip_tags($matches[1]), ENT_QUOTES, 'UTF-8'));
                if ($htmlTitle !== '') {
                    return $htmlTitle;
                }
            }
        }

        $routeName = $request->route()?->getName();
        if (!empty($routeName)) {
            return $routeName;
        }

        return trim($request->method() . ' /' . ltrim($request->path(), '/'));
    }
}
