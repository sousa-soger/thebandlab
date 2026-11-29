@php
    $placement = isset($slot) ? $siteImages->get($slot) : null;
    $path = $image ?? $placement?->image;
    $isHero = $eager ?? false;
@endphp
<div class="{{ $classes }}" data-section="Photo placeholder" @isset($slot) id="placement-{{ $slot }}" @endisset>
    @if($path)
        @php($dims = \App\Support\ResponsiveImage::dimensions($path))
        @php($srcset = \App\Support\ResponsiveImage::srcset($path))
        <img src="{{ \App\Support\ResponsiveImage::publicVariantUrl($path, $isHero ? 1400 : 800) }}"
             @if($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes ?? ($isHero ? '(max-width: 760px) 100vw, 480px' : '(max-width: 760px) 100vw, 420px') }}" @endif
             @if($dims['width']) width="{{ $dims['width'] }}" height="{{ $dims['height'] }}" @endif
             alt="{{ $imageAlt ?? $placement?->alt ?? $caption }}"
             loading="{{ $isHero ? 'eager' : 'lazy' }}"
             @if($isHero) fetchpriority="high" @endif
             style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover">
    @else
        <p class="text-[#a9a9a3] text-[10px] tracking-[0.8px] uppercase">{{ $caption }}</p>
    @endif
</div>
