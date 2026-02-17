@extends('topics.layout')

@section('content')
    <section class="panel">
        <h1>Laravel Training Modules</h1>
        <p>This is a dedicated learning UI for your implemented modules. Each module page explains architecture decisions, implementation steps, and practical examples from this project.</p>
    </section>

    <section class="grid">
        <article class="card">
            <h2>Routing</h2>
            <p>Route files, named routes, model binding, resource and API resource controllers.</p>
            <p><a href="{{ route('topics.routing.web') }}">Open Theory</a> · <a href="/api/v1/topics/routing">API Lab</a></p>
        </article>
        <article class="card">
            <h2>Middleware</h2>
            <p>Global/group/alias middleware, custom middleware, role parameters, terminable middleware.</p>
            <p><a href="{{ route('topics.middleware.web') }}">Open Theory</a> · <a href="/api/v1/topics/middleware">API Lab</a></p>
        </article>
        <article class="card">
            <h2>CSRF</h2>
            <p>Blade token usage, AJAX token forwarding, validation flow, webhook route exclusion.</p>
            <p><a href="{{ route('topics.csrf.web') }}">Open Theory</a> · <a href="/api/v1/topics/csrf">API Notes</a></p>
        </article>
        <article class="card">
            <h2>Controllers</h2>
            <p>Resource, API resource, invokable and admin controllers with FormRequest + services.</p>
            <p><a href="{{ route('topics.controllers.web') }}">Open Theory</a> · <a href="/api/v1/topics/controllers">API Lab</a></p>
        </article>
        <article class="card">
            <h2>Responses</h2>
            <p>String/JSON/redirect/download/stream responses, headers, cookies, flash data, and API envelope macros.</p>
            <p><a href="{{ route('responses.demo.web') }}">Open Theory</a> · <a href="{{ route('responses.string') }}">Open Lab</a> · <a href="/api/v1/responses/ok">API Lab</a></p>
        </article>
        <article class="card">
            <h2>Views</h2>
            <p>Data passing, nested dot notation, layout inheritance, composers, shared data, and response()->view().</p>
            <p><a href="{{ route('topics.views.home') }}">Open Theory</a> · <a href="{{ route('topics.views.admin.dashboard') }}">Open Lab</a></p>
        </article>
        <article class="card">
            <h2>Blade Templating</h2>
            <p>Components, slots, directives, stacks, auth directives, CSRF token usage, and output escaping rules.</p>
            <p><a href="{{ route('topics.blade.home') }}">Open Theory</a> · <a href="{{ route('topics.blade.admin') }}">Open Lab</a></p>
        </article>
        <article class="card">
            <h2>Vite Assets</h2>
            <p>Multiple entry points, Vue integration, dev server, production manifest versioning, and code splitting.</p>
            <p><a href="{{ route('topics.vite.index') }}">Open Theory</a> · <a href="{{ route('topics.vite.admin') }}">Open Lab</a></p>
        </article>
        <article class="card">
            <h2>URL Generation</h2>
            <p>Named routes, parameterized links, signed URLs, temporary signatures, slug binding, and redirects.</p>
            <p><a href="{{ route('topics.urls.index') }}">Open Theory</a> · <a href="{{ route('topics.urls.params', ['name' => 'demo']) }}">Open Lab</a></p>
        </article>
        <article class="card">
            <h2>Sessions</h2>
            <p>Session write/read, flash messages, old input, regeneration, key removal, and database session driver.</p>
            <p><a href="{{ route('topics.sessions.index') }}">Open Theory</a> · <a href="{{ route('topics.sessions.login.show') }}">Open Lab</a></p>
        </article>
        <article class="card">
            <h2>Validation</h2>
            <p>Basic validation, FormRequest classes, custom rules, unique checks, conditional and array validation, and API JSON errors.</p>
            <p><a href="{{ route('topics.validation.index') }}">Open Theory</a> · <a href="{{ route('topics.validation.users.create') }}">Open Lab</a> · <a href="/api/v1/topics/validation/users">API Endpoint</a></p>
        </article>
        <article class="card">
            <h2>Error Handling</h2>
            <p>abort(), model not found, validation exceptions, custom exception rendering/reporting, and API error envelopes.</p>
            <p><a href="{{ route('topics.errors.index') }}">Open Theory</a> · <a href="{{ route('topics.errors.abort') }}">Open Lab</a> · <a href="/api/v1/topics/errors/abort">API Lab</a></p>
        </article>
        <article class="card">
            <h2>Logging</h2>
            <p>single/daily/payments/stack/slack channels, log levels, contextual logs, exception logging, and API error logs.</p>
            <p><a href="{{ route('topics.logging.index') }}">Open Theory</a> · <a href="{{ route('topics.logging.throw-exception') }}">Open Lab</a> · <a href="/api/v1/topics/logging/api-error">API Lab</a></p>
        </article>
    </section>
@endsection
