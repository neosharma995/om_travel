@extends('layouts.placements')

@section('title', 'Track Application Status — '.($siteSettings['site_name'] ?? 'OmTravel').' Placements')

@section('content')
    <section class="pl-section">
        <div class="pl-container" style="max-width: 860px;">
            <div class="pl-section-head">
                <div>
                    <h1 class="pl-section-title">Track Placement Application</h1>
                    <p class="pl-section-sub">Enter your application reference code and email address to view your shortlisting, interview schedule, and offer updates.</p>
                </div>
                @auth
                    <a href="{{ route('placements.my-applications') }}" class="pl-btn pl-btn-primary pl-btn-sm">View My Applications</a>
                @endauth
            </div>

            <div class="pl-card" style="margin-bottom: 24px;">
                <form action="{{ route('placements.track') }}" method="GET" class="pl-form-grid">
                    <div class="pl-field-group">
                        <label for="trackCode" class="pl-label">Application Code *</label>
                        <input type="text" id="trackCode" name="code" value="{{ $code }}" class="pl-input" placeholder="e.g., PLC-2612-AA101" required>
                    </div>
                    <div class="pl-field-group">
                        <label for="trackEmail" class="pl-label">Registered Email *</label>
                        <input type="email" id="trackEmail" name="email" value="{{ $email }}" class="pl-input" placeholder="you@example.com" required>
                    </div>
                    <div class="pl-span-2">
                        <button type="submit" class="pl-btn pl-btn-primary">Check Application Status</button>
                    </div>
                </form>
            </div>

            @if ($application !== null)
                <div class="pl-app-card">
                    <div class="pl-app-head">
                        <div>
                            <div style="font-size: 14px; color: var(--pl-teal-dark); font-weight: 700;">
                                Reference Code: {{ $application->application_code }}
                            </div>
                            <h2 class="pl-job-title" style="margin-top: 4px;">
                                {{ $application->job?->title ?? 'General Placement Talent Pool' }}
                            </h2>
                            <div style="font-size: 14px; color: var(--pl-muted);">
                                {{ $application->full_name }} &bull; {{ $application->qualification }}
                            </div>
                        </div>
                        <span class="pl-badge {{ $application->statusBadgeClass() }}">{{ $application->statusLabel() }}</span>
                    </div>

                    <div class="pl-app-info-grid">
                        <div>
                            <div style="color: var(--pl-muted);">Company</div>
                            <strong>{{ $application->placed_company ?: ($application->job?->company_name ?? 'OmTravel Placement Cell') }}</strong>
                        </div>
                        <div>
                            <div style="color: var(--pl-muted);">Submitted On</div>
                            <strong>{{ $application->created_at->format('M d, Y') }}</strong>
                        </div>
                        <div>
                            <div style="color: var(--pl-muted);">Resume File</div>
                            <strong>{{ $application->resume_original_name }}</strong>
                        </div>
                        <div>
                            <div style="color: var(--pl-muted);">Interview</div>
                            <strong>{{ $application->interview_at ? $application->interview_at->format('M d, Y h:i A') : 'Pending Review' }}</strong>
                        </div>
                    </div>

                    @if ($application->interview_mode)
                        <div style="font-size: 14px; color: var(--pl-navy);">
                            <strong>Interview Mode / Venue:</strong> {{ $application->interview_mode }}
                        </div>
                    @endif

                    @if ($application->status === 'placed' && ($application->placed_company || $application->placed_package))
                        <div style="padding: 12px 14px; background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 10px; color: #065F46; font-size: 14px;">
                            <strong>Placement Confirmed:</strong> {{ $application->placed_company ?? 'Partner Company' }}
                            @if ($application->placed_package)
                                &bull; Package: {{ $application->placed_package }}
                            @endif
                        </div>
                    @endif

                    @if ($application->admin_notes)
                        <div style="padding: 12px 14px; background: #F8FBFD; border: 1px solid var(--pl-border); border-radius: 10px; font-size: 14px;">
                            <strong>Coordinator Update:</strong> {{ $application->admin_notes }}
                        </div>
                    @endif
                </div>
            @elseif ($searched)
                <div class="pl-card" style="text-align: center;">
                    <h3 style="margin: 0 0 6px; color: var(--pl-navy);">No matching application found</h3>
                    <p style="margin: 0; color: var(--pl-muted);">Please verify both the Application Code and the exact Email Address used during submission.</p>
                </div>
            @endif
        </div>
    </section>
@endsection
