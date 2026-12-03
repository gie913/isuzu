<?php

namespace App\Repositories\Sql;

use App\Models\ProductApplication;
use Illuminate\Database\Eloquent\Collection;

class SqlProductApplicationRepository extends SqlBaseRepository
{
    public function __construct(ProductApplication $model)
    {
        parent::__construct($model);
    }

    /**
     * Get all active records with product and general data relations.
     *
     * @return Collection
     */
    public function all(): Collection
    {
        return $this->model->newQuery()
            ->with([
                'product.productTypeRelation',
                'product.productCategoryRelation',
                'product.wheelConfigurationRelation',
                'product.loadCapacityRelation',
                'product.wheelbaseRelation',
                'product.horsePowerRelation',
                'product.seatingCapacityRelation',
                'product.tagRelation',
            ])
            ->where('is_active', true)
            ->get();
    }

    /**
     * Find record by ID with creator, updater, and product relationships.
     *
     * @param string|int $id
     * @return ProductApplication|null
     */
    public function find(string|int $id): ?\Illuminate\Database\Eloquent\Model
    {
        return $this->model->newQuery()
            ->with([
                'creator',
                'updater',
                'product.productTypeRelation',
                'product.productCategoryRelation',
                'product.wheelConfigurationRelation',
                'product.loadCapacityRelation',
                'product.wheelbaseRelation',
                'product.horsePowerRelation',
                'product.seatingCapacityRelation',
                'product.tagRelation',
            ])
            ->where('id', $id)
            ->where('is_active', true)
            ->first();
    }
}