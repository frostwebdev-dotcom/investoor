@extends($activeTemplate . 'layouts.app')

@section('panel')
    @include($activeTemplate . 'partials.header')

    <div class="yt-landing">

        {{-- ============ HERO ============ --}}
        <section class="yt-hero">
            <div class="container">
                <div class="row align-items-center gy-5">
                    <div class="col-lg-6">
                        <span class="yt-eyebrow"><i class="fab fa-youtube"></i> @lang('Direkt von YouTube zu İnvestoor')</span>
                        <h1 class="yt-title">@lang('Sie haben unser Video gesehen.') <span>@lang('Jetzt sind Sie an der Reihe.')</span></h1>
                        <p class="yt-subtitle">
                            @lang('Willkommen bei İnvestoor. Registrieren Sie sich in wenigen Minuten und entdecken Sie eine professionelle Plattform für Trading, Vermögensaufbau und finanzielle Weiterbildung.')
                        </p>

                        <ul class="yt-check-list">
                            <li><i class="fas fa-check-circle"></i>@lang('Kostenlose & unverbindliche Registrierung')</li>
                            <li><i class="fas fa-check-circle"></i>@lang('Zugang zu über 17.000 Märkten')</li>
                            <li><i class="fas fa-check-circle"></i>@lang('Persönlicher Support rund um die Uhr')</li>
                            <li><i class="fas fa-check-circle"></i>@lang('Umfangreiche İnvestoor Academy inklusive')</li>
                        </ul>

                        <div class="yt-hero-cta">
                            <a href="{{ route('user.register') }}" class="yt-btn-primary">@lang('Jetzt kostenlos registrieren')</a>
                            <a href="#yt-why" class="yt-btn-ghost">@lang('Mehr erfahren')</a>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        {{--
                            To go live: drop your exported MP4 file at
                            assets/templates/basic/videos/investoor-video.mp4
                            (optionally add poster="..." on the <video> tag once you have a thumbnail frame).
                        --}}
                        <div class="yt-video-wrap" id="ytHeroVideo">
                            <video id="ytHeroVideoEl" playsinline preload="metadata">
                                <source src="{{ asset($activeTemplateTrue . 'videos/investoor-video.mp4') }}" type="video/mp4">
                                @lang('Ihr Browser unterstützt die Videowiedergabe nicht.')
                            </video>
                            <div class="yt-video-overlay">
                                <button type="button" class="yt-play-btn" aria-label="@lang('Video abspielen')">
                                    <i class="fas fa-play"></i>
                                </button>
                                <span class="yt-video-label">@lang('Video abspielen')</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="shape shape1 d-none d-lg-block"><img src="{{ asset($activeTemplateTrue . 'images/shape/circle-triangle.png') }}" alt="shape"></div>
            <div class="shape shape2 d-none d-lg-block"><img src="{{ asset($activeTemplateTrue . 'images/shape/dots-colour.png') }}" alt="shape"></div>
        </section>

        {{-- ============ TRUST STRIP ============ --}}
        <section class="yt-trust-strip">
            <div class="container">
                <div class="row gy-3 text-center">
                    <div class="col-6 col-md-3">
                        <div class="yt-trust-item"><i class="fas fa-globe-europe"></i><span>@lang('17.000+ Märkte')</span></div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="yt-trust-item"><i class="fas fa-headset"></i><span>@lang('24/7 Support')</span></div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="yt-trust-item"><i class="fas fa-user-shield"></i><span>@lang('Sichere KYC-Verifizierung')</span></div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="yt-trust-item"><i class="fas fa-language"></i><span>@lang('Mehrsprachiger Service')</span></div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ============ WHY INVESTOOR ============ --}}
        <section class="yt-why padding-top padding-bottom" id="yt-why">
            <div class="container">
                <div class="section-header text-center">
                    <span class="subtitle">@lang('Ihre Vorteile')</span>
                    <h2 class="title">@lang('Weshalb İnvestoor?')</h2>
                </div>

                <div class="row gy-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="yt-feature-card">
                            <i class="fas fa-desktop"></i>
                            <h4>@lang('Benutzerfreundliche Plattformen')</h4>
                            <p>@lang('Professionelle Handelsplattformen, die für Einsteiger und Fortgeschrittene gleichermaßen geeignet sind.')</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="yt-feature-card">
                            <i class="fas fa-trophy"></i>
                            <h4>@lang('Marktführender Anbieter')</h4>
                            <p>@lang('Vertrauen Sie auf einen etablierten Anbieter mit langjähriger Erfahrung im Finanzmarkt.')</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="yt-feature-card">
                            <i class="fas fa-money-check-alt"></i>
                            <h4>@lang('Wettbewerbsfähige Spreads')</h4>
                            <p>@lang('Transparente Konditionen ohne versteckte Kosten für Ihren Erfolg.')</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="yt-feature-card">
                            <i class="fas fa-headset"></i>
                            <h4>@lang('24 Stunden Support')</h4>
                            <p>@lang('Unser Team steht Ihnen jederzeit persönlich zur Seite – bei jeder Frage.')</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="yt-feature-card">
                            <i class="fas fa-shield-alt"></i>
                            <h4>@lang('Effizientes Risikomanagement')</h4>
                            <p>@lang('Tools und Prozesse, die Ihnen helfen, Ihr Risiko bewusst zu steuern.')</p>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="yt-feature-card">
                            <i class="fas fa-book"></i>
                            <h4>@lang('Umfangreiches Schulungsmaterial')</h4>
                            <p>@lang('Die İnvestoor Academy begleitet Sie vom ersten Schritt bis zur eigenen Strategie.')</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ============ HOW IT WORKS ============ --}}
        <section class="yt-steps padding-bottom">
            <div class="container">
                <div class="section-header text-center">
                    <span class="subtitle">@lang('So einfach geht’s')</span>
                    <h2 class="title">@lang('In 3 Schritten startklar')</h2>
                </div>

                <div class="row gy-4">
                    <div class="col-md-4">
                        <div class="yt-step-card">
                            <span class="yt-step-num">1</span>
                            <i class="fas fa-user-plus"></i>
                            <h4>@lang('Kostenlos registrieren')</h4>
                            <p>@lang('Erstellen Sie in wenigen Minuten Ihr İnvestoor-Konto – unkompliziert und sicher.')</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="yt-step-card">
                            <span class="yt-step-num">2</span>
                            <i class="fas fa-id-card"></i>
                            <h4>@lang('Konto verifizieren')</h4>
                            <p>@lang('Schließen Sie die schnelle Verifizierung ab, um Ihr Konto vollständig freizuschalten.')</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="yt-step-card">
                            <span class="yt-step-num">3</span>
                            <i class="fas fa-chart-line"></i>
                            <h4>@lang('Durchstarten')</h4>
                            <p>@lang('Erkunden Sie die Plattform, nutzen Sie die Academy und treffen Sie Ihre ersten Entscheidungen.')</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ============ FINAL CTA ============ --}}
        <section class="yt-final-cta">
            <div class="container text-center">
                <h2>@lang('Bereit, mit İnvestoor durchzustarten?')</h2>
                <p>@lang('Schließen Sie sich İnvestoor an und machen Sie noch heute den ersten Schritt – schnell, sicher und unverbindlich.')</p>
                <a href="{{ route('user.register') }}" class="yt-btn-white"><span>@lang('Jetzt kostenlos registrieren')</span></a>
                <p class="yt-disclaimer">
                    @lang('Hinweis: Der Handel mit Finanzinstrumenten ist mit Risiken verbunden und kann zum teilweisen oder vollständigen Verlust des eingesetzten Kapitals führen. Bitte informieren Sie sich umfassend, bevor Sie eine Anlageentscheidung treffen.')
                </p>
            </div>
        </section>

    </div>

    {{-- Sticky mobile CTA bar --}}
    <div class="yt-sticky-cta d-lg-none">
        <a href="{{ route('user.register') }}"><span>@lang('Jetzt kostenlos registrieren')</span></a>
    </div>

    @include($activeTemplate . 'partials.footer')
