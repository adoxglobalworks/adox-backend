<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactCountry extends Model
{
    protected $fillable = [
        'name',
        'phone_code',
        'sort_order',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean'
    ];

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
