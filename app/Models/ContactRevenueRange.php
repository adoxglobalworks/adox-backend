<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactRevenueRange extends Model
{
    protected $fillable = [
        'name',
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
