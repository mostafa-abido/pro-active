<?php

namespace App\Http\Resources\Api;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class SettingsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = $this->resource;

        return [
            'hero' => [
                'title'            => $data['hero_title'] ?? null,
                'subtitle'         => $data['hero_subtitle'] ?? null,
                'button_text'      => $data['hero_button_text'] ?? null,
                'button_url'       => $data['hero_button_url'] ?? null,
                'background_image' => isset($data['hero_background_image']) && $data['hero_background_image']
                    ? Storage::disk('public')->url($data['hero_background_image'])
                    : null,
            ],
            'home_visit' => [
                'title'       => $data['home_visit_title'] ?? null,
                'description' => $data['home_visit_description'] ?? null,
                'button_text' => $data['home_visit_button_text'] ?? null,
                'button_url'  => $data['home_visit_button_url'] ?? null,
                'image'       => isset($data['home_visit_image']) && $data['home_visit_image']
                    ? Storage::disk('public')->url($data['home_visit_image'])
                    : null,
            ],
        ];
    }
}
