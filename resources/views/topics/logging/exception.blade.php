@extends('topics.layout')

@section('content')
    <section class="panel">
        <h1>Payment Exception</h1>
        <p><strong>{{ $message }}</strong></p>
        <pre>{{ json_encode($context, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
        <p><a href="{{ route('topics.logging.index') }}">Back to Logging Demo</a></p>
    </section>
@endsection
