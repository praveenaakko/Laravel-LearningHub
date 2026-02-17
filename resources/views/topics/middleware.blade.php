@extends('topics.layout')

@section('content')
<section class="panel">
    <h1>Middleware: Theory + Lab</h1>
    <p>This topic covers global middleware, group middleware, route aliases, middleware parameters, and terminable middleware.</p>

    <h3>Core Concepts</h3>
    <ul>
        <li>Global middleware runs for every request.</li>
        <li>Aliases keep route definitions readable.</li>
        <li>Parameterized middleware supports rules like <code>role:admin</code>.</li>
        <li>Terminable middleware runs logic after the response is sent.</li>
    </ul>

    <h3>Implementation In This Project</h3>
    <pre><code>$middleware->alias([
    'role' => EnsureUserIsAdmin::class,
    'api.throttle' => ApiThrottleMiddleware::class,
]);

Route::middleware(['auth', 'verified', 'role:admin'])->group(function (): void {
    // protected routes
});</code></pre>

    <h3>Practice</h3>
    <ul>
        <li>Web topic: <a href="{{ route('topics.middleware.web') }}">{{ route('topics.middleware.web') }}</a></li>
        <li>API topic: <a href="/api/v1/topics/middleware">/api/v1/topics/middleware</a></li>
        <li>Review registration in <code>bootstrap/app.php</code>.</li>
    </ul>
</section>
@endsection
