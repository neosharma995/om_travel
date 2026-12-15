@extends('layouts.placements')

@php
    $isPlMobileMenuOnly = request()->query('view') !== 'applications';
@endphp

@section('title', ($isPlMobileMenuOnly ? 'My Account' : 'My Applications').' — '.($siteSettings['site_name'] ?? 'OmTravel'))
@section('meta_robots', 'noindex, nofollow')

@section('content')
    <section class="pl-account-banner" style="background-image: linear-gradient(135deg, rgba(9, 34, 43, 0.88) 0%, rgba(13, 53, 64, 0.8) 54%, rgba(19, 74, 89, 0.85) 100%), url('{{ asset('images/himachal/manali.jpg') }}');">
        <div class="pl-container">
            <span class="pl-account-eyebrow">Candidate Account</span>
            <h1 class="pl-account-title">My Placement Applications</h1>
            <div class="pl-account-breadcrumb">
                <a href="{{ route('placements.index') }}">Placements</a>
                <span>&rsaquo;</span>
                <span>My Account</span>
            </div>
        </div>
    </section>

    <section class="pl-section pl-account-section">
        <div class="pl-container">
            @if ($isPlMobileMenuOnly)
                {{-- Native Mobile Placements My Account Menu Only (Tapping My Applications opens /placements/my-account?view=applications) --}}
                <div class="m-only">
                    <div class="m-profile-header-card">
                        <div class="m-profile-avatar" aria-hidden="true">
                            {{ strtoupper(substr((string) (auth()->user()?->name ?? 'C'), 0, 1)) }}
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
                        <a href="{{ route('placements.my-applications', ['view' => 'applications']) }}" class="m-profile-menu-item">
                            <span class="m-profile-menu-left">
                                <span class="m-profile-menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg></span>
                                <span>My Applications</span>
                            </span>
                            <svg class="m-profile-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                        <a href="{{ route('placements.apply') }}" class="m-profile-menu-item">
                            <span class="m-profile-menu-left">
                                <span class="m-profile-menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 12 15 15"/></svg></span>
                                <span>Upload Resume / Apply</span>
                            </span>
                            <svg class="m-profile-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                        <a href="{{ route('placements.track') }}" class="m-profile-menu-item">
                            <span class="m-profile-menu-left">
                                <span class="m-profile-menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
                                <span>Track by Code</span>
                            </span>
                            <svg class="m-profile-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                        <a href="{{ route('placements.index') }}" class="m-profile-menu-item">
                            <span class="m-profile-menu-left">
                                <span class="m-profile-menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg></span>
                                <span>Open Positions</span>
                            </span>
                            <svg class="m-profile-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><polyline points="9 18 15 12 9 6"/></svg>
                        </a>
                        <a href="{{ route('customer.dashboard') }}" class="m-profile-menu-item">
                            <span class="m-profile-menu-left">
                                <span class="m-profile-menu-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                                <span>Travel Account</span>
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

            <div class="pl-account-mobile-bar m-hide-mobile">
                <button type="button" class="pl-account-mobile-trigger" id="plAccountMenuTrigger" aria-haspopup="dialog" aria-controls="plAccountSidebar" aria-expanded="false">
                    <span class="pl-account-mobile-trigger-left">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <span>My Account Menu</span>
                    </span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><polyline points="6 9 12 15 18 9"/></svg>
                </button>
            </div>

            <div class="pl-account-backdrop" id="plAccountBackdrop" hidden></div>

            <div class="pl-account-layout {{ $isPlMobileMenuOnly ? 'm-hide-mobile' : '' }}">
                <aside class="pl-account-sidebar" id="plAccountSidebar" aria-label="Candidate Account Navigation">
                    <div class="pl-account-popup-head">
                        <span>My Account</span>
                        <button type="button" class="pl-account-popup-close" id="plAccountMenuClose" aria-label="Close account menu">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                    </div>

                    <div class="pl-account-user-card">
                        <div class="pl-account-avatar" aria-hidden="true">
                            {{ strtoupper(substr((string) (auth()->user()?->name ?? 'C'), 0, 1)) }}
                        </div>
                        <div class="pl-account-user-meta">
                            <strong class="pl-account-user-name">{{ auth()->user()?->name }}</strong>
                            <span class="pl-account-user-email">{{ auth()->user()?->email }}</span>
                        </div>
                    </div>

                    <nav class="pl-account-nav">
                        <a href="{{ route('placements.my-applications') }}" class="pl-account-nav-link is-active">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                            <span>My Applications</span>
                        </a>
                        <a href="{{ route('placements.apply') }}" class="pl-account-nav-link">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="12" y1="18" x2="12" y2="12"/><polyline points="9 15 12 12 15 15"/></svg>
                            <span>Upload Resume / Apply</span>
                        </a>
                        <a href="{{ route('placements.track') }}" class="pl-account-nav-link">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <span>Track by Code</span>
                        </a>
                        <a href="{{ route('placements.index') }}" class="pl-account-nav-link">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                            <span>Open Positions</span>
                        </a>
                        <a href="{{ route('customer.dashboard') }}" class="pl-account-nav-link">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="17" height="17"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <span>Travel Account</span>
                        </a>
                    </nav>

                    <div class="pl-account-sidebar-footer">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="pl-account-logout-btn">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                <span>Sign Out</span>
                            </button>
                        </form>
                    </div>
                </aside>

                <div class="pl-account-main">
                    <div class="pl-account-welcome">
                        <div>
                            <h2>My Placement Profile &amp; Applications</h2>
                            <p>Signed in as <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }}). Track your submitted resumes, interview schedules, and placement outcomes here.</p>
                        </div>
                        <a href="{{ route('placements.apply') }}" class="pl-btn pl-btn-primary">+ New Application</a>
                    </div>

                    <div class="pl-account-kpis">
                        <div class="pl-account-kpi-card">
                            <div class="pl-account-kpi-label">Applications Submitted</div>
                            <div class="pl-account-kpi-value">{{ $summary['total'] }}</div>
                        </div>
                        <div class="pl-account-kpi-card">
                            <div class="pl-account-kpi-label">Shortlisted / Interviews</div>
                            <div class="pl-account-kpi-value" style="color: var(--pl-teal-dark);">{{ $summary['shortlisted'] }}</div>
                        </div>
                        <div class="pl-account-kpi-card">
                            <div class="pl-account-kpi-label">Confirmed Placements</div>
                            <div class="pl-account-kpi-value" style="color: #065F46;">{{ $summary['placed'] }}</div>
                        </div>
                    </div>

                    @if ($applications->isEmpty())
                        <div class="pl-card" style="text-align: center; padding: 40px 20px;">
                            <h2 style="margin: 0 0 8px; color: var(--pl-navy);">You have not submitted any placement applications yet</h2>
                            <p style="margin: 0 0 18px; color: var(--pl-muted);">Explore active campus &amp; industry openings or upload your resume directly so recruiters can review your profile.</p>
                            <a href="{{ route('placements.index') }}" class="pl-btn pl-btn-primary">Explore Open Positions</a>
                        </div>
                    @else
                        <div class="pl-app-list">
                            @foreach ($applications as $application)
                                <article class="pl-app-card">
                                    <div class="pl-app-head">
                                        <div>
                                            <div style="font-size: 14px; font-weight: 700; color: var(--pl-teal-dark);">
                                                {{ $application->application_code }} &bull; {{ $application->job?->company_name ?? 'OmTravel Talent Pool' }}
                                            </div>
                                            <h2 class="pl-job-title">
                                                @if ($application->job && $application->job->isAcceptingApplications())
                                                    <a href="{{ route('placements.show', $application->job) }}">{{ $application->job->title }}</a>
                                                @else
                                                    {{ $application->job?->title ?? 'General Placement Talent Pool' }}
                                                @endif
                                            </h2>
                                        </div>
                                        <span class="pl-badge {{ $application->statusBadgeClass() }}">{{ $application->statusLabel() }}</span>
                                    </div>

                                    <div class="pl-app-info-grid">
                                        <div>
                                            <div style="color: var(--pl-muted);">Qualification</div>
                                            <strong>{{ $application->qualification }}</strong>
                                        </div>
                                        <div>
                                            <div style="color: var(--pl-muted);">Submitted On</div>
                                            <strong>{{ $application->created_at->format('M d, Y') }}</strong>
                                        </div>
                                        <div>
                                            <div style="color: var(--pl-muted);">Uploaded Resume</div>
                                            <strong>{{ $application->resume_original_name }} ({{ $application->formattedResumeSize() }})</strong>
                                        </div>
                                        <div>
                                            <div style="color: var(--pl-muted);">Interview Schedule</div>
                                            <strong>{{ $application->interview_at ? $application->interview_at->format('M d, Y h:i A') : 'Not Scheduled Yet' }}</strong>
                                        </div>
                                    </div>

                                    @if ($application->interview_mode)
                                        <div style="font-size: 14px; color: var(--pl-navy);">
                                            <strong>Interview Mode:</strong> {{ $application->interview_mode }}
                                        </div>
                                    @endif

                                    @if ($application->status === 'placed' && ($application->placed_company || $application->placed_package))
                                        <div style="padding: 12px 14px; background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 10px; color: #065F46; font-size: 14px;">
                                            <strong>Offer Details:</strong> {{ $application->placed_company ?? 'Hiring Partner' }}
                                            @if ($application->placed_package)
                                                &bull; Package: {{ $application->placed_package }}
                                            @endif
                                        </div>
                                    @endif

                                    @if ($application->admin_notes)
                                        <div style="padding: 12px 14px; background: #F7FAFC; border: 1px solid var(--pl-border); border-radius: 10px; font-size: 14px;">
                                            <strong>Placement Coordinator Note:</strong> {{ $application->admin_notes }}
                                        </div>
                                    @endif

                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; padding-top: 8px;">
                                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                            @if ($application->hasStoredResume())
                                                <a href="{{ route('placements.resume', $application) }}" class="pl-btn pl-btn-outline pl-btn-sm">Download Resume</a>
                                            @endif
                                        </div>

                                        @if ($application->status === 'submitted')
                                            <form action="{{ route('placements.withdraw', $application) }}" method="POST" onsubmit="return confirm('Withdraw application {{ $application->application_code }}?')">
                                                @csrf
                                                <button type="submit" class="pl-btn pl-btn-danger-outline pl-btn-sm">Withdraw Application</button>
                                            </form>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        @if ($applications->hasPages())
                            <div style="margin-top: 24px;">
                                {{ $applications->links() }}
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
