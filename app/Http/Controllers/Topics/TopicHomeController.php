<?php

namespace App\Http\Controllers\Topics;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class TopicHomeController extends Controller
{
    public function __invoke(): View
    {
        return view('topics.index');
    }
}
