@extends('topics.layout')

@section('content')
    <section class="panel">
        <h1>Logging: Theory + Lab</h1>
        <p>This module demonstrates single, daily, payments, stack, and slack channels plus levels, context, exception logging, API error logging, and structured JSON logs.</p>
        <p>Request ID: <code>{{ $requestId ?? 'n/a' }}</code></p>

        @if (session('status'))
            <p><strong>{{ session('status') }}</strong></p>
        @endif
    </section>

    <section class="panel">
        <h2>Core Concepts</h2>
        <ul>
            <li>Log levels help separate signal from noise.</li>
            <li>Context data makes logs queryable and incident-friendly.</li>
            <li>Dedicated channels isolate domain logs (e.g., payments).</li>
            <li>Structured JSON logs are better for pipelines and analytics.</li>
        </ul>
    </section>

    <section class="panel">
        <h2>Web Logging Actions</h2>

        <form method="POST" action="{{ route('topics.logging.levels') }}" style="margin-bottom:10px;">
            @csrf
            <button type="submit" style="padding:10px 14px;">Log All Levels</button>
        </form>

        <form method="POST" action="{{ route('topics.logging.context') }}" style="margin-bottom:10px;">
            @csrf
            <button type="submit" style="padding:10px 14px;">Log with Context (single + daily)</button>
        </form>

        <form method="POST" action="{{ route('topics.logging.payments') }}" style="margin-bottom:10px;">
            @csrf
            <button type="submit" style="padding:10px 14px;">Log Structured Payment Event</button>
        </form>

        <p><a href="{{ route('topics.logging.throw-exception') }}">Trigger PaymentGatewayException (logs inside report)</a></p>
    </section>

    <section class="panel">
        <h2>API Logging Endpoints</h2>
        <ul>
            <li><code>POST /api/v1/topics/logging/api-error</code> (logs API error and returns 500 JSON)</li>
            <li><code>POST /api/v1/topics/logging/structured</code> (writes structured JSON log event)</li>
        </ul>
    </section>
@endsection
