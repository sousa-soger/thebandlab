<section class="editorial-intro editorial-feature editorial-about-intro">
    <div>
        <p class="editorial-small editorial-gold">■ About · Persatuan Wind Orkestra Kuching</p>
        <h1>Sarawak’s award-<br class="editorial-desktop-break">winning music<br class="editorial-desktop-break"> organisation.</h1>
        <p class="editorial-lede">We perform at corporate, state and private events, produce large-scale concerts rooted in Sarawak’s identity, and give Sarawakians a place to keep playing and make an impact with music.</p>
    </div>
    @include('site.editorial.photo', ['eager' => true, 'slot' => 'about-ensemble', 'classes' => 'editorial-photo relative', 'caption' => 'Photo · Full ensemble group shot at SIBOCFest finale'])
</section>
<section class="editorial-block editorial-reading">
    <h2 class="editorial-section-label"><span class="square-pair editorial-gold" aria-hidden="true"></span> Why we exist.</h2>
    <div>
        <p class="editorial-statement">When our founder was learning piano and violin, Kuching had no orchestra to watch. <span>And the people who learned instruments, or played in school band, stopped after graduating. There was nowhere to play together.</span></p>
        <p>So we built the place. The Band Lab brings musicians back into a community where they keep playing for life, at a high standard, and where music can become a real career in Sarawak. 180+ musicians have played with us since 2018, and our performances have reached 6.5 million viewers.</p>
    </div>
</section>
<section class="editorial-block editorial-reading editorial-warm">
    <h2 class="editorial-section-label"><span class="square-pair editorial-gold" aria-hidden="true"></span> What we believe.</h2>
    <ol class="editorial-beliefs">
        <li>No one should have to stop playing after school.</li>
        <li>Sarawak’s own music belongs on the biggest stages.</li>
        <li>Community doesn’t mean amateur. We rehearse like professionals.</li>
    </ol>
</section>
<section class="editorial-block">
    <p class="editorial-small editorial-gold">■ Our impact</p>
    <dl class="editorial-metrics">
        @foreach(['6.5M+' => 'Total viewership', 'RM3.2M+' => 'Invested in productions', '180+' => 'Musicians since 2018', '100+' => 'Partners', '40+' => 'Outreach projects', '30+' => 'Groups impacted', '10+' => 'Cities impacted', '9' => 'Awards at miwFEST 2023'] as $value => $label)
            <div><dd>{{ $value }}</dd><dt>{{ $label }}</dt></div>
        @endforeach
    </dl>
    <h2 class="editorial-divisions-heading"><span class="square-pair editorial-gold" aria-hidden="true"></span> Four divisions. One band.</h2>
    <p class="editorial-lede">The Band Lab, The Strings Lab, The Voice Lab and The Band Lab Japan.</p>
    <div class="editorial-cards editorial-four editorial-divisions">
        @foreach(['The Band Lab' => 'Woodwind · Brass · Percussion', 'The Strings Lab' => 'Violin · Viola · Cello · Double bass', 'The Voice Lab' => 'All voices · Vocal percussion', 'The Band Lab Japan' => 'Our international branch, based in Tokyo'] as $lab => $role)
            <article><h3>{{ $lab }}</h3><p>{{ $role }}</p><a class="editorial-small" href="{{ route($loop->last ? 'editorial.the-band-lab-japan' : 'editorial.programmes') }}">{{ $loop->last ? '[ Meet The Band Lab Japan ]' : '[ Programmes ]' }}</a></article>
        @endforeach
    </div>
</section>
<section class="editorial-block editorial-reading editorial-founder">
    @include('site.editorial.photo', ['slot' => 'about-conductor', 'classes' => 'editorial-photo editorial-portrait relative', 'caption' => 'Photo · Jesmond conducting'])
    <div><p class="editorial-small editorial-gold">■ Founder & band director</p><h2 class="editorial-statement">Jesmond Siew</h2><p>Conductor and multi-instrumentalist. Conducted the Simfoni Orkestra Negeri Sarawak Youth Division and guest-conducted the Aikodai Meiden High School Symphonic Band’s 60th concert at Century Hall, Nagoya. ALCM in piano performance, LL.B., Monash University.</p></div>
</section>
<section class="editorial-block editorial-feature">
    <div><h2 class="editorial-small editorial-gold">■ Awards & nominations</h2>
        <dl class="editorial-facts">
            <div><dt>2025</dt><dd>JCIM Malaysia Sustainable Development Award · Top 30 finalist</dd></div>
            <div><dt>2025</dt><dd>Johan Anugerah Pembangunan Seni Negeri Sarawak · Finalist</dd></div>
            <div><dt>2024</dt><dd>5th Sarawak Hornbill Tourism Awards · Top 3 finalist</dd></div>
            <div><dt>2023</dt><dd>miwFEST · Four gold, one silver, four category titles (2023)</dd></div>
            <div><dt>2021</dt><dd>Malaysia International Virtual Band Championships · Overall champion, percussion ensemble</dd></div>
            <div><dt>2019</dt><dd>Malaysian Wind Music Prize (Ensemble) · Kuching Concert Band Festival gold</dd></div>
        </dl>
    </div>
    <div><h2 class="editorial-small editorial-gold">■ Some of our 100+ partners</h2><p class="editorial-lede">Ministry of Tourism, Creative Industry & Performing Arts Sarawak · Ministry of Youth, Sports and Entrepreneur Development Sarawak · Ministry of National Unity · PETRONAS · Sarawak Energy · Swinburne · UCSI University · The Spring · Golden Screen Cinemas</p><a class="editorial-button" href="{{ route('our-partners') }}">[ All partners ]</a> <a class="editorial-button editorial-primary" href="mailto:contact@thebandlab.com?subject=The%20Band%20Lab%20profile">[ Request our profile ]</a></div>
</section>
