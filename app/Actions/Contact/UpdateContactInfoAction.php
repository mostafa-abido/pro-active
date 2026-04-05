<?php

namespace App\Actions\Contact;

use App\DTOs\ContactInfoDTO;
use App\Models\ContactInfo;
use App\Repositories\Contracts\ContactRepositoryInterface;

class UpdateContactInfoAction
{
    public function __construct(
        private readonly ContactRepositoryInterface $repository
    ) {}

    public function execute(array $data): ContactInfo
    {
        return $this->repository->save(ContactInfoDTO::fromRequest($data));
    }
}
