<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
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

    /**
     * Create a student.
     */
    private function createStudent(): User
    {
        return User::factory()->student()->create();
    }

    /**
     * Create an organizer.
     */
    private function createOrganizer(): User
    {
        return User::factory()->organizer()->create();
    }

    /**
     * Test that the event list page displays events.
     */
    public function test_event_list_page_displays_events(): void
    {
        $event = $this->createEvent();

        $response = $this->get(route('events.index'));

        $response->assertOk();
        $response->assertSee($event->title);
        $response->assertSee($event->venue);
    }

    /**
     * Test that the event details page displays an event.
     */
    public function test_event_details_page_displays_event(): void
    {
        $event = $this->createEvent();

        $response = $this->get(route('events.show', $event));

        $response->assertOk();
        $response->assertSee($event->title);
        $response->assertSee($event->description);
    }

    /**
     * Test that an organizer can create an event.
     */
    public function test_organizer_can_create_event(): void
    {
        $organizer = $this->createOrganizer();

        $response = $this->actingAs($organizer)
            ->post(route('events.store'), [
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
            'user_id' => $organizer->id,
        ]);
    }

    /**
     * Test that invalid event data is rejected.
     */
    public function test_invalid_event_data_is_rejected(): void
    {
        $organizer = $this->createOrganizer();

        $response = $this->actingAs($organizer)
            ->post(route('events.store'), [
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

    /**
     * Test that an organizer can update their own event.
     */
    public function test_event_owner_can_update_event(): void
    {
        $event = $this->createEvent();
        $owner = $event->owner;

        $response = $this->actingAs($owner)
            ->put(route('events.update', $event), [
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
            'user_id' => $owner->id,
        ]);
    }

    /**
     * Test that an organizer cannot update another organizer's event.
     */
    public function test_organizer_cannot_update_another_organizers_event(): void
    {
        $event = $this->createEvent();
        $anotherOrganizer = $this->createOrganizer();

        $response = $this->actingAs($anotherOrganizer)
            ->put(route('events.update', $event), [
                'title' => 'Unauthorized Update',
                'description' => 'This should not be saved.',
                'starts_at' => '2027-07-20 14:00:00',
                'venue' => 'Unauthorized Venue',
                'capacity' => 40,
                'status' => 'ongoing',
                'category' => 'Academic',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Test Campus Event',
            'user_id' => $event->user_id,
        ]);
    }

    /**
     * Test that a student cannot update an event.
     */
    public function test_student_cannot_update_event(): void
    {
        $event = $this->createEvent();
        $student = $this->createStudent();

        $response = $this->actingAs($student)
            ->put(route('events.update', $event), [
                'title' => 'Unauthorized Update',
                'description' => 'This should not be saved.',
                'starts_at' => '2027-07-20 14:00:00',
                'venue' => 'Unauthorized Venue',
                'capacity' => 40,
                'status' => 'ongoing',
                'category' => 'Academic',
            ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Test Campus Event',
        ]);
    }

    /**
     * Test that event capacity cannot be lower than registrations.
     */
    public function test_event_cannot_be_updated_to_capacity_below_registrations(): void
    {
        $event = $this->createEvent([
            'capacity' => 10,
        ]);

        $owner = $event->owner;

        Registration::factory()
            ->count(5)
            ->for($event)
            ->create();

        $response = $this->actingAs($owner)
            ->from(route('events.edit', $event))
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

    /**
     * Test that an event owner can delete their event.
     */
    public function test_event_owner_can_delete_event(): void
    {
        $event = $this->createEvent();
        $owner = $event->owner;

        $response = $this->actingAs($owner)
            ->delete(route('events.destroy', $event));

        $response->assertRedirect(route('events.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('events', [
            'id' => $event->id,
        ]);
    }

    /**
     * Test that an organizer cannot delete another organizer's event.
     */
    public function test_organizer_cannot_delete_another_organizers_event(): void
    {
        $event = $this->createEvent();
        $anotherOrganizer = $this->createOrganizer();

        $response = $this->actingAs($anotherOrganizer)
            ->delete(route('events.destroy', $event));

        $response->assertForbidden();

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
        ]);
    }

    /**
     * Test that deleting an event cascades to registrations.
     */
    public function test_deleting_event_cascades_to_registrations(): void
    {
        $event = $this->createEvent();
        $owner = $event->owner;

        $registration = Registration::factory()
            ->for($event)
            ->create();

        $this->actingAs($owner)
            ->delete(route('events.destroy', $event));

        $this->assertDatabaseMissing('events', [
            'id' => $event->id,
        ]);

        $this->assertDatabaseMissing('registrations', [
            'id' => $registration->id,
        ]);
    }

    /**
     * Test that a student can register for an event.
     */
    public function test_registration_can_be_created(): void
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
        ]);
    }

    /**
     * Test that duplicate registration by the same student is rejected.
     */
    public function test_duplicate_registration_is_rejected(): void
    {
        $event = $this->createEvent();
        $student = $this->createStudent();

        Registration::factory()
            ->for($event)
            ->create([
                'user_id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
            ]);

        $response = $this->actingAs($student)
            ->post(route('registrations.store'), [
                'event_id' => $event->id,
                'attendance_mode' => 'online',
                'terms' => '1',
            ]);

        $response->assertSessionHasErrors('event_id');

        $this->assertSame(1, $event->registrations()->count());
    }

    /**
     * Test that registration is rejected when an event is full.
     */
    public function test_registration_is_rejected_when_event_is_full(): void
    {
        $event = $this->createEvent([
            'capacity' => 1,
        ]);

        Registration::factory()
            ->for($event)
            ->create();

        $student = $this->createStudent();

        $response = $this->actingAs($student)
            ->post(route('registrations.store'), [
                'event_id' => $event->id,
                'attendance_mode' => 'physical',
                'terms' => '1',
            ]);

        $response->assertSessionHasErrors('event_id');

        $this->assertSame(1, $event->registrations()->count());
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
     * Test that the registration transaction rolls back on exception.
     */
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