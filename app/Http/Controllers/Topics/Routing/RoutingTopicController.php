<?php

namespace App\Http\Controllers\Topics\Routing;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class RoutingTopicController extends Controller
{
    public function __invoke(): View
    {
        return view('topics.routing');
    }
}
