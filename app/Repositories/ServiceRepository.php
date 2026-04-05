<?php

namespace App\Repositories;

use App\DTOs\ServiceDTO;
use App\Models\Service;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ServiceRepository implements ServiceRepositoryInterface
{
    public function __construct(private readonly Service $model) {}

    public function all(): Collection
    {
        return $this->model->ordered()->get();
    }

    public function allActive(): Collection
    {
        return $this->model->active()->ordered()->get();
    }

    public function find(int $id): ?Service
    {
        return $this->model->find($id);
    }

    public function create(ServiceDTO $dto): Service
    {
        return $this->model->create($dto->toArray());
    }

    public function update(int $id, ServiceDTO $dto): Service
    {
        $service = $this->model->findOrFail($id);
        $service->update($dto->toArray());

        return $service->fresh();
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
