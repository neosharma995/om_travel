@php
    $siteName = $siteSettings['site_name'] ?? 'OmTravel';
    $siteTagline = $siteSettings['site_tagline'] ?? 'Curated Himachal Expeditions';

    $yieldPlain = static function (string $section, string $default = ''): string {
        $raw = trim((string) View::yieldContent($section, $default));

        return html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    };

    $resolvedTitle = $yieldPlain('meta_title')
        ?: ($pageSeo?->meta_title ?: $yieldPlain('title', $siteName.' — '.$siteTagline));

    $resolvedDescription = $yieldPlain('meta_description')
        ?: ($pageSeo?->meta_description ?: ($siteSettings['footer_about'] ?? 'Explore handcrafted Himachal tour packages, chauffeur-driven cabs, and mountain stays with '.$siteName.'.'));

    $resolvedKeywords = $yieldPlain('meta_keywords')
        ?: ($pageSeo?->meta_keywords ?: '');

    $resolvedRobots = $yieldPlain('meta_robots')
        ?: ($pageSeo?->robots ?: 'index, follow');

    $resolvedCanonical = $yieldPlain('canonical_url')
        ?: ($pageSeo?->canonical_url ?: url()->current());

    $resolvedOgType = $yieldPlain('og_type') ?: 'website';
    $resolvedOgTitle = $yieldPlain('og_title')
        ?: ($pageSeo?->og_title ?: $resolvedTitle);
    $resolvedOgDescription = $yieldPlain('og_description')
        ?: ($pageSeo?->og_description ?: $resolvedDescription);

    $rawOgImage = $yieldPlain('og_image')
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
