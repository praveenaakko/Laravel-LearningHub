@extends('topics.layout')

@section('content')
    <section class="panel">
        <h1>Validation Demo</h1>
        <p>This page demonstrates basic validation, FormRequest validation, custom rules, unique rules, conditional logic, array validation, custom messages, and after-validation hooks.</p>
        <p>API endpoint: <code>POST /api/v1/topics/validation/users</code></p>

        @if (session('status'))
            <p><strong>{{ session('status') }}</strong></p>
        @endif

        @if (session('validated_payload'))
            <h3>Last Validated Payload</h3>
            <pre>{{ json_encode(session('validated_payload'), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
        @endif

        @if ($errors->any())
            <h3>Validation Errors</h3>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="panel">
        <h2>{{ $mode === 'edit' ? 'Update User (UpdateUserRequest)' : 'Create User (StoreUserRequest)' }}</h2>

        <form method="POST" action="{{ $mode === 'edit' ? route('topics.validation.users.update', ['userId' => $userId]) : route('topics.validation.users.store') }}">
            @csrf
            @if ($mode === 'edit')
                @method('PUT')
            @endif

            <label>Name</label>
            <input type="text" name="name" value="{{ old('name', $demoUser['name'] ?? '') }}" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">

            <label>Username (custom rule: reserved names blocked)</label>
            <input type="text" name="username" value="{{ old('username', $demoUser['username'] ?? '') }}" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">

            <label>Email (unique rule)</label>
            <input type="email" name="email" value="{{ old('email', $demoUser['email'] ?? '') }}" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">

            <label>Password</label>
            <input type="password" name="password" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">

            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">

            <label>Role</label>
            <select name="role" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">
                <option value="member" @selected(old('role', $demoUser['role'] ?? 'member') === 'member')>member</option>
                <option value="admin" @selected(old('role', $demoUser['role'] ?? '') === 'admin')>admin</option>
            </select>

            <label>Admin Code (required for admin role)</label>
            <input type="text" name="admin_code" value="{{ old('admin_code') }}" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">

            <label style="display:flex; gap:8px; align-items:center; margin-bottom:8px;">
                <input type="checkbox" name="newsletter" value="1" @checked(old('newsletter', $demoUser['newsletter'] ?? false))>
                Subscribe to newsletter (phone becomes required)
            </label>

            <label>Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $demoUser['phone'] ?? '') }}" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">

            <label>Skills (array validation)</label>
            <div style="margin:8px 0 12px;">
                @foreach ($availableSkills as $skill)
                    <label style="display:inline-flex; align-items:center; gap:6px; margin-right:12px;">
                        <input type="checkbox" name="skills[]" value="{{ $skill }}" @checked(in_array($skill, old('skills', $demoUser['skills'] ?? []), true))>
                        {{ $skill }}
                    </label>
                @endforeach
            </div>

            <label>Address 1 City</label>
            <input type="text" name="addresses[0][city]" value="{{ old('addresses.0.city') }}" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">

            <label>Address 1 Country (2-letter code)</label>
            <input type="text" name="addresses[0][country]" value="{{ old('addresses.0.country') }}" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">

            <label>GitHub URL</label>
            <input type="url" name="metadata[github]" value="{{ old('metadata.github') }}" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">

            <button type="submit" style="padding:10px 14px;">{{ $mode === 'edit' ? 'Update' : 'Create' }} User</button>
        </form>

        @if ($mode !== 'edit')
            <p style="margin-top:12px;">Update demo: <a href="{{ route('topics.validation.users.edit', ['userId' => 1]) }}">Open Edit Form</a></p>
        @endif
    </section>

    <section class="panel">
        <h2>Basic Validation (Controller <code>$request->validate()</code>)</h2>
        <form method="POST" action="{{ route('topics.validation.basic') }}">
            @csrf

            <label>Title</label>
            <input type="text" name="basic_title" value="{{ old('basic_title') }}" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">

            <label>Age</label>
            <input type="number" name="basic_age" value="{{ old('basic_age') }}" style="display:block; width:100%; margin:6px 0 12px; padding:10px;">

            <button type="submit" style="padding:10px 14px;">Run Basic Validation</button>
        </form>
        <p style="margin-top:10px;"><small>Old input persists after validation failure via redirect.</small></p>
    </section>
@endsection
