<?php

namespace App\DTOs;

class GalleryImageDTO
{
    public function __construct(
        public readonly string  $imagePath,
        public readonly ?string $caption,
        public readonly int     $order,
        public readonly bool    $isActive,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            imagePath: $data['image_path'],
            caption:   $data['caption'] ?? null,
            order:     (int) ($data['order'] ?? 0),
            isActive:  (bool) ($data['is_active'] ?? true),
        );
    }

    public function toArray(): array
    {
        return [
            'image_path' => $this->imagePath,
            'caption'    => $this->caption,
            'order'      => $this->order,
            'is_active'  => $this->isActive,
        ];
    }
}
