@if(($section['layout'] ?? '') === 'sibocfest-0')
<div class="content-stretch flex flex-col items-start overflow-clip px-[80px] py-[96px] relative shrink-0 w-full" style="background-image:url(&quot;data:image/svg+xml;utf8,&lt;svg viewBox='0 0 1440 552' xmlns='http://www.w3.org/2000/svg' preserveAspectRatio='none'&gt;&lt;rect x='0' y='0' height='100%' width='100%' fill='url(%23grad)' opacity='1'/&gt;&lt;defs&gt;&lt;radialGradient id='grad' gradientUnits='userSpaceOnUse' cx='0' cy='0' r='10' gradientTransform='matrix(100.8 0 0 49.68 1080 220.8)'&gt;&lt;stop stop-color='rgba(94,103,98,1)' offset='0'/&gt;&lt;stop stop-color='rgba(72,79,75,1)' offset='0.19'/&gt;&lt;stop stop-color='rgba(49,55,52,1)' offset='0.38'/&gt;&lt;stop stop-color='rgba(34,38,36,1)' offset='0.55'/&gt;&lt;stop stop-color='rgba(18,20,19,1)' offset='0.72'/&gt;&lt;stop stop-color='rgba(11,11,11,1)' offset='1'/&gt;&lt;/radialGradient&gt;&lt;/defs&gt;&lt;/svg&gt;&quot;)" data-section="Hero">
  <div class="content-stretch flex gap-[40px] items-end overflow-clip relative shrink-0 w-full" data-section="Frame">
    <div class="content-stretch flex flex-[1_0_0] flex-col gap-[26px] items-start min-w-px overflow-clip relative" data-section="Frame">
      <p class="[word-break:break-word]  font-normal leading-[normal] not-italic relative shrink-0 text-[#c9ae82] text-[12px] tracking-[1.68px] uppercase whitespace-nowrap">
        {{ $section['copy'][0]['text'] ?? '' }}
      </p>
      <h1 class="[word-break:break-word]  font-medium leading-none min-w-full not-italic relative shrink-0 text-[#ededea] text-[112px] tracking-[-2.24px] uppercase w-[min-content]">
        {{ $section['copy'][1]['text'] ?? '' }}
      </h1>
      <p class="[word-break:break-word]  font-normal leading-[normal] not-italic relative shrink-0 text-[#d2d2cd] text-[13px] tracking-[0.52px] uppercase w-[540px]">
        {{ $section['copy'][2]['text'] ?? '' }}
      </p>
      <div class="content-stretch flex gap-[16px] items-center overflow-clip relative shrink-0" data-section="Frame">
        <a class="bg-[#ededea] content-stretch flex items-center min-h-[44px] px-[20px] py-[15px] relative shrink-0" href="{{ $section['links'][0]['url'] ?? '/sibocfest#register' }}"><span class="text-[12px] font-semibold tracking-[1.2px] uppercase text-[#0b0b0b]">{{ $section['links'][0]['label'] ?? '[ Register interest for 2028 ]' }}</span></a>
        <a class="border border-[#ededea] border-solid content-stretch cursor-pointer flex items-center min-h-[44px] px-[20px] py-[15px] relative shrink-0" href="{{ $section['links'][1]['url'] ?? '/the-band-lab-japan' }}"><span class="text-[12px] font-semibold tracking-[1.2px] uppercase text-[#ededea]">{{ $section['links'][1]['label'] ?? '[ With The Band Lab Japan ]' }}</span></a>
      </div>
    </div>
    @include('site.editorial.photo', ['eager' => true, 'image' => $section['image'] ?? null, 'imageAlt' => $section['alt'] ?? null, 'slot' => 'sibocfest-finale-about-300-performers', 'classes' =>"bg-[#161615] border border-[#4a4a46] border-dashed content-stretch flex flex-col h-[360px] items-start justify-end p-[14px] relative shrink-0 w-[460px]", 'caption' =>"Photo · finale, about 300 performers (profile p.20)"])
  </div>
