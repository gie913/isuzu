<?php

namespace App\Repositories\Sql;

use App\Models\Brochure;

class SqlBrochureRepository extends SqlBaseRepository
{
    public function __construct(Brochure $model)
    {
        parent::__construct($model);
    }

    /**
     * Find record by ID with creator and updater relationships.
     *
     * @param string|int $id
     * @return Brochure|null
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
     * Get active and published brochures ordered by latest brochure_date / created_at.
     */
    public function findPublishedActive()
    {
        return $this->model->newQuery()
            ->where('is_active', true)
            ->where('is_published', true)
            ->orderByDesc('brochure_date')
            ->orderByDesc('created_at')
            ->get();
    }
}