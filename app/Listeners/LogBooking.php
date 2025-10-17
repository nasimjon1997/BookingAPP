<?php

namespace App\Listeners;

use App\Events\BookingCreated;
use Illuminate\Support\Facades\Log;

class LogBooking
{
    public function handle(BookingCreated $event)
    {
        Log::info('Booking created: ' . $event->booking->id);
        // Здесь можно добавить Mail::to(...)->send();
    }
}
