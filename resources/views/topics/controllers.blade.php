@extends('topics.layout')

@section('content')
<section class="panel">
    <h1>Controllers: Theory + Lab</h1>
    <p>This topic covers resource controllers, API resource controllers, invokable controllers, DI, FormRequests, and controller middleware.</p>

    <h3>Core Concepts</h3>
    <ul>
        <li>Use resource controllers for standard CRUD behavior.</li>
        <li>Use constructor/method injection for dependencies.</li>
        <li>Use FormRequest classes for reusable validation + authorization.</li>
        <li>Attach middleware at controller level for clearer policy boundaries.</li>
    </ul>

    <h3>Implementation In This Project</h3>
    <pre><code>public function __construct(private readonly BlogService $blogService) {}

public function store(PostUpsertRequest $request): RedirectResponse
{
    $post = $this->blogService->createPost($request->validated());
    return redirect()->route('posts.show', $post);
}</code></pre>

    <h3>Practice</h3>
    <ul>
        <li>Web topic: <a href="{{ route('topics.controllers.web') }}">{{ route('topics.controllers.web') }}</a></li>
        <li>API topic: <a href="/api/v1/topics/controllers">/api/v1/topics/controllers</a></li>
        <li>Inspect <code>app/Http/Controllers/PostController.php</code> and <code>app/Http/Requests/PostUpsertRequest.php</code>.</li>
    </ul>
</section>
@endsection
