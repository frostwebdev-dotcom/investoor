@php

    if (@$seoContents && gettype(@$seoContents) == 'array') {
        $seoContents = json_decode(json_encode($seoContents, true));
    }

    if (@$seoContents->image_size) {
        $socialImageSize = explode('x', $seoContents->image_size);
    } else {
        @$socialImageSize = explode('x', getFileSize('seo'));
    }

 $metaTitle = gs()->siteName(__($pageTitle));

    if (request()->is('konto')) {
        $metaTitle = 'Investment Konto Eröffnen | investoor.de';
    } elseif (request()->is('policy/partner')) {
        $metaTitle = 'Passives Einkommen Investment Deutschland & Partner | investoor.de';
    } elseif (request()->is('investment')) {
        $metaTitle = 'Investment Plattform Europa | Hohe Rendite, Festgeld & Vermögensaufbau Online | investoor.de';
    } elseif (request()->is('/') || request()->is('')) {
    $metaTitle = 'Funded Trading Account Netherlands | Hoge Rente Beleggen | investoor.de';
} elseif (request()->is('academy') || request()->is('*/academy')) {
    $metaTitle = 'Finanzmarkt Investieren & Trading Lernen | investoor.de';
} elseif (request()->is('policy/sparen-undanlegen') || request()->is('*/policy/sparen-undanlegen')) {
    $metaTitle = 'Investieren Österreich Festgeld & Sparen | investoor.de';
} elseif (request()->is('trading') || request()->is('*/trading')) {
    $metaTitle = 'Funded Trading Konto Europa | Trading ohne Eigenkapital & Kapital Konto | investoor.de';
} elseif (request()->is('youtube')) {
    $metaTitle = 'İnvestoor auf YouTube | Jetzt kostenlos registrieren | investoor.de';
}
@endphp

@if ($seo)
   <!-- <meta name="title" Content="{{ gs()->siteName(__($pageTitle)) }}">-->
<title>{{ $metaTitle ?? gs()->siteName(__($pageTitle)) }}</title>
    <meta name="description" content="{{ @$seoContents->description ?? $seo->description }}">
    <meta name="keywords" content="{{ implode(',', @$seoContents->keywords ?? $seo->keywords) }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ siteFavicon(32) }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ siteFavicon(512) }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ siteAppleTouchIcon() }}">
    <link rel="canonical" href="{{ url()->current() }}" />
<meta name="robots" content="index, follow" />


    {{-- <!-- Apple Stuff --> --}}
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="{{ gs()->siteName($pageTitle) }}">
    {{-- <!-- Google / Search Engine Tags --> --}}
    <meta itemprop="name" content="{{ gs()->siteName($pageTitle) }}">
    <meta itemprop="description" content="{{ @$seoContents->description ?? $seo->description }}">
    <meta itemprop="image" content="{{ $seoImage ?? getImage(getFilePath('seo') . '/' . $seo->image) }}">
    {{-- <!-- Facebook Meta Tags --> --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ @$seoContents->social_title ?? $seo->social_title }}">
    <meta property="og:description" content="{{ @$seoContents->social_description ?? $seo->social_description }}">
    <meta property="og:image" content="{{ $seoImage ?? getImage(getFilePath('seo') . '/' . $seo->image) }}">
    <meta property="og:image:type" content="image/{{ pathinfo(getImage(getFilePath('seo')) . '/' . $seo->image)['extension'] }}">

    <meta property="og:image:width" content="{{ $socialImageSize[0] }}">
    <meta property="og:image:height" content="{{ $socialImageSize[1] }}">
    <meta property="og:url" content="{{ url()->current() }}">
    {{-- <!-- Twitter Meta Tags --> --}}
    <meta name="twitter:card" content="summary_large_image">


@endif
