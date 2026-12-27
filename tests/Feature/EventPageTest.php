<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventPageTest extends TestCase
{
    use RefreshDatabase;

    private function createEvent(array $attributes = []): Event
    {
        return Event::factory()->create(array_merge([
            'title' => 'Web Development Workshop',
            'description' => 'Learn modern web development.',
            'starts_at' => '2027-05-15 10:00:00',
            'venue' => 'Computer Science Faculty',
            'capacity' => 30,
            'status' => 'upcoming',
            'category' => 'Social',
        ], $attributes));
    }

    private function createStudent(): User
    {
        return User::factory()->student()->create();
    }

    /**
     * Test that the event list page displays database events.
     */
    public function test_event_list_page_returns_successful_response(): void
    {
        $event = $this->createEvent();

        $response = $this->get(route('events.index'));

        $response->assertOk();
        $response->assertSee($event->title);
        $response->assertSee($event->venue);
    }

    /**
     * Test that the homepage redirects to the events listing.
     */
    public function test_homepage_redirects_to_events_listing(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/events');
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
     * Test that category filtering displays matching events.
     */
    public function test_events_can_be_filtered_by_category(): void
    {
        $academicEvent = $this->createEvent([
            'title' => 'Academic Seminar',
            'category' => 'Academic',
        ]);

        $this->createEvent([
            'title' => 'Sports Competition',
            'category' => 'Sports',
        ]);

        $response = $this->get(route('events.index', [
            'category' => 'Academic',
        ]));

        $response->assertOk();
        $response->assertSee($academicEvent->title);
        $response->assertDontSee('Sports Competition');
    }

    /**
     * Test that availability filtering excludes fully booked events.
     */
    public function test_events_can_be_filtered_by_availability(): void
    {
        $availableEvent = $this->createEvent([
            'title' => 'Available Workshop',
            'capacity' => 10,
        ]);

        $fullEvent = $this->createEvent([
            'title' => 'Fully Booked Workshop',
            'capacity' => 1,
        ]);

        Registration::factory()
            ->for($fullEvent)
            ->create();

        $response = $this->get(route('events.index', [
            'availability' => 'available',
        ]));

        $response->assertOk();
        $response->assertSee($availableEvent->title);
        $response->assertDontSee($fullEvent->title);
    }

    /**
     * Test that event availability API returns correct JSON data.
     */
    public function test_event_availability_api_returns_correct_json(): void
    {
        $event = $this->createEvent([
            'capacity' => 50,
        ]);

        Registration::factory()
            ->count(10)
            ->for($event)
            ->create();

        $response = $this->getJson(
            route('api.events.availability', $event)
        );

        $response->assertOk()
            ->assertJson([
                'event_id' => $event->id,
                'event_title' => $event->title,
                'capacity' => 50,
                'registrations_count' => 10,
                'remaining' => 40,
                'is_available' => true,
                'is_full' => false,
            ]);
    }

    /**
     * Test that a fully booked event returns zero remaining seats.
     */
    public function test_fully_booked_event_api_returns_zero_remaining_seats(): void
    {
        $event = $this->createEvent([
            'capacity' => 1,
        ]);

        Registration::factory()
            ->for($event)
            ->create();

        $response = $this->getJson(
            route('api.events.availability', $event)
        );

        $response->assertOk()
            ->assertJson([
                'capacity' => 1,
                'registrations_count' => 1,
                'remaining' => 0,
                'is_available' => false,
                'is_full' => true,
            ]);
    }

    /**
     * Test that an unknown event availability API request returns HTTP 404.
     */
    public function test_unknown_event_availability_api_returns_not_found(): void
    {
        $response = $this->getJson('/api/events/999999/availability');

        $response->assertNotFound();
    }

    /**
     * Test that invalid registration input is rejected for an authenticated student.
     */
    public function test_invalid_registration_redirects_back_with_validation_errors(): void
    {
        $event = $this->createEvent();
        $student = $this->createStudent();

        $response = $this->actingAs($student)
            ->from(route('events.show', $event))
            ->post(route('registrations.store'), [
                'event_id' => $event->id,
                'attendance_mode' => 'invalid-mode',
                'terms' => '',
            ]);

        $response->assertRedirect(route('events.show', $event));
        $response->assertSessionHasErrors([
            'attendance_mode',
            'terms',
        ]);

        $this->assertDatabaseCount('registrations', 0);
    }

    /**
     * Test that a guest cannot register for an event.
     */
    public function test_guest_cannot_register_for_an_event(): void
    {
        $event = $this->createEvent();

        $response = $this->postJson(route('registrations.store'), [
            'event_id' => $event->id,
            'attendance_mode' => 'physical',
            'terms' => true,
        ]);

        $response->assertUnauthorized();

        $this->assertDatabaseCount('registrations', 0);
    }

    /**
     * Test that valid registration is saved using the authenticated student's details.
     */
    public function test_valid_registration_is_saved_successfully(): void
    {
        $event = $this->createEvent();
        $student = $this->createStudent();

        $response = $this->actingAs($student)
            ->post(route('registrations.store'), [
                'event_id' => $event->id,
                'attendance_mode' => 'physical',
                'terms' => '1',
            ]);

        $response->assertRedirect(route('events.show', $event));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('registrations', [
            'event_id' => $event->id,
            'user_id' => $student->id,
            'name' => $student->name,
            'email' => $student->email,
            'attendance_mode' => 'physical',
        ]);
    }
}