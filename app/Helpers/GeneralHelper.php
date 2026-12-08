<?php

namespace App\Helpers;

use App\Repositories\Sql\SqlPageRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class GeneralHelper
{
    public const DYNAMIC_ROUTES_CACHE_KEY = 'dynamic_web_routes_t_page';
    /**
     * Generate standard reference code.
     *
     * @param string $prefix
     * @return string
     */
    public static function generateReference(string $prefix = 'REF'): string
    {
        return sprintf('%s-%s-%s', strtoupper($prefix), date('Ymd'), strtoupper(Str::random(6)));
    }

    /**
     * Format date to standard app format.
     *
     * @param mixed $date
     * @param string $format
     * @return string
     */
    public static function formatDate(mixed $date, string $format = 'Y-m-d H:i:s'): string
    {
        if (empty($date)) {
            return '-';
        }

        return Carbon::parse($date)->format($format);
    }

    /**
     * Load resolved dynamic web routes from cache (backed by t_page via SqlPageRepository).
     * Splits resource_class on '@' into [controller, method] when present.
     *
     * @return array<int, array{uri: string, controller: string, method: string, name: string, is_root_or_home: bool}>
     */
    public static function getDynamicWebRoutes(): array
    {
        try {
            return Cache::rememberForever(self::DYNAMIC_ROUTES_CACHE_KEY, function (): array {
                $pages = app(SqlPageRepository::class)->findPublishedRoutePages();
                $routes = [];

                foreach ($pages as $page) {
                    $rawSlug = trim((string) ($page['slug'] ?? ''));
                    $slug = ltrim($rawSlug, '/');
                    if ($rawSlug === '') {
                        continue;
                    }

                    $isRootOrHome = ($rawSlug === '/' || strtolower($slug) === 'home');
                    $uri = $rawSlug === '/' ? '/' : "/{$slug}";
                    $routeName = $rawSlug === '/' ? 'home' : Str::slug($slug, '.');
                    $resourceClass = trim((string) ($page['resource_class'] ?? ''));

                    if ($resourceClass !== '' && str_contains($resourceClass, '@')) {
                        [$controller, $method] = explode('@', $resourceClass, 2);
                        $controller = trim($controller);
                        $controller = str_contains($controller, '\\')
                            ? ltrim($controller, '\\')
                            : 'App\\Http\\Controllers\\Web\\' . $controller;
                        $method = trim($method) ?: 'index';
                    } elseif ($resourceClass !== '') {
                        $controller = str_contains($resourceClass, '\\')
                            ? ltrim($resourceClass, '\\')
                            : 'App\\Http\\Controllers\\Web\\' . $resourceClass;
                        $method = 'index';
                    } else {
                        $controller = 'App\\Http\\Controllers\\Web\\PageController';
                        $method = 'index';
                    }

                    $routes[] = [
                        'uri'             => $uri,
                        'controller'      => $controller,
                        'method'          => $method,
                        'name'            => $routeName,
                        'is_root_or_home' => $isRootOrHome,
                    ];
                }

                return $routes;
            });
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Clear and warm the cached dynamic web routes (called when t_page changes).
     * Does not rewrite routes/dynamic_web_route.php so Git stays clean.
     *
     * @return void
     */
    public static function generateDynamicWebRoutes(): void
    {
        Cache::forget(self::DYNAMIC_ROUTES_CACHE_KEY);
        self::getDynamicWebRoutes();
    }
}
