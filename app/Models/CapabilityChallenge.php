<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CapabilityChallenge extends Model
{
    protected $fillable = [
        'capability_id',
        'title',
        'description',
        'impact',
        'sort_order',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function capability(): BelongsTo
    {
        return $this->belongsTo(Capability::class);
    }
}
