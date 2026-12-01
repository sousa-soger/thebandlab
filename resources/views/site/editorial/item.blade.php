@php
    $sections = collect($item->detailSections());
    $hasOriginalHero = $sections->contains(\App\Models\EditorialItem::isHeroSection(...));
@endphp
<div class="item-page item-page-{{ $item->template }}">
    @unless($hasOriginalHero)
        <header class="item-hero">
            <div>
                <a href="{{ route('editorial.concerts') }}">← Concerts</a>
                @if($item->subtitle)<p class="item-kicker">{{ $item->subtitle }}</p>@endif
                <h1>{{ $item->title }}</h1>
                @if($item->notice)<p class="item-notice">{{ $item->notice }}</p>@endif
                @include('site.editorial.item-buttons')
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
    @foreach($sections as $section)
        @if($section['type'] === 'ticket-bar')
            @include('site.editorial.ticket-bar')
        @elseif($section['type'] === 'original')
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
