@extends('topics.layout')

@section('content')
    <section class="panel">
        <h1>Error Handling Demo</h1>
        <p>This module demonstrates <code>abort()</code>, <code>ModelNotFoundException</code>, <code>ValidationException</code>, custom exception rendering, reporting/logging, and API JSON error formatting.</p>
    </section>

    <section class="panel">
        <h2>Web Error Actions</h2>
        <ul>
            <li><a href="{{ route('topics.errors.abort') }}">Trigger abort(403)</a></li>
            <li><a href="{{ route('topics.errors.model-not-found') }}">Trigger ModelNotFoundException</a></li>
            <li><a href="{{ route('topics.errors.custom-exception') }}">Trigger Custom Exception (render + report)</a></li>
            <li><a href="{{ route('topics.errors.server-error') }}">Trigger RuntimeException (500 page)</a></li>
            <li><a href="{{ url('/missing-page-demo') }}">Trigger 404 page (missing route)</a></li>
        </ul>
    </section>

    <section class="panel">
        <h2>Web ValidationException Demo</h2>
        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        @isset($validationResult)
            <pre>{{ json_encode($validationResult, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
        @endisset

        <form method="POST" action="{{ route('topics.errors.validation') }}">
            @csrf
            <label for="code">Enter 6-char code</label>
            <input id="code" name="code" value="{{ old('code') }}" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">
            <button type="submit" style="padding:10px 14px;">Validate</button>
        </form>
    </section>

    <section class="panel">
        <h2>API Error Endpoints</h2>
        <ul>
            <li><code>GET /api/v1/topics/errors/abort</code></li>
            <li><code>GET /api/v1/topics/errors/model-not-found</code></li>
            <li><code>POST /api/v1/topics/errors/validation</code></li>
            <li><code>GET /api/v1/topics/errors/custom</code></li>
        </ul>
        <p>API responses use your standard JSON error format: <code>code</code>, <code>message</code>, <code>details</code>, <code>request_id</code>.</p>
    </section>
@endsection
