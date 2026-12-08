<?php

namespace App\Repositories\Sql;

use App\Models\Banner;

class SqlBannerRepository extends SqlBaseRepository
{
    public function __construct(Banner $model)
    {
        parent::__construct($model);
    }

    /**
     * Find record by ID with creator and updater relationships.
     *
     * @param string|int $id
     * @return Banner|null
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
     * Get active and published banners ordered by latest created_at.
     */
    public function findPublishedActive()
    {
        return $this->model->newQuery()
            ->where('is_active', true)
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->get();
    }
}