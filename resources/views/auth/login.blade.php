@extends('layouts.website')

@section('title', 'Sign In — '.($siteSettings['site_name'] ?? 'OmTravel'))

@section('content')
    <section class="auth-section auth-section--centered">
        <div class="page-section-decor page-section-decor--route-left" aria-hidden="true">
            <img src="{{ asset('images/decor/location-route-line.png') }}" alt="">
        </div>
        <div class="page-section-decor page-section-decor--girl-right" aria-hidden="true">
            <img src="{{ asset('images/decor/traveler-girl-bag.png') }}" alt="">
        </div>
        <div class="container">
            <div class="auth-single-wrap">
                <div class="auth-form-card">
                    <div class="auth-form-head">
                        <span class="auth-icon-badge" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                        </span>
                        <h1 class="auth-title">Sign In to {{ $siteSettings['site_name'] ?? 'OmTravel' }}</h1>
                        <p class="auth-sub">Access your bookings, placements, and travel dashboard.</p>
                    </div>

                    {{-- Quick Demo Fill Pills (easy to remove later) --}}
                    <div class="auth-demo-pills" role="group" aria-label="Quick fill demo credentials">
                        <span class="auth-demo-pills-label">Quick Fill:</span>
                        <button type="button" class="auth-demo-pill" data-demo-email="admin@omtravel.com" data-demo-password="password">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13" aria-hidden="true">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            </svg>
                            <span>Admin</span>
                        </button>
                        <button type="button" class="auth-demo-pill" data-demo-email="customer@omtravel.com" data-demo-password="password">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="13" height="13" aria-hidden="true">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="12" cy="7" r="4"/>
                            </svg>
                            <span>Customer</span>
                        </button>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-error">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form id="loginForm" action="{{ route('login.submit') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="you@example.com" autocomplete="email" required autofocus>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <div class="password-field-wrap">
                                <input type="password" id="password" name="password" class="form-control" placeholder="Enter your password" autocomplete="current-password" required>
                                <button type="button" class="password-toggle-btn" data-password-toggle aria-label="Show password" aria-pressed="false">
                                    <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="18" height="18" aria-hidden="true">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="18" height="18" aria-hidden="true">
                                        <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                                        <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                                        <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>
                                        <line x1="1" y1="1" x2="23" y2="23"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="auth-checkbox-row">
                                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                                <span>Remember me</span>
                            </label>
                        </div>

                        <button type="submit" id="loginSubmitBtn" class="btn btn-cyan auth-submit-btn">
                            <span>Sign In</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="14" height="14" aria-hidden="true">
                                <polyline points="9 18 15 12 9 6" />
                            </svg>
                        </button>
                    </form>

                    <div class="auth-footer-links">
                        <div>
                            New to {{ $siteSettings['site_name'] ?? 'OmTravel' }}?
                            <a href="{{ route('register') }}" class="auth-link">Create Account</a>
                        </div>
                        <div>
                            <a href="{{ route('home') }}" class="auth-link">&larr; Back to Website</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
