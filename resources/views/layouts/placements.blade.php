<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.seo-head')
    <link rel="icon" type="image/png" href="{{ asset('images/logos/placements-icon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logos/placements-icon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Dancing+Script:wght@600;700&family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500..800;1,500..700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/placements.css') }}?v={{ filemtime(public_path('css/placements.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/mobile-app.css') }}?v={{ filemtime(public_path('css/mobile-app.css')) }}">
</head>
<body class="{{ request()->routeIs('placements.index') ? 'is-placements-home' : '' }}">
    @php
        $mobilePlTitle = trim(preg_replace('/\s*[—–-]\s*[^—–-]+$/u', '', html_entity_decode(trim($__env->yieldContent('title', 'Placements')), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if ($mobilePlTitle === '') {
            $mobilePlTitle = 'Placements';
        }
    @endphp
    <x-mobile.app-bar
        :variant="request()->routeIs('placements.index') ? 'home' : 'inner'"
        :title="$mobilePlTitle"
        portal="placements"
        :show-search="false"
    />

    <header class="pl-header" id="plHeader">
        <div class="pl-container pl-header-inner">
            <a href="{{ route('placements.index') }}" class="pl-single-brand-logo" title="Placements">
                <img src="{{ asset('images/logos/placements-logo.png') }}" alt="Placements" class="pl-portal-logo-img">
            </a>

            <nav class="pl-nav" id="plNavMenu" aria-label="Placements navigation">
                <div class="pl-drawer-header">
                    <a href="{{ route('placements.index') }}" class="pl-drawer-logo" title="Placements">
                        <img src="{{ asset('images/logos/placements-logo.png') }}" alt="Placements">
                    </a>
                    <button type="button" class="pl-drawer-close" id="plNavDrawerClose" aria-label="Close placements menu">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
                <div class="pl-nav-links-group">
                    <a href="{{ route('placements.index') }}" class="pl-nav-link {{ request()->routeIs('placements.index', 'placements.show') ? 'is-active' : '' }}">
                        <span class="pl-nav-link-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></span>
                        <span>Open Positions</span>
                    </a>
                    <a href="{{ route('placements.apply') }}" class="pl-nav-link {{ request()->routeIs('placements.apply') ? 'is-active' : '' }}">
                        <span class="pl-nav-link-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 12 15 15"/></svg></span>
                        <span>Upload Resume</span>
                    </a>
                    <a href="{{ route('placements.track') }}" class="pl-nav-link {{ request()->routeIs('placements.track') ? 'is-active' : '' }}">
                        <span class="pl-nav-link-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
                        <span>Track Application</span>
                    </a>
                </div>

                <div class="pl-nav-mobile-actions">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.placement-applications.index') }}" class="pl-btn pl-btn-primary">Manage Placements</a>
                        @else
                            <a href="{{ route('placements.my-applications') }}" class="pl-btn pl-btn-primary">My Applications</a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="pl-btn pl-btn-ghost-light" style="width: 100%;">Sign Out</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="pl-btn pl-btn-primary">Candidate Sign In</a>
                    @endauth
                </div>
            </nav>

            <div class="pl-header-right-controls">
                <div class="pl-portal-toggle-switch" role="navigation" aria-label="Switch Portal">
                    <a href="{{ route('home') }}" class="pl-portal-toggle-option" title="Switch to Travel Website">
                        <img src="{{ asset('images/logos/omtravel-icon.png') }}" alt="Travel" class="pl-portal-toggle-icon">
                        <span class="pl-portal-toggle-label">Travel</span>
                    </a>
                    <a href="{{ route('placements.index') }}" class="pl-portal-toggle-option is-active" aria-current="page" title="Placements Portal">
                        <img src="{{ asset('images/logos/placements-icon.png') }}" alt="Placements" class="pl-portal-toggle-icon">
                        <span class="pl-portal-toggle-label">Placements</span>
                    </a>
                </div>

                <div class="pl-header-actions">
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.placement-applications.index') }}" class="pl-btn pl-btn-primary pl-btn-sm">Manage Placements</a>
                        @else
                            <a href="{{ route('placements.my-applications') }}" class="pl-btn pl-btn-primary pl-btn-sm {{ request()->routeIs('placements.my-applications') ? 'is-current' : '' }}">My Applications</a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                            @csrf
                            <button type="submit" class="pl-btn pl-btn-ghost-light pl-btn-sm">Sign Out</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="pl-btn pl-btn-primary pl-btn-sm">Candidate Sign In</a>
                    @endauth
                </div>

                <button type="button" class="pl-mobile-toggle" id="plNavToggle" aria-label="Toggle placements menu" aria-expanded="false">
                    <svg class="ekit-menu-icon ekit-svg-icon icon-burger-menu" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor" aria-hidden="true"><path d="M0 18.294h32v-2.563h-32v2.563zM11.519 25.975h20.481v-2.563h-20.481v2.563zM6.4 8.056v2.563h25.6v-2.563h-25.6z"></path></svg>
                </button>
            </div>
        </div>
    </header>
    <div class="pl-drawer-backdrop" id="plNavDrawerBackdrop" hidden></div>

    <main>
        @if (session('success'))
            <div class="pl-container">
                <div class="pl-flash pl-flash-success" role="status">
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="pl-container">
                <div class="pl-flash pl-flash-error" role="alert">
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="pl-footer">
        <div class="pl-container pl-footer-inner">
            <div class="pl-footer-brand">
                <a href="{{ route('placements.index') }}" aria-label="Placements Portal Home">
                    <img src="{{ asset('images/logos/placements-logo.png') }}" alt="Placements" class="pl-footer-logo-img">
                </a>
                <span class="pl-footer-tagline">&bull; {{ $siteSettings['site_name'] ?? 'OmTravel' }} Campus &amp; Industry Career Cell</span>
            </div>
            <div class="pl-footer-links">
                <a href="{{ route('placements.index') }}">Open Positions</a>
                <a href="{{ route('placements.apply') }}">Submit Resume</a>
                <a href="{{ route('placements.track') }}">Track Status</a>
                <a href="{{ route('home') }}">Visit Travel Website</a>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            var header = document.getElementById('plHeader');
            if (header) {
                var ticking = false;
                var syncStickyHeader = function () {
                    if (!ticking) {
                        window.requestAnimationFrame(function () {
                            var scrollTop = window.scrollY || document.documentElement.scrollTop || document.body.scrollTop || 0;
                            if (scrollTop > 24) {
                                header.classList.add('is-scrolled');
                            } else {
                                header.classList.remove('is-scrolled');
                            }
                            ticking = false;
                        });
                        ticking = true;
                    }
                };
                window.addEventListener('scroll', syncStickyHeader, { passive: true });
                syncStickyHeader();
            }

            var toggle = document.getElementById('plNavToggle');
            var menu = document.getElementById('plNavMenu');
            var closeBtn = document.getElementById('plNavDrawerClose');
            var backdrop = document.getElementById('plNavDrawerBackdrop');
            if (toggle && menu) {
                var setMenuOpen = function (open) {
                    var isOpen = typeof open === 'boolean' ? open : !menu.classList.contains('is-open');
                    menu.classList.toggle('is-open', isOpen);
                    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                    if (backdrop) {
                        backdrop.hidden = !isOpen;
                    }
                    document.body.style.overflow = isOpen ? 'hidden' : '';
                };
                toggle.addEventListener('click', function (e) {
                    e.stopPropagation();
                    setMenuOpen();
                });
                if (closeBtn) {
                    closeBtn.addEventListener('click', function () {
                        setMenuOpen(false);
                    });
                }
                if (backdrop) {
                    backdrop.addEventListener('click', function () {
                        setMenuOpen(false);
                    });
                }
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && menu.classList.contains('is-open')) {
                        setMenuOpen(false);
                    }
                });
            }

            var accTrigger = document.getElementById('plAccountMenuTrigger');
            var accSidebar = document.getElementById('plAccountSidebar');
            var accClose = document.getElementById('plAccountMenuClose');
            var accBackdrop = document.getElementById('plAccountBackdrop');
            if (accTrigger && accSidebar) {
                var setAccOpen = function (open) {
                    accSidebar.classList.toggle('is-open', open);
                    accTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
                    if (accBackdrop) {
                        accBackdrop.hidden = !open;
                    }
                    document.body.style.overflow = open ? 'hidden' : '';
                };
                accTrigger.addEventListener('click', function () {
                    setAccOpen(true);
                });
                if (accClose) {
                    accClose.addEventListener('click', function () {
                        setAccOpen(false);
                    });
                }
                if (accBackdrop) {
                    accBackdrop.addEventListener('click', function () {
                        setAccOpen(false);
                    });
                }
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape' && accSidebar.classList.contains('is-open')) {
                        setAccOpen(false);
                    }
                });
            }

            document.querySelectorAll('[data-resume-input]').forEach(function (input) {
                var target = document.getElementById(input.getAttribute('data-resume-input'));
                if (!target) {
                    return;
                }
                input.addEventListener('change', function () {
                    if (input.files && input.files[0]) {
                        var file = input.files[0];
                        var kb = Math.round(file.size / 1024);
                        target.textContent = 'Selected: ' + file.name + ' (' + kb + ' KB)';
                    } else {
                        target.textContent = 'Accepted formats: PDF, DOC, DOCX up to 5 MB.';
                    }
                });
            });
        })();
    </script>
    <x-mobile.bottom-nav portal="placements" />
</body>
</html>
