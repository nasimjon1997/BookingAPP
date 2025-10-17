<?php

namespace App\Repositories;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class EloquentBookingRepository implements BookingRepositoryInterface
{
    public function findOverlapping(int $serviceId, Carbon $start, Carbon $end): Collection
    {
        return Booking::where('service_id', $serviceId)
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->get();
    }

    public function create(array $data): Booking
    {
        return Booking::create($data);
    }
}
