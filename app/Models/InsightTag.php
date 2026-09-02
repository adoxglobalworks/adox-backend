<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class InsightTag extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * The insights that belong to this tag.
     */
    public function insights(): BelongsToMany
    {
        return $this->belongsToMany(Insight::class, 'insight_tag_relations', 'tag_id', 'insight_id');
    }

    /**
     * Scope active tags.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