@endsection

@push('style')
    <style>
        :root {
            --yt-pink: #F11566;
            --yt-blue: #0d4ac7;
        }

        .yt-landing {
            font-family: 'Inter', sans-serif;
            overflow: hidden;
        }

        /* Hero */
        .yt-hero {
            position: relative;
            padding: 140px 0 90px;
            background: linear-gradient(135deg, #fff5f9 0%, #f2f6ff 100%);
        }

        .yt-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            color: var(--yt-pink);
            font-weight: 600;
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 30px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .06);
            margin-bottom: 22px;
        }

        .yt-eyebrow i {
            color: #FF0000;
            font-size: 16px;
        }

        .yt-title {
            font-size: 42px;
            font-weight: 700;
            line-height: 1.25;
            color: #16181d;
            margin-bottom: 20px;
        }

        .yt-title span {
            color: var(--yt-pink);
        }

        .yt-subtitle {
            font-size: 17px;
            color: #55585f;
            margin-bottom: 26px;
            max-width: 540px;
        }

        .yt-check-list {
            list-style: none;
            padding: 0;
            margin: 0 0 34px;
        }

        .yt-check-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            font-weight: 500;
            color: #2b2d33;
            margin-bottom: 12px;
        }

        .yt-check-list i {
            color: var(--yt-blue);
            font-size: 17px;
        }

        .yt-hero-cta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 22px;
        }

        .yt-btn-primary {
            display: inline-block;
            background: var(--yt-pink);
            color: #fff;
            font-weight: 700;
            padding: 15px 34px;
            border-radius: 30px;
            text-decoration: none;
            box-shadow: 0 10px 24px rgba(241, 21, 102, .25);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .yt-btn-primary:hover {
            transform: translateY(-3px);
            color: #fff;
            box-shadow: 0 14px 30px rgba(241, 21, 102, .32);
        }

        .yt-btn-ghost {
            font-weight: 600;
            color: #16181d;
            text-decoration: underline;
        }

        .yt-btn-ghost:hover {
            color: var(--yt-pink);
        }

        /* Video */
        .yt-video-wrap {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--yt-blue) 0%, var(--yt-pink) 100%);
            box-shadow: 0 20px 50px rgba(15, 23, 42, .18);
            overflow: hidden;
        }

        .yt-video-wrap video {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .yt-video-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 14px;
            cursor: pointer;
            transition: opacity .25s ease;
        }

        .yt-video-overlay.is-hidden {
            opacity: 0;
            pointer-events: none;
        }

        .yt-play-btn {
            width: 78px;
            height: 78px;
            border-radius: 50%;
            border: none;
            background: rgba(255, 255, 255, .95);
            color: var(--yt-pink);
            font-size: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .25);
            transition: transform .2s ease;
        }

        .yt-video-overlay:hover .yt-play-btn {
            transform: scale(1.08);
        }

        .yt-video-label {
            color: #fff;
            font-weight: 600;
            letter-spacing: .3px;
            opacity: .9;
        }

        /* Trust strip */
        .yt-trust-strip {
            background: #16181d;
            padding: 26px 0;
        }

        .yt-trust-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: #fff;
        }

        .yt-trust-item i {
            font-size: 22px;
            color: var(--yt-pink);
        }

        .yt-trust-item span {
            font-size: 14px;
            font-weight: 500;
            color: #d7d9de;
        }

        /* Feature cards */
        .yt-feature-card {
            height: 100%;
            background: #fff;
            border-radius: 14px;
            padding: 34px 28px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, .06);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .yt-feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 32px rgba(15, 23, 42, .1);
        }

        .yt-feature-card i {
            font-size: 30px;
            color: var(--yt-pink);
            margin-bottom: 18px;
        }

        .yt-feature-card h4 {
            font-size: 18px;
            font-weight: 700;
            color: #16181d;
            margin-bottom: 10px;
        }

        .yt-feature-card p {
            font-size: 15px;
            color: #666a72;
            margin-bottom: 0;
        }

        /* Steps */
        .yt-steps {
            background: #f8f9fb;
            padding-top: 90px;
        }

        .yt-step-card {
            position: relative;
            height: 100%;
            background: #fff;
            border-radius: 14px;
            padding: 40px 26px 30px;
            text-align: center;
            box-shadow: 0 6px 20px rgba(15, 23, 42, .06);
        }

        .yt-step-num {
            position: absolute;
            top: -18px;
            left: 50%;
            transform: translateX(-50%);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--yt-blue);
            color: #fff;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .yt-step-card i {
            font-size: 32px;
            color: var(--yt-blue);
            margin: 10px 0 16px;
        }

        .yt-step-card h4 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .yt-step-card p {
            font-size: 15px;
            color: #666a72;
            margin-bottom: 0;
        }

        /* Final CTA */
        .yt-final-cta {
            background: linear-gradient(135deg, var(--yt-pink) 0%, var(--yt-blue) 100%);
            padding: 90px 0;
            color: #fff;
        }

        .yt-final-cta h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 14px;
            color: #fff;
        }

        .yt-final-cta p {
            font-size: 16px;
            opacity: .92;
            max-width: 560px;
            margin: 0 auto 30px;
            color: #fff;
        }

        .yt-btn-white {
            display: inline-block;
            background: #fff;
            color: var(--yt-pink) !important;
            font-weight: 700;
            padding: 15px 38px;
            border-radius: 30px;
            text-decoration: none;
            transition: transform .2s ease, box-shadow .2s ease;
            box-shadow: 0 10px 26px rgba(0, 0, 0, .18);
            margin-bottom: 28px;
        }

        .yt-btn-white:hover {
            transform: translateY(-3px);
            color: var(--yt-pink);
        }

        .yt-final-cta .yt-disclaimer {
            margin: 0 auto;
            max-width: 640px;
            font-size: 12px;
            line-height: 1.6;
            opacity: .8;
        }

        /* Sticky mobile CTA */
        .yt-sticky-cta {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 999;
            background: #fff;
            padding: 12px 16px;
            box-shadow: 0 -6px 20px rgba(0, 0, 0, .12);
        }

        .yt-sticky-cta a {
            display: block;
            text-align: center;
            background: var(--yt-pink);
            color: #fff;
            font-weight: 700;
            padding: 13px;
            border-radius: 10px;
            text-decoration: none;
        }

        @media (max-width: 991px) {
            .yt-hero {
                padding: 110px 0 60px;
                text-align: center;
            }

            .yt-check-list li,
            .yt-hero-cta {
                justify-content: center;
            }

            .yt-subtitle {
                max-width: none;
            }

            .yt-title {
                font-size: 32px;
            }

            body {
                padding-bottom: 68px;
            }
        }
    </style>
@endpush

@push('script')
    <script>
        (function() {
            "use strict";
            var wrap = document.getElementById('ytHeroVideo');
            var video = document.getElementById('ytHeroVideoEl');
            var overlay = wrap ? wrap.querySelector('.yt-video-overlay') : null;
            if (!wrap || !video || !overlay) return;

            function playVideo() {
                video.controls = true;
                video.play().catch(function() {});
                overlay.classList.add('is-hidden');
            }

            overlay.addEventListener('click', playVideo);

            video.addEventListener('pause', function() {
                if (video.currentTime > 0 && !video.ended) {
                    overlay.classList.remove('is-hidden');
                    video.controls = false;
                }
            });

            video.addEventListener('play', function() {
                overlay.classList.add('is-hidden');
            });
        })();
    </script>
@endpush
