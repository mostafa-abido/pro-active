<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\SettingRepositoryInterface;
use Illuminate\Http\JsonResponse;

class PagesController extends Controller
{
    public function __construct(
        private readonly SettingRepositoryInterface $repository
    ) {}

    public function karriere(): JsonResponse
    {
        $settings = $this->repository->getGroup('karriere');

        return response()->json([
            'data' => [
                'requirements'    => isset($settings['karriere_requirements'])
                    ? json_decode($settings['karriere_requirements'], true)
                    : [],
                'benefits_title'  => $settings['karriere_benefits_title'] ?? 'Deine Benefits',
                'benefits'        => isset($settings['karriere_benefits'])
                    ? json_decode($settings['karriere_benefits'], true)
                    : [],
            ],
        ]);
    }

    public function datenschutz(): JsonResponse
    {
        $settings = $this->repository->getGroup('pages');

        return response()->json([
            'data' => [
                'content' => $settings['datenschutz_content'] ?? '',
            ],
        ]);
    }

    public function impressum(): JsonResponse
    {
        $settings = $this->repository->getGroup('pages');

        return response()->json([
            'data' => [
                'content' => $settings['impressum_content'] ?? '',
            ],
        ]);
    }
}
