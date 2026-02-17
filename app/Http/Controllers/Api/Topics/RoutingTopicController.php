<?php

namespace App\Http\Controllers\Api\Topics;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class RoutingTopicController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json(['module' => 'routing', 'status' => 'ok']);
    }
}
