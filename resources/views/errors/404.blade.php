<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 Not Found</title>
    <style>
        body { margin:0; font-family: sans-serif; background:#0f172a; color:#e2e8f0; }
        main { max-width:760px; margin:8vh auto; padding:24px; }
        .panel { background:#111827; border:1px solid #334155; border-radius:14px; padding:22px; }
        a { color:#38bdf8; }
    </style>
</head>
<body>
<main>
    <section class="panel">
        <h1>404 - Page Not Found</h1>
        <p>The page you requested could not be found. Verify the URL or return to the learning hub.</p>
        <p><a href="{{ route('home') }}">Back to Learning Hub</a></p>
    </section>
</main>
</body>
</html>
