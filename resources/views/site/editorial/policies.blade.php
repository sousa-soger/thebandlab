@php
    $policiesContent = \App\Models\SitePage::forSlug('policies')?->content ?? [];
    $eyebrow = $policiesContent['eyebrow'] ?? '■ Policies · Draft — pending committee approval';
    $closingLine = $policiesContent['closing_line'] ?? 'These terms are governed by the laws of Malaysia, and disputes go to the courts of Sarawak.';
    $sections = $policiesContent['sections'] ?? [
        ['heading' => 'Bookings and deposits', 'body' => 'A 50% non-refundable deposit, paid within 14 days of the invoice date, secures your date. The booking is confirmed only once the deposit has cleared. The balance must be paid in full before the performance begins. Fees exclude government taxes such as Sales and Service Tax; where these apply, they are added to the invoice. Paying the deposit means you accept our Terms of Engagement.'],
        ['heading' => 'Changes, postponements and cancellations', 'body' => "Cancellations must be made in writing. The 50% deposit is non-refundable and counts toward the cancellation charge:\n- More than 30 days before the event: we keep 50% of the total fee and refund anything paid above that.\n- 8 to 30 days before: we keep 75% of the total fee and refund anything paid above that.\n- 7 days or fewer before: the full fee is due. Any unpaid balance must be settled within 14 days of cancelling.\n\nTo change the date, write to us. We approve a new date if we are free that day. A date change is free at least 30 days before the original date, RM250 between 7 and 29 days before, and RM500 at 6 days or fewer. If we cannot perform on the new date, the change counts as a cancellation, unless we agree otherwise in writing. If we cancel for any reason other than events outside our control, you choose between a replacement ensemble of comparable standard and a full refund of everything you have paid."],
        ['heading' => 'Late bookings and public holidays', 'body' => "A booking made at short notice, counted from the day your deposit reaches us, carries a surcharge on the total fee (excluding travel and accommodation):\n- 30 to 15 days before the event: 10%\n- 14 to 8 days before: 15%\n- 7 days or fewer before: 20%\n\nFor a late booking, the full fee and surcharge must be paid before the performance. A performance on a national or state public holiday in the area, or on the eve of one, carries a 25% surcharge on the total fee (excluding travel and accommodation), based on the official gazetted list of public holidays. We may waive the late-booking surcharge if agreed in writing before the deposit is paid, and the public-holiday surcharge if agreed in writing at the time of booking."],
        ['heading' => 'Performance time and overtime', 'body' => 'We perform in sets of up to 45 minutes, with the number of sets and the total time agreed at booking. Musicians take a break of about 10 to 15 minutes for every 45 minutes played, unless agreed otherwise in writing, and you are welcome to supply a playlist for the breaks. Any change to the schedule on the day must be agreed by both sides, and time beyond what was booked may be charged.'],
        ['heading' => 'Equipment, space and safety', 'body' => 'We bring all the musical equipment. You provide a safe performance space with room for the ensemble, an adequate power supply, and anything else agreed in writing, and tell us of any change at least 3 days before the event. Outdoor performances need adequate shelter from the weather, and we may decline to play somewhere unsafe. We follow the venue’s sound limits, but are not responsible if those limits keep the volume below what you hoped for. You are responsible for event insurance covering injury or damage involving our members or equipment, and damage to our equipment caused by guests is billed to you. Our liability is limited to the performance fee and excludes indirect or consequential losses.'],
        ['heading' => 'Meals, travel and accommodation', 'body' => 'Please provide meals for all musicians and crew for the duration of the event. For performances outside Kuching, you also provide or reimburse reasonable accommodation, meals and travel, such as fuel, airfare and transport rental. Catering, lodging and travel are agreed in writing before the event.'],
        ['heading' => 'Music licensing and recordings', 'body' => 'As organiser, you apply and pay for any copyright licences, performance rights or permits the event needs, including those managed by Music Rights Malaysia (MRM), MACP, PPM and Recording Performers Malaysia (RPM). We may use photos and recordings of the event to promote The Band Lab, unless you tell us otherwise in writing before the event. This covers footage taken by our members and official photos or video from you, the venue or your photographers, once shared with us or made public. Tell us in writing before the event about any official material we may not use. We credit the source of official material where we reasonably can.'],
        ['heading' => 'Weather and events outside our control', 'body' => 'Neither side is liable when events beyond reasonable control, such as severe weather, an epidemic, government restrictions, civil unrest or war, stop the performance. We will both try to reschedule within six months of the original date, and payments already made carry over. If no date works within six months, the booking is cancelled: we keep the deposit to cover work already done and refund anything paid above it.'],
    ];
