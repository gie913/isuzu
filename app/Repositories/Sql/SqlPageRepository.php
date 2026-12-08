<?php

namespace App\Repositories\Sql;

use App\Models\Page;

class SqlPageRepository extends SqlBaseRepository
{
    public function __construct(Page $model)
    {
        parent::__construct($model);
    }

    /**
     * Find record by ID with creator and updater relationships.
     *
     * @param string|int $id
     * @return Page|null
     */
    public function find(string|int $id): ?\Illuminate\Database\Eloquent\Model
    {
        return $this->model->newQuery()
            ->with(['creator', 'updater', 'pageContents.content.details'])
            ->where('id', $id)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Fetch active and published page slugs and resource classes for dynamic routing.
     *
     * @return array<int, array{slug: string, resource_class: ?string}>
     */
    public function findPublishedRoutePages(): array
    {
        return $this->model->newQuery()
            ->select('slug', 'resource_class')
            ->where('is_active', 1)
            ->where('is_published', 1)
            ->whereNotNull('slug')
            ->where('slug', '!=', '')
            ->get()
            ->map(fn ($page) => [
                'slug'           => (string) $page->slug,
                'resource_class' => $page->resource_class !== null ? (string) $page->resource_class : null,
            ])
            ->all();
    }

    /**
     * Find an active & published page by slug, eager-loading assigned contents and details.
     */
    public function findPublishedBySlug(string $slug): ?\Illuminate\Database\Eloquent\Model
    {
        $normalized = trim($slug);
        $alt = $normalized === '/' ? 'home' : ltrim($normalized, '/');

        return $this->model->newQuery()
            ->with(['pageContents.content.details'])
            ->where('is_active', true)
            ->where('is_published', true)
            ->where(function ($q) use ($normalized, $alt) {
                $q->where('slug', $normalized)
                    ->orWhere('slug', $alt)
                    ->orWhere('slug', '/' . ltrim($alt, '/'));
            })
            ->first();
    }
}