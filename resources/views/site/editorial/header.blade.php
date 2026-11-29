<header class="site-header bg-[#0b0b0b] border-[#262624] border-b border-solid content-stretch flex min-h-[72px] items-center justify-between gap-4 px-[80px] py-[12px] relative w-full z-30" data-section="Header">
      <a class="[word-break:break-word] block cursor-pointer type-montserrat font-bold leading-[0] relative shrink-0 text-[#ededea] text-[18px] tracking-[5.76px] uppercase whitespace-nowrap" href="/">
        <p class="leading-[normal]">THE BAND LAB</p>
      </a>
      <nav id="site-nav" aria-label="Main navigation" class="site-nav content-stretch flex font-medium gap-[18px] items-center not-italic relative text-[#ededea] text-[12px] tracking-[1.2px] uppercase whitespace-nowrap" data-section="Nav">
        <a class="leading-[normal] relative shrink-0" href="/book-us">
          Book Us
        </a>
        <a class="block cursor-pointer leading-[0] relative shrink-0" href="/programmes">
          <p class="leading-[normal]">Programmes</p>
        </a>
        <a class="block cursor-pointer leading-[0] relative shrink-0" href="/concerts">
          <p class="leading-[normal]">Concerts</p>
        </a>
        @if(config('editorial.shop_enabled'))
        <a class="block cursor-pointer leading-[0] relative shrink-0" href="/shop">
          <p class="leading-[normal]">Shop</p>
        </a>
        @endif
        <a class="block cursor-pointer leading-[0] relative shrink-0" href="/about">
          <p class="leading-[normal]">About</p>
        </a>
        <a class="site-nav-support leading-[normal] relative shrink-0 text-[#d2d2cd]" href="/support-us">
          Support us
        </a>
      </nav>
      <div class="site-header-actions content-stretch flex gap-[14px] items-center shrink-0" data-section="Actions">
        <a class="site-action-support [word-break:break-word] block cursor-pointer font-normal leading-[0] not-italic relative shrink-0 text-[#d2d2cd] text-[12px] tracking-[1.2px] uppercase whitespace-nowrap" href="/support-us">
          <p class="leading-[normal]">Support us</p>
        </a>
        @if(config('editorial.shop_enabled'))
        <a class="[word-break:break-word] block cursor-pointer font-normal leading-[0] not-italic relative shrink-0 text-[#d2d2cd] text-[12px] tracking-[1.2px] uppercase whitespace-nowrap" href="/shop/cart">
          <p class="leading-[normal]">Cart</p>
        </a>
        @endif
        <a class="bg-[#ededea] content-stretch flex items-center min-h-[44px] px-[18px] py-[12px] relative shrink-0 whitespace-nowrap" href="/book-us"><span class="text-[12px] font-semibold tracking-[1.2px] uppercase text-[#0b0b0b]">[ Book us ]</span></a>
        <button type="button" class="site-menu-toggle" aria-expanded="false" aria-controls="site-nav" data-menu-toggle>Menu</button>
      </div>
    </header>
