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
}