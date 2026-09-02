<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Storage;

class Partner extends Model
{
    protected $fillable = ['name', 'logo'];

    protected $appends = ['logo_url'];

    public function getLogoUrlAttribute(): ?string
    {
        return $this->logo
            ? asset(Storage::url('partners/' . $this->logo))
            : null;
    }

    /**
     * Capabilities associated with the partner.
     */
    public function capabilities(): BelongsToMany
    {
        return $this->belongsToMany(Capability::class, 'capability_partner_relations');
    }
}
