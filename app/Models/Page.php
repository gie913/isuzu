<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory, HasUuids;

    protected $table = 't_page';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'slug',
        'layout',
        'resource_class',
        'meta_description',
        'title',
        'subtitle',
        'description',
        'background',
        'is_published',
        'published_at',
        'published_by',
        'published_by_name',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_published' => 'boolean',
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
     * Active page_content pivot records ordered by sort_number.
     */
    public function pageContents()
    {
        return $this->hasMany(PageContent::class, 't_page_id', 'id')
            ->where('is_active', true)
            ->orderBy('sort_number', 'asc');
    }

    /**
     * Contents assigned to this page via t_page_content.
     */
    public function contents()
    {
        return $this->belongsToMany(Content::class, 't_page_content', 't_page_id', 't_content_id')
            ->wherePivot('is_active', true)
            ->withPivot(['id', 'sort_number', 'is_active'])
            ->orderBy('t_page_content.sort_number', 'asc');
    }
}