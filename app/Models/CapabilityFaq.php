<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CapabilityFaq extends Model
{
    protected $fillable = [
        'capability_id',
        'question',
        'answer',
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
