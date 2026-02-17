<?php

namespace App\Http\Controllers\Topics\Csrf;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CsrfTopicController extends Controller
{
    public function __invoke(): View
    {
        return view('topics.csrf');
    }
}
