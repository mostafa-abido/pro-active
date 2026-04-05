<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\ServiceResource;
use App\Repositories\Contracts\ServiceRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ServiceController extends Controller
{
    public function __construct(
        private readonly ServiceRepositoryInterface $repository
    ) {}

    public function index(): AnonymousResourceCollection
    {
        $services = $this->repository->allActive();

        return ServiceResource::collection($services);
    }

    public function show(int $id): ServiceResource|JsonResponse
    {
        $service = $this->repository->find($id);

        if (! $service || ! $service->is_active) {
            return response()->json(['message' => 'Not found.'], 404);
        }

        return new ServiceResource($service);
    }
}
