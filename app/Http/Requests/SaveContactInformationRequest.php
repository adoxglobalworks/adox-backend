<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveContactInformationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'office_name'     => 'required|string|max:255',
            'office_address'  => 'nullable|string|max:1000',
            'map_url'         => 'nullable|string|max:2000',
            'phone_number'    => 'nullable|string|max:100',
            'email_address'   => 'nullable|email|max:255',
            'whatsapp_number' => 'nullable|string|max:100',
            'support_email'   => 'nullable|email|max:255',
            'sort_order'      => 'nullable|integer',
            'status'          => 'nullable|boolean',
        ];
    }
}
