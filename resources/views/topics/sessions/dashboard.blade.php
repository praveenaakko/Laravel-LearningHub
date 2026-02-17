@extends('topics.layout')

@section('content')
    <section class="panel">
        <h1>Session Dashboard</h1>

        @if (session('status'))
            <p><strong>{{ session('status') }}</strong></p>
        @endif

        <ul>
            <li>Name: <code>{{ $demoUser['name'] }}</code></li>
            <li>Email: <code>{{ $demoUser['email'] }}</code></li>
            <li>Role: <code>{{ $demoUser['role'] }}</code></li>
            <li>Theme (session): <code>{{ $theme }}</code></li>
            <li>Login count: <code>{{ $loginCount }}</code></li>
            <li>Session ID: <code>{{ $sessionId }}</code></li>
        </ul>

        <h3>Session Keys</h3>
        <ul>
            @foreach ($allSessionKeys as $key)
                <li><code>{{ $key }}</code></li>
            @endforeach
        </ul>
    </section>

    <section class="panel">
        <h2>Actions</h2>

        <form method="POST" action="{{ route('topics.sessions.flash') }}" style="margin-bottom:10px;">
            @csrf
            <button type="submit" style="padding:10px 14px;">Create Flash Message</button>
        </form>

        <form method="POST" action="{{ route('topics.sessions.remove.theme') }}" style="margin-bottom:10px;">
            @csrf
            <button type="submit" style="padding:10px 14px;">Remove Theme Session Key</button>
        </form>

        <form method="POST" action="{{ route('topics.sessions.logout') }}">
            @csrf
            <button type="submit" style="padding:10px 14px;">Logout (Invalidate Session)</button>
        </form>
    </section>
@endsection
