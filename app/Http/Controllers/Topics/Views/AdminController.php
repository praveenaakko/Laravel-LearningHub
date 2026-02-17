<?php

namespace App\Http\Controllers\Topics\Views;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class AdminController extends Controller
{
    public function dashboard(): Response
    {
        return response()->view('views-demo.admin.dashboard', [
            'title' => 'Views Topic: Admin Dashboard',
            'pageTitle' => 'Admin View Rendering',
            'notices' => [
                'View composers can inject data into selected views.',
                'Global shared data is available across all views.',
                'response()->view() lets you set status and headers.',
            ],
        ], 200, [
            'X-View-Demo' => 'admin-dashboard',
        ]);
    }

    public function panel(): View
    {
        return view('views-demo.admin.panel', [
            'title' => 'Views Topic: Admin Panel',
            'pageTitle' => 'Nested Views with Dot Notation',
            'sections' => [
                'users',
                'reports',
                'settings',
            ],
        ]);
    }
}
