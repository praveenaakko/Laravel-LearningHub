<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Laravel Blade Demo' }}</title>
    <style>
        :root {
            --bg: #0b1220;
            --panel: #111b2e;
            --text: #e6edf7;
            --muted: #9db0cb;
            --line: #2a3a58;
            --accent: #38bdf8;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at top right, #12233d 0%, var(--bg) 46%);
            color: var(--text);
        }
        .shell { max-width: 1100px; margin: 0 auto; padding: 24px; }
        .nav {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 16px;
            padding: 12px;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: rgba(17, 27, 46, 0.82);
        }
        .nav a {
            color: var(--text);
            text-decoration: none;
            border: 1px solid var(--line);
            border-radius: 999px;
            padding: 8px 12px;
            font-size: 14px;
        }
        .nav a:hover { border-color: var(--accent); }
        .panel {
            border: 1px solid var(--line);
            border-radius: 14px;
            padding: 18px;
            background: rgba(17, 27, 46, 0.82);
            margin-bottom: 12px;
        }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 10px; }
        p, li { color: var(--muted); line-height: 1.6; }
        input, button {
            width: 100%;
            margin-top: 8px;
            padding: 10px;
            border-radius: 10px;
            border: 1px solid var(--line);
            background: #0b1527;
            color: var(--text);
        }
        button {
            background: linear-gradient(120deg, #0284c7, #0ea5e9);
            color: #eaf8ff;
            border: 0;
            cursor: pointer;
        }
        code {
            background: #0a1426;
            border: 1px solid var(--line);
            border-radius: 6px;
            padding: 2px 6px;
            color: #d9f1ff;
        }
    </style>
</head>
<body>
<div class="shell">
    <nav class="nav">
        <a href="{{ route('home') }}">Learning Hub</a>
        <a href="{{ route('topics.blade.home') }}">Blade Home</a>
        <a href="{{ route('topics.blade.admin') }}">Blade Admin</a>
    </nav>

    @yield('content')
</div>

@stack('scripts')
</body>
</html>
