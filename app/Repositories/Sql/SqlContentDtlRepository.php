<?php

namespace App\Repositories\Sql;

use App\Models\ContentDtl;

class SqlContentDtlRepository extends SqlBaseRepository
{
    public function __construct(ContentDtl $model)
    {
        parent::__construct($model);
    }

    /**
     * Find record by ID with creator and updater relationships.
     *
     * @param string|int $id
     * @return ContentDtl|null
     */
    public function find(string|int $id): ?\Illuminate\Database\Eloquent\Model
    {
        return $this->model->newQuery()
            ->with(['creator', 'updater', 'content'])
            ->where('id', $id)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Find all active details for a given content ID, ordered by sort_number.
     *
     * @param string $contentId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function findByContentId(string $contentId)
    {
        return $this->model->newQuery()
            ->with(['creator', 'updater'])
            ->where('t_content_id', $contentId)
            ->where('is_active', true)
            ->orderBy('sort_number', 'asc')
            ->get();
    }
}