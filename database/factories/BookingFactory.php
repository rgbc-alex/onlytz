<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\Car;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startTime = $this->faker->dateTimeBetween('+1 day', '+2 days');
        $endTime = (clone $startTime)->modify('+2 hours');

        return [
            'user_id' => User::factory(),
            'car_id' => Car::factory(),
            'start_time' => $startTime,
            'end_time' => $endTime,
        ];
    }
}
