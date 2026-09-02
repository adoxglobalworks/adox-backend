<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveContactInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'office_name' => 'required|string|max:255',
            'address'     => 'nullable|string',
            'phone'       => 'nullable|string|max:255',
            'email'       => 'nullable|email|max:255',
            'map_url'     => 'nullable|string',
            'sort_order'  => 'nullable|integer',
            'status'      => 'nullable',
        ];
    }
}
