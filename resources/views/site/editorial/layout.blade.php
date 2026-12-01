<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('site.partials.seo')
    @include('site.editorial.footer-styles')
    @if(in_array($screen, ['item','product'], true))<link rel="stylesheet" href="{{ asset('assets/v2/item.css') }}?v={{ substr(hash_file('sha256', public_path('assets/v2/item.css')), 0, 16) }}">@endif
    @include('site.partials.analytics')
    @livewireStyles
</head>
<body class="editorial-site">
    <a href="#main" class="skip-link">Skip to content</a>
    @include('site.editorial.header')
    <main id="main">
        @if(isset($cartCount) && $screen !== 'confirmed') @include('site.editorial.shop-bar') @endif
        @if($errors->any() && isset($cartCount))
            <ul class="editorial-errors" role="alert">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif
        @include('site.editorial.'.$screen)
    </main>
    @unless(in_array($screen, ['product', 'cart', 'checkout', 'confirmed'], true))
        @include('site.editorial.footer', ['showWhatsAppNumber' => true])
    @endunless
    @include('site.editorial.footer-scripts')
</body>
</html>