@endphp
<div class="content-stretch flex flex-col gap-[22px] items-start overflow-clip pb-[40px] pt-[80px] px-[80px] relative shrink-0 w-full" data-section="Intro">
  <p class="[word-break:break-word]  font-normal leading-[normal] not-italic relative shrink-0 text-[#c9ae82] text-[12px] tracking-[1.68px] uppercase whitespace-nowrap">
    {{ $eyebrow }}
  </p>
  <h1 class="[word-break:break-word]  font-medium leading-none not-italic relative shrink-0 text-[#ededea] text-[76px] tracking-[-1.52px] uppercase w-[900px]">
    The fine print, kept plain.
  </h1>
  <div class="flex flex-wrap gap-[8px] items-start relative" aria-label="Policy sections">
    <a class="editorial-filter" href="#terms" data-policy="terms" aria-current="true">Terms of engagement</a>
    @if(config('editorial.shop_enabled'))
      <a class="editorial-filter" href="#shipping" data-policy="shipping">Shipping &amp; returns</a>
    @endif
    <a class="editorial-filter" href="#privacy" data-policy="privacy">Privacy</a>
  </div>
</div>
<div class="content-stretch flex flex-col items-start overflow-clip pb-[120px] pt-[24px] px-[80px] relative shrink-0 w-full" data-section="Terms of engagement" id="terms" data-policy-panel>
  <div class="[word-break:break-word] border-[#33332f] border-solid border-t content-stretch flex flex-col items-start not-italic overflow-clip relative shrink-0 w-[760px]" data-section="Frame">
    @foreach($sections as $section)
      <div class="border-[#262624] border-b border-solid content-stretch flex flex-col gap-[8px] items-start overflow-clip py-[22px] relative shrink-0 w-full" data-section="Frame">
        <p class=" font-medium leading-[normal] relative shrink-0 text-[#ededea] text-[18px] tracking-[0.36px] uppercase w-full">
          {{ $section['heading'] ?? '' }}
        </p>
        <div class="flex flex-col gap-[10px] font-normal leading-[1.6] relative shrink-0 text-[#c4c4be] text-[15px] w-full">
          @php($paragraphs = preg_split("/\r?\n\r?\n/", trim((string) ($section['body'] ?? ''))))
          @foreach($paragraphs as $block)
            @php($lines = preg_split("/\r?\n/", trim($block)))
            @php($bullets = collect($lines)->filter(fn ($l) => str_starts_with(trim($l), '- ')))
            @if($bullets->isNotEmpty())
              @foreach($lines as $line)
                @if(!str_starts_with(trim($line), '- '))
                  <p>{{ $line }}</p>
                @endif
              @endforeach
              <ul class="list-disc pl-[20px] space-y-[4px]">
                @foreach($bullets as $bullet)
                  <li>{{ ltrim(substr(trim($bullet), 2)) }}</li>
                @endforeach
              </ul>
            @else
              <p>{{ $block }}</p>
            @endif
          @endforeach
        </div>
      </div>
    @endforeach
    <p class=" font-normal leading-[1.6] pt-[20px] relative shrink-0 text-[#a9a9a3] text-[13px] w-full">
      {{ $closingLine }} Questions? <a href="/contact">Contact us</a> or email <a href="mailto:contact@thebandlab.com">contact@thebandlab.com</a>.
    </p>
  </div>
</div>
@if(config('editorial.shop_enabled'))
<section class="editorial-block" id="shipping" data-policy-panel hidden>
    <h2>Shipping &amp; returns</h2>
    <p>The demo shop offers pickup in Kuching or RM10 delivery within Malaysia. Contact The Band Lab for current shipping and return terms.</p>
    <a href="/contact" class="editorial-button">[ Contact us ]</a>
</section>
@endif
<section class="editorial-block" id="privacy" data-policy-panel hidden>
    <h2>Privacy</h2>
    <p>The Band Lab uses the details you submit to respond to your enquiry or provide the updates you request.</p>
    <a href="/contact" class="editorial-button">[ Contact us ]</a>
</section>
