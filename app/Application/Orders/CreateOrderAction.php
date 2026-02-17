<?php

namespace App\Application\Orders;

use Illuminate\Support\Facades\Cache;
use Symfony\Component\Uid\Uuid;

class CreateOrderAction
{
    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    public function __invoke(array $payload): array
    {
        $orderId = Uuid::v4()->toRfc4122();
        $jobId = Uuid::v4()->toRfc4122();

        Cache::put("jobs:status:{$jobId}", [
            'status' => 'queued',
            'updated_at' => now()->toIso8601String(),
        ], now()->addHours(1));

        return [
            'order_id' => $orderId,
            'job_id' => $jobId,
            'status' => 'accepted',
            'meta' => [
                'currency' => strtoupper((string) ($payload['currency'] ?? 'USD')),
                'items_count' => count($payload['items'] ?? []),
            ],
        ];
    }
}
