<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Vite Demo' }}</title>

    {{-- Base entry points loaded in both dev and production via Vite/manifest --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('vite-assets')
</head>
<body>
    <main style="max-width: 980px; margin: 2rem auto; font-family: sans-serif; line-height: 1.55;">
        <nav style="display:flex; gap:10px; margin-bottom:1rem;">
            <a href="{{ route('home') }}">Learning Hub</a>
            <a href="{{ route('topics.vite.index') }}">Vite Home</a>
            <a href="{{ route('topics.vite.admin') }}">Vite Admin</a>
        </nav>

        @yield('content')
    </main>
</body>
</html>
