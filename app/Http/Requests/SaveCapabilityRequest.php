<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveCapabilityRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $capability = $this->route('capability');
        $id = $capability instanceof \App\Models\Capability ? $capability->id : $capability;

        return [
            'name' => 'required|string|max:255|unique:capabilities,name,' . ($id ?? 'NULL') . ',id,deleted_at,NULL',
            'slug' => 'required|string|max:255|unique:capabilities,slug,' . ($id ?? 'NULL') . ',id,deleted_at,NULL',
            'short_description' => 'nullable|string',
            'main_heading' => 'nullable|string|max:255',
            'overview' => 'nullable|string',
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:255',
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            
            // SEO Tab Fields
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string',
            'seo_keywords' => 'nullable|string',
            'canonical_url' => 'nullable|url|max:255',
            'og_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'schema_json' => 'nullable|string',

            'status' => 'nullable',
            'show_in_frontend' => 'nullable',
            'capability_type' => 'required|string|in:Corporate,Personal',
            'sort_order' => 'nullable|integer',

            // Challenges Tab Fields
            'challenges' => 'nullable|array',
            'challenges.*.id' => 'nullable|integer',
            'challenges.*.title' => 'required_with:challenges|string|max:255',
            'challenges.*.description' => 'nullable|string',
            'challenges.*.impact' => 'nullable|string',
            'challenges.*.sort_order' => 'nullable|integer',
            'challenges.*.status' => 'nullable',

            // Features Tab Fields
            'features' => 'nullable|array',
            'features.*.id' => 'nullable|integer',
            'features.*.title' => 'required_with:features|string|max:255',
            'features.*.description' => 'nullable|string',
            'features.*.sort_order' => 'nullable|integer',
            'features.*.status' => 'nullable',

            // Use Cases Tab Fields
            'use_cases' => 'nullable|array',
            'use_cases.*.id' => 'nullable|integer',
            'use_cases.*.title' => 'required_with:use_cases|string|max:255',
            'use_cases.*.sort_order' => 'nullable|integer',
            'use_cases.*.items' => 'nullable|array',
            'use_cases.*.items.*.id' => 'nullable|integer',
            'use_cases.*.items.*.title' => 'required_with:use_cases.*.items|string|max:255',
            'use_cases.*.items.*.description' => 'nullable|string',
            'use_cases.*.items.*.sort_order' => 'nullable|integer',

            // Approach Tab Fields
            'process_steps' => 'nullable|array',
            'process_steps.*.id' => 'nullable|integer',
            'process_steps.*.icon' => 'nullable|string|max:255',
            'process_steps.*.title' => 'required_with:process_steps|string|max:255',
            'process_steps.*.description' => 'nullable|string',
            'process_steps.*.sort_order' => 'nullable|integer',

            // Benefits Tab Fields
            'benefits' => 'nullable|array',
            'benefits.*.id' => 'nullable|integer',
            'benefits.*.type' => 'required_with:benefits|string|in:why_choose_us,business_impact',
            'benefits.*.title' => 'required_with:benefits|string|max:255',
            'benefits.*.description' => 'nullable|string',
            'benefits.*.sort_order' => 'nullable|integer',

            // Content Blocks Tab Fields
            'content_blocks' => 'nullable|array',
            'content_blocks.*.id' => 'nullable|integer',
            'content_blocks.*.section_key' => 'required_with:content_blocks|string|max:255',
            'content_blocks.*.title' => 'required_with:content_blocks|string|max:255',
            'content_blocks.*.content' => 'nullable|string',
            'content_blocks.*.image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'content_blocks.*.image_path_existing' => 'nullable|string',
            'content_blocks.*.sort_order' => 'nullable|integer',

            // Partners Tab Fields
            'partners' => 'nullable|array',
            'partners.*' => 'integer|exists:partners,id',

            // Related Insights Tab Fields
            'insights' => 'nullable|array',
            'insights.*' => 'integer|exists:insights,id',

            // FAQs Tab Fields
            'faqs' => 'nullable|array',
            'faqs.*.id' => 'nullable|integer',
            'faqs.*.question' => 'required_with:faqs|string|max:255',
            'faqs.*.answer' => 'required_with:faqs|string',
            'faqs.*.sort_order' => 'nullable|integer',
            'faqs.*.status' => 'nullable',

            // Quote Tab Fields
            'quote' => 'nullable|array',
            'quote.quote' => 'nullable|string',
            'quote.author_name' => 'nullable|string|max:255',
            'quote.designation' => 'nullable|string|max:255',
            'quote.background_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'quote.background_image_existing' => 'nullable|string',

            // Contact CTA Tab Fields
            'contact_cta' => 'nullable|array',
            'contact_cta.sub_heading' => 'nullable|string|max:255',
            'contact_cta.heading' => 'nullable|string|max:255',
            'contact_cta.description' => 'nullable|string',
            'contact_cta.button_text' => 'nullable|string|max:255',
            'contact_cta.button_url' => 'nullable|string|max:255',
        ];
    }
}
