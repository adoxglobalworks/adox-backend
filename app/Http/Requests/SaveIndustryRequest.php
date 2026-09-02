<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveIndustryRequest extends FormRequest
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
        $id = $this->route('industry')?->id;
        return [
            'name'             => 'required|string|max:255|unique:insight_industries,name,' . $id,
            'slug'             => 'nullable|string|max:255|unique:insight_industries,slug,' . $id,
            'description'      => 'nullable|string',
            'short_description' => 'nullable|string',
            'main_heading'      => 'nullable|string|max:255',
            'featured_image'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'sort_order'       => 'nullable|integer',
            'status'           => 'nullable|boolean',
            
            // Related Insights
            'insights'         => 'nullable|array',
            'insights.*'       => 'exists:insights,id',

            // SEO Fields
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords'    => 'nullable|string',
            'canonical_url'    => 'nullable|url|max:255',
            'og_image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'schema_json'      => 'nullable|json',

            // JSON Content Sections
            'challenges'       => 'nullable|json',
            'insights_banner'  => 'nullable|json',
            'solutions'        => 'nullable|json',
            'leadership_message' => 'nullable|json',

            // JSON Content Uploads
            'insights_banner_image'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
            'leadership_message_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
        ];
    }
}
