<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitContactSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'inquiry_type_id'   => 'required|exists:contact_inquiry_types,id',
            'first_name'        => 'required|string|max:255',
            'last_name'         => 'required|string|max:255',
            'job_title'         => 'required|string|max:255',
            'business_email'    => 'required|email|max:255',
            'country_id'        => 'required|exists:contact_countries,id',
            'phone_number'      => 'required|string|max:50',
            'organization_name' => 'required|string|max:255',
            'industry_id'       => 'required|exists:contact_industries,id',
            'annual_revenue_id' => 'required|exists:contact_revenue_ranges,id',
            'employee_range_id' => 'required|exists:contact_employee_ranges,id',
            'message'           => 'nullable|string|max:2000',
        ];
    }
}
