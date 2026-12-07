<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    use HasFactory, HasUuids;

    protected $table = 't_content';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'slug',
        'meta_description',
        'title',
        'subtitle',
        'description',
        'image_description',
        'image_large',
        'image_small',
        'file',
        'activity_datetime',
        'is_published',
        'published_at',
        'published_by',
        'published_by_name',
        'is_active',
        'created_by',
        'updated_by',
        'redirect_to',
        'location',
        'show_as_banner',
        'total_views',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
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
     * Content details belonging to this content.
     */
    public function details()
    {
        return $this->hasMany(ContentDtl::class, 't_content_id', 'id')->orderBy('sort_number', 'asc');
    }

    /**
     * Active page_content pivot records referencing this content.
     */
    public function pageContents()
    {
        return $this->hasMany(PageContent::class, 't_content_id', 'id')
            ->where('is_active', true)
            ->orderBy('sort_number', 'asc');
    }

    /**
     * Pages that include this content via t_page_content.
     */
    public function pages()
    {
        return $this->belongsToMany(Page::class, 't_page_content', 't_content_id', 't_page_id')
            ->wherePivot('is_active', true)
            ->withPivot(['id', 'sort_number', 'is_active']);
    }
}