<div class="section-photos">
    @foreach($section['photos'] as $photo)
        <figure><img src="{{ asset('storage/'.$photo['image']) }}" alt="{{ $photo['alt'] ?? '' }}" loading="lazy">
            @if(!empty($photo['caption']))<figcaption>{{ $photo['caption'] }}</figcaption>@endif
        </figure>
    @endforeach
</div>
