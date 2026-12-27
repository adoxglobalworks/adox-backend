<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'            => ['required', 'string', 'max:255'],
            'email'           => ['required', 'email', 'max:255'],
            'phone'           => ['required', 'string', 'max:30', 'regex:/^[+0-9 ()\-]{8,20}$/'],
            'service'         => ['nullable', 'string', 'max:255'],
            'message'         => ['nullable', 'string', 'max:3000'],
            'page'            => ['nullable', 'string', 'max:255'],
            'company_website' => ['nullable', 'string', 'max:255'],
        ];
    }
}
