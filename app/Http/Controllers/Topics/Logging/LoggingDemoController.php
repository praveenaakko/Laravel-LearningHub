<?php

namespace App\Http\Controllers\Topics\Logging;

use App\Exceptions\PaymentGatewayException;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class LoggingDemoController extends Controller
{
    public function index(Request $request): View
    {
        return view('topics.logging.index', [
            'title' => 'Logging Demo',
            'requestId' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id'),
        ]);
    }

    public function levels(Request $request): RedirectResponse
    {
        $context = [
            'module' => 'logging-demo',
            'request_id' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id'),
            'actor' => 'web-user',
        ];

        Log::debug('Demo debug log written.', $context);
        Log::info('Demo info log written.', $context);
        Log::notice('Demo notice log written.', $context);
        Log::warning('Demo warning log written.', $context);
        Log::error('Demo error log written.', $context);
        Log::critical('Demo critical log written.', $context);

        return back()->with('status', 'Logged all standard levels to default/stack channel.');
    }

    public function context(Request $request): RedirectResponse
    {
        $requestId = $request->attributes->get('request_id') ?? $request->header('X-Request-Id');

        Log::withContext([
            'request_id' => $requestId,
            'module' => 'logging-demo',
        ]);

        Log::channel('single')->info('Single channel context example.', [
            'feature' => 'withContext',
            'user_id' => 101,
        ]);

        Log::channel('daily')->warning('Daily channel context example.', [
            'feature' => 'daily-rotation',
            'user_id' => 101,
        ]);

        return back()->with('status', 'Logged context data to single and daily channels.');
    }

    public function payments(Request $request): RedirectResponse
    {
        Log::channel('payments')->info('Payment authorization attempt.', [
            'payment_id' => 'pay_' . now()->format('His'),
            'amount' => 4999,
            'currency' => 'USD',
            'status' => 'authorized',
            'meta' => [
                'processor' => 'demo-gateway',
                'request_id' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id'),
            ],
        ]);

        return back()->with('status', 'Logged structured payment event to payments channel (JSON formatter).');
    }

    public function throwException(): never
    {
        throw new PaymentGatewayException('Payment provider timeout.', [
            'provider' => 'demo-gateway',
            'operation' => 'charge',
            'retryable' => true,
        ]);
    }

    public function apiError(Request $request): JsonResponse
    {
        Log::channel('stack')->error('API error demo triggered.', [
            'path' => $request->path(),
            'method' => $request->method(),
            'request_id' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id'),
            'payload' => $request->all(),
        ]);

        return response()->json([
            'code' => 'API_LOGGED_ERROR',
            'message' => 'API error logged successfully.',
            'details' => [
                'hint' => 'Check stack, single, and daily logs for this request_id.',
            ],
            'request_id' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id'),
        ], 500);
    }

    public function apiStructured(Request $request): JsonResponse
    {
        Log::channel('payments')->info('Structured JSON log example.', [
            'event' => 'invoice.generated',
            'invoice_id' => 'inv_' . now()->format('YmdHis'),
            'total' => 12900,
            'currency' => 'USD',
            'request_id' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id'),
            'lines' => [
                ['sku' => 'plan_pro', 'qty' => 1, 'price' => 9900],
                ['sku' => 'addon_backup', 'qty' => 1, 'price' => 3000],
            ],
        ]);

        return response()->json([
            'message' => 'Structured log entry written to payments channel.',
        ]);
    }
}
