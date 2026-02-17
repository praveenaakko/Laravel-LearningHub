<?php

namespace App\Http\Controllers\Topics\Sessions;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $demoUser = $request->session()->get('demo_user');

        if (! is_array($demoUser)) {
            return redirect()->route('topics.sessions.login.show')
                ->with('status', 'Please log in first to create session data.');
        }

        return view('topics.sessions.dashboard', [
            'title' => 'Session Demo Dashboard',
            'demoUser' => $demoUser,
            'theme' => $request->session()->get('demo_theme', 'dark'),
            'loginCount' => (int) $request->session()->get('login_count', 1),
            'sessionId' => $request->session()->getId(),
            'allSessionKeys' => array_keys($request->session()->all()),
        ]);
    }

    public function flash(Request $request): RedirectResponse
    {
        $request->session()->flash('status', 'Flash message stored for one request.');

        return redirect()->route('topics.sessions.dashboard');
    }

    public function removeTheme(Request $request): RedirectResponse
    {
        // Remove a single session key.
        $request->session()->forget('demo_theme');

        return redirect()->route('topics.sessions.dashboard')
            ->with('status', 'Removed session key: demo_theme');
    }
}
