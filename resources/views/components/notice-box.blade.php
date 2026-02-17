@props(['type' => 'info'])

@php
    $tone = match ($type) {
        'success' => 'background:#14532d;border-color:#22c55e;color:#dcfce7;',
        'warning' => 'background:#78350f;border-color:#f59e0b;color:#fef3c7;',
        default => 'background:#1e293b;border-color:#38bdf8;color:#e0f2fe;',
    };
@endphp

<div style="border:1px solid;padding:12px;border-radius:12px;{{ $tone }}">
    {{ $slot }}
</div>
