<?php

namespace App\Actions\Setting;

use App\Repositories\Contracts\SettingRepositoryInterface;

class UpdateSettingsAction
{
    public function __construct(
        private readonly SettingRepositoryInterface $repository
    ) {}

    public function execute(array $data, string $group = 'general'): void
    {
        $this->repository->setMany($data, $group);
    }
}
