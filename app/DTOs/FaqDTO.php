<?php

namespace App\DTOs;

class FaqDTO
{
    public function __construct(
        public readonly string $question,
        public readonly string $answer,
        public readonly int    $order,
        public readonly bool   $isActive,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            question: $data['question'],
            answer:   $data['answer'],
            order:    (int) ($data['order'] ?? 0),
            isActive: (bool) ($data['is_active'] ?? true),
        );
    }

    public function toArray(): array
    {
        return [
            'question'  => $this->question,
            'answer'    => $this->answer,
            'order'     => $this->order,
            'is_active' => $this->isActive,
        ];
    }
}
