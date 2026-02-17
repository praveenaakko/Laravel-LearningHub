<?php

namespace Tests\Feature\Api\V1;

use App\Application\Support\LaravelRequestContext;
use App\Contracts\RequestContext;
use Tests\TestCase;

class ArchitectureConceptsTest extends TestCase
{
    public function test_architecture_context_endpoint_resolves_contract_binding(): void
    {
        $response = $this->withHeaders([
            'X-Request-Id' => 'req-architecture-001',
        ])->getJson('/api/v1/architecture/context');

        $response->assertOk()
            ->assertJsonPath('contract', RequestContext::class)
            ->assertJsonPath('implementation', LaravelRequestContext::class)
            ->assertJsonPath('trace.request_id', 'req-architecture-001')
            ->assertJsonStructure([
                'contract',
                'implementation',
                'trace' => ['request_id', 'user_agent'],
            ]);
    }
}
