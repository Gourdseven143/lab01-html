<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AccessMatrixTest extends TestCase
{
    use RefreshDatabase;

    private function createStudent(): User
    {
        return User::factory()->student()->create();
    }

    private function createOrganizer(): User
    {
        return User::factory()->organizer()->create();
    }

    private function createEvent(): Event
    {
        return Event::factory()->create();
    }

    private function validEventData(): array
    {
        return [
            'title' => 'Access Matrix Test Event',
            'description' => 'Testing event authorization.',
            'starts_at' => '2027-06-10 09:00:00',
            'venue' => 'Main Lecture Hall',
            'capacity' => 50,
            'status' => 'upcoming',
            'category' => 'Workshop',
        ];
    }

    public function test_guest_cannot_directly_access_event_management_endpoints(): void
    {
        $event = $this->createEvent();

        // Guest cannot access the event creation page.
        $this->getJson(route('events.create'))
            ->assertUnauthorized();

        // Guest cannot create an event.
        $this->postJson(
            route('events.store'),
            $this->validEventData()
        )->assertUnauthorized();

        // Guest cannot access the event editing page.
        $this->getJson(route('events.edit', $event))
            ->assertUnauthorized();

        // Guest cannot update an event.
        $this->putJson(
            route('events.update', $event),
            $this->validEventData()
        )->assertUnauthorized();

        // Guest cannot delete an event.
        $this->deleteJson(route('events.destroy', $event))
            ->assertUnauthorized();

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => $event->title,
        ]);
    }

    public function test_student_cannot_create_event(): void
    {
        $student = $this->createStudent();

        $response = $this->actingAs($student)
            ->postJson(
                route('events.store'),
                $this->validEventData()
            );

        $response->assertForbidden();

        $this->assertDatabaseMissing('events', [
            'title' => 'Access Matrix Test Event',
        ]);
    }

    public function test_organizer_cannot_register_for_an_event(): void
    {
        $organizer = $this->createOrganizer();
        $event = $this->createEvent();

        $response = $this->actingAs($organizer)
            ->postJson(route('registrations.store'), [
                'event_id' => $event->id,
                'attendance_mode' => 'physical',
                'terms' => true,
            ]);

        $response->assertForbidden();

        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_student_cannot_delete_an_event(): void
    {
        $student = $this->createStudent();
        $event = $this->createEvent();

        $response = $this->actingAs($student)
            ->deleteJson(route('events.destroy', $event));

        $response->assertForbidden();

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
        ]);
    }

    public function test_student_can_only_view_their_own_registration_through_policy(): void
    {
        $studentA = $this->createStudent();
        $studentB = $this->createStudent();

        $event = $this->createEvent();

        $registrationB = Registration::factory()
            ->for($event)
            ->create([
                'user_id' => $studentB->id,
                'name' => $studentB->name,
                'email' => $studentB->email,
            ]);

        // Student B can view their own registration.
        $this->assertTrue(
            Gate::forUser($studentB)->allows('view', $registrationB)
        );

        // Student A cannot view Student B's registration.
        $this->assertFalse(
            Gate::forUser($studentA)->allows('view', $registrationB)
        );

        // An organizer cannot view a student's registration.
        $organizer = $this->createOrganizer();

        $this->assertFalse(
            Gate::forUser($organizer)->allows('view', $registrationB)
        );
    }
}