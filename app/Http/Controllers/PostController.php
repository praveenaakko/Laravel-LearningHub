<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostUpsertRequest;
use App\Models\Post;
use App\Services\BlogService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class PostController extends Controller implements HasMiddleware
{
    public function __construct(private readonly BlogService $blogService)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['index', 'show']),
            new Middleware('verified', except: ['index', 'show']),
            new Middleware('log.requests'),
        ];
    }

    // Method injection example: Request is injected into action method.
    public function index(Request $request): View
    {
        try {
            $posts = Post::query()
                ->when($request->filled('q'), fn ($query) => $query->where('title', 'like', '%'.$request->string('q').'%'))
                ->latest()
                ->paginate(15)
                ->withQueryString();
        } catch (QueryException) {
            // Local training environments may run without MySQL; keep page available.
            $posts = new LengthAwarePaginator(
                items: new Collection(),
                total: 0,
                perPage: 15,
                currentPage: 1,
                options: ['path' => $request->url(), 'query' => $request->query()]
            );
        }

        return view('welcome', [
            'posts' => $posts,
            'search' => $request->query('q'),
        ]);
    }

    // Route model binding example: Post $post is resolved automatically.
    public function show(Post $post): View
    {
        return view('welcome', ['post' => $post]);
    }

    public function create(): View
    {
        return view('welcome');
    }

    // FormRequest usage example.
    public function store(PostUpsertRequest $request): RedirectResponse
    {
        $post = $this->blogService->createPost($request->validated());

        return redirect()->route('posts.show', $post)
            ->with('status', 'Post created successfully.');
    }

    public function edit(Post $post): View
    {
        return view('welcome', ['post' => $post]);
    }

    public function update(PostUpsertRequest $request, Post $post): RedirectResponse
    {
        $post = $this->blogService->updatePost($post, $request->validated());

        return redirect()->route('posts.show', $post)
            ->with('status', 'Post updated successfully.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->blogService->deletePost($post);

        return redirect()->route('posts.index')
            ->with('status', 'Post deleted successfully.');
    }
}
