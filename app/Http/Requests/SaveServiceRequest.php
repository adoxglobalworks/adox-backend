<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $service = $this->route('service');
        $serviceId = is_object($service) ? $service->id : $service;

        return [
            'service_category_id' => ['required', 'integer', 'exists:service_categories,id'],
            'title'               => ['required', 'string', 'max:255'],
            'slug'                => ['nullable', 'string', 'max:255', Rule::unique('services', 'slug')->ignore($serviceId)],
            'short_description'   => ['nullable', 'string', 'max:500'],
            'description'         => ['nullable', 'string'],
            'icon'                => ['nullable', 'string', 'max:255'],
            'image'               => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'features_json'       => ['nullable', 'string'],
            'faqs_json'           => ['nullable', 'string'],
            'seo_title'           => ['nullable', 'string', 'max:255'],
            'seo_description'     => ['nullable', 'string', 'max:1000'],
            'is_featured'         => ['nullable', 'boolean'],
            'sort_order'          => ['nullable', 'integer', 'min:0'],
            'status'              => ['nullable', 'boolean'],
        ];
    }
}
