<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class CapabilityContentBlock extends Model
{
    protected $fillable = [
        'capability_id',
        'section_key',
        'title',
        'content',
        'image',
        'sort_order'
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image
            ? asset(Storage::url('capabilities/' . $this->image))
            : null;
    }

    public function capability(): BelongsTo
    {
        return $this->belongsTo(Capability::class);
    }
}
