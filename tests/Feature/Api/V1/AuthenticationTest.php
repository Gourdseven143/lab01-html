<?php

namespace Tests\Feature\Api\V1;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Send a request from the configured SPA origin.
     */
    private function postStatefulJson(string $uri, array $data = [])
    {
        return $this->withHeader('Origin', 'http://127.0.0.1:8000')
            ->postJson($uri, $data);
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'student@example.com',
            'password' => 'password123',
        ]);

        $this->postStatefulJson('/api/v1/login', [
            'email' => 'student@example.com',
            'password' => 'password123',
        ])
            ->assertOk()
            ->assertJsonPath('message', 'Login successful.')
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.email', 'student@example.com');

        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_login_regenerates_session_id(): void
    {
        $user = User::factory()->create([
            'email' => 'student@example.com',
            'password' => 'password123',
        ]);

        $session = app('session')->driver();
        $session->start();

        $oldSessionId = $session->getId();

        $this->postStatefulJson('/api/v1/login', [
            'email' => 'student@example.com',
            'password' => 'password123',
        ])->assertOk();

        $newSessionId = $session->getId();

        $this->assertNotSame($oldSessionId, $newSessionId);
        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_login_rejects_invalid_credentials_with_generic_message(): void
    {
        User::factory()->create([
            'email' => 'student@example.com',
            'password' => 'password123',
        ]);

        $response = $this->postStatefulJson('/api/v1/login', [
            'email' => 'student@example.com',
            'password' => 'wrong-password',
        ]);

        $response
            ->assertUnauthorized()
            ->assertJsonPath(
                'message',
                'The provided credentials are incorrect.'
            );

        $this->assertGuest('web');
    }

    public function test_login_rejects_nonexistent_email_with_same_message(): void
    {
        $response = $this->postStatefulJson('/api/v1/login', [
            'email' => 'unknown@example.com',
            'password' => 'password123',
        ]);

        $response
            ->assertUnauthorized()
            ->assertJsonPath(
                'message',
                'The provided credentials are incorrect.'
            );

        $this->assertGuest('web');
    }

    public function test_authenticated_user_can_view_own_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'web')
            ->getJson('/api/v1/user')
            ->assertOk()
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.email', $user->email);
    }

    public function test_guest_cannot_view_authenticated_user_profile(): void
    {
        $this->getJson('/api/v1/user')
            ->assertUnauthorized();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'web');

        $this->postStatefulJson('/api/v1/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Logout successful.');

        $this->assertGuest('web');
    }

    public function test_logout_invalidates_session_and_removes_session_data(): void
    {
        $user = User::factory()->create();

        $this->withSession([
            'test_marker' => 'session-data',
        ]);

        $session = app('session')->driver();
        $session->start();

        $oldSessionId = $session->getId();

        $this->actingAs($user, 'web');

        $this->postStatefulJson('/api/v1/logout')
            ->assertOk();

        $newSessionId = $session->getId();

        $this->assertNotSame($oldSessionId, $newSessionId);
$this->assertNull($session->get('test_marker'));
$this->assertGuest('web');

// Clear cached authentication guards to simulate a fresh request.
$this->app['auth']->forgetGuards();

$this->getJson('/api/v1/user')
    ->assertUnauthorized();
    }
}