@if(($section['layout'] ?? '') === 'acg-concert-0')
<div class="content-stretch flex flex-col gap-[24px] items-start overflow-clip pb-[96px] pt-[40px] px-[80px] relative shrink-0 w-full" style="background-image:url(&quot;data:image/svg+xml;utf8,&lt;svg viewBox='0 0 1440 533' xmlns='http://www.w3.org/2000/svg' preserveAspectRatio='none'&gt;&lt;rect x='0' y='0' height='100%' width='100%' fill='url(%23grad)' opacity='1'/&gt;&lt;defs&gt;&lt;radialGradient id='grad' gradientUnits='userSpaceOnUse' cx='0' cy='0' r='10' gradientTransform='matrix(100.8 0 0 47.97 1080 213.2)'&gt;&lt;stop stop-color='rgba(75,92,107,1)' offset='0'/&gt;&lt;stop stop-color='rgba(55,68,79,1)' offset='0.19'/&gt;&lt;stop stop-color='rgba(35,43,51,1)' offset='0.38'/&gt;&lt;stop stop-color='rgba(25,31,36,1)' offset='0.55'/&gt;&lt;stop stop-color='rgba(15,18,20,1)' offset='0.72'/&gt;&lt;stop stop-color='rgba(11,11,11,1)' offset='1'/&gt;&lt;/radialGradient&gt;&lt;/defs&gt;&lt;/svg&gt;&quot;)" data-section="Hero">
  <p class="[word-break:break-word]  font-normal leading-[normal] not-italic relative shrink-0 text-[#a9a9a3] text-[11px] tracking-[1.1px] uppercase whitespace-pre">{{ $section['copy'][0]['text'] ?? '' }}</p>
  <div class="content-stretch flex gap-[40px] items-end overflow-clip relative shrink-0 w-full" data-section="Frame">
    <div class="[word-break:break-word] content-stretch flex flex-[1_0_0] flex-col gap-[26px] items-start min-w-px not-italic overflow-clip relative uppercase" data-section="Frame">
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#c9ae82] text-[12px] tracking-[1.68px] whitespace-nowrap">
        {{ $section['copy'][1]['text'] ?? '' }}
      </p>
      <h1 class=" font-medium leading-none min-w-full relative shrink-0 text-[#ededea] text-[96px] tracking-[-1.92px] w-[min-content]">
        {{ $section['copy'][2]['text'] ?? '' }}
      </h1>
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#d2d2cd] text-[13px] tracking-[0.52px] w-[540px]">
        {{ $section['copy'][3]['text'] ?? '' }}
      </p>
    </div>
    @include('site.editorial.photo', ['eager' => true, 'image' => $section['image'] ?? null, 'imageAlt' => $section['alt'] ?? null, 'slot' => 'acg-concert-stadium-wide-shot-lights-and-crowd', 'classes' =>"bg-[#161615] border border-[#4a4a46] border-dashed content-stretch flex flex-col h-[360px] items-start justify-end p-[14px] relative shrink-0 w-[460px]", 'caption' =>"Photo · stadium wide shot, lights and crowd (profile p.17)"])
  </div>
