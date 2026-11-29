@php
    $seo = \App\Support\Seo::resolve(
        screen: $seoScreen ?? ($screen ?? null),
        fallbackTitle: $title ?? null,
        item: $item ?? null,
        product: $product ?? null,
    );
@endphp
<title>{{ $seo['title'] }}</title>
@if($seo['description'] !== '')
    <meta name="description" content="{{ $seo['description'] }}">
@endif
@if($seo['robots'])
    <meta name="robots" content="{{ $seo['robots'] }}">
@endif
<link rel="canonical" href="{{ $seo['canonical'] }}">
<meta property="og:title" content="{{ $seo['title'] }}">
@if($seo['description'] !== '')
    <meta property="og:description" content="{{ $seo['description'] }}">
@endif
<meta property="og:image" content="{{ $seo['og_image'] }}">
<meta property="og:url" content="{{ $seo['canonical'] }}">
<meta property="og:type" content="{{ $seo['og_type'] }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo['title'] }}">
@if($seo['description'] !== '')
    <meta name="twitter:description" content="{{ $seo['description'] }}">
@endif
<meta name="twitter:image" content="{{ $seo['og_image'] }}">
@foreach($seo['json_ld'] as $block)
<script type="application/ld+json">{!! json_encode($block, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endforeach
