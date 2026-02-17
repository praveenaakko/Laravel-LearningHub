@extends('topics.layout')

@section('content')
    <section class="panel">
        <h1>Validation: Full Basics Coverage</h1>
        <p>This page explains Laravel validation topic-by-topic and maps each concept to runnable examples already implemented in this project.</p>
        <p>Docs reference: <code>Laravel 12.x - Validation</code>.</p>
    </section>

    <section class="panel">
        <h2>1. Basic Validation</h2>
        <p>Use <code>$request->validate()</code> for small flows in a controller method.</p>
<pre><code>public function basic(Request $request): RedirectResponse
{
    $request->validate([
        'basic_title' => ['required', 'string', 'min:3', 'max:80'],
        'basic_age' => ['required', 'integer', 'min:18'],
    ]);

    return back()->with('status', 'Basic inline validation passed.');
}</code></pre>
        <p>Run it in the lab form: <a href="{{ route('topics.validation.users.create') }}">Validation Lab</a></p>
    </section>

    <section class="panel">
        <h2>2. Form Request Validation</h2>
        <p>For maintainable code, move rules into dedicated request classes:</p>
        <ul>
            <li><code>app/Http/Requests/StoreUserRequest.php</code></li>
            <li><code>app/Http/Requests/UpdateUserRequest.php</code></li>
        </ul>
<pre><code>public function store(StoreUserRequest $request): RedirectResponse
{
    $validated = $request->validated();
    // business logic
}</code></pre>
    </section>

    <section class="panel">
        <h2>3. Custom Rule</h2>
        <p>Custom rule class blocks reserved usernames:</p>
        <p><code>app/Rules/NotReservedUsername.php</code></p>
<pre><code>'username' => ['required', 'alpha_dash', new NotReservedUsername]</code></pre>
    </section>

    <section class="panel">
        <h2>4. Unique Rule</h2>
        <p>Create flow uses unique email; update flow ignores the current user ID.</p>
<pre><code>// Store
'email' => ['required', 'email', 'unique:users,email']

// Update
'email' => ['sometimes', Rule::unique('users', 'email')->ignore($userId)]</code></pre>
    </section>

    <section class="panel">
        <h2>5. Conditional Validation</h2>
<pre><code>'admin_code' => [Rule::requiredIf(fn () => $this->input('role') === 'admin')]
'phone' => [Rule::requiredIf(fn () => $this->boolean('newsletter'))]</code></pre>
        <p>This is implemented in both create and update FormRequests.</p>
    </section>

    <section class="panel">
        <h2>6. Array and Nested Validation</h2>
<pre><code>'skills' => ['required', 'array', 'min:1'],
'skills.*' => ['string', 'distinct', Rule::in(['php', 'laravel', 'vue', 'testing', 'redis', 'mysql'])],
'addresses.*.city' => ['required_with:addresses', 'string'],
'addresses.*.country' => ['required_with:addresses', 'string', 'size:2']</code></pre>
    </section>

    <section class="panel">
        <h2>7. Custom Messages + After Hook</h2>
        <p>Custom messages improve UX. After hooks enforce cross-field business logic.</p>
<pre><code>public function after(): array
{
    return [function (Validator $validator): void {
        $skills = $this->input('skills', []);
        if (in_array('laravel', $skills, true) && ! in_array('php', $skills, true)) {
            $validator->errors()->add('skills', 'Selecting laravel also requires php.');
        }
    }];
}</code></pre>
    </section>

    <section class="panel">
        <h2>8. API JSON Validation Response</h2>
        <p>Endpoint: <code>POST /api/v1/topics/validation/users</code></p>
        <p>On failure it returns HTTP <code>422</code> with <code>message</code> and <code>errors</code>.</p>
<pre><code>curl -X POST http://127.0.0.1:8000/api/v1/topics/validation/users \
  -H 'Content-Type: application/json' \
  -d '{"name":"A","skills":[]}'</code></pre>
    </section>

    <section class="panel">
        <h2>Practice Flow</h2>
        <ol>
            <li>Open <a href="{{ route('topics.validation.users.create') }}">Create Lab</a> and submit invalid payloads.</li>
            <li>Trigger conditional rule failures (<code>role=admin</code> without <code>admin_code</code>).</li>
            <li>Trigger array rule failures (duplicate or unsupported <code>skills[]</code>).</li>
            <li>Call API endpoint and inspect JSON validation output.</li>
        </ol>
    </section>
@endsection
