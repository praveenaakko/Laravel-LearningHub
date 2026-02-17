<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\BlogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class UserController extends Controller implements HasMiddleware
{
    public function __construct(private readonly BlogService $blogService)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('auth'),
            new Middleware('verified'),
            new Middleware('role:admin'),
        ];
    }

    public function index(Request $request): View
    {
        $users = User::query()->latest()->paginate(20);

        return view('welcome', [
            'adminUsers' => $users,
            'adminRequestQuery' => $request->query(),
        ]);
    }

    public function show(User $user): View
    {
        return view('welcome', ['adminUser' => $user]);
    }

    public function suspend(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        // Demo-only behavior: mark email as unverified to simulate restriction.
        $user->forceFill(['email_verified_at' => null])->save();

        return back()->with('status', 'User suspended: '.$user->email);
    }
}
