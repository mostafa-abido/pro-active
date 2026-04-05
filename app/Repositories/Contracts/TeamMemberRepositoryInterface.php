<?php

namespace App\Repositories\Contracts;

use App\DTOs\TeamMemberDTO;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Collection;

interface TeamMemberRepositoryInterface
{
    public function all(): Collection;
    public function allActive(): Collection;
    public function find(int $id): ?TeamMember;
    public function create(TeamMemberDTO $dto): TeamMember;
    public function update(int $id, TeamMemberDTO $dto): TeamMember;
    public function delete(int $id): bool;
}
