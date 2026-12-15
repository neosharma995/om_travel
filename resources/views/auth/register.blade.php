@extends('layouts.website')

@section('title', 'Create Account — '.($siteSettings['site_name'] ?? 'OmTravel'))

@section('content')
    <section class="auth-section auth-section--centered">
        <div class="page-section-decor page-section-decor--route-left" aria-hidden="true">
            <img src="{{ asset('images/decor/location-route-line.png') }}" alt="">
        </div>
        <div class="page-section-decor page-section-decor--dhattu-right" aria-hidden="true">
            <img src="{{ asset('images/decor/himachali-girl-dhattu.png') }}" alt="">
        </div>
        <div class="container">
            <div class="auth-single-wrap">
                <div class="auth-form-card">
                    <div class="auth-form-head">
                        <span class="auth-icon-badge" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                        </span>
                        <h1 class="auth-title">Create Account</h1>
                        <p class="auth-sub">Track bookings, manage trips, and apply for placements in one place.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-error">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('register.submit') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="name" class="form-label">Full Name *</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" placeholder="Enter your full name" autocomplete="name" required autofocus>
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="you@example.com" autocomplete="email" required>
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Password * (min 8 characters)</label>
                            <div class="password-field-wrap">
                                <input type="password" id="password" name="password" class="form-control" placeholder="Create a password" autocomplete="new-password" required>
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
                            <label for="password_confirmation" class="form-label">Confirm Password *</label>
                            <div class="password-field-wrap">
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Re-enter your password" autocomplete="new-password" required>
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

                        <button type="submit" class="btn btn-cyan auth-submit-btn">
                            <span>Create Account</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="14" height="14" aria-hidden="true">
                                <polyline points="9 18 15 12 9 6" />
                            </svg>
                        </button>
                    </form>

                    <div class="auth-footer-links">
                        <div>
                            Already have an account?
                            <a href="{{ route('login') }}" class="auth-link">Sign In</a>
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
