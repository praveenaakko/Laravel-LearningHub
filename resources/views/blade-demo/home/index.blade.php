@extends('layouts.app')

@section('content')
    @if (session('status'))
        <x-notice-box type="success">
            {{ session('status') }}
        </x-notice-box>
    @endif

    <section class="panel">
        <h1>{{ $pageTitle }}</h1>
        <p>Compiled views path: <code>{{ $compiledViewsPath }}</code></p>
        <p>Clear compiled views with: <code>php artisan view:clear</code></p>
        @badge('Custom Blade Directive Active')
    </section>

    <x-notice-box type="success">
        Anonymous component with slot content is working.
    </x-notice-box>

    <x-panel-frame>
        <x-slot:heading>Named Slot Example</x-slot:heading>
        <p>Named slot <code>heading</code> plus default <code>$slot</code> body content.</p>
    </x-panel-frame>

    <div class="grid" style="margin-top:12px;">
        @foreach ($features as $feature)
            <x-info-card :title="$feature" value="Demo">
                <span>Rendered inside class-based component slot.</span>
            </x-info-card>
        @endforeach
    </div>

    <section class="panel">
        <h2>Control Structures + Escaping</h2>
        @if (count($features) > 0)
            <p>Feature count: {{ count($features) }}</p>
        @else
            <p>No features configured.</p>
        @endif

        <p>Escaped output: {{ $escapedExample }}</p>
        <p>Unescaped output: {!! $unescapedHtml !!}</p>
    </section>

    <section class="panel">
        <h2>Auth Directives</h2>
        @auth
            <p>Authenticated user: {{ auth()->user()->name }}</p>
        @endauth

        @guest
            <p>You are currently browsing as a guest.</p>
        @endguest
    </section>

    <section class="panel">
        <h2>CSRF Demo Form</h2>
        <form method="POST" action="{{ route('topics.blade.submit') }}">
            @csrf
            <label for="demo_input">Type something</label>
            <input id="demo_input" name="demo_input" placeholder="CSRF-protected field">
            <button type="submit">Submit</button>
        </form>
        <p>Purpose: show <code>@csrf</code> token usage inside Blade forms.</p>
    </section>
@endsection

@push('scripts')
    <script>
        console.log('Blade demo script pushed via @stack("scripts") in layout.');
    </script>
@endpush
