<?php

namespace App\Repositories;

use App\DTOs\TeamMemberDTO;
use App\Models\TeamMember;
use App\Repositories\Contracts\TeamMemberRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TeamMemberRepository implements TeamMemberRepositoryInterface
{
    public function __construct(private readonly TeamMember $model) {}

    public function all(): Collection
    {
        return $this->model->ordered()->get();
    }

    public function allActive(): Collection
    {
        return $this->model->active()->ordered()->get();
    }

    public function find(int $id): ?TeamMember
    {
        return $this->model->find($id);
    }

    public function create(TeamMemberDTO $dto): TeamMember
    {
        return $this->model->create($dto->toArray());
    }

    public function update(int $id, TeamMemberDTO $dto): TeamMember
    {
        $member = $this->model->findOrFail($id);
        $member->update($dto->toArray());
        return $member->fresh();
    }

    public function delete(int $id): bool
    {
        return $this->model->findOrFail($id)->delete();
    }
}
