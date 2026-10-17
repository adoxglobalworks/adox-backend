<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CapabilityListingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id,
            'name'              => $this->name,
            'slug'              => $this->slug,
            'short_description' => $this->short_description,
            'main_heading'      => $this->main_heading,
            'featured_image'    => $this->featured_image_url,
            'url'               => $this->url,
            'sort_order'        => $this->sort_order,
            'capability_type'   => $this->capability_type,
            'show_in_frontend'  => (bool)$this->show_in_frontend,
            'menu_heading' => $this->hero_title,
            'menu_sub_heading' => $this->hero_subtitle,
        ];
    }
}
