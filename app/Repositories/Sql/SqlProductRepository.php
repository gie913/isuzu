<?php

namespace App\Repositories\Sql;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class SqlProductRepository extends SqlBaseRepository
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    /**
     * Get all active products with joined general data and product applications for client-side datatable.
     *
     * @return Collection
     */
    public function all(): Collection
    {
        return $this->model->newQuery()
            ->from('m_product as product')
            ->leftJoin('m_general_data as product_type', function ($join) {
                $join->on('product.product_type', '=', 'product_type.id')
                    ->where('product_type.group_', '=', 'product_type');
            })
            ->leftJoin('m_general_data as product_category', function ($join) {
                $join->on('product.product_category', '=', 'product_category.id')
                    ->where('product_category.group_', '=', 'product_category');
            })
            ->leftJoin('m_general_data as product_load_capacity', function ($join) {
                $join->on('product.load_capacity_id', '=', 'product_load_capacity.id')
                    ->where('product_load_capacity.group_', '=', 'load_capacity');
            })
            ->leftJoin('m_general_data as product_wheel_configuration', function ($join) {
                $join->on('product.wheel_configuration_id', '=', 'product_wheel_configuration.id')
                    ->where('product_wheel_configuration.group_', '=', 'wheel_configuration');
            })
            ->leftJoin('m_general_data as product_wheelbase', function ($join) {
                $join->on('product.wheelbase_id', '=', 'product_wheelbase.id')
                    ->where('product_wheelbase.group_', '=', 'wheelbase');
            })
            ->leftJoin('m_general_data as product_horse_power', function ($join) {
                $join->on('product.horse_power_id', '=', 'product_horse_power.id')
                    ->where('product_horse_power.group_', '=', 'horse_power');
            })
            ->where('product.is_active', 1)
            ->select([
                'product.id',
                'product.name',
                'product.tag',
                'product.price',
                'product.slug',
                'product.production_year',
                'product.image1_src',
                'product.is_published',
                'product_type.list_data as product_type_name',
                'product_category.list_data as product_category_name',
                'product_load_capacity.list_data as product_load_name',
                'product_wheel_configuration.list_data as product_wheel_configuration_name',
                'product_wheelbase.list_data as product_wheelbase_name',
                'product_horse_power.list_data as product_horse_power_name',
                DB::raw('(select group_concat(product_application_name) from t_product_application tpa where tpa.m_product_id = product.id) as product_applications'),
                'product.published_at',
            ])
            ->get();
    }

    /**
     * Find record by ID with creator and updater relationships.
     *
     * @param string|int $id
     * @return Product|null
     */
    public function find(string|int $id): ?\Illuminate\Database\Eloquent\Model
    {
        return $this->model->newQuery()
            ->with(['creator', 'updater', 'productApplications'])
            ->where('id', $id)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get active and published products with relations.
     */
    public function findPublishedActive(?int $limit = null)
    {
        $query = $this->model->newQuery()
            ->with(['productTypeRelation', 'productCategoryRelation', 'productApplications'])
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
     * Find an active and published product by slug.
     */
    public function findPublishedBySlug(string $slug): ?\Illuminate\Database\Eloquent\Model
    {
        return $this->model->newQuery()
            ->with([
                'productTypeRelation',
                'productCategoryRelation',
                'wheelConfigurationRelation',
                'loadCapacityRelation',
                'wheelbaseRelation',
                'horsePowerRelation',
                'seatingCapacityRelation',
                'tagRelation',
                'productApplications',
            ])
            ->where('is_active', true)
            ->where('is_published', true)
            ->where('slug', $slug)
            ->first();
    }

    /**
     * Increment total_views for a product record.
     */
    public function incrementViews(string $id): void
    {
        $this->model->newQuery()
            ->where('id', $id)
            ->increment('total_views');
    }
}