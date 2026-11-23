@php($type = $section['type'])
<section class="{{ $type === 'hero' ? 'item-hero' : 'item-section' }} section-{{ $type }}">
    <div>
        @if(!empty($section['subtitle']))<p class="item-kicker">{{ $section['subtitle'] }}</p>@endif
        @if($type === 'hero')<h1>{{ $section['heading'] }}</h1>@else<h2>{{ $section['heading'] }}</h2>@endif
    </div>
    <div>
        @if(!empty($section['body']))<p>{{ $section['body'] }}</p>@endif
        @if(!empty($section['image']))
            <figure><img src="{{ asset('storage/'.$section['image']) }}" alt="{{ $section['alt'] ?? $section['caption'] ?? '' }}" loading="lazy">
                @if(!empty($section['caption']))<figcaption>{{ $section['caption'] }}</figcaption>@endif</figure>
        @endif
        @if(!empty($section['photos']))
            @include('site.editorial.gallery-photos')
        @endif
        @if(!empty($section['facts']))
            <dl>@foreach($section['facts'] as $fact)<div><dt>{{ $fact['label'] }}</dt><dd>{{ $fact['value'] }}</dd></div>@endforeach</dl>
        @endif
        @foreach($section['links'] ?? [] as $link)
            <a class="editorial-button" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
        @endforeach
    </div>
</section>
