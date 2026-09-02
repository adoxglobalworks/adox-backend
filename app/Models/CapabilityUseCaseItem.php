<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CapabilityUseCaseItem extends Model
{
    protected $fillable = [
        'use_case_id',
        'title',
        'description',
        'sort_order'
    ];

    public function useCase(): BelongsTo
    {
        return $this->belongsTo(CapabilityUseCase::class, 'use_case_id');
    }
}
