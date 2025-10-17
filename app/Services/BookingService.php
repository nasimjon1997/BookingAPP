<?php

namespace App\Services;

use App\DTO\BookingDTO;
use App\Events\BookingCreated;
use App\Repositories\BookingRepositoryInterface;
use App\Repositories\ServiceRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Exception;

class BookingService
{
    protected $bookingRepo;
    protected $serviceRepo;

    public function __construct(BookingRepositoryInterface $bookingRepo, ServiceRepositoryInterface $serviceRepo)
    {
        $this->bookingRepo = $bookingRepo;
        $this->serviceRepo = $serviceRepo;
    }

    public function getAllServicesGrouped(): Collection
    {
        // Группируем по категории, а не по имени
        return $this->serviceRepo->all()->groupBy('category');
    }

    public function getAvailableSlots(int $serviceId, string $date): array
    {
        $cacheKey = "slots_{$serviceId}_{$date}";

        return Cache::remember($cacheKey, 600, function () use ($serviceId, $date) {
            $service = $this->serviceRepo->find($serviceId);
            if (!$service) {
                throw new Exception('Service not found');
            }

            $day = Carbon::parse($date)->setTimezone('Europe/Moscow');

            // Не работаем в воскресенье
            if ($day->isSunday()) {
                return [];
            }

            // Время работы с 9:00 до 21:00
            $startHour = 9;
            $endHour = 21;
            $interval = 30; // Интервал 30 минут

            $slots = [];
            $current = $day->clone()->setTime($startHour, 0, 0);

            // Генерируем слоты до 20:30
            while ($current->hour < $endHour || ($current->hour == $endHour - 1 && $current->minute == 30)) {
                $slotStart = $current->clone();
                $slotEnd = $slotStart->clone()->addMinutes($service->duration_minutes);

                // Проверяем, что слот не выходит за пределы рабочего дня
                if ($slotEnd->hour < $endHour || ($slotEnd->hour == $endHour && $slotEnd->minute == 0)) {
                    // Проверяем пересечения с существующими бронированиями
                    if (!$this->hasOverlapping($serviceId, $slotStart, $slotEnd)) {
                        $slots[] = $slotStart->format('H:i');
                    }
                }

                $current->addMinutes($interval);

                // Защита от бесконечного цикла
                if ($current->hour >= $endHour && $current->minute > 0) {
                    break;
                }
            }

            return $slots;
        });
    }

    private function hasOverlapping(int $serviceId, Carbon $start, Carbon $end): bool
    {
        return $this->bookingRepo->findOverlapping($serviceId, $start, $end)->count() > 0;
    }

    public function createBooking(BookingDTO $dto): bool
    {
        $service = $this->serviceRepo->find($dto->service_id);
        if (!$service) {
            throw new Exception('Service not found');
        }

        // Парсим время начала из строки (формат: "Y-m-d H:i:s")
        $start = Carbon::parse($dto->start_time);
        $end = $start->clone()->addMinutes($service->duration_minutes);

        // Проверка ограничений времени и дня
        if ($start->hour < 9 || $end->hour > 21 || $start->isSunday()) {
            throw new Exception('Invalid time or day for booking');
        }

        return DB::transaction(function () use ($service, $start, $end, $dto) {
            // Проверяем пересечения с существующими бронированиями
            $overlaps = $this->bookingRepo->findOverlapping($service->id, $start, $end);

            if ($overlaps->count() > 0) {
                throw new Exception('This time slot is already booked');
            }

            // Создаем бронирование
            $booking = $this->bookingRepo->create([
                'service_id' => $service->id,
                'start_time' => $start,
                'end_time' => $end,
                'name' => $dto->name,
                'phone' => $dto->phone,
                'status' => 'confirmed',
            ]);

            // Очищаем кеш для этой даты
            $date = $start->format('Y-m-d');
            Cache::forget("slots_{$service->id}_{$date}");

            event(new BookingCreated($booking));

            return true;
        }, 5);
    }
}
