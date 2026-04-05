<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class TestimonialResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'patient_name' => $this->patient_name,
            'content'      => $this->content,
            'image'        => $this->image ? Storage::disk('public')->url($this->image) : null,
            'rating'       => $this->rating,
            'order'        => $this->order,
        ];
    }
}
