<?php

namespace App\Actions\Faq;

use App\Repositories\Contracts\FaqRepositoryInterface;

class DeleteFaqAction
{
    public function __construct(private readonly FaqRepositoryInterface $repository) {}

    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
