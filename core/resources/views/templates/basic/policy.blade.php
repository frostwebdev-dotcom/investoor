@extends($activeTemplate.'layouts.frontend')
@section('content')
<section class="padding-top padding-bottom">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <!-- @php
                    echo $policy->data_values->details  #F11566
                @endphp -->

                <!-- <div class="container" style="padding-top: 48px; padding-bottom: 48px; font-family: Nunito, sans-serif; color: rgb(111,111,111);">
                    <div class="row align-items-center" style="margin-bottom: 1.5rem;">
                        <div class="col-auto" style="font-size: 2.5rem; color: #007bff;"><i class="fas fa-briefcase"></i></div>
                        <div class="col">
                            <h2 style="font-size: 2.5rem; font-weight: 700; color: rgb(54,54,54); margin-bottom: 0; line-height: 115%;">
                                @lang('Bringen Sie Ihr Business mit unseren maßgeschneiderten Prime Brokerage-Lösungen voran')
                            </h2>
                        </div>
                    </div>

                    <div class="row align-items-center" style="margin-bottom: 1rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="col-auto" style="font-size: 1.5rem; color: #007bff; margin-right: 10px;"><i class="fas fa-plug"></i></div>
                        <div class="col">
                            <h2 style="font-size: 1.75rem; font-weight: 600; color: rgb(54,54,54); margin-bottom: 0; line-height: 115%;">
                                @lang('Einfache Integration')
                            </h2>
                        </div>
                    </div>

                    <div class="row align-items-center" style="margin-bottom: 1rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="col-auto" style="font-size: 1.5rem; color: #007bff; margin-right: 10px;"><i class="fas fa-handshake"></i></div>
                        <div class="col">
                            <p style="margin-bottom: 10pt; line-height: 115%; font-size: 1.1rem;">
                                @lang('Wählen Sie İnvestoor als Ihren vertrauenswürdigen Geschäftspartner für Prime Brokerage und bringen Sie Ihr Business voran. Mit fortschrittlicher Technologie und einer individuellen Kundenbetreuung können wir Ihnen einen maßgeschneiderten Service – einschließlich Ausführungs-, Liquiditäts- und Risiko-Management-Diensten – anbieten.')
                            </p>
                        </div>
                    </div>

                    <div class="row align-items-center" style="margin-bottom: 1rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="col-auto" style="font-size: 1.5rem; color: #007bff; margin-right: 10px;"><i class="fas fa-coins"></i></div>
                        <div class="col">
                            <p style="margin-bottom: 10pt; line-height: 115%; font-size: 1.1rem;">
                                @lang('Erhalten Sie Zugang zur hohen Liquidität sowie einer erstklassigen Auswahl an Märkten und Services bei İnvestoor – einem globalen Marktführer in Finanzdienstleistungen.')
                            </p>
                        </div>
                    </div>

                    <div class="row align-items-center" style="margin-bottom: 1rem; margin-top: 2rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="col-auto" style="font-size: 1.5rem; color: #007bff; margin-right: 10px;"><i class="fas fa-users"></i></div>
                        <div class="col">
                            <h2 style="font-size: 1.75rem; font-weight: 600; color: rgb(54,54,54); margin-bottom: 0; line-height: 115%;">
                                @lang('Wie Ihre Kunden profitieren können')
                            </h2>
                        </div>
                    </div>

                    <p style="margin-bottom: 10pt; line-height: 115%; font-size: 1.1rem;">
                        @lang('Wir stellen die Integration und eine nahtlose Verbindung zwischen Ihren und unseren Systemen in kürzester Zeit sicher. Legal und Compliance, Risiko- und Bonitätsprüfung, KYC, Dokumentenanforderung und alle anderen Onboarding-Angelegenheiten werden schnell und effizient bearbeitet.')
                    </p>

                    <div class="row align-items-center" style="margin-bottom: 1rem; margin-top: 2rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="col-auto" style="font-size: 1.5rem; color: #007bff; margin-right: 10px;"><i class="fas fa-cogs"></i></div>
                        <div class="col">
                            <h2 style="font-size: 1.75rem; font-weight: 600; color: rgb(54,54,54); margin-bottom: 0; line-height: 115%;">
                                @lang('Maßgeschneiderte Handelslösungen für jedes Unternehmen')
                            </h2>
                        </div>
                    </div>

                    <p style="margin-bottom: 10pt; line-height: 115%; font-size: 1.1rem;">
                        @lang('Werden Sie mit uns zum Introducer und profitieren Sie von der Vermittlung unserer preisgekrönten Desktop- und Mobilplattformen an Ihre Kunden.')
                    </p>

                    <div class="row align-items-center" style="margin-bottom: 1rem; margin-top: 2rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="col-auto" style="font-size: 1.5rem; color: #007bff; margin-right: 10px;"><i class="fas fa-chart-line"></i></div>
                        <div class="col">
                            <h2 style="font-size: 1.75rem; font-weight: 600; color: rgb(54,54,54); margin-bottom: 0; line-height: 115%;">
                                @lang('Wir helfen Ihnen bei der Planung und Verwaltung Ihrer Trading-Entscheidungen')
                            </h2>
                        </div>
                    </div>

                    <p style="margin-bottom: 10pt; line-height: 115%; font-size: 1.1rem;">
                        @lang('Bevor Sie Ihre erste Trading-Position eröffnen, sollten Sie sich ausgiebig über die Finanzmärkte und die verschiedenen Zugänge informieren. Die gute Nachricht ist, dass unsere Schulungsmaterialien Ihnen dabei helfen können, als Trader zu wachsen und Ihr Risiko zu managen.')
                    </p>

                    <div class="row align-items-center" style="margin-bottom: 1rem; margin-top: 2rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="col-auto" style="font-size: 1.5rem; color: #007bff; margin-right: 10px;"><i class="fas fa-graduation-cap"></i></div>
                        <div class="col">
                            <h2 style="font-size: 1.75rem; font-weight: 600; color: rgb(54,54,54); margin-bottom: 0; line-height: 115%;">
                                @lang('İnvestoor Academy')
                            </h2>
                        </div>
                    </div>

                    <p style="margin-bottom: 10pt; line-height: 115%; font-size: 1.1rem;">
                        @lang('Erkunden Sie ein reichhaltiges Angebot an Kursen für Anfänger, Fortgeschrittene und Experten.')
                    </p>

                    <ul style="list-style: none; padding: 0; margin-bottom: 1.5rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;"><i class="fas fa-lightbulb" style="color: #007bff; margin-right: 8px;"></i>@lang('Rufen Sie Erkenntnisse von Analysten')</li>
                        <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;"><i class="fas fa-rocket" style="color: #007bff; margin-right: 8px;"></i>@lang('Schnelle und effiziente Trading-Plattform')</li>
                        <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;"><i class="fas fa-headset" style="color: #007bff; margin-right: 8px;"></i>@lang('Individuelles Angebot, persönlicher Support')</li>
                        <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;"><i class="fas fa-trophy" style="color: #007bff; margin-right: 8px;"></i>@lang('Ein innovativer Marktführer')</li>
                        <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;"><i class="fas fa-history" style="color: #007bff; margin-right: 8px;"></i>@lang('İnvestoor - langjährige Erfahrung, aussichtsreiche Zukunft')</li>
                    </ul>

                    <div class="text-center" style="margin-top: 2rem;">
                        <a href="http://investoor.de/user/register" class="btn btn--base" style="padding: 12px 30px; background-color: #007bff; color: #FFFFFF; text-decoration: none; font-weight: 600; border-radius: 5px; transition: background-color 0.3s ease; display: inline-block;">
                            <i class="fas fa-play-circle" style="margin-right: 8px;"></i>@lang('Jetzt starten')
                        </a>
                    </div>
                </div> -->

            </div>


            <div class="col-md-12">

                    
            @switch($pageTitle)
                @case('Marketing')

                <div class="container" style="padding-top: 48px; padding-bottom: 48px; font-family: Nunito, sans-serif; color: rgb(111,111,111);">
                    <div class="row align-items-center" style="margin-bottom: 1.5rem;">
                        <div class="col-auto" style="font-size: 2.5rem; color: #007bff;"><i class="fas fa-briefcase"></i></div>
                        <div class="col">
                            <h1 style="font-size: 2.5rem; font-weight: 700; color: rgb(54,54,54); margin-bottom: 0; line-height: 115%;">
                                @lang('Bringen Sie Ihr Business mit unseren maßgeschneiderten Prime Brokerage-Lösungen voran')
                            </h1>
                        </div>
                    </div>

                    <div class="row align-items-center" style="margin-bottom: 1rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="col-auto" style="font-size: 1.5rem; color: #007bff; margin-right: 10px;"><i class="fas fa-plug"></i></div>
                        <div class="col">
                            <h2 style="font-size: 1.75rem; font-weight: 600; color: rgb(54,54,54); margin-bottom: 0; line-height: 115%;">
                                @lang('Einfache Integration')
                            </h2>
                        </div>
                    </div>

                    <div class="row align-items-center" style="margin-bottom: 1rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="col-auto" style="font-size: 1.5rem; color: #007bff; margin-right: 10px;"><i class="fas fa-handshake"></i></div>
                        <div class="col">
                            <p style="margin-bottom: 10pt; line-height: 115%; font-size: 1.1rem;">
                                @lang('Wählen Sie İnvestoor als Ihren vertrauenswürdigen Geschäftspartner für Prime Brokerage und bringen Sie Ihr Business voran. Mit fortschrittlicher Technologie und einer individuellen Kundenbetreuung können wir Ihnen einen maßgeschneiderten Service – einschließlich Ausführungs-, Liquiditäts- und Risiko-Management-Diensten – anbieten.')
                            </p>
                        </div>
                    </div>

                    <div class="row align-items-center" style="margin-bottom: 1rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="col-auto" style="font-size: 1.5rem; color: #007bff; margin-right: 10px;"><i class="fas fa-coins"></i></div>
                        <div class="col">
                            <p style="margin-bottom: 10pt; line-height: 115%; font-size: 1.1rem;">
                                @lang('Erhalten Sie Zugang zur hohen Liquidität sowie einer erstklassigen Auswahl an Märkten und Services bei İnvestoor – einem globalen Marktführer in Finanzdienstleistungen.')
                            </p>
                        </div>
                    </div>

                    <div class="row align-items-center" style="margin-bottom: 1rem; margin-top: 2rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="col-auto" style="font-size: 1.5rem; color: #007bff; margin-right: 10px;"><i class="fas fa-users"></i></div>
                        <div class="col">
                            <h2 style="font-size: 1.75rem; font-weight: 600; color: rgb(54,54,54); margin-bottom: 0; line-height: 115%;">
                                @lang('Wie Ihre Kunden profitieren können')
                            </h2>
                        </div>
                    </div>

                    <p style="margin-bottom: 10pt; line-height: 115%; font-size: 1.1rem;">
                        @lang('Wir stellen die Integration und eine nahtlose Verbindung zwischen Ihren und unseren Systemen in kürzester Zeit sicher. Legal und Compliance, Risiko- und Bonitätsprüfung, KYC, Dokumentenanforderung und alle anderen Onboarding-Angelegenheiten werden schnell und effizient bearbeitet.')
                    </p>

                    <div class="row align-items-center" style="margin-bottom: 1rem; margin-top: 2rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="col-auto" style="font-size: 1.5rem; color: #007bff; margin-right: 10px;"><i class="fas fa-cogs"></i></div>
                        <div class="col">
                            <h2 style="font-size: 1.75rem; font-weight: 600; color: rgb(54,54,54); margin-bottom: 0; line-height: 115%;">
                                @lang('Maßgeschneiderte Handelslösungen für jedes Unternehmen')
                            </h2>
                        </div>
                    </div>

                    <p style="margin-bottom: 10pt; line-height: 115%; font-size: 1.1rem;">
                        @lang('Werden Sie mit uns zum Introducer und profitieren Sie von der Vermittlung unserer preisgekrönten Desktop- und Mobilplattformen an Ihre Kunden.')
                    </p>

                    <div class="row align-items-center" style="margin-bottom: 1rem; margin-top: 2rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="col-auto" style="font-size: 1.5rem; color: #007bff; margin-right: 10px;"><i class="fas fa-chart-line"></i></div>
                        <div class="col">
                            <h2 style="font-size: 1.75rem; font-weight: 600; color: rgb(54,54,54); margin-bottom: 0; line-height: 115%;">
                                @lang('Wir helfen Ihnen bei der Planung und Verwaltung Ihrer Trading-Entscheidungen')
                            </h2>
                        </div>
                    </div>

                    <p style="margin-bottom: 10pt; line-height: 115%; font-size: 1.1rem;">
                        @lang('Bevor Sie Ihre erste Trading-Position eröffnen, sollten Sie sich ausgiebig über die Finanzmärkte und die verschiedenen Zugänge informieren. Die gute Nachricht ist, dass unsere Schulungsmaterialien Ihnen dabei helfen können, als Trader zu wachsen und Ihr Risiko zu managen.')
                    </p>

                    <div class="row align-items-center" style="margin-bottom: 1rem; margin-top: 2rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <div class="col-auto" style="font-size: 1.5rem; color: #007bff; margin-right: 10px;"><i class="fas fa-graduation-cap"></i></div>
                        <div class="col">
                            <h2 style="font-size: 1.75rem; font-weight: 600; color: rgb(54,54,54); margin-bottom: 0; line-height: 115%;">
                                @lang('İnvestoor Academy')
                            </h2>
                        </div>
                    </div>

                    <p style="margin-bottom: 10pt; line-height: 115%; font-size: 1.1rem;">
                        @lang('Erkunden Sie ein reichhaltiges Angebot an Kursen für Anfänger, Fortgeschrittene und Experten.')
                    </p>

                    <ul style="list-style: none; padding: 0; margin-bottom: 1.5rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                        <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;"><i class="fas fa-lightbulb" style="color: #007bff; margin-right: 8px;"></i>@lang('Rufen Sie Erkenntnisse von Analysten')</li>
                        <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;"><i class="fas fa-rocket" style="color: #007bff; margin-right: 8px;"></i>@lang('Schnelle und effiziente Trading-Plattform')</li>
                        <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;"><i class="fas fa-headset" style="color: #007bff; margin-right: 8px;"></i>@lang('Individuelles Angebot, persönlicher Support')</li>
                        <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;"><i class="fas fa-trophy" style="color: #007bff; margin-right: 8px;"></i>@lang('Ein innovativer Marktführer')</li>
                        <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;"><i class="fas fa-history" style="color: #007bff; margin-right: 8px;"></i>@lang('İnvestoor - langjährige Erfahrung, aussichtsreiche Zukunft')</li>
                    </ul>

                    <div class="text-center" style="margin-top: 2rem;">
                        <a href="http://investoor.de/user/register" class="btn btn--base" style="padding: 12px 30px; background-color: #007bff; color: #FFFFFF; text-decoration: none; font-weight: 600; border-radius: 5px; transition: background-color 0.3s ease; display: inline-block;">
                            <i class="fas fa-play-circle" style="margin-right: 8px;"></i>@lang('Jetzt starten')
                        </a>
                    </div>
                </div>
                @break

                
                @case('Partner')
                <div style="font-family: 'Inter', sans-serif; background-color: #f8f9fa;">
                    <div class="container">
                        <!-- Hero Section -->
                        <div class="hero-section" style="padding: 80px 0; margin-bottom: 50px;">
                            <div class="row justify-content-center">
                                <div class="col-lg-10 text-center">
                                    <div class="header-card prominent" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; box-shadow: 0 8px 16px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <div class="header-content" style="display: flex; align-items: center;">
                                            <i class="fas fa-star header-icon" style="font-size: 3rem; color: #F11566; margin-right: 10px;"></i>
                                            <div>
                                                <h2 style="font-size: 2.5rem; font-weight: bold; margin: 0;">@lang('Investment Lösungen mit Prime-Service')</h2>
                                                <p style="font-size: 1.25rem; margin-top: 20px;">@lang('Wir bieten umfassende Handelslösungen für institutionelle und private Firmenkunden, die auf einer leistungsstarken Technologie, einer großen Auswahl an Märkten und einem engagierten Kundenservice aufbauen.')</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Features Section -->
                        <div class="content-section" style="padding: 60px 0;">
                            <div class="row g-4 align-items-start">
                                <div class="col-lg-4 col-md-6 col-sm-6 order-lg-1 order-2">
                                    <div class="feature-card" style="border: none; border-radius: 12px; background: white; padding: 30px; height: 100%; box-shadow: 0 4px 8px rgba(0,0,0,0.05); display: flex; flex-direction: column; align-items: center; text-align: center; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <div class="work-icon"><i class="fas fa-user-edit feature-icon" style="font-size: 3rem; color: ; margin-bottom: 20px;"></i></div>
                                        <div class="work-content">
                                            <h4 class="title fw-bold" style="font-weight: 700; color: #1a3c34;">@lang('Liquidität, Klarheit und Auswahl')</h4>
                                            <p>@lang('Zugang zu einer breiten Palette von Märkten mit transparenter Preisgestaltung und hoher Liquidität.')</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 order-lg-2 order-1 middle-card" style="margin-top: -20px;">
                                    <div class="feature-card" style="border: none; border-radius: 12px; background: white; padding: 30px; height: 100%; box-shadow: 0 4px 8px rgba(0,0,0,0.05); display: flex; flex-direction: column; align-items: center; text-align: center; transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <div class="work-icon"><i class="fas fa-users feature-icon" style="font-size: 3rem; color: ; margin-bottom: 20px;"></i></div>
                                        <div class="work-content">
                                            <h4 class="title fw-bold" style="font-weight: 700; color: #1a3c34;">@lang('Anbindung und Unterstützung')</h4>
                                            <p>@lang('Engagierte Unterstützung durch unsere Experten für reibungslose Integration und Betrieb.')</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6 order-lg-3 order-3">
                                    <div class="feature-card" style="border: none; border-radius: 12px; background: white; padding: 30px; height: 100%; box-shadow: 0 4px 8px rgba(0,0,0,0.05); display: flex; flex-direction: column; align-items: center; text-align: center; transition: transform 0.3s ease;">
                                        <div class="work-icon"><i class="fas fa-wrench feature-icon" style="font-size: 3rem; color:; margin-bottom: 20px;"></i></div>
                                        <div class="work-content">
                                            <h4 class="title fw-bold" style="font-weight: 700; color: #1a3c34;">@lang('Tools für ultimative Kontrolle')</h4>
                                            <p>@lang('Leistungsstarke Tools für präzises Risikomanagement und Handelsstrategien.')</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Institutional Clients Section -->
                        <div class="content-section" style="padding: 60px 0;">
                            <div class="header-card prominent mx-auto" style="max-width: 600px; border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; box-shadow: 0 8px 16px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                <div class="header-content" style="display: flex; align-items: center;">
                                    <i class="fas fa-building-columns header-icon" style="font-size: 3rem; color: #F11566; margin-right: 10px;"></i>
                                    <div>
                                        <h2 class="section-title" style="font-weight: 700; color: #1a3c34; margin-bottom: 20px;">@lang('Institutionelle Kunden')</h2>
                                        <p style="font-size: large;">@lang('Wir bieten Ihnen als institutioneller Kunde eine auf Ihre individuellen Ansprüche zugeschnittene Lösung.')</p>
                                    </div>
                                </div>
                            </div>
                            <div class="header-card prominent mx-auto" style="max-width: 600px; border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; box-shadow: 0 8px 16px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                <div class="header-content" style="display: flex; align-items: center;">
                                    <i class="fas fa-users-cog header-icon" style="font-size: 3rem; color: #F11566; margin-right: 10px;"></i>
                                    <p style="font-size: x-large; font-weight: bold; margin-bottom: 20px;">@lang('Zu den institutionellen Kunden gehören folgende Zielgruppen:')</p>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-4 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-building item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Regulierte Unternehmen')</p>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-university item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Banken und Broker')</p>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-wallet item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Vermögensverwalter')</p>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-home item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Private Geldanlage- und Family-Office-Dienstleistungen')</p>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-user-tie item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Professionelle Händler')</p>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-handshake item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Introducing Broker')</p>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-store item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Eigenhandelshäuser')</p>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-chart-line item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Hedgefonds oder sonstige regulierte Fonds')</p>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-shield-alt item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Unternehmen, die nach Compliance-Lösungen suchen')</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Retail Investors Section -->
                        <div class="content-section" style="padding: 60px 0;">
                            <div class="header-card mx-auto" style="max-width: 600px; border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                <div class="header-content" style="display: flex; align-items: center;">
                                    <i class="fas fa-user header-icon" style="font-size: 3rem; color: #F11566; margin-right: 10px;"></i>
                                    <div>
                                        <h2 class="section-title" style="font-weight: 700; color: #1a3c34; margin-bottom: 20px;">@lang('Kleinanleger')</h2>
                                        <p style="font-size: large;">@lang('Traden Sie die Finanzmärkte über eine Unternehmensstruktur, auch als privater Investor.')</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Why Investoor Section -->
                        <div class="content-section" style="padding: 60px 0;">
                            <div class="header-card mx-auto" style="max-width: 600px; border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                <div class="header-content" style="display: flex; align-items: center;">
                                    <i class="fas fa-question-circle header-icon" style="font-size: 3rem; color: #F11566; margin-right: 10px;"></i>
                                    <h2 class="section-title" style="font-weight: 700; color: #1a3c34; margin-bottom: 20px;">@lang('Weshalb Investoor?')</h2>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-4 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-desktop item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Benutzerfreundliche Handelsplattformen')</p>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-trophy item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Marktführender Anbieter')</p>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-money-check-alt item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Wettbewerbsfähige Spreads')</p>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-headset item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('24 Stunden Support')</p>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-shield-alt item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Effizientes Risikomanagement')</p>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-book item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Umfangreiches Schulungsmaterial')</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Become a Better Investor Section -->
                        <div class="content-section text-center" style="padding: 60px 0;">
                            <div class="header-card mx-auto" style="max-width: 600px; border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                <div class="header-content" style="display: flex; align-items: center;">
                                    <i class="fas fa-arrow-up header-icon" style="font-size: 3rem; color: #F11566; margin-right: 10px;"></i>
                                    <h2 class="section-title" style="font-weight: 700; color: #1a3c34; margin-bottom: 20px;">@lang('Werden Sie mit Investoor ein besserer Anleger')</h2>
                                </div>
                            </div>
                            <div class="row g-3 mb-4">
                                <div class="col-md-3 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-laptop-code item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Professionelle Plattformen')</p>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-plug item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Trading-APIs für über 17.000 Märkte')</p>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-water item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Hohe Liquidität')</p>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="item-card" style="border: none; border-radius: 12px; background: white; padding: 20px; margin-bottom: 15px; display: flex; flex-direction: column; align-items: center; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.05); transition: transform 0.3s ease, box-shadow 0.3s ease;">
                                        <i class="fas fa-user-check item-icon" style="font-size: 3rem; color: #F11566; margin-bottom: 15px;"></i>
                                        <p style="font-size: large;">@lang('Engagierter Service von Investoor-Experten')</p>
                                    </div>
                                </div>
                            </div>
                            <a href="http://investoor.de/user/register" class="cmn--btn-2 btn--md active" style="background: #F11566; color: white; padding: 12px 30px; border-radius: 25px; text-decoration: none; transition: background 0.3s ease; display: inline-block; margin-top: 20px; width: auto;">
                                <span>@lang('Partner')</span>
                            </a>
                        </div>
                    </div>
                </div>
                @break

                @case('Partner-Einnahmen')
                <div class="">
                    <style>
                        @import url('https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css');
                        @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css');
                        .font-nunito { font-family: 'Nunito', sans-serif; }
                    </style>
                    <div class="container mx-auto px-4 py-12 max-w-5xl bg-white rounded-lg shadow-lg p-8">
                        <!-- Header Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <div class="flex flex-col md:flex-row items-center">
                                <i class="fas fa-trophy text-5xl text-blue-500 mb-4 md:mb-0 md:mr-4"></i>
                                <h1 class="text-4xl font-bold text-gray-800 font-nunito">@lang('Verdienen Sie wie ein Profi mit İnvestoor')</h1>
                            </div>
                            <p class="text-lg text-gray-600 font-nunito mt-4">@lang('Schließen Sie sich unserem Marketing-Partnerprogramm an und verdienen Sie, indem Sie anderen helfen, finanzielle Unabhängigkeit zu erreichen.')</p>
                        </div>

                        <!-- Why Partner and How to Earn Section -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                            <div class="group p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                                <div class="flex flex-col md:flex-row items-center">
                                    <i class="fas fa-handshake text-5xl text-blue-500 mb-4 md:mb-0 md:mr-4"></i>
                                    <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('Warum mit İnvestoor zusammenarbeiten?')</h2>
                                </div>
                                <p class="text-gray-600 font-nunito mt-4">@lang('Als globaler Marktführer im Online-Trading bietet İnvestoor einzigartige Produkte und Dienstleistungen, die Zugang zu Tausenden von Assets über intuitive Plattformen und Apps ermöglichen. Unsere Partner werden Teil eines lebendigen Netzwerks aus Influencern, Marken und Personen, die leidenschaftlich an finanzieller Freiheit interessiert sind.')</p>
                            </div>
                            <div class="group p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                                <div class="flex flex-col md:flex-row items-center">
                                    <i class="fas fa-money-bill-wave text-5xl text-blue-500 mb-4 md:mb-0 md:mr-4"></i>
                                    <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('Wie Sie verdienen')</h2>
                                </div>
                                <ul class="list-disc list-inside text-gray-600 font-nunito mt-4">
                                    <li>@lang('Verdienen Sie 5% der Handelsgewinne Ihrer geworbenen Kunden bei Auszahlung.')</li>
                                    <li>@lang('Erhalten Sie bis zu 60% einmalige und 25% monatliche Provisionen für unsere Akademieprogramme.')</li>
                                    <li>@lang('Erhalten Sie 1% jährliche Provision auf Festgeldkonten.')</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Partner Programs Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <div class="flex flex-col md:flex-row items-center">
                                <i class="fas fa-users text-5xl text-blue-500 mb-4 md:mb-0 md:mr-4"></i>
                                <h2 class="text-3xl font-bold text-gray-800 font-nunito">@lang('Unsere Partnerprogramme')</h2>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            <div class="bg-blue-50 p-6 rounded-lg shadow-sm text-center">
                                <h3 class="text-xl font-semibold text-gray-800 font-nunito mb-2">@lang('Academy Basic')</h3>
                                <p class="text-gray-600 font-nunito">@lang('€89')</p>
                                <p class="text-gray-600 font-nunito">@lang('60% einmalige + 15% monatliche Provision')</p>
                            </div>
                            <div class="bg-blue-50 p-6 rounded-lg shadow-sm text-center">
                                <h3 class="text-xl font-semibold text-gray-800 font-nunito mb-2">@lang('Academy Pro')</h3>
                                <p class="text-gray-600 font-nunito">@lang('€245')</p>
                                <p class="text-gray-600 font-nunito">@lang('60% einmalige + 20% monatliche Provision')</p>
                            </div>
                            <div class="bg-blue-50 p-6 rounded-lg shadow-sm text-center">
                                <h3 class="text-xl font-semibold text-gray-800 font-nunito mb-2">@lang('Academy Master')</h3>
                                <p class="text-gray-600 font-nunito">@lang('€499')</p>
                                <p class="text-gray-600 font-nunito">@lang('60% einmalige + 25% monatliche Provision')</p>
                            </div>
                        </div>

                        <!-- Influencer and Brand Partnerships Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <div class="flex flex-col md:flex-row items-center">
                                <i class="fas fa-star text-5xl text-blue-500 mb-4 md:mb-0 md:mr-4"></i>
                                <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('Influencer- und Markenpartnerschaften')</h2>
                            </div>
                            <p class="text-gray-600 font-nunito mt-4">@lang('Haben Sie eine große Anhängerschaft, die sich für Finanzmärkte interessiert? Werden Sie als Influencer Partner von İnvestoor und verdienen Sie bis zu 25% durch die Förderung unserer Marke. Für Marken bieten wir maßgeschneiderte Partnerschaften, um gemeinsamen Mehrwert zu schaffen, und arbeiten mit Unternehmen in den Bereichen Finanzen, Technologie und mehr zusammen.')</p>
                        </div>

                        <!-- Refer Friends Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <div class="flex flex-col md:flex-row items-center">
                                <i class="fas fa-user-friends text-5xl text-blue-500 mb-4 md:mb-0 md:mr-4"></i>
                                <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('Freunde werben')</h2>
                            </div>
                            <p class="text-gray-600 font-nunito mt-4">@lang('Keine Website oder Social Media erforderlich! Als İnvestoor-Mitglied teilen Sie Ihren persönlichen Empfehlungslink und verdienen bis zu 25% Provisionen, wenn Ihre Empfehlungen mit dem Trading beginnen.')</p>
                        </div>

                        <!-- Call to Action -->
                        <div class="text-center" style="color: #F11566">
                            <a href="http://investoor.de/user/register"  class="inline-block bg-pink-500 text-white font-nunito font-semibold py-3 px-6 rounded-full hover:bg-blue-600 transition duration-300">@lang('Jetzt starten')</a>
                        </div>
                    </div>
                </div>
                @break

                @case('Sparen und Anlegen')
                <div class="bg-gray-100">
                    <style>
                        @import url('https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css');
                        @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css');
                        .font-nunito { font-family: Nunito, sans-serif; }
                        .btn--base:hover { background-color: #45a049 !important; }
                    </style>
                    <div class="mb-5 font-nunito" style="margin-bottom: 3rem; color: rgb(111,111,111);">
                        <!-- Header Section -->
                        <div class="row align-items-center" style="margin-bottom: 1.5rem;">
                            <div class="col-auto" style="font-size: 2.5rem; color: #d63384;"><i class="fas fa-piggy-bank"></i></div>
                            <div class="col">
                                <h2 style=" font-weight: 700; color: rgb(54,54,54); margin-bottom: 0; line-height: 115%;">
                                    @lang('Mit Fremdgeld Konto Festzins Sparen von sicheren Zinsen profitieren')
                                </h2>
                            </div>
                        </div>

                        <!-- Fixed Interest Savings Section -->
                        <div class="row align-items-center" style="margin-bottom: 1rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                            <div class="col-auto" style="font-size: 1.5rem; color: #d63384; margin-right: 10px;"><i class="fas fa-coins"></i></div>
                            <div class="col">
                                <p class="MsoNormal" style="margin-bottom: 10pt; line-height: 115%; font-size: 1.1rem; color: rgb(111,111,111);">
                                    @lang('Festzins Sparen mit bis zu 14 % p.a.* Zinsen für 12 Monate mit Fremdgeld Konto')
                                </p>
                                <p class="MsoNormal" style="margin-bottom: 10pt; line-height: 115%; font-size: 1.2rem; color: rgb(111,111,111);">
                                    @lang('Jetzt noch attraktive Zinsen sichern.')
                                </p>
                            </div>
                        </div>

                        <!-- Investment Goals Section -->
                        <div class="row align-items-center" style="margin-bottom: 1rem; margin-top: 2rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                            <div class="col-auto" style="font-size: 1.5rem; color: #d63384; margin-right: 10px;"><i class="fas fa-rocket"></i></div>
                            <div class="col">
                                <p class="MsoNormal" style="margin-bottom: 10pt; line-height: 115%; font-size: 1.2rem; color: rgb(111,111,111);">
                                    @lang('Für alle, die mehr vorhaben. Mit Festzins Sparen vom aktuellen Zinsniveau profitieren und einen Anlagemix finden, der Ihnen hohe Gewinne bringt.')
                                </p>
                            </div>
                        </div>

                        <!-- Savings Overview Section -->
                        <div class="row align-items-center" style="margin-bottom: 1rem; margin-top: 2rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                            <div class="col-auto" style="font-size: 1.5rem; color: #d63384; margin-right: 10px;"><i class="fas fa-binoculars"></i></div>
                            <div class="col">
                                <h2 style="font-size: 1.75rem; font-weight: 600; color: rgb(54,54,54); margin-bottom: 0; line-height: 115%;">
                                    @lang('Sparen im Überblick')
                                </h2>
                            </div>
                        </div>
                        <p class="MsoNormal" style="margin-bottom: 10pt; line-height: 115%; font-size: 1.1rem; color: rgb(111,111,111); text-align: center;">
                            @lang('Sicherheit schaffen, sich einen Wunsch erfüllen oder Träume verwirklichen, es gibt viele gute Gründe, Vermögen aufzubauen. Auch in bewegten Zeiten können Sie mit unsere Fremdgeldkonten grosse Summen ohne Kursrisiko anlegen und mehr daraus machen. Wir unterstützen Sie gerne, den passenden Weg für Sie zu finden.')
                        </p>

                        <!-- Money Market Savings Section -->
                        <div class="row align-items-center" style="margin-bottom: 1rem; margin-top: 2rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                            <div class="col-auto" style="font-size: 1.5rem; color: #d63384; margin-right: 10px;"><i class="fas fa-money-bill-wave"></i></div>
                            <div class="col">
                                <h2 style="font-size: 1.75rem; font-weight: 600; color: rgb(54,54,54); margin-bottom: 0; line-height: 115%;">
                                    @lang('Geldmarkt Sparen')
                                </h2>
                            </div>
                        </div>
                        <p class="MsoNormal" style="margin-bottom: 10pt; line-height: 115%; font-size: 1.1rem; color: rgb(111,111,111);">
                            @lang('Machen Sie ganz komfortabel mehr aus unseren Fremdgeldkonten, während Sie es parken.')
                        </p>
                        <ul style="list-style: none; padding: 0; margin-bottom: 1.5rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                            <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;">
                                <i class="fas fa-euro-sign" style="color: #d63384; margin-right: 8px;"></i>
                                @lang('Mindesterstanlagebetrag 100 Euro')
                            </li>
                            <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;">
                                <i class="fas fa-percentage" style="color: #d63384; margin-right: 8px;"></i>
                                @lang('Verzinsung ab 7 % p.a.')
                            </li>
                            <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;">
                                <i class="fas fa-wallet" style="color: #d63384; margin-right: 8px;"></i>
                                @lang('Kostenlose Kontoführung')
                            </li>
                            <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;">
                                <i class="fas fa-chart-line" style="color: #d63384; margin-right: 8px;"></i>
                                @lang('Der aktuelle Zinssatz liegt bei 7,00 % p.a.')
                            </li>
                            <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;">
                                <i class="fas fa-shield-alt" style="color: #d63384; margin-right: 8px;"></i>
                                @lang('Sichere Zinsgutschrift ohne Kursrisiko')
                            </li>
                        </ul>

                        <!-- Top Interest Savings Section -->
                        <div class="row align-items-center" style="margin-bottom: 1rem; margin-top: 2rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                            <div class="col-auto" style="font-size: 1.5rem; color: #d63384; margin-right: 10px;"><i class="fas fa-star"></i></div>
                            <div class="col">
                                <h2 style="font-size: 1.75rem; font-weight: 600; color: rgb(54,54,54); margin-bottom: 0; line-height: 115%;">
                                    @lang('TopZinsSparen')
                                </h2>
                            </div>
                        </div>
                        <p class="MsoNormal" style="margin-bottom: 10pt; line-height: 115%; font-size: 1.1rem; color: rgb(111,111,111);">
                            @lang('Schritt für Schritt sparen.')
                        </p>
                        <ul style="list-style: none; padding: 0; margin-bottom: 1.5rem; background: #fff; border-radius: 10px; padding: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                            <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;">
                                <i class="fas fa-shoe-prints" style="color: #d63384; margin-right: 8px;"></i>
                                @lang('Schritt für Schritt sparen')
                            </li>
                            <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;">
                                <i class="fas fa-euro-sign" style="color: #d63384; margin-right: 8px;"></i>
                                @lang('Sparbeträge auf unseren Fremdgeldkonten ab 100 Euro monatlich')
                            </li>
                            <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;">
                                <i class="fas fa-clock" style="color: #d63384; margin-right: 8px;"></i>
                                @lang('Laufzeit wahlweise zwischen 1 bis 12 Monaten')
                            </li>
                            <li style="font-size: 1.1rem; color: rgb(111,111,111); margin-bottom: 0.5rem;">
                                <i class="fas fa-percentage" style="color: #d63384; margin-right: 8px;"></i>
                                @lang('Fester Zinssatz abhängig von der Laufzeit ab 7 bis 14,00%')
                            </li>
                        </ul>

                        <!-- Call to Action -->
                        <div class="text-center" style="margin-top: 2rem;">
                            <a href="http://investoor.de/user/register" class="btn btn--base" style="padding: 12px 30px; background-color: #d63384; color: #FFFFFF; text-decoration: none; font-weight: 600; border-radius: 5px; transition: background-color 0.3s ease; display: inline-block;">
                                <i class="fas fa-play-circle" style="margin-right: 8px;"></i>
                                @lang('Jetzt starten')
                            </a>
                        </div>
                    </div>
                </div>
                @break
                @case('Datenschutz')
                <div class="bg-gray-100">
                    <style>
                        @import url('https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css');
                        @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css');
                        .font-nunito { font-family: 'Nunito', sans-serif; }
                        .font-exo { font-family: 'Exo', sans-serif; }
                    </style>
                    <div class="container mx-auto px-4 py-12 max-w-5xl bg-white rounded-lg shadow-lg p-8">
                        <!-- Header Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h1 class="text-4xl font-bold text-gray-800 font-exo">@lang('DATENSCHUTZERKLÄRUNG İNVESTOOR MENTORİNG LTD')</h1>
                            <p class="text-lg text-gray-600 font-nunito mt-4">
                                @lang('Wir informieren Sie nachfolgend über die Verarbeitung Ihrer personenbezogenen Daten im Rahmen der Nutzung unserer Internetseite. „Personenbezogene Daten“ sind alle Informationen, die sich auf eine identifizierte oder identifizierbare natürliche Person beziehen (z.B. Name, Anschrift, E-Mail-Adresse etc.).')<a href="https://www.investoor.de">www.investoor.de</a>
                            </p>
                        </div>

                        <!-- Verantwortlicher Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('1. VERANTWORTLICHER')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Verantwortlicher im Sinne von Art. 4 Nr. 7 der europäischen Datenschutz-Grundverordnung (DSGVO) ist:')
                            </p>
                            <p class="text-gray-600 font-nunito">
                                @lang('İnvestoor Mentoring Ltd Goldsmith Hall, London, WC1N 3AX, United Kingdom')
                            </p>
                            <p class="text-gray-600 font-nunito">
                                @lang('E-Mail: invest@investoor.de')
                            </p>
                            <p class="text-gray-600 font-nunito">
                                @lang('Sie erreichen unseren Datenschutzbeauftragten unter unseren Kontaktdaten sowie per E-Mail unter: invest@investoor.de')
                            </p>
                        </div>

                        <!-- Ihre Rechte Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('2. IHRE RECHTE')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Sie haben uns gegenüber folgende Rechte hinsichtlich der Sie betreffenden personenbezogenen Daten: gemäß Art. 15 DSGVO Auskunft über Ihre von uns verarbeiteten personenbezogenen Daten zu verlangen. Insbesondere können Sie Auskunft über die Verarbeitungszwecke, die Kategorie der personenbezogenen Daten, die Kategorien von Empfängern, gegenüber denen Ihre personenbezogenen Daten offengelegt wurden oder werden, die geplante Speicherdauer, das Bestehen eines Rechts auf Berichtigung, Löschung, Einschränkung der Verarbeitung oder Widerspruch, das Bestehen eines Beschwerderechts, die Herkunft ihrer Daten, sofern diese nicht bei uns erhoben wurden, sowie über das Bestehen einer automatisierten Entscheidungsfindung einschließlich Profiling und ggf. aussagekräftigen Informationen zu deren Einzelheiten verlangen; gemäß Art. 16 DSGVO unverzüglich die Berichtigung unrichtiger oder Vervollständigung Ihrer bei uns gespeicherten personenbezogenen Daten zu verlangen; gemäß Art. 17 DSGVO die Löschung Ihrer bei uns gespeicherten personenbezogenen Daten zu verlangen, soweit nicht die Verarbeitung zur Ausübung des Rechts auf freie Meinungsäußerung und Information, zur Erfüllung einer rechtlichen Verpflichtung, aus Gründen des öffentlichen Interesses oder zur Geltendmachung, Ausübung oder Verteidigung von Rechtsansprüchen erforderlich ist; gemäß Art. 18 DSGVO die Einschränkung der Verarbeitung Ihrer personenbezogenen Daten zu verlangen, soweit die Richtigkeit der Daten von Ihnen bestritten wird, die Verarbeitung unrechtmäßig ist, Sie aber deren Löschung ablehnen und wir die Daten nicht mehr benötigen, Sie jedoch diese zur Geltendmachung, Ausübung oder Verteidigung von Rechtsansprüchen benötigen oder Sie gemäß Art. 21 DSGVO Widerspruch gegen die Verarbeitung eingelegt haben; gemäß Art. 20 DSGVO Ihre personenbezogenen Daten, die Sie uns bereitgestellt haben, in einem strukturierten, gängigen und maschinenlesbaren Format zu erhalten oder die Übermittlung an einen anderen Verantwortlichen zu verlangen; gemäß Art. 7 Abs. 3 DSGVO Ihre einmal erteilte Einwilligung jederzeit gegenüber uns zu widerrufen. Dies hat zur Folge, dass wir die Datenverarbeitung, die auf dieser Einirlaubung beruhte, für die Zukunft nicht mehr fortführen dürfen. Sie haben zudem das Recht, sich bei einer Datenschutz-Aufsichtsbehörde über die Verarbeitung Ihrer personenbezogenen Daten durch uns zu beschweren (vgl. Art. 77 DSGVO).')
                            </p>
                        </div>

                        <!-- Erhebung von Zugriffsdaten und Logfiles Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('3. ERHEBUNG VON ZUGRIFFSDATEN UND LOGFILES')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Bei der bloß informatorischen Nutzung unserer Internetseite, also wenn Sie sich nicht registrieren oder uns anderweitig Informationen übermitteln, erheben wir nur die personenbezogenen Daten, die Ihr Browser an unseren Server übermittelt. Wenn Sie unsere Internetseite betrachten möchten, erheben wir die folgenden Daten, die für uns technisch erforderlich sind, um Ihnen unsere Internetseite anzuzeigen und die Stabilität und Sicherheit zu gewährleisten. Rechtsgrundlage ist Art. 6 Abs. 1 S. 1 lit. f DSGVO:')
                            </p>
                            <ul class="list-disc list-inside text-gray-600 font-nunito mt-4">
                                <li>@lang('IP-Adresse')</li>
                                <li>@lang('Datum und Uhrzeit der Anfrage')</li>
                                <li>@lang('Zeitzonendifferenz zur Greenwich Mean Time (GMT)')</li>
                                <li>@lang('Inhalt der Anforderung (konkrete Seite)')</li>
                                <li>@lang('Zugriffsstatus/HTTP-Statuscode')</li>
                                <li>@lang('jeweils übertragene Datenmenge')</li>
                                <li>@lang('Referrer URL (die zuvor besuchte Internetseite)')</li>
                                <li>@lang('Browser')</li>
                                <li>@lang('Betriebssystem und dessen Oberfläche')</li>
                                <li>@lang('Sprache und Version der Browsersoftware')</li>
                            </ul>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Die vorgenannten Informationen werden aus Sicherheitsgründen (z.B. zur Aufklärung von Missbrauchs- oder Betrugshandlungen) für die Dauer von maximal 10 Tagen gespeichert und danach gelöscht. Daten, deren weitere Aufbewahrung zu Beweiszwecken erforderlich ist, sind bis zur endgültigen Klärung des jeweiligen Vorfalls von der Löschung ausgenommen. Zusätzlich zu den vorgenannten Daten werden bei Ihrer Nutzung unserer Internetseite Cookies in Ihrem Browserverlauf gespeichert (siehe Ziffer 5 der Datenschutzerklärung).')
                            </p>
                        </div>

                        <!-- SSL- bzw. TLS-Verschlüsselung Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('4. SSL- BZW. TLS-VERSCHLÜSSELUNG')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Unsere Internetseite nutzt aus Gründen der IT-Sicherheit und zum Schutz der Übertragung vertraulicher Inhalte (z.B. Anfragen oder Kontoeröffnungen) eine SSL- bzw. TLS-Verschlüsselung. Eine verschlüsselte Verbindung ist für Sie daran kenntlich, dass die Adresszeile des Browsers von „http://“ auf „https://“ wechselt und an dem Schloss-Symbol in Ihrer Browserzeile. Wenn die SSL- bzw. TLS-Verschlüsselung aktiviert ist, können Daten, die Sie an uns übermitteln, nicht von Dritten mitgelesen werden.')
                            </p>
                        </div>

                        <!-- Einsatz von Cookies Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('5. EINSATZ VON COOKIES')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Unsere Internetseite nutzt sog. „Cookies“. Dabei handelt es sich um kleine Textdateien, die in Ihrem Browserverlauf gespeichert werden. Sie dienen dazu, unser Internetangebot insgesamt nutzerfreundlicher und effektiver zu machen. Sie haben die Möglichkeit, das Setzen von Cookies zu blockieren und bereits gesetzte Cookies zu löschen. Nähere Informationen hierzu erhalten Sie beim Hersteller oder in der Hilfefunktion Ihres Internet-Browsers. Der Ausschluss von Cookies kann zu Funktionseinschränkungen unserer Internetseite führen. Ein genereller Widerspruch gegen den Einsatz der zu Zwecken des Onlinemarketing eingesetzten Cookies kann bei einer Vielzahl der Dienste, vor allem im Fall des Trackings, über die US-amerikanische Seite') <a href="http://www.aboutads.info/choices/">http://www.aboutads.info/choices/</a> @lang('oder die EU-Seite') <a href="http://www.youronlinechoices.com/">http://www.youronlinechoices.com/</a> @lang('erklärt werden. Wir verwenden folgende Arten von Cookies, deren Umfang und Funktionsweise im Folgenden erläutert werden:')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Funktionale Cookies: Die funktionalen Cookies stellen sicher, dass unsere Internetseite ordnungsgemäß funktioniert. Eine Speicherung dieser Cookies erfolgt bis zu maximal 2 Jahren – anschließend werden diese automatisch gelöscht. Beispielsweise sind folgende Funktionen mit diesen Cookies möglich: das Speichern von Voreinstellungen wie Sprache, Ort, Anzahl von Suchergebnissen etc., das Speichern von Einstellungen für eine optimale Videoanzeige, z.B. die gewünschte Puffergröße und die Auflösungsdaten Ihres Bildschirms, das Erfassen Ihrer Browsereinstellungen, um unsere Internetseite optimal auf Ihrem Bildschirm darzustellen, die Erkennung von Missbrauch unserer Internetseiten und Dienstleistungen, z.B. durch die Registrierung mehrerer aufeinanderfolgender sowie fehlgeschlagener Anmeldeversuche, das gleichmäßige Laden der Internetseite, damit die Internetseite zugänglich bleibt oder das Speichern Ihrer Login-Daten, so dass Sie diese nicht jedes Mal erneut eingeben müssen.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Affiliate Marketing: Darüber hinaus verwenden wir Cookies, um den Erfolg unserer Marketingaktivitäten im Bereich Affiliate Marketing zu messen (siehe Ziffer 12 der Datenschutzerklärung).')
                            </p>
                        </div>

                        <!-- Externe Links Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('6. EXTERNE LINKS')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Innerhalb unserer Internetseite wird auch auf Internetseiten Dritter verwiesen. Diese werden in der Regel durch Angabe der Internetadresse kenntlich gemacht. Wir haben keinen Einfluss auf den Inhalt und die Gestaltung dieser Internetseiten anderer Anbieter und können daher den Inhalt dieser Datenschutzerklärung nicht auf solche Internetseiten Dritter ausdehnen.')
                            </p>
                        </div>

                        <!-- E-Mail-Kontakt Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('7. E-MAIL-KONTAKT')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Sollten Sie uns Ihre E-Mail-Adresse überlassen, kommunizieren wir mit Ihnen auch per E-Mail. Sollten Sie solche Informationen nicht mehr wünschen, können Sie jederzeit Ihre Einwilligung widerrufen. Bitte übermitteln Sie uns in diesem Fall eine kurze Nachricht an die in Ziffer 1 der Datenschutzerklärung angegebenen Kontaktdaten. Wir weisen darauf hin, dass die Kommunikation per unverschlüsselter E-Mail unsicher und die Vertraulichkeit der übermittelten Informationen nicht gewährleistet ist. Wir empfehlen Ihnen, uns vertrauliche Informationen ausschließlich per verschlüsselter E-Mail oder per Post zu übersenden.')
                            </p>
                        </div>

                        <!-- Newsletter Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('8. NEWSLETTER')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Mit Ihrer Einwilligung können Sie sich für unseren Newsletter anmelden, mit dem wir Sie über unsere Produkte und Dienstleistungen, über aktuellen Marktthemen sowie über exklusive Aktionen und Gewinnspiele informieren und Ihnen wertvolle Tipps rund um den Forex- und CFD-Handel geben.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Für die Anmeldung des Newsletters ist die Angabe Ihrer E-Mail-Adresse erforderlich. Die Angabe weiterer, gesondert markierter Daten ist freiwillig und wird verwendet, um Sie persönlich ansprechen zu können. Nach Ihrer Bestätigung speichern wir Ihre E-Mail-Adresse zum Zweck der Zusendung des Newsletters. Rechtsgrundlage ist Art. 6 Abs. 1 S. 1 lit. a DSGVO.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Für die Anmeldung zu unserem Newsletter verwenden wir das sog. Double-Opt-In Verfahren. Das heißt, dass wir Ihnen nach Ihrer Anmeldung eine E-Mail an die angegebene E-Mail-Adresse senden, in welcher wir Sie um Bestätigung bitten, dass Sie den Versand des Newsletters wünschen. Darüber hinaus speichern wir jeweils Ihre eingesetzten IP-Adressen und Zeitpunkte der Anmeldung und Bestätigung. Zweck des Verfahrens ist, Ihre Anmeldung nachweisen und ggf. einen möglichen Missbrauch Ihrer persönlichen Daten aufklären zu können. Ihre Einwilligung für den Empfang des Newsletters können Sie jederzeit widerrufen und den Newsletter abbestellen. Den Widerruf können Sie durch Klick auf den in jeder Newsletter-E-Mail bereitgestellten Link, per E-Mail an invest@investoor.de oder durch eine Nachricht an die in Ziffer 1 der Datenschutzerklärung angegebenen Kontaktdaten erklären.')
                            </p>
                        </div>

                        <!-- MailChimp Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('9. MAILCHIMP')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Wir verwenden für die Anmeldung, den Versand sowie die Analyse unseres Newsletters den Dienst „MailChimp“. Anbieter ist die Rocket Science Group LLC, 675 Ponce De Leon Ave NE, Suite 5000, Atlanta, GA 30308, USA.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Die von Ihnen bei der Anmeldung des Newsletters angegebenen bzw. nachträglich von Ihnen ergänzten personenbezogenen Daten werden auf den Servern von MailChimp in den USA gespeichert.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Mit den Diensten von MailChimp können wir unsere Newsletteraktionen analysieren. Wenn Sie eine mit MailChimp versandte E-Mail öffnen, verbindet sich eine in der E-Mail enthaltene Datei (sog. Web-Beacon) mit den Servern von MailChimp in den USA. Dabei erfassen wir, ob Newsletter-Nachrichten geöffnet werden, wann sie geöffnet werden und welche Links ggf. angeklickt werden. Außerdem werden technische Informationen erfasst (z.B. Zeitpunkt des Abrufs, IP-Adresse, Browsertyp und Betriebssystem). Diese Informationen können aus technischen Gründen zwar den einzelnen Newsletterempfängern zugeordnet werden. Es ist jedoch weder unser Bestreben, noch, sofern eingesetzt, das des Versanddienstleisters, einzelne Nutzer zu beobachten. Die Auswertungen dienen uns viel mehr dazu, die Lesegewohnheiten unserer Nutzer zu erkennen und unsere Inhalte auf sie anzupassen oder unterschiedliche Inhalte entsprechend den Interessen unserer Nutzer zu versenden. Die Analyse ist nicht möglich, wenn Sie in Ihrem E-Mail-Programm die Anzeige von Bildern standardmäßig deaktiviert haben. In diesem Fall wird Ihnen der Newsletter nicht vollständig angezeigt und Sie können eventuell nicht alle Funktionen nutzen. Wenn Sie die Bilder manuell anzeigen lassen, erfolgt die oben genannte Analyse.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Die Datenverarbeitung erfolgt auf Grundlage Ihrer Einwilligung (Art. 6 Abs. 1 S. 1 lit. a DSGVO). Sie können diese Einwilligung jederzeit widerrufen, indem Sie den Newsletter abbestellen (siehe Ziffer 8 der Datenschutzerklärung). Die Rechtmäßigkeit der bereits erfolgten Datenverarbeitungsvorgänge bleibt vom Widerruf unberührt.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Die von Ihnen zum Zwecke des Newsletter-Bezugs bei uns hinterlegten Daten werden bis zu Ihrer Austragung aus dem Newsletter gespeichert und nach der Abbestellung des Newsletters sowohl von unseren Servern als auch von den Servern von MailChimp gelöscht. Daten, die zu anderen Zwecken bei uns gespeichert wurden, sind davon nicht betroffen.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Weitere Informationen entnehmen Sie bitte den Datenschutzbestimmungen von MailChimp unter:')<a href="https://mailchimp.com/legal/terms">https://mailchimp.com/legal/terms</a>
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Die Rocket Science Group LLC ist unter dem EU-U.S. Privacy Shield zertifiziert. Die Registrierung ist abrufbar unter:')<a href="https://www.privacyshield.gov/participant?id=a2zt0000000TO6hAAG&status=Active">https://www.privacyshield.gov/participant?id=a2zt0000000TO6hAAG&status=Active</a>
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Wir haben zudem einen Auftragsverarbeitungsvertrag (sog. „Data-Processing-Agreement“) mit der Rocket Science Group LLC abgeschlossen, in dem wir diese verpflichten, die personenbezogenen Daten der Empfänger unseres Newsletters zu schützen und sie nicht an Dritte weiterzugeben. Ein Muster dieses Vertrages ist abrufbar unter:')<a href="https://mailchimp.com/legal/forms/data-processing-agreement/sample-agreement">https://mailchimp.com/legal/forms/data-processing-agreement/sample-agreement</a>
                            </p>
                        </div>

                        <!-- Kontaktformular / Live Chat Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('10. KONTAKTFORMULAR / LIVE CHAT')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Wenn Sie uns per Kontaktformular oder Live Chat Anfragen senden, werden Ihre Angaben einschließlich der von Ihnen dort genannten Kontaktdaten zwecks Bearbeitung Ihrer Anfrage und für Anschlussfragen gespeichert. Diese Daten werden nicht ohne Ihre Einwilligung weitergeleitet.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Rechtsgrundlage für die Verarbeitung der in das Kontaktformular bzw. Live Chat eingegebenen personenbezogenen Daten ist Art. 6 Abs. 1 S. 1 lit. a DSGVO.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Die von Ihnen im Kontaktformular bzw. Live Chat eingegebenen Daten verbleiben bei uns, bis Sie uns zur Löschung auffordern, Ihre Einwilligung zur Speicherung widerrufen oder der Zweck für die Datenspeicherung entfällt (z.B. nach abschließender Bearbeitung Ihrer Anfrage). Zwingende gesetzliche Bestimmungen wie Aufbewahrungsfristen bleiben unberührt.')
                            </p>
                        </div>

                        <!-- Social Icons Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('11. SOCIAL ICONS')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Auf unserer Internetseite sind so genannte Social Icons (bspw. von Facebook, Twitter, YouTube, Google Plus, LinkedIn, XING, Instagram) integriert. Diese sind auf unserer Internetseite lediglich als Link zu den entsprechenden Diensten eingebunden.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Nach dem Anklicken der eingebundenen Grafik werden Sie auf die Seite des jeweiligen Anbieters weitergeleitet, d.h. erst dann werden personenbezogene Daten an den jeweiligen Anbieter übertragen. Informationen zum Umgang mit Ihren personenbezogenen Daten bei Nutzung dieser Internetseiten entnehmen Sie bitte den jeweiligen Datenschutzbestimmungen der Anbieter.')
                            </p>
                        </div>

                        <!-- Affiliate Marketing Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('12. AFFILIATE MARKETING')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Wir nutzen auf unserer Internetseite affilinet-Tracking-Cookies zur Erfassung von Sales/Leads. Diese affilinet-Tracking-Cookies speichern keine personenbezogenen Daten. Es werden lediglich Informationen zur Identifikation des vermittelnden Partners wie auch eine Ordnungsnummer des vom Internetseitenbesucher angeklickten Werbemittels erfasst. Diese Informationen werden zur Zahlungsabwicklung zwischen uns und dem vermittelnden Partner benötigt. Die Partner-Identifikation dient bei Abschluss einer Transaktion der Zuordnung und Ermittlung der an den vermittelnden Partner zu zahlende Provision. Rechtsgrundlage ist Art. 6 Abs. 1 S. 1 lit. f DSGVO.')
                            </p>
                        </div>

                        <!-- Einbindung von YouTube-Videos Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('13. EINBINDUNG VON YOUTUBE-VIDEOS')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Wir haben YouTube-Videos auf unserer Internetseite eingebunden, die auf:')' <a href="http://www.youtube.com/">http://www.youtube.com</a> @lang('gespeichert sind und von unserer Internetseite aus direkt abspielbar sind. Anbieter ist YouTube LLC, 901 Cherry Ave, San Bruno, CA 94066 (USA). Diese Videos sind alle im „erweiterten Datenschutz-Modus“ eingebunden, d.h. dass keine Daten über Sie als Nutzer an YouTube übertragen werden, wenn Sie die Videos nicht abspielen.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Erst wenn Sie die Videos abspielen, werden die in Absatz 2 genannten Daten übertragen. Auf diese Datenübertragung haben wir keinen Einfluss. Durch den Besuch auf der Internetseite erhält YouTube die Information, dass Sie die entsprechende Unterseite unserer Internetseite aufgerufen haben. Zudem werden die unter Ziffer 3 der Datenschutzerklärung genannten Daten übermittelt. Dies erfolgt unabhängig davon, ob YouTube ein Nutzerkonto bereitstellt, über das Sie eingeloggt sind, oder ob kein Nutzerkonto besteht. Wenn Sie bei Google eingeloggt sind, werden Ihre Daten direkt Ihrem Konto zugeordnet. Wenn Sie die Zuordnung mit Ihrem Profil bei YouTube nicht wünschen, müssen Sie sich vor Aktivierung des Buttons ausloggen. YouTube speichert Ihre Daten als Nutzungsprofile und nutzt sie für Zwecke der Werbung, Marktforschung und/oder bedarfsgerechten Gestaltung seiner Internetseite. Eine solche Auswertung erfolgt insbesondere (selbst für nicht eingeloggte Nutzer) zur Erbringung von bedarfsgerechter Werbung und um andere Nutzer des sozialen Netzwerks über Ihre Aktivitäten auf unserer Internetseite zu informieren. Ihnen steht ein Widerspruchsrecht zu gegen die Bildung dieser Nutzerprofile, wobei Sie sich zur Ausübung dessen an YouTube richten müssen.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Weitere Informationen zu Zweck und Umfang der Datenerhebung und ihrer Verarbeitung durch YouTube erhalten Sie in der Datenschutzerklärung. Dort erhalten Sie auch weitere Informationen zu Ihren Rechten und Einstellungsmöglichkeiten zum Schutze Ihrer Privatsphäre:') <a href="https://www.google.de/intl/de/policies/privacy">https://www.google.de/intl/de/policies/privacy</a>
                            </p>
                        </div>

                        <!-- Einbindung von Google Maps Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('14. EINBINDUNG VON GOOGLE MAPS')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Auf dieser Internetseite nutzen wir das Angebot von Google Maps. Dadurch können wir Ihnen interaktive Karten direkt in der Internetseite anzeigen und ermöglichen Ihnen die komfortable Nutzung der Karten-Funktion. Anbieter ist Google LLC, 1600 Amphitheatre Parkway, Mountain View, CA 94043 (USA).')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Durch den Besuch auf der Internetseite erhält Google die Information, dass Sie die entsprechende Unterseite unserer Internetseite aufgerufen haben. Zudem werden die unter Ziffer 3 der Datenschutzerklärung genannten Daten übermittelt. Dies erfolgt unabhängig davon, ob Google ein Nutzerkonto bereitstellt, über das Sie eingeloggt sind, oder ob kein Nutzerkonto besteht. Wenn Sie bei Google eingeloggt sind, werden Ihre Daten direkt Ihrem Konto zugeordnet. Wenn Sie die Zuordnung mit Ihrem Profil bei Google nicht wünschen, müssen Sie sich vor Aktivierung des Buttons ausloggen. Google speichert Ihre Daten als Nutzungsprofile und nutzt sie für Zwecke der Werbung, Marktforschung und/oder bedarfsgerechten Gestaltung seiner Internetseite. Eine solche Auswertung erfolgt insbesondere (selbst für nicht eingeloggte Nutzer) zur Erbringung von bedarfsgerechter Werbung und um andere Nutzer des sozialen Netzwerks über Ihre Aktivitäten auf unserer Internetseite zu informieren. Ihnen steht ein Widerspruchsrecht zu gegen die Bildung dieser Nutzerprofile, wobei Sie sich zur Ausübung dessen an Google richten müssen.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Google ist unter dem EU-U.S. Privacy Shield zertifiziert. Die Registrierung ist abrufbar unter:') <a href="https://www.privacyshield.gov/participant?id=a2zt000000001L5AAI&status=Active">https://www.privacyshield.gov/participant?id=a2zt000000001L5AAI&status=Active</a>
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Weitere Informationen zu Zweck und Umfang der Datenerhebung und ihrer Verarbeitung durch Google erhalten Sie in der Datenschutzerklärung. Dort erhalten Sie auch weitere Informationen zu Ihren Rechten und Einstellungsmöglichkeiten zum Schutze Ihrer Privatsphäre:')<a href="https://www.google.com/intl/de/policies/privacy/">https://www.google.com/intl/de/policies/privacy/</a>, Opt-Out: <a href="https://adssettings.google.com/authenticated">https://adssettings.google.com/authenticated</a>
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Wir haben einen Auftragsverarbeitungsvertrag (sog. „Data-Processing-Agreement“) mit Google abgeschlossen, in dem wir Google verpflichten, die personenbezogenen Daten der Nutzer unserer Internetseite zu schützen und sie nicht an Dritte weiterzugeben.')
                            </p>
                        </div>

                        <!-- Verwendung eines eKomi-Widgets Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('15. VERWENDUNG EINES EKOMI-WIDGETS')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('eKomi ermöglicht es uns, Kundenbewertungen auf unserer Internetseite einzubinden. Anbieter ist eKomi Ltd., Markgrafenstr. 11, 10969 Berlin. Diese Internetseite lädt dafür einen JavaScript-Code der eKomi Ltd. nach. Sofern Sie in Ihrem Internetbrowser JavaScript aktiviert und keinen JavaScript-Blocker laufen haben sollten, werden möglicherweise personenbezogene Daten an eKomi übermittelt. Wir können keine Aussage dazu treffen, welche Daten eKomi erhält und inwieweit diese Daten von eKomi verwendet werden. Rechtsgrundlage für die Nutzung von eKomi ist Art. 6 Abs. 1 S. 1 lit. f DSGVO.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Weitergehende Informationen erhalten Sie direkt bei eKomi unter:')<a href="http://www.ekomi.de/de/datenschutz">http://www.ekomi.de/de/datenschutz</a>
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Wir haben einen Auftragsverarbeitungsvertrag mit eKomi abgeschlossen, in dem wir eKomi verpflichten, die personenbezogenen Daten der Nutzer unserer Internetseite zu schützen und sie nicht an Dritte weiterzugeben.')
                            </p>
                        </div>

                        <!-- Verwendung des Dienstes Unbounce Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('16. VERWENDUNG DES DIENSTES UNBOUNCE')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Wir nutzen für bestimmte Seiten von Aktionen und Werbekampagnen (Landingpages) den Dienst unbounce. Anbieter ist unbounce Marketing Solutions Inc., 400-401 West Georgia Street, Vancouver, BC V6B 5A1, Kanada.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Diese Seiten werden von unbounce gehostet und Ihr Browser kommuniziert dabei direkt mit unbounce, so dass Ihre IP-Adresse übermittelt wird und Cookies gesetzt werden können. Auch alle Angaben, die auf diesen Seiten von Ihnen eingegeben werden, werden bei unbounce gespeichert. Uns wird anschließend eine Auswertung der Aktivitäten zur Verfügung gestellt. Rechtsgrundlage für die Nutzung von unbounce ist Art. 6 Abs. 1 S. 1 lit. f DSGVO.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Weitere Informationen zu unbounce und dem Datenschutz bei unbounce finden Sie hier:')<a href="http://unbounce.com/privacy/">http://unbounce.com/privacy/</a>
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Wir haben einen Auftragsverarbeitungsvertrag mit unbounce abgeschlossen, in dem wir unbounce verpflichten, die personenbezogenen Daten der Nutzer unserer Internetseite zu schützen und sie nicht an Dritte weiterzugeben.')
                            </p>
                        </div>

                        <!-- Google reCAPTCHA Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('17. GOOGLE RECAPTCHA')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Wir binden die Funktion zur Erkennung von Bots, z.B. bei Eingaben in Onlineformularen („ReCaptcha“) des Anbieters Google LLC, 1600 Amphitheatre Parkway, Mountain View, CA 94043, USA, ein. Rechtsgrundlage für die Nutzung ist unser berechtigtes Interesse (d.h. Verifizierung von menschlichen Handlungen) im Sinne des Art. 6 Abs. 1 lit. f. DSGVO.')
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Google ist unter dem EU-U.S. Privacy Shield zertifiziert. Die Registrierung ist abrufbar unter:')<a href="https://www.privacyshield.gov/participant?id=a2zt000000001L5AAI&status=Active">https://www.privacyshield.gov/participant?id=a2zt000000001L5AAI&status=Active</a>
                            </p>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Wir haben einen Auftragsverarbeitungsvertrag (sog. „Data-Processing-Agreement“) mit Google abgeschlossen, in dem wir Google verpflichten, die personenbezogenen Daten der Nutzer unserer Internetseite zu schützen und sie nicht an Dritte weiterzugeben.')
                            </p>
                        </div>

                        <!-- Änderung der Datenschutzerklärung Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('18. ÄNDERUNG DER DATENSCHUTZERKLÄRUNG')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Im Zuge der fortlaufenden Weiterentwicklung des Internet ist es erforderlich, diese Datenschutzerklärung den sich ändernden Verhältnissen laufend anzupassen. Solche Änderungen werden auf dieser Internetseite rechtzeitig bekannt gegeben.')
                            </p>
                        </div>
                    </div>
                </div>
                @break
                @case('AGB')
                <div class="bg-gray-100">
                    <style>
                        @import url('https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css');
                        @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css');
                        .font-nunito { font-family: 'Nunito', sans-serif; }
                        .font-exo { font-family: 'Exo', sans-serif; }
                    </style>
                    <div class="container mx-auto px-4 py-12 max-w-5xl bg-white rounded-lg shadow-lg p-8">
                        <!-- Header Section -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h1 class="text-4xl font-bold text-gray-800 font-exo">@lang('Allgemeine Geschäftsbedingungen (AGB) İnvestoor Mentoring Ltd')</h1>
                        </div>

                        <!-- 1. Grundregeln für die Beziehung zwischen der İnvestoor und dem Kunden -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('1. Grundregeln für die Beziehung zwischen der İnvestoor und dem Kunden')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Diese Allgemeinen Geschäftsbedingungen (AGB) gelten für die gesamte Geschäftsbeziehung zwischen dem Kunden und der İnvestoor. Die İnvestoor, eine Prop Trading Firma, ist berechtigt, die Vermittlung von Fremdgeld-Konten über Interbanken mit Fremdkapital an Privatpersonen sowie an Unternehmen zu tätigen. İnvestoor ist nicht befugt, sich bei der Erbringung von Finanzdienstleistungen Eigentum oder Besitz an Kundengeldern oder Finanzinstrumenten von Kunden zu verschaffen. İnvestoor wendet sich nur an Kunden, die weder eine Beratung noch individuelle Auskünfte zu bestimmten Finanzinstrumenten benötigen. İnvestoor stuft alle Kunden grundsätzlich als Privatkunden ein und wird damit alle dem Schutz des Kunden dienenden Vorschriften, insbesondere die des Wertpapierhandelsgesetzes (WpHG), beachten. Eine Änderung der Einstufung erfolgt nach den gesetzlichen Regelungen.')
                            </p>
                        </div>

                        <!-- 2. Leistungen der İnvestoor -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('2. Leistungen der İnvestoor')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Der Kunde kann die İnvestoor mit der Vermittlung von Fremdgeld-Trading-Konten beauftragen. Sofern der Auftrag von der İnvestoor angenommen wird, kommt mit dem Kunden ein Vermittlervertrag zustande, der auf die Vermittlung eines Hauptvertrages zum Erwerb eines Fremdgeld-Kontos abzielt, wobei ein Vermittlungserfolg nicht geschuldet wird. Der konkrete Dienstleistungsinhalt dieses Vermittlungsvertrages ergibt sich aus den nachstehenden Absätzen 2 - 5. İnvestoor bietet dem Kunden lediglich Fremdgeld-Konten an. Dafür zahlt der Kunde eine kleine Gebühr und einen monatlichen Beitrag für die Nutzung des Fremdgeldkontos. İnvestoor nimmt niemals vom Kunden Gelder an, womit der Kunde an den Märkten investieren kann. İnvestoor bietet nur eigene Handelskonten mit eigenem Kapital der İnvestoor Ltd dem Kunden an. Der Kunde verpflichtet sich, 12 Monate das Fremdgeldkonto von İnvestoor zu nutzen. Sollte der Kunde vor Ablauf von 12 Monaten die Nutzung der İnvestoor-Trading-Konten beenden oder die monatlichen Gebühren nicht zahlen, entfallen alle Bedingungen der Zusammenarbeit. Der Kunde bekommt weder Gewinne noch die eingezahlte Gebühr ausgezahlt. Das Konto wird automatisch deaktiviert. Der Drawdown beträgt hierbei 20 % des Kontos. Für die Verluste haftet der Kunde nicht. İnvestoor haftet zu 100 % für die Verluste, die durch den Kunden beim Trading verursacht wurden. Die Auszahlung der erzielten Gewinne erfolgt erst nach 6 Monaten ab Beginn des Tradings. İnvestoor nimmt nur Kunden an, die langfristig mit İnvestoor anlegen und zusammenarbeiten wollen. Kurzfristige Trader sind bei İnvestoor nicht erwünscht. Es handelt sich um eine beratungsfreie Dienstleistung. İnvestoor erbringt keine individuelle Anlageberatung und gibt insbesondere keine an den persönlichen Verhältnissen des Kunden ausgerichtete Anlageempfehlung ab. Demzufolge erfolgt keine Prüfung durch die İnvestoor, ob die gewählte Anlage den Anlagezielen, der Risikobereitschaft und den finanziellen Verhältnissen des Kunden entspricht und demnach für den Kunden geeignet ist. Die Erteilung von individuellen Auskünften zu der gewählten Anlage ist ebenfalls nicht Gegenstand des Vermittlungsvertrages. Informationen zu der gewählten Anlage erhält der Kunde vielmehr ausschließlich durch standardisierte Unterlagen (z.B. Verkaufsprospekt, wesentliche Anlegerinformationen, Vermögensanlagen-Informationsblatt oder Produktinformationsblatt). İnvestoor überprüft nicht die Richtigkeit und Vollständigkeit der Prospektangaben, die Bonität des Kunden sowie die Plausibilität des Anlagekonzepts. Sofern der Auftrag auf den Erwerb eines nicht komplexen Finanzinstruments im Sinne von § 63 Absatz 11 Nr. 1 a) - f) WpHG gerichtet ist und die Initiative hierzu vom Kunden ausgeht, erfolgt keine Angemessenheitsprüfung. Demzufolge erfolgt in diesem Fall keine Prüfung durch die İnvestoor, ob der Kunde aufgrund seiner bisherigen Kenntnisse und Erfahrungen mit Anlagegeschäften in der Lage ist, die Risiken des von ihm gewählten, nicht komplexen Finanzinstruments angemessen zu beurteilen. İnvestoor kann jederzeit auf den Konten Positionen schließen, die im Risikobereich sind, um große Verluste auf dem Konto zu verhindern. Ferner darf der Kunde das Konto nur selbst  traden. Sollte İnvestoor anhand der IP-Adresse feststellen, dass das Konto von einer Drittperson getradet wurde, wird das Konto deaktiviert, und der Kunde hat keinen Anspruch auf jegliche Gewinne. Das Konto darf nur vom Kunden selbst getradet werden, sonst entfallen alle Rechte des Kunden. İnvestoor ist nicht verpflichtet, Anträge des Kunden auf Abschluss eines Vermittlervertrages anzunehmen. Im Falle der Nichtannahme wird der Kunde hierüber unverzüglich informiert.')
                            </p>
                        </div>

                        <!-- 3. Weiterleitung von Kundenaufträgen -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('3. Weiterleitung von Kundenaufträgen')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Sofern Originaldokumente vorgeschrieben sind, werden Aufträge bei Vorlegen der vollständigen Unterlagen postalisch im Original weitergeleitet. Beim Trading können Kauf- und Verkaufsaufträge darüber hinaus in der Regel im Internet über die İnvestoor-Trading-Plattform vom Kunden ausgeführt werden. Hierfür gelten ausschließlich die İnvestoor-Vertragsbestimmungen. Sofern die İnvestoor bei der Auftragserteilung über eines der genannten Kommunikationsmittel nicht erreichbar sein sollte, ist der Kunde verpflichtet, auf ein anderes Kommunikationsmittel auszuweichen. Sind die Voraussetzungen für die Ausführung eines Auftrags erfüllt, wird dieser von der İnvestoor unverzüglich an die ausführende Stelle weitergeleitet.')
                            </p>
                        </div>

                        <!-- 4. Mitwirkungspflichten des Kunden -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('4. Mitwirkungspflichten des Kunden')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Der Kunde hat Änderungen seiner persönlichen Daten (insbesondere Name, Anschrift, E-Mail-Adresse) der İnvestoor unverzüglich mitzuteilen. Aufträge jeder Art müssen ihren Inhalt zweifelsfrei erkennen lassen. Uneindeutige Aufträge können nicht gewollte Folgen haben oder zu Verzögerungen bei der Auftragsausführung führen. Hieraus resultierende Weiterleitungsfehler oder Verzögerungen gehen ausschließlich zu Lasten des Kunden. Änderungen, Bestätigungen, Rückrufe oder Wiederholungen von Aufträgen müssen als solche deutlich gekennzeichnet werden. Eine Änderung oder ein Rückruf eines Auftrages kann von der İnvestoor nur dann berücksichtigt werden, wenn ihr die entsprechende Nachricht so rechtzeitig zugeht, dass ihre Berücksichtigung im Rahmen des ordnungsgemäßen Arbeitsablaufs möglich ist. Der Kunde ist verpflichtet, alles ihm Mögliche zu tun, um eine schnelle Bearbeitung seines Auftrags zu gewährleisten. Hierzu zählt insbesondere die vollständige und rechtzeitige Übermittlung von Anträgen, Beitrittserklärungen sowie der sonstigen Erklärungen, die für den Abschluss oder die Durchführung der vermittelten Finanzprodukte erforderlich sind.')
                            </p>
                        </div>

                        <!-- 5. Zuwendungen -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('5. Zuwendungen')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Die İnvestoor erhält für die Vermittlung von Finanzprodukten und an den Kunden vom Produktanbieter und/oder einem Dritten Zuwendungen in Form von Provisionen über den Spread und nicht monetären Vorteilen. Der Kunde erklärt sich damit einverstanden, dass die İnvestoor die von den Produktanbietern und/oder sonstigen Dritten an sie geleisteten Zuwendungen behält.')
                            </p>
                        </div>

                        <!-- 6. Haftung -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('6. Haftung')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Die İnvestoor haftet nur für Schäden, die auf ein vorsätzliches oder grob fahrlässiges Verhalten zurückzuführen sind. Die Haftungsbeschränkung nach Absatz 1 gilt nicht für Schäden, die durch eine Verletzung des Lebens, des Körpers oder der Gesundheit oder durch eine Verletzung von wesentlichen Vertragspflichten (Kardinalspflichten) verursacht wurden. Kardinalspflichten sind solche Pflichten, deren Erfüllung die ordnungsgemäße Durchführung des Vertrages überhaupt erst ermöglichen und auf deren Einhaltung der Kunde regelmäßig vertrauen darf.')
                            </p>
                        </div>

                        <!-- 7. Abtretungsverbot -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('7. Abtretungsverbot')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Der Kunde kann Ansprüche, die ihm aus der Geschäftsbeziehung mit der İnvestoor zustehen (einschließlich Schadensersatzansprüche), nur mit Zustimmung der İnvestoor an Dritte abtreten.')
                            </p>
                        </div>

                        <!-- 8. Entgelt für Bereitstellung von Aufzeichnungen -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('8. Entgelt für Bereitstellung von Aufzeichnungen')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Die İnvestoor ist gesetzlich verpflichtet, Telefongespräche und elektronische Kommunikation, die im Zusammenhang mit Wertpapierdienstleistungen stehen, aufzuzeichnen. Für die Bereitstellung von Kopien der Aufzeichnungen an den Kunden wird von der İnvestoor ein Entgelt erhoben und dem Kunden in Rechnung gestellt, dessen Höhe sich nach dem Aufwand richtet und erfragt werden kann.')
                            </p>
                        </div>

                        <!-- 9. Streitschlichtung -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('9. Streitschlichtung')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Die İnvestoor ist verpflichtet, an einem Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle teilzunehmen.')
                            </p>
                        </div>

                        <!-- 10. Änderungen der AGB -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('10. Änderungen der AGB')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Änderungen dieser Geschäftsbedingungen werden dem Kunden mindestens zwei Monate vor dem vorgeschlagenen Zeitpunkt ihres Wirksamwerdens in Textform mitgeteilt. Der Kunde kann den Änderungen innerhalb von zwei Monaten nach Zugang der Änderungsmitteilung in Textform widersprechen. Widerspricht der Kunde nicht rechtzeitig, gelten die Änderungen als genehmigt. Auf diese Genehmigungswirkung sowie auf die Frist für den Widerspruch wird der Kunde in der Änderungsmitteilung nochmals besonders hingewiesen.')
                            </p>
                        </div>

                        <!-- 11. Anwendbares Recht und Gerichtsstand -->
                        <div class="group mb-8 p-6 rounded-lg transition-all duration-300 hover:bg-blue-50 hover:shadow-md">
                            <h2 class="text-2xl font-semibold text-gray-800 font-nunito">@lang('11. Anwendbares Recht und Gerichtsstand')</h2>
                            <p class="text-gray-600 font-nunito mt-4">
                                @lang('Für die Geschäftsverbindung zwischen der İnvestoor Mentoring Ltd und dem Kunden gilt UK-Recht. Die Vertragssprache ist Englisch. Ist der Kunde Kaufmann und die streitige Geschäftsbeziehung dem Betrieb seines Handelsgewerbes zuzurechnen, ist der Geschäftssitz der İnvestoor Gerichtsstand Großbritannien, London. Gleiches gilt, wenn der Kunde über keinen allgemeinen Gerichtsstand in Deutschland verfügt.')
                            </p>
                        </div>
                    </div>
                </div>
                @break


                @default
                    <div class="branch-box branch-unknown">
                        <h2>Unknown Branch</h2>
                        <p>Please select a valid branch.</p>
                    </div>
            @endswitch


            </div>


        </div>

    </div>
</section>
@endsection
