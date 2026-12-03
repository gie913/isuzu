<?php

namespace App\Repositories\Sql;

use App\Models\GeneralData;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection as SupportCollection;

class SqlGeneralDataRepository extends SqlBaseRepository
{
    public function __construct(GeneralData $model)
    {
        parent::__construct($model);
    }

    /**
     * Find record by ID with creator and updater relationships.
     *
     * @return GeneralData|null
     */
    public function find(string|int $id): ?Model
    {
        return $this->model->newQuery()
            ->with(['creator', 'updater'])
            ->where('id', $id)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get active records by group name.
     */
    public function getByGroup(string $group): Collection
    {
        return $this->model->newQuery()
            ->where('group_', $group)
            ->where('is_active', true)
            ->orderBy('sort_number', 'asc')
            ->orderBy('list_data', 'asc')
            ->get();
    }

    /**
     * Get active records grouped by group_ for the specified groups.
     */
    public function getByGroups(array $groups): SupportCollection
    {
        return $this->model->newQuery()
            ->whereIn('group_', $groups)
            ->where('is_active', true)
            ->orderBy('sort_number', 'asc')
            ->orderBy('list_data', 'asc')
            ->get()
            ->groupBy('group_');
    }
}
