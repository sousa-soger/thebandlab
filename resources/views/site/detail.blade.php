<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{{ $entry[0] }} | The Band Lab</title>@include('site.editorial.footer-styles')<link rel="stylesheet" href="{{ asset('assets/v2/details.css') }}">@livewireStyles</head>
<body class="detail"><header><a href="{{ route('home') }}">The Band Lab</a></header><main><h1>{{ $entry[0] }}</h1>
@if(isset($entry['facts']))
<dl class="event-facts">
    @foreach(['Date' => $entry[1]] + $entry['facts'] as $label => $value)
        <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
    @endforeach
</dl>
@else
@foreach(array_slice($entry, 1) as $paragraph)<p>{{ $paragraph }}</p>@endforeach
@endif
@if(isset($performance) && is_file(public_path("assets/v2/gallery/$slug.jpg")))
<img src="{{ asset("assets/v2/gallery/$slug.jpg") }}" alt="{{ $entry[0] }}">
@endif
@if(isset($entry['overview']))
<section class="event-overview"><h2>Event overview</h2>
    @foreach($entry['overview'] as $paragraph)<p>{{ $paragraph }}</p>@endforeach
    <a href="{{ $entry['source'] }}">Original event coverage and photos</a>
</section>
@endif
@if($slug === 'events')
@foreach(config('v2events') as $key => $event)<p><a href="{{ route('performance',$key) }}">{{ $event[0] }}</a> {{ $event[1] ?? '' }}</p>@endforeach
@endif
@if($slug === 'donate')
@foreach(['donation-form','in-kind-donation'] as $key)<p><a href="{{ route('page',$key) }}">{{ config("v2.$key")[0] }}</a></p>@endforeach
@endif
@php($form = ['newsletter'=>'newsletter-form','contact'=>'contact-form','join-us'=>'application-form','donation-form'=>'donation-form','in-kind-donation'=>'in-kind-donation-form'][$slug] ?? null)
@if($form)<livewire:dynamic-component :component="$form" />@endif
</main>@include('site.editorial.footer') @include('site.editorial.footer-scripts')</body></html>
