@php
    $siteName = $siteSettings['site_name'] ?? 'OmTravel';
    $siteTagline = $siteSettings['site_tagline'] ?? 'Curated Himachal Expeditions';

    $resolvedTitle = trim((string) View::yieldContent('meta_title'))
        ?: ($pageSeo?->meta_title ?: trim((string) View::yieldContent('title', $siteName.' — '.$siteTagline)));

    $resolvedDescription = trim((string) View::yieldContent('meta_description'))
        ?: ($pageSeo?->meta_description ?: ($siteSettings['footer_about'] ?? 'Explore handcrafted Himachal tour packages, chauffeur-driven cabs, and mountain stays with '.$siteName.'.'));

    $resolvedKeywords = trim((string) View::yieldContent('meta_keywords'))
        ?: ($pageSeo?->meta_keywords ?: '');

    $resolvedRobots = trim((string) View::yieldContent('meta_robots'))
        ?: ($pageSeo?->robots ?: 'index, follow');

    $resolvedCanonical = trim((string) View::yieldContent('canonical_url'))
        ?: ($pageSeo?->canonical_url ?: url()->current());

    $resolvedOgType = trim((string) View::yieldContent('og_type')) ?: 'website';
    $resolvedOgTitle = trim((string) View::yieldContent('og_title'))
        ?: ($pageSeo?->og_title ?: $resolvedTitle);
    $resolvedOgDescription = trim((string) View::yieldContent('og_description'))
        ?: ($pageSeo?->og_description ?: $resolvedDescription);

    $rawOgImage = trim((string) View::yieldContent('og_image'))
        ?: ($pageSeo ? $pageSeo->ogImageUrl() : asset('images/himachal/spiti.jpg'));
    $resolvedOgImage = str_starts_with($rawOgImage, 'http://') || str_starts_with($rawOgImage, 'https://')
        ? $rawOgImage
        : url($rawOgImage);
@endphp
    <title>{{ $resolvedTitle }}</title>
    <meta name="description" content="{{ $resolvedDescription }}">
    @if ($resolvedKeywords !== '')
        <meta name="keywords" content="{{ $resolvedKeywords }}">
    @endif
    <meta name="robots" content="{{ $resolvedRobots }}">
    <link rel="canonical" href="{{ $resolvedCanonical }}">

    <meta property="og:type" content="{{ $resolvedOgType }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $resolvedOgTitle }}">
    <meta property="og:description" content="{{ $resolvedOgDescription }}">
    <meta property="og:url" content="{{ $resolvedCanonical }}">
    <meta property="og:image" content="{{ $resolvedOgImage }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $resolvedOgTitle }}">
    <meta name="twitter:description" content="{{ $resolvedOgDescription }}">
    <meta name="twitter:image" content="{{ $resolvedOgImage }}">
    @stack('structured_data')
