<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class CapabilityQuote extends Model
{
    protected $fillable = [
        'capability_id',
        'quote',
        'author_name',
        'designation',
        'background_image'
    ];

    protected $appends = ['background_image_url'];

    public function getBackgroundImageUrlAttribute(): ?string
    {
        return $this->background_image
            ? asset(Storage::url('capabilities/' . $this->background_image))
            : null;
    }

    public function capability(): BelongsTo
    {
        return $this->belongsTo(Capability::class);
    }
}
