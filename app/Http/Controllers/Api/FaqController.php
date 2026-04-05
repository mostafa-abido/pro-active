<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\FaqResource;
use App\Repositories\Contracts\FaqRepositoryInterface;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FaqController extends Controller
{
    public function __construct(
        private readonly FaqRepositoryInterface $repository
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return FaqResource::collection($this->repository->allActive());
    }
}