</div>
@endif
@if(($section['layout'] ?? '') === 'acg-concert-1')
<div class="border-[#262624] border-b border-solid border-t content-stretch flex flex-col items-start overflow-clip px-[80px] py-[40px] relative shrink-0 w-full" data-section="Numbers">
  <div class="[word-break:break-word] content-stretch flex gap-[28px] items-start not-italic overflow-clip relative shrink-0 uppercase w-full" data-section="Frame">
    <div class="content-stretch flex flex-[1_0_0] flex-col gap-[8px] items-start min-w-px overflow-clip relative" data-section="Frame">
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#a9a9a3] text-[11px] tracking-[1.54px] w-full">
        {{ $section['copy'][0]['text'] ?? '' }}
      </p>
      <p class=" font-medium leading-[1.1] relative shrink-0 text-[#ededea] text-[26px] tracking-[-0.52px] w-full">
        {{ $section['copy'][1]['text'] ?? '' }}
      </p>
    </div>
    <div class="content-stretch flex flex-[1_0_0] flex-col gap-[8px] items-start min-w-px overflow-clip relative" data-section="Frame">
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#a9a9a3] text-[11px] tracking-[1.54px] w-full">
        {{ $section['copy'][2]['text'] ?? '' }}
      </p>
      <p class=" font-medium leading-[1.1] relative shrink-0 text-[#ededea] text-[26px] tracking-[-0.52px] w-full">
        {{ $section['copy'][3]['text'] ?? '' }}
      </p>
    </div>
    <div class="content-stretch flex flex-[1_0_0] flex-col gap-[8px] items-start min-w-px overflow-clip relative" data-section="Frame">
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#a9a9a3] text-[11px] tracking-[1.54px] w-full">
        {{ $section['copy'][4]['text'] ?? '' }}
      </p>
      <p class=" font-medium leading-[1.1] relative shrink-0 text-[#ededea] text-[26px] tracking-[-0.52px] w-full">
        {{ $section['copy'][5]['text'] ?? '' }}
      </p>
    </div>
    <div class="content-stretch flex flex-[1_0_0] flex-col gap-[8px] items-start min-w-px overflow-clip relative" data-section="Frame">
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#a9a9a3] text-[11px] tracking-[1.54px] w-full">
        {{ $section['copy'][6]['text'] ?? '' }}
      </p>
      <p class=" font-medium leading-[1.1] relative shrink-0 text-[#ededea] text-[26px] tracking-[-0.52px] w-full">
        {{ $section['copy'][7]['text'] ?? '' }}
      </p>
    </div>
  </div>
</div>
@endif
@if(($section['layout'] ?? '') === 'acg-concert-2')
<div class="content-stretch flex flex-col items-start overflow-clip px-[80px] py-[110px] relative shrink-0 w-full" data-section="About the night">
  <div class="[word-break:break-word] content-stretch flex gap-[56px] items-start not-italic overflow-clip relative shrink-0 w-full" data-section="Frame">
    <div class="content-stretch flex flex-col gap-[14px] items-start overflow-clip relative shrink-0 uppercase w-[300px]" data-section="Frame">
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#a98b5d] text-[12px] tracking-[0.12px] whitespace-nowrap">
        {{ $section['copy'][0]['text'] ?? '' }}
      </p>
      <h2 class=" font-medium leading-[1.15] min-w-full relative shrink-0 text-[#ededea] text-[22px] tracking-[0.44px] w-[min-content]">
        {{ $section['copy'][1]['text'] ?? '' }}
      </h2>
    </div>
    <div class="content-stretch flex flex-[1_0_0] flex-col  font-normal gap-[18px] items-start leading-[1.6] min-w-px overflow-clip relative text-[#d2d2cd] text-[17px]" data-section="Frame">
      <p class="relative shrink-0 w-full">
        {{ $section['copy'][2]['text'] ?? '' }}
      </p>
      <p class="relative shrink-0 w-full">
        {{ $section['copy'][3]['text'] ?? '' }}
      </p>
    </div>
  </div>
</div>
@endif
@if(($section['layout'] ?? '') === 'acg-concert-3')
<div class="content-stretch flex flex-col gap-[16px] items-start overflow-clip pb-[110px] px-[80px] relative shrink-0 w-full" data-section="Photos">
  <h2 class="sr-only">Concert photos</h2>
  @if(!empty($section['photos']))
    @include('site.editorial.gallery-photos')
  @else
  <div class="content-stretch flex gap-[16px] items-start overflow-clip relative shrink-0 w-full" data-section="Frame">
    @include('site.editorial.photo', ['slot' => 'acg-concert-conductor-and-orchestra', 'classes' =>"bg-[#161615] border border-[#4a4a46] border-dashed content-stretch flex flex-[1_0_0] flex-col h-[380px] items-start justify-end min-w-px p-[14px] relative", 'caption' =>"Photo · conductor and orchestra"])
    @include('site.editorial.photo', ['slot' => 'acg-concert-soloist-under-spotlights', 'classes' =>"bg-[#161615] border border-[#4a4a46] border-dashed content-stretch flex flex-col h-[380px] items-start justify-end p-[14px] relative shrink-0 w-[420px]", 'caption' =>"Photo · soloist under spotlights"])
  </div>
  <div class="content-stretch flex gap-[16px] items-start overflow-clip relative shrink-0 w-full" data-section="Frame">
    @include('site.editorial.photo', ['slot' => 'acg-concert-avantgardey-on-stage', 'classes' =>"bg-[#161615] border border-[#4a4a46] border-dashed content-stretch flex flex-[1_0_0] flex-col h-[260px] items-start justify-end min-w-px p-[14px] relative", 'caption' =>"Photo · Avantgardey on stage"])
    @include('site.editorial.photo', ['slot' => 'acg-concert-choir', 'classes' =>"bg-[#161615] border border-[#4a4a46] border-dashed content-stretch flex flex-[1_0_0] flex-col h-[260px] items-start justify-end min-w-px p-[14px] relative", 'caption' =>"Photo · choir"])
    @include('site.editorial.photo', ['slot' => 'acg-concert-audience-with-lights', 'classes' =>"bg-[#161615] border border-[#4a4a46] border-dashed content-stretch flex flex-[1_0_0] flex-col h-[260px] items-start justify-end min-w-px p-[14px] relative", 'caption' =>"Photo · audience with lights"])
  </div>
  @endif
