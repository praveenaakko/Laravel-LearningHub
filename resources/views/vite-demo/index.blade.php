@extends('vite-demo.layout')

@section('content')
    <h1>Vite: Theory + Lab</h1>
    <p>Current mode: <strong>{{ $mode }}</strong></p>
    <p>Compiled assets manifest path: <code>{{ $manifestPath }}</code></p>

    <h2>Core Concepts</h2>
    <ul>
        <li>Use <code>@vite(...)</code> for both dev server assets and production manifest assets.</li>
        <li>Separate entry points for app/admin concerns.</li>
        <li>Use dynamic imports for code splitting.</li>
        <li>Use hashed build output from <code>manifest.json</code> for cache busting.</li>
    </ul>

    <h2>What This Project Implements</h2>
    <ul>
        <li><code>resources/js/app.js</code> and <code>resources/js/admin.js</code></li>
        <li><code>resources/css/app.css</code> and <code>resources/css/admin.css</code></li>
        <li>Vue integration via <code>@vitejs/plugin-vue</code></li>
        <li>Code split sample in <code>resources/js/charts.js</code> loaded on demand</li>
    </ul>

    <h2>Run Commands</h2>
    <pre><code>cd apps/api
npm install
npm run dev
npm run build</code></pre>

    <div id="app-vue"></div>
@endsection
