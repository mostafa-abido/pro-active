<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\TestimonialResource;
use App\Repositories\Contracts\TestimonialRepositoryInterface;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class TestimonialController extends Controller
{
    public function __construct(
        private readonly TestimonialRepositoryInterface $repository
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $testimonials = $this->repository->allActive();

        return TestimonialResource::collection($testimonials);
    }
}
