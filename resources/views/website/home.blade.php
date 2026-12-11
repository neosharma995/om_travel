@extends('layouts.website')

@section('content')
    @php
        $heroBg = \App\Support\MediaUrl::resolve($siteSettings['hero_image'] ?? null, '/images/himachal/manali.jpg');

        $heroSlides = [
            [
                'image' => $heroBg,
                'badge' => 'Curated Himachal Expeditions',
                'subtitle' => $siteSettings['hero_subtitle'] ?? 'Get unforgettable pleasure with us',
                'title' => $siteSettings['hero_title'] ?? 'Natural Wonder of the world',
                'description' => 'Embark on handpicked expeditions across iconic snow summits, pine valleys, and sacred monasteries of Himachal Pradesh.',
                'primary_cta_text' => $siteSettings['hero_primary_cta'] ?? 'Explore Tours',
                'primary_cta_url' => route('tours.index'),
                'secondary_cta_text' => $siteSettings['hero_secondary_cta'] ?? 'Our Services',
                'secondary_cta_url' => '#plan-trip',
            ],
            [
                'image' => asset('images/himachal/spiti.jpg'),
                'badge' => 'High Altitude Escapes',
                'subtitle' => 'The Middle Land',
                'title' => 'Majestic Mountain Peaks & Spiti Wonders',
                'description' => 'Traverse ancient thousand-year-old Key Gompa, high mountain passes, and turquoise Chandratal Lake.',
                'primary_cta_text' => 'View Mountain Tours',
                'primary_cta_url' => route('tours.index', ['category' => 'expeditions']),
                'secondary_cta_text' => 'Popular Destinations',
                'secondary_cta_url' => '#destinations',
            ],
            [
                'image' => asset('images/himachal/dharamshala.jpg'),
                'badge' => 'Dhauladhar Foothills',
                'subtitle' => 'Monasteries & Kangra Valleys',
                'title' => 'Unwind Along Serene Dhauladhar Foothills',
                'description' => 'Immerse in peaceful Tibetan monasteries, lush Kangra tea gardens, and mountain serenity in McLeodganj.',
                'primary_cta_text' => 'Explore Valleys',
                'primary_cta_url' => route('tours.index'),
                'secondary_cta_text' => 'View Photo Gallery',
                'secondary_cta_url' => '#gallery',
            ],
            [
                'image' => asset('images/himachal/shimla.jpg'),
                'badge' => 'Colonial Heritage & Pine Ridges',
                'subtitle' => 'Queen of Hills',
                'title' => 'Timeless Charm Along The Shimla Ridge',
                'description' => 'Relive the nostalgic UNESCO Kalka-Shimla toy train, historic Viceregal Lodge, and panoramic pine walks.',
                'primary_cta_text' => 'Book Himachal Holiday',
                'primary_cta_url' => route('tours.index', ['category' => 'heritage']),
                'secondary_cta_text' => 'Contact Specialists',
                'secondary_cta_url' => route('contact.create'),
            ],
        ];
    @endphp

    <section class="hero-section" id="heroSlider" aria-label="Hero Showcase" data-autoplay="false" data-interval="6000">
        <div class="hero-slides">
            @foreach ($heroSlides as $index => $slide)
                <div class="hero-slide {{ $loop->first ? 'is-active' : '' }}" data-slide-index="{{ $index }}" style="background-image: url('{{ $slide['image'] }}');">
                    @if ($loop->first)
                        @include('partials.airplane-loader')
                    @endif
                    <div class="hero-overlay"></div>
                    <div class="container hero-slide-container">
                        <div class="hero-content">
                            <span class="hero-script">{{ $slide['subtitle'] ?: 'Begin Your Journey' }}</span>
                            <h1 class="hero-title">{{ $slide['title'] }}</h1>
                            @if (!empty($slide['description']))
                                <p class="hero-desc">{{ $slide['description'] }}</p>
                            @endif
                            <div class="hero-actions">
                                <a href="{{ $slide['primary_cta_url'] }}" class="btn btn-cyan hero-btn-main">
                                    <span>{{ $slide['primary_cta_text'] }}</span>
                                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                </a>
                                <a href="{{ $slide['secondary_cta_url'] }}" class="btn btn-outline-white hero-btn-sub">
                                    <span>{{ $slide['secondary_cta_text'] }}</span>
                                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Functional Navigation Arrows --}}
        <!-- <button type="button" class="hero-nav-arrow hero-nav-prev" id="heroPrev" aria-label="Previous slide">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="15 18 9 12 15 6"/></svg>
        </button>
        <button type="button" class="hero-nav-arrow hero-nav-next" id="heroNext" aria-label="Next slide">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="9 18 15 12 9 6"/></svg>
        </button> -->

        {{-- Vertical Right-Side Collapsible Thumbnail Switcher Drawer --}}
        <div class="hero-dots-drawer" id="heroDotsDrawer">
            <button type="button"
                    class="hero-dots-handle"
                    id="heroDotsHandle"
                    aria-label="Toggle slide thumbnails"
                    aria-expanded="false"
                    aria-controls="heroDots">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M2 12c0-.9.8-1.5 1.9-1.5h5.2L13.4 3h2.3l-2.1 7.5h4.7l1.8-2.4H22l-1 3.9 1 3.9h-1.9l-1.8-2.4h-4.7l2.1 7.5h-2.3l-4.3-7.5H3.9C2.8 13.5 2 12.9 2 12Z"/>
                </svg>
            </button>

            <div class="hero-dots-capsule" id="heroDots" role="tablist" aria-label="Hero slider thumbnails">
                @foreach ($heroSlides as $index => $slide)
                    <button type="button"
                            class="hero-side-dot {{ $loop->first ? 'is-active' : '' }}"
                            data-slide-to="{{ $index }}"
                            role="tab"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                            aria-label="Go to slide {{ $index + 1 }}: {{ $slide['title'] }}"
                            title="{{ $slide['title'] }}">
                        <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}" loading="eager">
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Slide Progress Bar --}}
        <div class="hero-progress-bar" aria-hidden="true">
            <div class="hero-progress-fill" id="heroProgressFill"></div>
        </div>
    </section>

    {{-- Photorealistic Himalayan Mountain Range Transition --}}
    <div class="hero-mountain-anchor" aria-hidden="true">
        <div class="hero-mountain-divider">
            <img src="{{ asset('images/hero-bottom-mountains.png') }}?v=5" alt="" loading="eager">
        </div>
    </div>

    <div class="hero-search-wrap">
        <div class="container">
            <div class="hero-search-shell">
                {{-- Top Centered Folder-Tab Dock --}}
                <div class="search-tabs-dock" role="tablist" aria-label="Search category">
                    <button type="button"
                            class="search-tab-btn is-active"
                            data-search-tab="tours"
                            data-action="{{ route('tours.index') }}"
                            role="tab"
                            aria-selected="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                        <span>Tours</span>
                    </button>
                    <button type="button"
                            class="search-tab-btn"
                            data-search-tab="hotels"
                            data-action="{{ route('hotels.index') }}"
                            role="tab"
                            aria-selected="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21V7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14"/><path d="M3 16h18"/><path d="M7 16v-3a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v3"/></svg>
                        <span>Hotels</span>
                    </button>
                    <button type="button"
                            class="search-tab-btn"
                            data-search-tab="cabs"
                            data-action="{{ route('cabs.index') }}"
                            role="tab"
                            aria-selected="false">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 17h14v-5l-2-5H7L5 12v5Z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg>
                        <span>Cabs</span>
                    </button>
                    <a href="{{ route('destinations.index') }}" class="search-tab-btn search-tab-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span>Destinations</span>
                    </a>
                </div>

                {{-- Main Elevated Search Card --}}
                <div class="hero-search-card">
                    <div class="search-meta-bar">
                        <div class="search-radio-group" id="heroSearchQuickRadios" role="radiogroup" aria-label="Quick trip filter">
                            <button type="button" class="search-radio-pill is-active" data-quick-tab="tours" data-quick-target="#hero-duration" data-quick-value="">
                                <span class="search-radio-dot" aria-hidden="true"></span>
                                <span>All Trips</span>
                            </button>
                            <button type="button" class="search-radio-pill" data-quick-tab="tours" data-quick-target="#hero-duration" data-quick-value="short">
                                <span class="search-radio-dot" aria-hidden="true"></span>
                                <span>Weekend (1–3 Days)</span>
                            </button>
                            <button type="button" class="search-radio-pill" data-quick-tab="tours" data-quick-target="#hero-duration" data-quick-value="medium">
                                <span class="search-radio-dot" aria-hidden="true"></span>
                                <span>Extended (4–6 Days)</span>
                            </button>
                            <button type="button" class="search-radio-pill" data-quick-tab="tours" data-quick-target="#hero-duration" data-quick-value="long">
                                <span class="search-radio-dot" aria-hidden="true"></span>
                                <span>Grand (7+ Days)</span>
                            </button>

                            <button type="button" class="search-radio-pill is-active" data-quick-tab="hotels" data-quick-target="#hero-hotel-rating" data-quick-value="" hidden>
                                <span class="search-radio-dot" aria-hidden="true"></span>
                                <span>All Stays</span>
                            </button>
                            <button type="button" class="search-radio-pill" data-quick-tab="hotels" data-quick-target="#hero-hotel-rating" data-quick-value="5" hidden>
                                <span class="search-radio-dot" aria-hidden="true"></span>
                                <span>5 Star Luxury</span>
                            </button>
                            <button type="button" class="search-radio-pill" data-quick-tab="hotels" data-quick-target="#hero-hotel-rating" data-quick-value="4" hidden>
                                <span class="search-radio-dot" aria-hidden="true"></span>
                                <span>4+ Star Premium</span>
                            </button>
                            <button type="button" class="search-radio-pill" data-quick-tab="hotels" data-quick-target="#hero-hotel-rating" data-quick-value="3" hidden>
                                <span class="search-radio-dot" aria-hidden="true"></span>
                                <span>3+ Star Comfort</span>
                            </button>

                            <button type="button" class="search-radio-pill is-active" data-quick-tab="cabs" data-quick-target="#hero-cab-seats" data-quick-value="" hidden>
                                <span class="search-radio-dot" aria-hidden="true"></span>
                                <span>All Cabs</span>
                            </button>
                            <button type="button" class="search-radio-pill" data-quick-tab="cabs" data-quick-target="#hero-cab-seats" data-quick-value="4" hidden>
                                <span class="search-radio-dot" aria-hidden="true"></span>
                                <span>4+ Seats</span>
                            </button>
                            <button type="button" class="search-radio-pill" data-quick-tab="cabs" data-quick-target="#hero-cab-seats" data-quick-value="6" hidden>
                                <span class="search-radio-dot" aria-hidden="true"></span>
                                <span>6+ Innova / SUV</span>
                            </button>
                            <button type="button" class="search-radio-pill" data-quick-tab="cabs" data-quick-target="#hero-cab-seats" data-quick-value="12" hidden>
                                <span class="search-radio-dot" aria-hidden="true"></span>
                                <span>12+ Tempo</span>
                            </button>
                        </div>

                        <a href="{{ route('tours.index') }}" class="search-meta-pill" id="heroSearchMetaHint">
                            <span>Himalayan Departures</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                    </div>

                    <form action="{{ route('tours.index') }}" method="GET" class="hero-search-bar" id="heroSearchForm">
                        {{-- Panel 1: Tours --}}
                        <div class="hero-search-panels" data-search-panel="tours">
                            <div class="search-field">
                                <span class="search-field-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                </span>
                                <div class="search-field-body">
                                    <label for="hero-destination" class="search-field-label">Destination</label>
                                    <select id="hero-destination" name="destination">
                                        <option value="">All Destinations</option>
                                        @foreach ($allDestinations as $dest)
                                            <option value="{{ $dest->slug }}">{{ $dest->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="search-field">
                                <span class="search-field-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                                </span>
                                <div class="search-field-body">
                                    <label for="hero-category" class="search-field-label">Trip Type</label>
                                    <select id="hero-category" name="category">
                                        <option value="">All Activities</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="search-field">
                                <span class="search-field-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                </span>
                                <div class="search-field-body">
                                    <label for="hero-duration" class="search-field-label">Duration</label>
                                    <select id="hero-duration" name="duration">
                                        <option value="">Any Duration</option>
                                        <option value="short">1 - 3 Days</option>
                                        <option value="medium">4 - 6 Days</option>
                                        <option value="long">7+ Days</option>
                                    </select>
                                </div>
                            </div>

                            <div class="search-field">
                                <span class="search-field-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                </span>
                                <div class="search-field-body">
                                    <label for="hero-budget" class="search-field-label">Budget</label>
                                    <select id="hero-budget" name="max_price">
                                        <option value="">Any Budget</option>
                                        <option value="600">Up to $600</option>
                                        <option value="950">Up to $950</option>
                                        <option value="1300">Up to $1,300</option>
                                        <option value="2000">Up to $2,000</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- Panel 2: Hotels --}}
                        <div class="hero-search-panels" data-search-panel="hotels" hidden>
                            <div class="search-field">
                                <span class="search-field-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                </span>
                                <div class="search-field-body">
                                    <label for="hero-hotel-destination" class="search-field-label">Destination</label>
                                    <select id="hero-hotel-destination" name="destination" disabled>
                                        <option value="">All Destinations</option>
                                        @foreach ($allDestinations as $dest)
                                            <option value="{{ $dest->slug }}">{{ $dest->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="search-field">
                                <span class="search-field-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M3 21V7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14"/><path d="M3 16h18"/></svg>
                                </span>
                                <div class="search-field-body">
                                    <label for="hero-hotel-type" class="search-field-label">Stay Type</label>
                                    <select id="hero-hotel-type" name="property_type" disabled>
                                        <option value="">All Stays</option>
                                        @foreach (\App\Models\Hotel::PROPERTY_TYPES as $typeKey => $typeLabel)
                                            <option value="{{ $typeKey }}">{{ $typeLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="search-field">
                                <span class="search-field-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                </span>
                                <div class="search-field-body">
                                    <label for="hero-hotel-rating" class="search-field-label">Star Rating</label>
                                    <select id="hero-hotel-rating" name="star_rating" disabled>
                                        <option value="">Any Rating</option>
                                        <option value="5">5 Star Luxury</option>
                                        <option value="4">4+ Star Premium</option>
                                        <option value="3">3+ Star Comfort</option>
                                    </select>
                                </div>
                            </div>

                            <div class="search-field">
                                <span class="search-field-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M6 3h12"/><path d="M6 8h12"/><path d="m6 13 8.5 8"/><path d="M6 13h3"/><path d="M9 13c6.667 0 6.667-10 0-10"/></svg>
                                </span>
                                <div class="search-field-body">
                                    <label for="hero-hotel-budget" class="search-field-label">Per Night</label>
                                    <select id="hero-hotel-budget" name="max_price" disabled>
                                        <option value="">Any Tariff</option>
                                        <option value="4000">Up to ₹4,000</option>
                                        <option value="7500">Up to ₹7,500</option>
                                        <option value="12000">Up to ₹12,000</option>
                                        <option value="20000">Up to ₹20,000</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- Panel 3: Cabs --}}
                        <div class="hero-search-panels" data-search-panel="cabs" hidden>
                            <div class="search-field">
                                <span class="search-field-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                </span>
                                <div class="search-field-body">
                                    <label for="hero-cab-location" class="search-field-label">Pickup Hub</label>
                                    <select id="hero-cab-location" name="location" disabled>
                                        <option value="">All Pickup Hubs</option>
                                        <option value="Shimla">Shimla</option>
                                        <option value="Manali">Manali</option>
                                        <option value="Dharamshala">Dharamshala</option>
                                        <option value="Chandigarh">Chandigarh</option>
                                        <option value="Dalhousie">Dalhousie</option>
                                        <option value="Spiti">Spiti Valley</option>
                                    </select>
                                </div>
                            </div>

                            <div class="search-field">
                                <span class="search-field-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M5 17h14v-5l-2-5H7L5 12v5Z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg>
                                </span>
                                <div class="search-field-body">
                                    <label for="hero-cab-category" class="search-field-label">Vehicle Type</label>
                                    <select id="hero-cab-category" name="category" disabled>
                                        <option value="">All Vehicles</option>
                                        @foreach (\App\Models\Cab::CATEGORIES as $catKey => $catLabel)
                                            <option value="{{ $catKey }}">{{ $catLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="search-field">
                                <span class="search-field-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                </span>
                                <div class="search-field-body">
                                    <label for="hero-cab-seats" class="search-field-label">Seats Needed</label>
                                    <select id="hero-cab-seats" name="seats" disabled>
                                        <option value="">Any Capacity</option>
                                        <option value="4">4+ Seats (Sedan / SUV)</option>
                                        <option value="6">6+ Seats (Innova / Ertiga)</option>
                                        <option value="12">12+ Seats (Tempo Traveller)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="search-field">
                                <span class="search-field-icon">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M6 3h12"/><path d="M6 8h12"/><path d="m6 13 8.5 8"/><path d="M6 13h3"/><path d="M9 13c6.667 0 6.667-10 0-10"/></svg>
                                </span>
                                <div class="search-field-body">
                                    <label for="hero-cab-budget" class="search-field-label">Daily Rate</label>
                                    <select id="hero-cab-budget" name="max_price" disabled>
                                        <option value="">Any Tariff</option>
                                        <option value="3000">Up to ₹3,000 / day</option>
                                        <option value="4500">Up to ₹4,500 / day</option>
                                        <option value="6500">Up to ₹6,500 / day</option>
                                        <option value="9000">Up to ₹9,000 / day</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="hero-search-submit" aria-label="Search">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <span class="hero-search-submit-label">Search</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <section class="categories-section" id="tourCategories" aria-label="Tour Categories">
        <div class="container">
            <div class="categories-head-center">
                <span class="section-script">Wonderful Place For You</span>
                <h2 class="section-title">Tour Categories</h2>
            </div>
        </div>

        @if ($sliderCategories->isNotEmpty())
            <div class="categorySlider th-category-slider" id="categorySlider" data-interval="4500" tabindex="0">
                <div class="category-slider-viewport">
                    <div class="category-slider-track">
                        @foreach ($sliderCategories as $category)
                            <div class="category-slide">
                                <a href="{{ route('tours.index', ['category' => $category->slug]) }}"
                                   class="category-card single"
                                   data-category-slug="{{ $category->slug }}"
                                   draggable="false"
                                   aria-label="Explore {{ $category->name }} Tours">
                                    <div class="box-img global-img">
                                        <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}" loading="lazy" draggable="false">
                                        <span class="category-tour-pill brush-pill">{{ $category->tours_count }} {{ $category->tours_count === 1 ? 'Tour' : 'Tours' }}</span>
                                    </div>
                                    <div class="category-card-caption">
                                        <h3 class="box-title title">{{ $category->name }}</h3>
                                        <span class="category-explore-link">
                                            <span>Explore Tours</span>
                                            <svg viewBox="0 0 24 24" fill="currentColor" width="15" height="15" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                        </span>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="category-slider-controls">
                    <button type="button" class="category-nav-btn" id="categoryPrevBtn" aria-label="Previous tour categories">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="17" height="17" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>
                    <div class="slider-pagination" id="categorySliderDots" role="tablist" aria-label="Tour categories pagination"></div>
                    <button type="button" class="category-nav-btn" id="categoryNextBtn" aria-label="Next tour categories">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="17" height="17" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                </div>
            </div>
        @endif
    </section>
    <section class="destinations-section" id="destinations" aria-label="Popular Destinations">
        <div class="dest-decor-route" aria-hidden="true">
            <img src="{{ asset('images/decor/location-route-line.png') }}" alt="" loading="lazy">
        </div>
        <div class="container">
            <div class="section-head-split dest-head">
                <div class="section-head-content">
                    <span class="section-script">Top Destination</span>
                    <h2 class="section-title">Popular Destination</h2>
                </div>
                <div class="dest-head-meta">
                    <a href="{{ route('destinations.index') }}" class="btn dest-view-all-link">
                        <span>Explore All Destinations</span>
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                    </a>
                </div>
            </div>

            @if ($popularDestinations->isNotEmpty())
                @php
                    $featuredSlug = 'manali';
                    $featuredDestination = $popularDestinations->firstWhere('slug', $featuredSlug) ?? $popularDestinations->first();
                    $otherDestinations = $popularDestinations->reject(fn ($d) => $d->id === $featuredDestination?->id);
                    $orderedDestinations = ($featuredDestination ? collect([$featuredDestination])->concat($otherDestinations) : $popularDestinations)->take(5);

                    $destMeta = [
                        'manali' => [
                            'region' => 'Kullu Valley',
                            'tagline' => 'Snow-clad Solang peaks, Rohtang Pass, deodar pine groves & vibrant riverside cafes.',
                            'badge' => 'Top Mountain Haven',
                        ],
                        'spiti-valley' => [
                            'region' => 'Trans-Himalayas',
                            'tagline' => 'Ancient cliffside monasteries, cold desert canyons & turquoise Chandratal Lake.',
                            'badge' => 'Cold Desert Wonder',
                        ],
                        'shimla' => [
                            'region' => 'Southern Himachal',
                            'tagline' => 'Colonial British architecture, Kalka-Shimla heritage toy train & pine-cloaked ridge walks.',
                            'badge' => 'Queen of Hills',
                        ],
                        'dharamshala' => [
                            'region' => 'Kangra Valley',
                            'tagline' => 'Tibetan spiritual sanctuary, home to the Dalai Lama, surrounded by Dhauladhar peaks.',
                            'badge' => 'Spiritual Retreat',
                        ],
                        'kasol' => [
                            'region' => 'Parvati Valley',
                            'tagline' => 'Riverside pine trails, bohemian mountain culture & the scenic Kheerganga hot springs trek.',
                            'badge' => 'Valley of Gods',
                        ],
                        'kinnaur' => [
                            'region' => 'Indo-Tibetan Border',
                            'tagline' => 'Sangla Valley apple orchards, Kamru Fort & sacred sunrise views of Kinnaur Kailash.',
                            'badge' => 'Sacred Frontier',
                        ],
                        'khajjiar' => [
                            'region' => 'Chamba District',
                            'tagline' => 'The Mini Switzerland of India featuring a saucer-shaped meadow and floating island lake.',
                            'badge' => 'Alpine Meadow',
                        ],
                        'dalhousie' => [
                            'region' => 'Dhauladhar Foothills',
                            'tagline' => 'Misty Victorian hill town set across five pine-clad hills with panoramic valley vistas.',
                            'badge' => 'Colonial Charm',
                        ],
                        'bir-billing' => [
                            'region' => 'Kangra District',
                            'tagline' => 'World-renowned paragliding capital, serene Buddhist monasteries & tea gardens.',
                            'badge' => 'Aero Sports Hub',
                        ],
                        'tirthan-valley' => [
                            'region' => 'Great Himalayan NP',
                            'tagline' => 'Untouched trout streams, traditional Kathkuni wooden cottages & Serolsar Lake.',
                            'badge' => 'Eco Sanctuary',
                        ],
                        'kullu' => [
                            'region' => 'Beas River Valley',
                            'tagline' => 'White-water river rafting, ancient wooden pagoda temples & authentic Himachali craft.',
                            'badge' => 'Valley of Gods',
                        ],
                        'chamba' => [
                            'region' => 'Ravi River Valley',
                            'tagline' => 'Centuries-old Lakshmi Narayan temples, miniature pahari paintings & royal history.',
                            'badge' => 'Ancient Heritage',
                        ],
                        'maldives' => [
                            'region' => 'Indian Ocean',
                            'tagline' => 'Crystal lagoons, secluded atolls & luxury overwater villas crafted for pure escapism.',
                            'badge' => 'Curated Spotlight',
                        ],
                        'greece' => [
                            'region' => 'Mediterranean',
                            'tagline' => 'Whitewashed Aegean calderas, cobalt blue waters & vibrant ancient culture.',
                            'badge' => 'Coastal Odyssey',
                        ],
                        'thailand' => [
                            'region' => 'Southeast Asia',
                            'tagline' => 'Emerald limestone archipelagos, golden temples & tranquil island hideaways.',
                            'badge' => 'Tropical Haven',
                        ],
                        'switzerland' => [
                            'region' => 'Central Europe',
                            'tagline' => 'Majestic alpine summits, turquoise glacial lakes & scenic mountain chalets.',
                            'badge' => 'Alpine Splendor',
                        ],
                        'italy' => [
                            'region' => 'Southern Europe',
                            'tagline' => 'Sun-drenched Amalfi coastal cliffs, iconic canals & timeless cultural charm.',
                            'badge' => 'Timeless Heritage',
                        ],
                    ];
                @endphp

                <div class="editorial-dest-showcase" id="destShowcase">
                    @foreach ($orderedDestinations as $index => $destination)
                        @php
                            $isPrimaryLeft = $index === 0;
                            $isSecondaryLarge = in_array($index, [2, 3], true);
                            $isLargeCard = $isPrimaryLeft || $isSecondaryLarge;
                            $meta = $destMeta[$destination->slug] ?? [
                                'region' => $destination->country ?? 'Global Journey',
                                'tagline' => $destination->description ?? 'Bespoke travel itineraries crafted for discerning explorers.',
                                'badge' => 'Top Pick',
                            ];
                        @endphp

                        <a href="{{ route('destinations.show', $destination) }}"
                           class="editorial-dest-card editorial-dest-card--bento-{{ $index }} {{ $isLargeCard ? 'is-bento-large' : 'is-bento-compact' }}"
                           data-destination-slug="{{ $destination->slug }}"
                           aria-label="Explore {{ $destination->name }}">
                            <div class="dest-card-media">
                                <img src="{{ $destination->imageUrl() }}" alt="{{ $destination->name }}" loading="lazy" class="dest-card-img">
                                <div class="dest-card-overlay"></div>
                            </div>

                            <div class="dest-card-header">
                                <span class="dest-card-meta-pill brush-pill">
                                    <span class="dest-card-region">{{ $meta['region'] }}</span>
                                </span>
                                <span class="dest-card-listings-badge brush-pill brush-pill--dark">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span>{{ $destination->displayListingsCount() }}</span>
                                </span>
                            </div>

                            <div class="dest-card-body">
                                <h3 class="dest-card-name">{{ $destination->name }}</h3>

                                @if ($isPrimaryLeft && !empty($meta['tagline']))
                                    <p class="dest-card-tagline">{{ $meta['tagline'] }}</p>
                                @endif

                                <div class="dest-card-action">
                                    <span class="dest-action-label">{{ $isLargeCard ? 'Explore Destination' : 'Explore' }}</span>
                                    <span class="dest-action-arrow">
                                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="dest-decor-traveler" aria-hidden="true">
            <img src="{{ asset('images/decor/traveler-girl-bag.png') }}" alt="" loading="lazy">
        </div>
    </section>

    <section class="about-section ai-planner-section" id="plan-trip" aria-label="Plan Your Trip With Us">
        <div class="plan-mountain-bg" aria-hidden="true">
            <img src="{{ asset('images/decor/mountain-line-art.svg') }}" alt="" loading="lazy">
        </div>
        <div class="plan-girl-left-decor" aria-hidden="true">
            <img src="{{ asset('images/decor/himachali-girl-dhattu.png') }}" alt="" loading="lazy">
        </div>

        <div class="container">
            <div class="plan-showcase-wrap">
                <div class="plan-hero-row">
                    <div class="plan-intro-col">
                        <span class="section-script">{{ $siteSettings['about_subtitle'] ?? "Let's Go Together" }}</span>
                        <h2 class="section-title plan-heading">{{ $siteSettings['about_title'] ?? 'Plan Your Trip With Us' }}</h2>
                        <p class="plan-lead">{{ $siteSettings['about_description'] ?? 'From alpine peaks to hidden turquoise coves, our travel specialists design every itinerary around comfort, authentic local culture, and seamless logistics from touchdown to return.' }}</p>

                        <div class="plan-action-bar">
                            <a href="{{ route('contact.create') }}" class="btn btn-cyan plan-cta-btn">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                <span>Contact Us</span>
                            </a>
                            <a href="{{ route('tours.index') }}" class="btn btn-outline-soft plan-explore-btn">
                                <span>Explore Tours</span>
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                            </a>
                        </div>

                        <div class="plan-route-decor" aria-hidden="true">
                            <img src="{{ asset('images/decor/location-route-line.png') }}" alt="" loading="lazy">
                        </div>
                    </div>

                    <div class="plan-visual-stage">
                        <div class="plan-camera-decor" aria-hidden="true">
                            <img src="{{ asset('images/decor/camera-route-line.png') }}" alt="" loading="lazy">
                        </div>
                        <img src="{{ asset('images/decor/traveler-couple.png') }}?v=2"
                             alt="Himachali mountain guides and travelers"
                             class="plan-couple-img"
                             loading="lazy">
                    </div>
                </div>

                <div class="plan-pillars-grid">
                    <div class="plan-pillar-item">
                        <div class="plan-pillar-metric">{{ $siteSettings['stat_1_value'] ?? '12' }}<span class="plan-pillar-accent">+ Years</span></div>
                        <div class="plan-pillar-label">Years Crafting Journeys</div>
                        <p class="plan-pillar-desc">Smart pacing, seamless route logistics &amp; 100% handpicked boutique stays tailored around you.</p>
                    </div>

                    <div class="plan-pillar-item">
                        <div class="plan-pillar-metric">{{ $siteSettings['about_feature_1_title'] ?? 'Curated Mountain Stays' }}</div>
                        <div class="plan-pillar-label">Tailored Luxury • Private Departures</div>
                        <p class="plan-pillar-desc">{{ $siteSettings['about_feature_1_text'] ?? 'Handpicked boutique stays, private transfers, and flexible schedules tailored around your pace.' }}</p>
                    </div>

                    <div class="plan-pillar-item">
                        <div class="plan-pillar-metric">{{ $siteSettings['about_feature_2_title'] ?? 'Certified Mountain Guides' }}</div>
                        <div class="plan-pillar-label">Expert Insights • 24/7 Local Support</div>
                        <p class="plan-pillar-desc">{{ $siteSettings['about_feature_2_text'] ?? 'Certified regional experts who unlock local stories, hidden viewpoints, and worry-free exploration.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="tours-section" id="packages" aria-label="Popular Tour Packages">
        <div class="container">
            <div class="section-head-split tours-header">
                <div class="section-head-content">
                    <span class="section-script">Best Place For You</span>
                    <h2 class="section-title">Popular Tour Packages</h2>
                </div>
                <div class="tours-header-meta">
                    <div class="tours-guarantee-badge">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                        <span>Best Price & Quality Guaranteed</span>
                    </div>
                    <a href="{{ route('tours.index') }}" class="btn tours-all-link">
                        <span>View All Packages</span>
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                    </a>
                </div>
            </div>

            @if ($featuredTours->isNotEmpty())
                @php
                    $packageMeta = [
                        'spiti-valley-high-altitude-expedition' => [
                            'tag' => 'Trans-Himalayan Circuit',
                            'highlight' => 'Flagship Expedition',
                            'summary' => 'Cold desert mountain passes, ancient Key Gompa, Hikkim post office, and stargazing beside Chandratal Lake.',
                        ],
                        'manali-rohtang-pass-alpine-escape' => [
                            'tag' => 'Alpine Snow Escapes',
                            'highlight' => 'Signature Valley Tour',
                            'summary' => 'Snow-clad Rohtang Pass, Solang adventures, deodar cedar resorts, and peaceful Old Manali riverside strolls.',
                        ],
                        'shimla-colonial-heritage-toy-train' => [
                            'tag' => 'Colonial Heritage',
                            'highlight' => 'Heritage Odyssey',
                            'summary' => 'Historic UNESCO Kalka-Shimla mountain rail, Viceregal Lodge, Christ Church, and panoramic pine-cloaked Kufri.',
                        ],
                        'dharamshala-mcleodganj-spiritual-retreat' => [
                            'tag' => 'Spiritual Sanctuary',
                            'highlight' => 'Cultural Retreat',
                            'summary' => 'Tsuglagkhang Dalai Lama temple, serene Norbulingka art institute, Bhagsu falls, and lush Kangra tea gardens.',
                        ],
                        'kasol-kheerganga-trekking-odyssey' => [
                            'tag' => 'Parvati Valley Trails',
                            'highlight' => 'Trekking Journey',
                            'summary' => 'Riverside deodar trails, Kheerganga natural sulphur hot springs, campfire stargazing, and Tosh village.',
                        ],
                        'bir-billing-paragliding-tibetan-culture' => [
                            'tag' => 'Himalayan Aero Sports',
                            'highlight' => 'Adventure Tour',
                            'summary' => 'Tandem paragliding from Billing launch site, Chokling Tibetan monastery, and serene tea garden sunsets.',
                        ],
                        'kinnaur-sangla-kalpa-odyssey' => [
                            'tag' => 'Kinnaur Kailash Circuit',
                            'highlight' => 'Bespoke Expedition',
                            'summary' => 'Sangla Valley apple orchards, Kamru Fort, Chitkul border village, and sacred Kinnaur Kailash sunrise glow.',
                        ],
                        'dalhousie-khajjiar-mini-switzerland-tour' => [
                            'tag' => 'Mini Switzerland Meadow',
                            'highlight' => 'Scenic Family Escape',
                            'summary' => 'Fairytale saucer meadow of Khajjiar, Kalatop wildlife sanctuary pine walks, and Victorian colonial elegance.',
                        ],
                        'tirthan-valley-great-himalayan-national-park' => [
                            'tag' => 'Pristine Eco Valley',
                            'highlight' => 'Offbeat Sanctuary',
                            'summary' => 'Crystal trout streams, handcrafted deodar cottages, Serolsar Lake hike, and Great Himalayan National Park.',
                        ],
                        'greece-tour-package' => [
                            'tag' => 'Mediterranean Odyssey',
                            'highlight' => 'Flagship Journey',
                            'summary' => 'Private caldera departures, cobalt Aegean sailing, and handpicked boutique cliffside chalets.',
                        ],
                        'italy-coast-sail-package' => [
                            'tag' => 'Coastal Sailing',
                            'highlight' => 'Scenic Voyage',
                            'summary' => 'Luxury catamaran charters along sun-drenched Amalfi cliffs and historic maritime harbors.',
                        ],
                        'switzerland-alpine-escape' => [
                            'tag' => 'Alpine Wonders',
                            'highlight' => 'Mountain Expedition',
                            'summary' => 'Panoramic Swiss summits, turquoise glacial lakes, and secluded high-altitude chalets.',
                        ],
                        'maldives-lagoon-retreat' => [
                            'tag' => 'Island Sanctuary',
                            'highlight' => 'Luxury Island Retreat',
                            'summary' => 'Crystal turquoise atolls, private overwater pavilions, and serene coral reef discovery.',
                        ],
                    ];
                @endphp

                <div class="pkg-showcase-grid" id="packagesShowcase">
                    @foreach ($featuredTours->take(5) as $index => $tour)
                        @php
                            $isFeaturedPackage = $loop->first;
                            $meta = $packageMeta[$tour->slug] ?? [
                                'tag' => $tour->destination ? $tour->destination->name : 'Curated Departure',
                                'highlight' => $isFeaturedPackage ? 'Featured Journey' : 'Signature Tour',
                                'summary' => $tour->summary ?? 'Handcrafted itinerary curated for unforgettable memories and seamless comfort.',
                            ];
                            $packageUrl = route('tours.show', $tour);
                        @endphp

                        @if ($isFeaturedPackage)
                            <article class="pkg-card pkg-card--hero" data-package-slug="{{ $tour->slug }}">
                                <a href="{{ $packageUrl }}" class="pkg-hero-bg-link" aria-label="{{ $tour->title }}">
                                    <img src="{{ $tour->imageUrl() }}" alt="{{ $tour->title }}" loading="lazy" class="pkg-card-img">
                                    <div class="pkg-hero-overlay"></div>
                                </a>

                                <div class="pkg-hero-top">
                                    @if ($tour->destination)
                                        <span class="pkg-dest-badge brush-pill">{{ $tour->destination->name }}</span>
                                    @endif
                                    <span class="pkg-rating-badge brush-pill brush-pill--dark" aria-label="{{ $tour->rating }} out of 5 stars">
                                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                        <span>{{ number_format((float) $tour->rating, 1) }}</span>
                                    </span>
                                </div>

                                <div class="pkg-hero-content">
                                    <div class="pkg-card-meta pkg-card-meta--light">
                                        <span class="pkg-duration">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                            <span>{{ $tour->displayDuration() }}</span>
                                        </span>
                                        @if ($tour->tourType)
                                            <span class="pkg-meta-dot" aria-hidden="true"></span>
                                            <span class="pkg-type">{{ $tour->tourType->name }}</span>
                                        @endif
                                    </div>

                                    <h3 class="pkg-hero-title">
                                        <a href="{{ $packageUrl }}">{{ $tour->title }}</a>
                                    </h3>

                                    @if (!empty($meta['summary']))
                                        <p class="pkg-hero-summary">{{ $meta['summary'] }}</p>
                                    @endif

                                    <div class="pkg-card-footer pkg-card-footer--hero">
                                        <div class="pkg-price-group">
                                            <span class="pkg-price-label">From</span>
                                            <div class="pkg-price-row">
                                                <span class="pkg-currency">₹</span>
                                                <span class="pkg-val">{{ number_format((float) $tour->price, 0) }}</span>
                                                <span class="pkg-unit">/ Person</span>
                                            </div>
                                        </div>

                                        <a href="{{ $packageUrl }}" class="pkg-book-link" aria-label="Book {{ $tour->title }}">
                                            <span>Book Now</span>
                                            <svg viewBox="0 0 24 24" fill="currentColor" width="16" height="16" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @else
                            <article class="pkg-card pkg-card--compact" data-package-slug="{{ $tour->slug }}">
                                <a href="{{ $packageUrl }}" class="pkg-compact-media" aria-label="{{ $tour->title }}">
                                    <img src="{{ $tour->imageUrl() }}" alt="{{ $tour->title }}" loading="lazy" class="pkg-card-img">
                                    @if ($tour->destination)
                                        <span class="pkg-compact-dest brush-pill">{{ $tour->destination->name }}</span>
                                    @endif
                                    <span class="pkg-compact-rating brush-pill brush-pill--dark" aria-label="{{ $tour->rating }} out of 5 stars">
                                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                        <span>{{ number_format((float) $tour->rating, 1) }}</span>
                                    </span>
                                </a>

                                <div class="pkg-card-body">
                                    <div class="pkg-card-main">
                                        <div class="pkg-card-meta">
                                            <span class="pkg-duration">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                                <span>{{ $tour->displayDuration() }}</span>
                                            </span>
                                        </div>

                                        <h3 class="pkg-card-title">
                                            <a href="{{ $packageUrl }}">{{ $tour->title }}</a>
                                        </h3>
                                    </div>

                                    <div class="pkg-card-footer">
                                        <div class="pkg-price-group">
                                            <div class="pkg-price-row">
                                                <span class="pkg-currency">₹</span>
                                                <span class="pkg-val">{{ number_format((float) $tour->price, 0) }}</span>
                                                <span class="pkg-unit">/ Person</span>
                                            </div>
                                        </div>

                                        <a href="{{ $packageUrl }}" class="pkg-book-link" aria-label="Book {{ $tour->title }}">
                                            <span>Book Now</span>
                                            <svg viewBox="0 0 24 24" fill="currentColor" width="15" height="15" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="gallery-section" id="gallery" aria-label="Recent Gallery">
        <div class="container">
            <div class="section-head-split gallery-header">
                <div class="section-head-content">
                    <span class="section-script">Make Your Tour More Pleasure</span>
                    <h2 class="section-title">Recent Gallery</h2>
                </div>
                <div class="gallery-header-meta">
                    <div class="gallery-curated-badge">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                            <circle cx="12" cy="13" r="4"/>
                        </svg>
                        <span>Curated Traveler Captures</span>
                    </div>
                    <p class="gallery-header-desc">
                        Authentic perspectives and unforgettable vistas captured across our global expeditions.
                    </p>
                </div>
            </div>

            @if ($galleryItems->isNotEmpty())
                @php
                    $totalItems = $galleryItems->count();
                @endphp

                <div class="editorial-gallery-showcase {{ $totalItems === 1 ? 'editorial-gallery-showcase--single' : '' }}" id="editorialGallery">
                    @foreach ($galleryItems as $index => $item)
                        @php
                            $isFeatured = ($index === 0);
                            $cardModifier = 'gallery-mosaic-card--idx-' . $index;
                        @endphp

                        <button type="button"
                                class="gallery-mosaic-card"
                                data-lightbox-src="{{ $item->imageUrl() }}"
                                data-lightbox-title="{{ $item->title }}"
                                data-lightbox-location="{{ $item->location ?? '' }}"
                                aria-label="Open photo: {{ $item->title }}">
                            
                            <div class="gallery-mosaic-media">
                                <img src="{{ $item->imageUrl() }}" 
                                     alt="{{ $item->title }}" 
                                     loading="lazy" 
                                     class="gallery-mosaic-img">
                                <div class="gallery-mosaic-overlay"></div>
                            </div>

                            <div class="gallery-mosaic-top">
                                @if ($item->location)
                                    <span class="gallery-mosaic-location">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                        <span>{{ $item->location }}</span>
                                    </span>
                                @else
                                    <span class="gallery-mosaic-location">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg>
                                        <span>OmTravel Gallery</span>
                                    </span>
                                @endif

                                <span class="gallery-mosaic-zoom-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="8" y1="11" x2="14" y2="11"/><line x1="11" y1="8" x2="11" y2="14"/></svg>
                                </span>
                            </div>

                            <div class="gallery-mosaic-bottom">
                                <h3 class="gallery-mosaic-title">{{ $item->title }}</h3>
                                <span class="gallery-mosaic-hint">
                                    <span>Expand Capture</span>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
                                </span>
                            </div>
                        </button>
                    @endforeach
                </div>

                <div class="gallery-footer-bar">
                    <div class="gallery-tagline-badge">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/><line x1="4" y1="22" x2="4" y2="15"/></svg>
                        <span>Tag your adventures with <strong>#OmTravelMoments</strong> for a chance to be featured</span>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="stats-section" id="statistics" aria-label="Company Statistics">
        <div class="container">
            <div class="editorial-stats-ribbon">
                @php
                    $statSubtitles = [
                        1 => 'Crafting bespoke journeys',
                        2 => 'Client loyalty & repeat journeys',
                        3 => 'Worldwide guided expeditions',
                        4 => 'Verified memories created',
                    ];
                @endphp

                @for ($i = 1; $i <= 4; $i++)
                    @php
                        $val = $siteSettings['stat_'.$i.'_value'] ?? '';
                        $label = $siteSettings['stat_'.$i.'_label'] ?? '';
                        $sub = $statSubtitles[$i] ?? '';
                    @endphp

                    <div class="editorial-stat-card">
                        <div class="stat-number-wrap">
                            <span class="stat-val-number stat-value" data-stat-value="{{ $val }}">{{ $val }}</span>
                        </div>
                        <h3 class="stat-metric-label">{{ $label }}</h3>
                        @if ($sub)
                            <p class="stat-metric-sub">{{ $sub }}</p>
                        @endif
                    </div>
                @endfor
            </div>
        </div>
    </section>

    <section class="guides-section" id="guides" aria-label="Tour Guides">
        <div class="container">
            <div class="section-head-split guides-header">
                <div class="section-head-content">
                    <span class="section-script">Meet with Guide</span>
                    <h2 class="section-title">Tour Guide</h2>
                </div>
                <div class="guides-header-meta">
                    <div class="guides-curated-badge">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                        <span>Certified Expedition Leaders</span>
                    </div>
                    <p class="guides-header-desc">
                        Seasoned Himalayan naturalists, certified mountaineers, and native cultural storytellers dedicated to safe, deeply enriching journeys.
                    </p>
                </div>
            </div>

            @if ($guides->isNotEmpty())
                <div class="guides-grid" id="guidesGrid">
                    @foreach ($guides as $guide)
                        <article class="guide-card {{ $loop->index >= 4 ? 'is-hidden-slide' : '' }}">
                            <div class="guide-card-media">
                                <img src="{{ $guide->photoUrl() }}" alt="{{ $guide->name }}" loading="lazy" class="guide-card-img">
                                <div class="guide-card-overlay"></div>
                            </div>

                            <div class="guide-card-top">
                                <span class="guide-certified-pill">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                        <path d="m9 12 2 2 4-4"/>
                                    </svg>
                                    <span>Certified</span>
                                </span>
                            </div>

                            <div class="guide-card-body">
                                <span class="guide-role">{{ $guide->role }}</span>
                                <h3 class="guide-name">{{ $guide->name }}</h3>
                                <div class="guide-socials" aria-label="Connect with {{ $guide->name }}">
                                    @if ($guide->facebook_url)
                                        <a href="{{ $guide->facebook_url }}" class="social-circle" aria-label="{{ $guide->name }} Facebook" target="_blank" rel="noopener noreferrer">
                                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                                        </a>
                                    @endif
                                    @if ($guide->twitter_url)
                                        <a href="{{ $guide->twitter_url }}" class="social-circle" aria-label="{{ $guide->name }} Twitter / X" target="_blank" rel="noopener noreferrer">
                                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M22 5.92a8.24 8.24 0 0 1-2.36.65 4.12 4.12 0 0 0 1.81-2.27 8.22 8.22 0 0 1-2.61 1 4.1 4.1 0 0 0-7 3.74A11.65 11.65 0 0 1 3.39 4.7a4.1 4.1 0 0 0 1.27 5.48 4.07 4.07 0 0 1-1.86-.51v.05a4.11 4.11 0 0 0 3.29 4.02 4.1 4.1 0 0 1-1.85.07 4.11 4.11 0 0 0 3.83 2.85A8.23 8.23 0 0 1 2 18.39a11.62 11.62 0 0 0 6.29 1.84c7.55 0 11.67-6.25 11.67-11.67 0-.18 0-.35-.01-.53A8.35 8.35 0 0 0 22 5.92z"/></svg>
                                        </a>
                                    @endif
                                    @if ($guide->instagram_url)
                                        <a href="{{ $guide->instagram_url }}" class="social-circle" aria-label="{{ $guide->name }} Instagram" target="_blank" rel="noopener noreferrer">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/></svg>
                                        </a>
                                    @endif
                                    @if ($guide->linkedin_url)
                                        <a href="{{ $guide->linkedin_url }}" class="social-circle" aria-label="{{ $guide->name }} LinkedIn" target="_blank" rel="noopener noreferrer">
                                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M6.94 5a2 2 0 1 1-4-.002 2 2 0 0 1 4 .002zM7 8.48H3V21h4V8.48zm6.32 0H9.34V21h3.94v-6.57c0-3.66 4.77-4 4.77 0V21H22v-7.93c0-6.17-7.06-5.94-8.72-2.91l.04-1.68z"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="carousel-dots guides-dots" id="guideDots"></div>

                <div class="guides-trust-bar">
                    <div class="guides-trust-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                        <span>Wilderness & First-Aid Certified</span>
                    </div>
                    <span class="guides-trust-dot">•</span>
                    <div class="guides-trust-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
                        <span>Native Multilingual Navigators</span>
                    </div>
                    <span class="guides-trust-dot">•</span>
                    <div class="guides-trust-item">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <span>4.9 / 5 Guest Satisfaction Rating</span>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="testimonials-section" id="testimonials" aria-label="Client Testimonials">
        <div class="container">
            <div class="section-head-split testimonials-header">
                <div class="section-head-content">
                    <span class="section-script">Testimonial</span>
                    <h2 class="section-title">What Client Say About us</h2>
                </div>
                <div class="testimonials-header-meta">
                    <div class="testimonials-score-badge">
                        <svg viewBox="0 0 24 24" fill="#FFB800"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <strong>4.9 / 5.0</strong>
                        <span>1,420+ Verified Traveler Reviews</span>
                    </div>
                    <p class="testimonials-header-desc">
                        Real reflections and candid memories from travelers who explored the mountains of Himachal Pradesh with OmTravel.
                    </p>
                </div>
            </div>

            @if ($testimonials->isNotEmpty())
                <div class="testimonials-carousel-wrap">
                    <div class="testimonials-grid" id="testimonialsGrid">
                        @foreach ($testimonials as $testimonial)
                            <article class="testimonial-card {{ $loop->index === 1 ? 'is-center-card' : '' }} {{ $loop->index >= 3 ? 'is-hidden-slide' : '' }}">
                                <span class="testimonial-watermark" aria-hidden="true">&ldquo;</span>

                                <div class="testimonial-top-row">
                                    <div class="testimonial-rating-capsule" aria-label="{{ $testimonial->rating }} out of 5 stars">
                                        <span class="stars-row">
                                            @for ($s = 0; $s < $testimonial->rating; $s++)
                                                <svg viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                            @endfor
                                        </span>
                                        <span class="testimonial-score-val">{{ number_format((float) $testimonial->rating, 1) }}</span>
                                    </div>

                                    <span class="testimonial-verified-badge">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                                        <span>Verified</span>
                                    </span>
                                </div>

                                <blockquote class="testimonial-quote-wrap">
                                    <p class="testimonial-quote">&ldquo;{{ $testimonial->quote }}&rdquo;</p>
                                </blockquote>

                                <div class="testimonial-footer">
                                    <div class="testimonial-author">
                                        <img src="{{ $testimonial->avatarUrl() }}" alt="{{ $testimonial->client_name }}" class="testimonial-avatar" loading="lazy">
                                        <div class="testimonial-author-meta">
                                            <h3 class="testimonial-name">{{ $testimonial->client_name }}</h3>
                                            <div class="testimonial-role">{{ $testimonial->client_role }}</div>
                                        </div>
                                    </div>
                                    <span class="testimonial-trip-tag">Verified Traveler</span>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="testimonial-nav-bar">
                        <button type="button" class="testimonial-nav-arrow testimonial-nav-prev" id="testimonialPrevBtn" aria-label="Previous testimonial">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                        </button>

                        <div class="carousel-dots testimonial-dots-strip" id="testimonialDots"></div>

                        <button type="button" class="testimonial-nav-arrow testimonial-nav-next" id="testimonialNextBtn" aria-label="Next testimonial">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="partners-section" aria-label="Brand Partnerships">
        <div class="container">
            <div class="partners-header">
                <span class="partners-eyebrow">Trusted by Global Expeditions &amp; Luxury Travel Networks</span>
            </div>

            <div class="partners-strip" role="list">
                <div class="partner-brand-item" role="listitem">
                    <div class="partner-icon-wrap" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M3 20l6-12 4 7 3-5 5 10H3z"/></svg>
                    </div>
                    <span class="partner-brand-name">AlpinePeak</span>
                </div>

                <div class="partner-brand-item" role="listitem">
                    <div class="partner-icon-wrap" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 17l16 0M6 17L12 4l6 13M12 4v13"/></svg>
                    </div>
                    <span class="partner-brand-name">CoralVoyage</span>
                </div>

                <div class="partner-brand-item" role="listitem">
                    <div class="partner-icon-wrap" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="9"/><polygon points="15.5 8.5 13 13 8.5 15.5 11 11 15.5 8.5"/></svg>
                    </div>
                    <span class="partner-brand-name">Wanderlust</span>
                </div>

                <div class="partner-brand-item" role="listitem">
                    <div class="partner-icon-wrap" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 21v-9m0 0c-3-4-7-3-8 0 3 0 6 1 8 0zm0 0c3-4 7-3 8 0-3 0-6 1-8 0z"/><path d="M5 21h14"/></svg>
                    </div>
                    <span class="partner-brand-name">PalmIsland</span>
                </div>

                <div class="partner-brand-item" role="listitem">
                    <div class="partner-icon-wrap" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="4"/><path d="M12 3v2m0 14v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M3 12h2m14 0h2"/></svg>
                    </div>
                    <span class="partner-brand-name">SunTrail</span>
                </div>

                <div class="partner-brand-item" role="listitem">
                    <div class="partner-icon-wrap" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M22 2L11 13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    </div>
                    <span class="partner-brand-name">SkyPass</span>
                </div>

                <div class="partner-brand-item" role="listitem">
                    <div class="partner-icon-wrap" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M2 14c2-2 4-2 6 0s4 2 6 0 4-2 6 0M2 19c2-2 4-2 6 0s4 2 6 0 4-2 6 0"/></svg>
                    </div>
                    <span class="partner-brand-name">Coastline</span>
                </div>

                <div class="partner-brand-item" role="listitem">
                    <div class="partner-icon-wrap" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <span class="partner-brand-name">ExploreCo</span>
                </div>
            </div>
        </div>
    </section>

    <section class="blog-section editorial-magazine-section" id="news-articles" aria-label="News &amp; Articles">
        <div class="container">
            <div class="section-head-split magazine-head-split">
                <div class="section-head">
                    <span class="section-script">Stories &amp; Dispatches</span>
                    <h2 class="section-title">News &amp; Articles From {{ $siteSettings['site_name'] ?? 'OmTravel' }}</h2>
                    <p class="magazine-head-sub">Curated Himachal expedition guides, seasonal mountain notes, and cultural dispatches from our regional specialists.</p>
                </div>
                <a href="{{ route('blog.index') }}" class="btn btn-outline-soft magazine-see-all-link">
                    <span>See More Articles</span>
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                </a>
            </div>

            @if ($blogPosts->isNotEmpty())
                @php
                    $featuredPost = $blogPosts->first();
                    $supportingPosts = $blogPosts->slice(1);
                @endphp

                <div class="magazine-editorial-grid {{ $supportingPosts->isEmpty() ? 'magazine-editorial-grid--single' : '' }}">
                    {{-- Visually Prominent Featured Article --}}
                    <article class="magazine-featured-card blog-card">
                        <a href="{{ route('blog.show', $featuredPost) }}" class="magazine-featured-media blog-thumb" aria-label="{{ $featuredPost->title }}">
                            <img src="{{ $featuredPost->imageUrl() }}" alt="{{ $featuredPost->title }}" loading="lazy">
                            <div class="magazine-featured-badges">
                                <span class="magazine-badge magazine-badge--lead">
                                    <svg viewBox="0 0 24 24" fill="currentColor" width="12" height="12"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    Featured Story
                                </span>
                                @if ($featuredPost->category)
                                    <span class="magazine-badge magazine-badge--category blog-category-pill">{{ $featuredPost->category }}</span>
                                @endif
                            </div>
                        </a>

                        <div class="magazine-featured-body">
                            <div class="magazine-meta-strip blog-meta">
                                <span class="magazine-meta-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" width="14" height="14"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    <span>{{ ($featuredPost->published_at ?? $featuredPost->created_at)->format('F d, Y') }}</span>
                                </span>
                                <span class="magazine-meta-divider blog-meta-sep"></span>
                                <span class="magazine-meta-item">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" width="14" height="14"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    <span>{{ $featuredPost->read_time }}</span>
                                </span>
                            </div>

                            <h3 class="magazine-featured-title blog-title">
                                <a href="{{ route('blog.show', $featuredPost) }}">{{ $featuredPost->title }}</a>
                            </h3>

                            @if ($featuredPost->excerpt)
                                <p class="magazine-featured-excerpt blog-excerpt">{{ \Illuminate\Support\Str::limit($featuredPost->excerpt, 160) }}</p>
                            @endif

                            <div class="magazine-featured-action">
                                <a href="{{ route('blog.show', $featuredPost) }}" class="btn btn-outline-soft magazine-cta-btn">
                                    <span>Read Full Story</span>
                                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                </a>
                            </div>
                        </div>
                    </article>

                    {{-- Supporting Articles Layout --}}
                    @if ($supportingPosts->isNotEmpty())
                        <div class="magazine-supporting-col">
                            @foreach ($supportingPosts as $post)
                                <article class="magazine-dispatch-card blog-card">
                                    <a href="{{ route('blog.show', $post) }}" class="magazine-dispatch-thumb blog-thumb" aria-label="{{ $post->title }}">
                                        <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" loading="lazy">
                                        @if ($post->category)
                                            <span class="magazine-thumb-badge blog-category-pill">{{ $post->category }}</span>
                                        @endif
                                    </a>

                                    <div class="magazine-dispatch-body">
                                        <div class="magazine-meta-strip magazine-meta-strip--sm blog-meta">
                                            <span class="magazine-meta-item">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" width="13" height="13"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                                <span>{{ ($post->published_at ?? $post->created_at)->format('F d, Y') }}</span>
                                            </span>
                                            <span class="magazine-meta-divider blog-meta-sep"></span>
                                            <span class="magazine-meta-item">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" width="13" height="13"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                                <span>{{ $post->read_time }}</span>
                                            </span>
                                        </div>

                                        <h4 class="magazine-dispatch-title blog-title">
                                            <a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
                                        </h4>

                                        @if ($post->excerpt)
                                            <p class="magazine-dispatch-excerpt blog-excerpt">{{ \Illuminate\Support\Str::limit($post->excerpt, 105) }}</p>
                                        @endif

                                        <div class="magazine-dispatch-action">
                                            <a href="{{ route('blog.show', $post) }}" class="magazine-inline-link">
                                                <span>Read Article</span>
                                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
