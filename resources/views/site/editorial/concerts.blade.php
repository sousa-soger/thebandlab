<div class="content-stretch flex flex-col items-start overflow-clip px-[80px] py-[96px] relative shrink-0 w-full" style="background-image:url(&quot;data:image/svg+xml;utf8,&lt;svg viewBox='0 0 1440 379' xmlns='http://www.w3.org/2000/svg' preserveAspectRatio='none'&gt;&lt;rect x='0' y='0' height='100%' width='100%' fill='url(%23grad)' opacity='1'/&gt;&lt;defs&gt;&lt;radialGradient id='grad' gradientUnits='userSpaceOnUse' cx='0' cy='0' r='10' gradientTransform='matrix(100.8 0 0 34.11 1080 151.6)'&gt;&lt;stop stop-color='rgba(94,103,98,1)' offset='0'/&gt;&lt;stop stop-color='rgba(72,79,75,1)' offset='0.19'/&gt;&lt;stop stop-color='rgba(49,55,52,1)' offset='0.38'/&gt;&lt;stop stop-color='rgba(34,38,36,1)' offset='0.55'/&gt;&lt;stop stop-color='rgba(18,20,19,1)' offset='0.72'/&gt;&lt;stop stop-color='rgba(11,11,11,1)' offset='1'/&gt;&lt;/radialGradient&gt;&lt;/defs&gt;&lt;/svg&gt;&quot;)" data-section="Hero">
  <div class="content-stretch flex items-end overflow-clip relative shrink-0 w-full" data-section="Frame">
    <div class="[word-break:break-word] content-stretch flex flex-[1_0_0] flex-col gap-[26px] items-start min-w-px not-italic overflow-clip relative uppercase" data-section="Frame">
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#c9ae82] text-[12px] tracking-[1.68px] whitespace-nowrap">
        ■ Concerts · Kuching and beyond
      </p>
      <h1 class=" font-medium leading-none relative shrink-0 text-[#ededea] text-[88px] tracking-[-1.76px] w-[900px]">
        Come and listen.
      </h1>
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#d2d2cd] text-[13px] tracking-[0.52px] w-[540px]">
        Original productions, free community concerts and festivals. Borneo’s first full-orchestra anime concert started here.
      </p>
    </div>
  </div>
