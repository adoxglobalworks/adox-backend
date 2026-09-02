<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class CareerBannerGallery extends Model
{
    protected $table = 'career_banner_gallery';

    protected $fillable = [
        'career_banner_id',
        'image',
        'sort_order'
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): ?string
    {
        if (!$this->image) {
            return null;
        }
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://') || str_starts_with($this->image, '/')) {
            return $this->image;
        }
        return asset(Storage::url('careers/' . $this->image));
    }

    /**
     * Parent banner.
     */
    public function banner(): BelongsTo
    {
        return $this->belongsTo(CareerBanner::class, 'career_banner_id');
    }
}
