<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class TeamMemberResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'name'        => $this->name,
            'title'       => $this->title,
            'description' => $this->description,
            'image'       => $this->image ? Storage::disk('public')->url($this->image) : null,
            'order'       => $this->order,
        ];
    }
}
