@extends('topics.layout')

@section('content')
<section class="panel">
    <h1>Responses: Theory + Lab</h1>
    <p>This topic covers string, JSON, redirect, file download, stream, headers, cookies, flash data, and API response envelope patterns.</p>

    @if ($flashStatus)
        <p style="color:#8ef59f;"><strong>{{ $flashStatus }}</strong></p>
    @endif

    <h3>Core Concepts</h3>
    <ul>
        <li>Choose explicit response types for clarity and testability.</li>
        <li>Keep API payload shape consistent across success and error cases.</li>
        <li>Use redirect + flash for post/redirect/get user flows.</li>
        <li>Use streaming/download responses when payload size or IO matters.</li>
    </ul>

    <h3>Web Response Demos</h3>
    <ul>
        <li><a href="{{ route('responses.string') }}">Basic String Response</a></li>
        <li><a href="{{ route('responses.json') }}">JSON Response</a></li>
        <li><a href="{{ route('responses.headers') }}">Response with Headers</a></li>
        <li><a href="{{ route('responses.cookies') }}">Response with Cookies</a></li>
        <li><a href="{{ route('responses.download') }}">File Download Response</a></li>
        <li><a href="{{ route('responses.stream') }}">Streamed Response</a></li>
    </ul>

    <h3>Redirect + Flash Demo</h3>
    <form method="POST" action="{{ route('responses.redirect.flash') }}">
        @csrf
        <button type="submit" style="margin-top:8px;padding:8px 12px;border-radius:8px;border:1px solid #30363d;background:#0f141b;color:#e6edf3;">Redirect With Flash</button>
    </form>

    <h3>API Practice</h3>
    <ul>
        <li><a href="/api/v1/responses/ok">200 OK envelope</a></li>
        <li><a href="/api/v1/responses/not-found">404 Error envelope</a></li>
    </ul>
    <pre><code>curl -X POST http://127.0.0.1:8000/api/v1/responses/created \
  -H "Accept: application/json"</code></pre>
</section>
@endsection
