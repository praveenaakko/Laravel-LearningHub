@extends('topics.layout')

@section('content')
    <section class="panel">
        <h1>Slug Route Model Binding</h1>
        <p>Resolved Post ID: <code>{{ $post->id }}</code></p>
        <p>Resolved slug key: <code>{{ $post->slug }}</code></p>
        <p>Title: <code>{{ $post->title }}</code></p>
        <p><a href="{{ route('topics.urls.index') }}">Back to URL module</a></p>
    </section>
@endsection
