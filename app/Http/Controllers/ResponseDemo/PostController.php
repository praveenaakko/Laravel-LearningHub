<?php

namespace App\Http\Controllers\ResponseDemo;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cookie;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        return view('topics.responses', [
            'flashStatus' => $request->session()->get('status'),
        ]);
    }

    public function string(): Response
    {
        return response('Response demo: basic string response.', 200);
    }

    public function json(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'JSON response generated.',
            'data' => [
                'module' => 'response-demo',
            ],
        ], 200);
    }

    public function redirectWithFlash(Request $request): RedirectResponse
    {
        $request->session()->flash('status', 'Redirect completed with flash session data.');

        return redirect()->route('responses.demo.web');
    }

    public function download(): BinaryFileResponse
    {
        $path = storage_path('app/demo-response.txt');

        if (! file_exists($path)) {
            file_put_contents($path, "Laravel response demo file.\nGenerated at: ".now()->toDateTimeString()."\n");
        }

        return response()->download($path, 'response-demo.txt');
    }

    public function stream(): StreamedResponse
    {
        return response()->stream(function (): void {
            for ($i = 1; $i <= 3; $i++) {
                echo "Stream chunk {$i}\n";
                flush();
                usleep(150000);
            }
        }, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'X-Stream-Mode' => 'demo',
        ]);
    }

    public function headers(): Response
    {
        return response('Response with custom headers', 200)
            ->header('X-Response-Demo', 'headers')
            ->header('Cache-Control', 'no-store, private');
    }

    public function cookies(): Response
    {
        return response('Response with cookie', 200)
            ->withCookie(Cookie::make('response_demo', 'cookie-set', 10, '/', null, false, true, false, 'lax'));
    }
}
