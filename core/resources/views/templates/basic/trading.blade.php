@extends($activeTemplate.'layouts.frontend')
@section('content')
    @php
        $faqTitle = getContent('trading', true);
        $faqs = getContent('trading');
    @endphp



<div class="container" style="font-family: Arial, sans-serif; width: 100%; max-width: 1500px; margin: 0 auto; padding: 30px; background-color: #f9f9f9; border-radius: 12px; box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);">

    <!-- Title Section -->
    <div style="text-align: center; margin-bottom: 40px;">
        <img src="https://img.icons8.com/fluency/64/000000/bullish.png" alt="Trading Icon" style="width: 64px; height: 64px; vertical-align: middle; margin-right: 12px;">
        <h1 style="display: inline-block; font-size: 50px; color: #2c3e50; font-weight: bold; margin: 0;">@lang('Orderbuch und Charting Module die profitabel funktionieren')</h1>
    </div>

    <!-- Introduction Section -->
    <div style="background-color: #ffffff; padding: 25px; border-radius: 10px; margin-bottom: 25px; box-shadow: 0 3px 6px rgba(0, 0, 0, 0.05); width: 100%; box-sizing: border-box;">
        <p style="font-size: 18px; color: #34495e; margin: 0 0 12px;">@lang('Hier bei İnvestoor bekommst du volle Unterstützung, wie du als Retail-Trader trotz Nachteilen gegenüber HFT-Firmen an der CME (z. B. bei ES, NQ, YM) klug agieren kannst:')</p>
    </div>

    <!-- HFT Firms Section -->
    <div style="text-align: center; margin-bottom: 40px;">
        <img src="https://img.icons8.com/fluency/64/000000/bank-building.png" alt="Firms Icon" style="width: 64px; height: 64px; vertical-align: middle; margin-right: 12px;">
        <h2 style="display: inline-block; font-size: 26px; color: #2c3e50; font-weight: bold; margin: 0;">@lang('Hochfrequenzhandel an der CME')</h2>
    </div>
    <div style="background-color: #ffffff; padding: 25px; border-radius: 10px; margin-bottom: 25px; box-shadow: 0 3px 6px rgba(0, 0, 0, 0.05); width: 100%; box-sizing: border-box;">
        <p style="font-size: 18px; color: #34495e; margin: 0 0 12px;">@lang('Im Hochfrequenzhandel (HFT) und algorithmischen Futures-Handel an der CME (Chicago Mercantile Exchange) sind einige der weltweit führenden Handelsfirmen aktiv, insbesondere im sekundenschnellen Orderbuch-Trading.')</p>
        <p style="font-size: 18px; color: #34495e; margin: 0 0 12px;">@lang('Diese Firmen verwenden hochentwickelte Algorithmen und Infrastruktur für ultraschnellen Zugriff auf Märkte wie z. B. den E-mini S&P 500, Dow (YM) oder Rohstoffe.')</p>
        <p style="font-size: 18px; color: #34495e; margin: 0 0 12px;">@lang('Bekannte Firmen mit Algorithmen im Future-Trading an der CME:')</p>
        <ol style="font-size: 18px; color: #34495e; margin: 0 0 12px; padding-left: 25px;">
            <li>@lang('Citadel Securities')</li>
            <li>@lang('Jump Trading')</li>
            <li>@lang('DRW')</li>
            <li>@lang('Virtu Financial')</li>
            <li>@lang('Jane Street')</li>
            <li>@lang('Tower Research Capital')</li>
            <li>@lang('IMC Trading')</li>
            <li>@lang('Hudson River Trading (HRT)')</li>
            <li>@lang('Flow Traders')</li>
            <li>@lang('XR Trading')</li>
        </ol>
        <p style="font-size: 18px; color: #34495e; margin: 0 0 12px;">@lang('Diese Firmen betreiben oft colocated Server direkt bei der CME, um möglichst geringe Latenz zu erreichen.')</p>
        <p style="font-size: 18px; color: #34495e; margin: 0 0 12px;">@lang('Der Handel erfolgt im Millisekunden- oder Mikrosekundenbereich, insbesondere bei Index-Futures wie ES, NQ, YM, CL, ZB etc.')</p>
    </div>

    <!-- Tools and DOM Analysis Section -->
    <div style="text-align: center; margin-bottom: 40px;">
        <img src="https://img.icons8.com/fluency/64/000000/line-chart.png" alt="Tools Icon" style="width: 64px; height: 64px; vertical-align: middle; margin-right: 12px;">
        <h2 style="display: inline-block; font-size: 26px; color: #2c3e50; font-weight: bold; margin: 0;">@lang('Werkzeuge und DOM-Analyse')</h2>
    </div>
    <div style="background-color: #ffffff; padding: 25px; border-radius: 10px; margin-bottom: 25px; box-shadow: 0 3px 6px rgba(0, 0, 0, 0.05); width: 100%; box-sizing: border-box;">
        <ul style="font-size: 18px; color: #34495e; margin: 0 0 12px; padding-left: 25px;">
            <li>@lang('Wenn du DOM (Depth of Market) oder Footprint-Charts nutzt, erkennst du:')</li>
            <li>@lang('Wo Liquidity fake ist.')</li>
            <li>@lang('Wo echtes Volumen akzeptiert wird (z. B. Icebergs, Absorption).')</li>
            <li>@lang('Tools: Sierra Chart, Bookmap, Jigsaw')</li>
        </ul>
    </div>

    <!-- HFT Strategies and Advantages Section -->
    <div style="text-align: center; margin-bottom: 40px;">
        <img src="https://img.icons8.com/fluency/64/000000/lightning-bolt.png" alt="HFT Speed Icon" style="width: 64px; height: 64px; vertical-align: middle; margin-right: 12px;">
        <h2 style="display: inline-block; font-size: 26px; color: #2c3e50; font-weight: bold; margin: 0;">@lang('HFT-Technologien und Strategien')</h2>
    </div>
    <div style="background-color: #ffffff; padding: 25px; border-radius: 10px; margin-bottom: 25px; box-shadow: 0 3px 6px rgba(0, 0, 0, 0.05); width: 100%; box-sizing: border-box;">
        <ol style="font-size: 18px; color: #34495e; margin: 0 0 12px; padding-left: 25px;">
            <li style="margin-bottom: 12px;">@lang('Colocation (Server direkt an der Börse):')
                <ul style="padding-left: 20px;">
                    <li>@lang('Firmen wie Citadel oder DRW mieten physisch Platz in Rechenzentren der CME, um ihre Server direkt neben den Matching-Engines zu platzieren.')</li>
                    <li>@lang('Vorteil: Minimale Latenzzeit (Verzögerung), oft unter 1 Millisekunde.')</li>
                </ul>
            </li>
            <li style="margin-bottom: 12px;">@lang('Orderbuch-Analyse in Echtzeit:')
                <ul style="padding-left: 20px;">
                    <li>@lang('Algorithmen beobachten jede Bewegung im Limit-Order-Buch:')</li>
                    <ul style="padding-left: 20px;">
                        <li>@lang('Wo stehen große Volumen?')</li>
                        <li>@lang('Wo ziehen Orders plötzlich zurück?')</li>
                        <li>@lang('Wie verändert sich die Tiefe des Buches?')</li>
                    </ul>
                </ul>
            </li>
            <li style="margin-bottom: 12px;">@lang('Strategien:')
                <ul style="padding-left: 20px;">
                    <li>@lang('Market Making: Tausende Orders pro Sekunde werden auf beiden Seiten des Orderbuchs platziert und schnell angepasst.')</li>
                    <li>@lang('Latency Arbitrage: Preisunterschiede zwischen Futures und Indizes (z. B. ES vs. SPX) oder zwischen Märkten (CME vs. Eurex) werden in Mikrosekunden ausgenutzt.')</li>
                    <li>@lang('Momentum Ignition: Algorithmen erkennen starke Orderflüsse und handeln mit, bevor der Preis sich bewegt.')</li>
                </ul>
            </li>
            <li style="margin-bottom: 12px;">@lang('Vorteile gegenüber Retail-Tradern:')
                <ul style="padding-left: 20px;">
                    <li>@lang('Schnellere Orderausführung')</li>
                    <li>@lang('Zugang zu Rohdaten-Feeds (z. B. CME MDP 3.0)')</li>
                    <li>@lang('Geringere Gebühren durch hohes Volumen')</li>
                    <li>@lang('Direkter Zugang zur Infrastruktur (keine Broker-Latenz)')</li>
                </ul>
            </li>
            <li style="margin-bottom: 12px;">@lang('Nachteile für Kleinanleger:')
                <ul style="padding-left: 20px;">
                    <li>@lang('Schlechtere Fills bei Market Orders')</li>
                    <li>@lang('Spoofing-ähnliche Aktivitäten können für Verwirrung sorgen (wenn auch illegal)')</li>
                    <li>@lang('Unfaire Geschwindigkeit – auch mit schnellen Verbindungen kommst du gegen HFTs nicht an.')</li>
                </ul>
            </li>
            <li style="margin-bottom: 12px;">@lang('Langfristige Strategien nutzen')
                <ul style="padding-left: 20px;">
                    <li>@lang('HFTs agieren im Mikrobereich – du kannst als Swing- oder Daytrader Entscheidungen auf höheren Zeitebenen (15m, 1h, 4h) treffen.')</li>
                    <li>@lang('Dort hast du Zeit zu reagieren, statt auf Mikrosekunden-Ebene zu verlieren.')</li>
                </ul>
            </li>
        </ol>
    </div>

    <!-- Order Book Reading Tips Section -->
    <div style="text-align: center; margin-bottom: 40px;">
        <img src="https://img.icons8.com/fluency/64/000000/open-book.png" alt="Tips Icon" style="width: 64px; height: 64px; vertical-align: middle; margin-right: 12px;">
        <h2 style="display: inline-block; font-size: 26px; color: #2c3e50; font-weight: bold; margin: 0;">@lang('Tipps zum Lesen des Orderbuchs')</h2>
    </div>
    <div style="background-color: #ffffff; padding: 25px; border-radius: 10px; margin-bottom: 25px; box-shadow: 0 3px 6px rgba(0, 0, 0, 0.05); width: 100%; box-sizing: border-box;">
        <p style="font-size: 18px; color: #34495e; margin: 0 0 12px;">@lang('Das Orderbuch profitabel zu lesen, ist eine wertvolle Fähigkeit im Trading – hier die wichtigsten Tipps, wie du das machen kannst:')</p>
        <ol style="font-size: 18px; color: #34495e; margin: 0 0 12px; padding-left: 25px;">
            <li style="margin-bottom: 12px;">@lang('Was ist das Orderbuch?')
                <ul style="padding-left: 20px;">
                    <li>@lang('Es zeigt alle offenen Kauf- (Bid) und Verkaufsaufträge (Ask) mit Mengen (Lots/Contracts) und Preisen in Echtzeit.')</li>
                    <li>@lang('Du siehst, wo viel Nachfrage oder Angebot liegt.')</li>
                </ul>
            </li>
            <li style="margin-bottom: 12px;">@lang('Wichtige Prinzipien zum Lesen')
                <ul style="padding-left: 20px;">
                    <li>@lang('Große Orders (Walls) erkennen: Große Kauf- oder Verkaufsvolumina können als Unterstützung oder Widerstand fungieren.')</li>
                    <li>@lang('Orderfluss beobachten: Siehst du, wie viele Orders tatsächlich ausgeführt werden?')</li>
                    <li>@lang('Wenn z.B. große Verkaufsaufträge ständig reinkommen, kann das Druck auf den Kurs bedeuten.')</li>
                    <li>@lang('Orderbuch-Dynamik: Das Orderbuch ändert sich ständig – Achte auf plötzliche Veränderungen, z.B. wenn große Kaufaufträge plötzlich verschwinden (Absaugen) oder neue große Verkaufsaufträge auftauchen.')</li>
                </ul>
            </li>
            <li style="margin-bottom: 12px;">@lang('Typische Muster')
                <ul style="padding-left: 20px;">
                    <li>@lang('Absorption: Wenn viele Verkaufsorders reinkommen, aber der Kurs trotzdem steigt, werden diese geschluckt (Absorption) – oft bullishes Zeichen.')</li>
                    <li>@lang('Spoofing: Manchmal setzen Trader große Fake-Orders, die schnell wieder weggenommen werden, um andere zu täuschen.')</li>
                    <li>@lang('Erkennst du das, solltest du vorsichtig sein.')</li>
                    <li>@lang('Imbalance: Ein deutliches Ungleichgewicht zwischen Bid- und Ask-Seite kann kurzfristige Kursbewegungen ankündigen.')</li>
                </ul>
            </li>
            <li style="margin-bottom: 12px;">@lang('Tipps für profitable Nutzung')
                <p style="margin: 0 0 8px;">@lang('Nutze das Orderbuch zusammen mit Chart – nur so bekommst du verlässliche Trading einstiege.')</p>
                <ul style="padding-left: 20px;">
                    <li>@lang('Schnelle Entscheidungen: Das Orderbuch ist schnelllebig, du musst rasch interpretieren und handeln.')</li>
                    <li>@lang('Übung: Am besten mit einem Demo-Konto starten, um ein Gefühl zu bekommen.')</li>
                    <li>@lang('Technische Hilfsmittel: Software wie Bookmap oder Jigsaw Trading visualisiert das Orderbuch und hilft, Muster besser zu erkennen.')</li>
                </ul>
            </li>
        </ol>
    </div>

    <!-- Call to Action Section -->
    <div style="text-align: center; margin-bottom: 40px;">
        <img src="https://img.icons8.com/fluency/64/000000/launched-rocket.png" alt="Join Icon" style="width: 64px; height: 64px; vertical-align: middle; margin-right: 12px;">
        <h2 style="display: inline-block; font-size: 26px; color: #2c3e50; font-weight: bold; margin: 0;">@lang('Lerne jetzt mit İnvestoor')</h2>
    </div>
    <div style="background-color: #ffffff; padding: 25px; border-radius: 10px; box-shadow: 0 3px 6px rgba(0, 0, 0, 0.05); width: 100%; box-sizing: border-box;">
        <p style="font-size: 18px; color: #34495e; margin: 0;">@lang('Lerne jetzt mit İnvestoor das Orderbuch zu lesen um langfristig erfolgreich zu Handeln')</p>
    </div>

</div>
@endsection