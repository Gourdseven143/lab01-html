<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create an event for testing.
     */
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

    /**
     * Test that the events API returns paginated JSON data.
     */
    public function test_events_api_returns_paginated_json(): void
    {
        $event = $this->createEvent();

        $response = $this->getJson(route('api.events.index'));

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'description',
                        'starts_at',
                        'venue',
                        'capacity',
                        'status',
                        'category',
                        'registrations_count',
                        'remaining',
                        'is_available',
                    ],
                ],
                'current_page',
                'last_page',
                'per_page',
                'total',
            ])
            ->assertJsonPath('data.0.id', $event->id)
            ->assertJsonPath('data.0.title', $event->title)
            ->assertJsonPath('data.0.remaining', 30)
            ->assertJsonPath('data.0.is_available', true)
            ->assertJsonPath('total', 1);
    }

    /**
     * Test that the events API filters by category.
     */
    public function test_events_api_can_filter_by_category(): void
    {
        $academicEvent = $this->createEvent([
            'title' => 'Academic Seminar',
            'category' => 'Academic',
        ]);

        $this->createEvent([
            'title' => 'Sports Competition',
            'category' => 'Sports',
        ]);

        $response = $this->getJson(
            route('api.events.index', [
                'category' => 'Academic',
            ])
        );

        $response->assertOk()
            ->assertJsonPath('data.0.id', $academicEvent->id)
            ->assertJsonPath('total', 1);
    }

    /**
     * Test that the events API searches by title or venue.
     */
    public function test_events_api_can_search_by_title_or_venue(): void
    {
        $matchingEvent = $this->createEvent([
            'title' => 'Programming Workshop',
            'venue' => 'Main Lecture Hall',
        ]);

        $this->createEvent([
            'title' => 'Sports Competition',
            'venue' => 'Sports Centre',
        ]);

        $response = $this->getJson(
            route('api.events.index', [
                'search' => 'Programming',
            ])
        );

        $response->assertOk()
            ->assertJsonPath('data.0.id', $matchingEvent->id)
            ->assertJsonPath('total', 1);
    }

    /**
     * Test that availability filtering excludes fully booked events.
     */
    public function test_events_api_can_filter_available_events(): void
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

        $response = $this->getJson(
            route('api.events.index', [
                'availability' => 'available',
            ])
        );

        $response->assertOk()
            ->assertJsonPath('data.0.id', $availableEvent->id)
            ->assertJsonPath('total', 1);
    }

    /**
     * Test that the API can return fully booked events.
     */
    public function test_events_api_can_filter_fully_booked_events(): void
    {
        $event = $this->createEvent([
            'capacity' => 1,
        ]);

        Registration::factory()
            ->for($event)
            ->create();

        $response = $this->getJson(
            route('api.events.index', [
                'availability' => 'full',
            ])
        );

        $response->assertOk()
            ->assertJsonPath('data.0.id', $event->id)
            ->assertJsonPath('data.0.remaining', 0)
            ->assertJsonPath('data.0.is_available', false)
            ->assertJsonPath('total', 1);
    }

    /**
     * Test that a successful JSON registration returns HTTP 201.
     */
    public function test_json_registration_is_saved_successfully(): void
    {
        $event = $this->createEvent([
            'capacity' => 10,
        ]);

        $response = $this->postJson(route('registrations.store'), [
            'name' => 'Alex Tan',
            'email' => 'alex@example.com',
            'event_id' => $event->id,
            'attendance_mode' => 'physical',
            'terms' => true,
        ]);

        $response->assertCreated()
            ->assertJson([
                'message' => 'Registration submitted successfully.',
                'event' => [
                    'id' => $event->id,
                    'capacity' => 10,
                    'registrations_count' => 1,
                    'remaining' => 9,
                    'is_available' => true,
                ],
            ]);

        $this->assertDatabaseHas('registrations', [
            'event_id' => $event->id,
            'name' => 'Alex Tan',
            'email' => 'alex@example.com',
            'attendance_mode' => 'physical',
        ]);
    }

    /**
     * Test that invalid JSON registration returns HTTP 422.
     */
    public function test_invalid_json_registration_returns_validation_errors(): void
    {
        $event = $this->createEvent();

        $response = $this->postJson(route('registrations.store'), [
            'name' => '',
            'email' => 'invalid-email',
            'event_id' => $event->id,
            'attendance_mode' => 'invalid',
            'terms' => false,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name',
                'email',
                'attendance_mode',
                'terms',
            ]);

        $this->assertDatabaseCount('registrations', 0);
    }

    /**
     * Test that duplicate JSON registration is rejected.
     */
    public function test_duplicate_json_registration_returns_validation_error(): void
    {
        $event = $this->createEvent();

        Registration::factory()
            ->for($event)
            ->create([
                'email' => 'alex@example.com',
            ]);

        $response = $this->postJson(route('registrations.store'), [
            'name' => 'Alex Tan',
            'email' => 'alex@example.com',
            'event_id' => $event->id,
            'attendance_mode' => 'physical',
            'terms' => true,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->assertDatabaseCount('registrations', 1);
    }

    /**
     * Test that registration for a fully booked event is rejected.
     */
    public function test_json_registration_for_full_event_returns_validation_error(): void
    {
        $event = $this->createEvent([
            'capacity' => 1,
        ]);

        Registration::factory()
            ->for($event)
            ->create();

        $response = $this->postJson(route('registrations.store'), [
            'name' => 'Alex Tan',
            'email' => 'newuser@example.com',
            'event_id' => $event->id,
            'attendance_mode' => 'physical',
            'terms' => true,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('event_id');

        $this->assertDatabaseCount('registrations', 1);
    }
}