<?php

namespace App\Repositories\Contracts;

use App\DTOs\FaqDTO;
use App\Models\Faq;
use Illuminate\Database\Eloquent\Collection;

interface FaqRepositoryInterface
{
    public function all(): Collection;
    public function allActive(): Collection;
    public function find(int $id): ?Faq;
    public function create(FaqDTO $dto): Faq;
    public function update(int $id, FaqDTO $dto): Faq;
    public function delete(int $id): bool;
}
