<?php

namespace App\Http\Controllers\Topics\Errors;

use App\Exceptions\DemoDomainException;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ErrorDemoController extends Controller
{
    public function index(): View
    {
        return view('topics.errors.index', [
            'title' => 'Error Handling Demo',
        ]);
    }

    public function abortDemo(): never
    {
        abort(403, 'Forbidden demo triggered with abort().');
    }

    public function modelNotFound(): View
    {
        $post = Post::query()->findOrFail(999999);

        return view('topics.errors.index', ['title' => $post->title]);
    }

    /**
     * @throws ValidationException
     */
    public function validationWeb(Request $request): View
    {
        $validated = Validator::make($request->all(), [
            'code' => ['required', 'string', 'size:6'],
        ])->validate();

        return view('topics.errors.index', [
            'title' => 'Error Handling Demo',
            'validationResult' => $validated,
        ]);
    }

    /**
     * @throws ValidationException
     */
    public function validationDemo(Request $request): JsonResponse
    {
        $validated = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'age' => ['required', 'integer', 'min:18'],
        ])->validate();

        return response()->json([
            'message' => 'Validation passed.',
            'data' => $validated,
        ]);
    }

    public function customException(): never
    {
        throw new DemoDomainException('Business guard failed for this demo action.', [
            'rule' => 'user_must_be_active',
            'module' => 'error-handling',
        ]);
    }

    public function serverError(): never
    {
        throw new \RuntimeException('Simulated runtime failure for 500 demo.');
    }

    public function apiAbort(): never
    {
        abort(404, 'API abort demo: resource not found.');
    }

    public function apiModelNotFound(): JsonResponse
    {
        $post = Post::query()->findOrFail(999999);

        return response()->json(['id' => $post->id]);
    }

    /**
     * @throws ValidationException
     */
    public function apiValidation(Request $request): JsonResponse
    {
        $data = Validator::make($request->all(), [
            'name' => ['required', 'string', 'min:3'],
            'tags' => ['required', 'array', 'min:1'],
            'tags.*' => ['string'],
        ])->validate();

        return response()->json([
            'message' => 'Validation passed.',
            'data' => $data,
        ]);
    }

    public function apiCustomException(): never
    {
        throw new DemoDomainException('API custom exception triggered.', [
            'api' => true,
            'endpoint' => 'topics/errors/custom',
        ]);
    }
}
