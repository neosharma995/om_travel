@extends('layouts.website')

@section('title', $destination->name.' — '.($siteSettings['site_name'] ?? 'OmTravel'))
@section('meta_title', $destination->seoTitle($destination->name.' Tours & Travel Guide', $siteSettings['site_name'] ?? 'OmTravel'))
@section('meta_description', $destination->seoDescription($destination->description))
@section('meta_keywords', $destination->seoKeywords() ?? '')
@section('meta_robots', $destination->seoRobots())
@section('og_image', $destination->seoOgImageUrl())

@push('structured_data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'TouristDestination',
    'name' => $destination->name,
    'description' => $destination->seoDescription($destination->description),
    'image' => url($destination->seoOgImageUrl()),
    'url' => route('destinations.show', $destination),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
    {{-- 1. Minimal Editorial Hero Banner --}}
    <section class="page-banner dest-detail-hero-banner" style="--hero-bg: url('{{ \App\Support\MediaUrl::resolve($destination->image, asset('images/himachal/spiti.jpg')) }}');">
        <div class="page-banner-decor page-banner-decor--plane" aria-hidden="true">
            <img src="{{ asset('images/decor/gallery-plane-trail.png') }}" alt="">
        </div>
        <div class="container">
            <div class="dest-detail-banner-content">
                <span class="dest-detail-eyebrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                    Curated Destination Dossier
                </span>
                <h1 class="page-banner-title dest-detail-hero-title">{{ $destination->name }}</h1>
                <div class="breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span>&rsaquo;</span>
                    <a href="{{ route('destinations.index') }}">Destinations</a>
                    <span>&rsaquo;</span>
                    <span>{{ $destination->name }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Key Destination Specs Ribbon --}}
    <section class="tour-detail-showcase-strip">
        <div class="container">
            <div class="tour-key-specs-ribbon">
                <div class="tour-spec-item">
                    <div class="tour-spec-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div class="tour-spec-text">
                        <span class="tour-spec-label">Region</span>
                        <strong class="tour-spec-value">{{ $destination->country ?: 'Himachal Pradesh' }}</strong>
                    </div>
                </div>

                <div class="tour-spec-item">
                    <div class="tour-spec-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </div>
                    <div class="tour-spec-text">
                        <span class="tour-spec-label">Experiences</span>
                        <strong class="tour-spec-value">{{ $destination->displayListingsCount() }}</strong>
                    </div>
                </div>

                <div class="tour-spec-item">
                    <div class="tour-spec-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <div class="tour-spec-text">
                        <span class="tour-spec-label">Guidance</span>
                        <strong class="tour-spec-value">Certified Native Leaders</strong>
                    </div>
                </div>

                <div class="tour-spec-item">
                    <div class="tour-spec-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div class="tour-spec-text">
                        <span class="tour-spec-label">Pacing</span>
                        <strong class="tour-spec-value">Bespoke Itineraries</strong>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. Destination Showcase & Planning Layout --}}
    <section class="page-section tour-detail-section">
        <div class="container">
            {{-- Native Mobile Destination Details Hero, Sheet & Underline Tabs --}}
            <div class="m-only m-dest-detail-top">
                <div class="m-detail-hero"
                     tabindex="0"
                     role="button"
                     aria-label="View {{ $destination->name }} cover image"
                     data-lightbox-src="{{ $destination->imageUrl() }}"
                     data-lightbox-title="{{ $destination->name }}"
                     data-lightbox-location="{{ $destination->country ?: 'Himachal Pradesh' }}">
                    <img src="{{ $destination->imageUrl() }}" alt="{{ $destination->name }}">
                    <div class="m-detail-hero-overlay"></div>
                    <span class="m-detail-hero-badge">{{ $destination->country ?: 'Himachal Pradesh' }}</span>
                    <span class="m-detail-hero-zoom" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" width="15" height="15">
                            <polyline points="15 3 21 3 21 9"/>
                            <polyline points="9 21 3 21 3 15"/>
                            <line x1="21" y1="3" x2="14" y2="10"/>
                            <line x1="3" y1="21" x2="10" y2="14"/>
                        </svg>
                    </span>
                </div>

                <div class="m-detail-sheet">
                    <h1 class="m-detail-title">{{ $destination->name }}</h1>

                    <div class="m-detail-subrow">
                        <span class="m-detail-subitem">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>{{ $destination->country ?: 'Himachal Pradesh' }}</span>
                        </span>
                        <span class="m-detail-subitem m-detail-subitem--rating">
                            <svg viewBox="0 0 24 24" fill="currentColor" width="13" height="13"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <span>{{ $destination->displayListingsCount() }}</span>
                        </span>
                    </div>

                    <div class="m-detail-specs">
                        <div class="m-detail-spec">
                            <span class="m-detail-spec-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </span>
                            <span class="m-detail-spec-label">Himachal</span>
                        </div>
                        <div class="m-detail-spec">
                            <span class="m-detail-spec-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            </span>
                            <span class="m-detail-spec-label">{{ $destination->tours_count ?? $tours->count() }} Tours</span>
                        </div>
                        <div class="m-detail-spec">
                            <span class="m-detail-spec-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            </span>
                            <span class="m-detail-spec-label">Guided</span>
                        </div>
                        <div class="m-detail-spec">
                            <span class="m-detail-spec-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </span>
                            <span class="m-detail-spec-label">Custom</span>
                        </div>
                    </div>

                    <a href="{{ route('tours.index', ['destination' => $destination->slug]) }}" class="m-primary-btn">
                        <span>Explore {{ $destination->name }} Tours</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="13" height="13" aria-hidden="true">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </a>
                </div>

                <div class="m-detail-tabs m-detail-tabs--2" data-m-detail-tabs role="tablist" aria-label="Destination details sections">
                    <button type="button" class="m-detail-tab is-active" data-m-detail-tab="overview" role="tab" aria-selected="true">Overview</button>
                    <button type="button" class="m-detail-tab" data-m-detail-tab="whyus" role="tab" aria-selected="false">Why Explore</button>
                </div>
            </div>

            <div class="tour-detail-grid-layout">
                {{-- Left Column: Showcase Image, Overview & Perks --}}
                <div class="tour-detail-content-area">
                    <div class="tour-hero-gallery-wrap">
                        <div class="tour-hero-media-card"
                             tabindex="0"
                             role="button"
                             aria-label="View {{ $destination->name }} cover image in high resolution"
                             data-lightbox-src="{{ $destination->imageUrl() }}"
                             data-lightbox-title="{{ $destination->name }}"
                             data-lightbox-location="{{ $destination->country ?: 'Himachal Pradesh' }}">

                            <img src="{{ $destination->imageUrl() }}" alt="{{ $destination->name }}" class="tour-hero-cover-img">
                            <div class="tour-hero-cover-overlay"></div>

                            <div class="tour-hero-overlay-top">
                                <span class="tour-hero-destination-pill">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span>{{ $destination->country ?: $destination->name }}</span>
                                </span>

                                <span class="tour-hero-zoom-btn" title="View Full Photo">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="14" height="14">
                                        <polyline points="15 3 21 3 21 9"/>
                                        <polyline points="9 21 3 21 3 15"/>
                                        <line x1="21" y1="3" x2="14" y2="10"/>
                                        <line x1="3" y1="21" x2="10" y2="14"/>
                                    </svg>
                                </span>
                            </div>

                            <div class="tour-hero-overlay-bottom">
                                <div class="tour-hero-caption-note">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                                    <span>Premier Destination &bull; Click to Expand</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tour-section-block tour-overview-block" data-m-detail-panel="overview">
                        <div class="tour-block-header">
                            <span class="tour-block-eyebrow">Destination Guide</span>
                            <h2 class="tour-block-title">Explore {{ $destination->name }}</h2>
                        </div>

                        <div class="tour-description-prose">
                            <p class="tour-desc-paragraph">{{ $destination->description ?: 'Discover curated mountain expeditions, private chauffeur transfers, and verified local stays across '.$destination->name.'.' }}</p>
                        </div>
                    </div>

                    <div class="tour-section-block tour-highlights-block" data-m-detail-panel="whyus">
                        <div class="tour-block-header">
                            <span class="tour-block-eyebrow">Local Expertise</span>
                            <h3 class="tour-block-title">Why Explore {{ $destination->name }} With Us</h3>
                        </div>

                        <div class="tour-highlights-grid">
                            <div class="tour-highlight-card">
                                <div class="tour-highlight-badge">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                </div>
                                <div class="tour-highlight-content">
                                    <span class="tour-highlight-step">Certified Guides</span>
                                    <h4 class="tour-highlight-title">Native Expedition Leaders</h4>
                                </div>
                            </div>

                            <div class="tour-highlight-card">
                                <div class="tour-highlight-badge">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                </div>
                                <div class="tour-highlight-content">
                                    <span class="tour-highlight-step">Custom Pacing</span>
                                    <h4 class="tour-highlight-title">Flexible Journeys &amp; Stays</h4>
                                </div>
                            </div>

                            <div class="tour-highlight-card">
                                <div class="tour-highlight-badge">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                </div>
                                <div class="tour-highlight-content">
                                    <span class="tour-highlight-step">Bespoke Planning</span>
                                    <h4 class="tour-highlight-title">Tailored Custom Itineraries</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Sticky Destination Action Card --}}
                <aside class="tour-booking-sidebar">
                    <div class="tour-booking-card dest-concierge-card">
                        <div class="booking-card-header">
                            <span class="booking-price-eyebrow">Destination Concierge</span>
                            <h3 class="tour-block-title dest-concierge-title">Plan Your {{ $destination->name }} Trip</h3>
                            <div class="booking-badge-meta">
                                <span class="booking-duration-badge">{{ $destination->displayListingsCount() }}</span>
                                <span class="booking-status-badge">Verified Local Desk</span>
                            </div>
                        </div>

                        <p class="dest-concierge-desc">
                            Choose from our ready-to-book {{ $destination->name }} packages below, or let our local planners craft a custom route with private cabs and boutique stays.
                        </p>

                        <div class="dest-concierge-actions">
                            <a href="{{ route('contact.create') }}" class="btn btn-outline-soft dest-concierge-btn">
                                <span>Request Custom Itinerary</span>
                            </a>
                            <a href="#availableTours" class="btn btn-cyan dest-concierge-btn">
                                <span>Browse Available Tours</span>
                                <svg viewBox="0 0 24 24" fill="currentColor" width="15" height="15" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                            </a>
                        </div>

                        <div class="booking-guarantees-list" style="margin-top: 18px;">
                            <div class="guarantee-badge-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                <span>Certified Himalayan Trip Planners</span>
                            </div>
                            <div class="guarantee-badge-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><circle cx="12" cy="12" r="10"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/></svg>
                                <span>Zero Hidden Planning Fees</span>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    {{-- 3. Available Handcrafted Tours in Destination --}}
    <section class="page-section dest-tours-section" id="availableTours">
        <div class="container">
            <div class="dest-tours-header">
                <div class="dest-tours-heading-wrap">
                    <span class="section-script">Handcrafted Experiences</span>
                    <h2 class="section-title">Available Tours in {{ $destination->name }}</h2>
                </div>
                <div class="dest-tours-count-badge">
                    <span>{{ $tours->total() }} Curated {{ \Illuminate\Support\Str::plural('Journey', $tours->total()) }}</span>
                </div>
            </div>

            @if ($tours->isEmpty())
                <div class="empty-state dest-empty-state">
                    <div class="empty-state-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" width="48" height="48"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                    </div>
                    <h3>No active packages in {{ $destination->name }} yet.</h3>
                    <p>Browse our full collection of curated global tours or ask our travel specialists for a tailored itinerary.</p>
                    <div class="dest-empty-actions">
                        <a href="{{ route('tours.index') }}" class="btn btn-cyan">
                            <span>Browse All Tours</span>
                        </a>
                        <a href="{{ route('contact.create') }}" class="btn btn-outline-soft">
                            <span>Request Bespoke Itinerary</span>
                        </a>
                    </div>
                </div>
            @else
                <div class="tours-grid-catalog tours-grid-3">
                    @foreach ($tours as $tour)
                        <article class="pkg-card discovery-tour-card tour-card">
                            <a href="{{ route('tours.show', $tour) }}" class="pkg-compact-media discovery-tour-thumb" aria-label="{{ $tour->title }}">
                                <img src="{{ $tour->imageUrl() }}" alt="{{ $tour->title }}" loading="lazy" class="pkg-card-img">
                                @if ($tour->category)
                                    <span class="pkg-compact-dest brush-pill">{{ $tour->category->name }}</span>
                                @endif
                                <span class="pkg-compact-rating brush-pill brush-pill--dark" aria-label="{{ number_format((float) $tour->rating, 1) }} rating">
                                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span>{{ number_format((float) $tour->rating, 1) }}</span>
                                </span>
                            </a>

                            <div class="pkg-card-body discovery-tour-body">
                                <div class="pkg-card-main">
                                    <div class="pkg-card-meta">
                                        <span class="pkg-duration">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                            <span>{{ $tour->displayDuration() }}</span>
                                        </span>
                                        @if ($tour->tourType || $tour->category)
                                            <span class="pkg-meta-dot" aria-hidden="true"></span>
                                            <span class="pkg-type">{{ $tour->tourType?->name ?? $tour->category?->name }}</span>
                                        @endif
                                    </div>

                                    <h3 class="pkg-card-title">
                                        <a href="{{ route('tours.show', $tour) }}">{{ $tour->title }}</a>
                                    </h3>

                                    @if ($tour->summary)
                                        <p class="pkg-card-summary">{{ $tour->summary }}</p>
                                    @endif
                                </div>

                                <div class="pkg-card-footer">
                                    <div class="pkg-price-group">
                                        <div class="pkg-price-row">
                                            <span class="pkg-currency">₹</span>
                                            <span class="pkg-val">{{ number_format((float) $tour->price, 0) }}</span>
                                            <span class="pkg-unit">/ guest</span>
                                        </div>
                                    </div>

                                    <a href="{{ route('tours.show', $tour) }}" class="pkg-book-link">
                                        <span>Book Now</span>
                                        <svg viewBox="0 0 24 24" fill="currentColor" width="14" height="14" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="dest-pagination-wrap">
                    {{ $tours->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
