@extends('layouts.app')

@section('content')
    <section class="panel">
        <h1>{{ $pageTitle }}</h1>
        <p>{!! $rawHtmlNote !!}</p>
    </section>

    <section class="panel">
        <h2>Admin Metrics</h2>
        <div class="grid">
            @foreach ($cards as $card)
                <x-info-card :title="$card['label']" :value="(string) $card['value']">
                    <x-slot:default>
                        <p style="margin:0;">Class-based component using props and default slot.</p>
                    </x-slot:default>
                </x-info-card>
            @endforeach
        </div>
    </section>
@endsection
