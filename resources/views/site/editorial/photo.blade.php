@php
    $placement = isset($slot) ? $siteImages->get($slot) : null;
    $path = $image ?? $placement?->image;
@endphp
<div class="{{ $classes }}" data-section="Photo placeholder" @isset($slot) id="placement-{{ $slot }}" @endisset>
    @if($path)
        <img src="{{ asset('storage/'.$path) }}" alt="{{ $imageAlt ?? $placement?->alt ?? $caption }}" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover">
    @else
        <p class="text-[#a9a9a3] text-[10px] tracking-[0.8px] uppercase">{{ $caption }}</p>
    @endif
</div>