</div>
@endif
@if(($section['layout'] ?? '') === 'sibocfest-1')
<div class="[word-break:break-word] border-[#262624] border-b border-solid border-t content-stretch flex flex-col gap-[20px] items-start leading-[normal] not-italic overflow-clip px-[80px] py-[40px] relative shrink-0 w-full" data-section="SIBOCFest 2026 in numbers">
  <p class=" font-normal relative shrink-0 text-[#a9a9a3] text-[11px] tracking-[1.54px] uppercase w-full">{{ $section['copy'][0]['text'] ?? '' }}</p>
  <div class="content-stretch flex gap-[28px] items-start overflow-clip relative shrink-0 w-full" data-section="Frame">
    <div class="content-stretch flex flex-[1_0_0] flex-col gap-[8px] items-start min-w-px overflow-clip relative" data-section="Frame">
      <p class=" font-medium relative shrink-0 text-[#ededea] text-[52px] tracking-[-1.56px] whitespace-nowrap">
        {{ $section['copy'][1]['text'] ?? '' }}
      </p>
      <p class=" font-normal min-w-full relative shrink-0 text-[#a9a9a3] text-[11px] tracking-[1.1px] uppercase w-[min-content]">
        {{ $section['copy'][2]['text'] ?? '' }}
      </p>
    </div>
    <div class="content-stretch flex flex-[1_0_0] flex-col gap-[8px] items-start min-w-px overflow-clip relative" data-section="Frame">
      <p class=" font-medium relative shrink-0 text-[#ededea] text-[52px] tracking-[-1.56px] whitespace-nowrap">
        {{ $section['copy'][3]['text'] ?? '' }}
      </p>
      <p class=" font-normal min-w-full relative shrink-0 text-[#a9a9a3] text-[11px] tracking-[1.1px] uppercase w-[min-content]">
        {{ $section['copy'][4]['text'] ?? '' }}
      </p>
    </div>
    <div class="content-stretch flex flex-[1_0_0] flex-col gap-[8px] items-start min-w-px overflow-clip relative" data-section="Frame">
      <p class=" font-medium relative shrink-0 text-[#ededea] text-[52px] tracking-[-1.56px] whitespace-nowrap">
        {{ $section['copy'][5]['text'] ?? '' }}
      </p>
      <p class=" font-normal min-w-full relative shrink-0 text-[#a9a9a3] text-[11px] tracking-[1.1px] uppercase w-[min-content]">
        {{ $section['copy'][6]['text'] ?? '' }}
      </p>
    </div>
    <div class="content-stretch flex flex-[1_0_0] flex-col gap-[8px] items-start min-w-px overflow-clip relative" data-section="Frame">
      <p class=" font-medium relative shrink-0 text-[#ededea] text-[52px] tracking-[-1.56px] whitespace-nowrap">
        {{ $section['copy'][7]['text'] ?? '' }}
      </p>
      <p class=" font-normal min-w-full relative shrink-0 text-[#a9a9a3] text-[11px] tracking-[1.1px] uppercase w-[min-content]">
        {{ $section['copy'][8]['text'] ?? '' }}
      </p>
    </div>
  </div>
</div>
@endif
@if(($section['layout'] ?? '') === 'sibocfest-2')
<div class="content-stretch flex flex-col items-start overflow-clip px-[80px] py-[110px] relative shrink-0 w-full" data-section="2026, in short">
  <div class="[word-break:break-word] content-stretch flex gap-[56px] items-start not-italic overflow-clip relative shrink-0 w-full" data-section="Frame">
    <div class="content-stretch flex flex-col gap-[14px] items-start overflow-clip relative shrink-0 uppercase w-[300px]" data-section="Frame">
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#a98b5d] text-[12px] tracking-[0.12px] whitespace-nowrap">
        {{ $section['copy'][0]['text'] ?? '' }}
      </p>
      <p class=" font-medium leading-[1.15] min-w-full relative shrink-0 text-[#ededea] text-[22px] tracking-[0.44px] w-[min-content]">
        {{ $section['copy'][1]['text'] ?? '' }}
      </p>
    </div>
    <div class="content-stretch flex flex-[1_0_0] flex-col  font-normal gap-[18px] items-start min-w-px overflow-clip relative" data-section="Frame">
      <p class="leading-[1.6] relative shrink-0 text-[#d2d2cd] text-[17px] w-full">
        {{ $section['copy'][2]['text'] ?? '' }}
      </p>
      <p class="leading-[1.6] relative shrink-0 text-[#d2d2cd] text-[17px] w-full">
        {{ $section['copy'][3]['text'] ?? '' }}
      </p>
      <p class="leading-[1.55] relative shrink-0 text-[#a9a9a3] text-[14px] w-full">
        {{ $section['copy'][4]['text'] ?? '' }}
      </p>
    </div>
  </div>
