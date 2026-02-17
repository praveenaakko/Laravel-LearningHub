<?php

namespace App\Http\Controllers\Api\Topics;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class CsrfTopicController extends Controller
{
    public function __invoke(): JsonResponse
    {
        return response()->json(['module' => 'csrf', 'status' => 'ok']);
    }
}
