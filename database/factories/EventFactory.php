<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->organizer(),

            'title' => fake()->sentence(4),

            'description' => fake()->paragraph(),

            'starts_at' => fake()->dateTimeBetween('-30 days', '+90 days'),

            'venue' => fake()->randomElement([
                'Faculty of Computer Science',
                'Faculty of Engineering',
                'Main Auditorium',
                'Student Centre',
                'Sports Complex',
            ]),

            'capacity' => fake()->numberBetween(20, 100),

            'status' => fake()->randomElement([
                'upcoming',
                'ongoing',
                'completed',
                'cancelled',
            ]),

            'category' => fake()->randomElement([
                'Academic',
                'Workshop',
                'Sports',
                'Social',
                'Cultural',
            ]),
        ];
    }
}