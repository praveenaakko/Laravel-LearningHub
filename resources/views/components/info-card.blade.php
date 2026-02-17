<div class="panel">
    <h3 style="margin-top:0;">{{ $title }}</h3>
    @if ($value)
        <p><strong>{{ $value }}</strong></p>
    @endif
    <div>
        {{ $slot }}
    </div>
</div>
