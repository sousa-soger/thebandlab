<footer id="contact" class="editorial-footer bg-[#0b0b0b] content-stretch flex flex-col items-start overflow-clip relative w-full" data-section="Footer">
      <div class="editorial-ticker" data-section="Ticker">
        <div class="editorial-ticker-band" data-section="Ticker band">
          @for ($repeat = 0; $repeat < 4; $repeat++)
            <span @if($repeat > 0) aria-hidden="true" @endif>Kuching, Sarawak  <span class="square-pair" aria-hidden="true"></span>  Solo to 65-piece orchestra  <span class="square-pair" aria-hidden="true"></span>  Wind · Strings · Voice  <span class="square-pair" aria-hidden="true"></span>  Keep playing at any age  <span class="square-pair" aria-hidden="true"></span>  </span>
          @endfor
        </div>
      </div>
      <div class="border-[#262624] border-b border-solid border-t content-stretch flex items-center justify-between overflow-clip px-[80px] py-[56px] relative shrink-0 w-full" style="background-image:url(&quot;data:image/svg+xml;utf8,&lt;svg viewBox='0 0 1440 218' xmlns='http://www.w3.org/2000/svg' preserveAspectRatio='none'&gt;&lt;rect x='0' y='0' height='100%' width='100%' fill='url(%23grad)' opacity='1'/&gt;&lt;defs&gt;&lt;radialGradient id='grad' gradientUnits='userSpaceOnUse' cx='0' cy='0' r='10' gradientTransform='matrix(86.747 0 0 30.278 1214.5 109)'&gt;&lt;stop stop-color='rgba(58,65,62,1)' offset='0'/&gt;&lt;stop stop-color='rgba(42,47,45,1)' offset='0.25'/&gt;&lt;stop stop-color='rgba(26,29,28,1)' offset='0.5'/&gt;&lt;stop stop-color='rgba(11,11,11,1)' offset='1'/&gt;&lt;/radialGradient&gt;&lt;/defs&gt;&lt;/svg&gt;&quot;)" data-section="Concert alerts" id="concert-alerts">
        <div class="[word-break:break-word] content-stretch flex flex-col gap-[10px] items-start not-italic overflow-clip relative shrink-0 uppercase" data-section="Copy">
          <p class=" font-normal leading-[normal] relative shrink-0 text-[#c9ae82] text-[11px] tracking-[1.54px] whitespace-nowrap">
            <span class="square-marker" aria-hidden="true"></span> Concert alerts
          </p>
          <p class=" font-medium leading-[1.02] relative shrink-0 text-[#ededea] text-[40px] tracking-[-0.8px] whitespace-nowrap">
            Hear about every concert first.
          </p>
          <p class=" font-normal leading-[normal] relative shrink-0 text-[#c4c4be] text-[12px] tracking-[0.72px] w-[460px]">
            Early tickets, merch drops and free community concerts. One message a month, at most.
          </p>
        </div>
        <div class="editorial-alerts" data-alerts>
          <div class="flex flex-wrap gap-2" role="group" aria-label="Concert alert channel">
            <button type="button" class="editorial-filter" data-alert-channel="whatsapp" aria-pressed="true">WhatsApp</button>
            <button type="button" class="editorial-filter" data-alert-channel="email" aria-pressed="false">Email</button>
          </div>
          <div data-alert-panel="whatsapp">
            @if ($showWhatsAppNumber ?? false)
              <form class="editorial-whatsapp-form" data-whatsapp-alert-form action="https://wa.me/60166924298">
                <input type="tel" autocomplete="tel" aria-label="WhatsApp number" placeholder="WhatsApp number, e.g. 012-345 6789" data-whatsapp-number>
                <input type="hidden" name="text" value="I'd like to receive The Band Lab concert alerts.">
                <button class="editorial-button editorial-primary" type="submit">[ Get alerts ]</button>
              </form>
            @else
            <a class="editorial-button editorial-primary" href="https://wa.me/60166924298?text=I%27d%20like%20to%20receive%20The%20Band%20Lab%20concert%20alerts.">[ Get alerts on WhatsApp ]</a>
            @endif
          </div>
          <div data-alert-panel="email" hidden><livewire:newsletter-form :editorial="true" /></div>
        </div>
      </div>
      <div class="[word-break:break-word] content-stretch flex items-start justify-between not-italic overflow-clip pb-[36px] pt-[64px] px-[80px] relative shrink-0 w-full" data-section="Links">
        <div class="content-stretch flex flex-col gap-[14px] items-start overflow-clip relative shrink-0 uppercase" data-section="Frame">
          <div class=" font-medium leading-[0] relative shrink-0 text-[#ededea] text-[22px] tracking-[0.44px] whitespace-nowrap">
            <p class="leading-[1.15] mb-0">Book us for your</p>
            <p class="leading-[1.15]">next event.</p>
          </div>
          <p class=" font-normal leading-[normal] relative shrink-0 text-[#a9a9a3] text-[11px] tracking-[0.66px] w-[340px]">
            Tell us the date and the moment you want to create. We reply with a line-up and repertoire proposal.
          </p>
          <a href="/book-us#enquiry" class=" font-normal leading-[normal] relative shrink-0 text-[#ededea] text-[12px] tracking-[1.2px] whitespace-nowrap">
            [ Send an enquiry ]
          </a>
        </div>
        <div class="content-stretch flex  font-normal gap-[48px] items-start overflow-clip relative shrink-0 text-[11px] tracking-[0.88px] whitespace-nowrap" data-section="Frame">
          <div class="content-stretch flex flex-col gap-[12px] items-start overflow-clip relative shrink-0 uppercase" data-section="Column/Explore">
            <p class="leading-[normal] relative shrink-0 text-[#8e8e88]">
              Explore
            </p>
            <a class="block cursor-pointer leading-[0] relative shrink-0 text-[#ededea]" href="/">
              <p class="leading-[normal]">Home</p>
            </a>
            <a href="/book-us" class="leading-[normal] relative shrink-0 text-[#ededea]">
              Book us
            </a>
            <a class="block cursor-pointer leading-[0] relative shrink-0 text-[#ededea]" href="/programmes">
              <p class="leading-[normal]">Programmes</p>
            </a>
            <a class="block cursor-pointer leading-[0] relative shrink-0 text-[#ededea]" href="/concerts">
              <p class="leading-[normal]">Concerts</p>
            </a>
            <a class="block cursor-pointer leading-[0] relative shrink-0 text-[#ededea]" href="/sibocfest">
              <p class="leading-[normal]">SIBOCFest</p>
            </a>
            <a class="block cursor-pointer leading-[0] relative shrink-0 text-[#ededea]" href="/shop">
              <p class="leading-[normal]">Shop</p>
            </a>
          </div>
          <div class="content-stretch flex flex-col gap-[12px] items-start overflow-clip relative shrink-0 uppercase" data-section="Column/The Band Lab">
            <p class="leading-[normal] relative shrink-0 text-[#8e8e88]">
              The Band Lab
            </p>
            <a class="block cursor-pointer leading-[0] relative shrink-0 text-[#ededea]" href="/about">
              <p class="leading-[normal]">About</p>
            </a>
            <a class="block cursor-pointer leading-[0] relative shrink-0 text-[#ededea]" href="/the-band-lab-japan">
              <p class="leading-[normal]">The Band Lab Japan</p>
            </a>
            <a class="block cursor-pointer leading-[0] relative shrink-0 text-[#ededea]" href="/support-us">
              <p class="leading-[normal]">Support us</p>
            </a>
            <a class="block cursor-pointer leading-[0] relative shrink-0 text-[#ededea]" href="/contact">
              <p class="leading-[normal]">Contact</p>
            </a>
          </div>
          <div class="content-stretch flex flex-col gap-[12px] items-start overflow-clip relative shrink-0 uppercase" data-section="Column/Policies">
            <p class="leading-[normal] relative shrink-0 text-[#8e8e88]">
              Policies
            </p>
            <a class="block cursor-pointer leading-[0] relative shrink-0 text-[#ededea]" href="/policies">
              <p class="leading-[normal]">Terms of engagement</p>
            </a>
            <a class="block cursor-pointer leading-[0] relative shrink-0 text-[#ededea]" href="/policies#shipping">
              <p class="leading-[normal]">Shipping & returns</p>
            </a>
            <a class="block cursor-pointer leading-[0] relative shrink-0 text-[#ededea]" href="/policies#privacy">
              <p class="leading-[normal]">Privacy</p>
            </a>
          </div>
          <div class="content-stretch flex flex-col gap-[12px] items-start leading-[normal] overflow-clip relative shrink-0" data-section="Column/Follow & reach us">
            <p class="relative shrink-0 text-[#8e8e88] uppercase">Follow & reach us</p>
            <a href="https://instagram.com/thebandlabkch" class="relative shrink-0 text-[#ededea] uppercase">
              Instagram
            </a>
            <a href="https://facebook.com/thebandlabkch" class="relative shrink-0 text-[#ededea] uppercase">
              Facebook
            </a>
            <a href="https://wa.me/60166924298" class="relative shrink-0 text-[#ededea] uppercase">
              WhatsApp +60 16-692 4298
            </a>
            <a href="mailto:contact@thebandlab.com" class="relative shrink-0 text-[#ededea]">
              contact@thebandlab.com
            </a>
          </div>
        </div>
      </div>
      <div class="h-[170px] overflow-clip relative shrink-0 w-full" data-section="Big wordmark">
        <a class="[word-break:break-word] absolute block cursor-pointer type-montserrat font-bold leading-[0] left-[16px] text-[#262624] text-[196px] top-[-24px] tracking-[1.96px] uppercase whitespace-nowrap" href="/">
          <p class="leading-[normal]">THE BAND LAB</p>
        </a>
      </div>
      <div class="content-stretch flex items-start justify-center overflow-clip pb-[28px] pt-[20px] px-[80px] relative shrink-0 w-full" data-section="Legal">
        <p class="[word-break:break-word]  font-normal leading-[normal] not-italic relative shrink-0 text-[#8e8e88] text-[10px] tracking-[1.2px] uppercase whitespace-nowrap">
          © The Band Lab 2026 · Persatuan Wind Orkestra Kuching · Reg. No. PPM-020-13-09082019 · Kuching, Sarawak
        </p>
      </div>
    </footer>
