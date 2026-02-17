@extends('layouts.app')

@section('content')
    <h2>1) CSRF Protected HTML Form</h2>

    @if (session('status'))
        <p style="color: green;">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <div style="color: #b91c1c;">
            <p><strong>Validation errors:</strong></p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('csrf.demo.submit') }}" style="display: grid; gap: 0.75rem; max-width: 520px;">
        @csrf
        <label>
            Name
            <input type="text" name="name" value="{{ old('name') }}" required>
        </label>

        <label>
            Email
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>

        <label>
            Message
            <textarea name="message" rows="4" required>{{ old('message') }}</textarea>
        </label>

        <button type="submit">Submit (with CSRF)</button>
    </form>

    <hr>

    <h2>2) Missing CSRF Token Demo</h2>
    <p>Submitting this form without <code>@csrf</code> will fail with <strong>419 Page Expired</strong>.</p>

    <form method="POST" action="{{ route('csrf.demo.submit') }}" style="display: grid; gap: 0.75rem; max-width: 520px;">
        <label>
            Name
            <input type="text" name="name" value="No Token User" required>
        </label>

        <label>
            Email
            <input type="email" name="email" value="no-token@example.com" required>
        </label>

        <label>
            Message
            <textarea name="message" rows="3" required>This request should fail.</textarea>
        </label>

        <button type="submit">Submit (without CSRF)</button>
    </form>

    <hr>

    <h2>3) Axios AJAX with CSRF Token</h2>
    <p>The layout sets Axios <code>X-CSRF-TOKEN</code> from the meta tag.</p>

    <button type="button" id="ajax-submit">Send AJAX POST</button>
    <pre id="ajax-result" style="background: #f3f4f6; padding: 1rem;"></pre>
@endsection

@push('scripts')
<script>
    document.getElementById('ajax-submit').addEventListener('click', async () => {
        const resultNode = document.getElementById('ajax-result');
        resultNode.textContent = 'Sending request...';

        try {
            const response = await axios.post('{{ route('csrf.demo.ajax') }}', {
                name: 'Ajax User',
                email: 'ajax@example.com',
                message: 'Sent via Axios with CSRF token header.',
            }, {
                headers: { 'Accept': 'application/json' }
            });

            resultNode.textContent = JSON.stringify(response.data, null, 2);
        } catch (error) {
            resultNode.textContent = error.response
                ? JSON.stringify(error.response.data, null, 2)
                : String(error);
        }
    });
</script>
@endpush
