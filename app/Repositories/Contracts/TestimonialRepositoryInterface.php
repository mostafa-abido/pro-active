<?php

namespace App\Repositories\Contracts;

use App\DTOs\TestimonialDTO;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Collection;

interface TestimonialRepositoryInterface
{
    public function all(): Collection;

    public function allActive(): Collection;

    public function find(int $id): ?Testimonial;

    public function create(TestimonialDTO $dto): Testimonial;

    public function update(int $id, TestimonialDTO $dto): Testimonial;

    public function delete(int $id): bool;
}
