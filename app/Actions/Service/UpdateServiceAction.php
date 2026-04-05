<?php

namespace App\Actions\Service;

use App\DTOs\ServiceDTO;
use App\Models\Service;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateServiceAction
{
    public function __construct(
        private readonly ServiceRepositoryInterface $repository
    ) {}

    public function execute(int $id, array $data, ?UploadedFile $image = null): Service
    {
        if ($image) {
            $existing = $this->repository->find($id);
            if ($existing?->image) {
                Storage::disk('public')->delete($existing->image);
            }
            $data['image'] = $image->store('services', 'public');
        }

        return $this->repository->update($id, ServiceDTO::fromRequest($data));
    }
}
