<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageSectionContent extends Model
{
    protected $fillable = [
        'page_section_id',
        'field_name',
        'field_value'
    ];

    /**
     * Get the page section that owns the content.
     */
    public function section(): BelongsTo
    {
        return $this->belongsTo(PageSection::class, 'page_section_id');
    }
}