</div>
@endif
@if(($section['layout'] ?? '') === 'sibocfest-3')
<div class="bg-[#15130f] content-stretch flex flex-col items-start overflow-clip px-[80px] py-[100px] relative shrink-0 w-full" data-section="Editions">
  <div class="[word-break:break-word] content-stretch flex gap-[56px] items-start not-italic overflow-clip relative shrink-0 uppercase w-full" data-section="Frame">
    <div class="content-stretch flex flex-col gap-[14px] items-start overflow-clip relative shrink-0 w-[300px]" data-section="Frame">
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#a98b5d] text-[12px] tracking-[0.12px] whitespace-nowrap">
        {{ $section['copy'][0]['text'] ?? '' }}
      </p>
      <p class=" font-medium leading-[1.15] min-w-full relative shrink-0 text-[#ededea] text-[22px] tracking-[0.44px] w-[min-content]">
        {{ $section['copy'][1]['text'] ?? '' }}
      </p>
    </div>
    <div class="border-[#33332f] border-solid border-t content-stretch flex flex-[1_0_0] flex-col  font-normal items-start leading-[normal] min-w-px overflow-clip relative" data-section="Frame">
      <div class="border-[#262624] border-b border-solid content-stretch flex gap-[24px] items-start overflow-clip py-[20px] relative shrink-0 w-full" data-section="Frame">
        <p class="relative shrink-0 text-[#c9ae82] text-[12px] tracking-[1.2px] w-[160px]">
          {{ $section['copy'][2]['text'] ?? '' }}
        </p>
        <p class="flex-[1_0_0] min-w-px relative text-[#ededea] text-[15px] tracking-[0.15px]">
          {{ $section['copy'][3]['text'] ?? '' }}
        </p>
      </div>
      <div class="border-[#262624] border-b border-solid content-stretch flex gap-[24px] items-start overflow-clip py-[20px] relative shrink-0 w-full" data-section="Frame">
        <p class="relative shrink-0 text-[#c9ae82] text-[12px] tracking-[1.2px] w-[160px]">
          {{ $section['copy'][4]['text'] ?? '' }}
        </p>
        <p class="flex-[1_0_0] min-w-px relative text-[#ededea] text-[15px] tracking-[0.15px]">
          {{ $section['copy'][5]['text'] ?? '' }}
        </p>
      </div>
      <div class="border-[#262624] border-b border-solid content-stretch flex gap-[24px] items-start overflow-clip py-[20px] relative shrink-0 w-full" data-section="Frame">
        <p class="relative shrink-0 text-[#c9ae82] text-[12px] tracking-[1.2px] w-[160px]">
          {{ $section['copy'][6]['text'] ?? '' }}
        </p>
        <p class="flex-[1_0_0] min-w-px relative text-[#ededea] text-[15px] tracking-[0.15px]">
          {{ $section['copy'][7]['text'] ?? '' }}
        </p>
      </div>
    </div>
  </div>
</div>
@endif
@if(($section['layout'] ?? '') === 'sibocfest-4')
<div class="content-stretch flex flex-col items-start overflow-clip pb-[120px] pt-[110px] px-[80px] relative shrink-0 w-full" data-section="Register interest" id="register">
  <div class="content-stretch flex gap-[56px] items-start overflow-clip relative shrink-0 w-full" data-section="Frame">
    <div class="[word-break:break-word] content-stretch flex flex-col gap-[14px] items-start not-italic overflow-clip relative shrink-0 uppercase w-[300px]" data-section="Frame">
      <p class=" font-normal leading-[normal] relative shrink-0 text-[#a98b5d] text-[12px] tracking-[0.12px] whitespace-nowrap">
        {{ $section['copy'][0]['text'] ?? '' }}
      </p>
      <p class=" font-medium leading-none min-w-full relative shrink-0 text-[#ededea] text-[52px] tracking-[-1.04px] w-[min-content]">
        {{ $section['copy'][1]['text'] ?? '' }}
      </p>
      <p class=" font-normal leading-[normal] min-w-full relative shrink-0 text-[#a9a9a3] text-[12px] tracking-[0.48px] w-[min-content]">
        {{ $section['copy'][2]['text'] ?? '' }}
      </p>
    </div>
    <div class="editorial-fields editorial-summary flex-1 min-w-0 w-full"><livewire:contact-form variant="festival" /></div>
  </div>
</div>
@endif
