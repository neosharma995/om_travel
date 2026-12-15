@props([
    'variant' => 'inner',
    'title' => null,
    'backUrl' => null,
    'portal' => 'travel',
    'showSearch' => true,
])

@php
    $isHome = $variant === 'home';
    $user = auth()->user();
    $logoAsset = $portal === 'placements'
        ? asset('images/logos/placements-logo.png')
        : asset('images/logos/omtravel-logo.png');
    $homeRoute = $portal === 'placements' ? route('placements.index') : route('home');
    $profileRoute = $user
        ? ($user->isAdmin() ? route('admin.dashboard') : ($portal === 'placements' ? route('placements.my-applications') : route('customer.dashboard')))
        : route('login');
@endphp

<header class="m-app-bar {{ $isHome ? 'm-app-bar--home' : 'm-app-bar--inner' }}" aria-label="Mobile Navigation Bar">
    @if ($isHome)
        <a href="{{ $homeRoute }}" class="m-app-brand" aria-label="{{ $siteSettings['site_name'] ?? 'OmTravel' }}">
            <img src="{{ $logoAsset }}" alt="{{ $siteSettings['site_name'] ?? 'OmTravel' }}" class="m-app-logo">
        </a>

        <div class="m-app-bar-actions">
            {{-- Compact Portal Switcher (Travel / Placements) --}}
            <div class="m-portal-pill" role="group" aria-label="Switch portal">
                <a href="{{ route('home') }}" class="m-portal-pill-btn {{ $portal === 'travel' ? 'is-active' : '' }}"
                    title="Travel Portal" aria-label="Travel Portal">
                    <img src="{{ asset('images/logos/omtravel-icon.png') }}" alt="Travel">
                </a>
                <a href="{{ route('placements.index') }}"
                    class="m-portal-pill-btn {{ $portal === 'placements' ? 'is-active' : '' }}" title="Placements Portal"
                    aria-label="Placements Portal">
                    <img src="{{ asset('images/logos/placements-icon.png') }}" alt="Placements">
                </a>
            </div>

            @if ($showSearch && $portal === 'travel')
                <button type="button" class="m-icon-btn" data-open-search-modal aria-label="Search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="19" height="19"
                        aria-hidden="true">
                        <circle cx="11" cy="11" r="7.5" />
                        <path d="M20 20L16.65 16.65" />
                    </svg>
                </button>
            @endif

            <a href="{{ $profileRoute }}" class="m-avatar-btn" aria-label="{{ $user ? 'My Account' : 'Sign In' }}">
                @if ($user)
                    <span>{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                @else
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"
                        aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                @endif
            </a>
        </div>
    @else
        <div class="m-app-bar-left">
            <a href="{{ $backUrl ?: url()->previous() }}" class="m-back-btn"
                onclick="if (window.history.length > 1 && document.referrer && document.referrer.indexOf(window.location.host) !== -1) { event.preventDefault(); window.history.back(); }"
                aria-label="Go back">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="20" height="20"
                    aria-hidden="true">
                    <line x1="19" y1="12" x2="5" y2="12" />
                    <polyline points="12 19 5 12 12 5" />
                </svg>
            </a>
            <span class="m-app-bar-title">{{ $title }}</span>
        </div>

        <div class="m-app-bar-actions">
            @if (isset($actions))
                {{ $actions }}
            @elseif ($showSearch && $portal === 'travel')
                <button type="button" class="m-icon-btn" data-open-search-modal aria-label="Search">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="19" height="19"
                        aria-hidden="true">
                        <circle cx="11" cy="11" r="7.5" />
                        <path d="M20 20L16.65 16.65" />
                    </svg>
                </button>
            @endif
        </div>
    @endif
</header>