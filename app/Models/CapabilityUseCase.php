<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CapabilityUseCase extends Model
{
    protected $fillable = [
        'capability_id',
        'title',
        'sort_order'
    ];

    public function capability(): BelongsTo
    {
        return $this->belongsTo(Capability::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CapabilityUseCaseItem::class, 'use_case_id')->orderBy('sort_order');
    }
}
