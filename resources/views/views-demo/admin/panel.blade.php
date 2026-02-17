@extends('views-demo.layouts.app')

@section('content')
    <section class="panel">
        <h1>{{ $pageTitle }}</h1>
        <p>Example nested view path with dot notation: <code>views-demo.admin.panel</code></p>
    </section>

    <section class="panel">
        <h2>Sections</h2>
        <div class="grid">
            @foreach ($sections as $section)
                <div class="panel">
                    <strong>{{ ucfirst($section) }}</strong>
                    <p>Panel block for the {{ $section }} section.</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection
