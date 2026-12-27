<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavePortfolioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $portfolio = $this->route('portfolio');
        $portfolioId = is_object($portfolio) ? $portfolio->id : $portfolio;
        $imageRule = $portfolio ? ['nullable'] : ['required'];

        return [
            'portfolio_category_id' => ['required', 'integer', 'exists:portfolio_categories,id'],
            'title'                 => ['required', 'string', 'max:255'],
            'slug'                  => ['nullable', 'string', 'max:255', Rule::unique('portfolios', 'slug')->ignore($portfolioId)],
            'client_name'           => ['nullable', 'string', 'max:255'],
            'industry'              => ['nullable', 'string', 'max:100'],
            'short_description'     => ['nullable', 'string', 'max:500'],
            'description'           => ['nullable', 'string'],
            'image'                 => array_merge($imageRule, ['image', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096']),
            'results_json'          => ['nullable', 'string'],
            'project_url'           => ['nullable', 'url', 'max:255'],
            'seo_title'             => ['nullable', 'string', 'max:255'],
            'seo_description'       => ['nullable', 'string', 'max:1000'],
            'is_featured'           => ['nullable', 'boolean'],
            'sort_order'            => ['nullable', 'integer', 'min:0'],
            'status'                => ['nullable', 'boolean'],
        ];
    }
}
