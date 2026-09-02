<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Insight extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'content_type',
        'reading_time',
        'published_at',
        'is_featured',
        'status',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_image',
        'schema_json',
        'created_by',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
        'schema_json' => 'array',
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): ?string
    {
        return $this->featured_image
            ? asset(Storage::url('insights/'.$this->featured_image))
            : null;
    }

    /**
     * Categories associated with the insight.
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(InsightCategory::class, 'insight_category_relations', 'insight_id', 'category_id');
    }

    /**
     * Roles associated with the insight (for filtering).
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(InsightRole::class, 'insight_role_relations', 'insight_id', 'role_id');
    }

    /**
     * Industries associated with the insight.
     */
    public function industries(): BelongsToMany
    {
        return $this->belongsToMany(InsightIndustry::class, 'insight_industry_relations', 'insight_id', 'industry_id');
    }

    /**
     * Tags associated with the insight.
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(InsightTag::class, 'insight_tag_relations', 'insight_id', 'tag_id');
    }

    /**
     * Author of the insight article.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope for published insights.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Scope for featured insights.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
