<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitBlogCommentRequest extends FormRequest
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
            'comment'         => ['required', 'string', 'min:10', 'max:3000'],
            'blog_slug'       => ['nullable', 'string', 'max:255'],
            'insight_id'      => ['nullable', 'integer', 'exists:insights,id'],
            'company_website' => ['nullable', 'string', 'max:255'],
        ];
    }
}
