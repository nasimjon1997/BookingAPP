<?php

namespace App\Repositories;

use App\Models\Service;
use Illuminate\Support\Collection;

class EloquentServiceRepository implements ServiceRepositoryInterface
{
    public function all(): Collection
    {
        return Service::all();
    }

    public function find(int $id): ?Service
    {
        return Service::find($id);
    }
}
