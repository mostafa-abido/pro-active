<?php

namespace App\Repositories\Contracts;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Collection;

interface SettingRepositoryInterface
{
    public function all(): Collection;

    public function getGroup(string $group): array;

    public function get(string $key, mixed $default = null): mixed;

    public function set(string $key, mixed $value, string $group = 'general'): void;

    public function setMany(array $data, string $group = 'general'): void;
}
