<?php

namespace App\Http\Controllers\Topics\Middleware;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class MiddlewareTopicController extends Controller
{
    public function __invoke(): View
    {
        return view('topics.middleware');
    }
}
