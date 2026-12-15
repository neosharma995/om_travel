@extends('layouts.website')

@section('title', $hotel->name.' — Hotel Booking — '.($siteSettings['site_name'] ?? 'OmTravel'))
@section('meta_title', $hotel->seoTitle($hotel->name.' — '.$hotel->location, $siteSettings['site_name'] ?? 'OmTravel'))
@section('meta_description', $hotel->seoDescription($hotel->summary ?: $hotel->description))
@section('meta_keywords', $hotel->seoKeywords() ?? '')
@section('meta_robots', $hotel->seoRobots())
@section('og_image', $hotel->seoOgImageUrl())
@section('og_type', 'product')

@push('structured_data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Hotel',
    'name' => $hotel->name,
    'description' => $hotel->seoDescription($hotel->summary ?: $hotel->description),
    'image' => url($hotel->seoOgImageUrl()),
    'url' => route('hotels.show', $hotel),
    'address' => $hotel->location,
    'priceRange' => '₹'.number_format((float) $hotel->price_per_night, 0).'/night',
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
    <section class="page-banner detail-page-banner" style="--hero-bg: url('{{ \App\Support\MediaUrl::resolve($hotel->image, asset('images/himachal/spiti.jpg')) }}');">
        <div class="container">
            <div class="tour-hero-top-nav">
                <nav class="tour-breadcrumbs" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span class="crumb-sep">&rsaquo;</span>
                    <a href="{{ route('hotels.index') }}">Hotels</a>
                    <span class="crumb-sep">&rsaquo;</span>
                    <span class="crumb-current">{{ $hotel->name }}</span>
                </nav>
            </div>

            <div class="tour-hero-header-content">
                <div class="tour-hero-badges-strip">
                    <span class="tour-badge tour-badge--category">{{ $hotel->star_rating }}&#9733; {{ $hotel->propertyTypeLabel() }}</span>
                    @if ($hotel->destination)
                        <span class="tour-badge tour-badge--type">{{ $hotel->destination->name }}</span>
                    @endif
                    <span class="tour-badge tour-badge--location">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <span>{{ $hotel->location }}</span>
                    </span>
                    <span class="tour-badge tour-badge--rating">
                        <svg viewBox="0 0 24 24" fill="currentColor" width="13" height="13"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <span>{{ number_format((float) $hotel->rating, 1) }}/5.0</span>
                    </span>
                </div>

                <h1 class="tour-detail-heading">{{ $hotel->name }}</h1>
                @if ($hotel->summary)
                    <p class="tour-detail-summary-lead">{{ $hotel->summary }}</p>
                @endif
            </div>
        </div>
    </section>

    <section class="tour-detail-showcase-strip">
        <div class="container">
            <div class="tour-key-specs-ribbon">
                    <div class="tour-spec-item">
                        <div class="tour-spec-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M2 17v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5"/><path d="M2 17h20"/></svg>
                        </div>
                        <div class="tour-spec-text">
                            <span class="tour-spec-label">Suite Category</span>
                            <strong class="tour-spec-value">{{ $hotel->room_type }}</strong>
                        </div>
                    </div>

                    <div class="tour-spec-item">
                        <div class="tour-spec-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                        </div>
                        <div class="tour-spec-text">
                            <span class="tour-spec-label">Occupancy</span>
                            <strong class="tour-spec-value">Max {{ $hotel->max_guests_per_room }} Guests / Room</strong>
                        </div>
                    </div>

                    <div class="tour-spec-item">
                        <div class="tour-spec-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div class="tour-spec-text">
                            <span class="tour-spec-label">Check-In / Out</span>
                            <strong class="tour-spec-value">{{ $hotel->check_in_time }} / {{ $hotel->check_out_time }}</strong>
                        </div>
                    </div>

                    <div class="tour-spec-item">
                        <div class="tour-spec-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </div>
                        <div class="tour-spec-text">
                            <span class="tour-spec-label">Hospitality</span>
                            <strong class="tour-spec-value">Verified Partner Stay</strong>
                        </div>
                    </div>
            </div>
        </div>
    </section>

    <section class="page-section tour-detail-section">
        <div class="container">
            {{-- Native Mobile Hotel Details Hero, Sheet & Underline Tabs --}}
            <div class="m-only m-hotel-detail-top">
                <div class="m-detail-hero"
                     tabindex="0"
                     role="button"
                     aria-label="View {{ $hotel->name }} photo"
                     data-lightbox-src="{{ $hotel->imageUrl() }}"
                     data-lightbox-title="{{ $hotel->name }}"
                     data-lightbox-location="{{ $hotel->location }}">
                    <img src="{{ $hotel->imageUrl() }}" alt="{{ $hotel->name }}">
                    <div class="m-detail-hero-overlay"></div>
                    <span class="m-detail-hero-badge">{{ $hotel->propertyTypeLabel() }}</span>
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
                    <h1 class="m-detail-title">{{ $hotel->name }}</h1>

                    <div class="m-detail-subrow">
                        <span class="m-detail-subitem">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>{{ $hotel->location }}</span>
                        </span>
                        <span class="m-detail-subitem m-detail-subitem--rating">
                            <svg viewBox="0 0 24 24" fill="currentColor" width="13" height="13"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            <span>{{ $hotel->star_rating }} Star</span>
                        </span>
                    </div>

                    <div class="m-detail-specs">
                        <div class="m-detail-spec">
                            <span class="m-detail-spec-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/></svg>
                            </span>
                            <span class="m-detail-spec-label">{{ $hotel->room_type }}</span>
                        </div>
                        <div class="m-detail-spec">
                            <span class="m-detail-spec-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                            </span>
                            <span class="m-detail-spec-label">Max {{ $hotel->max_guests_per_room }}</span>
                        </div>
                        <div class="m-detail-spec">
                            <span class="m-detail-spec-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </span>
                            <span class="m-detail-spec-label">{{ $hotel->check_in_time }}</span>
                        </div>
                        <div class="m-detail-spec">
                            <span class="m-detail-spec-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            </span>
                            <span class="m-detail-spec-label">Verified</span>
                        </div>
                    </div>

                    <div class="m-detail-price-row">
                        <div class="m-detail-price-main">
                            <span>₹{{ number_format((float) $hotel->price_per_night, 0) }}</span>
                            <span style="font-size: 11px; font-weight: 500; color: #6B828E;">/ night</span>
                        </div>
                        <span class="m-detail-verified-pill">Available Now</span>
                    </div>

                    <a href="#hotelBookingCard" class="m-primary-btn">
                        <span>Reserve Stay</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="13" height="13" aria-hidden="true">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                    </a>
                </div>

                @if (! empty($hotel->amenities))
                    <div class="m-detail-tabs m-detail-tabs--2" data-m-detail-tabs role="tablist" aria-label="Hotel details sections">
                        <button type="button" class="m-detail-tab is-active" data-m-detail-tab="overview" role="tab" aria-selected="true">Overview</button>
                        <button type="button" class="m-detail-tab" data-m-detail-tab="amenities" role="tab" aria-selected="false">Amenities</button>
                    </div>
                @endif
            </div>

            <div class="tour-detail-grid-layout">
                <div class="tour-detail-content-area">
                    <div class="tour-hero-gallery-wrap">
                        <div class="tour-hero-media-card"
                             tabindex="0"
                             role="button"
                             aria-label="View {{ $hotel->name }} photo"
                             data-lightbox-src="{{ $hotel->imageUrl() }}"
                             data-lightbox-title="{{ $hotel->name }}"
                             data-lightbox-location="{{ $hotel->location }}">

                            <img src="{{ $hotel->imageUrl() }}" alt="{{ $hotel->name }}" class="tour-hero-cover-img">
                            <div class="tour-hero-cover-overlay"></div>

                            <div class="tour-hero-overlay-top">
                                <span class="tour-hero-destination-pill">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="12" height="12"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span>{{ $hotel->location }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="tour-section-block tour-overview-block" data-m-detail-panel="overview">
                        <div class="tour-block-header">
                            <span class="tour-block-eyebrow">About the Property</span>
                            <h2 class="tour-block-title">Mountain Hospitality &amp; Stay Experience</h2>
                        </div>
                        <div class="tour-description-prose">
                            @php
                                $descParagraphs = array_filter(array_map('trim', preg_split('/\r\n\r\n|\n\n/', $hotel->description)));
                            @endphp
                            @if (! empty($descParagraphs))
                                @foreach ($descParagraphs as $descP)
                                    <p class="tour-desc-paragraph">{{ $descP }}</p>
                                @endforeach
                            @else
                                <p class="tour-desc-paragraph">{{ $hotel->description }}</p>
                            @endif
                        </div>
                    </div>

                    @if (! empty($hotel->amenities))
                        <div class="tour-section-block tour-highlights-block" data-m-detail-panel="amenities">
                            <div class="tour-block-header">
                                <span class="tour-block-eyebrow">Stay Amenities</span>
                                <h3 class="tour-block-title">In-Property Comforts &amp; Facilities</h3>
                            </div>
                            <div class="tour-highlights-grid">
                                @foreach ($hotel->amenities as $index => $amenity)
                                    <div class="tour-highlight-card">
                                        <div class="tour-highlight-badge">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" width="14" height="14">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                        </div>
                                        <div class="tour-highlight-content">
                                            <span class="tour-highlight-step">Amenity 0{{ $index + 1 }}</span>
                                            <h4 class="tour-highlight-title">{{ $amenity }}</h4>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <aside class="tour-booking-sidebar-wrap">
                    <div class="tour-booking-card" id="hotelBookingCard">
                        <div class="booking-card-header">
                            <span class="booking-card-eyebrow">Reserve Your Stay</span>
                            <div class="booking-price-line">
                                <span class="booking-price-curr">₹</span>
                                <span class="booking-price-amount" id="hotelNightPrice" data-price="{{ (float) $hotel->price_per_night }}">{{ number_format((float) $hotel->price_per_night, 2) }}</span>
                                <span class="booking-price-period">/ Night</span>
                            </div>
                            <div class="booking-badge-meta">
                                <span class="booking-duration-badge">{{ $hotel->room_type }}</span>
                                <span class="booking-status-badge">Instant Request</span>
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
                                <span id="hotelStayLabel">2 Nights • 1 Room Total:</span>
                            </div>
                            <strong class="est-total-value" id="hotelLiveTotal">₹{{ number_format((float) \App\Models\HotelBooking::calculateTotalPrice((float) $hotel->price_per_night, 2, 1, 'breakfast_included'), 2) }}</strong>
                        </div>

                        @if (session('booking_success'))
                            <div class="alert alert-success booking-success-alert">
                                <span>{{ session('booking_success') }}</span>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-error booking-error-alert">
                                <span>Please review the highlighted stay reservation fields below.</span>
                            </div>
                        @endif

                        <form action="{{ route('hotels.book', $hotel) }}" method="POST" class="tour-booking-form" id="hotelBookingForm" data-supplements='@json($mealSupplements)' data-max-per-room="{{ (int) $hotel->max_guests_per_room }}">
                            @csrf

                            <div class="form-group">
                                <label for="customer_name" class="form-label">Guest Name <span class="req-star">*</span></label>
                                <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" class="form-control @error('customer_name') is-invalid @enderror" placeholder="Primary guest name" required>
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

                            <div class="form-row-2">
                                <div class="form-group">
                                    <label for="check_in_date" class="form-label">Check-In <span class="req-star">*</span></label>
                                    <input type="date" id="check_in_date" name="check_in_date" value="{{ old('check_in_date', now()->addDays(7)->toDateString()) }}" min="{{ now()->toDateString() }}" class="form-control @error('check_in_date') is-invalid @enderror" required>
                                    @error('check_in_date') <span class="field-error">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group">
                                    <label for="check_out_date" class="form-label">Check-Out <span class="req-star">*</span></label>
                                    <input type="date" id="check_out_date" name="check_out_date" value="{{ old('check_out_date', now()->addDays(9)->toDateString()) }}" min="{{ now()->addDay()->toDateString() }}" class="form-control @error('check_out_date') is-invalid @enderror" required>
                                    @error('check_out_date') <span class="field-error">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="form-row-2">
                                <div class="form-group">
                                    <label for="rooms_count" class="form-label">Rooms <span class="req-star">*</span></label>
                                    <input type="number" id="rooms_count" name="rooms_count" value="{{ old('rooms_count', 1) }}" min="1" max="20" class="form-control @error('rooms_count') is-invalid @enderror" required>
                                    @error('rooms_count') <span class="field-error">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group">
                                    <label for="guests_count" class="form-label">Total Guests <span class="req-star">*</span></label>
                                    <input type="number" id="guests_count" name="guests_count" value="{{ old('guests_count', 2) }}" min="1" max="60" class="form-control @error('guests_count') is-invalid @enderror" required>
                                    @error('guests_count') <span class="field-error">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <small id="hotelCapacityHint" class="booking-form-hint"></small>

                            <div class="form-group">
                                <label for="meal_plan" class="form-label">Meal Plan <span class="req-star">*</span></label>
                                <select id="meal_plan" name="meal_plan" class="form-control @error('meal_plan') is-invalid @enderror" required>
                                    @foreach ($mealPlans as $key => $label)
                                        @php $supp = $mealSupplements[$key] ?? 0; @endphp
                                        <option value="{{ $key }}" @selected(old('meal_plan', 'breakfast_included') === $key)>
                                            {{ $label }}@if($supp > 0) (+₹{{ number_format($supp, 0) }}/rm/nt)@endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('meal_plan') <span class="field-error">{{ $message }}</span> @enderror
                            </div>

                            <div class="form-group">
                                <label for="special_requests" class="form-label">Room Preferences</label>
                                <textarea id="special_requests" name="special_requests" class="form-control" rows="2" placeholder="Valley-facing floor, extra bed, airport transfer...">{{ old('special_requests') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-cyan tour-booking-submit-btn">
                                <span>Request Room Reservation</span>
                                <svg viewBox="0 0 24 24" fill="currentColor" width="19" height="19" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                            </button>
                        </form>
                    </div>
                </aside>
            </div>
        </div>
    </section>

    @if ($relatedHotels->count() > 0)
        <section class="page-section tours-discovery-section">
            <div class="container">
                <div class="tour-related-packages-section" style="margin-top: 0; padding-top: 0; border-top: none;">
                    <div class="tour-related-header">
                        <div class="related-copy">
                            <span class="related-eyebrow">More Properties</span>
                            <h2 class="related-main-heading">Explore Other Stays</h2>
                        </div>
                        <a href="{{ route('hotels.index') }}" class="btn btn-outline-soft related-view-link">
                            <span>Browse All Stays</span>
                            <svg viewBox="0 0 24 24" fill="currentColor" width="17" height="17" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                        </a>
                    </div>
                    <div class="tours-grid-catalog tours-grid-3">
                    @foreach ($relatedHotels as $rel)
                        <article class="pkg-card discovery-tour-card tour-card">
                            <a href="{{ route('hotels.show', $rel) }}" class="pkg-compact-media discovery-tour-thumb" aria-label="{{ $rel->name }}">
                                <img src="{{ $rel->imageUrl() }}" alt="{{ $rel->name }}" loading="lazy" class="pkg-card-img">
                                <span class="pkg-compact-dest brush-pill">{{ $rel->location }}</span>
                                <span class="pkg-compact-rating brush-pill brush-pill--dark">
                                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    <span>{{ number_format((float) $rel->rating, 1) }}</span>
                                </span>
                            </a>
                            <div class="pkg-card-body discovery-tour-body">
                                <div class="pkg-card-main">
                                    <div class="pkg-card-meta">
                                        <span class="pkg-duration">{{ $rel->star_rating }}&#9733; {{ $rel->propertyTypeLabel() }}</span>
                                        <span class="pkg-meta-dot" aria-hidden="true"></span>
                                        <span class="pkg-type">{{ $rel->room_type }}</span>
                                    </div>
                                    <h3 class="pkg-card-title discovery-tour-title">
                                        <a href="{{ route('hotels.show', $rel) }}">{{ $rel->name }}</a>
                                    </h3>
                                </div>
                                <div class="pkg-card-footer discovery-tour-footer">
                                    <div class="pkg-price-group">
                                        <div class="pkg-price-row">
                                            <span class="pkg-currency">₹</span>
                                            <span class="pkg-val">{{ number_format((float) $rel->price_per_night, 0) }}</span>
                                            <span class="pkg-unit">/ night</span>
                                        </div>
                                    </div>
                                    <a href="{{ route('hotels.show', $rel) }}" class="pkg-book-link">
                                        <span>View Stay</span>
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
                var form = document.getElementById('hotelBookingForm');
                var nightPrice = parseFloat(document.getElementById('hotelNightPrice')?.dataset.price || '0');
                var maxPerRoom = Math.max(1, parseInt(form?.dataset.maxPerRoom || '3', 10) || 3);
                var supplements = form ? JSON.parse(form.dataset.supplements || '{}') : {};
                var checkIn = document.getElementById('check_in_date');
                var checkOut = document.getElementById('check_out_date');
                var rooms = document.getElementById('rooms_count');
                var guests = document.getElementById('guests_count');
                var mealPlan = document.getElementById('meal_plan');
                var capHint = document.getElementById('hotelCapacityHint');
                var stayLabel = document.getElementById('hotelStayLabel');
                var totalEl = document.getElementById('hotelLiveTotal');

                function syncDates() {
                    if (!checkIn || !checkOut || !checkIn.value) return;
                    var inDate = new Date(checkIn.value);
                    var nextDate = new Date(inDate.getTime() + 86400000);
                    var nextIso = nextDate.toISOString().slice(0, 10);
                    checkOut.min = nextIso;
                    if (!checkOut.value || checkOut.value <= checkIn.value) {
                        checkOut.value = nextIso;
                    }
                }

                function syncRoomsToGuests(autoAdjustRooms) {
                    if (!rooms || !guests) return;
                    var guestCount = Math.max(1, parseInt(guests.value || '1', 10) || 1);
                    var minRooms = Math.max(1, Math.ceil(guestCount / maxPerRoom));
                    var maxRooms = Math.min(20, guestCount);
                    rooms.min = minRooms;
                    rooms.max = maxRooms;

                    var currentRooms = parseInt(rooms.value || '1', 10) || 1;
                    if (autoAdjustRooms) {
                        if (currentRooms < minRooms) currentRooms = minRooms;
                        if (currentRooms > maxRooms) currentRooms = maxRooms;
                        rooms.value = currentRooms;
                    }

                    if (capHint) {
                        capHint.textContent = `Max ${maxPerRoom} guests/room • Minimum ${minRooms} room${minRooms > 1 ? 's' : ''} needed for ${guestCount} guest${guestCount > 1 ? 's' : ''}.`;
                    }
                }

                function updateHotelEstimate() {
                    if (!checkIn || !checkOut || !rooms || !mealPlan || !stayLabel || !totalEl) return;
                    var nights = 1;
                    if (checkIn.value && checkOut.value) {
                        var s = new Date(checkIn.value);
                        var e = new Date(checkOut.value);
                        var diff = Math.round((e - s) / 86400000);
                        nights = Math.max(1, isNaN(diff) ? 1 : diff);
                    }
                    var rmCount = Math.max(1, parseInt(rooms.value || '1', 10) || 1);
                    var supp = parseFloat(supplements[mealPlan.value] || '0');
                    var total = (nightPrice + supp) * nights * rmCount;
                    stayLabel.textContent = nights + (nights === 1 ? ' Night' : ' Nights') + ' • ' + rmCount + (rmCount === 1 ? ' Room' : ' Rooms') + ' Total:';
                    totalEl.textContent = '₹' + total.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                }

                checkIn?.addEventListener('change', function () {
                    syncDates();
                    updateHotelEstimate();
                });
                checkOut?.addEventListener('change', updateHotelEstimate);
                guests?.addEventListener('input', function () {
                    syncRoomsToGuests(true);
                    updateHotelEstimate();
                });
                rooms?.addEventListener('input', function () {
                    syncRoomsToGuests(false);
                    updateHotelEstimate();
                });
                mealPlan?.addEventListener('change', updateHotelEstimate);

                syncDates();
                syncRoomsToGuests(true);
                updateHotelEstimate();
            })();
        </script>
    @endpush
@endsection
