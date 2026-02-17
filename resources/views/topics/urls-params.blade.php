@extends('topics.layout')

@section('content')
    <section class="panel">
        <h1>URL Parameter Route</h1>
        <p>Required parameter <code>name</code>: <code>{{ $name }}</code></p>
        <p>Optional parameter <code>tab</code>: <code>{{ $tab ?? 'null' }}</code></p>
        <p><a href="{{ route('topics.urls.index') }}">Back to URL module</a></p>
    </section>
@endsection
