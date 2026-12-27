<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Cookie;
use Tests\Support\ForceCsrfVerification;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    private function validEventData(): array
    {
        return [
            'title' => 'Security Test Event',
            'description' => 'A valid event description.',
            'starts_at' => '2027-06-10 09:00:00',
            'venue' => 'Main Lecture Hall',
            'capacity' => 50,
            'category' => 'Workshop',
            'status' => 'upcoming',
        ];
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        $this->withHeader('Origin', 'http://127.0.0.1:8000');

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->postJson('/api/v1/login', [
                'email' => 'unknown@example.com',
                'password' => 'wrong-password',
            ])->assertUnauthorized();
        }

        $this->postJson('/api/v1/login', [
            'email' => 'unknown@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }

    public function test_event_creation_rejects_description_over_5000_characters(): void
    {
        $organizer = User::factory()->organizer()->create();

        $data = $this->validEventData();
        $data['description'] = str_repeat('A', 5001);

        $response = $this->actingAs($organizer)
            ->postJson(route('events.store'), $data);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('description');

        $this->assertDatabaseMissing('events', [
            'title' => 'Security Test Event',
        ]);
    }

    public function test_event_update_rejects_description_over_5000_characters(): void
    {
        $organizer = User::factory()->organizer()->create();

        $event = Event::factory()->create([
            'user_id' => $organizer->id,
            'description' => 'Original description.',
        ]);

        $data = $this->validEventData();
        $data['description'] = str_repeat('A', 5001);

        $response = $this->actingAs($organizer)
            ->putJson(route('events.update', $event), $data);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('description');

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'description' => 'Original description.',
        ]);
    }

    public function test_organizer_cannot_update_another_organizers_event_by_changing_event_id(): void
    {
        $organizerA = User::factory()->organizer()->create();
        $organizerB = User::factory()->organizer()->create();

        $event = Event::factory()->create([
            'user_id' => $organizerB->id,
            'title' => 'Organizer B Private Event',
        ]);

        $data = $this->validEventData();
        $data['title'] = 'Unauthorized Modified Event';

        $response = $this->actingAs($organizerA)
            ->putJson(route('events.update', $event->id), $data);

        $response->assertForbidden();

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'user_id' => $organizerB->id,
            'title' => 'Organizer B Private Event',
        ]);

        $this->assertDatabaseMissing('events', [
            'id' => $event->id,
            'title' => 'Unauthorized Modified Event',
        ]);
    }

    public function test_organizer_cannot_delete_another_organizers_event_by_changing_event_id(): void
    {
        $organizerA = User::factory()->organizer()->create();
        $organizerB = User::factory()->organizer()->create();

        $event = Event::factory()->create([
            'user_id' => $organizerB->id,
        ]);

        $response = $this->actingAs($organizerA)
            ->deleteJson(route('events.destroy', $event->id));

        $response->assertForbidden();

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'user_id' => $organizerB->id,
        ]);
    }

    public function test_registration_ignores_forged_user_identity_fields(): void
    {
        $student = User::factory()->student()->create();

        $anotherStudent = User::factory()->student()->create([
            'name' => 'Another Student',
            'email' => 'another-student@example.com',
        ]);

        $event = Event::factory()->create([
            'capacity' => 50,
        ]);

        $response = $this->actingAs($student)
            ->postJson(route('registrations.store'), [
                'event_id' => $event->id,
                'attendance_mode' => 'physical',
                'terms' => true,
                'user_id' => $anotherStudent->id,
                'name' => 'Another Student',
                'email' => 'another-student@example.com',
            ]);

        $response->assertCreated();

        $this->assertDatabaseHas('registrations', [
            'event_id' => $event->id,
            'user_id' => $student->id,
            'name' => $student->name,
            'email' => $student->email,
            'attendance_mode' => 'physical',
        ]);

        $this->assertDatabaseMissing('registrations', [
            'event_id' => $event->id,
            'user_id' => $anotherStudent->id,
        ]);
    }

    public function test_post_request_without_csrf_token_is_rejected(): void
    {
        $this->app->singleton(
            ForceCsrfVerification::class,
            function ($app) {
                return new ForceCsrfVerification(
                    $app,
                    $app['encrypter']
                );
            }
        );

        Route::middleware('web')
            ->post('/_security/csrf-probe', function () {
                return response()->noContent();
            })
            ->middleware(ForceCsrfVerification::class);

        // No CSRF token is supplied.
        $response = $this->post('/_security/csrf-probe');

        $response->assertStatus(419);
    }

    public function test_session_cookie_has_secure_http_only_and_same_site_attributes(): void
    {
        config([
            'session.secure' => true,
            'session.http_only' => true,
            'session.same_site' => 'lax',
        ]);

        $response = $this->get('/explorer');

        $response->assertOk();

        $sessionCookieName = config('session.cookie');

        $sessionCookie = collect(
            $response->headers->getCookies()
        )->first(
            fn (Cookie $cookie) => $cookie->getName() === $sessionCookieName
        );

        $this->assertNotNull(
            $sessionCookie,
            'The session cookie should be present in the response.'
        );

        $this->assertTrue(
            $sessionCookie->isSecure(),
            'The session cookie must have the Secure attribute.'
        );

        $this->assertTrue(
            $sessionCookie->isHttpOnly(),
            'The session cookie must have the HttpOnly attribute.'
        );

        $this->assertSame(
            Cookie::SAMESITE_LAX,
            $sessionCookie->getSameSite(),
            'The session cookie must use SameSite=Lax.'
        );
    }
}