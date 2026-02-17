<?php

namespace App\Http\Controllers\Topics\Sessions;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function index(): View
    {
        return view('topics.sessions.index', [
            'title' => 'Session Topic Overview',
        ]);
    }

    public function show(): View
    {
        return view('topics.sessions.login', [
            'title' => 'Session Demo Login',
            'defaultEmail' => 'mentor@example.com',
            'defaultPasswordHint' => 'secret123',
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8'],
            'theme' => ['nullable', 'in:light,dark'],
        ]);

        $validCredentials = $validated['email'] === 'mentor@example.com'
            && $validated['password'] === 'secret123';

        if (! $validCredentials) {
            return back()
                ->withErrors(['email' => 'Invalid demo credentials.'])
                ->withInput();
        }

        // Regenerate the session ID after login to prevent fixation attacks.
        $request->session()->regenerate();

        // Writing session data.
        $request->session()->put('demo_user', [
            'name' => 'Laravel Mentor',
            'email' => $validated['email'],
            'role' => 'trainer',
        ]);

        $request->session()->put('demo_theme', $validated['theme'] ?? 'dark');
        $request->session()->put('login_count', (int) $request->session()->get('login_count', 0) + 1);

        // Flash message for next request.
        $request->session()->flash('status', 'Logged in. Session ID regenerated and user data stored.');

        return redirect()->route('topics.sessions.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        // Remove all session data and rotate CSRF token.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('topics.sessions.login.show')
            ->with('status', 'Logged out. Session invalidated.');
    }
}
