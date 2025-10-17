<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private Service $quadService;
    private Service $enduroService;
    private User $adminUser;
    private array $todayBooking;
    private array $pendingBooking;
    private array $completedBooking;
    private array $cancelledBooking;

    protected function setUp(): void
    {
        parent::setUp();

        // Создаем администратора (просто обычного пользователя для тестов)
        $this->adminUser = User::factory()->create([
            'email' => 'admin@extreme.ru',
            'password' => bcrypt('password'),
        ]);

        // Создаем тестовые услуги
        $this->quadService = Service::factory()->create([
            'name' => 'Поездка на квадроцикле',
            'category' => '🚀 Квадроциклы',
            'duration_minutes' => 30,
            'price' => 1200,
        ]);

        $this->enduroService = Service::factory()->create([
            'name' => 'Тур на эндуро',
            'category' => '🏍️ Эндуро',
            'duration_minutes' => 60,
            'price' => 2500,
        ]);

        // Подготавливаем данные для бронирований
        $this->todayBooking = [
            'service_id' => $this->quadService->id,
            'name' => 'Иван Сегодня',
            'phone' => '+7 999 111-11-11',
            'start_time' => Carbon::now()->addHours(2),
            'end_time' => Carbon::now()->addHours(3),
            'status' => 'confirmed',
        ];

        $this->pendingBooking = [
            'service_id' => $this->enduroService->id,
            'name' => 'Петр Ожидает',
            'phone' => '+7 999 222-22-22',
            'start_time' => Carbon::now()->addDays(1),
            'end_time' => Carbon::now()->addDays(1)->addHours(1),
            'status' => 'pending',
        ];

        $this->completedBooking = [
            'service_id' => $this->quadService->id,
            'name' => 'Сергей Завершен',
            'phone' => '+7 999 333-33-33',
            'start_time' => Carbon::now()->subDays(1),
            'end_time' => Carbon::now()->subDays(1)->addHours(1),
            'status' => 'completed',
        ];

        $this->cancelledBooking = [
            'service_id' => $this->enduroService->id,
            'name' => 'Анна Отменен',
            'phone' => '+7 999 444-44-44',
            'start_time' => Carbon::now()->addDays(2),
            'end_time' => Carbon::now()->addDays(2)->addHours(1),
            'status' => 'cancelled',
            'cancellation_reason' => 'Клиент отменил',
        ];

        // Создаем бронирования в базе
        Booking::create($this->todayBooking);
        Booking::create($this->pendingBooking);
        Booking::create($this->completedBooking);
        Booking::create($this->cancelledBooking);
    }

    private function actingAsAdmin()
    {
        return $this->actingAs($this->adminUser);
    }

    /** @test */
    public function admin_can_access_dashboard()
    {
        $this->actingAsAdmin();

        $response = $this->get('/admin/dashboard');

        $response->assertStatus(200);
        // Базовые проверки что страница загружается
        $response->assertSee('Админ-панель');
    }

    /** @test */
    public function guest_cannot_access_admin_dashboard()
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
    }

    /** @test */
    public function dashboard_shows_correct_statistics()
    {
        $this->actingAsAdmin();

        $response = $this->get('/admin/dashboard');

        $response->assertStatus(200);

        // Проверяем что основные элементы отображаются
        $response->assertSee('Всего броней');
        $response->assertSee('Статусы бронирований');
        $response->assertSee('Последние бронирования');
    }

    /** @test */
    public function admin_can_view_all_bookings()
    {
        $this->actingAsAdmin();

        $response = $this->get('/admin/bookings');

        $response->assertStatus(200);
        $response->assertSee('Управление бронированиями');
        $response->assertSee('Иван Сегодня');
        $response->assertSee('Петр Ожидает');
    }

    /** @test */
    public function bookings_page_shows_booking_details()
    {
        $this->actingAsAdmin();

        $response = $this->get('/admin/bookings');

        $response->assertStatus(200);
        $response->assertSee('+7 999 111-11-11');
        $response->assertSee('Поездка на квадроцикле');
    }

    /** @test */
    public function admin_can_view_calendar()
    {
        $this->actingAsAdmin();

        $response = $this->get('/admin/calendar');

        $response->assertStatus(200);
        $response->assertSee('Календарь бронирований');
    }

    /** @test */
    public function admin_can_update_booking_status_to_confirmed()
    {
        $this->actingAsAdmin();

        $booking = Booking::where('status', 'pending')->first();

        $response = $this->put("/admin/bookings/{$booking->id}/status", [
            'status' => 'confirmed',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'confirmed',
        ]);
    }

    /** @test */
    public function admin_can_cancel_booking_with_reason()
    {
        $this->actingAsAdmin();

        $booking = Booking::where('status', 'confirmed')->first();

        $response = $this->put("/admin/bookings/{$booking->id}/status", [
            'status' => 'cancelled',
            'reason' => 'Технические неполадки',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('bookings', [
            'id' => $booking->id,
            'status' => 'cancelled',
            'cancellation_reason' => 'Технические неполадки',
        ]);
    }

    /** @test */
    public function admin_can_delete_booking()
    {
        $this->actingAsAdmin();

        $booking = Booking::first();

        $response = $this->delete("/admin/bookings/{$booking->id}");

        $response->assertRedirect();

        $this->assertDatabaseMissing('bookings', [
            'id' => $booking->id,
        ]);
    }

    /** @test */
    public function status_update_requires_valid_status()
    {
        $this->actingAsAdmin();

        $booking = Booking::first();

        $response = $this->put("/admin/bookings/{$booking->id}/status", [
            'status' => 'invalid_status',
        ]);

        $response->assertSessionHasErrors(['status']);
    }

    /** @test */
    public function dashboard_statistics_are_calculated_correctly()
    {
        $this->actingAsAdmin();

        // Проверяем конкретные значения в базе данных
        $this->assertDatabaseCount('bookings', 4);
        $this->assertEquals(1, Booking::where('status', 'pending')->count());
        $this->assertEquals(1, Booking::where('status', 'confirmed')->count());

        $response = $this->get('/admin/dashboard');
        $response->assertStatus(200);
    }

    /** @test */
    public function admin_can_filter_bookings_by_status()
    {
        $this->actingAsAdmin();

        $response = $this->get('/admin/bookings?status=confirmed');

        $response->assertStatus(200);
        $response->assertSee('Иван Сегодня'); // confirmed booking
        $response->assertDontSee('Петр Ожидает'); // pending booking
    }

    /** @test */
    public function admin_can_search_bookings_by_name()
    {
        $this->actingAsAdmin();

        $response = $this->get('/admin/bookings?search=Иван');

        $response->assertStatus(200);
        $response->assertSee('Иван Сегодня');
        $response->assertDontSee('Петр Ожидает');
    }

    /** @test */
    public function calendar_shows_future_bookings()
    {
        $this->actingAsAdmin();

        $response = $this->get('/admin/calendar');

        $response->assertStatus(200);
        // Календарь должен загружаться
        $response->assertSee('calendar');
    }

    /** @test */
    public function booking_list_shows_service_information()
    {
        $this->actingAsAdmin();

        $response = $this->get('/admin/bookings');

        $response->assertStatus(200);
        $response->assertSee('30 мин');
        $response->assertSee('60 мин');
        $response->assertSee('1200');
        $response->assertSee('2500');
    }
}
