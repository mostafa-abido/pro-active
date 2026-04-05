<?php

namespace App\DTOs;

class SettingDTO
{
    public function __construct(
        public readonly string  $key,
        public readonly ?string $value,
        public readonly string  $group,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            key:   $data['key'],
            value: $data['value'] ?? null,
            group: $data['group'] ?? 'general',
        );
    }

    public function toArray(): array
    {
        return [
            'key'   => $this->key,
            'value' => $this->value,
            'group' => $this->group,
        ];
    }
}
