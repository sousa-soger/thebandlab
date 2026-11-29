@php($type = $section['type'])
<section class="{{ $type === 'hero' ? 'item-hero' : 'item-section' }} section-{{ $type }}">
    <div>
        @if(!empty($section['subtitle']))<p class="item-kicker">{{ $section['subtitle'] }}</p>@endif
        @if($type === 'hero')<h1>{{ $section['heading'] }}</h1>@else<h2>{{ $section['heading'] }}</h2>@endif
    </div>
    <div>
        @if(!empty($section['body']))<p>{{ $section['body'] }}</p>@endif
        @if(!empty($section['image']))
            @php($dims = \App\Support\ResponsiveImage::dimensions($section['image']))
            @php($srcset = \App\Support\ResponsiveImage::srcset($section['image']))
            <figure><img src="{{ \App\Support\ResponsiveImage::publicVariantUrl($section['image'], $type === 'hero' ? 1400 : 800) }}"
                         @if($srcset) srcset="{{ $srcset }}" sizes="(max-width: 700px) 100vw, 75vw" @endif
                         @if($dims['width']) width="{{ $dims['width'] }}" height="{{ $dims['height'] }}" @endif
                         alt="{{ $section['alt'] ?? $section['caption'] ?? '' }}"
                         loading="{{ $type === 'hero' ? 'eager' : 'lazy' }}"
                         @if($type === 'hero') fetchpriority="high" @endif>
                @if(!empty($section['caption']))<figcaption>{{ $section['caption'] }}</figcaption>@endif</figure>
        @endif
        @if(!empty($section['photos']))
            @include('site.editorial.gallery-photos')
        @endif
        @if(!empty($section['facts']))
            <dl>@foreach($section['facts'] as $fact)<div><dt>{{ $fact['label'] }}</dt><dd>{{ $fact['value'] }}</dd></div>@endforeach</dl>
        @endif
        @foreach($section['links'] ?? [] as $link)
            @if(config('editorial.shop_enabled') || !str_starts_with($link['url'] ?? '', '/shop'))
                <a class="editorial-button" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
            @endif
        @endforeach
        @if(isset($item) && ($item->primary_cta_url || $item->secondary_cta_url) && preg_match('/ticket|price|tier|seat/i', $section['heading'] ?? ''))
            <div class="item-cta-group">
                @if($item->primary_cta_url)
                    <a class="editorial-button editorial-primary" href="{{ $item->primary_cta_url }}" @if(str_starts_with($item->primary_cta_url, 'http')) target="_blank" rel="noopener" @endif @if($item->slug === 'enchanted-christmas' || str_contains($item->primary_cta_url, 't2u.asia/e/50852')) data-track="buy_tickets" @endif>[ {{ $item->primary_cta_label ?: 'Buy tickets' }} ]</a>
                @endif
                @if($item->secondary_cta_url)
                    <a class="editorial-button" href="{{ $item->secondary_cta_url }}" @if(str_starts_with($item->secondary_cta_url, 'http')) target="_blank" rel="noopener" @endif @if($item->slug === 'enchanted-christmas' || str_contains($item->secondary_cta_url, 't2u.asia/e/52940')) data-track="gift_a_seat" @endif>[ {{ $item->secondary_cta_label ?: 'Learn more' }} ]</a>
                @endif
            </div>
        @endif
    </div>
</section>
