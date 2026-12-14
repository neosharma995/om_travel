<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Placements & Careers Portal — '.($siteSettings['site_name'] ?? 'OmTravel'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Dancing+Script:wght@600;700&family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500..800;1,500..700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/placements.css') }}?v={{ filemtime(public_path('css/placements.css')) }}">
</head>
<body class="{{ request()->routeIs('placements.index') ? 'is-placements-home' : '' }}">
    <header class="pl-header" id="plHeader">
        <div class="pl-container pl-header-inner">
            <a href="{{ route('placements.index') }}" class="pl-single-brand-logo" title="Placements">
                <img src="{{ asset('images/logos/placements-logo.png') }}" alt="Placements" class="pl-portal-logo-img">
            </a>

            <nav class="pl-nav" id="plNavMenu" aria-label="Placements navigation">
                <a href="{{ route('placements.index') }}" class="pl-nav-link {{ request()->routeIs('placements.index', 'placements.show') ? 'is-active' : '' }}">Open Positions</a>
                <a href="{{ route('placements.apply') }}" class="pl-nav-link {{ request()->routeIs('placements.apply') ? 'is-active' : '' }}">Upload Resume</a>
                <a href="{{ route('placements.track') }}" class="pl-nav-link {{ request()->routeIs('placements.track') ? 'is-active' : '' }}">Track Application</a>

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
            if (toggle && menu) {
                toggle.addEventListener('click', function () {
                    var isOpen = menu.classList.toggle('is-open');
                    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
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
</body>
</html>