</div>
@endif
@if(($section['layout'] ?? '') === 'acg-concert-4')
<div class="bg-[#15130f] content-stretch flex flex-col items-start overflow-clip px-[80px] py-[100px] relative shrink-0 w-full" data-section="The series">
  <div class="content-stretch flex gap-[56px] items-start overflow-clip relative shrink-0 w-full" data-section="Frame">
    <div class="[word-break:break-word] content-stretch flex flex-col gap-[14px] items-start not-italic overflow-clip relative shrink-0 uppercase w-[300px]" data-section="Frame">
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#a98b5d] text-[12px] tracking-[0.12px] whitespace-nowrap">
        {{ $section['copy'][0]['text'] ?? '' }}
      </p>
      <h2 class=" font-medium leading-[1.15] min-w-full relative shrink-0 text-[#ededea] text-[22px] tracking-[0.44px] w-[min-content]">
        {{ $section['copy'][1]['text'] ?? '' }}
      </h2>
    </div>
    <div class="border-[#33332f] border-solid border-t content-stretch flex flex-[1_0_0] flex-col items-start min-w-px overflow-clip relative" data-section="Frame">
      <div class="[word-break:break-word] content-stretch flex gap-[20px] items-start leading-[normal] not-italic overflow-clip relative shrink-0 uppercase w-full" data-section="Frame">
        <div class="content-stretch flex flex-[1_0_0] flex-col gap-[6px] items-start min-w-px overflow-clip py-[20px] relative" data-section="Frame">
          <p class=" font-normal min-w-full relative shrink-0 text-[#a9a9a3] text-[11px] tracking-[1.32px] w-[min-content]">
            {{ $section['copy'][2]['text'] ?? '' }}
          </p>
          <p class=" font-medium relative shrink-0 text-[#ededea] text-[18px] tracking-[0.18px] whitespace-nowrap">
            {{ $section['copy'][3]['text'] ?? '' }}
          </p>
          <p class=" font-normal relative shrink-0 text-[#a9a9a3] text-[12px] tracking-[0.48px] whitespace-nowrap">
            {{ $section['copy'][4]['text'] ?? '' }}
          </p>
        </div>
        <div class="content-stretch flex flex-[1_0_0] flex-col gap-[6px] items-start min-w-px overflow-clip py-[20px] relative" data-section="Frame">
          <p class=" font-normal min-w-full relative shrink-0 text-[#a9a9a3] text-[11px] tracking-[1.32px] w-[min-content]">
            {{ $section['copy'][5]['text'] ?? '' }}
          </p>
          <p class=" font-medium relative shrink-0 text-[#ededea] text-[18px] tracking-[0.18px] whitespace-nowrap">
            {{ $section['copy'][6]['text'] ?? '' }}
          </p>
          <p class=" font-normal relative shrink-0 text-[#a9a9a3] text-[12px] tracking-[0.48px] whitespace-nowrap">
            {{ $section['copy'][7]['text'] ?? '' }}
          </p>
        </div>
        <div class="content-stretch flex flex-[1_0_0] flex-col gap-[6px] items-start min-w-px overflow-clip py-[20px] relative" data-section="Frame">
          <p class=" font-normal min-w-full relative shrink-0 text-[#c9ae82] text-[11px] tracking-[1.32px] w-[min-content]">
            {{ $section['copy'][8]['text'] ?? '' }}
          </p>
          <p class=" font-medium relative shrink-0 text-[#ededea] text-[18px] tracking-[0.18px] whitespace-nowrap">
            {{ $section['copy'][9]['text'] ?? '' }}
          </p>
          <p class=" font-normal relative shrink-0 text-[#a9a9a3] text-[12px] tracking-[0.48px] whitespace-nowrap">
            {{ $section['copy'][10]['text'] ?? '' }}
          </p>
        </div>
      </div>
    </div>
  </div>
