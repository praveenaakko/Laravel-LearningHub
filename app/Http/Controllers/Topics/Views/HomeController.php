<?php

namespace App\Http\Controllers\Topics\Views;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View as ViewFacade;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $preferredView = 'views-demo.home.index';
        $fallbackView = 'topics.index';
        $viewName = ViewFacade::exists($preferredView) ? $preferredView : $fallbackView;

        return view($viewName, [
            'title' => 'Views Topic: Home',
            'pageTitle' => 'Laravel View Rendering Demo',
            'currentUser' => $request->user()?->name ?? 'Guest Learner',
            'stats' => [
                'modules' => 6,
                'webRoutes' => 1,
                'apiRoutes' => 0,
            ],
            'tips' => [
                'Use dot notation for nested Blade files.',
                'Keep shared UI in layouts and include reusable partials.',
                'Pass only required data from controller to view.',
            ],
            'viewExistsCheck' => $viewName,
            'compiledViewPath' => storage_path('framework/views'),
        ]);
    }
}
