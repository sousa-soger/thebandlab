@php
    $sections = collect($item->sections);
    $hasOriginalHero = $sections->contains(fn ($block) => ($block['type'] ?? '') === 'hero' || ($block['type'] ?? '') === 'original'
        && in_array($block['layout'] ?? '', ['acg-concert-0', 'sibocfest-0'], true));
@endphp
<div class="item-page item-page-{{ $item->template }}">
    @unless($hasOriginalHero)
        <header class="item-hero">
            <div>
                <a href="{{ route('editorial.concerts') }}">← Concerts</a>
                @if($item->subtitle)<p class="item-kicker">{{ $item->subtitle }}</p>@endif
                <h1>{{ $item->title }}</h1>
                @if($item->notice)<p class="item-notice">{{ $item->notice }}</p>@endif
                @if($item->primary_cta_url || $item->secondary_cta_url)
                    <div class="item-cta-group">
                        @if($item->primary_cta_url)
                            <a class="editorial-button editorial-primary" href="{{ $item->primary_cta_url }}" @if(str_starts_with($item->primary_cta_url, 'http')) target="_blank" rel="noopener" @endif @if($item->slug === 'enchanted-christmas' || str_contains($item->primary_cta_url, 't2u.asia/e/50852')) data-track="buy_tickets" @endif>[ {{ $item->primary_cta_label ?: 'Buy tickets' }} ]</a>
                        @endif
                        @if($item->secondary_cta_url)
                            <a class="editorial-button" href="{{ $item->secondary_cta_url }}" @if(str_starts_with($item->secondary_cta_url, 'http')) target="_blank" rel="noopener" @endif @if($item->slug === 'enchanted-christmas' || str_contains($item->secondary_cta_url, 't2u.asia/e/52940')) data-track="gift_a_seat" @endif>[ {{ $item->secondary_cta_label ?: 'Learn more' }} ]</a>
                        @endif
                    </div>
                @endif
                @if($item->description)<p>{{ $item->description }}</p>@endif
                @if($item->sub_description)<p>{{ $item->sub_description }}</p>@endif
            </div>
            @if($item->image)
                @php($dims = \App\Support\ResponsiveImage::dimensions($item->image))
                @php($srcset = \App\Support\ResponsiveImage::srcset($item->image))
                <img src="{{ \App\Support\ResponsiveImage::publicVariantUrl($item->image, 1400) }}"
                     @if($srcset) srcset="{{ $srcset }}" sizes="(max-width: 700px) 100vw, 40vw" @endif
                     @if($dims['width']) width="{{ $dims['width'] }}" height="{{ $dims['height'] }}" @endif
                     alt="{{ $item->image_alt ?: $item->title }}"
                     loading="eager" fetchpriority="high">
            @endif
        </header>
    @endunless
    @if($item->price || $item->primary_cta_url || $item->secondary_cta_url)
        <div class="item-price">
            @if($item->price)<span class="item-price-text">{{ $item->price }}</span>@endif
            @if($item->primary_cta_url || $item->secondary_cta_url)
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
    @endif
    @foreach($sections as $section)
        @if($section['type'] === 'original')
            @if(str_starts_with($section['layout'] ?? '', 'acg-concert-'))
                @include('site.editorial.acg-concert')
            @elseif(str_starts_with($section['layout'] ?? '', 'sibocfest-'))
                @include('site.editorial.sibocfest')
            @endif
        @else
            @include('site.editorial.section')
        @endif
    @endforeach
</div>
