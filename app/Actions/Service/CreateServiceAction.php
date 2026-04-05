<?php

namespace App\Actions\Service;

use App\DTOs\ServiceDTO;
use App\Models\Service;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CreateServiceAction
{
    public function __construct(
        private readonly ServiceRepositoryInterface $repository
    ) {}

    public function execute(array $data, ?UploadedFile $image = null): Service
    {
        if ($image) {
            $data['image'] = $image->store('services', 'public');
        }

        return $this->repository->create(ServiceDTO::fromRequest($data));
    }
}
