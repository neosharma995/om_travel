@props([
    'portal' => 'travel',
])

@php
    $user = auth()->user();
    $profileUrl = $user
        ? ($user->isAdmin() ? route('admin.dashboard') : route('customer.dashboard'))
        : route('login');
    $placementsProfileUrl = $user
        ? ($user->isAdmin() ? route('admin.dashboard') : route('placements.my-applications'))
        : route('login');
    $tripsUrl = $user
        ? ($user->isAdmin() ? route('admin.bookings.index') : route('customer.bookings.index'))
        : route('tours.index');
@endphp

<nav class="m-bottom-nav" aria-label="Mobile Primary Navigation">
    @if ($portal === 'placements')
        <a href="{{ route('placements.index') }}"
            class="m-bottom-tab {{ request()->routeIs('placements.index') ? 'is-active' : '' }}">
            <span class="m-bottom-tab-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                    stroke-linejoin="round" width="22" height="22">
                    <path d="M3 10.25L12 3l9 7.25" />
                    <path d="M5 9.5V19a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V9.5" />
                    <path d="M9.5 21v-6a2.5 2.5 0 0 1 5 0v6" />
                </svg>
            </span>
            <span>Home</span>
        </a>
        <a href="{{ route('placements.index') }}#m-open-drives"
            class="m-bottom-tab {{ request()->routeIs('placements.show') ? 'is-active' : '' }}">
            <span class="m-bottom-tab-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                    stroke-linejoin="round" width="22" height="22">
                    <rect x="2.5" y="7" width="19" height="13.5" rx="2.5" />
                    <path d="M8.5 7V5a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v2" />
                    <path d="M2.5 12.5h19" />
                </svg>
            </span>
            <span>Drives</span>
        </a>
        <a href="{{ route('placements.apply') }}"
            class="m-bottom-tab {{ request()->routeIs('placements.apply') ? 'is-active' : '' }}">
            <span class="m-bottom-tab-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                    stroke-linejoin="round" width="22" height="22">
                    <path d="M14 2.5H7a2.5 2.5 0 0 0-2.5 2.5v14A2.5 2.5 0 0 0 7 21.5h10a2.5 2.5 0 0 0 2.5-2.5V8z" />
                    <polyline points="14 2.5 14 8 19.5 8" />
                    <path d="M12 17v-5" />
                    <path d="M9.5 14.5L12 12l2.5 2.5" />
                </svg>
            </span>
            <span>Apply</span>
        </a>
        <a href="{{ $user ? route('placements.my-applications', ['view' => 'applications']) : route('login') }}"
            class="m-bottom-tab {{ request()->routeIs('placements.my-applications') && request()->query('view') === 'applications' ? 'is-active' : '' }}">
            <span class="m-bottom-tab-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                    stroke-linejoin="round" width="22" height="22">
                    <rect x="4" y="4" width="16" height="17" rx="2.5" />
                    <path d="M9 2.5h6v3H9z" />
                    <path d="M8.5 13l2.2 2.2 4.8-4.8" />
                </svg>
            </span>
            <span>My Apps</span>
        </a>
        <a href="{{ $placementsProfileUrl }}"
            class="m-bottom-tab {{ (request()->routeIs('placements.my-applications') && request()->query('view') !== 'applications') || request()->routeIs('customer.profile.*', 'login', 'register') ? 'is-active' : '' }}">
            <span class="m-bottom-tab-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                    stroke-linejoin="round" width="22" height="22">
                    <circle cx="12" cy="12" r="9.5" />
                    <circle cx="12" cy="9.2" r="3" />
                    <path d="M6.8 18.6a6 6 0 0 1 10.4 0" />
                </svg>
            </span>
            <span>Profile</span>
        </a>
    @else
        <a href="{{ route('home') }}" class="m-bottom-tab {{ request()->routeIs('home') ? 'is-active' : '' }}">
            <span class="m-bottom-tab-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                    stroke-linejoin="round" width="22" height="22">
                    <path d="M3 10.25L12 3l9 7.25" />
                    <path d="M5 9.5V19a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V9.5" />
                    <path d="M9.5 21v-6a2.5 2.5 0 0 1 5 0v6" />
                </svg>
            </span>
            <span>Home</span>
        </a>
        <a href="{{ route('destinations.index') }}"
            class="m-bottom-tab {{ request()->routeIs('destinations.*') ? 'is-active' : '' }}">
            <span class="m-bottom-tab-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                    stroke-linejoin="round" width="22" height="22">
                    <circle cx="12" cy="12" r="9.5" />
                    <polygon points="16.2 7.8 14.1 14.1 7.8 16.2 9.9 9.9 16.2 7.8" />
                </svg>
            </span>
            <span>Explore</span>
        </a>
        <a href="{{ $tripsUrl }}"
            class="m-bottom-tab {{ request()->routeIs('tours.*', 'cabs.*', 'hotels.*', 'customer.bookings.*', 'customer.cab-bookings.*', 'customer.hotel-bookings.*') ? 'is-active' : '' }}">
            <span class="m-bottom-tab-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                    stroke-linejoin="round" width="22" height="22">
                    <rect x="4" y="6.5" width="16" height="14" rx="2.8" />
                    <path d="M9 6.5V4.8A1.8 1.8 0 0 1 10.8 3h2.4A1.8 1.8 0 0 1 15 4.8v1.7" />
                    <path d="M9 11v5.5M15 11v5.5" />
                </svg>
            </span>
            <span>Trips</span>
        </a>
        <a href="{{ route('blog.index') }}"
            class="m-bottom-tab {{ request()->routeIs('blog.*', 'gallery.*') ? 'is-active' : '' }}">
            <span class="m-bottom-tab-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                    stroke-linejoin="round" width="22" height="22">
                    <path
                        d="M2 5.5A2.5 2.5 0 0 1 4.5 3H9a3 3 0 0 1 3 3v14.5a2.5 2.5 0 0 0-2.5-2.5H4.5A2.5 2.5 0 0 1 2 15.5z" />
                    <path
                        d="M22 5.5A2.5 2.5 0 0 0 19.5 3H15a3 3 0 0 0-3 3v14.5a2.5 2.5 0 0 1 2.5-2.5h5a2.5 2.5 0 0 0 2.5-2.5z" />
                </svg>
            </span>
            <span>Stories</span>
        </a>
        <a href="{{ $profileUrl }}"
            class="m-bottom-tab {{ request()->routeIs('customer.dashboard', 'customer.profile.*', 'customer.inquiries.*', 'login', 'register') ? 'is-active' : '' }}">
            <span class="m-bottom-tab-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round"
                    stroke-linejoin="round" width="22" height="22">
                    <circle cx="12" cy="12" r="9.5" />
                    <circle cx="12" cy="9.2" r="3" />
                    <path d="M6.8 18.6a6 6 0 0 1 10.4 0" />
                </svg>
            </span>
            <span>Profile</span>
        </a>
    @endif
</nav>