<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    @include('site.partials.seo', ['seoScreen' => request()->path()])
    @include('site.editorial.footer-styles')
    <link rel="stylesheet" href="{{ asset('assets/v2/details.css') }}">
    @include('site.partials.analytics')
    @livewireStyles
</head>
<body class="detail">
    <header><a href="{{ route('home') }}">The Band Lab</a></header>
    <main>
        <h1>{{ $title }}</h1>
        @if($instrumentOffer ?? false)
            <livewire:in-kind-donation-form />
        @endif
    </main>
    @include('site.editorial.footer')
    @include('site.editorial.footer-scripts')
</body>
</html>
