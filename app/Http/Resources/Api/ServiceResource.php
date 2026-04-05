<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ServiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'description' => $this->description,
            'features'    => $this->features ?? [],
            'image'       => $this->image ? Storage::disk('public')->url($this->image) : null,
            'button_text' => $this->button_text,
            'button_url'  => $this->button_url,
            'order'       => $this->order,
        ];
    }
}
