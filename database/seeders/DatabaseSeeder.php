<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Carbon::setLocale('ru');

        // Очищаем таблицы
        Booking::query()->delete();
        Service::query()->delete();

        // Создаем услуги с категориями и ценами
        $quad30 = Service::create([
            'name' => 'Поездка на квадроцикле',
            'category' => '🚀 Квадроциклы',
            'duration_minutes' => 30,
            'price' => 1200,
            'description' => 'Короткая прогулка на квадроцикле'
        ]);

        $quad60 = Service::create([
            'name' => 'Поездка на квадроцикле',
            'category' => '🚀 Квадроциклы',
            'duration_minutes' => 60,
            'price' => 2000,
            'description' => 'Экстрим поездка на квадроцикле'
        ]);

        $enduro60 = Service::create([
            'name' => 'Тур на эндуро',
            'category' => '🏍️ Эндуро',
            'duration_minutes' => 60,
            'price' => 2500,
            'description' => 'Тур на эндуро мотоцикле'
        ]);

        $enduro120 = Service::create([
            'name' => 'Тур на эндуро',
            'category' => '🏍️ Эндуро',
            'duration_minutes' => 120,
            'price' => 4000,
            'description' => 'Продолжительный тур на эндуро'
        ]);

        // Списки тестовых данных
        $names = [
            'Иван Петров', 'Мария Сидорова', 'Алексей Козлов', 'Елена Новикова', 'Дмитрий Волков',
            'Анна Смирнова', 'Сергей Попов', 'Ольга Кузнецова', 'Андрей Васильев', 'Наталья Павлова',
            'Михаил Семенов', 'Татьяна Федорова', 'Павел Михайлов', 'Юлия Алексеева', 'Владимир Никитин',
            'Светлана Захарова', 'Александр Макаров', 'Екатерина Орлова', 'Роман Тимофеев', 'Ирина Борисова'
        ];

        $phones = [
            '+7 911 123-45-67', '+7 912 234-56-78', '+7 913 345-67-89', '+7 914 456-78-90',
            '+7 915 567-89-01', '+7 916 678-90-12', '+7 917 789-01-23', '+7 918 890-12-34',
            '+7 919 901-23-45', '+7 920 012-34-56', '+7 921 123-45-67', '+7 922 234-56-78'
        ];

        $statuses = ['pending', 'confirmed', 'confirmed', 'confirmed', 'completed', 'cancelled'];
        $services = [$quad30, $quad60, $enduro60, $enduro120];

        // Создаем 100+ бронирований за последние 30 дней и на будущее
        $today = Carbon::now('Europe/Moscow');
        $bookingCount = 0;

        // Прошлые бронирования (за последние 30 дней)
        for ($i = 1; $i <= 60; $i++) {
            $date = $today->copy()->subDays(rand(1, 30));

            // Создаем 1-3 брони на день
            $dailyBookings = rand(1, 3);
            for ($j = 0; $j < $dailyBookings; $j++) {
                $service = $services[array_rand($services)];
                $hour = rand(9, 19);
                $minute = rand(0, 1) ? 0 : 30;

                $start = $date->copy()->setTime($hour, $minute, 0);

                // Для прошедших дат статус может быть completed или cancelled
                $status = $date->lt($today) ?
                    (rand(0, 4) ? 'completed' : 'cancelled') :
                    $statuses[array_rand($statuses)];

                $this->createBooking(
                    $service,
                    $start,
                    $service->duration_minutes,
                    $names[array_rand($names)],
                    $phones[array_rand($phones)],
                    $status
                );
                $bookingCount++;
            }
        }

        // Будущие бронирования (на следующие 30 дней)
        for ($i = 1; $i <= 50; $i++) {
            $date = $today->copy()->addDays(rand(1, 30));

            // Создаем 1-4 брони на день
            $dailyBookings = rand(1, 4);
            for ($j = 0; $j < $dailyBookings; $j++) {
                $service = $services[array_rand($services)];
                $hour = rand(9, 20);
                $minute = rand(0, 1) ? 0 : 30;

                $start = $date->copy()->setTime($hour, $minute, 0);

                // Для будущих дат статус может быть pending или confirmed
                $status = $statuses[array_rand(['pending', 'confirmed', 'confirmed', 'confirmed'])];

                $this->createBooking(
                    $service,
                    $start,
                    $service->duration_minutes,
                    $names[array_rand($names)],
                    $phones[array_rand($phones)],
                    $status
                );
                $bookingCount++;
            }
        }

        // Специальные бронирования на сегодня и завтра для демонстрации
        $specialBookings = [
            // Сегодня
            [$quad30, $today->copy()->setTime(10, 0, 0), 'confirmed'],
            [$quad60, $today->copy()->setTime(11, 30, 0), 'confirmed'],
            [$enduro60, $today->copy()->setTime(14, 0, 0), 'pending'],
            [$enduro120, $today->copy()->setTime(16, 0, 0), 'confirmed'],
            [$quad30, $today->copy()->setTime(18, 0, 0), 'confirmed'],

            // Завтра
            [$quad60, $today->copy()->addDay()->setTime(9, 0, 0), 'confirmed'],
            [$enduro60, $today->copy()->addDay()->setTime(10, 30, 0), 'pending'],
            [$quad30, $today->copy()->addDay()->setTime(12, 0, 0), 'confirmed'],
            [$enduro120, $today->copy()->addDay()->setTime(14, 0, 0), 'confirmed'],
            [$quad60, $today->copy()->addDay()->setTime(16, 30, 0), 'pending'],
            [$enduro60, $today->copy()->addDay()->setTime(18, 0, 0), 'confirmed'],

            // Послезавтра
            [$quad30, $today->copy()->addDays(2)->setTime(11, 0, 0), 'confirmed'],
            [$enduro60, $today->copy()->addDays(2)->setTime(13, 30, 0), 'confirmed'],
            [$quad60, $today->copy()->addDays(2)->setTime(15, 0, 0), 'pending'],
            [$enduro120, $today->copy()->addDays(2)->setTime(17, 0, 0), 'confirmed'],
        ];

        foreach ($specialBookings as $booking) {
            $this->createBooking(
                $booking[0],
                $booking[1],
                $booking[0]->duration_minutes,
                $names[array_rand($names)],
                $phones[array_rand($phones)],
                $booking[2]
            );
            $bookingCount++;
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info("Services created:");
        $this->command->info("- 🚀 Квадроциклы: 30min (1200₽), 60min (2000₽)");
        $this->command->info("- 🏍️ Эндуро: 60min (2500₽), 120min (4000₽)");
        $this->command->info("Total bookings created: {$bookingCount}");

        // Статистика по статусам
        $statusStats = Booking::select('status', \DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();

        $this->command->info("Booking status statistics:");
        foreach ($statusStats as $status => $count) {
            $statusText = match($status) {
                'pending' => '⏳ Ожидает',
                'confirmed' => '✅ Подтверждено',
                'cancelled' => '❌ Отменено',
                'completed' => '🏁 Завершено',
                default => $status
            };
            $this->command->info("  - {$statusText}: {$count}");
        }

        $serviceStats = Booking::join('services', 'bookings.service_id', '=', 'services.id')
            ->select('services.name', 'services.duration_minutes', \DB::raw('count(*) as count'))
            ->groupBy('services.id', 'services.name', 'services.duration_minutes')
            ->get();

        $this->command->info("Service popularity:");
        foreach ($serviceStats as $service) {
            $this->command->info("  - {$service->name} ({$service->duration_minutes}min): {$service->count}");
        }
    }

    private function createBooking(Service $service, Carbon $start, int $duration, string $name, string $phone, string $status): void
    {
        $end = $start->copy()->addMinutes($duration);

        // Добавляем случайные заметки для некоторых бронирований
        $notes = null;
        if (rand(0, 3) === 0) {
            $noteTemplates = [
                'Клиент просил подготовить технику заранее',
                'Новичок, нужен инструктаж',
                'Повторный клиент',
                'Предоплата внесена',
                'Корпоративный клиент',
                'Скидка 10% применена',
                'VIP клиент'
            ];
            $notes = $noteTemplates[array_rand($noteTemplates)];
        }

        // Добавляем причину отмены для отмененных бронирований
        $cancellationReason = null;
        if ($status === 'cancelled') {
            $reasons = [
                'Клиент отменил по личным обстоятельствам',
                'Погодные условия',
                'Технические неполадки',
                'Перенос на другую дату',
                'Неуточненная причина'
            ];
            $cancellationReason = $reasons[array_rand($reasons)];
        }

        Booking::create([
            'service_id' => $service->id,
            'start_time' => $start,
            'end_time' => $end,
            'name' => $name,
            'phone' => $phone,
            'status' => $status,
            'admin_notes' => $notes,
            'cancellation_reason' => $cancellationReason,
        ]);
    }
}
