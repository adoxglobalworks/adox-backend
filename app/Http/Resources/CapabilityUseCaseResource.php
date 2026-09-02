<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CapabilityUseCaseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'title' => $this->title,
            'items' => $this->items->map(function ($item) {
                return [
                    'title'       => $item->title,
                    'description' => $item->description,
                    'sort_order'  => $item->sort_order,
                ];
            })->toArray(),
        ];
    }
}
