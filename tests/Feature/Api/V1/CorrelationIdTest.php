<?php

namespace Tests\Feature\Api\V1;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CorrelationIdTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_success_response_contains_correlation_id(): void
    {
        $response = $this->getJson('/api/v1/events');

        $response->assertOk()
            ->assertHeader('X-Correlation-ID');

        $correlationId = $response->headers->get('X-Correlation-ID');

        $this->assertTrue(Str::isUuid($correlationId));
    }

    public function test_valid_incoming_correlation_id_is_preserved(): void
    {
        $correlationId = (string) Str::uuid();

        $response = $this->withHeader(
            'X-Correlation-ID',
            $correlationId
        )->getJson('/api/v1/events');

        $response->assertOk()
            ->assertHeader('X-Correlation-ID', $correlationId);
    }

    public function test_unauthenticated_api_error_has_standard_format(): void
    {
        $response = $this->getJson('/api/v1/user');

        $response->assertUnauthorized()
            ->assertJsonPath('error.code', 'UNAUTHENTICATED')
            ->assertJsonPath('message', 'Unauthenticated.')
            ->assertJsonStructure([
                'message',
                'error' => ['code', 'details'],
                'correlation_id',
            ])
            ->assertHeader('X-Correlation-ID');

        $this->assertSame(
            $response->headers->get('X-Correlation-ID'),
            $response->json('correlation_id')
        );
    }

    public function test_not_found_api_error_has_standard_format(): void
    {
        $response = $this->getJson('/api/v1/events/999999');

        $response->assertNotFound()
            ->assertJsonPath('error.code', 'RESOURCE_NOT_FOUND')
            ->assertJsonStructure([
                'message',
                'error' => ['code', 'details'],
                'correlation_id',
            ])
            ->assertHeader('X-Correlation-ID');
    }

    public function test_validation_api_error_has_standard_format(): void
    {
        $response = $this->getJson('/api/v1/events?sort=password');

        $response->assertUnprocessable()
            ->assertJsonPath('error.code', 'VALIDATION_ERROR')
            ->assertJsonValidationErrors('sort')
            ->assertJsonStructure([
                'message',
                'error' => ['code', 'details'],
                'errors',
                'correlation_id',
            ])
            ->assertHeader('X-Correlation-ID');
    }
}