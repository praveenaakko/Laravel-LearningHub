<?php

namespace Tests\Feature\Api\V1;

use Tests\TestCase;

class ApiContractTest extends TestCase
{
    public function test_health_endpoint_uses_v1_path_and_request_id_header(): void
    {
        $response = $this->withHeaders([
            'X-Request-Id' => 'req-master-001',
        ])->getJson('/api/v1/health');

        $response->assertOk()
            ->assertHeader('X-Request-Id', 'req-master-001')
            ->assertJsonStructure([
                'status',
                'version',
                'timestamp',
            ]);
    }

    public function test_orders_endpoint_requires_idempotency_key(): void
    {
        $payload = [
            'customer_id' => '4f90c77a-f58d-422d-a37c-33ec0435af14',
            'currency' => 'usd',
            'items' => [
                [
                    'sku' => 'SKU-001',
                    'quantity' => 1,
                    'unit_price' => 49.99,
                ],
            ],
        ];

        $response = $this->postJson('/api/v1/orders', $payload);

        $response->assertStatus(400)
            ->assertJsonStructure([
                'code',
                'message',
                'details',
                'request_id',
            ]);
    }

    public function test_orders_endpoint_replays_same_result_for_same_idempotency_key(): void
    {
        $payload = [
            'customer_id' => '4f90c77a-f58d-422d-a37c-33ec0435af14',
            'currency' => 'usd',
            'items' => [
                [
                    'sku' => 'SKU-001',
                    'quantity' => 1,
                    'unit_price' => 49.99,
                ],
            ],
        ];

        $first = $this->withHeaders([
            'Idempotency-Key' => 'idem-abc-123',
        ])->postJson('/api/v1/orders', $payload);

        $second = $this->withHeaders([
            'Idempotency-Key' => 'idem-abc-123',
        ])->postJson('/api/v1/orders', $payload);

        $first->assertStatus(202)
            ->assertJsonStructure(['order_id', 'job_id', 'status', 'meta'])
            ->assertHeader('Location');

        $second->assertStatus(202)
            ->assertHeader('X-Idempotent-Replay', 'true')
            ->assertJson($first->json());
    }

    public function test_jobs_status_endpoint_returns_contract_shape(): void
    {
        $response = $this->getJson('/api/v1/jobs/9e648b84-0ec7-40ce-b7ab-fd5ef632f624');

        $response->assertOk()
            ->assertJsonStructure([
                'job_id',
                'state',
                'updated_at',
            ]);
    }
}
