<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\TeamMemberResource;
use App\Repositories\Contracts\TeamMemberRepositoryInterface;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TeamMemberController extends Controller
{
    public function __construct(
        private readonly TeamMemberRepositoryInterface $repository
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return TeamMemberResource::collection($this->repository->allActive());
    }
}
