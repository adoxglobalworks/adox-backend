<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class InsightRole extends Model
{
    protected $fillable = [
        'name',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * The insights that belong to this role filter.
     */
    public function insights(): BelongsToMany
    {
        return $this->belongsToMany(Insight::class, 'insight_role_relations', 'role_id', 'insight_id');
    }

    /**
     * Scope active roles.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
