<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CareerListingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                  => $this->id,
            'title'               => $this->title,
            'slug'                => $this->slug,
            'short_description'   => $this->short_description,
            'description'         => $this->description,
            'location'            => $this->location,
            'working_style'       => $this->working_style,
            'category'            => $this->category ? $this->category->name : null,
            'language'            => $this->language,
            'employment_type'     => $this->employment_type,
            'experience_required' => $this->experience_required,
            'published_at'        => $this->published_at ? $this->published_at->format('Y-m-d') : null,
            'apply_button_text'   => $this->application_button_text ?? 'Apply Now',
        ];
    }
}
