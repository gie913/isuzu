<?php

namespace App\Repositories\Sql;

use App\Models\Banner;
use App\Models\Brochure;
use App\Models\Content;
use App\Models\News;
use App\Models\Product;

class SqlDashboardRepository
{
    /**
     * Gather summary counts and engagement metrics for the admin dashboard.
     *
     * @return array<string, int>
     */
    public function getSummaryMetrics(): array
    {
        return [
            'total_products'     => (int) Product::where('is_active', true)->count(),
            'total_brochures'    => (int) Brochure::where('is_active', true)->count(),
            'total_news'         => (int) News::where('is_active', true)->count(),
            'total_contents'     => (int) Content::where('is_active', true)->count(),
            'total_banners'      => (int) Banner::where('is_active', true)->count(),
            'brochure_downloads' => (int) Brochure::where('is_active', true)->sum('total_downloads'),
            'news_views'         => (int) News::where('is_active', true)->sum('total_views'),
            'content_views'      => (int) Content::where('is_active', true)->sum('total_views'),
            'product_views'      => (int) Product::where('is_active', true)->sum('total_views'),
        ];
    }

    /**
     * Get top most-viewed active products.
     */
    public function getMostViewedProducts(int $limit = 5)
    {
        return Product::where('is_active', true)
            ->select('id', 'name', 'slug', 'total_views', 'is_published')
            ->orderByDesc('total_views')
            ->limit($limit)
            ->get();
    }

    /**
     * Get top most-viewed active news.
     */
    public function getMostViewedNews(int $limit = 5)
    {
        return News::where('is_active', true)
            ->select('id', 'title', 'slug', 'total_views', 'is_published')
            ->orderByDesc('total_views')
            ->limit($limit)
            ->get();
    }

    /**
     * Get top most-viewed active contents.
     */
    public function getMostViewedContents(int $limit = 5)
    {
        return Content::where('is_active', true)
            ->select('id', 'title', 'slug', 'total_views', 'is_published')
            ->orderByDesc('total_views')
            ->limit($limit)
            ->get();
    }
}
