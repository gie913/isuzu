<?php

namespace App\Repositories\Sql;

use App\Models\Menu;

class SqlMenuRepository extends SqlBaseRepository
{
    public function __construct(Menu $model)
    {
        parent::__construct($model);
    }

    /**
     * Find record by ID with creator and updater relationships.
     *
     * @param string|int $id
     * @return Menu|null
     */
    public function find(string|int $id): ?\Illuminate\Database\Eloquent\Model
    {
        return $this->model->newQuery()
            ->with(['creator', 'updater', 'parent'])
            ->where('id', $id)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get all active menus ordered by sort_number asc.
     */
    public function findAllOrdered()
    {
        return $this->model->newQuery()
            ->where('is_active', true)
            ->orderBy('sort_number', 'asc')
            ->orderBy('name', 'asc')
            ->get();
    }

    /**
     * Get active menus eligible to be a parent (submenu_level < 2), optionally excluding an ID.
     */
    public function findEligibleParents(?string $excludeId = null)
    {
        $query = $this->model->newQuery()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('submenu_level')
                    ->orWhere('submenu_level', '<', 2);
            })
            ->orderBy('category', 'asc')
            ->orderBy('submenu_level', 'asc')
            ->orderBy('sort_number', 'asc')
            ->orderBy('name', 'asc');

        if (!empty($excludeId)) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->get();
    }
}