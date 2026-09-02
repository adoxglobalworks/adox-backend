<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactSubmission extends Model
{
    protected $fillable = [
        'inquiry_type_id',
        'first_name',
        'last_name',
        'job_title',
        'business_email',
        'country_id',
        'phone_number',
        'organization_name',
        'industry_id',
        'annual_revenue_id',
        'employee_range_id',
        'message',
        'ip_address',
        'submitted_at',
        'status'
    ];

    protected $casts = [
        'submitted_at' => 'datetime'
    ];

    public function inquiryType(): BelongsTo
    {
        return $this->belongsTo(ContactInquiryType::class, 'inquiry_type_id');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(ContactCountry::class, 'country_id');
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(ContactIndustry::class, 'industry_id');
    }

    public function annualRevenue(): BelongsTo
    {
        return $this->belongsTo(ContactRevenueRange::class, 'annual_revenue_id');
    }

    public function employeeRange(): BelongsTo
    {
        return $this->belongsTo(ContactEmployeeRange::class, 'employee_range_id');
    }
}
