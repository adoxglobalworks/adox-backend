<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HeroSlideResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'               => $this->id,
            'title'            => $this->title,
            'description'      => $this->description,
            'thumbnail_title'  => $this->thumbnail_title,
            'background_image' => $this->background_image_url,
            'thumbnail_image'  => $this->thumbnail_image_url,
            'cta_text'         => $this->cta_text,
            'cta_url'          => $this->cta_url,
            'sort_order'       => $this->sort_order,
        ];
    }
}
