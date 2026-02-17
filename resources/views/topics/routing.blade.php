@extends('topics.layout')

@section('content')
<section class="panel">
    <h1>Routing: Theory + Lab</h1>
    <p>This topic covers route registration, named routes, parameters, groups, model binding, resource routes, and route organization.</p>

    <h3>Core Concepts</h3>
    <ul>
        <li>Use named routes to keep URL generation stable.</li>
        <li>Prefer controllers over closures for route caching and maintainability.</li>
        <li>Group related routes by prefix, middleware, and name prefix.</li>
        <li>Separate topic routes into dedicated files for clarity.</li>
    </ul>

    <h3>Implementation In This Project</h3>
    <pre><code>Route::middleware('web')->group(base_path('routes/topics/web/routing.php'));

Route::prefix('v1')
    ->middleware(['throttle:api', 'log.requests'])
    ->as('api.v1.')
    ->group(function (): void {
        require base_path('routes/topics/api/routing.php');
    });</code></pre>

    <h3>Practice</h3>
    <ul>
        <li>Open web route: <a href="{{ route('topics.routing.web') }}">{{ route('topics.routing.web') }}</a></li>
        <li>Call API route: <a href="/api/v1/topics/routing">/api/v1/topics/routing</a></li>
        <li>List routes locally: <code>php artisan route:list --path=topics/routing</code></li>
    </ul>
</section>
@endsection
