<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInquiryType extends Model
{
    protected $fillable = [
        'title',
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
