<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSectionContentsRequest extends FormRequest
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
        $section = $this->route('section');
        $key = $section ? $section->section_key : '';

        switch ($key) {
            case 'hero':
                return [
                    'small_heading'         => 'nullable|string|max:255',
                    'main_heading'          => 'nullable|string|max:500',
                    'background_image'      => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
                    'button_text'           => 'nullable|string|max:100',
                    'button_url'            => 'nullable|string|max:255',
                    // Contact us page fields
                    'hero_title'            => 'nullable|string|max:255',
                    'hero_subtitle'         => 'nullable|string|max:500',
                    'hero_background_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
                ];
            case 'overview':
                return [
                    'section_label'     => 'nullable|string|max:255',
                    'heading'           => 'nullable|string|max:500',
                    'description_left'  => 'nullable|string',
                    'description_right' => 'nullable|string',
                ];
            case 'services':
                return [
                    'section_label' => 'nullable|string|max:255',
                    'heading'       => 'nullable|string|max:500',
                    'description'   => 'nullable|string',
                    'button_text'   => 'nullable|string|max:100',
                    'button_url'    => 'nullable|string|max:255',
                ];
            case 'impact_values':
                return [
                    'impact_title'       => 'nullable|string|max:255',
                    'impact_description' => 'nullable|string',
                    'impact_image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
                    'values_title'       => 'nullable|string|max:255',
                    'values_description' => 'nullable|string',
                    'values_image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
                ];
            case 'leadership':
                return [
                    'section_label' => 'nullable|string|max:255',
                    'heading'       => 'nullable|string|max:500',
                    'description'   => 'nullable|string',
                ];
            case 'leadership_message':
                return [
                    'quote'              => 'nullable|string',
                    'author_name'        => 'nullable|string|max:255',
                    'author_designation' => 'nullable|string|max:255',
                    'background_image'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
                ];
            case 'cta':
                return [
                    'section_label' => 'nullable|string|max:255',
                    'heading'       => 'nullable|string|max:500',
                    'title'         => 'nullable|string|max:500',
                    'description'   => 'nullable|string',
                    'button_text'   => 'nullable|string|max:100',
                    'button_url'    => 'nullable|string|max:255',
                ];
            case 'resources':
                return [
                    'section_label' => 'nullable|string|max:255',
                    'heading'       => 'nullable|string|max:500',
                    'button_text'   => 'nullable|string|max:100',
                    'button_url'    => 'nullable|string|max:255',
                ];
            case 'more_about_cri':
                return [
                    'section_button_text' => 'nullable|string|max:100',
                    'section_button_url'  => 'nullable|string|max:255',
                ];
            // Homepage sections validation rules
            case 'expertise':
                return [
                    'section_label' => 'nullable|string|max:255',
                    'heading'       => 'nullable|string|max:500',
                    'description'   => 'nullable|string',
                    'button_text'   => 'nullable|string|max:100',
                    'button_url'    => 'nullable|string|max:255',
                ];
            case 'capabilities':
                return [
                    'section_label' => 'nullable|string|max:255',
                    'heading'       => 'nullable|string|max:500',
                    'description'   => 'nullable|string',
                ];
            case 'purpose':
                return [
                    'section_label' => 'nullable|string|max:255',
                    'heading'       => 'nullable|string|max:500',
                ];
            case 'edge':
                return [
                    'section_label'   => 'nullable|string|max:255',
                    'heading'         => 'nullable|string|max:500',
                    'button_text'     => 'nullable|string|max:100',
                    'button_url'      => 'nullable|string|max:255',
                    'media_image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
                    'media_video_url' => 'nullable|string|max:255',
                ];
            case 'industries':
                return [
                    'section_label' => 'nullable|string|max:255',
                    'heading'       => 'nullable|string|max:500',
                    'description'   => 'nullable|string',
                    'button_text'   => 'nullable|string|max:100',
                    'button_url'    => 'nullable|string|max:255',
                ];
            case 'connect':
                return [
                    'section_label' => 'nullable|string|max:255',
                    'heading'       => 'nullable|string|max:500',
                    'description'   => 'nullable|string',
                    'button_text'   => 'nullable|string|max:100',
                    'button_url'    => 'nullable|string|max:255',
                ];
            default:
                return [];
        }
    }
}
