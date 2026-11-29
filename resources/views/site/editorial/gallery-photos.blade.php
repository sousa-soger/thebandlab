<div class="section-photos">
    @foreach($section['photos'] as $photo)
        @php($dims = \App\Support\ResponsiveImage::dimensions($photo['image']))
        @php($srcset = \App\Support\ResponsiveImage::srcset($photo['image']))
        <figure><img src="{{ \App\Support\ResponsiveImage::publicVariantUrl($photo['image'], 800) }}"
                     @if($srcset) srcset="{{ $srcset }}" sizes="(max-width: 700px) 100vw, 33vw" @endif
                     @if($dims['width']) width="{{ $dims['width'] }}" height="{{ $dims['height'] }}" @endif
                     alt="{{ $photo['alt'] ?? '' }}" loading="lazy">
            @if(!empty($photo['caption']))<figcaption>{{ $photo['caption'] }}</figcaption>@endif
        </figure>
    @endforeach
</div>
