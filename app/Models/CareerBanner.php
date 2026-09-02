<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class CareerBanner extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'featured_image',
        'stat_1_title',
        'stat_1_value',
        'stat_2_title',
        'stat_2_value',
        'stat_3_title',
        'stat_3_value',
        'sort_order',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean'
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
     * Scope for active banners.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Slider thumbnails.
     */
    public function gallery(): HasMany
    {
        return $this->hasMany(CareerBannerGallery::class, 'career_banner_id')->orderBy('sort_order');
    }
}