</div>
<div class="content-stretch flex flex-col items-start overflow-clip pb-[80px] pt-[96px] px-[80px] relative shrink-0 w-full" data-section="Upcoming" id="upcoming">
  <div class="content-stretch flex gap-[56px] items-start overflow-clip relative shrink-0 w-full" data-section="Frame">
    <div class="[word-break:break-word] content-stretch flex flex-col gap-[14px] items-start not-italic overflow-clip relative shrink-0 uppercase w-[300px]" data-section="Frame">
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#a98b5d] text-[12px] tracking-[0.12px] whitespace-nowrap">
        ■■
      </p>
      <p class=" font-medium leading-[1.15] min-w-full relative shrink-0 text-[#ededea] text-[22px] tracking-[0.44px] w-[min-content]">
        Upcoming.
      </p>
    </div>
    <div class="content-stretch flex flex-[1_0_0] flex-col gap-[20px] items-start min-w-px overflow-clip relative" data-section="Frame">
      @foreach($upcoming as $item)
      <div class="border border-[#33332f] border-solid content-stretch flex items-start overflow-clip relative shrink-0 w-full" data-section="Upcoming/{{ $item->title }}">
        <a href="{{ $item->publicUrl() }}" class="shrink-0">
          @include('site.editorial.photo', ['classes' =>"bg-[#161615] border border-[#4a4a46] border-dashed content-stretch flex flex-col items-start justify-end p-[14px] relative shrink-0 size-[240px]", 'image' => $item->image, 'caption' => 'Poster · '.$item->title])
        </a>
        <div class="content-stretch flex flex-[1_0_0] flex-col gap-[12px] items-start min-w-px overflow-clip p-[24px] relative" data-section="Frame">
          <p class="[word-break:break-word]  font-normal leading-[normal] min-w-full not-italic relative shrink-0 text-[#c9ae82] text-[11px] tracking-[1.32px] uppercase w-[min-content]">
            {{ $item->subtitle }}
          </p>
          <a href="{{ $item->publicUrl() }}" class="[word-break:break-word]  font-medium leading-none min-w-full not-italic relative shrink-0 text-[#ededea] text-[30px] tracking-[-0.6px] uppercase w-[min-content]">
            {{ $item->title }}
          </a>
          <p class="[word-break:break-word]  font-normal leading-[normal] min-w-full not-italic relative shrink-0 text-[#c4c4be] text-[12px] tracking-[0.48px] uppercase w-[min-content]">
            {{ $item->description }}
          </p>
          <div class="content-stretch flex flex-wrap gap-[10px] items-start overflow-clip relative shrink-0" data-section="Frame">
            @if($item->primary_cta_url)
              <a class="editorial-button {{ $item->slug === 'enchanted-christmas' ? 'editorial-primary' : '' }}" href="{{ $item->primary_cta_url }}" @if(str_starts_with($item->primary_cta_url, 'http')) target="_blank" rel="noopener" @endif @if($item->slug === 'enchanted-christmas' || str_contains($item->primary_cta_url, 't2u.asia/e/50852')) data-track="buy_tickets" @endif>[ {{ $item->primary_cta_label ?: 'Buy tickets' }} ]</a>
            @else
              <a class="editorial-button" href="{{ $item->publicUrl() }}">[ Details ]</a>
            @endif
            @if(config('editorial.shop_enabled') && $item->slug === 'enchanted-christmas')
            <a class="border border-[#ededea] border-solid content-stretch cursor-pointer flex items-center min-h-[44px] px-[20px] py-[15px] relative shrink-0" href="/shop"><span class="text-[12px] font-semibold tracking-[1.2px] uppercase text-[#ededea]">[ Concert merch ]</span></a>
            @endif
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</div>
<div class="content-stretch flex flex-col gap-[28px] items-start overflow-clip pb-[120px] pt-[40px] px-[80px] relative shrink-0 w-full" data-section="Past concerts" id="past">
  <div class="content-stretch flex items-end justify-between overflow-clip relative shrink-0 w-full" data-section="Frame">
    <div class="[word-break:break-word] content-stretch flex flex-col gap-[12px] items-start not-italic overflow-clip relative shrink-0 uppercase whitespace-nowrap" data-section="Frame">
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#a98b5d] text-[12px] tracking-[0.12px]">
        ■■
      </p>
      <p class=" font-medium leading-none relative shrink-0 text-[#ededea] text-[52px] tracking-[-1.04px]">
        Past concerts.
      </p>
    </div>
    <div class="content-stretch flex gap-[8px] items-start overflow-clip relative shrink-0" data-section="Frame">
      <button type="button" class="editorial-filter" data-filter="All" data-filter-kind="concert" aria-pressed="true">All</button>
      <button type="button" class="editorial-filter" data-filter="Production" data-filter-kind="concert" aria-pressed="false">Productions</button>
      <button type="button" class="editorial-filter" data-filter="Community" data-filter-kind="concert" aria-pressed="false">Community</button>
      <button type="button" class="editorial-filter" data-filter="Client events" data-filter-kind="concert" aria-pressed="false">Client events</button>
      <button type="button" class="editorial-filter" data-filter="Festival" data-filter-kind="concert" aria-pressed="false">Festivals</button>
      <button type="button" class="editorial-filter" data-filter="Exchange" data-filter-kind="concert" aria-pressed="false">Exchange</button>
    </div>
  </div>
  <div class="editorial-concert-grid" data-section="Frame">
    @foreach($past as $item)
    <a class="content-stretch flex flex-col gap-[10px] items-start overflow-clip relative shrink-0 w-[413px]" data-section="Concert/{{ $item->title }}" data-category="{{ $item->category }}" href="{{ $item->publicUrl() }}">
      @include('site.editorial.photo', ['classes' =>"bg-[#161615] border border-[#4a4a46] border-dashed content-stretch flex flex-col h-[200px] items-start justify-end p-[14px] relative shrink-0 w-[413px]", 'image' => $item->image, 'caption' => 'Photo · '.$item->title])
      <p class="[word-break:break-word]  font-normal leading-[normal] not-italic relative shrink-0 text-[#c9ae82] text-[10px] text-left tracking-[1.2px] uppercase whitespace-nowrap">
        {{ $item->subtitle }}
      </p>
      <p class="[word-break:break-word]  font-medium leading-[1.1] min-w-full not-italic relative shrink-0 text-[#ededea] text-[19px] text-left tracking-[-0.19px] uppercase w-[min-content]">
        {{ $item->title }}
      </p>
      <div class="[word-break:break-word] border-[#262624] border-solid border-t content-stretch flex  font-normal items-start justify-between leading-[normal] not-italic overflow-clip pt-[8px] relative shrink-0 text-[#a9a9a3] text-[11px] text-left tracking-[0.88px] uppercase w-full whitespace-nowrap" data-section="Frame">
        <p class="relative shrink-0">
          {{ $item->description }}
        </p>
        <p class="relative shrink-0">
          {{ $item->sub_description }}
        </p>
      </div>
    </a>
    @endforeach
  </div>
</div>
