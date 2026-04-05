<?php

namespace App\Actions\Gallery;

use App\DTOs\GalleryImageDTO;
use App\Models\GalleryImage;
use App\Repositories\Contracts\GalleryRepositoryInterface;
use Illuminate\Http\UploadedFile;

class UploadGalleryImageAction
{
    public function __construct(
        private readonly GalleryRepositoryInterface $repository
    ) {}

    public function execute(UploadedFile $file, array $data = []): GalleryImage
    {
        $data['image_path'] = $file->store('gallery', 'public');

        return $this->repository->create(GalleryImageDTO::fromRequest($data));
    }
}
