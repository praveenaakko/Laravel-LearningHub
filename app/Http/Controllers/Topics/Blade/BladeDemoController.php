<?php

namespace App\Http\Controllers\Topics\Blade;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BladeDemoController extends Controller
{
    public function home(): View
    {
        return view('blade-demo.home.index', [
            'title' => 'Blade Demo Home',
            'pageTitle' => 'Blade Templating Topic',
            'features' => [
                'Layout inheritance',
                'Stacks and pushed scripts',
                'Anonymous and class-based components',
                'Auth directives and CSRF',
            ],
            'escapedExample' => '<strong>This is escaped output.</strong>',
            'unescapedHtml' => '<strong style="color:#22c55e;">This is unescaped output.</strong>',
            'compiledViewsPath' => storage_path('framework/views'),
        ]);
    }

    public function admin(): View
    {
        return view('blade-demo.admin.dashboard', [
            'title' => 'Blade Demo Admin',
            'pageTitle' => 'Admin Dashboard Blade Example',
            'cards' => [
                ['label' => 'Users', 'value' => 120],
                ['label' => 'Orders', 'value' => 45],
                ['label' => 'Tickets', 'value' => 7],
            ],
            'rawHtmlNote' => '<em>Rendered from controller-provided HTML.</em>',
        ]);
    }

    public function submit(Request $request): RedirectResponse
    {
        $request->validate([
            'demo_input' => ['nullable', 'string', 'max:120'],
        ]);

        return back()->with('status', 'CSRF-protected form submitted successfully.');
    }
}
