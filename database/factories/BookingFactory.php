<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class BookingFactory extends Factory
{
    public function definition()
    {
        $start = Carbon::now()->addDays(rand(1, 30))->setTime(rand(9, 18), rand(0, 1) ? 0 : 30, 0);

        return [
            'service_id' => Service::factory(),
            'name' => $this->faker->name,
            'phone' => '+7 999 ' . $this->faker->numerify('###-##-##'),
            'start_time' => $start,
            'end_time' => $start->copy()->addMinutes(60),
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'completed', 'cancelled']),
            'admin_notes' => $this->faker->optional(0.3)->sentence(),
            'cancellation_reason' => $this->faker->optional(0.2)->sentence(),
        ];
    }

    public function pending()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'pending',
            ];
        });
    }

    public function confirmed()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'confirmed',
            ];
        });
    }

    public function completed()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'completed',
                'start_time' => Carbon::now()->subDays(rand(1, 30)),
                'end_time' => Carbon::now()->subDays(rand(1, 30))->addHours(1),
            ];
        });
    }

    public function cancelled()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'cancelled',
                'cancellation_reason' => $this->faker->sentence(),
            ];
        });
    }
}
