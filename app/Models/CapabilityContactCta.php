<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CapabilityContactCta extends Model
{
    protected $table = 'capability_contact_ctas';

    protected $fillable = [
        'capability_id',
        'sub_heading',
        'heading',
        'description',
        'button_text',
        'button_url'
    ];

    public function capability(): BelongsTo
    {
        return $this->belongsTo(Capability::class);
    }
}
