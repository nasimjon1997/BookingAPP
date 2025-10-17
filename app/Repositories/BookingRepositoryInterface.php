<?php

namespace App\Repositories;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Collection;

interface BookingRepositoryInterface
{
    public function findOverlapping(int $serviceId, Carbon $start, Carbon $end): Collection;
    public function create(array $data): Booking;
}
