<?php

namespace App\Actions\Faq;

use App\DTOs\FaqDTO;
use App\Models\Faq;
use App\Repositories\Contracts\FaqRepositoryInterface;

class CreateFaqAction
{
    public function __construct(private readonly FaqRepositoryInterface $repository) {}

    public function execute(array $data): Faq
    {
        return $this->repository->create(FaqDTO::fromRequest($data));
    }
}
