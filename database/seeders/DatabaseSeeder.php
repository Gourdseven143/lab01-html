<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $statuses = [
            'upcoming',
            'ongoing',
            'completed',
            'cancelled',
        ];

        foreach (range(1, 12) as $number) {
            $capacity = fake()->numberBetween(20, 100);

            $event = Event::factory()->create([
                'title' => "Campus Event {$number}",
                'capacity' => $capacity,
                'status' => $statuses[($number - 1) % count($statuses)],
            ]);

            // Create registrations without exceeding event capacity.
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