@extends('layouts.website')

@section('title', 'Editorial Photography & Gallery — '.($siteSettings['site_name'] ?? 'OmTravel'))

@section('content')
    {{-- Editorial Hero Banner --}}
    <section class="page-banner gallery-hero-banner">
        <div class="page-banner-decor page-banner-decor--camera" aria-hidden="true">
            <img src="{{ asset('images/decor/camera-route-line.png') }}" alt="">
        </div>
        <div class="page-banner-decor page-banner-decor--plane" aria-hidden="true">
            <img src="{{ asset('images/decor/gallery-plane-trail.png') }}" alt="">
        </div>
        <div class="container">
            <div class="gallery-banner-content">
                <span class="gallery-eyebrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14">
                        <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                        <circle cx="12" cy="13" r="4"/>
                    </svg>
                    Curated Visual Chronicles
                </span>
                <h1 class="page-banner-title">Moments &amp; Horizons Across The Globe</h1>
                <p class="gallery-banner-desc">An intimate visual anthology of turquoise atolls, dramatic alpine ridges, and sun-drenched coastal vistas captured on expedition by our travelers and resident guides.</p>
                <div class="breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span>&rsaquo;</span>
                    <span>Gallery</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Editorial Photo Showcase Section --}}
    <section class="page-section gallery-showcase-section">
        <div class="page-section-decor page-section-decor--camera-left" aria-hidden="true">
            <img src="{{ asset('images/decor/gallery-hand-camera.png') }}" alt="">
        </div>
        <div class="page-section-decor page-section-decor--cloud-right" aria-hidden="true">
            <img src="{{ asset('images/decor/gallery-cloud.png') }}" alt="">
        </div>
        <div class="container">
            {{-- Native Mobile App Gallery Screen --}}
            <div class="m-only m-gallery-screen">
                @php
                    $mobileGalleryPills = collect([
                        [
                            'label' => 'All',
                            'href' => route('gallery.index'),
                            'active' => empty($selectedCategory) || strtolower($selectedCategory) === 'all',
                        ],
                    ])->merge(
                        collect($categories ?? [])->map(fn ($cat) => [
                            'label' => $cat,
                            'href' => route('gallery.index', ['category' => $cat]),
                            'active' => strtolower((string) $selectedCategory) === strtolower($cat),
                        ])
                    )->all();
                @endphp
                <x-mobile.filter-pills :items="$mobileGalleryPills" style="margin-bottom: 10px;" />

                @if ($galleryItems->isEmpty())
                    <div class="m-pl-empty-card">
                        <h3>No photographs found</h3>
                        <p>Try another category or explore all captures.</p>
                        <a href="{{ route('gallery.index') }}" class="m-primary-btn">View All Captures</a>
                    </div>
                @else
                    <div class="m-gallery-meta-row">
                        <span class="m-explore-count" style="margin: 0;">{{ $galleryItems->count() }} {{ \Illuminate\Support\Str::plural('Photo', $galleryItems->count()) }}</span>
                        <span class="m-gallery-tap-hint">Tap to preview</span>
                    </div>

                    <div class="m-gallery-grid">
                        @foreach ($galleryItems as $item)
                            <div class="m-gallery-tile"
                                 tabindex="0"
                                 role="button"
                                 aria-label="View {{ $item->title }}"
                                 data-lightbox-src="{{ $item->imageUrl() }}"
                                 data-lightbox-title="{{ $item->title }}"
                                 data-lightbox-location="{{ $item->location }}">
                                <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" loading="lazy">
                                <div class="m-photo-tile-overlay"></div>
                                @if ($item->location)
                                    <span class="m-photo-tile-badge">{{ $item->location }}</span>
                                @endif
                                <div class="m-gallery-tile-caption">
                                    <h3>{{ $item->title }}</h3>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="m-hide-mobile">
            {{-- Category Navigation & Filter Bar --}}
            <div class="gallery-nav-bar">
                <div class="gallery-category-tabs" role="tablist" aria-label="Photo regions">
                    <a href="{{ route('gallery.index') }}"
                       data-gallery-filter="all"
                       class="gallery-filter-pill {{ empty($selectedCategory) || strtolower($selectedCategory) === 'all' ? 'is-active' : '' }}"
                       role="tab"
                       aria-selected="{{ empty($selectedCategory) || strtolower($selectedCategory) === 'all' ? 'true' : 'false' }}">
                        <span>All Captures</span>
                        <span class="gallery-pill-count">{{ $totalItemsCount }}</span>
                    </a>

                    @foreach ($categories as $cat)
                        @php
                            $isActiveCat = strtolower($selectedCategory) === strtolower($cat);
                        @endphp
                        <a href="{{ route('gallery.index', ['category' => $cat]) }}"
                           data-gallery-filter="{{ strtolower($cat) }}"
                           class="gallery-filter-pill {{ $isActiveCat ? 'is-active' : '' }}"
                           role="tab"
                           aria-selected="{{ $isActiveCat ? 'true' : 'false' }}">
                            <span>{{ $cat }}</span>
                        </a>
                    @endforeach
                </div>

                <div class="gallery-nav-hint">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                    <span>Click any photograph to view in full resolution</span>
                </div>
            </div>

            {{-- Empty State (Server Side) --}}
            @if ($galleryItems->isEmpty())
                <div class="empty-state gallery-empty-state">
                    <div class="empty-state-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" width="48" height="48">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <polyline points="21 15 16 10 5 21"/>
                        </svg>
                    </div>
                    <h3>No photographs in this collection</h3>
                    <p>We couldn't find any captures matching "{{ $selectedCategory }}". Explore our full anthology of destinations.</p>
                    <a href="{{ route('gallery.index') }}" class="btn btn-cyan">
                        <span>View All Captures</span>
                    </a>
                </div>
            @else
                {{-- Interactive Client-Side Empty State Alert (Hidden by default) --}}
                <div class="empty-state gallery-empty-state" id="galleryEmptyNotice" style="display: none;">
                    <div class="empty-state-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" width="48" height="48">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                    </div>
                    <h3>No captures found</h3>
                    <p>No photographs match the active filter. Select "All Captures" to display every photograph.</p>
                    <a href="{{ route('gallery.index') }}" class="btn btn-cyan" data-gallery-filter="all">
                        <span>Reset Filters</span>
                    </a>
                </div>

                {{-- Uniform Framed Gallery Grid --}}
                <div class="tours-grid-catalog tours-grid-3" id="photoEditorialMasonry">
                    @foreach ($galleryItems as $index => $item)
                        @php
                            $locParts = explode(',', $item->location);
                            $regionName = trim(end($locParts));
                        @endphp

                        <article class="pkg-card discovery-tour-card tour-card photo-masonry-card"
                                 tabindex="0"
                                 role="button"
                                 aria-label="View {{ $item->title }} in high-resolution preview"
                                 data-lightbox-src="{{ $item->imageUrl() }}"
                                 data-lightbox-title="{{ $item->title }}"
                                 data-lightbox-location="{{ $item->location }}"
                                 data-photo-category="{{ strtolower($regionName) }}"
                                 data-photo-location="{{ strtolower($item->location) }}"
                                 data-photo-title="{{ strtolower($item->title) }}"
                                 style="cursor: pointer;">

                            <div class="pkg-compact-media discovery-tour-thumb">
                                <img src="{{ $item->imageUrl() }}"
                                     alt="{{ $item->title }} &mdash; {{ $item->location }}"
                                     loading="lazy"
                                     class="pkg-card-img">
                                <span class="pkg-compact-dest brush-pill">{{ $item->location }}</span>
                                <span class="pkg-compact-rating brush-pill brush-pill--dark">
                                    <span>Plate {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                </span>
                            </div>

                            <div class="pkg-card-body discovery-tour-body">
                                <div class="pkg-card-main">
                                    <div class="pkg-card-meta">
                                        <span class="pkg-duration">{{ $regionName }}</span>
                                        <span class="pkg-meta-dot" aria-hidden="true"></span>
                                        <span class="pkg-type">Field Capture</span>
                                    </div>
                                    <h2 class="pkg-card-title discovery-tour-title">{{ $item->title }}</h2>
                                </div>

                                <div class="pkg-card-footer discovery-tour-footer">
                                    <div class="pkg-price-group">
                                        <div class="pkg-price-row">
                                            <span class="pkg-unit">Click to Expand</span>
                                        </div>
                                    </div>
                                    <span class="pkg-book-link">
                                        <span>View Photo</span>
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="14" height="14" aria-hidden="true"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            {{-- Bottom Editorial Inspiration Banner --}}
            <div class="gallery-experience-cta">
                <div class="gallery-cta-content">
                    <span class="gallery-cta-eyebrow">Experience It In Reality</span>
                    <h3 class="gallery-cta-heading">Turn These Horizons Into Your Next Journey</h3>
                    <p class="gallery-cta-text">Each photograph marks a genuine destination on our curated expedition itineraries. Let our travel specialists craft your bespoke passage.</p>
                </div>
                <div class="gallery-cta-actions">
                    <a href="{{ route('tours.index') }}" class="btn btn-cyan gallery-cta-primary">
                        <span>Explore Tour Packages</span>
                        <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                    </a>
                    <a href="{{ route('destinations.index') }}" class="btn btn-outline-white gallery-cta-secondary">
                        <span>Browse Destinations</span>
                    </a>
                </div>
            </div>
            </div>
        </div>
    </section>
@endsection
