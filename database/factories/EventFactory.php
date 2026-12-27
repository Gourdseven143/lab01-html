<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        $statuses = ['upcoming', 'ongoing', 'completed', 'cancelled'];

        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'starts_at' => fake()->dateTimeBetween(
                '-30 days',
                '+90 days'
            ),
            'venue' => fake()->randomElement([
                'Main Lecture Hall',
                'Computer Science Faculty',
                'Engineering Building',
                'Student Centre',
                'Multipurpose Hall',
            ]),
            'capacity' => fake()->numberBetween(20, 100),
            'status' => fake()->randomElement($statuses),
        ];
    }
}