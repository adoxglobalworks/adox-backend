<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Service extends Model
{
    protected $fillable = [
        'service_category_id',
        'title',
        'slug',
        'category',
        'short_description',
        'description',
        'icon',
        'image',
        'features',
        'faqs',
        'seo_title',
        'seo_description',
        'is_featured',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'features'    => 'array',
        'faqs'        => 'array',
        'is_featured' => 'boolean',
        'status'      => 'boolean',
    ];

    protected $appends = ['image_url'];

    public function serviceCategory(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://') || str_starts_with($this->image, '/')) {
            return $this->image;
        }
        return asset(Storage::url('services/' . $this->image));
    }
}
