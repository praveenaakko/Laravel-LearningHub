@extends('topics.layout')

@section('content')
    <section class="panel">
        <h1>Custom Exception Rendered</h1>
        <p><strong>{{ $message }}</strong></p>

        <h2>Context</h2>
        <pre>{{ json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>

        <p><a href="{{ route('topics.errors.index') }}">Back to Error Demo</a></p>
    </section>
@endsection
