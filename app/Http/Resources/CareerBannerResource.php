<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CareerBannerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'title'          => $this->title,
            'subtitle'       => $this->subtitle,
            'description'    => $this->description,
            'featured_image' => $this->featured_image_url,
            'stat_1_title'   => $this->stat_1_title,
            'stat_1_value'   => $this->stat_1_value,
            'stat_2_title'   => $this->stat_2_title,
            'stat_2_value'   => $this->stat_2_value,
            'stat_3_title'   => $this->stat_3_title,
            'stat_3_value'   => $this->stat_3_value,
            'gallery'        => $this->gallery->map(fn($slide) => $slide->image_url)->toArray(),
        ];
    }
}
