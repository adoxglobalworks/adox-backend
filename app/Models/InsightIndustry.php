<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class InsightIndustry extends Model
{
    protected $table = 'insight_industries';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'short_description',
        'main_heading',
        'featured_image',
        'sort_order',
        'status',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_image',
        'schema_json',
        'challenges',
        'insights_banner',
        'solutions',
        'leadership_message'
    ];

    protected $casts = [
        'status'             => 'boolean',
        'schema_json'        => 'array',
        'challenges'         => 'array',
        'insights_banner'    => 'array',
        'solutions'          => 'array',
        'leadership_message' => 'array',
    ];

    protected $appends = ['image_url'];

    /**
     * Accessor for full image URL.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->featured_image
            ? asset(Storage::url('industries/' . $this->featured_image))
            : null;
    }

    /**
     * The insights that belong to this industry filter.
     */
    public function insights(): BelongsToMany
    {
        return $this->belongsToMany(
            Insight::class,
            'insight_industry_relations',
            'industry_id',
            'insight_id'
        );
    }

    /**
     * Scope active industries.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
