<?php

namespace App\Actions\Faq;

use App\DTOs\FaqDTO;
use App\Models\Faq;
use App\Repositories\Contracts\FaqRepositoryInterface;

class UpdateFaqAction
{
    public function __construct(private readonly FaqRepositoryInterface $repository) {}

    public function execute(int $id, array $data): Faq
    {
        return $this->repository->update($id, FaqDTO::fromRequest($data));
    }
}
