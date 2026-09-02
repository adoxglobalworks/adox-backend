<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class InsightCategory extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'sort_order',
        'is_featured',
        'status'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'status'      => 'boolean',
    ];
    protected $appends = ['image_url'];

    /**
     * The insights that belong to the category.
     */
    public function insights(): BelongsToMany
    {
        return $this->belongsToMany(Insight::class, 'insight_category_relations', 'category_id', 'insight_id');
    }

    /**
     * Scope active categories.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * Scope ordered categories.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
      public function getImageUrlAttribute(): ?string
    {
        return $this->image
            ? asset(Storage::url('insights/categories/'.$this->image))
            : null;
    }
}
