<?php

namespace App\Repositories;

use App\DTOs\ContactInfoDTO;
use App\Models\ContactInfo;
use App\Repositories\Contracts\ContactRepositoryInterface;

class ContactRepository implements ContactRepositoryInterface
{
    public function __construct(private readonly ContactInfo $model) {}

    public function get(): ?ContactInfo
    {
        return $this->model->first();
    }

    public function save(ContactInfoDTO $dto): ContactInfo
    {
        $contact = $this->model->first();

        if ($contact) {
            $contact->update($dto->toArray());
            return $contact->fresh();
        }

        return $this->model->create($dto->toArray());
    }
}
