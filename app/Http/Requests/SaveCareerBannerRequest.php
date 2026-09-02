<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveCareerBannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'            => 'required|string|max:255',
            'subtitle'         => 'nullable|string|max:255',
            'description'      => 'nullable|string',
            'featured_image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            
            'stat_1_title'     => 'nullable|string|max:255',
            'stat_1_value'     => 'nullable|string|max:255',
            'stat_2_title'     => 'nullable|string|max:255',
            'stat_2_value'     => 'nullable|string|max:255',
            'stat_3_title'     => 'nullable|string|max:255',
            'stat_3_value'     => 'nullable|string|max:255',
            
            'sort_order'       => 'nullable|integer',
            'status'           => 'nullable',
            
            // Slide gallery thumbnails upload
            'gallery_images'   => 'nullable|array',
            'gallery_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048'
        ];
    }
}
