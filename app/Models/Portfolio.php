<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Portfolio extends Model
{
    protected $fillable = [
        'portfolio_category_id',
        'title',
        'slug',
        'category',
        'industry',
        'client_name',
        'short_description',
        'description',
        'image',
        'gallery',
        'results',
        'project_url',
        'seo_title',
        'seo_description',
        'is_featured',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'gallery'     => 'array',
        'results'     => 'array',
        'is_featured' => 'boolean',
        'status'      => 'boolean',
    ];

    protected $appends = ['image_url'];

    public function portfolioCategory(): BelongsTo
    {
        return $this->belongsTo(PortfolioCategory::class, 'portfolio_category_id');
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
        return asset(Storage::url('portfolios/' . $this->image));
    }
}
