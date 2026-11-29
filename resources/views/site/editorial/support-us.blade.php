<section class="editorial-intro editorial-support-intro">
    <div>
        <p class="editorial-small editorial-gold">■ Support us</p>
        <h1>Help more Sarawakians keep playing.</h1>
        <p class="editorial-lede">Over 90% of our members play on our instruments. Most were donated, many are 20 to 30 years old, and some are 50. Usable, but like driving an old car that keeps breaking down.</p>
        <dl class="editorial-metrics editorial-metrics-inline">
            <div><dd>150+</dd><dt>Sarawakians have played on instruments we provide</dt></div>
            <div><dd>12–70+</dd><dt>Ages of our members</dt></div>
        </dl>
        @if(now('Asia/Kuching')->lte('2026-12-18 23:59:59'))
            <div class="mt-6">
                <a class="editorial-button editorial-primary" href="https://t2u.asia/e/52940" target="_blank" rel="noopener" data-track="gift_a_seat">[ Gift a seat to a child ]</a>
            </div>
        @endif
    </div>
    <div class="grid gap-6" id="give">
        <div class="editorial-summary editorial-gift">
            <h2 class="editorial-small editorial-gold">■ Give now (no form needed)</h2>
            @php($qr = $siteImages->get('support-duitnow-qr'))
            @php($bank = config('editorial.donation_bank'))
            @if($qr?->image)
                <div id="placement-support-duitnow-qr" class="bg-white p-3 w-fit">
                    <img src="{{ asset('storage/'.$qr->image) }}" alt="{{ $qr->alt ?: 'The Band Lab DuitNow QR code' }}" width="200" height="200">
                </div>
            @endif
            @if(!empty($bank['account_number']) || !empty($bank['bank_name']) || !empty($bank['account_name']))
                <dl>
                    @if(!empty($bank['account_name']))<div><dt>Account name</dt><dd>{{ $bank['account_name'] }}</dd></div>@endif
                    @if(!empty($bank['bank_name']))<div><dt>Bank</dt><dd>{{ $bank['bank_name'] }}</dd></div>@endif
                    @if(!empty($bank['account_number']))<div><dt>Account number</dt><dd>{{ $bank['account_number'] }}</dd></div>@endif
                </dl>
            @elseif(!$qr?->image)
                <p id="placement-support-duitnow-qr">DuitNow QR and bank transfer details are being updated. Email <a href="mailto:contact@thebandlab.com">contact@thebandlab.com</a> for immediate transfer details.</p>
            @endif
            <p>Anonymous gifts are welcome. Add your name to the payment reference if you’d like us to thank you.</p>
        </div>
        <div class="editorial-summary editorial-gift"><livewire:contact-form variant="gift" /></div>
    </div>
</section>
<section class="editorial-block">
    <p class="editorial-small editorial-gold">■■</p>
    <h2>Where your support goes.</h2>
    <div class="editorial-cards">
        <article><p class="editorial-small editorial-gold">01 · Instruments</p><h3>Repairing old and purchasing new instruments</h3><p>So more Sarawakians, especially students and young working adults, can play without buying their own.</p></article>
        <article><p class="editorial-small editorial-gold">02 · Taking Sarawak further</p><h3>Kuala Lumpur and Japan, 2027</h3><p>We’ve been invited to perform in Kuala Lumpur and to continue our exchange in Japan. Your help makes the trips easier.</p></article>
        <article><p class="editorial-small editorial-gold">03 · Bringing the world here</p><h3>Teachers and festivals in Kuching</h3><p>Festivals like SIBOCFest bring tutors and conductors from respected institutions abroad to teach Sarawakian musicians.</p></article>
    </div>
</section>
<section class="editorial-block editorial-warm" id="partner">
    <div class="editorial-cards editorial-two">
        <article><p class="editorial-small editorial-gold">■ For companies</p><h3>Partner with us</h3><p>Support a concert, a programme or the instrument fund, and reach our audiences across Sarawak and online.</p><a href="{{ route('editorial.contact', ['topic' => 'Sponsorship']) }}#enquiry" class="editorial-button">[ Request a sponsorship pack ]</a></article>
        <article><p class="editorial-small editorial-gold">■ Instrument appeal</p><h3>Have an instrument you no longer play?</h3><p>Give it a second life in someone else’s hands. We’ll check it, repair it if needed, and put it to work.</p><a href="{{ route('in-kind-donation') }}" class="editorial-small">[ Offer an instrument ]</a></article>
    </div>
</section>
