@extends('layouts.website')

@php
    $isAccountHubRoute = request()->routeIs('customer.dashboard');
    $isMobileAccountMenuOnly = $isAccountHubRoute && request()->query('view') !== 'dashboard';
@endphp

@section('title')
    @if ($isMobileAccountMenuOnly)
        My Account — {{ $siteSettings['site_name'] ?? 'OmTravel' }}
    @else
        @yield('title', 'My Account') — {{ $siteSettings['site_name'] ?? 'OmTravel' }}
    @endif
@endsection

@section('meta_robots', 'noindex, nofollow')

@section('layout_content')
    <section class="page-banner my-account-banner">
        <div class="container">
            <div class="tours-banner-content">
                <span class="tours-banner-eyebrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="14" height="14"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Traveller Account
                </span>
                <h1 class="page-banner-title">@yield('page_title', 'My Account')</h1>
                <div class="breadcrumb">
                    <a href="{{ route('home') }}">Home</a>
                    <span>&rsaquo;</span>
                    <a href="{{ route('customer.dashboard') }}">My Account</a>
                    @if (! request()->routeIs('customer.dashboard'))
                        <span>&rsaquo;</span>
                        <span>@yield('page_title', 'Account')</span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="page-section my-account-section">
        <div class="container">
            @if ($isMobileAccountMenuOnly)
                {{-- Native Mobile My Account Menu Only (Tapping Dashboard opens /my-account?view=dashboard) --}}
                <div class="m-only">
                    <div class="m-profile-header-card">
                        <div class="m-profile-avatar" aria-hidden="true">
                            {{ strtoupper(substr((string) (auth()->user()?->name ?? 'T'), 0, 1)) }}
                        </div>
                        <div class="m-profile-info">
                            <h2>{{ auth()->user()?->name }}</h2>
                            <p>{{ auth()->user()?->email }}</p>
                        </div>
                        <a href="{{ route('customer.profile.edit') }}" class="m-profile-edit-btn" aria-label="Edit Profile">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                        </a>
                    </div>

                    <div class="m-profile-menu">
                        <a href="{{ route('customer.dashboard', ['view' => 'dashboard']) }}" class="m-profile-menu-item">
                            <span class="m-profile-menu-left">
                                <span class="m-profile-menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg></span>
                                <span>Overview</span>
                            </span>
                            <svg class="m-profile-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                        <a href="{{ route('customer.bookings.index') }}" class="m-profile-menu-item">
                            <span class="m-profile-menu-left">
                                <span class="m-profile-menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
                                <span>My Tour Bookings</span>
                            </span>
                            <svg class="m-profile-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                        <a href="{{ route('customer.cab-bookings.index') }}" class="m-profile-menu-item">
                            <span class="m-profile-menu-left">
                                <span class="m-profile-menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><path d="M5 17h14v-5l-2-5H7l-2 5v5z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg></span>
                                <span>Cab Bookings</span>
                            </span>
                            <svg class="m-profile-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                        <a href="{{ route('customer.hotel-bookings.index') }}" class="m-profile-menu-item">
                            <span class="m-profile-menu-left">
                                <span class="m-profile-menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><path d="M2 17v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5"/><path d="M2 17h20"/><path d="M6 10V7a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v3"/></svg></span>
                                <span>Hotel Bookings</span>
                            </span>
                            <svg class="m-profile-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                        <a href="{{ route('customer.inquiries.index') }}" class="m-profile-menu-item">
                            <span class="m-profile-menu-left">
                                <span class="m-profile-menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></span>
                                <span>My Inquiries</span>
                            </span>
                            <svg class="m-profile-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                        <a href="{{ route('placements.my-applications') }}" class="m-profile-menu-item">
                            <span class="m-profile-menu-left">
                                <span class="m-profile-menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></span>
                                <span>Placement Applications</span>
                            </span>
                            <svg class="m-profile-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                        <a href="{{ route('contact.create') }}" class="m-profile-menu-item">
                            <span class="m-profile-menu-left">
                                <span class="m-profile-menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></span>
                                <span>Help &amp; Support</span>
                            </span>
                            <svg class="m-profile-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="m-profile-menu-item m-profile-menu-item--danger">
                                <span class="m-profile-menu-left">
                                    <span class="m-profile-menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg></span>
                                    <span>Logout</span>
                                </span>
                                <svg class="m-profile-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><polyline points="9 18 15 12 9 6"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <div class="my-account-mobile-bar m-hide-mobile">
                <button type="button" class="my-account-mobile-trigger" id="myAccountMenuTrigger" aria-haspopup="dialog" aria-controls="myAccountSidebar" aria-expanded="false">
                    <span class="my-account-mobile-trigger-left">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span>My Account Menu</span>
                    </span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
            </div>

            <div class="my-account-backdrop" id="myAccountBackdrop" hidden></div>

            <div class="my-account-layout {{ $isMobileAccountMenuOnly ? 'm-hide-mobile' : '' }}">
                <aside class="my-account-sidebar" id="myAccountSidebar" aria-label="My Account Navigation">
                    <div class="my-account-popup-head">
                        <span>My Account</span>
                        <button type="button" class="my-account-popup-close" id="myAccountMenuClose" aria-label="Close account menu">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                    </div>

                    <div class="my-account-user-card">
                        <div class="my-account-avatar" aria-hidden="true">
                            {{ strtoupper(substr((string) (auth()->user()?->name ?? 'T'), 0, 1)) }}
                        </div>
                        <div class="my-account-user-meta">
                            <strong class="my-account-user-name">{{ auth()->user()?->name }}</strong>
                            <span class="my-account-user-email">{{ auth()->user()?->email }}</span>
                        </div>
                    </div>

                    <nav class="my-account-nav">
                        <a href="{{ route('customer.dashboard') }}" class="my-account-nav-link {{ request()->routeIs('customer.dashboard') ? 'is-active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                            <span>Overview</span>
                        </a>
                        <a href="{{ route('customer.bookings.index') }}" class="my-account-nav-link {{ request()->routeIs('customer.bookings.*') ? 'is-active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            <span>Tour Bookings</span>
                        </a>
                        <a href="{{ route('customer.cab-bookings.index') }}" class="my-account-nav-link {{ request()->routeIs('customer.cab-bookings.*') ? 'is-active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><path d="M5 17h14v-5l-2-5H7l-2 5v5z"/><circle cx="7.5" cy="17.5" r="1.5"/><circle cx="16.5" cy="17.5" r="1.5"/></svg>
                            <span>Cab Bookings</span>
                        </a>
                        <a href="{{ route('customer.hotel-bookings.index') }}" class="my-account-nav-link {{ request()->routeIs('customer.hotel-bookings.*') ? 'is-active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><path d="M2 17v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5"/><path d="M2 17h20"/><path d="M6 10V7a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v3"/></svg>
                            <span>Hotel Bookings</span>
                        </a>
                        <a href="{{ route('customer.inquiries.index') }}" class="my-account-nav-link {{ request()->routeIs('customer.inquiries.*') ? 'is-active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            <span>My Inquiries</span>
                        </a>
                        <a href="{{ route('customer.profile.edit') }}" class="my-account-nav-link {{ request()->routeIs('customer.profile.*') ? 'is-active' : '' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <span>My Profile</span>
                        </a>
                        <a href="{{ route('placements.my-applications') }}" class="my-account-nav-link">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                            <span>Placement Applications</span>
                        </a>
                    </nav>

                    <div class="my-account-sidebar-footer">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="my-account-logout-btn">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                <span>Sign Out</span>
                            </button>
                        </form>
                    </div>
                </aside>

                <div class="my-account-main">
                    @if (session('success'))
                        <div class="my-account-alert my-account-alert--success">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="my-account-alert my-account-alert--error">{{ session('error') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="my-account-alert my-account-alert--error">
                            <strong>Please correct the errors below:</strong>
                            <ul style="margin: 6px 0 0 18px; padding: 0;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </div>
    </section>
@endsection
