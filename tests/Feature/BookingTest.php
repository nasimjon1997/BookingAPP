<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private Service $service;
    private string $futureDate;
    private string $validTime;
    private array $validBookingData;

    protected function setUp(): void
    {
        parent::setUp();

        // Создаем тестовые услуги
        Service::factory()->create([
            'name' => 'Поездка на квадроцикле',
            'category' => '🚀 Квадроциклы',
            'duration_minutes' => 30,
            'price' => 1200,
        ]);

        Service::factory()->create([
            'name' => 'Тур на эндуро',
            'category' => '🏍️ Эндуро',
            'duration_minutes' => 60,
            'price' => 2500,
        ]);

        // Общие данные для тестов
        $this->service = Service::first();
        $this->futureDate = Carbon::now()->addDay()->format('Y-m-d');
        $this->validTime = '10:00';
        $this->validBookingData = [
            'name' => 'Иван Тестов',
            'phone' => '+7 999 123-45-67',
            'service_id' => $this->service->id,
            'start_time' => "{$this->futureDate} {$this->validTime}:00",
        ];
    }

    /** @test */
    public function user_can_view_booking_page_and_see_services()
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Экстрим Бронирование');

        // Проверяем наличие услуг в базе
        $this->assertDatabaseCount('services', 2);
        $this->assertDatabaseHas('services', ['name' => 'Поездка на квадроцикле']);
        $this->assertDatabaseHas('services', ['name' => 'Тур на эндуро']);
    }

    /** @test */
    public function user_can_get_available_slots_for_service()
    {
        $response = $this->getJson("/slots?service_id={$this->service->id}&date={$this->futureDate}");

        $response->assertOk()
            ->assertJsonStructure(['slots']);

        // Проверяем что slots - это массив (может быть пустым или заполненным)
        $slots = $response->json('slots');
        $this->assertIsArray($slots);

        // Дополнительная проверка: если слоты есть, они должны быть в формате времени
        if (!empty($slots)) {
            $this->assertMatchesRegularExpression('/^\d{2}:\d{2}$/', $slots[0]);
        }
    }

    /** @test */
    public function user_can_create_valid_booking()
    {
        $response = $this->postJson('/book', $this->validBookingData);

        $response->assertOk()
            ->assertJson(['success' => true]);

        $this->assertDatabaseHas('bookings', [
            'name' => 'Иван Тестов',
            'phone' => '+7 999 123-45-67',
            'service_id' => $this->service->id,
        ]);
    }

    /** @test */
    public function booking_requires_all_mandatory_fields()
    {
        $response = $this->postJson('/book', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'phone', 'service_id', 'start_time']);
    }

    /** @test */
    public function phone_must_be_in_russian_format()
    {
        $response = $this->postJson('/book', [
            ...$this->validBookingData,
            'phone' => 'invalid-phone',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['phone']);
    }

    /** @test */
    public function cannot_double_book_same_time_slot()
    {
        // Первое бронирование
        Booking::create([
            'service_id' => $this->service->id,
            'name' => 'Первый Клиент',
            'phone' => '+7 999 111-11-11',
            'start_time' => $this->validBookingData['start_time'],
            'end_time' => Carbon::parse($this->validBookingData['start_time'])->addMinutes($this->service->duration_minutes),
            'status' => 'confirmed',
        ]);

        // Попытка второго бронирования
        $response = $this->postJson('/book', $this->validBookingData);

        $response->assertUnprocessable()
            ->assertJson(['error' => true]);
    }

    /** @test */
    public function cannot_book_invalid_dates()
    {
        // Прошлая дата
        $response = $this->postJson('/book', [
            ...$this->validBookingData,
            'start_time' => Carbon::now()->subDay()->format('Y-m-d H:i:s'),
        ]);

        $response->assertUnprocessable();

        // Воскресенье
        $sunday = Carbon::now()->next(Carbon::SUNDAY)->format('Y-m-d');
        $response = $this->postJson('/book', [
            ...$this->validBookingData,
            'start_time' => "{$sunday} 10:00:00",
        ]);

        $response->assertUnprocessable();
    }

    /** @test */
    public function cannot_book_outside_business_hours()
    {
        // До открытия
        $response = $this->postJson('/book', [
            ...$this->validBookingData,
            'start_time' => "{$this->futureDate} 08:00:00",
        ]);

        $response->assertUnprocessable();

        // После закрытия
        $response = $this->postJson('/book', [
            ...$this->validBookingData,
            'start_time' => "{$this->futureDate} 22:00:00",
        ]);

        $response->assertUnprocessable();
    }
}
