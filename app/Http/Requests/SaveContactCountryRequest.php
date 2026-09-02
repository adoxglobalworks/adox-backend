<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveContactCountryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'       => 'required|string|max:255',
            'phone_code' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer',
            'status'     => 'nullable|boolean',
        ];
    }
}
