<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Registration>
 */
class RegistrationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'user_id' => User::factory()->student(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'attendance_mode' => fake()->randomElement([
                'physical',
                'online',
            ]),
        ];
    }
}