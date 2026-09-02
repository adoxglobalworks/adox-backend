<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerResource extends Model
{
    protected $fillable = [
        'title',
        'description',
        'button_text',
        'button_url',
        'sort_order',
        'status'
    ];

    protected $casts = [
        'status' => 'boolean'
    ];

    /**
     * Scope for active resources.
     */
    public function scopeActive($query)
    {
        return $query->where('status', true)->orderBy('sort_order');
    }
}
