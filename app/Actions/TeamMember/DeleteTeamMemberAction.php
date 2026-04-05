<?php

namespace App\Actions\TeamMember;

use App\Repositories\Contracts\TeamMemberRepositoryInterface;
use Illuminate\Support\Facades\Storage;

class DeleteTeamMemberAction
{
    public function __construct(private readonly TeamMemberRepositoryInterface $repository) {}

    public function execute(int $id): bool
    {
        $member = $this->repository->find($id);
        if ($member?->image) {
            Storage::disk('public')->delete($member->image);
        }
        return $this->repository->delete($id);
    }
}
