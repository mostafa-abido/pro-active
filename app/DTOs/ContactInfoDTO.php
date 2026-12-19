<?php

namespace App\DTOs;

class ContactInfoDTO
{
    public function __construct(
        public readonly ?string $address,
        public readonly ?string $phone,
        public readonly ?string $whatsapp,
        public readonly ?string $email,
        public readonly ?array  $openingHours,
        public readonly ?array  $socialLinks,
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            address:      $data['address'] ?? null,
            phone:        $data['phone'] ?? null,
            whatsapp:     $data['whatsapp'] ?? null,
            email:        $data['email'] ?? null,
            openingHours: $data['opening_hours'] ?? null,
            socialLinks:  $data['social_links'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'address'       => $this->address,
            'phone'         => $this->phone,
            'whatsapp'      => $this->whatsapp,
            'email'         => $this->email,
            'opening_hours' => $this->openingHours,
            'social_links'  => $this->socialLinks,
        ];
    }
}
