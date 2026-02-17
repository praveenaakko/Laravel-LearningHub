<?php

namespace App\Http\Controllers\Topics\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ControllersTopicController extends Controller
{
    public function __invoke(): View
    {
        return view('topics.controllers');
    }
}
