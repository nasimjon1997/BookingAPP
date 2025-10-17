<?php

namespace App\Repositories;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class BookingRepository implements BookingRepositoryInterface
{
    public function all()
    {
        return Booking::all();
    }

    public function find($id)
    {
        return Booking::find($id);
    }

    public function create(array $data): Booking
    {
        return Booking::create($data);
    }

    public function findOverlapping(int $serviceId, Carbon $start, Carbon $end): Collection
    {
        return Booking::where('service_id', $serviceId)
            ->where('status', 'confirmed') // Только подтвержденные брони
            ->where(function ($query) use ($start, $end) {
                $query->whereBetween('start_time', [$start, $end->copy()->subMinute()])
                    ->orWhereBetween('end_time', [$start->copy()->addMinute(), $end])
                    ->orWhere(function ($q) use ($start, $end) {
                        $q->where('start_time', '<', $start)
                            ->where('end_time', '>', $end);
                    });
            })
            ->get();
    }
}
