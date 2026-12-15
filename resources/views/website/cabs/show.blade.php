@extends('layouts.website')

@section('title', $cab->name.' — Cab Booking — '.($siteSettings['site_name'] ?? 'OmTravel'))
@section('meta_title', $cab->seoTitle($cab->name.' — Cab Booking', $siteSettings['site_name'] ?? 'OmTravel'))
@section('meta_description', $cab->seoDescription($cab->description ?: 'Chauffeur-driven '.$cab->name.' in '.$cab->base_location))
@section('meta_keywords', $cab->seoKeywords() ?? '')
@section('meta_robots', $cab->seoRobots())
@section('og_image', $cab->seoOgImageUrl())
@section('og_type', 'product')

@push('structured_data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => $cab->name,
    'description' => $cab->seoDescription($cab->description ?: 'Chauffeur-driven '.$cab->name),
    'image' => url($cab->seoOgImageUrl()),
    'url' => route('cabs.show', $cab),
    'offers' => [
        '@type' => 'Offer',
        'price' => (float) $cab->price_per_day,
        'priceCurrency' => 'INR',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
    <section class="page-banner detail-page-banner" style="--hero-bg: url('{{ \App\Support\MediaUrl::resolve($cab->image, asset('images/himachal/spiti.jpg')) }}');">
        <div class="container">
            <div class="tour-hero-top-nav">
                <nav class="tour-breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span class="crumb-sep">&rsaquo;</span>
                    <a href="{{ route('cabs.index') }}">Cabs</a>
                    <span class="crumb-sep">&rsaquo;</span>
                    <span class="crumb-current">{{ $cab->name }}</span>
                </nav>
            </div>

            <div class="tour-hero-header-content">
                <div class="tour-hero-badges-strip">
                    <span class="tour-badge tour-badge--category">{{ $cab->categoryLabel() }}</span>
                    <span class="tour-badge tour-badge--type">{{ ucfirst($cab->transmission) }} &bull; {{ ucfirst($cab->fuel_type) }}</span>
                    <span class="tour-badge tour-badge--location">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <span>{{ $cab->base_location }}</span>
                    </span>
                </div>

                <h1 class="tour-detail-heading">{{ $cab->name }}</h1>
                <p class="tour-detail-summary-lead">Chauffeur-driven Himalayan transfer &amp; circuit vehicle equipped for comfortable mountain ascents and all-weather touring.</p>
            </div>
        </div>
    </section>

    <section class="tour-detail-showcase-strip">
        <div class="container">
            <div class="tour-key-specs-ribbon">
                    <div class="tour-spec-item">
                        <div class="tour-spec-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                        </div>
                        <div class="tour-spec-text">
                            <span class="tour-spec-label">Capacity</span>
                            <strong class="tour-spec-value">{{ $cab->seats }} Passenger Seats</strong>
                        </div>
                    </div>

                    <div class="tour-spec-item">
                        <div class="tour-spec-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                        </div>
                        <div class="tour-spec-text">
                            <span class="tour-spec-label">Luggage</span>
                            <strong class="tour-spec-value">{{ $cab->luggage_capacity }} Standard Bags</strong>
                        </div>
                    </div>

                    <div class="tour-spec-item">
                        <div class="tour-spec-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </div>
                        <div class="tour-spec-text">
                            <span class="tour-spec-label">Service</span>
                            <strong class="tour-spec-value">{{ $cab->driver_included ? 'Hill Chauffeur Included' : 'Self-Drive Option' }}</strong>
                        </div>
                    </div>

                    <div class="tour-spec-item">
                        <div class="tour-spec-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div class="tour-spec-text">
                            <span class="tour-spec-label">Climate</span>
                            <strong class="tour-spec-value">{{ $cab->has_ac ? 'Full Climate AC' : 'Mountain Vent' }}</strong>
                        </div>
                    </div>
            </div>
        </div>
    </section>

    <section class="page-section tour-detail-section">
        <div class="container">
            {{-- Native Mobile Cab Details Hero, Sheet & Underline Tabs --}}
            <div class="m-only m-cab-detail-top">
                <div class="m-detail-hero"
                     tabindex="0"
                     role="button"
                     aria-label="View {{ $cab->name }} photo"
                     data-lightbox-src="{{ $cab->imageUrl() }}"
                     data-lightbox-title="{{ $cab->name }}"
                     data-lightbox-location="{{ $cab->base_location }}">
                    <img src="{{ $cab->imageUrl() }}" alt="{{ $cab->name }}">
                    <div class="m-detail-hero-overlay"></div>
                    <span class="m-detail-hero-badge">{{ $cab->categoryLabel() }}</span>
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
                    <h1 class="m-detail-title">{{ $cab->name }}</h1>

                    <div class="m-detail-subrow">
                        <span class="m-detail-subitem">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>{{ $cab->base_location }}</span>
                        </span>
                        <span class="m-detail-subitem">
                            <span>{{ $cab->seats }} Seater</span>
                        </span>
                    </div>

                    <div class="m-detail-specs">
                        <div class="m-detail-spec">
                            <span class="m-detail-spec-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                            </span>
                            <span class="m-detail-spec-label">{{ $cab->seats }} Seats</span>
                        </div>
                        <div class="m-detail-spec">
                            <span class="m-detail-spec-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                            </span>
                            <span class="m-detail-spec-label">{{ $cab->luggage_capacity }} Bags</span>
                        </div>
                        <div class="m-detail-spec">
                            <span class="m-detail-spec-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            </span>
                            <span class="m-detail-spec-label">{{ $cab->driver_included ? 'Chauffeur' : 'Self-Drive' }}</span>
                        </div>
                        <div class="m-detail-spec">
                            <span class="m-detail-spec-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </span>
                            <span class="m-detail-spec-label">{{ $cab->has_ac ? 'Full AC' : 'Vent' }}</span>
                        </div>
                    </div>

                    <div class="m-detail-price-row">
                        <div class="m-detail-price-main">
                            <span>₹{{ number_format((float) $cab->price_per_day, 0) }}</span>
                            <span style="font-size: 11px; font-weight: 500; color: #6B828E;">/ day</span>
                        </div>
                        <span class="m-detail-verified-pill">Ready for Dispatch</span>
                    </div>

                    <a href="#cabBookingCard" class="m-primary-btn">
                        <span>Reserve Cab</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="13" height="13" aria-hidden="true">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </a>
                </div>

                @if (! empty($cab->features))
                    <div class="m-detail-tabs m-detail-tabs--2" data-m-detail-tabs role="tablist" aria-label="Cab details sections">
                        <button type="button" class="m-detail-tab is-active" data-m-detail-tab="overview" role="tab" aria-selected="true">Overview</button>
                        <button type="button" class="m-detail-tab" data-m-detail-tab="features" role="tab" aria-selected="false">Features</button>
                    </div>
                @endif
            </div>

            <div class="tour-detail-grid-layout">
                <div class="tour-detail-content-area">
                    <div class="tour-hero-gallery-wrap">
                        <div class="tour-hero-media-card"
                             tabindex="0"
                             role="button"
                             aria-label="View {{ $cab->name }} photo"
                             data-lightbox-src="{{ $cab->imageUrl() }}"
                             data-lightbox-title="{{ $cab->name }}"
                             data-lightbox-location="{{ $cab->base_location }}">

                            <img src="{{ $cab->imageUrl() }}" alt="{{ $cab->name }}" class="tour-hero-cover-img">
                            <div class="tour-hero-cover-overlay"></div>

                            <div class="tour-hero-overlay-top">
                                <span class="tour-hero-destination-pill">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span>{{ $cab->base_location }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="tour-section-block tour-overview-block" data-m-detail-panel="overview">
                        <div class="tour-block-header">
                            <span class="tour-block-eyebrow">Vehicle Overview</span>
                            <h2 class="tour-block-title">Comfort, Safety &amp; Mountain Readiness</h2>
                        </div>
                        <div class="tour-description-prose">
                            <p class="tour-desc-paragraph">{{ $cab->description ?: 'Well-maintained vehicle with mountain-certified driver and full luggage support.' }}</p>
                        </div>
                    </div>

                    @if (! empty($cab->features))
                        <div class="tour-section-block tour-highlights-block" data-m-detail-panel="features">
                            <div class="tour-block-header">
                                <span class="tour-block-eyebrow">Equipped Specs</span>
                                <h3 class="tour-block-title">Vehicle Features &amp; Inclusions</h3>
                            </div>
                            <div class="tour-highlights-grid">
                                @foreach ($cab->features as $index => $feature)
                                    <div class="tour-highlight-card">
                                        <div class="tour-highlight-badge">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                        </div>
                                        <div class="tour-highlight-content">
                                            <span class="tour-highlight-step">Spec 0{{ $index + 1 }}</span>
                                            <h4 class="tour-highlight-title">{{ $feature }}</h4>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <aside class="tour-booking-sidebar-wrap">
                    <div class="tour-booking-card" id="cabBookingCard">
                        <div class="booking-card-header">
                            <span class="booking-card-eyebrow">Reserve This Cab</span>
                            <div class="booking-price-line">
                                <span class="booking-price-curr">₹</span>
                                <span class="booking-price-amount" id="cabDayPrice" data-price="{{ (float) $cab->price_per_day }}">{{ number_format((float) $cab->price_per_day, 2) }}</span>
                                <span class="booking-price-period">/ Day</span>
                            </div>
                            <div class="booking-badge-meta">
                                @if ($cab->price_per_km)
                                    <span class="booking-duration-badge">Extra km: ₹{{ number_format((float) $cab->price_per_km, 0) }}/km</span>
                                @endif
                                <span class="booking-status-badge">Ready for Dispatch</span>
                            </div>
                        </div>

                        <div class="booking-est-total-strip">
                            <div class="est-total-label">
                                <svg viewBox="0 0 24 24" fill="none" width="16" height="16" aria-hidden="true">
                                    <rect x="2" y="5.5" width="20" height="13" rx="2.5" fill="#DCFCE7" stroke="#16A34A" stroke-width="1.8"/>
                                    <circle cx="12" cy="12" r="2.7" fill="#16A34A"/>
                                    <circle cx="6.2" cy="12" r="1" fill="#16A34A"/>
                                    <circle cx="17.8" cy="12" r="1" fill="#16A34A"/>
                                </svg>
                                <span id="cabDaysLabel">1 Day Trip Total:</span>
                            </div>
                            <strong class="est-total-value" id="cabLiveTotal">₹{{ number_format((float) $cab->price_per_day, 2) }}</strong>
                        </div>

                        @if (session('booking_success'))
                            <div class="alert alert-success booking-success-alert">
                                <span>{{ session('booking_success') }}</span>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-error booking-error-alert">
                                <span>Please review the highlighted cab booking fields below.</span>
                            </div>
                        @endif

                        <form action="{{ route('cabs.book', $cab) }}" method="POST" class="tour-booking-form" id="cabBookingForm">
                            @csrf

                            <div class="form-group">
                                <label for="customer_name" class="form-label">Full Name <span class="req-star">*</span></label>
                                <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" class="form-control @error('customer_name') is-invalid @enderror" placeholder="Passenger name" required>
                                @error('customer_name') <span class="field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-row-2">
                                <div class="form-group">
                                    <label for="customer_email" class="form-label">Email</label>
                                    <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email', auth()->user()?->email) }}" class="form-control @error('customer_email') is-invalid @enderror" placeholder="you@example.com">
                                    @error('customer_email') <span class="field-error">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group">
                                    <label for="customer_phone" class="form-label">Phone <span class="req-star">*</span></label>
                                    <input type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" class="form-control @error('customer_phone') is-invalid @enderror" placeholder="+91 98765 43210" required>
                                    @error('customer_phone') <span class="field-error">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="trip_type" class="form-label">Trip Type <span class="req-star">*</span></label>
                                <select id="trip_type" name="trip_type" class="form-control @error('trip_type') is-invalid @enderror" required>
                                    @foreach ($tripTypes as $key => $label)
                                        <option value="{{ $key }}" @selected(old('trip_type', 'round_trip') === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('trip_type') <span class="field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-row-2">
                                <div class="form-group">
                                    <label for="pickup_location" class="form-label">Pickup Point <span class="req-star">*</span></label>
                                    <input type="text" id="pickup_location" name="pickup_location" value="{{ old('pickup_location') }}" class="form-control @error('pickup_location') is-invalid @enderror" placeholder="Chandigarh Airport" required>
                                    @error('pickup_location') <span class="field-error">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group">
                                    <label for="dropoff_location" class="form-label">Drop Location <span class="req-star">*</span></label>
                                    <input type="text" id="dropoff_location" name="dropoff_location" value="{{ old('dropoff_location') }}" class="form-control @error('dropoff_location') is-invalid @enderror" placeholder="Manali Mall Road" required>
                                    @error('dropoff_location') <span class="field-error">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-row-2">
                                <div class="form-group">
                                    <label for="pickup_date" class="form-label">Pickup Date <span class="req-star">*</span></label>
                                    <input type="date" id="pickup_date" name="pickup_date" value="{{ old('pickup_date', now()->addDays(5)->toDateString()) }}" min="{{ now()->toDateString() }}" class="form-control @error('pickup_date') is-invalid @enderror" required>
                                    @error('pickup_date') <span class="field-error">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group" id="returnDateGroup">
                                    <label for="return_date" class="form-label">Return Date</label>
                                    <input type="date" id="return_date" name="return_date" value="{{ old('return_date') }}" min="{{ now()->toDateString() }}" class="form-control @error('return_date') is-invalid @enderror">
                                    @error('return_date') <span class="field-error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <small id="cabTripHint" class="booking-form-hint"></small>

                            <div class="form-row-2">
                                <div class="form-group">
                                    <label for="pickup_time" class="form-label">Pickup Time</label>
                                    <input type="text" id="pickup_time" name="pickup_time" value="{{ old('pickup_time', '09:00 AM') }}" class="form-control" placeholder="09:00 AM">
                                </div>
                                <div class="form-group">
                                    <label for="passengers" class="form-label">Passengers (Max {{ $cab->seats }}) *</label>
                                    <input type="number" id="passengers" name="passengers" value="{{ old('passengers', min(2, $cab->seats)) }}" min="1" max="{{ $cab->seats }}" class="form-control @error('passengers') is-invalid @enderror" required>
                                    @error('passengers') <span class="field-error">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="special_requests" class="form-label">Luggage &amp; Route Notes</label>
                                <textarea id="special_requests" name="special_requests" class="form-control" rows="2" placeholder="Flight/train number, roof carrier request...">{{ old('special_requests') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-cyan tour-booking-submit-btn">
                                <span>Book This Cab</span>
                                <svg viewBox="0 0 24 24" fill="currentColor" width="19" height="19" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                            </button>
                        </form>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    @if ($relatedCabs->count() > 0)
        <section class="page-section tours-discovery-section">
            <div class="container">
                <div class="tour-related-packages-section" style="margin-top: 0; padding-top: 0; border-top: none;">
                    <div class="tour-related-header">
                        <div class="related-copy">
                            <span class="related-eyebrow">More Vehicles</span>
                            <h2 class="related-main-heading">Explore Other Cabs</h2>
                        </div>
                        <a href="{{ route('cabs.index') }}" class="btn btn-outline-soft related-view-link">
                            <span>Browse All Cabs</span>
                            <svg viewBox="0 0 24 24" fill="currentColor" width="17" height="17" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                        </a>
                    </div>
                    <div class="tours-grid-catalog tours-grid-3">
                    @foreach ($relatedCabs as $rel)
                        <article class="pkg-card discovery-tour-card tour-card">
                            <a href="{{ route('cabs.show', $rel) }}" class="pkg-compact-media discovery-tour-thumb" aria-label="{{ $rel->name }}">
                                <img src="{{ $rel->imageUrl() }}" alt="{{ $rel->name }}" loading="lazy" class="pkg-card-img">
                                <span class="pkg-compact-dest brush-pill">{{ $rel->base_location }}</span>
                                <span class="pkg-compact-rating brush-pill brush-pill--dark">
                                    <span>{{ $rel->seats }} Seats</span>
                                </span>
                            </a>
                            <div class="pkg-card-body discovery-tour-body">
                                <div class="pkg-card-main">
                                    <div class="pkg-card-meta">
                                        <span class="pkg-duration">{{ $rel->categoryLabel() }}</span>
                                        <span class="pkg-meta-dot" aria-hidden="true"></span>
                                        <span class="pkg-type">{{ ucfirst($rel->transmission) }} &bull; {{ ucfirst($rel->fuel_type) }}</span>
                                    </div>
                                    <h3 class="pkg-card-title discovery-tour-title">
                                        <a href="{{ route('cabs.show', $rel) }}">{{ $rel->name }}</a>
                                    </h3>
                                </div>
                                <div class="pkg-card-footer discovery-tour-footer">
                                    <div class="pkg-price-group">
                                        <div class="pkg-price-row">
                                            <span class="pkg-currency">₹</span>
                                            <span class="pkg-val">{{ number_format((float) $rel->price_per_day, 0) }}</span>
                                            <span class="pkg-unit">/ day</span>
                                        </div>
                                    </div>
                                    <a href="{{ route('cabs.show', $rel) }}" class="pkg-book-link">
                                        <span>View Cab</span>
                                        <svg viewBox="0 0 24 24" fill="currentColor" width="14" height="14" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                </div>
            </div>
        </section>
    @endif

    @push('scripts')
        <script>
            (function () {
                var dayPrice = parseFloat(document.getElementById('cabDayPrice')?.dataset.price || '0');
                var tripTypeSelect = document.getElementById('trip_type');
                var pickupInput = document.getElementById('pickup_date');
                var returnInput = document.getElementById('return_date');
                var returnGroup = document.getElementById('returnDateGroup');
                var tripHint = document.getElementById('cabTripHint');
                var daysLabel = document.getElementById('cabDaysLabel');
                var totalEl = document.getElementById('cabLiveTotal');

                function updateCabEstimate() {
                    if (!pickupInput || !totalEl || !daysLabel) return;

                    var tripType = tripTypeSelect ? tripTypeSelect.value : 'round_trip';
                    var isSingleTransfer = (tripType === 'one_way' || tripType === 'airport_transfer');

                    if (returnGroup && returnInput) {
                        if (isSingleTransfer) {
                            returnGroup.style.display = 'none';
                            returnInput.value = '';
                        } else {
                            returnGroup.style.display = '';
                        }
                    }

                    if (pickupInput.value && returnInput) {
                        returnInput.min = pickupInput.value;
                        if (returnInput.value && returnInput.value < pickupInput.value) {
                            returnInput.value = pickupInput.value;
                        }
                    }

                    var days = 1;
                    if (!isSingleTransfer && pickupInput.value && returnInput && returnInput.value) {
                        var start = new Date(pickupInput.value);
                        var end = new Date(returnInput.value);
                        var diff = Math.round((end - start) / 86400000) + 1;
                        days = Math.max(1, isNaN(diff) ? 1 : diff);
                    }

                    if (tripHint) {
                        tripHint.textContent = isSingleTransfer
                            ? 'Single transfer trip: billed at 1 day base rate. Dropoff must be a different point.'
                            : 'Multi-day return date auto-calculates inclusive rental days.';
                    }

                    var total = days * dayPrice;
                    daysLabel.textContent = days + (days === 1 ? ' Day' : ' Days') + ' Est. Total:';
                    totalEl.textContent = '₹' + total.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                }

                tripTypeSelect?.addEventListener('change', updateCabEstimate);
                pickupInput?.addEventListener('change', updateCabEstimate);
                returnInput?.addEventListener('change', updateCabEstimate);
                updateCabEstimate();
            })();
        </script>
    @endpush
@endsection
