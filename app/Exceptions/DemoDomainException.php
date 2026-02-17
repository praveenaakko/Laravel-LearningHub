<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class DemoDomainException extends Exception
{
    /**
     * @param  array<string, mixed>  $context
     */
    public function __construct(
        string $message = 'Domain rule violation occurred.',
        private readonly array $context = []
    ) {
        parent::__construct($message);
    }

    public function report(): void
    {
        Log::warning('DemoDomainException reported.', [
            'message' => $this->getMessage(),
            'context' => $this->context,
        ]);
    }

    public function render(Request $request): Response|JsonResponse
    {
        if ($request->is('api/*')) {
            return response()->json([
                'code' => 'DOMAIN_RULE_VIOLATION',
                'message' => $this->getMessage(),
                'details' => $this->context,
                'request_id' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id'),
            ], 409);
        }

        return response()->view('topics.errors.custom', [
            'title' => 'Domain Exception',
            'message' => $this->getMessage(),
            'context' => $this->context,
        ], 409);
    }
}
