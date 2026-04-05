<?php

namespace App\Repositories;

use App\Models\Setting;
use App\Repositories\Contracts\SettingRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class SettingRepository implements SettingRepositoryInterface
{
    public function __construct(private readonly Setting $model) {}

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function getGroup(string $group): array
    {
        return $this->model->where('group', $group)
            ->pluck('value', 'key')
            ->toArray();
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->model->where('key', $key)->value('value') ?? $default;
    }

    public function set(string $key, mixed $value, string $group = 'general'): void
    {
        $this->model->updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );
    }

    public function setMany(array $data, string $group = 'general'): void
    {
        foreach ($data as $key => $value) {
            $this->set($key, $value, $group);
        }
    }
}
