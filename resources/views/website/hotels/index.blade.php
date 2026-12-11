@extends('layouts.website')

@section('title', 'Hotels & Mountain Stays — '.($siteSettings['site_name'] ?? 'OmTravel'))

@section('content')
    <section class="page-banner tours-page-banner">
        <div class="container">
            <div class="tours-banner-content">
                <span class="tours-banner-eyebrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>
                    Handpicked Mountain Stays
                </span>
                <h1 class="page-banner-title">Hotels, Resorts &amp; Heritage Retreats</h1>
                <p class="tours-banner-desc">Reserve verified mountain chalets, heritage manors, heated Spiti glamping domes, and boutique hotels across Himachal Pradesh.</p>
                <div class="breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span>&rsaquo;</span>
                    <span>Hotels</span>
                </div>
            </div>
        </div>
    </section>

    @php
        $hasActiveFilters = !empty($filters['search'])
            || !empty($filters['destination'])
            || !empty($filters['property_type'])
            || !empty($filters['star_rating'])
            || !empty($filters['max_price']);

        $activeCount = 0;
        foreach ($filters as $f) {
            if (!empty($f)) {
                $activeCount++;
            }
        }
    @endphp

    <section class="page-section tours-discovery-section">
        <div class="container">
            {{-- Quick Property Type Pill Bar --}}
            <div class="tours-quick-categories-wrap" aria-label="Property Types">
                <div class="tours-quick-categories">
                    <a href="{{ route('hotels.index', request()->except('property_type', 'page')) }}"
                       class="quick-category-pill {{ empty($filters['property_type']) ? 'is-active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <span>All Properties</span>
                    </a>
                    @foreach ($propertyTypes as $key => $label)
                        @php
                            $isActive = $filters['property_type'] === $key;
                            $typeUrl = $isActive
                                ? route('hotels.index', request()->except('property_type', 'page'))
                                : route('hotels.index', array_merge(request()->except('page'), ['property_type' => $key]));
                        @endphp
                        <a href="{{ $typeUrl }}" class="quick-category-pill {{ $isActive ? 'is-active' : '' }}">
                            <span>{{ $label }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Mobile Filter Toggle Bar --}}
            <div class="tours-mobile-filter-bar">
                <button type="button" class="btn btn-outline-soft tours-filter-toggle-btn" id="toursFilterToggle" aria-expanded="false" aria-controls="toursFilterSidebar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                    <span>Filter Stays</span>
                    @if ($hasActiveFilters)
                        <span class="filter-count-badge">{{ $activeCount }}</span>
                    @endif
                </button>
                <span class="mobile-tours-count">{{ $hotels->total() }} {{ \Illuminate\Support\Str::plural('Stay', $hotels->total()) }}</span>
            </div>

            <div class="tours-discovery-layout">
                {{-- Filter Console --}}
                <aside class="tours-filter-sidebar" id="toursFilterSidebar" aria-label="Hotel Filters">
                    <div class="filter-sidebar-card">
                        <div class="filter-sidebar-header">
                            <div class="filter-sidebar-title-group">
                                <div class="filter-header-icon-box">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                                </div>
                                <div class="filter-header-text">
                                    <span class="filter-kicker">Custom Stay Finder</span>
                                    <h3>Filter Hotels</h3>
                                </div>
                            </div>
                            <div class="filter-header-meta">
                                <span class="filter-results-counter">
                                    <span class="live-dot" aria-hidden="true"></span>
                                    {{ $hotels->total() }} {{ \Illuminate\Support\Str::plural('Property', $hotels->total()) }} Available
                                </span>
                                @if ($hasActiveFilters)
                                    <a href="{{ route('hotels.index') }}" class="filter-reset-link" title="Reset all filters">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                                        <span>Reset All</span>
                                    </a>
                                @endif
                            </div>
                        </div>

                        <form action="{{ route('hotels.index') }}" method="GET" class="tours-filter-form" id="hotelsFilterForm">
                            <div class="filter-form-grid">
                                <div class="form-group filter-group">
                                    <label for="filter-search" class="form-label filter-label">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                        <span>Search Stay</span>
                                    </label>
                                    <div class="filter-input-wrap">
                                        <input type="text" id="filter-search" name="search" value="{{ $filters['search'] }}" class="form-control" placeholder="Property, suite, location...">
                                    </div>
                                </div>

                                <div class="form-group filter-group">
                                    <label for="filter-destination" class="form-label filter-label">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                        <span>Destination</span>
                                    </label>
                                    <div class="filter-select-wrap">
                                        <select id="filter-destination" name="destination" class="form-control filter-select">
                                            <option value="">All Destinations</option>
                                            @foreach ($destinations as $dest)
                                                <option value="{{ $dest->slug }}" @selected($filters['destination'] === $dest->slug)>{{ $dest->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group filter-group">
                                    <label for="filter-property-type" class="form-label filter-label">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>
                                        <span>Property Type</span>
                                    </label>
                                    <div class="filter-select-wrap">
                                        <select id="filter-property-type" name="property_type" class="form-control filter-select">
                                            <option value="">All Property Types</option>
                                            @foreach ($propertyTypes as $key => $label)
                                                <option value="{{ $key }}" @selected($filters['property_type'] === $key)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group filter-group">
                                    <label for="filter-star-rating" class="form-label filter-label">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                        <span>Star Category</span>
                                    </label>
                                    <div class="filter-select-wrap">
                                        <select id="filter-star-rating" name="star_rating" class="form-control filter-select">
                                            <option value="">Any Star Rating</option>
                                            <option value="3" @selected((string) $filters['star_rating'] === '3')>3+ Star</option>
                                            <option value="4" @selected((string) $filters['star_rating'] === '4')>4+ Star</option>
                                            <option value="5" @selected((string) $filters['star_rating'] === '5')>5 Star Luxury</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group filter-group">
                                    <label for="filter-price" class="form-label filter-label">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                                        <span>Max Nightly Rate (₹)</span>
                                    </label>
                                    <div class="filter-input-wrap">
                                        <input type="number" id="filter-price" name="max_price" value="{{ $filters['max_price'] }}" min="0" step="500" class="form-control" placeholder="e.g. 7500">
                                    </div>
                                </div>
                            </div>

                            <div class="filter-console-actions">
                                <div class="filter-actions-hint">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                                    <span>Flexible room-only, breakfast, and half-board meal plans available at booking</span>
                                </div>
                                <div class="filter-actions-buttons">
                                    @if ($hasActiveFilters)
                                        <a href="{{ route('hotels.index') }}" class="btn btn-outline-soft filter-clear-btn">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                            <span>Reset</span>
                                        </a>
                                    @endif
                                    <button type="submit" class="btn btn-cyan filter-submit-btn">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                                        <span>Filter Hotels</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </aside>

                {{-- Hotel Catalog Area --}}
                <div class="tours-catalog-area">
                    <div class="tours-catalog-header">
                        <div class="tours-count-summary">
                            <span class="tours-count-number">{{ $hotels->total() }}</span>
                            <span class="tours-count-label">{{ \Illuminate\Support\Str::plural('Handpicked Stay', $hotels->total()) }} Available</span>
                        </div>
                        <div class="tours-catalog-badges">
                            <span class="tours-guarantee-tag">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                Verified Partner Stays
                            </span>
                            <span class="tours-guarantee-tag">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                Heated Winter Rooms
                            </span>
                        </div>
                    </div>

                    @if ($hotels->isEmpty())
                        <div class="tours-empty-state empty-state">
                            <div class="empty-state-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" width="48" height="48"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>
                            </div>
                            <h3>No hotels matched your filters</h3>
                            <p>Try widening your destination, star category, or nightly rate to explore all mountain retreats.</p>
                            <a href="{{ route('hotels.index') }}" class="btn btn-cyan">
                                <span>Reset All Filters</span>
                            </a>
                        </div>
                    @else
                        <div class="tours-grid-catalog tours-grid-3">
                            @foreach ($hotels as $hotel)
                                <article class="discovery-tour-card tour-card">
                                    <a href="{{ route('hotels.show', $hotel) }}" class="discovery-tour-thumb tour-card-thumb" aria-label="{{ $hotel->name }}">
                                        <img src="{{ $hotel->imageUrl() }}" alt="{{ $hotel->name }}" loading="lazy">
                                        <div class="discovery-tour-badges">
                                            <span class="tour-card-badge">
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="11" height="11"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                                {{ $hotel->destination?->name ?? $hotel->location }}
                                            </span>
                                            <span class="tour-card-type-badge">{{ $hotel->star_rating }}&#9733; {{ $hotel->propertyTypeLabel() }}</span>
                                            @if ($hotel->is_featured)
                                                <span class="tour-card-featured-badge">
                                                    <svg viewBox="0 0 24 24" fill="currentColor" width="11" height="11"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                                    Top Stay
                                                </span>
                                            @endif
                                        </div>
                                        <div class="tour-card-duration-tag">
                                            <span>{{ $hotel->room_type }}</span>
                                        </div>
                                    </a>

                                    <div class="discovery-tour-body tour-card-body">
                                        <div class="discovery-meta-row">
                                            <div class="discovery-rating tour-rating">
                                                <span class="stars-row" aria-label="{{ number_format((float) $hotel->rating, 1) }} rating">
                                                    @for ($i = 0; $i < 5; $i++)
                                                        <svg viewBox="0 0 24 24" fill="currentColor" width="14" height="14"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                                    @endfor
                                                </span>
                                                <span class="rating-score"><strong>{{ number_format((float) $hotel->rating, 1) }}</strong></span>
                                            </div>
                                            <span class="discovery-category-tag">Max {{ $hotel->max_guests_per_room }} Guests</span>
                                        </div>

                                        <h2 class="discovery-tour-title tour-card-title">
                                            <a href="{{ route('hotels.show', $hotel) }}">{{ $hotel->name }}</a>
                                        </h2>

                                        @if ($hotel->summary)
                                            <p class="discovery-tour-summary">{{ \Illuminate\Support\Str::limit($hotel->summary, 90) }}</p>
                                        @endif

                                        <div class="discovery-tour-footer tour-card-footer">
                                            <div class="discovery-price-lockup tour-price-line">
                                                <span class="price-eyebrow">From</span>
                                                <div class="price-val-row">
                                                    <span class="price-amount">₹{{ number_format((float) $hotel->price_per_night, 0) }}</span>
                                                    <span class="price-suffix">/ night</span>
                                                </div>
                                            </div>

                                            <a href="{{ route('hotels.show', $hotel) }}" class="btn btn-outline-soft btn-tour-book">
                                                <span>Book Stay</span>
                                                <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="tours-pagination-box">
                            {{ $hotels->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
