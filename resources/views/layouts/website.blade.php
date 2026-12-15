<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.seo-head')
    <link rel="icon" type="image/png" href="{{ asset('images/logos/omtravel-icon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logos/omtravel-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Dancing+Script:wght@600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/website.css') }}?v={{ filemtime(public_path('css/website.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/mobile-app.css') }}?v={{ filemtime(public_path('css/mobile-app.css')) }}">
    @if (request()->routeIs('home'))
        <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
        <link rel="preload" as="image" href="{{ asset('images/loader/himalayan-helipad-bg.jpg') }}">
        <link rel="preload" as="fetch" crossorigin href="{{ asset('models/as350-tourist.glb') }}">
        <link rel="stylesheet" href="{{ asset('css/airplane-loader.css') }}?v={{ filemtime(public_path('css/airplane-loader.css')) }}">
    @endif
</head>
<body class="{{ request()->routeIs('home') ? 'is-home-page' : '' }}">
    @php
        $mobileBarTitle = trim(preg_replace('/\s*[—–-]\s*[^—–-]+$/u', '', html_entity_decode(trim($__env->yieldContent('title', 'OmTravel')), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if ($mobileBarTitle === '') {
            $mobileBarTitle = $siteSettings['site_name'] ?? 'OmTravel';
        }
    @endphp
    <x-mobile.app-bar
        :variant="request()->routeIs('home') ? 'home' : 'inner'"
        :title="$mobileBarTitle"
        portal="travel"
    />

    <div class="top-bar">
        <div class="container-wide top-bar-inner">
            <div class="top-bar-info">
                <span class="top-bar-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <span>{{ $siteSettings['topbar_address'] ?? '45 New Eskaton Road, Austria' }}</span>
                </span>
                <span class="top-bar-sep"></span>
                <span class="top-bar-item">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span>{{ $siteSettings['topbar_hours'] ?? 'Sun to Friday: 8.00 am - 7.00 pm' }}</span>
                </span>
            </div>
            <div class="top-bar-links">
                <a href="{{ route('gallery.index') }}" class="{{ request()->routeIs('gallery.*') ? 'is-active' : '' }}">Gallery</a>
                <span class="top-bar-sep"></span>
                <a href="{{ route('blog.index') }}" class="{{ request()->routeIs('blog.*') ? 'is-active' : '' }}">Blog</a>
                <span class="top-bar-sep"></span>
                @auth
                    <a href="{{ auth()->user()->dashboardRoute() }}">My Account</a>
                @else
                    <a href="{{ route('login') }}">Sign In</a>
                @endauth
                <div class="top-bar-socials">
                    <a href="#facebook" class="top-social-circle" aria-label="Facebook">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                    </a>
                    <a href="#instagram" class="top-social-circle" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
                    </a>
                    <a href="#youtube" class="top-social-circle" aria-label="YouTube">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M21.58 7.19a2.5 2.5 0 0 0-1.76-1.77C18.26 5 12 5 12 5s-6.26 0-7.82.42A2.5 2.5 0 0 0 2.42 7.2 26.24 26.24 0 0 0 2 12a26.24 26.24 0 0 0 .42 4.81 2.5 2.5 0 0 0 1.76 1.77C5.74 19 12 19 12 19s6.26 0 7.82-.42a2.5 2.5 0 0 0 1.76-1.77A26.24 26.24 0 0 0 22 12a26.24 26.24 0 0 0-.42-4.81zM10 15V9l5.2 3-5.2 3z"/></svg>
                    </a>
                    <a href="#twitter" class="top-social-circle" aria-label="X">
                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <header class="site-header" id="siteHeader">
        <div class="container-wide">
            <div class="navbar-inner">
                <a href="{{ route('home') }}" class="single-brand-logo" title="{{ $siteSettings['site_name'] ?? 'OmTravel' }}">
                    <img src="{{ asset('images/logos/omtravel-logo.png') }}" alt="{{ $siteSettings['site_name'] ?? 'OmTravel' }}" class="portal-logo-img">
                </a>

                <nav class="nav-menu" id="navMenu">
                    <div class="nav-drawer-header">
                        <a href="{{ route('home') }}" class="nav-drawer-logo" title="{{ $siteSettings['site_name'] ?? 'OmTravel' }}">
                            <img src="{{ asset('images/logos/omtravel-logo.png') }}" alt="{{ $siteSettings['site_name'] ?? 'OmTravel' }}">
                        </a>
                        <button type="button" class="nav-drawer-close" id="navDrawerClose" aria-label="Close navigation menu">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                    </div>
                    <button type="button" class="nav-drawer-search-btn" id="navDrawerSearchTrigger" aria-label="Open search">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <span>Search tours, cabs, hotels...</span>
                    </button>
                    <ul class="nav-links">
                        <li>
                            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">
                                <span class="nav-item-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></span>
                                <span>Home</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('tours.index') }}" class="{{ request()->routeIs('tours.*') ? 'is-active' : '' }}">
                                <span class="nav-item-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg></span>
                                <span>Tours</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('cabs.index') }}" class="{{ request()->routeIs('cabs.*') ? 'is-active' : '' }}">
                                <span class="nav-item-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 17h14v-5l-2-5H7L5 12v5Z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg></span>
                                <span>Cabs</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('hotels.index') }}" class="{{ request()->routeIs('hotels.*') ? 'is-active' : '' }}">
                                <span class="nav-item-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21V7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14"/><path d="M3 16h18"/><path d="M7 16v-3a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v3"/></svg></span>
                                <span>Hotels</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('destinations.index') }}" class="{{ request()->routeIs('destinations.*') ? 'is-active' : '' }}">
                                <span class="nav-item-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></span>
                                <span>Destinations</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('contact.create') }}" class="{{ request()->routeIs('contact.*') ? 'is-active' : '' }}">
                                <span class="nav-item-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>
                                <span>Contact Us</span>
                            </a>
                        </li>
                    </ul>

                    <div class="nav-mobile-footer">
                        <div class="nav-mobile-info">
                            <span class="nav-mobile-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>{{ $siteSettings['topbar_address'] ?? '45 New Eskaton Road, Austria' }}</span>
                            </span>
                            <span class="nav-mobile-item">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <span>{{ $siteSettings['topbar_hours'] ?? 'Sun to Friday: 8.00 am - 7.00 pm' }}</span>
                            </span>
                        </div>
                        <div class="nav-mobile-actions">
                            @auth
                                <a href="{{ auth()->user()->dashboardRoute() }}" class="btn btn-outline-white nav-auth-btn">
                                    {{ auth()->user()->isAdmin() ? 'Admin Panel' : 'My Trips' }}
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline-white nav-auth-btn">Sign In</a>
                            @endauth
                            <a href="{{ route('tours.index') }}" class="btn btn-cyan nav-book-btn">
                                <span>Book Now</span>
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                            </a>
                        </div>
                    </div>
                </nav>

                <div class="header-right-controls">
                    <div class="portal-toggle-switch" role="navigation" aria-label="Switch Portal">
                        <a href="{{ route('home') }}" class="portal-toggle-option is-active" aria-current="page" title="Travel Website">
                            <img src="{{ asset('images/logos/omtravel-icon.png') }}" alt="Travel" class="portal-toggle-icon">
                            <span class="portal-toggle-label">Travel</span>
                        </a>
                        <a href="{{ route('placements.index') }}" class="portal-toggle-option" title="Switch to Placements Portal">
                            <img src="{{ asset('images/logos/placements-icon.png') }}" alt="Placements" class="portal-toggle-icon">
                            <span class="portal-toggle-label">Placements</span>
                        </a>
                    </div>

                    <div class="nav-actions">
                        <button type="button" class="nav-search-btn" id="navSearchTrigger" aria-label="Search tours, cabs, hotels, and destinations" aria-haspopup="dialog" aria-controls="globalSearchModal">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        </button>
                        <a href="{{ route('tours.index') }}" class="btn btn-cyan nav-book-btn">
                            <span>Book Now</span>
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                        </a>
                    </div>

                    <button type="button" class="nav-toggle" id="navToggle" aria-label="Toggle Menu" aria-expanded="false" aria-controls="navMenu">
                        <svg class="ekit-menu-icon ekit-svg-icon icon-burger-menu" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" aria-hidden="true"><path d="M0 18.294h32v-2.563h-32v2.563zM11.519 25.975h20.481v-2.563h-20.481v2.563zM6.4 8.056v2.563h25.6v-2.563h-25.6z"></path></svg>
                    </button>
                </div>
            </div>
        </div>
    </header>
    <div class="nav-drawer-backdrop" id="navDrawerBackdrop" hidden></div>

        <main class="{{ request()->routeIs('home') ? '' : 'main-inner-space' }}">
            @hasSection('layout_content')
                @yield('layout_content')
            @else
                @yield('content')
            @endif
        </main>

        <footer class="site-footer">
            <div class="footer-mountain-anchor" aria-hidden="true">
                <div class="footer-mountain-divider">
                    <img src="{{ asset('images/footer-bottom-mountains.png') }}?v=4" alt="" width="1724" height="375" loading="lazy">
                </div>
            </div>

            <div class="container footer-grid">
                {{-- Col 1: Brand & Socials --}}
                <div class="footer-col footer-col-brand">
                    <a href="{{ route('home') }}" class="footer-brand-link" aria-label="{{ $siteSettings['site_name'] ?? 'OmTravel' }} Home">
                        <img src="{{ asset('images/logos/omtravel-logo.png') }}" alt="{{ $siteSettings['site_name'] ?? 'OmTravel' }}" class="footer-logo-img">
                    </a>
                    <p class="footer-about">
                        {{ !empty($siteSettings['footer_about']) ? $siteSettings['footer_about'] : 'Discover the world with OmTravel – your trusted partner for unforgettable travel experiences.' }}
                    </p>
                    <div class="footer-socials">
                        <a href="#facebook" class="social-circle" aria-label="Facebook">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
                        </a>
                        <a href="#instagram" class="social-circle" aria-label="Instagram">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1"/></svg>
                        </a>
                        <a href="#youtube" class="social-circle" aria-label="YouTube">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M21.58 7.19a2.5 2.5 0 0 0-1.76-1.77C18.26 5 12 5 12 5s-6.26 0-7.82.42A2.5 2.5 0 0 0 2.42 7.2 26.24 26.24 0 0 0 2 12a26.24 26.24 0 0 0 .42 4.81 2.5 2.5 0 0 0 1.76 1.77C5.74 19 12 19 12 19s6.26 0 7.82-.42a2.5 2.5 0 0 0 1.76-1.77A26.24 26.24 0 0 0 22 12a26.24 26.24 0 0 0-.42-4.81zM10 15V9l5.2 3-5.2 3z"/></svg>
                        </a>
                        <a href="#twitter" class="social-circle" aria-label="X">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Col 2: Quick Links --}}
                <div class="footer-col">
                    <h3 class="footer-heading">Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('tours.index') }}">Tours</a></li>
                        <li><a href="{{ route('cabs.index') }}">Cab Bookings</a></li>
                        <li><a href="{{ route('hotels.index') }}">Hotels &amp; Stays</a></li>
                        <li><a href="{{ route('destinations.index') }}">Destinations</a></li>
                        <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
                        <li><a href="{{ route('blog.index') }}">Blog</a></li>
                        <li><a href="{{ route('placements.index') }}">Placements</a></li>
                    </ul>
                </div>

                {{-- Col 3: Support --}}
                <div class="footer-col">
                    <h3 class="footer-heading">Support</h3>
                    <ul class="footer-links">
                        <!-- <li><a href="{{ route('home') }}#faq">FAQs</a></li> -->
                        <li><a href="{{ route('terms') }}">Terms &amp; Conditions</a></li>
                        <li><a href="{{ route('privacy') }}">Privacy Policy</a></li>
                        <li><a href="{{ route('contact.create') }}">Contact Us</a></li>
                    </ul>
                </div>

                {{-- Col 4: Contact Info --}}
                <div class="footer-col footer-col-contact">
                    <h3 class="footer-heading">Contact Info</h3>
                    <div class="footer-contact-list">
                        <div class="footer-contact-item">
                            <span class="footer-contact-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </span>
                            <span>{{ $siteSettings['topbar_address'] ?? '45 New Eskaton Road, Austria' }}</span>
                        </div>
                        <div class="footer-contact-item">
                            <span class="footer-contact-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </span>
                            <span>{{ $siteSettings['contact_phone'] ?? '+43 123 456 789' }}</span>
                        </div>
                        <div class="footer-contact-item">
                            <span class="footer-contact-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </span>
                            <span>{{ $siteSettings['contact_email'] ?? 'info@omtravel.com' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Col 5: Subscribe Newsletter --}}
                <div class="footer-col footer-col-newsletter">
                    <h3 class="footer-heading">Subscribe Newsletter</h3>
                    <p class="footer-newsletter-desc">Get the latest travel deals &amp; updates.</p>
                    <form action="{{ route('contact.store') }}" method="POST" class="footer-newsletter-form" id="newsletterForm">
                        @csrf
                        <input type="hidden" name="name" value="Newsletter Subscriber">
                        <input type="hidden" name="message" value="Subscribed to newsletter updates">
                        <div class="newsletter-input-wrap">
                            <input type="email" name="email" class="newsletter-input" placeholder="Your Email Address" required>
                            <button type="submit" class="newsletter-submit-btn" aria-label="Subscribe to newsletter">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="container footer-bottom-inner">
                    <div class="footer-copyright">
                        &copy; {{ date('Y') }} {{ $siteSettings['site_name'] ?? 'OmTravel' }}. All Rights Reserved.
                    </div>
                    
                </div>
            </div>
        </footer>

    <button type="button" class="scroll-top-btn" id="scrollTopBtn" aria-label="Scroll to top">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"/></svg>
    </button>

    <div class="lightbox-modal" id="galleryLightbox" role="dialog" aria-modal="true" aria-label="Gallery preview">
        <div class="lightbox-dialog">
            <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Close preview">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" width="18" height="18" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            <div class="lightbox-image-wrap">
                <img id="lightboxImage" src="" alt="Gallery preview">
            </div>
            <div class="lightbox-caption">
                <strong id="lightboxTitle"></strong>
                <span id="lightboxLocation"></span>
            </div>
        </div>
    </div>

    <div class="search-modal" id="globalSearchModal" role="dialog" aria-modal="true" aria-label="Search OmTravel" hidden>
        <div class="search-modal-backdrop" data-search-close></div>
        <div class="search-modal-dialog">
            <form action="{{ route('search') }}" method="GET" class="search-modal-form" id="globalSearchForm">
                <div class="search-modal-input-row">
                    <span class="search-modal-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="20" height="20"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </span>
                    <input type="search"
                           name="q"
                           id="globalSearchInput"
                           class="search-modal-input"
                           placeholder="Search Spiti, Manali, Innova, resorts, or guides..."
                           autocomplete="off"
                           aria-label="Search tours, destinations, cabs, hotels, and articles">
                    <button type="button" class="search-modal-clear" id="globalSearchClear" aria-label="Clear search" hidden>&times;</button>
                    <button type="button" class="search-modal-close" id="globalSearchClose" aria-label="Close search">Esc</button>
                </div>

                <div class="search-modal-tabs" role="tablist" aria-label="Filter search results">
                    <button type="button" class="search-tab-pill is-active" data-search-type="all">All</button>
                    <button type="button" class="search-tab-pill" data-search-type="Tour">Tours</button>
                    <button type="button" class="search-tab-pill" data-search-type="Destination">Destinations</button>
                    <button type="button" class="search-tab-pill" data-search-type="Cab">Cabs</button>
                    <button type="button" class="search-tab-pill" data-search-type="Hotel">Hotels</button>
                    <button type="button" class="search-tab-pill" data-search-type="Article">Articles</button>
                </div>

                <div class="search-modal-suggestions" id="globalSearchSuggestions">
                    <span class="search-suggestions-label">Popular Searches:</span>
                    <button type="button" class="search-suggestion-chip" data-search-suggest="Spiti">Spiti Valley</button>
                    <button type="button" class="search-suggestion-chip" data-search-suggest="Manali">Manali</button>
                    <button type="button" class="search-suggestion-chip" data-search-suggest="Shimla">Shimla</button>
                    <button type="button" class="search-suggestion-chip" data-search-suggest="Innova">Innova</button>
                    <button type="button" class="search-suggestion-chip" data-search-suggest="Glamping">Glamping</button>
                </div>

                <div class="search-modal-results" id="globalSearchResults" data-search-endpoint="{{ route('search') }}"></div>

                <div class="search-modal-footer">
                    <span>Press <kbd>Enter</kbd> to view all matching tours</span>
                    <div class="search-modal-quick-links">
                        <a href="{{ route('tours.index') }}">Tours</a>
                        <a href="{{ route('cabs.index') }}">Cabs</a>
                        <a href="{{ route('hotels.index') }}">Hotels</a>
                        <a href="{{ route('destinations.index') }}">Destinations</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <x-mobile.bottom-nav portal="travel" />

    <script src="{{ asset('js/website.js') }}?v={{ filemtime(public_path('js/website.js')) }}"></script>
    @if (request()->routeIs('home'))
        <script src="{{ asset('js/airplane-loader.js') }}?v={{ filemtime(public_path('js/airplane-loader.js')) }}"></script>
    @endif
</body>
</html>
