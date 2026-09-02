<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HeroSlide extends Model
{
    use HasFactory;

    protected $table = 'hero_slides';

    protected $fillable = [
        'title',
        'description',
        'thumbnail_title',
        'background_image',
        'thumbnail_image',
        'cta_text',
        'cta_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    protected $appends = [
        'background_image_url',
        'thumbnail_image_url',
    ];

    /**
     * Scope to filter active slides.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order slides.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }

    /**
     * Get the full URL for background image.
     */
    public function getBackgroundImageUrlAttribute(): ?string
    {
        if (!$this->background_image) {
            return null;
        }

        if (str_starts_with($this->background_image, 'http://') || str_starts_with($this->background_image, 'https://') || str_starts_with($this->background_image, '/')) {
            return $this->background_image;
        }

        return asset(Storage::url('hero/' . $this->background_image));
    }

    /**
     * Get the full URL for thumbnail image.
     */
    public function getThumbnailImageUrlAttribute(): ?string
    {
        if (!$this->thumbnail_image) {
            return null;
        }

        if (str_starts_with($this->thumbnail_image, 'http://') || str_starts_with($this->thumbnail_image, 'https://') || str_starts_with($this->thumbnail_image, '/')) {
            return $this->thumbnail_image;
        }

        return asset(Storage::url('hero/' . $this->thumbnail_image));
    }
}
