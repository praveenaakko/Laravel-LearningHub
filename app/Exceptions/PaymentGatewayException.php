<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class PaymentGatewayException extends Exception
{
    /**
     * @param  array<string, mixed>  $context
     */
    public function __construct(
        string $message = 'Payment gateway error.',
        private readonly array $context = []
    ) {
        parent::__construct($message);
    }

    public function report(): void
    {
        Log::channel('payments')->error('PaymentGatewayException reported.', [
            'message' => $this->getMessage(),
            'context' => $this->context,
        ]);

        Log::channel('stack')->error('Payment exception mirrored to stack channel.', [
            'message' => $this->getMessage(),
            'context' => $this->context,
        ]);
    }

    public function render(Request $request): Response|JsonResponse
    {
        if ($request->is('api/*')) {
            return response()->json([
                'code' => 'PAYMENT_ERROR',
                'message' => $this->getMessage(),
                'details' => $this->context,
                'request_id' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id'),
            ], 502);
        }

        return response()->view('topics.logging.exception', [
            'title' => 'Payment Exception',
            'message' => $this->getMessage(),
            'context' => $this->context,
        ], 502);
    }
}
