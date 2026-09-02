<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveInsightCategoryRequest extends FormRequest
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
        $category = $this->route('category');
        $id = $category?->id ?? $this->id;

        return [
            'name'        => 'required|string|max:255',
            'slug'        => 'nullable|string|max:255|unique:insight_categories,slug,' . ($id ?? 'NULL'),
            'description' => 'nullable|string',
            'sort_order'  => 'nullable|integer',
            'is_featured' => 'nullable',
            'status'      => 'nullable',
            'image'       => 'nullable|image|max:2048',
        ];
    }
}
