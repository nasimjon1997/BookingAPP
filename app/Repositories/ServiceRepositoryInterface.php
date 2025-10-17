<?php

namespace App\Repositories;

use App\Models\Service;
use Illuminate\Support\Collection;
interface ServiceRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?Service;
}
