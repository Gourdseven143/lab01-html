<?php

namespace Tests\Feature\Api\V1;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventApiTest extends TestCase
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

    public function test_v1_events_api_returns_resource_collection_and_pagination(): void
    {
        $event = $this->createEvent();

        $this->getJson('/api/v1/events')
            ->assertOk()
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
                'links',
                'meta' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                ],
            ])
            ->assertJsonPath('data.0.id', $event->id)
            ->assertJsonPath('data.0.remaining', 30)
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('meta.per_page', 10);
    }

    public function test_v1_events_api_returns_iso8601_date(): void
    {
        $event = $this->createEvent();

        $response = $this->getJson('/api/v1/events');

        $response->assertOk();

        $date = $response->json('data.0.starts_at');

        $this->assertNotNull($date);
        $this->assertStringContainsString('T', $date);
        $this->assertStringContainsString('+', $date);
    }

    public function test_v1_events_api_can_filter_by_category(): void
    {
        $academicEvent = $this->createEvent([
            'category' => 'Academic',
        ]);

        $this->createEvent([
            'category' => 'Sports',
        ]);

        $this->getJson('/api/v1/events?category=Academic')
            ->assertOk()
            ->assertJsonPath('data.0.id', $academicEvent->id)
            ->assertJsonPath('meta.total', 1);
    }

    public function test_v1_events_api_can_sort_by_title(): void
    {
        $this->createEvent(['title' => 'Zebra Workshop']);
        $firstEvent = $this->createEvent(['title' => 'Academic Seminar']);

        $this->getJson('/api/v1/events?sort=title&direction=asc')
            ->assertOk()
            ->assertJsonPath('data.0.id', $firstEvent->id);
    }

    public function test_v1_events_api_rejects_unsupported_sort_field(): void
    {
        $this->createEvent();

        $this->getJson('/api/v1/events?sort=password')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('sort');
    }

    public function test_v1_events_api_rejects_invalid_page_size(): void
    {
        $this->getJson('/api/v1/events?per_page=100')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('per_page');
    }

    public function test_v1_events_api_returns_single_event(): void
    {
        $event = $this->createEvent();

        $this->getJson("/api/v1/events/{$event->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $event->id)
            ->assertJsonPath('data.title', $event->title)
            ->assertJsonPath('data.registrations_count', 0);
    }

    public function test_v1_events_api_returns_404_for_unknown_event(): void
    {
        $this->getJson('/api/v1/events/999999')
            ->assertNotFound();
    }

    public function test_v1_events_api_includes_registration_availability(): void
    {
        $event = $this->createEvent([
            'capacity' => 1,
        ]);

        Registration::factory()
            ->for($event)
            ->create();

        $this->getJson('/api/v1/events')
            ->assertOk()
            ->assertJsonPath('data.0.remaining', 0)
            ->assertJsonPath('data.0.is_available', false);
    }
}