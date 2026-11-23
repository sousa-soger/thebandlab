<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#050505">
    <title>{{ $title ?? 'The Band Lab' }}</title>
    <meta name="description" content="{{ $description ?? 'The Band Lab connects music education, ensembles, voices, strings, and events across Sarawak.' }}">
    <meta property="og:title" content="{{ $title ?? 'The Band Lab' }}">
    <meta property="og:description" content="{{ $description ?? 'Music education and community programmes across four Labs.' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage ?? asset('images/tbl-ensemble-hero.png') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body
    class="site-body"
    data-page="{{ $pageKey ?? 'default' }}"
    style="--lab-accent: {{ $labAccent ?? '#EDEDED' }}; --lab-accent-dark: {{ $labAccentDark ?? '#111111' }};"
>
    <a class="skip-link" href="#main-content">Skip to content</a>
    @include('partials.navigation')

    <main id="main-content" class="site-main">
        @yield('content')
    </main>

    @include('partials.footer')
    @livewireScripts
</body>
</html>
