<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $category = $this->route('category');
        $id = $category instanceof \App\Models\CareerCategory ? $category->id : $this->id;

        return [
            'name'        => 'required|string|max:255',
            'slug'        => 'required|string|max:255|unique:career_categories,slug,' . ($id ?? 'NULL'),
            'description' => 'nullable|string',
            'sort_order'  => 'nullable|integer',
            'status'      => 'nullable',
            'image'       => 'nullable|image|max:2048',
        ];
    }
}
