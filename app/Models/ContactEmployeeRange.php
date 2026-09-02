<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactEmployeeRange extends Model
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
