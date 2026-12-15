@php
    $mobileUser = auth()->user();
    $firstName = $mobileUser ? explode(' ', trim($mobileUser->name))[0] : 'Traveler';
    $mobileDestinations = ($allDestinations ?? collect())->take(4);
    $mobileCategories = ($categories ?? collect())->take(6);
    $mobileTours = ($featuredTours ?? collect())->take(4);
    $mobileGallery = ($galleryItems ?? collect())->take(4);
    $mobilePosts = ($blogPosts ?? collect())->take(3);
@endphp

<div class="m-only m-home-shell">
    {{-- Greeting, Search Pill & 4 Quick Service Tiles --}}
    <section class="m-home-greeting" aria-label="Welcome">
        <h1>Hi, {{ $firstName }}</h1>
        <p>Where do you want to go?</p>

        <button type="button" class="m-search-trigger" data-open-search-modal>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" width="18" height="18" aria-hidden="true">
                <circle cx="11" cy="11" r="7.5"/>
                <path d="M20 20L16.65 16.65"/>
            </svg>
            <span>Search destinations, packages...</span>
        </button>

        <div class="m-quick-services">
            <a href="{{ route('tours.index') }}" class="m-quick-service-tile">
                <span class="m-quick-service-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="20" height="20">
                        <rect x="2" y="7" width="20" height="14" rx="2"/>
                        <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                    </svg>
                </span>
                <span>Packages</span>
            </a>
            <a href="{{ route('hotels.index') }}" class="m-quick-service-tile">
                <span class="m-quick-service-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="20" height="20">
                        <path d="M3 21h18"/>
                        <path d="M5 21V7l8-4v18"/>
                        <path d="M19 21V11l-6-4"/>
                        <path d="M9 9v.01M9 12v.01M9 15v.01"/>
                    </svg>
                </span>
                <span>Hotels</span>
            </a>
            <a href="{{ route('cabs.index') }}" class="m-quick-service-tile">
                <span class="m-quick-service-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="20" height="20">
                        <path d="M5 17h14v-5l-2-5H7l-2 5v5z"/>
                        <circle cx="7.5" cy="17.5" r="1.5"/>
                        <circle cx="16.5" cy="17.5" r="1.5"/>
                    </svg>
                </span>
                <span>Cabs</span>
            </a>
            <a href="{{ route('placements.index') }}" class="m-quick-service-tile">
                <span class="m-quick-service-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="20" height="20">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                </span>
                <span>Careers</span>
            </a>
        </div>
    </section>

    {{-- Top Destinations (2-Column Photo Tiles) --}}
    @if ($mobileDestinations->isNotEmpty())
        <section class="m-section" aria-label="Top Destinations">
            <div class="m-section-head">
                <h2 class="m-section-title">Top Destinations</h2>
                <a href="{{ route('destinations.index') }}" class="m-section-link">View All</a>
            </div>
            <div class="m-photo-grid">
                @foreach ($mobileDestinations as $dest)
                    <x-mobile.photo-tile
                        :href="route('destinations.show', $dest)"
                        :image="$dest->imageUrl()"
                        :title="$dest->name"
                        :badge="$dest->tours_count ? $dest->tours_count.' Tours' : null"
                    />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Tour Categories (2-Column Icon Tiles) --}}
    @if ($mobileCategories->isNotEmpty())
        <section class="m-section" aria-label="Tour Categories">
            <div class="m-section-head">
                <h2 class="m-section-title">Tour Categories</h2>
                <a href="{{ route('tours.index') }}" class="m-section-link">Explore</a>
            </div>
            <div class="m-cat-grid">
                @foreach ($mobileCategories as $category)
                    <a href="{{ route('tours.index', ['category' => $category->slug]) }}" class="m-cat-tile">
                        <span class="m-cat-tile-icon">
                            <img src="{{ $category->imageUrl() }}" alt="{{ $category->name }}" loading="lazy">
                        </span>
                        <div class="m-cat-tile-foot">
                            <span class="m-cat-tile-name">{{ $category->name }}</span>
                            <span class="m-cat-tile-chevron" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="12" height="12"><polyline points="9 18 15 12 9 6"/></svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Popular Tour Packages (Horizontal App List Cards) --}}
    @if ($mobileTours->isNotEmpty())
        <section class="m-section" aria-label="Tour Packages">
            <div class="m-section-head">
                <h2 class="m-section-title">Tour Packages</h2>
                <a href="{{ route('tours.index') }}" class="m-section-link">View All</a>
            </div>
            <div class="m-list-stack">
                @foreach ($mobileTours as $tour)
                    <x-mobile.list-card
                        :href="route('tours.show', $tour)"
                        :image="$tour->imageUrl()"
                        :title="$tour->title"
                        :subtitle="$tour->displayDuration().($tour->location ? ' • '.$tour->location : '')"
                        :price="'₹'.number_format((float) $tour->price, 0)"
                        price-unit="person"
                    />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Plan Your Custom Trip Card --}}
    <section class="m-section" aria-label="Plan Your Trip">
        <div class="m-section-head">
            <h2 class="m-section-title">Plan Your Trip</h2>
        </div>
        <div class="m-plan-banner">
            <div class="m-plan-banner-media">
                <img src="{{ asset('images/himachal/spiti.jpg') }}" alt="Plan your custom Himachal trip" loading="lazy">
            </div>
            <div class="m-plan-banner-body">
                <h3>Get a Custom Travel Plan</h3>
                <p>Tell us your travel preferences and our specialists will craft a personalized itinerary for you.</p>
                <ul class="m-plan-checks">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" width="16" height="16"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Custom Itinerary</span>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" width="16" height="16"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Best Price Guaranteed</span>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" width="16" height="16"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>24/7 Local Expert Support</span>
                    </li>
                </ul>
                <a href="{{ route('contact.create') }}" class="m-primary-btn">
                    <span>Plan My Trip</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="15" height="15" aria-hidden="true">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- Recent Gallery (2-Column Photo Grid) --}}
    @if ($mobileGallery->isNotEmpty())
        <section class="m-section" aria-label="Gallery">
            <div class="m-section-head">
                <h2 class="m-section-title">Gallery</h2>
                <a href="{{ route('gallery.index') }}" class="m-section-link">View All</a>
            </div>
            <div class="m-photo-grid">
                @foreach ($mobileGallery as $item)
                    <x-mobile.photo-tile
                        :href="route('gallery.index')"
                        :image="$item->imageUrl()"
                        :title="$item->title"
                    />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Traveler Testimonials (Horizontal Snap Carousel) --}}
    @if (isset($testimonials) && $testimonials->isNotEmpty())
        <section class="m-section" aria-label="Traveler Testimonials">
            <div class="m-section-head">
                <h2 class="m-section-title">What Travelers Say</h2>
                <span class="m-testimonial-kpi-pill">99% Positive</span>
            </div>
            <div class="m-testimonials-rail">
                @foreach ($testimonials->take(6) as $testimonial)
                    @php
                        $stars = max(1, min(5, (int) ($testimonial->rating ?? 5)));
                    @endphp
                    <article class="m-testimonial-card">
                        <div class="m-testimonial-top">
                            <div class="m-testimonial-stars" aria-label="{{ $stars }} out of 5 stars">
                                @for ($s = 1; $s <= 5; $s++)
                                    <svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true"
                                        fill="{{ $s <= $stars ? '#F59E0B' : '#DCE7EE' }}">
                                        <path d="M12 2.5l2.9 5.88 6.49.94-4.7 4.58 1.11 6.46L12 17.3l-5.8 3.06 1.11-6.46-4.7-4.58 6.49-.94L12 2.5z" />
                                    </svg>
                                @endfor
                            </div>
                            <span class="m-testimonial-quote-mark" aria-hidden="true">&ldquo;</span>
                        </div>

                        <p class="m-testimonial-quote">{{ $testimonial->quote }}</p>

                        <div class="m-testimonial-author">
                            <img src="{{ $testimonial->avatarUrl() }}" alt="{{ $testimonial->client_name }}" class="m-testimonial-avatar" loading="lazy">
                            <div class="m-testimonial-author-info">
                                <strong>{{ $testimonial->client_name }}</strong>
                                @if ($testimonial->client_role)
                                    <span>{{ $testimonial->client_role }}</span>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- News & Articles (Horizontal App Cards) --}}
    @if ($mobilePosts->isNotEmpty())
        <section class="m-section" aria-label="News and Articles">
            <div class="m-section-head">
                <h2 class="m-section-title">News &amp; Articles</h2>
                <a href="{{ route('blog.index') }}" class="m-section-link">View All</a>
            </div>
            <div class="m-list-stack">
                @foreach ($mobilePosts as $post)
                    <x-mobile.list-card
                        :href="route('blog.show', $post)"
                        :image="$post->imageUrl()"
                        :title="$post->title"
                        :subtitle="($post->published_at ?? $post->created_at)->format('M d, Y').' • '.$post->read_time"
                        :show-arrow="false"
                    />
                @endforeach
            </div>
        </section>
    @endif
</div>
