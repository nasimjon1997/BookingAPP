<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Основная статистика
        $stats = [
            'total' => Booking::count(),
            'today' => Booking::whereDate('start_time', today())->count(),
            'upcoming' => Booking::where('start_time', '>=', now())
                ->where('status', 'confirmed')
                ->count(),
            'pending' => Booking::where('status', 'pending')->count(),
        ];

        // Данные для диаграммы статусов
        $statusData = Booking::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();

        // Данные для диаграммы услуг
        $serviceData = Booking::join('services', 'bookings.service_id', '=', 'services.id')
            ->select('services.name', 'services.duration_minutes', DB::raw('count(*) as count'))
            ->groupBy('services.id', 'services.name', 'services.duration_minutes')
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->name . ' (' . $item->duration_minutes . ' мин)',
                    'count' => $item->count
                ];
            });

        // Еженедельная статистика (последние 7 дней)
        $weeklyData = Booking::where('start_time', '>=', now()->subDays(7))
            ->select(DB::raw('DATE(start_time) as date'), DB::raw('count(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $recentBookings = Booking::with('service')
            ->latest()
            ->take(10)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentBookings' => $recentBookings,
            'chartData' => [
                'status' => $statusData,
                'services' => $serviceData,
                'weekly' => $weeklyData
            ]
        ]);
    }

    public function bookings()
    {
        $bookings = Booking::with('service')
            ->latest()
            ->paginate(20);

        return Inertia::render('Admin/Bookings', [
            'bookings' => $bookings
        ]);
    }

    public function calendar()
    {
        $bookings = Booking::with('service')
            ->where('start_time', '>=', now()->startOfDay())
            ->whereIn('status', ['confirmed', 'pending'])
            ->get()
            ->map(function ($booking) {
                $color = match($booking->service->category) {
                    '🚀 Квадроциклы' => '#3B82F6',
                    '🏍️ Эндуро' => '#10B981',
                    default => '#6B7280'
                };

                return [
                    'id' => $booking->id,
                    'title' => $booking->service->name . ' - ' . $booking->name,
                    'start' => $booking->start_time->toIso8601String(),
                    'end' => $booking->end_time->toIso8601String(),
                    'color' => $color,
                    'extendedProps' => [
                        'name' => $booking->name,
                        'phone' => $booking->phone,
                        'status' => $booking->status,
                        'service' => $booking->service->name,
                        'duration' => $booking->service->duration_minutes
                    ]
                ];
            });

        return Inertia::render('Admin/Calendar', [
            'events' => $bookings
        ]);
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled,completed',
            'reason' => 'nullable|string|max:500'
        ]);

        $booking->update([
            'status' => $request->status,
            'cancellation_reason' => $request->reason,
            'admin_notes' => $request->notes
        ]);

        return redirect()->back()->with('success', 'Статус бронирования обновлен');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->back()->with('success', 'Бронирование удалено');
    }
}
