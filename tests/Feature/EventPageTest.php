<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventPageTest extends TestCase
{
    use RefreshDatabase;

    private function createEvent(): Event
    {
        return Event::factory()->create([
            'title' => 'Web Development Workshop',
            'description' => 'Learn modern web development.',
            'starts_at' => '2027-05-15 10:00:00',
            'venue' => 'Computer Science Faculty',
            'capacity' => 30,
            'status' => 'upcoming',
        ]);
    }

    /**
     * Test that the event list page displays database events.
     */
    public function test_event_list_page_returns_successful_response(): void
    {
        $event = $this->createEvent();

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee($event->title);
        $response->assertSee($event->venue);
    }

    /**
     * Test that a known event detail page returns HTTP 200.
     */
    public function test_known_event_detail_page_returns_successful_response(): void
    {
        $event = $this->createEvent();

        $response = $this->get(route('events.show', $event));

        $response->assertOk();
        $response->assertSee($event->title);
        $response->assertSee($event->venue);
    }

    /**
     * Test that an unknown event returns HTTP 404.
     */
    public function test_unknown_event_returns_not_found(): void
    {
        $response = $this->get('/events/999');

        $response->assertNotFound();
    }

    /**
     * Test that invalid registration input is rejected.
     */
    public function test_invalid_registration_redirects_back_with_validation_errors(): void
    {
        $event = $this->createEvent();

        $response = $this->from(route('events.show', $event))
            ->post(route('registrations.store'), [
                'name' => 'Alex Tan',
                'email' => 'invalid-email',
                'event_id' => $event->id,
                'attendance_mode' => 'physical',
                'terms' => '1',
            ]);

        $response->assertRedirect(route('events.show', $event));
        $response->assertSessionHasErrors('email');

        $this->assertDatabaseCount('registrations', 0);
    }

    /**
     * Test that valid registration is saved and redirects to event details.
     */
    public function test_valid_registration_is_saved_successfully(): void
    {
        $event = $this->createEvent();

        $response = $this->post(route('registrations.store'), [
            'name' => 'Alex Tan',
            'email' => 'alex@example.com',
            'event_id' => $event->id,
            'attendance_mode' => 'physical',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('events.show', $event));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('registrations', [
            'event_id' => $event->id,
            'name' => 'Alex Tan',
            'email' => 'alex@example.com',
            'attendance_mode' => 'physical',
        ]);
    }
}