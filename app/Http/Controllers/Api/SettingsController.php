<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\SettingsResource;
use App\Repositories\Contracts\SettingRepositoryInterface;
use Illuminate\Http\JsonResponse;

class SettingsController extends Controller
{
    public function __construct(
        private readonly SettingRepositoryInterface $repository
    ) {}

    public function index(): JsonResponse
    {
        $hero      = $this->repository->getGroup('hero');
        $homeVisit = $this->repository->getGroup('home_visit');

        $merged = array_merge($hero, $homeVisit);

        return (new SettingsResource($merged))->response();
    }
}
