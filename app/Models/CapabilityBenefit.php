<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CapabilityBenefit extends Model
{
    protected $fillable = [
        'capability_id',
        'type', // why_choose_us, business_impact
        'title',
        'description',
        'sort_order'
    ];

    public function capability(): BelongsTo
    {
        return $this->belongsTo(Capability::class);
    }
}
