<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Career extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'short_description',
        'description',
        'location',
        'working_style',
        'category_id',
        'language',
        'employment_type',
        'department',
        'experience_required',
        'salary_range',
        'application_button_text',
        'featured_image',
        'published_at',
        'status',
        'sort_order'
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    protected $appends = ['featured_image_url'];

    public function getFeaturedImageUrlAttribute(): ?string
    {
        if (!$this->featured_image) {
            return null;
        }
        if (str_starts_with($this->featured_image, 'http://') || str_starts_with($this->featured_image, 'https://') || str_starts_with($this->featured_image, '/')) {
            return $this->featured_image;
        }
        return asset(Storage::url('careers/' . $this->featured_image));
    }

    /**
     * Scope for active/published job posts.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'Published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /**
     * Career category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(CareerCategory::class, 'category_id');
    }

    /**
     * Applications submitted.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(CareerApplication::class);
    }
}
