<?php

namespace App\Http\Controllers\Topics\Vite;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class ViteTopicController extends Controller
{
    public function index(): View
    {
        return view('vite-demo.index', [
            'title' => 'Vite Asset Bundling Demo',
            'mode' => app()->environment('production') ? 'production' : 'development',
            'manifestPath' => public_path('build/manifest.json'),
        ]);
    }

    public function admin(): View
    {
        return view('vite-demo.admin', [
            'title' => 'Vite Admin Entry Demo',
            'mode' => app()->environment('production') ? 'production' : 'development',
        ]);
    }
}
