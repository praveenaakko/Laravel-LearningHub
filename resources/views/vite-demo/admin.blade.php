@extends('vite-demo.layout')

@push('vite-assets')
    {{-- Additional admin-only entry points --}}
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
@endpush

@section('content')
    <h1>Admin Asset Entry Point</h1>
    <p>Current mode: <strong>{{ $mode }}</strong></p>

    <p>This page loads admin-specific CSS/JS as a separate entry point.</p>
    <button id="load-chart" type="button">Load Code-Split Module</button>
    <pre id="chart-output" style="padding:12px; border:1px solid #ccc;"></pre>

    <div id="admin-vue"></div>
@endsection
