<?php

namespace App\Actions\TeamMember;

use App\DTOs\TeamMemberDTO;
use App\Models\TeamMember;
use App\Repositories\Contracts\TeamMemberRepositoryInterface;
use Illuminate\Http\UploadedFile;

class CreateTeamMemberAction
{
    public function __construct(private readonly TeamMemberRepositoryInterface $repository) {}

    public function execute(array $data, ?UploadedFile $image = null): TeamMember
    {
        if ($image) {
            $data['image'] = $image->store('team', 'public');
        }
        return $this->repository->create(TeamMemberDTO::fromRequest($data));
    }
}
