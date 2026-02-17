@extends('views-demo.layouts.app')

@section('content')
    <section class="panel">
        <h1>{{ $pageTitle }}</h1>
        <p>Welcome, {{ $currentUser }}.</p>
        <p>This page demonstrates passing data directly from <code>HomeController</code> to Blade.</p>
        <p>View existence check result: <code>{{ $viewExistsCheck }}</code></p>
    </section>

    @include('views-demo.partials.stats', ['stats' => $stats])

    <section class="panel">
        <h2>View Composer + Shared Data</h2>
        <ul>
            <li>Shared platform name: {{ $sharedPlatformName }}</li>
            <li>Composer message: {{ $composerData['composerMessage'] }}</li>
            <li>Rendered at: {{ $composerData['renderedAt'] }}</li>
            <li>Environment: {{ $composerData['environment'] }}</li>
        </ul>
    </section>

    <section class="panel">
        <h2>Compiled Views + Cache</h2>
        <p>Compiled views are stored in: <code>{{ $compiledViewPath }}</code></p>
        <p>{{ $sharedDocsHint }}</p>
        <p>Common command: <code>php artisan view:clear</code></p>
    </section>

    <section class="panel">
        <h2>Implementation Notes</h2>
        <ul>
            @foreach ($tips as $tip)
                <li>{{ $tip }}</li>
            @endforeach
        </ul>
    </section>
@endsection
