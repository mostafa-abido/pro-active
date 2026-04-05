<?php

namespace App\Repositories\Contracts;

use App\DTOs\GalleryImageDTO;
use App\Models\GalleryImage;
use Illuminate\Database\Eloquent\Collection;

interface GalleryRepositoryInterface
{
    public function all(): Collection;

    public function allActive(): Collection;

    public function find(int $id): ?GalleryImage;

    public function create(GalleryImageDTO $dto): GalleryImage;

    public function update(int $id, GalleryImageDTO $dto): GalleryImage;

    public function delete(int $id): bool;

    public function reorder(array $orderedIds): void;
}
