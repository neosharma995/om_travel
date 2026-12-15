@extends('layouts.website')

@section('title', 'Destinations — '.($siteSettings['site_name'] ?? 'OmTravel'))

@section('content')
    <section class="page-banner destinations-hero-banner">
        <div class="page-banner-decor page-banner-decor--route" aria-hidden="true">
            <img src="{{ asset('images/decor/location-route-line.png') }}" alt="">
        </div>
        <div class="container">
            <div class="destinations-banner-content">
                <span class="destinations-eyebrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                    Curated Himachal Sanctuaries
                </span>
                <h1 class="page-banner-title">World Destinations &amp; Odysseys</h1>
                <p class="destinations-banner-desc">From snow-crowned summits in Manali and sacred high-altitude monasteries in Spiti to pine-scented valleys in Kinnaur, Dharamshala, and Tirthan, discover our handcrafted Himachal sanctuaries.</p>
                <div class="breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span>&rsaquo;</span>
                    <span>Destinations</span>
                </div>
            </div>
        </div>
    </section>

    @php
        $hasSearch = !empty($filters['search']);
        $isPopularFilter = ($filters['filter'] === 'popular');
    @endphp

    <section class="page-section destinations-discovery-section">
        <div class="page-section-decor page-section-decor--girl-right" aria-hidden="true">
            <img src="{{ asset('images/decor/traveler-girl-bag.png') }}" alt="">
        </div>
        <div class="page-section-decor page-section-decor--dhattu-left" aria-hidden="true">
            <img src="{{ asset('images/decor/himachali-girl-dhattu.png') }}" alt="">
        </div>
        <div class="container">
            {{-- Native Mobile Explore Destinations Screen --}}
            <div class="m-only m-explore-screen">
                <form action="{{ route('destinations.index') }}" method="GET" class="m-inline-search-form" style="margin-bottom: 10px;">
                    @if ($isPopularFilter)
                        <input type="hidden" name="filter" value="popular">
                    @endif
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" width="18" height="18" aria-hidden="true">
                        <circle cx="11" cy="11" r="7.5"/>
                        <path d="M20 20L16.65 16.65"/>
                    </svg>
                    <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Search destinations..." aria-label="Search destinations">
                    @if ($hasSearch)
                        <a href="{{ route('destinations.index', $isPopularFilter ? ['filter' => 'popular'] : []) }}" class="m-inline-clear" aria-label="Clear search">&times;</a>
                    @endif
                </form>

                @php
                    $mobileDestPills = [
                        ['label' => 'All', 'href' => route('destinations.index'), 'active' => ! $isPopularFilter && ! $hasSearch],
                        ['label' => 'Popular', 'href' => route('destinations.index', ['filter' => 'popular']), 'active' => $isPopularFilter],
                        ['label' => 'Tours', 'href' => route('tours.index'), 'active' => false],
                        ['label' => 'Hotels', 'href' => route('hotels.index'), 'active' => false],
                        ['label' => 'Cabs', 'href' => route('cabs.index'), 'active' => false],
                    ];
                @endphp
                <x-mobile.filter-pills :items="$mobileDestPills" style="margin-bottom: 10px;" />

                @if ($destinations->isEmpty())
                    <div class="m-pl-empty-card">
                        <h3>No destinations found</h3>
                        <p>Try another search term or explore all destinations.</p>
                        <a href="{{ route('destinations.index') }}" class="m-primary-btn">View All Destinations</a>
                    </div>
                @else
                    <div class="m-explore-count">{{ $destinations->count() }} {{ \Illuminate\Support\Str::plural('Destination', $destinations->count()) }}</div>
                    <div class="m-photo-grid">
                        @foreach ($destinations as $dest)
                            <x-mobile.photo-tile
                                :href="route('destinations.show', $dest)"
                                :image="$dest->imageUrl()"
                                :title="$dest->name"
                                :badge="$dest->displayListingsCount()"
                                :tall="true"
                            />
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="m-hide-mobile">
            {{-- Interactive Discovery & Navigation Toolbar --}}
            <div class="destinations-toolbar">
                <div class="destinations-filter-tabs">
                    <a href="{{ route('destinations.index') }}" class="dest-filter-tab {{ !$isPopularFilter ? 'is-active' : '' }}">
                        <span>All Destinations</span>
                        <span class="dest-tab-count">{{ $destinations->count() }}</span>
                    </a>
                    <a href="{{ route('destinations.index', ['filter' => 'popular']) }}" class="dest-filter-tab {{ $isPopularFilter ? 'is-active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="currentColor" width="13" height="13"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <span>Top Destinations</span>
                    </a>
                </div>

                <form action="{{ route('destinations.index') }}" method="GET" class="dest-search-bar">
                    @if ($isPopularFilter)
                        <input type="hidden" name="filter" value="popular">
                    @endif
                    <div class="dest-search-input-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="text" name="search" value="{{ $filters['search'] }}" class="dest-search-input" placeholder="Search destination or country...">
                        @if ($hasSearch)
                            <a href="{{ route('destinations.index', $isPopularFilter ? ['filter' => 'popular'] : []) }}" class="dest-search-clear" title="Clear search">&times;</a>
                        @endif
                    </div>
                    <button type="submit" class="btn btn-cyan dest-search-submit" aria-label="Search destinations">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                    </button>
                </form>
            </div>

            @if ($destinations->isEmpty())
                <div class="empty-state dest-empty-state">
                    <div class="empty-state-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" width="48" height="48"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                    </div>
                    <h3>No destinations matched your search</h3>
                    <p>We couldn't find any travel sanctuaries matching "{{ $filters['search'] }}". Try searching for another country or clear your search.</p>
                    <a href="{{ route('destinations.index') }}" class="btn btn-cyan">
                        <span>View All Destinations</span>
                    </a>
                </div>
            @else
                {{-- 1. Visually Prominent Featured Destination Spotlight --}}
                @if ($featuredDestination && !$hasSearch)
                    @php
                        $remainingDestinations = $destinations->reject(fn ($d) => $d->id === $featuredDestination->id);
                    @endphp

                    <div class="dest-spotlight-wrapper">
                        <div class="dest-spotlight-card">
                            <a href="{{ route('destinations.show', $featuredDestination) }}" class="dest-spotlight-media" aria-label="{{ $featuredDestination->name }}">
                                <img src="{{ $featuredDestination->imageUrl() }}" alt="{{ $featuredDestination->name }}" loading="lazy">
                                <div class="dest-spotlight-badges">
                                    <span class="spotlight-badge spotlight-badge--lead">
                                        <svg viewBox="0 0 24 24" fill="currentColor" width="12" height="12"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                        Featured Sanctuary
                                    </span>
                                    @if ($featuredDestination->country)
                                        <span class="spotlight-badge spotlight-badge--country">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                            {{ $featuredDestination->country }}
                                        </span>
                                    @endif
                                </div>
                                <div class="dest-spotlight-listings-tag">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span>{{ $featuredDestination->displayListingsCount() }}</span>
                                </div>
                            </a>

                            <div class="dest-spotlight-content">
                                <div class="dest-spotlight-header">
                                    <span class="dest-spotlight-kicker">Premier Destination Guide</span>
                                    <h2 class="dest-spotlight-title">
                                        <a href="{{ route('destinations.show', $featuredDestination) }}">{{ $featuredDestination->name }}</a>
                                    </h2>
                                    @if ($featuredDestination->description)
                                        <p class="dest-spotlight-desc">{{ $featuredDestination->description }}</p>
                                    @endif
                                </div>

                                <div class="dest-spotlight-perks">
                                    <div class="dest-perk-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                        <div>
                                            <strong>{{ $featuredDestination->displayListingsCount() }}</strong>
                                            <span>Curated Journeys</span>
                                        </div>
                                    </div>
                                    <div class="dest-perk-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                        <div>
                                            <strong>Expert Guides</strong>
                                            <span>Native Expedition Leaders</span>
                                        </div>
                                    </div>
                                    <div class="dest-perk-item">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        <div>
                                            <strong>Tailored Escapes</strong>
                                            <span>Bespoke Custom Planning</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="dest-spotlight-actions">
                                    <a href="{{ route('destinations.show', $featuredDestination) }}" class="btn btn-cyan dest-spotlight-primary-btn">
                                        <span>Explore {{ $featuredDestination->name }}</span>
                                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                    </a>
                                    <a href="{{ route('tours.index', ['destination' => $featuredDestination->slug]) }}" class="btn btn-outline-soft dest-spotlight-secondary-btn">
                                        <span>Browse Available Tours</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    @php
                        $remainingDestinations = $destinations;
                    @endphp
                @endif

                {{-- 2. Creative Asymmetrical Destination Mosaic Grid --}}
                @if ($remainingDestinations->isNotEmpty())
                    <div class="dest-mosaic-header">
                        <div class="dest-mosaic-heading-group">
                            <span class="section-script">Curated Escapes</span>
                            <h2 class="section-title">All Destination Collections</h2>
                        </div>
                        <span class="dest-mosaic-count-badge">{{ $remainingDestinations->count() }} Regions Available</span>
                    </div>

                    <div class="tours-grid-catalog tours-grid-3">
                        @foreach ($remainingDestinations as $index => $destination)
                            <article class="pkg-card discovery-tour-card tour-card">
                                <a href="{{ route('destinations.show', $destination) }}" class="pkg-compact-media discovery-tour-thumb" aria-label="Explore {{ $destination->name }}">
                                    <img src="{{ $destination->imageUrl() }}" alt="{{ $destination->name }}" loading="lazy" class="pkg-card-img">
                                    @if ($destination->country)
                                        <span class="pkg-compact-dest brush-pill">{{ $destination->country }}</span>
                                    @endif
                                    <span class="pkg-compact-rating brush-pill brush-pill--dark">
                                        <span>{{ $destination->displayListingsCount() }}</span>
                                    </span>
                                </a>

                                <div class="pkg-card-body discovery-tour-body">
                                    <div class="pkg-card-main">
                                        <div class="pkg-card-meta">
                                            <span class="pkg-duration">Region {{ sprintf('%02d', $index + 1) }}</span>
                                            @if ($destination->is_popular)
                                                <span class="pkg-meta-dot" aria-hidden="true"></span>
                                                <span class="pkg-type">Popular Sanctuary</span>
                                            @endif
                                        </div>

                                        <h3 class="pkg-card-title discovery-tour-title">
                                            <a href="{{ route('destinations.show', $destination) }}">{{ $destination->name }}</a>
                                        </h3>

                                        @if ($destination->description)
                                            <p class="pkg-card-summary">{{ \Illuminate\Support\Str::limit($destination->description, 110) }}</p>
                                        @endif
                                    </div>

                                    <div class="pkg-card-footer discovery-tour-footer">
                                        <div class="pkg-price-group">
                                            <div class="pkg-price-row">
                                                <span class="pkg-unit">{{ $destination->displayListingsCount() }}</span>
                                            </div>
                                        </div>

                                        <a href="{{ route('destinations.show', $destination) }}" class="pkg-book-link">
                                            <span>Explore</span>
                                            <svg viewBox="0 0 24 24" fill="currentColor" width="14" height="14" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            @endif
            </div>
        </div>
    </section>
@endsection
