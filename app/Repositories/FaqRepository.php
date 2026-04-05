<?php

namespace App\Repositories;

use App\DTOs\FaqDTO;
use App\Models\Faq;
use App\Repositories\Contracts\FaqRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class FaqRepository implements FaqRepositoryInterface
{
    public function __construct(private readonly Faq $model) {}

    public function all(): Collection
    {
        return $this->model->ordered()->get();
    }

    public function allActive(): Collection
    {
        return $this->model->active()->ordered()->get();
    }

    public function find(int $id): ?Faq
    {
        return $this->model->find($id);
    }

    public function create(FaqDTO $dto): Faq
    {
        return $this->model->create($dto->toArray());
    }

    public function update(int $id, FaqDTO $dto): Faq
    {
        $faq = $this->model->findOrFail($id);
        $faq->update($dto->toArray());
        return $faq->fresh();
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }
}
