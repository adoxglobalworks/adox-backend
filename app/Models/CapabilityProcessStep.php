<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CapabilityProcessStep extends Model
{
    protected $fillable = [
        'capability_id',
        'icon',
        'title',
        'description',
        'sort_order'
    ];

    public function capability(): BelongsTo
    {
        return $this->belongsTo(Capability::class);
    }
}
