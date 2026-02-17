@extends('topics.layout')

@section('content')
<section class="panel">
    <h1>CSRF Protection: Theory + Lab</h1>
    <p>This topic covers token-based form protection, AJAX headers, failure behavior, and route exclusions for webhooks.</p>

    <h3>Core Concepts</h3>
    <ul>
        <li>All state-changing web requests should include a CSRF token.</li>
        <li>Use <code>@csrf</code> in Blade forms.</li>
        <li>For JS clients, read token from the meta tag and send <code>X-CSRF-TOKEN</code>.</li>
        <li>Exclude only trusted webhook routes from CSRF checks.</li>
    </ul>

    <h3>Implementation In This Project</h3>
    <pre><code>&lt;form method="POST" action="/submit"&gt;
    @csrf
&lt;/form&gt;

$middleware->validateCsrfTokens(except: [
    'webhooks/demo',
]);</code></pre>

    <h3>Practice</h3>
    <ul>
        <li>Web topic: <a href="{{ route('topics.csrf.web') }}">{{ route('topics.csrf.web') }}</a></li>
        <li>API note route: <a href="/api/v1/topics/csrf">/api/v1/topics/csrf</a></li>
        <li>Try removing <code>@csrf</code> in a test form and observe <code>419</code>.</li>
    </ul>
</section>
@endsection
