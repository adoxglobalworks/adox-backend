<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogComment extends Model
{
    protected $fillable = [
        'insight_id',
        'blog_slug',
        'name',
        'email',
        'comment',
        'status',
        'ip_address',
    ];

    protected $hidden = [
        'email',
        'ip_address',
    ];

    public function insight(): BelongsTo
    {
        return $this->belongsTo(Insight::class, 'insight_id');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
