@extends('topics.layout')

@section('content')
    <section class="panel">
        <h1>Session Login Demo</h1>
        <p>Use demo credentials to create session data and regenerate session ID on login.</p>
        <p>Email: <code>{{ $defaultEmail }}</code> | Password: <code>{{ $defaultPasswordHint }}</code></p>

        @if (session('status'))
            <p><strong>{{ session('status') }}</strong></p>
        @endif

        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('topics.sessions.login.perform') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">

            <label for="password">Password</label>
            <input id="password" name="password" type="password" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">

            <label for="theme">Theme</label>
            <select id="theme" name="theme" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">
                <option value="dark" @selected(old('theme') === 'dark')>dark</option>
                <option value="light" @selected(old('theme') === 'light')>light</option>
            </select>

            <button type="submit" style="padding:10px 14px;">Login</button>
        </form>

        <p style="margin-top:10px;">
            <small>Old input demo: email and theme are repopulated after validation/auth failure.</small>
        </p>
    </section>
@endsection
