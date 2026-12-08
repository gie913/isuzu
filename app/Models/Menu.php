<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'm_menu';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'code',
        'name',
        'redirect_to',
        'type',
        'category',
        'sort_number',
        'is_devider',
        'is_submenu',
        'submenu_from_id',
        'icon',
        'submenu_level',
        'text',
        'text_lang_eng',
        'text_lang_ina',
        'is_published',
        'is_footer',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active'    => 'boolean',
            'is_published' => 'boolean',
            'is_submenu'   => 'boolean',
            'is_footer'    => 'boolean',
            'submenu_level'=> 'integer',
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

    /**
     * Parent menu item.
     */
    public function parent()
    {
        return $this->belongsTo(Menu::class, 'submenu_from_id', 'id');
    }

    /**
     * Direct child menu items ordered by sort_number.
     */
    public function children()
    {
        return $this->hasMany(Menu::class, 'submenu_from_id', 'id')
            ->where('is_active', true)
            ->orderBy('sort_number', 'asc');
    }
}