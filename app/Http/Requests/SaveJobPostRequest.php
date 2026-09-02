<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveJobPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $job = $this->route('job');
        $id = $job instanceof \App\Models\Career ? $job->id : $job;

        return [
            'title'                   => 'required|string|max:255',
            'slug'                    => 'required|string|max:255|unique:careers,slug,' . ($id ?? 'NULL') . ',id,deleted_at,NULL',
            'short_description'       => 'nullable|string',
            'description'             => 'nullable|string',
            'location'                => 'nullable|string|max:255',
            'working_style'           => 'nullable|string|max:255',
            'category_id'             => 'required|exists:career_categories,id',
            'language'                => 'nullable|string|max:255',
            'employment_type'         => 'nullable|string|max:255',
            'department'              => 'nullable|string|max:255',
            'experience_required'     => 'nullable|string|max:255',
            'salary_range'            => 'nullable|string|max:255',
            'application_button_text' => 'nullable|string|max:255',
            'featured_image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'                  => 'required|in:Draft,Published,Archived',
            'sort_order'              => 'nullable|integer',
            'published_at'            => 'nullable|date',
        ];
    }
}
