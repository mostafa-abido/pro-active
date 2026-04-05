<?php

namespace App\DTOs;

class TestimonialDTO
{
    public function __construct(
        public readonly string  $patientName,
        public readonly string  $content,
        public readonly ?string $image,
        public readonly int     $rating,
        public readonly int     $order,
        public readonly bool    $isActive,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            patientName: $data['patient_name'],
            content:     $data['content'],
            image:       $data['image'] ?? null,
            rating:      (int) ($data['rating'] ?? 5),
            order:       (int) ($data['order'] ?? 0),
            isActive:    (bool) ($data['is_active'] ?? true),
        );
    }

    public function toArray(): array
    {
        return [
            'patient_name' => $this->patientName,
            'content'      => $this->content,
            'image'        => $this->image,
            'rating'       => $this->rating,
            'order'        => $this->order,
            'is_active'    => $this->isActive,
        ];
    }
}
