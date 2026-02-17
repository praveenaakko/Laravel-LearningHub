<?php

namespace Tests\Feature\Api\V1;

use Tests\TestCase;

class ApiErrorContractTest extends TestCase
{
    public function test_validation_errors_follow_standard_error_contract(): void
    {
        $response = $this->withHeaders([
            'Idempotency-Key' => 'idem-validation-1',
            'X-Request-Id' => 'req-validation-1',
        ])->postJson('/api/v1/orders', [
            'currency' => 'usd',
            'items' => [],
        ]);

        $response->assertStatus(422)
            ->assertHeader('X-Request-Id', 'req-validation-1')
            ->assertJsonPath('code', 'VALIDATION_ERROR')
            ->assertJsonPath('request_id', 'req-validation-1')
            ->assertJsonStructure([
                'code',
                'message',
                'details',
                'request_id',
            ]);
    }
}
