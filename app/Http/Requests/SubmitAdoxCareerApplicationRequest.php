<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitAdoxCareerApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'career_id'       => ['nullable', 'integer', 'exists:careers,id'],
            'name'            => ['required', 'string', 'max:255'],
            'email'           => ['required', 'email', 'max:255'],
            'phone'           => ['required', 'string', 'max:30', 'regex:/^[+0-9 ()\-]{8,20}$/'],
            'role'            => ['required', 'string', 'max:255'],
            'experience'      => ['nullable', 'string', 'max:100'],
            'portfolio'       => ['nullable', 'url', 'max:255'],
            'cv'              => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'message'         => ['nullable', 'string', 'max:3000'],
            'consent'         => ['accepted'],
            'company_website' => ['nullable', 'string', 'max:255'],
        ];
    }
}
