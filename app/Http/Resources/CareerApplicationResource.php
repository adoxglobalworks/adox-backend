<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CareerApplicationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'candidate_name' => $this->full_name,
            'job_position'   => $this->career ? $this->career->title : null,
            'email'          => $this->email,
            'phone'          => $this->phone,
            'resume'         => $this->resume_url,
            'cover_letter'   => $this->cover_letter,
            'linkedin_url'   => $this->linkedin_url,
            'portfolio_url'  => $this->portfolio_url,
            'status'         => $this->status,
            'applied_date'   => $this->created_at ? $this->created_at->format('Y-m-d') : null,
        ];
    }
}
