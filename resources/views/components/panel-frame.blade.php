<div class="panel">
    @isset($heading)
        <h2>{{ $heading }}</h2>
    @endisset

    {{ $slot }}
</div>
