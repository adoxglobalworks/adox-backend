<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'career_id'     => 'required|exists:careers,id',
            'full_name'     => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'phone'         => 'required|string|max:255',
            'resume'        => 'required|file|mimes:pdf,doc,docx|max:5120', // PDF, DOC, DOCX up to 5MB (5120 KB)
            'cover_letter'  => 'nullable|string',
            'linkedin_url'  => 'nullable|url|max:255',
            'portfolio_url' => 'nullable|url|max:255',
        ];
    }
}
