<?php

namespace App\Actions\Service;

use App\Repositories\Contracts\ServiceRepositoryInterface;
use Illuminate\Support\Facades\Storage;

class DeleteServiceAction
{
    public function __construct(
        private readonly ServiceRepositoryInterface $repository
    ) {}

    public function execute(int $id): bool
    {
        $service = $this->repository->find($id);

        if ($service?->image) {
            Storage::disk('public')->delete($service->image);
        }

        return $this->repository->delete($id);
    }
}
