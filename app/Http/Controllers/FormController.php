<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FormController extends Controller
{
    public function showForm(): View
    {
        return view('forms.contact');
    }

    public function handleSubmit(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:1000'],
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Submission accepted.',
                'data' => $validated,
            ]);
        }

        return back()->with('status', 'Form submitted successfully for '.$validated['email']);
    }

    public function handleWebhook(Request $request): JsonResponse
    {
        return response()->json([
            'message' => 'Webhook received (CSRF excluded).',
            'payload' => $request->all(),
        ]);
    }
}
