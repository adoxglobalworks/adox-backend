<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CareerContactResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'office_name' => $this->office_name,
            'address'     => $this->address,
            'phone'       => $this->phone,
            'email'       => $this->email,
            'map_url'     => $this->map_url,
        ];
    }
}
