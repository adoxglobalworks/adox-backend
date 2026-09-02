<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PageSection extends Model
{
    protected $fillable = [
        'page_id',
        'section_key',
        'section_name',
        'sort_order',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the page that owns the section.
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * Get the contents (fields) of the section.
     */
    public function contents(): HasMany
    {
        return $this->hasMany(PageSectionContent::class);
    }

    /**
     * Get the repeatable items of the section.
     */
    public function items(): HasMany
    {
        return $this->hasMany(PageSectionItem::class)->orderBy('sort_order');
    }

    /**
     * Accessor to get contents as a key-value dictionary (pluck).
     */
    public function getContentsMapAttribute()
    {
        return $this->contents->pluck('field_value', 'field_name');
    }

    /**
     * Scope active sections.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
