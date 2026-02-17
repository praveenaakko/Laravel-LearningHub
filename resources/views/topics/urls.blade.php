@extends('topics.layout')

@section('content')
    <section class="panel">
        <h1>URL Generation Demo</h1>
        <p>This topic demonstrates Laravel URL helpers, route helpers, asset URLs, signed URLs, temporary signed URLs, forced schemes, and redirect patterns.</p>
    </section>

    <section class="panel">
        <h2>Helper Outputs</h2>
        <ul>
            <li><code>url()->current()</code>: <a href="{{ $currentUrl }}">{{ $currentUrl }}</a></li>
            <li><code>url()->full()</code>: <code>{{ $fullUrl }}</code></li>
            <li><code>url('/profile')</code>: <a href="{{ $profileUrl }}">{{ $profileUrl }}</a></li>
            <li><code>route('topics.urls.params', ...)</code>: <a href="{{ $paramsUrl }}">{{ $paramsUrl }}</a></li>
            <li><code>asset('favicon.ico')</code>: <a href="{{ $assetLogoUrl }}">{{ $assetLogoUrl }}</a></li>
            <li><code>asset('build/manifest.json')</code>: <a href="{{ $assetManifestUrl }}">{{ $assetManifestUrl }}</a></li>
        </ul>
    </section>

    <section class="panel">
        <h2>Signed URLs</h2>
        <ul>
            <li><code>URL::signedRoute(...)</code>: <a href="{{ $signedUrl }}">Open Signed Link</a></li>
            <li><code>URL::temporarySignedRoute(...)</code>: <a href="{{ $temporarySignedUrl }}">Open Temporary Signed Link</a></li>
            <li>Temporary link expires at: <code>{{ $temporarySignedExpiresAt }}</code></li>
        </ul>
    </section>

    <section class="panel">
        <h2>Route Parameters and Model Binding</h2>
        <ul>
            <li>Required + optional params: <a href="{{ route('topics.urls.params', ['name' => 'architect', 'tab' => 'performance']) }}">Open Params Route</a></li>
            <li>Post slug binding route: <a href="{{ route('topics.urls.posts.show', ['post' => $sampleSlug]) }}">Open Slug-Bound Post Route</a></li>
        </ul>
        <p>Model binding uses <code>Post::getRouteKeyName()</code> returning <code>slug</code>.</p>
    </section>

    <section class="panel">
        <h2>Redirect + Forced Scheme</h2>
        <ul>
            <li>Controller redirect to hub: <a href="{{ route('topics.urls.redirect.hub') }}">Open Redirect</a></li>
            <li>Controller redirect to params route: <a href="{{ route('topics.urls.redirect.params') }}">Open Redirect Params</a></li>
            <li>Route::redirect legacy path: <a href="{{ route('topics.urls.legacy.home') }}">Open Legacy Redirect</a></li>
            <li><code>URL::forceScheme('https')</code> demo output: <code>{{ $forcedHttpsRoute }}</code></li>
            <li>Request scheme on this page: <code>{{ $requestScheme }}</code></li>
        </ul>
    </section>
@endsection
