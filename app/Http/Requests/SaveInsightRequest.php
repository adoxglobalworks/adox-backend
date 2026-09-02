<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveInsightRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $id = $this->route('insight')?->id;
        return [
            'title'            => 'required|string|max:255',
            'slug'             => 'nullable|string|max:255|unique:insights,slug,' . $id,
            'excerpt'          => 'nullable|string|max:1000',
            'content'          => 'required|string',
            'featured_image'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'content_type'     => 'required|string|in:Article,Podcast,Video,News,Whitepaper,Case Study,Report',
            'reading_time'     => 'nullable|string|max:50',
            'published_at'     => 'nullable|date',
            'is_featured'      => 'nullable|boolean',
            'status'           => 'required|string|in:draft,published',
            
            // Relation IDs arrays
            'categories'       => 'nullable|array',
            'categories.*'     => 'exists:insight_categories,id',
            'roles'            => 'nullable|array',
            'roles.*'          => 'exists:insight_roles,id',
            'industries'       => 'nullable|array',
            'industries.*'     => 'exists:insight_industries,id',
            'tags'             => 'nullable|array',
            'tags.*'           => 'exists:insight_tags,id',
            
            // SEO Fields
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords'    => 'nullable|string',
            'canonical_url'    => 'nullable|url|max:255',
            'og_image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'schema_json'      => 'nullable|string',
        ];
    }
}
