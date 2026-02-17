@extends('topics.layout')

@section('content')
    <section class="panel">
        <h1>Signed URL Access</h1>
        <p>Signature valid: <code>{{ $validSignature ? 'yes' : 'no' }}</code></p>
        <p>Slug query value: <code>{{ $slug }}</code></p>
        <p>Reference query value: <code>{{ $ref }}</code></p>
        <p><a href="{{ route('topics.urls.index') }}">Back to URL module</a></p>
    </section>
@endsection
