<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => $this->faker->randomElement(['Поездка на квадроцикле', 'Тур на эндуро']),
            'category' => $this->faker->randomElement(['🚀 Квадроциклы', '🏍️ Эндуро']),
            'duration_minutes' => $this->faker->randomElement([30, 60, 120]),
            'price' => $this->faker->numberBetween(1000, 5000),
            'description' => $this->faker->sentence(),
        ];
    }
}
