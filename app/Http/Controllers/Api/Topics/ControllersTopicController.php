<?php

namespace App\Http\Controllers\Api\Topics;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class ControllersTopicController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json(['module' => 'controllers', 'status' => 'ok']);
    }
}
