<?php

namespace App\Repositories;

use App\DTOs\GalleryImageDTO;
use App\Models\GalleryImage;
use App\Repositories\Contracts\GalleryRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class GalleryRepository implements GalleryRepositoryInterface
{
    public function __construct(private readonly GalleryImage $model) {}

    public function all(): Collection
    {
        return $this->model->ordered()->get();
    }

    public function allActive(): Collection
    {
        return $this->model->active()->ordered()->get();
    }

    public function find(int $id): ?GalleryImage
    {
        return $this->model->find($id);
    }

    public function create(GalleryImageDTO $dto): GalleryImage
    {
        return $this->model->create($dto->toArray());
    }

    public function update(int $id, GalleryImageDTO $dto): GalleryImage
    {
        $image = $this->model->findOrFail($id);
        $image->update($dto->toArray());

        return $image->fresh();
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }

    public function reorder(array $orderedIds): void
    {
        foreach ($orderedIds as $order => $id) {
            $this->model->where('id', $id)->update(['order' => $order]);
        }
    }
}
