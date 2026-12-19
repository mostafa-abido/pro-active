<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactInfoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'address'       => $this->address,
            'phone'         => $this->phone,
            'whatsapp'      => $this->whatsapp,
            'email'         => $this->email,
            'opening_hours' => $this->opening_hours ?? [],
            'social_links'  => $this->social_links ?? [],
        ];
    }
}
