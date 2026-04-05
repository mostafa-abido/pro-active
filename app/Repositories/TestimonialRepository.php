<?php

namespace App\Repositories;

use App\DTOs\TestimonialDTO;
use App\Models\Testimonial;
use App\Repositories\Contracts\TestimonialRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TestimonialRepository implements TestimonialRepositoryInterface
{
    public function __construct(private readonly Testimonial $model) {}

    public function all(): Collection
    {
        return $this->model->ordered()->get();
    }

    public function allActive(): Collection
    {
        return $this->model->active()->ordered()->get();
    }

    public function find(int $id): ?Testimonial
    {
        return $this->model->find($id);
    }

    public function create(TestimonialDTO $dto): Testimonial
    {
        return $this->model->create($dto->toArray());
    }

    public function update(int $id, TestimonialDTO $dto): Testimonial
    {
        $testimonial = $this->model->findOrFail($id);
        $testimonial->update($dto->toArray());

        return $testimonial->fresh();
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }
}
