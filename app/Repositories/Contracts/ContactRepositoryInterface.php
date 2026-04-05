<?php

namespace App\Repositories\Contracts;

use App\DTOs\ContactInfoDTO;
use App\Models\ContactInfo;

interface ContactRepositoryInterface
{
    public function get(): ?ContactInfo;

    public function save(ContactInfoDTO $dto): ContactInfo;
}
