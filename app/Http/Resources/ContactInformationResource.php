<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactInformationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'office_name'     => $this->office_name,
            'office_address'  => $this->office_address,
            'map_url'         => $this->map_url,
            'phone_number'    => $this->phone_number,
            'email_address'   => $this->email_address,
            'whatsapp_number' => $this->whatsapp_number,
            'support_email'   => $this->support_email,
        ];
    }
}
