@php
    $ga4Id = config('editorial.analytics.ga4_id');
    $plausibleDomain = config('editorial.analytics.plausible_domain');
@endphp
@if($ga4Id)
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4Id }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', @js($ga4Id));
    </script>
@endif
@if($plausibleDomain)
    <script defer data-domain="{{ $plausibleDomain }}" src="https://plausible.io/js/script.tagged-events.js"></script>
    <script>
        window.plausible = window.plausible || function() { (window.plausible.q = window.plausible.q || []).push(arguments); };
    </script>
@endif
<script>
    window.tblTrack = function(name, props) {
        if (typeof window.gtag === 'function') {
            window.gtag('event', name, props || {});
        }
        if (typeof window.plausible === 'function') {
            window.plausible(name, { props: props || {} });
        }
    };
</script>
