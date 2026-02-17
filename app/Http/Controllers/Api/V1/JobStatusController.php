<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class JobStatusController
{
    public function __invoke(string $jobId): JsonResponse
    {
        $status = Cache::get("jobs:status:{$jobId}", [
            'status' => 'unknown',
            'updated_at' => now()->toIso8601String(),
        ]);

        return response()->json([
            'job_id' => $jobId,
            'state' => $status['status'],
            'updated_at' => $status['updated_at'],
        ]);
    }
}
