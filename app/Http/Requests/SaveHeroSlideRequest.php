<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveHeroSlideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $slide = $this->route('hero_slide');
        $id = $slide instanceof \App\Models\HeroSlide ? $slide->id : $slide;

        return [
            'title'             => 'required|string|max:255',
            'description'       => 'nullable|string',
            'thumbnail_title'   => 'nullable|string|max:255',
            'background_image'  => $id ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120' : 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'thumbnail_image'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_thumbnail_image' => 'nullable|boolean',
            'cta_text'          => 'nullable|string|max:255',
            'cta_url'           => 'nullable|string|max:255',
            'sort_order'        => 'nullable|integer',
            'is_active'         => 'nullable',
        ];
    }
}
