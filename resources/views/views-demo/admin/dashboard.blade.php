@extends('views-demo.layouts.app')

@section('content')
    <section class="panel">
        <h1>{{ $pageTitle }}</h1>
        <p>This page is returned via <code>response()->view()</code> with custom headers and status code.</p>
    </section>

    <section class="panel">
        <h2>Admin Notices</h2>
        <ul>
            @foreach ($notices as $notice)
                <li>{{ $notice }}</li>
            @endforeach
        </ul>
    </section>

    <section class="panel">
        <h2>Composer Data</h2>
        <p>{{ $composerData['composerMessage'] }}</p>
        <p>Rendered at: {{ $composerData['renderedAt'] }}</p>
    </section>
@endsection