</div>
@endif
@if(($section['layout'] ?? '') === 'acg-concert-5')
<div class="content-stretch flex flex-col items-start overflow-clip pb-[120px] pt-[100px] px-[80px] relative shrink-0 w-full" data-section="Next steps">
  <div class="[word-break:break-word] content-stretch flex gap-[20px] items-start not-italic overflow-clip relative shrink-0 uppercase w-full" data-section="Frame">
    @php($firstNextStepUrl = $section['links'][0]['url'] ?? '/shop')
    @if(config('editorial.shop_enabled') || !str_starts_with($firstNextStepUrl, '/shop'))
    <div class="border border-[#33332f] border-solid content-stretch flex flex-[1_0_0] flex-col gap-[10px] items-start min-h-[160px] min-w-px overflow-clip p-[28px] relative" data-section="Frame">
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#c9ae82] text-[11px] tracking-[1.32px] whitespace-nowrap">
        {{ $section['copy'][0]['text'] ?? '' }}
      </p>
      <p class=" font-medium leading-[1.05] min-w-full relative shrink-0 text-[#ededea] text-[26px] tracking-[-0.39px] w-[min-content]">
        {{ $section['copy'][1]['text'] ?? '' }}
      </p>
      <a class="block cursor-pointer  font-normal leading-[0] relative shrink-0 text-[#ededea] text-[12px] tracking-[1.2px] whitespace-nowrap" href="{{ $firstNextStepUrl }}">
        <p class="leading-[normal]">{{ $section['copy'][2]['text'] ?? '' }}</p>
      </a>
    </div>
    @endif
    <div class="border border-[#33332f] border-solid content-stretch flex flex-[1_0_0] flex-col gap-[10px] items-start min-h-[160px] min-w-px overflow-clip p-[28px] relative" data-section="Frame">
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#c9ae82] text-[11px] tracking-[1.32px] whitespace-nowrap">
        {{ $section['copy'][3]['text'] ?? '' }}
      </p>
      <p class=" font-medium leading-[1.05] min-w-full relative shrink-0 text-[#ededea] text-[26px] tracking-[-0.39px] w-[min-content]">
        {{ $section['copy'][4]['text'] ?? '' }}
      </p>
      <a class="block cursor-pointer  font-normal leading-[0] relative shrink-0 text-[#ededea] text-[12px] tracking-[1.2px] whitespace-nowrap" href="{{ $section['links'][1]['url'] ?? '/programmes#join' }}">
        <p class="leading-[normal]">{{ $section['copy'][5]['text'] ?? '' }}</p>
      </a>
    </div>
    <div class="border border-[#33332f] border-solid content-stretch flex flex-[1_0_0] flex-col gap-[10px] items-start min-h-[160px] min-w-px overflow-clip p-[28px] relative" data-section="Frame">
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#c9ae82] text-[11px] tracking-[1.32px] whitespace-nowrap">
        {{ $section['copy'][6]['text'] ?? '' }}
      </p>
      <p class=" font-medium leading-[1.05] min-w-full relative shrink-0 text-[#ededea] text-[26px] tracking-[-0.39px] w-[min-content]">
        {{ $section['copy'][7]['text'] ?? '' }}
      </p>
      <a class="block cursor-pointer  font-normal leading-[0] relative shrink-0 text-[#ededea] text-[12px] tracking-[1.2px] whitespace-nowrap" href="{{ $section['links'][2]['url'] ?? '/book-us#enquiry' }}">
        <p class="leading-[normal]">{{ $section['copy'][8]['text'] ?? '' }}</p>
      </a>
    </div>
  </div>
</div>
@endif
