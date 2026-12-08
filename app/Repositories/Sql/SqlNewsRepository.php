<?php

namespace App\Repositories\Sql;

use App\Models\News;

class SqlNewsRepository extends SqlBaseRepository
{
    public function __construct(News $model)
    {
        parent::__construct($model);
    }

    /**
     * Find record by ID with creator and updater relationships.
     *
     * @param string|int $id
     * @return News|null
     */
    public function find(string|int $id): ?\Illuminate\Database\Eloquent\Model
    {
        return $this->model->newQuery()
            ->with(['creator', 'updater'])
            ->where('id', $id)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get active and published news ordered by latest published_at / created_at.
     */
    public function findPublishedActive(?int $limit = null)
    {
        $query = $this->model->newQuery()
            ->where('is_active', true)
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->orderByDesc('created_at');

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * Find an active and published news item by slug.
     */
    public function findPublishedBySlug(string $slug): ?\Illuminate\Database\Eloquent\Model
    {
        return $this->model->newQuery()
            ->where('is_active', true)
            ->where('is_published', true)
            ->where('slug', $slug)
            ->first();
    }

    /**
     * Increment total_views for a news record.
     */
    public function incrementViews(string $id): void
    {
        $this->model->newQuery()
            ->where('id', $id)
            ->increment('total_views');
    }
}