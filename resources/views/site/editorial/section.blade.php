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
        @if(isset($item) && preg_match('/ticket|price|tier|seat/i', $section['heading'] ?? ''))
            @include('site.editorial.item-buttons')
        @endif
    </div>
</section>
