<?php

namespace App\Repositories\Sql;

use App\Models\Content;

class SqlContentRepository extends SqlBaseRepository
{
    public function __construct(Content $model)
    {
        parent::__construct($model);
    }

    /**
     * Find record by ID with creator and updater relationships.
     *
     * @param string|int $id
     * @return Content|null
     */
    public function find(string|int $id): ?\Illuminate\Database\Eloquent\Model
    {
        return $this->model->newQuery()
            ->with(['creator', 'updater', 'details' => function ($query) {
                $query->where('is_active', true)->orderBy('sort_number', 'asc');
            }])
            ->where('id', $id)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get all active and published contents ordered by title.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findPublishedActive()
    {
        return $this->model->newQuery()
            ->where('is_active', true)
            ->where('is_published', true)
            ->orderBy('title', 'asc')
            ->get();
    }
}