@extends('topics.layout')

@section('content')
    <section class="panel">
        <h1>Sessions: Theory + Lab</h1>
        <p>This topic covers session lifecycle, reading/writing values, flash data, old input, ID regeneration, key removal, and database session storage.</p>
    </section>

    <section class="panel">
        <h2>Core Concepts</h2>
        <ul>
            <li>Use session for short-lived server-side state per client.</li>
            <li>Regenerate session ID after authentication events to prevent fixation.</li>
            <li>Use flash for one-request messages (post/redirect/get).</li>
            <li>Use database driver for centralized, inspectable session storage.</li>
        </ul>

        <pre><code>// write
$request->session()->put('demo_user', ['name' => 'Laravel Mentor']);

// read
$request->session()->get('demo_user');

// remove one key
$request->session()->forget('demo_theme');

// invalidate all
$request->session()->invalidate();</code></pre>
    </section>

    <section class="panel">
        <h2>Practice</h2>
        <ul>
            <li>Login lab: <a href="{{ route('topics.sessions.login.show') }}">{{ route('topics.sessions.login.show') }}</a></li>
            <li>Dashboard lab: <a href="{{ route('topics.sessions.dashboard') }}">{{ route('topics.sessions.dashboard') }}</a></li>
            <li>Migrate sessions table: <code>php artisan migrate</code></li>
            <li>Configured session driver: <code>database</code> (see <code>config/session.php</code>)</li>
        </ul>
    </section>
@endsection
