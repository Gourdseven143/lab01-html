<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            'upcoming',
            'ongoing',
            'completed',
            'cancelled',
        ];

        $categories = [
            'Academic',
            'Workshop',
            'Sports',
            'Social',
            'Cultural',
        ];

        foreach (range(1, 12) as $number) {
            $capacity = fake()->numberBetween(20, 100);

            $event = Event::factory()->create([
                'title' => "Campus Event {$number}",
                'capacity' => $capacity,
                'status' => $statuses[
                    ($number - 1) % count($statuses)
                ],
                'category' => $categories[
                    ($number - 1) % count($categories)
                ],
            ]);

            // Generate registrations without exceeding capacity.
            $registrationCount = fake()->numberBetween(
                0,
                $capacity
            );

            Registration::factory()
                ->count($registrationCount)
                ->for($event)
                ->create();
        }
    }
}