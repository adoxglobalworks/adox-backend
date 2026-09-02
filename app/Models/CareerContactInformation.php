<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerContactInformation extends Model
{
    protected $table = 'career_contact_information';

    protected $fillable = [
        'office_name',
        'address',
        'phone',
        'email',
        'map_url',
        'sort_order',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean'
    ];

    /**
     * Scope for active contact information.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
