<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class EventCrudTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Create a reusable event for testing.
     */
    private function createEvent(array $attributes = []): Event
    {
        return Event::factory()->create(array_merge([
            'title' => 'Test Campus Event',
            'description' => 'This is a test event.',
            'starts_at' => '2027-05-15 10:00:00',
            'venue' => 'Computer Science Faculty',
            'capacity' => 30,
            'status' => 'upcoming',
            'category' => 'Social',
        ], $attributes));
    }

    public function test_event_list_page_displays_events(): void
    {
        $event = $this->createEvent();

        $response = $this->get(route('events.index'));

        $response->assertOk();
        $response->assertSee($event->title);
        $response->assertSee($event->venue);
    }

    public function test_event_details_page_displays_event(): void
    {
        $event = $this->createEvent();

        $response = $this->get(route('events.show', $event));

        $response->assertOk();
        $response->assertSee($event->title);
        $response->assertSee($event->description);
    }

    public function test_event_can_be_created(): void
    {
        $response = $this->post(route('events.store'), [
            'title' => 'New Testing Workshop',
            'description' => 'A workshop for testing CRUD.',
            'starts_at' => '2027-06-10 09:00:00',
            'venue' => 'Main Lecture Hall',
            'capacity' => 50,
            'status' => 'upcoming',
            'category' => 'Workshop',
        ]);

        $response->assertRedirect(route('events.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('events', [
            'title' => 'New Testing Workshop',
            'venue' => 'Main Lecture Hall',
            'capacity' => 50,
            'category' => 'Workshop',
        ]);
    }

    public function test_invalid_event_data_is_rejected(): void
    {
        $response = $this->post(route('events.store'), [
            'title' => '',
            'description' => '',
            'starts_at' => 'invalid-date',
            'venue' => '',
            'capacity' => 0,
            'status' => 'invalid',
            'category' => 'InvalidCategory',
        ]);

        $response->assertSessionHasErrors([
            'title',
            'description',
            'starts_at',
            'venue',
            'capacity',
            'status',
            'category',
        ]);
    }

    public function test_event_can_be_updated(): void
    {
        $event = $this->createEvent();

        $response = $this->put(route('events.update', $event), [
            'title' => 'Updated Campus Event',
            'description' => 'Updated description.',
            'starts_at' => '2027-07-20 14:00:00',
            'venue' => 'Engineering Building',
            'capacity' => 40,
            'status' => 'ongoing',
            'category' => 'Academic',
        ]);

        $response->assertRedirect(route('events.show', $event));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Updated Campus Event',
            'capacity' => 40,
            'status' => 'ongoing',
            'category' => 'Academic',
        ]);
    }

    public function test_event_cannot_be_updated_to_capacity_below_registrations(): void
    {
        $event = $this->createEvent(['capacity' => 10]);

        Registration::factory()->count(5)->for($event)->create();

        $response = $this->from(route('events.edit', $event))
            ->put(route('events.update', $event), [
                'title' => $event->title,
                'description' => $event->description,
                'starts_at' => '2027-05-15 10:00:00',
                'venue' => $event->venue,
                'capacity' => 4,
                'status' => $event->status,
                'category' => $event->category,
            ]);

        $response->assertRedirect(route('events.edit', $event));
        $response->assertSessionHasErrors('capacity');

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'capacity' => 10,
        ]);
    }

    public function test_event_can_be_deleted(): void
    {
        $event = $this->createEvent();

        $response = $this->delete(route('events.destroy', $event));

        $response->assertRedirect(route('events.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('events', [
            'id' => $event->id,
        ]);
    }

    public function test_deleting_event_cascades_to_registrations(): void
    {
        $event = $this->createEvent();

        $registration = Registration::factory()->for($event)->create();

        $this->delete(route('events.destroy', $event));

        $this->assertDatabaseMissing('events', [
            'id' => $event->id,
        ]);

        $this->assertDatabaseMissing('registrations', [
            'id' => $registration->id,
        ]);
    }

    public function test_registration_can_be_created(): void
    {
        $event = $this->createEvent();

        $response = $this->post(route('registrations.store'), [
            'event_id' => $event->id,
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'attendance_mode' => 'physical',
            'terms' => '1',
        ]);

        $response->assertRedirect(route('events.show', $event));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('registrations', [
            'event_id' => $event->id,
            'email' => 'student@example.com',
        ]);
    }

    public function test_duplicate_registration_is_rejected(): void
    {
        $event = $this->createEvent();

        Registration::factory()->for($event)->create([
            'email' => 'duplicate@example.com',
        ]);

        $response = $this->post(route('registrations.store'), [
            'event_id' => $event->id,
            'name' => 'Another Student',
            'email' => 'duplicate@example.com',
            'attendance_mode' => 'online',
            'terms' => '1',
        ]);

        $response->assertSessionHasErrors('email');

        $this->assertSame(1, $event->registrations()->count());
    }

    public function test_registration_is_rejected_when_event_is_full(): void
    {
        $event = $this->createEvent(['capacity' => 1]);

        Registration::factory()->for($event)->create();

        $response = $this->post(route('registrations.store'), [
            'event_id' => $event->id,
            'name' => 'Another Student',
            'email' => 'another@example.com',
            'attendance_mode' => 'physical',
            'terms' => '1',
        ]);

        $response->assertSessionHasErrors('event_id');

        $this->assertSame(1, $event->registrations()->count());
    }

    public function test_registration_transaction_rolls_back_on_exception(): void
    {
        $event = $this->createEvent();

        try {
            DB::transaction(function () use ($event) {
                $event->registrations()->create([
                    'name' => 'Rollback Test',
                    'email' => 'rollback@example.com',
                    'attendance_mode' => 'physical',
                ]);

                throw new RuntimeException('Simulated transaction failure.');
            });
        } catch (RuntimeException $exception) {
            $this->assertSame(
                'Simulated transaction failure.',
                $exception->getMessage()
            );
        }

        $this->assertDatabaseMissing('registrations', [
            'email' => 'rollback@example.com',
        ]);

        $this->assertSame(0, $event->registrations()->count());
    }
}