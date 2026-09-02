<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class CareerApplication extends Model
{
    protected $fillable = [
        'career_id',
        'full_name',
        'email',
        'phone',
        'resume',
        'cover_letter',
        'linkedin_url',
        'portfolio_url',
        'status'
    ];

    protected $appends = ['resume_url'];

    public function getResumeUrlAttribute(): ?string
    {
        if (!$this->resume) {
            return null;
        }
        if (str_starts_with($this->resume, 'http://') || str_starts_with($this->resume, 'https://') || str_starts_with($this->resume, '/')) {
            return $this->resume;
        }
        return asset(Storage::url('resumes/' . $this->resume));
    }

    /**
     * Applied job post.
     */
    public function career(): BelongsTo
    {
        return $this->belongsTo(Career::class, 'career_id');
    }
}
