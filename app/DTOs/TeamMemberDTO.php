<?php

namespace App\DTOs;

class TeamMemberDTO
{
    public function __construct(
        public readonly string  $name,
        public readonly ?string $title,
        public readonly ?string $description,
        public readonly ?string $image,
        public readonly int     $order,
        public readonly bool    $isActive,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name:        $data['name'],
            title:       $data['title'] ?? null,
            description: $data['description'] ?? null,
            image:       $data['image'] ?? null,
            order:       (int) ($data['order'] ?? 0),
            isActive:    (bool) ($data['is_active'] ?? true),
        );
    }

    public function toArray(): array
    {
        return [
            'name'        => $this->name,
            'title'       => $this->title,
            'description' => $this->description,
            'image'       => $this->image,
            'order'       => $this->order,
            'is_active'   => $this->isActive,
        ];
    }
}
