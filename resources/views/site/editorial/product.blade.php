<div class="content-stretch flex flex-col gap-[24px] items-start overflow-clip pb-[120px] pt-[36px] px-[80px] relative shrink-0 w-full" data-section="Product">
  <a class="[word-break:break-word] block cursor-pointer  font-normal leading-[0] not-italic relative shrink-0 text-[#a9a9a3] text-[11px] tracking-[1.1px] uppercase whitespace-nowrap" href="/shop">
    <p class="leading-[normal]">← Back to the shop</p>
  </a>
  <div class="content-stretch flex gap-[56px] items-start overflow-clip relative shrink-0 w-full" data-section="Frame">
    @include('site.editorial.photo', ['slot' => 'shop-'.$product['slug'], 'classes' =>"bg-[#161615] border border-[#4a4a46] border-dashed content-stretch flex flex-col h-[520px] items-start justify-end p-[14px] relative shrink-0 w-[640px]", 'caption' =>"Product photo · ".$product['name']])
    <div class="content-stretch flex flex-[1_0_0] flex-col gap-[18px] items-start min-w-px overflow-clip relative" data-section="Frame">
      <p class="[word-break:break-word]  font-normal leading-[normal] not-italic relative shrink-0 text-[#c9ae82] text-[11px] tracking-[1.54px] uppercase whitespace-nowrap">
        ■ Event drops
      </p>
      <h1 class="[word-break:break-word]  font-medium leading-none min-w-full not-italic relative shrink-0 text-[#ededea] text-[52px] tracking-[-1.04px] uppercase w-[min-content]">
        {{ $product['name'] }}
      </h1>
      <p class="[word-break:break-word]  font-medium leading-[normal] not-italic relative shrink-0 text-[#ededea] text-[26px] tracking-[0.26px] uppercase whitespace-nowrap">
        {{ $product['displayPrice'] }}
      </p>
      <p class="[word-break:break-word]  font-normal leading-[1.55] min-w-full not-italic relative shrink-0 text-[#c4c4be] text-[14px] w-[min-content]">
        {{ $product['description'] }}
      </p>
      <p class="[word-break:break-word]  font-normal leading-[normal] min-w-full not-italic relative shrink-0 text-[#a9a9a3] text-[11px] tracking-[0.88px] uppercase w-[min-content]">
        {{ $product['status'] }}
      </p>
            <form method="post" action="{{ route('shop.add', $product['slug']) }}" class="editorial-product-controls">
        @csrf
        @if ($product['sizes'])
          <fieldset>
            <legend>Size</legend>
            <div class="editorial-sizes">
              @foreach ($product['sizes'] as $size)
                <label><input type="radio" name="size" value="{{ $size }}" @checked(old('size', 'M') === $size) required><span>{{ $size }}</span></label>
              @endforeach
            </div>
          </fieldset>
        @endif
        <label>Quantity <input type="number" name="quantity" min="1" max="20" value="{{ old('quantity', 1) }}" required></label>
        <div class="flex flex-wrap gap-3">
          <button class="editorial-button editorial-primary">[ Add to cart ]</button>
          @if (session('cart_added'))<a class="editorial-button" href="{{ route('shop.cart') }}">[ Added · view cart ]</a>@endif
        </div>
      </form>
    </div>
  </div>
</div>
