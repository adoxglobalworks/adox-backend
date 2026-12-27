<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavePortfolioCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $category = $this->route('portfolio_category');
        $categoryId = is_object($category) ? $category->id : $category;

        return [
            'name'              => ['required', 'string', 'max:255'],
            'slug'              => ['nullable', 'string', 'max:255', Rule::unique('portfolio_categories', 'slug')->ignore($categoryId)],
            'short_description' => ['nullable', 'string', 'max:500'],
            'sort_order'        => ['nullable', 'integer', 'min:0'],
            'status'            => ['nullable', 'boolean'],
        ];
    }
}
