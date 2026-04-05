<?php

namespace App\DTOs;

class ServiceDTO
{
    public function __construct(
        public readonly string  $title,
        public readonly ?string $description,
        public readonly ?array  $features,
        public readonly ?string $image,
        public readonly string  $buttonText,
        public readonly ?string $buttonUrl,
        public readonly int     $order,
        public readonly bool    $isActive,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            title:       $data['title'],
            description: $data['description'] ?? null,
            features:    $data['features'] ?? null,
            image:       $data['image'] ?? null,
            buttonText:  $data['button_text'] ?? 'Mehr erfahren',
            buttonUrl:   $data['button_url'] ?? null,
            order:       (int) ($data['order'] ?? 0),
            isActive:    (bool) ($data['is_active'] ?? true),
        );
    }

    public function toArray(): array
    {
        return [
            'title'       => $this->title,
            'description' => $this->description,
            'features'    => $this->features,
            'image'       => $this->image,
            'button_text' => $this->buttonText,
            'button_url'  => $this->buttonUrl,
            'order'       => $this->order,
            'is_active'   => $this->isActive,
        ];
    }
}
