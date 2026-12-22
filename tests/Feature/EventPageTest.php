<?php

namespace Tests\Feature;

use Tests\TestCase;

class EventPageTest extends TestCase
{
    /**
     * Test that the event list page returns HTTP 200.
     */
    public function test_event_list_page_returns_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Upcoming Campus Events');
        $response->assertSee('Web Development Workshop');
    }

    /**
     * Test that a known event detail page returns HTTP 200.
     */
    public function test_known_event_detail_page_returns_successful_response(): void
    {
        $response = $this->get('/events/1');

        $response->assertStatus(200);
        $response->assertSee('Web Development Workshop');
        $response->assertSee('Computer Science Faculty');
    }

    /**
     * Test that an unknown event returns HTTP 404.
     */
    public function test_unknown_event_returns_not_found(): void
    {
        $response = $this->get('/events/999');

        $response->assertStatus(404);
    }

    /**
     * Test that invalid registration input is rejected.
     */
    public function test_invalid_registration_redirects_back_with_validation_errors(): void
    {
        $response = $this->from('/events/1')->post('/registrations', [
            'name' => 'Alex Tan',
            'email' => 'invalid-email',
            'event_id' => 1,
            'attendance_mode' => 'physical',
            'terms' => '1',
        ]);

        $response->assertRedirect('/events/1');
        $response->assertSessionHasErrors('email');
    }

    /**
     * Test that valid registration displays confirmation.
     */
    public function test_valid_registration_displays_confirmation_page(): void
    {
        $response = $this->post('/registrations', [
            'name' => 'Alex Tan',
            'email' => 'alex@example.com',
            'event_id' => 1,
            'attendance_mode' => 'physical',
            'terms' => '1',
        ]);

        $response->assertStatus(200);
        $response->assertSee('Registration Successful!');
        $response->assertSee('Alex Tan');
        $response->assertSee('alex@example.com');
    }
}
