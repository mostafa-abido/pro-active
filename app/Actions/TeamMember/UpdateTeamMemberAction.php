<?php

namespace App\Actions\TeamMember;

use App\DTOs\TeamMemberDTO;
use App\Models\TeamMember;
use App\Repositories\Contracts\TeamMemberRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateTeamMemberAction
{
    public function __construct(private readonly TeamMemberRepositoryInterface $repository) {}

    public function execute(int $id, array $data, ?UploadedFile $image = null): TeamMember
    {
        if ($image) {
            $existing = $this->repository->find($id);
            if ($existing?->image) {
                Storage::disk('public')->delete($existing->image);
            }
            $data['image'] = $image->store('team', 'public');
        }
        return $this->repository->update($id, TeamMemberDTO::fromRequest($data));
    }
}
