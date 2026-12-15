@extends('layouts.placements')

@section('title', 'Track Application Status — '.($siteSettings['site_name'] ?? 'OmTravel').' Placements')

@section('content')
    <section class="pl-section pl-track-page">
        <div class="pl-container" style="max-width: 860px;">
            <div class="pl-section-head">
                <div>
                    <h1 class="pl-section-title">Track Placement Application</h1>
                    <p class="pl-section-sub">Enter your application reference code and email address to view your shortlisting, interview schedule, and offer updates.</p>
                </div>
                @auth
                    <a href="{{ route('placements.my-applications', ['view' => 'applications']) }}" class="pl-btn pl-btn-primary pl-btn-sm pl-track-my-apps-btn">View My Applications</a>
                @endauth
            </div>

            <div class="pl-card pl-track-form-card">
                <form action="{{ route('placements.track') }}" method="GET" class="pl-form-grid">
                    <div class="pl-field-group">
                        <label for="trackCode" class="pl-label">Application Code *</label>
                        <input type="text" id="trackCode" name="code" value="{{ $code }}" class="pl-input" placeholder="e.g., PLC-2612-AA101" required>
                    </div>
                    <div class="pl-field-group">
                        <label for="trackEmail" class="pl-label">Registered Email *</label>
                        <input type="email" id="trackEmail" name="email" value="{{ $email }}" class="pl-input" placeholder="you@example.com" required>
                    </div>
                    <div class="pl-span-2 pl-track-submit-wrap">
                        <button type="submit" class="pl-btn pl-btn-primary pl-track-submit-btn">
                            <span>Check Application Status</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="13" height="13" aria-hidden="true">
                                <polyline points="9 18 15 12 9 6" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            @if ($application !== null)
                <div class="pl-app-card pl-track-result-card">
                    <div class="pl-app-head">
                        <div class="pl-track-head-copy">
                            <div class="pl-track-code">
                                Reference Code: {{ $application->application_code }}
                            </div>
                            <h2 class="pl-job-title pl-track-title">
                                {{ $application->job?->title ?? 'General Placement Talent Pool' }}
                            </h2>
                            <div class="pl-track-meta">
                                {{ $application->full_name }} &bull; {{ $application->qualification }}
                            </div>
                        </div>
                        <span class="pl-badge {{ $application->statusBadgeClass() }}">{{ $application->statusLabel() }}</span>
                    </div>

                    <div class="pl-app-info-grid">
                        <div class="pl-track-info-item">
                            <div class="pl-track-info-label">Company</div>
                            <strong>{{ $application->placed_company ?: ($application->job?->company_name ?? 'OmTravel Placement Cell') }}</strong>
                        </div>
                        <div class="pl-track-info-item">
                            <div class="pl-track-info-label">Submitted On</div>
                            <strong>{{ $application->created_at->format('M d, Y') }}</strong>
                        </div>
                        <div class="pl-track-info-item">
                            <div class="pl-track-info-label">Resume File</div>
                            <strong>{{ $application->resume_original_name }}</strong>
                        </div>
                        <div class="pl-track-info-item">
                            <div class="pl-track-info-label">Interview</div>
                            <strong>{{ $application->interview_at ? $application->interview_at->format('M d, Y h:i A') : 'Pending Review' }}</strong>
                        </div>
                    </div>

                    @if ($application->interview_mode)
                        <div class="pl-track-interview-mode">
                            <strong>Interview Mode / Venue:</strong> {{ $application->interview_mode }}
                        </div>
                    @endif

                    @if ($application->status === 'placed' && ($application->placed_company || $application->placed_package))
                        <div class="pl-track-placed-box">
                            <strong>Placement Confirmed:</strong> {{ $application->placed_company ?? 'Partner Company' }}
                            @if ($application->placed_package)
                                &bull; Package: {{ $application->placed_package }}
                            @endif
                        </div>
                    @endif

                    @if ($application->admin_notes)
                        <div class="pl-track-notes-box">
                            <strong>Coordinator Update:</strong> {{ $application->admin_notes }}
                        </div>
                    @endif
                </div>
            @elseif ($searched)
                <div class="pl-card pl-track-empty">
                    <div class="pl-track-empty-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" width="22" height="22">
                            <circle cx="11" cy="11" r="7.5" />
                            <path d="M20 20L16.65 16.65" />
                        </svg>
                    </div>
                    <h3>No matching application found</h3>
                    <p>Please verify both the Application Code and the exact Email Address used during submission.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
