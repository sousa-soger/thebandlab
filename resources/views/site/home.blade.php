<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>The Band Lab</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter+Tight:wght@400;500;600&amp;display=swap">
    @include('site.editorial.footer-styles')
    <link rel="stylesheet" href="{{ asset('assets/v2/hero.css') }}?v={{ substr(hash_file('sha256', public_path('assets/v2/hero.css')), 0, 16) }}-2">
    @livewireStyles
</head>

<body class="home-site">
    <main id="top">
        <div class="hero">
            <header class="hero-header">
                <span class="wordmark">THE BAND LAB</span>
                <nav aria-label="Main navigation">
                    <a href="{{ route('editorial.book-us') }}">Book Us</a>
                    <a href="{{ route('editorial.programmes') }}">Programmes</a>
                    <a href="{{ route('editorial.concerts') }}">Concerts</a>
                    <a href="{{ route('shop.index') }}">Shop</a>
                    <a href="{{ route('editorial.about') }}">About</a>
                    <a href="{{ route('editorial.support-us') }}">Support Us</a>
                </nav>
            </header>

            <div class="hero-main">
                <div class="ribbon-mask">
                    <div class="ribbon" aria-label="The Band Lab at a glance">
                        @for ($repeat = 0; $repeat < 4; $repeat++)
                            <div class="ribbon-phrases" @if ($repeat > 0) aria-hidden="true" @endif>
                                <span>Solo to 65-piece orchestra</span>
                                <span>Wind · Strings · Voice</span>
                                <span>Keep playing at any age</span>
                                <span>Kuching, Sarawak</span>
                            </div>
                        @endfor
                    </div>
                </div>

                <div class="hero-copy">
                    <h1>We perform at<br>
                        Sarawak’s<br>
                        biggest events.<br>
                        And we keep<br>
                        Sarawak playing.</h1>
                    <p class="hero-description">Book us for galas, state functions, launches and weddings, from a solo musician to a 65-piece orchestra. Or join our wind band, string and choir programmes, alongside 180+ members aged 12 to 70+.</p>
                    <div class="hero-actions">
                        <a class="action action-primary" href="{{ route('editorial.book-us') }}">[ Book a Performance ]</a>
                        <a class="action action-outline" href="{{ route('editorial.programmes') }}">[ Join a Programme ]</a>
                        <a class="action" href="{{ route('editorial.concerts') }}">[ Upcoming Concerts ]</a>
                    </div>
                </div>

                <div class="hero-art">
                    <div class="scene">
                        <div class="hero-portrait-mask">
                            <div class="hero-portrait">
                                <img src="{{ asset('assets/v2/hero-violinist.png') }}" width="1024" height="1641" alt="Violinist mid-performance">
                            </div>
                        </div>
                        <div class="orbit-tilt" aria-hidden="true">
                            <div class="orbit">
                                @for ($tile = 0; $tile < 12; $tile++)
                                    <div id="placement-orbit-{{ $tile + 1 }}" class="orbit-tile" style="--angle: {{ $tile * 30 }}deg">
                                        @php($orbitImage = $siteImages->get('orbit-'.($tile + 1))?->image)
                                        @php($orbitUrl = asset($orbitImage ? 'storage/'.$orbitImage : 'assets/v2/orbit-tile.png'))
                                        @for ($slice = 0; $slice < 12; $slice++)
                                            <span class="orbit-slice" style="--slice: {{ $slice }}">
                                                <span class="orbit-surface"><img src="{{ $orbitUrl }}" alt=""></span>
                                                <span class="orbit-surface orbit-surface-back"><img src="{{ $orbitUrl }}" alt=""></span>
                                            </span>
                                        @endfor
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="home-proof">
            <strong>Performed for the Prime Minister and the Premier of Sarawak</strong>
            <span class="square-pair" aria-hidden="true"></span>
            <span>Petronas</span>
            <span>CIMB</span>
            <span>Development Bank of Sarawak</span>
            <span>Swinburne</span>
            <span>AirBorneo</span>
            <span>Besarawak</span>
        </div>

        <section id="about" class="about" tabindex="-1" aria-label="About The Band Lab">
            <div class="about-intro">
                <span class="about-rule" aria-hidden="true">:</span>
                <p>We started the orchestra Kuching <br class="about-desktop-break">didn’t have. <span>Now we bring <br class="about-desktop-break">Sarawak’s musicians back to <br class="about-desktop-break">playing, and put them on its <br class="about-desktop-break">biggest stages.</span></p>
                <span class="about-rule" aria-hidden="true">:</span>
            </div>

            <dl class="about-stats">
                <div>
                    <dt>Viewers</dt>
                    <dd>6.5M+</dd>
                </div>
                <div>
                    <dt>Members</dt>
                    <dd>180+</dd>
                </div>
                <div>
                    <dt>Partner organisations</dt>
                    <dd>100+</dd>
                </div>
                <div>
                    <dt>Musicians on stage, at our largest</dt>
                    <dd>65</dd>
                </div>
            </dl>
        </section>

        <div class="editorial">
            <section class="home-section home-offers">
              <article id="book" style="flex: 1 1 460px; min-width: 0; border: 1px solid #33332F; display: flex; flex-direction: column">
                <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #33332F; padding: 10px 14px">
                  <span style="background: #DCDCD6; color: #0B0B0B; font-size: 12px; font-weight: 600; letter-spacing: 0.1em; padding: 6px 12px">For your event</span>
                  <span class="square-pair" aria-hidden="true"></span>
                </div>
                <div style="padding: 32px 28px 36px; display: flex; flex-direction: column; gap: 22px">
                  <h2 style="margin: 0; font-weight: 500; font-size: 36px; line-height: 1.02; letter-spacing: -0.02em">Live music, from a solo musician to a 65-piece orchestra.</h2>
                  <p style="margin: 0; font-size: 13px; letter-spacing: 0.04em; color: #C4C4BE; max-width: 460px">Music arranged for your event. One team handles the musicians, repertoire and sound.</p>
                  <div style="display: flex; flex-direction: column; border-top: 1px solid #262624; font-size: 12px; letter-spacing: 0.08em">
                    <div style="display: flex; justify-content: space-between; gap: 16px; padding: 12px 0; border-bottom: 1px solid #262624"><span>Solo &amp; duo</span><span style="color: #A9A9A3">Receptions, ceremonies</span></div>
                    <div style="display: flex; justify-content: space-between; gap: 16px; padding: 12px 0; border-bottom: 1px solid #262624"><span>Live band</span><span style="color: #A9A9A3">Trio to 6-piece, with vocalist</span></div>
                    <div style="display: flex; justify-content: space-between; gap: 16px; padding: 12px 0; border-bottom: 1px solid #262624"><span>Quartet</span><span style="color: #A9A9A3">String or saxophone</span></div>
                    <div style="display: flex; justify-content: space-between; gap: 16px; padding: 12px 0; border-bottom: 1px solid #262624"><span>Orchestra</span><span style="color: #A9A9A3">8 to 65 musicians</span></div>
                  </div>
                  <p style="margin: 0; font-size: 12px; letter-spacing: 0.08em; color: #A9A9A3">Galas · State functions · Launches · Weddings</p>
                  <a href="{{ route('editorial.book-us') }}#enquiry" style="align-self: flex-start; background: #EDEDEA; color: #0B0B0B; text-decoration: none; font-weight: 600; font-size: 12px; letter-spacing: 0.1em; padding: 15px 20px; min-height: 44px; box-sizing: border-box; display: inline-flex; align-items: center">[ Send an enquiry ]</a>
                </div>
              </article>

              <article id="join" style="flex: 1 1 460px; min-width: 0; border: 1px solid #33332F; display: flex; flex-direction: column">
                <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #33332F; padding: 10px 14px">
                  <span style="background: #DCDCD6; color: #0B0B0B; font-size: 12px; font-weight: 600; letter-spacing: 0.1em; padding: 6px 12px">For musicians</span>
                  <span class="square-pair" aria-hidden="true"></span>
                </div>
                <div style="padding: 32px 28px 36px; display: flex; flex-direction: column; gap: 22px">
                  <h2 style="margin: 0; font-weight: 500; font-size: 36px; line-height: 1.02; letter-spacing: -0.02em">Keep playing, at any age.</h2>
                  <p style="margin: 0; font-size: 13px; letter-spacing: 0.04em; color: #C4C4BE; max-width: 460px">Played in school band, or learned an instrument and stopped? Join students, teachers, engineers, doctors and artists who rehearse every week and perform on real stages.</p>
                  <div style="display: flex; flex-direction: column; border-top: 1px solid #262624; font-size: 12px; letter-spacing: 0.08em">
                    <div style="display: flex; justify-content: space-between; gap: 16px; padding: 12px 0; border-bottom: 1px solid #262624"><span>The Band Lab</span><span style="color: #A9A9A3">Woodwind, brass, percussion</span></div>
                    <div style="display: flex; justify-content: space-between; gap: 16px; padding: 12px 0; border-bottom: 1px solid #262624"><span>The Strings Lab</span><span style="color: #A9A9A3">Violin, viola, cello, bass</span></div>
                    <div style="display: flex; justify-content: space-between; gap: 16px; padding: 12px 0; border-bottom: 1px solid #262624"><span>The Voice Lab</span><span style="color: #A9A9A3">Choir, vocal ensemble</span></div>
                  </div>
                  <p style="margin: 0; font-size: 12px; letter-spacing: 0.08em; color: #A9A9A3"><span style="color: #C9AE82">No instrument?</span> Over 90% of our members play on ours.</p>
                  <a href="{{ route('editorial.programmes') }}" style="align-self: flex-start; border: 1px solid #EDEDEA; color: #EDEDEA; text-decoration: none; font-weight: 600; font-size: 12px; letter-spacing: 0.1em; padding: 14px 20px; min-height: 44px; box-sizing: border-box; display: inline-flex; align-items: center">[ Join a programme ]</a>
                </div>
              </article>
            </section>

            <section id="recent-performances" class="home-section home-list">
                <div style="flex: 1 1 260px; min-width: 0">
                    <span class="square-pair" aria-hidden="true"></span>
                    <h2 id="performances-heading" style="margin: 0; font-weight: 500; font-size: 22px; line-height: 1.15; letter-spacing: 0.02em">A selection of recent performances.</h2>
                </div>
                <div style="flex: 999 1 640px; min-width: 0; overflow-x: auto">
                    <table aria-labelledby="performances-heading" style="width: 100%; min-width: 620px; border-collapse: collapse; font-size: 11px; letter-spacing: 0.08em">
                        <thead>
                            <tr style="background: #DCDCD6; color: #0B0B0B; text-align: left">
                                <th scope="col" style="padding: 9px 12px; font-weight: 600">Performance</th>
                                <th scope="col" style="padding: 9px 12px; font-weight: 600">Client / type</th>
                                <th scope="col" style="padding: 9px 12px; font-weight: 600">Line-up</th>
                                <th scope="col" style="padding: 9px 12px; font-weight: 600; text-align: right">Year</th>
                            </tr>
                        </thead>
                        <tbody style="color: #D2D2CD">
                            <tr style="border-bottom: 1px solid #262624">
                                <td style="padding: 9px 12px">The ACG Concert</td>
                                <td style="padding: 9px 12px">Own production</td>
                                <td style="padding: 9px 12px">60-piece orchestra + 50-voice choir</td>
                                <td style="padding: 9px 12px; text-align: right">2026</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #262624">
                                <td style="padding: 9px 12px">SIBOCFest finale</td>
                                <td style="padding: 9px 12px">Own festival</td>
                                <td style="padding: 9px 12px">Nearly 300 performers</td>
                                <td style="padding: 9px 12px; text-align: right">2026</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #262624">
                                <td style="padding: 9px 12px">SHAREDA Nite</td>
                                <td style="padding: 9px 12px">SHAREDA</td>
                                <td style="padding: 9px 12px">String quartet + live band</td>
                                <td style="padding: 9px 12px; text-align: right">2026</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #262624">
                                <td style="padding: 9px 12px">Majlis Makan Malam Bersama Komuniti</td>
                                <td style="padding: 9px 12px">Office of the Premier</td>
                                <td style="padding: 9px 12px">6-piece live band</td>
                                <td style="padding: 9px 12px; text-align: right">2025</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #262624">
                                <td style="padding: 9px 12px">25th Anniversary Gala</td>
                                <td style="padding: 9px 12px">Swinburne</td>
                                <td style="padding: 9px 12px">15-piece orchestra</td>
                                <td style="padding: 9px 12px; text-align: right">[Year]</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #262624">
                                <td style="padding: 9px 12px">A Waterfront Spectacular</td>
                                <td style="padding: 9px 12px">Own production</td>
                                <td style="padding: 9px 12px">65-piece orchestra</td>
                                <td style="padding: 9px 12px; text-align: right">2025</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #262624">
                                <td style="padding: 9px 12px">Bridgerton String Quartet Recital</td>
                                <td style="padding: 9px 12px">Own production</td>
                                <td style="padding: 9px 12px">String quartet · 2 sold-out shows</td>
                                <td style="padding: 9px 12px; text-align: right">2025</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #262624">
                                <td style="padding: 9px 12px">IDECS 2025</td>
                                <td style="padding: 9px 12px">State conference</td>
                                <td style="padding: 9px 12px">Live band</td>
                                <td style="padding: 9px 12px; text-align: right">2025</td>
                            </tr>
                            <tr style="border-bottom: 1px solid #262624">
                                <td style="padding: 9px 12px">An Anime Symphony</td>
                                <td style="padding: 9px 12px">Own production</td>
                                <td style="padding: 9px 12px">Full orchestra · Borneo’s first</td>
                                <td style="padding: 9px 12px; text-align: right">2023</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="photo-gallery" aria-label="Photo gallery">
                @foreach ($gallery as $item)
                    <a class="gallery-card" href="{{ $item->publicUrl() }}">
                        <span class="gallery-frame" aria-hidden="true" style="position: relative">
                            @if($item->image)
                                <img src="{{ asset('storage/'.$item->image) }}" alt="" loading="lazy" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover">
                            @else
                                Photo
                            @endif
                        </span>
                        <span class="gallery-caption">
                            <span>{{ sprintf('%02d', $loop->iteration) }} · {{ $item->title }}</span>
                            <span>[ See details ]</span>
                        </span>
                    </a>
                @endforeach
            </section>

            <section id="concerts" class="home-section home-list">
                <div style="flex: 1 1 260px; min-width: 0">
                    <span class="square-pair" aria-hidden="true"></span>
                    <h2 style="margin: 0; font-weight: 500; font-size: 22px; line-height: 1.15; letter-spacing: 0.02em">Upcoming concerts.</h2>
                </div>
                <div style="flex: 999 1 640px; min-width: 0; display: flex; flex-direction: column; border-top: 1px solid #33332F; font-size: 13px; letter-spacing: 0.06em">
                    @foreach($upcoming as $item)
                    <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 8px 24px; padding: 18px 0; border-bottom: 1px solid #262624">
                        <span style="flex: 1 1 240px; font-size: 20px; font-weight: 500; letter-spacing: -0.01em">{{ $item->title }}</span>
                        <span style="color: #A9A9A3">{{ $item->subtitle }}</span>
                        <a href="{{ $item->publicUrl() }}" class="concert-link" style="text-decoration: none; font-size: 12px; letter-spacing: 0.1em">[ See details ]</a>
                    </div>
                    @endforeach
                </div>
            </section>

            <section id="support" style="background: radial-gradient(ellipse 60% 120% at 80% 50%, #4E5652 0%, #262A28 45%, #0B0B0B 100%); border-top: 1px solid #262624; border-bottom: 1px solid #262624">
                <div class="home-section home-support">
                  <h2 style="margin: 0; font-weight: 500; font-size: clamp(34px, 4.2vw, 60px); line-height: 1; letter-spacing: -0.025em">Help more Sarawakians keep playing.</h2>
                  <div style="min-width: 0; display: flex; flex-direction: column; gap: 20px">
                    <p style="margin: 0; font-size: 13px; letter-spacing: 0.04em; color: #D2D2CD">Most of our instruments were donated and are 20 to 30 years old. Your support goes to repairing old and purchasing new instruments, so no one has to stop playing because they can’t afford one.</p>
                    <div style="display: flex; flex-wrap: wrap; gap: 12px; font-size: 12px; letter-spacing: 0.1em">
                      <a href="{{ route('editorial.support-us') }}#give" style="background: #EDEDEA; color: #0B0B0B; text-decoration: none; font-weight: 600; padding: 15px 20px; min-height: 44px; box-sizing: border-box; display: inline-flex; align-items: center">[ Donate ]</a>
                      <a href="{{ route('editorial.support-us') }}#partner" style="border: 1px solid #EDEDEA; text-decoration: none; font-weight: 600; padding: 14px 20px; min-height: 44px; box-sizing: border-box; display: inline-flex; align-items: center">[ Partner with us ]</a>
                    </div>
                  </div>
                </div>
              </section>

        </div>
    </main>
    @include('site.editorial.footer', ['showWhatsAppNumber' => true])
    @include('site.editorial.footer-scripts')
</body>
</html>
