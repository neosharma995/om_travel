@extends('layouts.website')

@section('title', 'Cab Fleet & Transfers — '.($siteSettings['site_name'] ?? 'OmTravel'))

@section('content')
    <section class="page-banner tours-page-banner">
        <div class="page-banner-decor page-banner-decor--route" aria-hidden="true">
            <img src="{{ asset('images/decor/location-route-line.png') }}" alt="">
        </div>
        <div class="container">
            <div class="tours-banner-content">
                <span class="tours-banner-eyebrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><path d="M5 17h14v-5l-2-5H7l-2 5v5z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg>
                    Mountain Chauffeur Fleet
                </span>
                <h1 class="page-banner-title">Chauffeur-Driven Cabs &amp; 4x4 Transfers</h1>
                <p class="tours-banner-desc">Book vetted local hill drivers and well-maintained Sedans, Innova SUVs, 4x4 Expeditions, and Tempo Travellers across Himachal Pradesh.</p>
                <div class="breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span>&rsaquo;</span>
                    <span>Cabs</span>
                </div>
            </div>
        </div>
    </section>

    @php
        $hasActiveFilters = !empty($filters['search'])
            || !empty($filters['category'])
            || !empty($filters['location'])
            || !empty($filters['seats'])
            || !empty($filters['max_price']);

        $activeCount = 0;
        foreach ($filters as $f) {
            if (!empty($f)) {
                $activeCount++;
            }
        }
    @endphp

    <section class="page-section tours-discovery-section">
        <div class="page-section-decor page-section-decor--plane-right" aria-hidden="true">
            <img src="{{ asset('images/decor/gallery-plane-trail.png') }}" alt="">
        </div>
        <div class="container">
            {{-- Quick Vehicle Class Pill Bar --}}
            <div class="tours-quick-categories-wrap" aria-label="Vehicle Classes">
                <div class="tours-quick-categories">
                    <a href="{{ route('cabs.index', request()->except('category', 'page')) }}"
                       class="quick-category-pill {{ empty($filters['category']) ? 'is-active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><path d="M5 17h14v-5l-2-5H7l-2 5v5z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg>
                        <span>All Vehicles</span>
                    </a>
                    @foreach ($categories as $key => $label)
                        @php
                            $isActive = $filters['category'] === $key;
                            $catUrl = $isActive
                                ? route('cabs.index', request()->except('category', 'page'))
                                : route('cabs.index', array_merge(request()->except('page'), ['category' => $key]));
                        @endphp
                        <a href="{{ $catUrl }}" class="quick-category-pill {{ $isActive ? 'is-active' : '' }}">
                            <span>{{ $label }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Mobile Filter Toggle Bar --}}
            <div class="tours-mobile-filter-bar">
                <button type="button" class="btn btn-outline-soft tours-filter-toggle-btn" id="toursFilterToggle" aria-expanded="false" aria-controls="toursFilterSidebar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"/></svg>
                    <span>Filter Cabs</span>
                    @if ($hasActiveFilters)
                        <span class="filter-count-badge">{{ $activeCount }}</span>
                    @endif
                </button>
                <span class="mobile-tours-count">{{ $cabs->total() }} {{ \Illuminate\Support\Str::plural('Vehicle', $cabs->total()) }}</span>
            </div>

            <div class="tours-discovery-layout">
                {{-- Compact Filter Console --}}
                <aside class="tours-filter-sidebar" id="toursFilterSidebar" aria-label="Cab Filters">
                    <form action="{{ route('cabs.index') }}" method="GET" class="tours-filter-form" id="cabsFilterForm">
                        <div class="filter-form-grid filter-form-grid--compact">
                            <div class="form-group filter-group">
                                <label for="filter-search" class="form-label filter-label">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                    <span>Vehicle</span>
                                </label>
                                <input type="text" id="filter-search" name="search" value="{{ $filters['search'] }}" class="form-control" placeholder="Innova, Scorpio...">
                            </div>

                            <div class="form-group filter-group">
                                <label for="filter-category" class="form-label filter-label">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M5 17h14v-5l-2-5H7l-2 5v5z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg>
                                    <span>Class</span>
                                </label>
                                <select id="filter-category" name="category" class="form-control filter-select">
                                    <option value="">All Classes</option>
                                    @foreach ($categories as $key => $label)
                                        <option value="{{ $key }}" @selected($filters['category'] === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group filter-group">
                                <label for="filter-location" class="form-label filter-label">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span>Pickup Hub</span>
                                </label>
                                <input type="text" id="filter-location" name="location" value="{{ $filters['location'] }}" class="form-control" placeholder="Shimla, Manali, Kaza...">
                            </div>

                            <div class="form-group filter-group">
                                <label for="filter-seats" class="form-label filter-label">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    <span>Seats</span>
                                </label>
                                <select id="filter-seats" name="seats" class="form-control filter-select">
                                    <option value="">Any Capacity</option>
                                    <option value="4" @selected((string) $filters['seats'] === '4')>4+ Seats</option>
                                    <option value="6" @selected((string) $filters['seats'] === '6')>6+ Seats</option>
                                    <option value="12" @selected((string) $filters['seats'] === '12')>12+ Seats</option>
                                </select>
                            </div>

                            <div class="form-group filter-group">
                                <label for="filter-price" class="form-label filter-label">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                                    <span>Max / Day (₹)</span>
                                </label>
                                <input type="number" id="filter-price" name="max_price" value="{{ $filters['max_price'] }}" min="0" step="500" class="form-control" placeholder="e.g. 5500">
                            </div>

                            <div class="filter-actions-inline">
                                <button type="submit" class="btn btn-cyan filter-submit-btn">
                                    <svg viewBox="0 0 24 24" fill="currentColor" width="16" height="16" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                    <span>Filter Cabs</span>
                                </button>
                                @if ($hasActiveFilters)
                                    <a href="{{ route('cabs.index') }}" class="filter-inline-reset" title="Reset all filters">Reset</a>
                                @endif
                            </div>
                        </div>
                    </form>
                </aside>

                {{-- Fleet Catalog Area --}}
                <div class="tours-catalog-area">
                    <div class="tours-catalog-header">
                        <div class="tours-count-summary">
                            <span class="tours-count-number">{{ $cabs->total() }}</span>
                            <span class="tours-count-label">{{ \Illuminate\Support\Str::plural('Fleet Vehicle', $cabs->total()) }} Available</span>
                        </div>
                        <div class="tours-catalog-badges">
                            <span class="tours-guarantee-tag">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                Hill-Certified Chauffeurs
                            </span>
                            <span class="tours-guarantee-tag">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                On-Time Airport Pickups
                            </span>
                        </div>
                    </div>

                    @if ($cabs->isEmpty())
                        <div class="tours-empty-state empty-state">
                            <div class="empty-state-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" width="48" height="48"><path d="M5 17h14v-5l-2-5H7l-2 5v5z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg>
                            </div>
                            <h3>No cabs matched your filters</h3>
                            <p>Try widening your seating capacity or daily tariff limit to explore all Himachal vehicles.</p>
                            <a href="{{ route('cabs.index') }}" class="btn btn-cyan">
                                <span>Reset All Filters</span>
                            </a>
                        </div>
                    @else
                        <div class="tours-grid-catalog tours-grid-3">
                            @foreach ($cabs as $cab)
                                <article class="pkg-card discovery-tour-card tour-card">
                                    <a href="{{ route('cabs.show', $cab) }}" class="pkg-compact-media discovery-tour-thumb" aria-label="{{ $cab->name }}">
                                        <img src="{{ $cab->imageUrl() }}" alt="{{ $cab->name }}" loading="lazy" class="pkg-card-img">
                                        <span class="pkg-compact-dest brush-pill">{{ $cab->base_location }}</span>
                                        <span class="pkg-compact-rating brush-pill brush-pill--dark">
                                            <span>{{ $cab->seats }} Seats</span>
                                        </span>
                                    </a>

                                    <div class="pkg-card-body discovery-tour-body">
                                        <div class="pkg-card-main">
                                            <div class="pkg-card-meta">
                                                <span class="pkg-duration">{{ $cab->categoryLabel() }}</span>
                                                <span class="pkg-meta-dot" aria-hidden="true"></span>
                                                <span class="pkg-type">{{ ucfirst($cab->transmission) }} &bull; {{ ucfirst($cab->fuel_type) }}</span>
                                            </div>

                                            <h2 class="pkg-card-title discovery-tour-title">
                                                <a href="{{ route('cabs.show', $cab) }}">{{ $cab->name }}</a>
                                            </h2>

                                            @if (! empty($cab->features))
                                                <p class="pkg-card-summary">{{ \Illuminate\Support\Str::limit(implode(' • ', $cab->features), 95) }}</p>
                                            @endif
                                        </div>

                                        <div class="pkg-card-footer discovery-tour-footer">
                                            <div class="pkg-price-group">
                                                <div class="pkg-price-row">
                                                    <span class="pkg-currency">₹</span>
                                                    <span class="pkg-val">{{ number_format((float) $cab->price_per_day, 0) }}</span>
                                                    <span class="pkg-unit">/ day</span>
                                                </div>
                                            </div>

                                            <a href="{{ route('cabs.show', $cab) }}" class="pkg-book-link">
                                                <span>Book Cab</span>
                                                <svg viewBox="0 0 24 24" fill="currentColor" width="15" height="15" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="tours-pagination-box">
                            {{ $cabs->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
