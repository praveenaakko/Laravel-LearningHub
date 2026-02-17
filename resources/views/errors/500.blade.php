<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 Server Error</title>
    <style>
        body { margin:0; font-family: sans-serif; background:#111827; color:#f8fafc; }
        main { max-width:760px; margin:8vh auto; padding:24px; }
        .panel { background:#1f2937; border:1px solid #374151; border-radius:14px; padding:22px; }
        a { color:#fb923c; }
    </style>
</head>
<body>
<main>
    <section class="panel">
        <h1>500 - Internal Server Error</h1>
        <p>An unexpected application error occurred. This event has been logged for investigation.</p>
        <p><a href="{{ route('topics.errors.index') }}">Open Error Demo</a></p>
    </section>
</main>
</body>
</html>
