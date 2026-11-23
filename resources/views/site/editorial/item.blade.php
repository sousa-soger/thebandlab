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
                @if($item->description)<p>{{ $item->description }}</p>@endif
                @if($item->sub_description)<p>{{ $item->sub_description }}</p>@endif
            </div>
            @if($item->image)<img src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->title }}">@endif
        </header>
    @endunless
    @if($item->price)<p class="item-price">{{ $item->price }}</p>@endif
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
