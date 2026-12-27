<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PortfolioCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class, 'portfolio_category_id')
            ->orderBy('sort_order')
            ->orderByDesc('created_at');
    }

    public function activePortfolios(): HasMany
    {
        return $this->portfolios()->where('status', true);
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
