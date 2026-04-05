<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\GalleryImageResource;
use App\Repositories\Contracts\GalleryRepositoryInterface;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class GalleryController extends Controller
{
    public function __construct(
        private readonly GalleryRepositoryInterface $repository
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $images = $this->repository->allActive();

        return GalleryImageResource::collection($images);
    }
}
