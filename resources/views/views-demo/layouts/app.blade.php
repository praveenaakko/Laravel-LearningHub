<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Views Demo' }}</title>
    <style>
        :root {
            --bg: #08121f;
            --panel: #0f2033;
            --text: #f4f8ff;
            --muted: #b7c5d9;
            --line: #2b4563;
            --accent: #3cb7ff;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(160deg, #07111c, #10243a);
            color: var(--text);
        }
        .shell { max-width: 1100px; margin: 0 auto; padding: 24px; }
        .top {
            display: flex; flex-wrap: wrap; gap: 10px;
            padding: 14px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: rgba(15, 32, 51, 0.82);
            margin-bottom: 16px;
        }
        .top a {
            text-decoration: none;
            color: var(--text);
            border: 1px solid var(--line);
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 14px;
        }
        .top a:hover { border-color: var(--accent); }
        .panel {
            border: 1px solid var(--line);
            border-radius: 14px;
            background: rgba(15, 32, 51, 0.82);
            padding: 18px;
            margin-bottom: 12px;
        }
        h1 { margin: 0 0 10px; }
        h2 { margin: 0 0 8px; }
        p, li { color: var(--muted); line-height: 1.6; }
        code {
            background: #0a1727;
            border: 1px solid var(--line);
            border-radius: 6px;
            padding: 2px 6px;
            color: #d6eeff;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 10px;
        }
    </style>
</head>
<body>
<div class="shell">
    <nav class="top">
        <a href="{{ route('home') }}">Learning Hub</a>
        <a href="{{ route('topics.views.home') }}">Views Home</a>
        <a href="{{ route('topics.views.admin.dashboard') }}">Admin Dashboard</a>
        <a href="{{ route('topics.views.admin.panel') }}">Admin Panel</a>
    </nav>

    @yield('content')
</div>
</body>
</html>
