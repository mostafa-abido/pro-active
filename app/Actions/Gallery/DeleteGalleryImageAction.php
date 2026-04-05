<?php

namespace App\Actions\Gallery;

use App\Repositories\Contracts\GalleryRepositoryInterface;
use Illuminate\Support\Facades\Storage;

class DeleteGalleryImageAction
{
    public function __construct(
        private readonly GalleryRepositoryInterface $repository
    ) {}

    public function execute(int $id): bool
    {
        $image = $this->repository->find($id);

        if ($image?->image_path) {
            Storage::disk('public')->delete($image->image_path);
        }

        return $this->repository->delete($id);
    }
}
