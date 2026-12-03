<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'm_product';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'id',
        'slug',
        'meta_description',
        'name',
        'product_type',
        'product_category',
        'product_type_id',
        'product_category_id',
        'm_product_type_id',
        'm_product_category_id',
        'wheel_configuration_id',
        'load_capacity_id',
        'wheelbase_id',
        'horse_power_id',
        'seating_capacity_id',
        'production_year',
        'price',
        'description',
        'image1_src',
        'image2_src',
        'image3_src',
        'image4_src',
        'image5_src',
        'file',
        'tag',
        'is_published',
        'published_at',
        'published_by',
        'published_by_name',
        'show_as_banner',
        'total_views',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * User who created the record.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * User who last updated the record.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }

    // Accessors and Mutators for compatibility between m_product_type_id / product_type_id / product_type
    public function setProductTypeIdAttribute($value): void
    {
        $this->attributes['product_type'] = $value;
        unset($this->attributes['product_type_id']);
    }

    public function getProductTypeIdAttribute(): ?string
    {
        return $this->attributes['product_type'] ?? null;
    }

    public function setMProductTypeIdAttribute($value): void
    {
        $this->attributes['product_type'] = $value;
        unset($this->attributes['m_product_type_id']);
    }

    public function getMProductTypeIdAttribute(): ?string
    {
        return $this->attributes['product_type'] ?? null;
    }

    // Accessors and Mutators for compatibility between product_category_id / m_product_category_id / product_category
    public function setProductCategoryIdAttribute($value): void
    {
        $this->attributes['product_category'] = $value;
        unset($this->attributes['product_category_id']);
    }

    public function getProductCategoryIdAttribute(): ?string
    {
        return $this->attributes['product_category'] ?? null;
    }

    public function setMProductCategoryIdAttribute($value): void
    {
        $this->attributes['product_category'] = $value;
        unset($this->attributes['m_product_category_id']);
    }

    public function getMProductCategoryIdAttribute(): ?string
    {
        return $this->attributes['product_category'] ?? null;
    }

    /**
     * Mutator to sanitize price (strip commas or dots delimiter if any).
     */
    public function setPriceAttribute($value): void
    {
        if (is_string($value)) {
            // Strip any thousand separator dots or spaces
            $cleaned = preg_replace('/[^\d.]/', '', str_replace('.', '', $value));
            $this->attributes['price'] = $cleaned !== '' ? (float) $cleaned : null;
        } else {
            $this->attributes['price'] = $value !== null && $value !== '' ? (float) $value : null;
        }
    }

    /**
     * Relationships with GeneralData
     */
    public function productTypeRelation()
    {
        return $this->belongsTo(GeneralData::class, 'product_type', 'id');
    }

    public function productCategoryRelation()
    {
        return $this->belongsTo(GeneralData::class, 'product_category', 'id');
    }

    public function wheelConfigurationRelation()
    {
        return $this->belongsTo(GeneralData::class, 'wheel_configuration_id', 'id');
    }

    public function loadCapacityRelation()
    {
        return $this->belongsTo(GeneralData::class, 'load_capacity_id', 'id');
    }

    public function wheelbaseRelation()
    {
        return $this->belongsTo(GeneralData::class, 'wheelbase_id', 'id');
    }

    public function horsePowerRelation()
    {
        return $this->belongsTo(GeneralData::class, 'horse_power_id', 'id');
    }

    public function seatingCapacityRelation()
    {
        return $this->belongsTo(GeneralData::class, 'seating_capacity_id', 'id');
    }

    public function tagRelation()
    {
        return $this->belongsTo(GeneralData::class, 'tag', 'list_data')->where('group_', 'tag');
    }

    public function productApplications()
    {
        return $this->hasMany(ProductApplication::class, 'm_product_id', 'id');
    }
}
