<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostUpsertRequest;
use App\Models\Post;
use App\Services\BlogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PostController extends Controller implements HasMiddleware
{
    public function __construct(private readonly BlogService $blogService)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('auth'),
            new Middleware('verified'),
            new Middleware('throttle:api'),
            new Middleware('api.throttle:60,1'),
            new Middleware('log.requests'),
        ];
    }

    // Method injection example.
    public function index(Request $request): JsonResponse
    {
        $posts = Post::query()
            ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q').'%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return response()->json($posts);
    }

    // Route model binding example.
    public function show(Post $post): JsonResponse
    {
        return response()->json($post);
    }

    // FormRequest usage example.
    public function store(PostUpsertRequest $request): JsonResponse
    {
        $post = $this->blogService->createPost($request->validated());

        return response()->json($post, 201);
    }

    public function update(PostUpsertRequest $request, Post $post): JsonResponse
    {
        $post = $this->blogService->updatePost($post, $request->validated());

        return response()->json($post);
    }

    public function destroy(Post $post): JsonResponse
    {
        $this->blogService->deletePost($post);

        return response()->json(status: 204);
    }
}
