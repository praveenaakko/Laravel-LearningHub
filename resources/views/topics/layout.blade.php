<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Laravel Learning Hub' }}</title>
    <style>
        :root {
            --bg: #0d1117;
            --panel: #161b22;
            --text: #e6edf3;
            --muted: #9da7b3;
            --line: #30363d;
            --accent: #ff4d3f;
            --accent-soft: rgba(255, 77, 63, 0.14);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial;
            background: radial-gradient(circle at 10% 10%, #2a0906 0%, var(--bg) 30%);
            color: var(--text);
        }
        .wrap { max-width: 1100px; margin: 0 auto; padding: 24px; }
        .topbar {
            display: flex; gap: 10px; flex-wrap: wrap; align-items: center;
            margin-bottom: 20px; padding: 12px;
            background: rgba(22, 27, 34, 0.8);
            border: 1px solid var(--line); border-radius: 12px;
            position: sticky; top: 12px; backdrop-filter: blur(8px);
        }
        .chip {
            display: inline-block; padding: 8px 12px; border-radius: 999px;
            border: 1px solid var(--line); color: var(--text); text-decoration: none; font-size: 14px;
            background: #0f141b;
        }
        .chip:hover { border-color: var(--accent); }
        .chip.active { border-color: var(--accent); background: var(--accent-soft); }
        .panel {
            background: rgba(22, 27, 34, 0.85);
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 16px;
        }
        h1 { margin: 0 0 8px; font-size: 32px; }
        h2 { margin: 0 0 10px; font-size: 24px; }
        h3 { margin: 16px 0 8px; font-size: 18px; color: #ffd7d2; }
        p, li { color: var(--muted); line-height: 1.65; }
        ul { margin: 10px 0 0 18px; }
        code {
            background: #0f141b; border: 1px solid var(--line);
            border-radius: 6px; padding: 2px 6px; color: #ffd7d2;
        }
        pre {
            margin: 10px 0 0; padding: 14px;
            border-radius: 10px; border: 1px solid var(--line);
            background: #0f141b; color: #c9d1d9; overflow: auto;
        }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 12px; }
        .card {
            border: 1px solid var(--line); border-radius: 12px;
            background: #0f141b; padding: 14px;
        }
        .card a { color: #ffd7d2; text-decoration: none; }
        .card a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="wrap">
        <nav class="topbar">
            <a class="chip {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Learning Hub</a>
            <a class="chip {{ request()->routeIs('topics.routing.web') ? 'active' : '' }}" href="{{ route('topics.routing.web') }}">Routing</a>
            <a class="chip {{ request()->routeIs('topics.middleware.web') ? 'active' : '' }}" href="{{ route('topics.middleware.web') }}">Middleware</a>
            <a class="chip {{ request()->routeIs('topics.csrf.web') ? 'active' : '' }}" href="{{ route('topics.csrf.web') }}">CSRF</a>
            <a class="chip {{ request()->routeIs('topics.controllers.web') ? 'active' : '' }}" href="{{ route('topics.controllers.web') }}">Controllers</a>
            <a class="chip {{ request()->routeIs('responses.*') ? 'active' : '' }}" href="{{ route('responses.demo.web') }}">Responses</a>
            <a class="chip {{ request()->routeIs('topics.views.*') ? 'active' : '' }}" href="{{ route('topics.views.home') }}">Views</a>
            <a class="chip {{ request()->routeIs('topics.blade.*') ? 'active' : '' }}" href="{{ route('topics.blade.home') }}">Blade</a>
            <a class="chip {{ request()->routeIs('topics.vite.*') ? 'active' : '' }}" href="{{ route('topics.vite.index') }}">Vite</a>
            <a class="chip {{ request()->routeIs('topics.urls.*') ? 'active' : '' }}" href="{{ route('topics.urls.index') }}">URLs</a>
            <a class="chip {{ request()->routeIs('topics.sessions.*') ? 'active' : '' }}" href="{{ route('topics.sessions.index') }}">Sessions</a>
            <a class="chip {{ request()->routeIs('topics.validation.*') ? 'active' : '' }}" href="{{ route('topics.validation.index') }}">Validation</a>
            <a class="chip {{ request()->routeIs('topics.errors.*') ? 'active' : '' }}" href="{{ route('topics.errors.index') }}">Errors</a>
            <a class="chip {{ request()->routeIs('topics.logging.*') ? 'active' : '' }}" href="{{ route('topics.logging.index') }}">Logging</a>
        </nav>

        @yield('content')
    </div>
</body>
</html>
