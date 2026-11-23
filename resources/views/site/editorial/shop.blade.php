<div class="[word-break:break-word] content-stretch flex flex-col gap-[20px] items-start not-italic overflow-clip pb-[64px] pt-[80px] px-[80px] relative shrink-0 uppercase w-full" style="background-image:url(&quot;data:image/svg+xml;utf8,&lt;svg viewBox='0 0 1440 343' xmlns='http://www.w3.org/2000/svg' preserveAspectRatio='none'&gt;&lt;rect x='0' y='0' height='100%' width='100%' fill='url(%23grad)' opacity='1'/&gt;&lt;defs&gt;&lt;radialGradient id='grad' gradientUnits='userSpaceOnUse' cx='0' cy='0' r='10' gradientTransform='matrix(100.8 0 0 34.3 1080 102.9)'&gt;&lt;stop stop-color='rgba(94,103,98,1)' offset='0'/&gt;&lt;stop stop-color='rgba(72,79,75,1)' offset='0.19'/&gt;&lt;stop stop-color='rgba(49,55,52,1)' offset='0.38'/&gt;&lt;stop stop-color='rgba(34,38,36,1)' offset='0.55'/&gt;&lt;stop stop-color='rgba(18,20,19,1)' offset='0.72'/&gt;&lt;stop stop-color='rgba(11,11,11,1)' offset='1'/&gt;&lt;/radialGradient&gt;&lt;/defs&gt;&lt;/svg&gt;&quot;)" data-section="Hero">
  <p class=" font-normal leading-[normal] relative shrink-0 text-[#c9ae82] text-[12px] tracking-[1.68px] whitespace-nowrap">
    ■ Shop · [Sample products and prices]
  </p>
  <h1 class=" font-medium leading-none relative shrink-0 text-[#ededea] text-[96px] tracking-[-1.92px] w-[900px]">
    Wear the music.
  </h1>
  <p class=" font-normal leading-[normal] relative shrink-0 text-[#d2d2cd] text-[13px] tracking-[0.52px] w-[560px]">
    Event drops, seasonal pieces and everyday essentials. Drops are made to order: we produce once the pre-order closes, so nothing goes to waste.
  </p>
</div>
<div class="content-stretch flex flex-col gap-[28px] items-start overflow-clip pb-[120px] pt-[48px] px-[80px] relative shrink-0 w-full" data-section="Products" id="shop">
  <div class="content-stretch flex gap-[8px] items-start overflow-clip relative shrink-0" data-section="Frame">
    <button type="button" class="editorial-filter" data-filter="All" data-filter-kind="product" aria-pressed="true">All</button>
    @foreach($products->pluck('category')->filter()->unique() as $category)
        <button type="button" class="editorial-filter" data-filter="{{ $category }}" data-filter-kind="product" aria-pressed="false">{{ $category }}</button>
    @endforeach
  </div>
  <div class="content-start cursor-pointer flex flex-wrap gap-[36px_20px] items-start overflow-clip relative shrink-0 w-full" data-section="Frame">
    @foreach($products as $entry)
    <a class="content-stretch flex flex-col gap-[10px] items-start overflow-clip relative shrink-0 w-[413px]" data-section="Product/{{ $entry->title }}" href="{{ route('shop.product', $entry->slug) }}" data-category="{{ $entry->category }}">
      <div class="h-[300px] overflow-clip relative shrink-0 w-[413px]" data-section="Image">
        @include('site.editorial.photo', ['image' => $entry->image, 'imageAlt' => $entry->alt, 'classes' =>"absolute bg-[#161615] border border-[#4a4a46] border-dashed content-stretch flex flex-col h-[300px] items-start justify-end left-0 p-[14px] top-0 w-[413px]", 'caption' =>"Photo"])
        <div class="absolute bg-[#dcdcd6] content-stretch flex items-start left-[12px] overflow-clip px-[8px] py-[4px] top-[12px]" data-section="Badge">
          <p class="[word-break:break-word]  font-semibold leading-[normal] not-italic relative shrink-0 text-[#0b0b0b] text-[10px] text-left tracking-[1px] uppercase whitespace-nowrap">
            {{ $entry->badge }}
          </p>
        </div>
      </div>
      <p class="[word-break:break-word]  font-normal leading-[normal] not-italic relative shrink-0 text-[#c9ae82] text-[10px] text-left tracking-[1.2px] uppercase whitespace-nowrap">
        {{ $entry->category }}
      </p>
      <div class="[word-break:break-word] content-stretch flex  font-medium items-start justify-between not-italic overflow-clip relative shrink-0 text-[#ededea] text-[17px] text-left tracking-[0.17px] uppercase w-full" data-section="Frame">
        <p class="flex-[1_0_0] leading-[1.15] min-w-px relative">
          {{ $entry->title }}
        </p>
        <p class="leading-[normal] relative shrink-0 whitespace-nowrap">
          RM{{ number_format($entry->price_cents / 100, 2) }}
        </p>
      </div>
      <p class="[word-break:break-word]  font-normal leading-[normal] min-w-full not-italic relative shrink-0 text-[#a9a9a3] text-[11px] text-left tracking-[0.66px] uppercase w-[min-content]">
        {{ $entry->subtitle }}
      </p>
    </a>
    @endforeach
  </div>
</div>
