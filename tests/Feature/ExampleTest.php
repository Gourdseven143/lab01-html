<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        Event::factory()->create([
            'title' => 'Example Campus Event',
            'description' => 'This is an example event.',
            'starts_at' => '2027-05-15 10:00:00',
            'venue' => 'Computer Science Faculty',
            'capacity' => 30,
            'status' => 'upcoming',
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Example Campus Event');
    }
}