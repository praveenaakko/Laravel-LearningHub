<?php

namespace App\Http\Controllers\Api\Topics;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class MiddlewareTopicController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json(['module' => 'middleware', 'status' => 'ok']);
    }
}
