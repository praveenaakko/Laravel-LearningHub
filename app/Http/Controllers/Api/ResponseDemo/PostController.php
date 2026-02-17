<?php

namespace App\Http\Controllers\Api\ResponseDemo;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    public function ok(): JsonResponse
    {
        return response()->apiSuccess(
            data: ['posts' => []],
            message: 'Request succeeded.',
            status: 200,
            meta: ['version' => 'v1']
        );
    }

    public function created(): JsonResponse
    {
        return response()->apiSuccess(
            data: ['id' => 101, 'title' => 'Created Post'],
            message: 'Resource created.',
            status: 201
        );
    }

    public function notFound(): JsonResponse
    {
        return response()->apiError(
            code: 'POST_NOT_FOUND',
            message: 'Requested post was not found.',
            status: 404
        );
    }
}
