@extends('layouts.placements')

@section('title', 'My Placement Applications — '.($siteSettings['site_name'] ?? 'OmTravel'))

@section('content')
    <section class="pl-section">
        <div class="pl-container">
            <div class="pl-section-head">
                <div>
                    <h1 class="pl-section-title">My Placement Profile &amp; Applications</h1>
                    <p class="pl-section-sub">Signed in as <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }}). Your submitted resumes, interview schedules, and placement outcomes are tracked exclusively here.</p>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('placements.apply') }}" class="pl-btn pl-btn-primary">+ New Application / Upload Resume</a>
                    <a href="{{ route('placements.index') }}" class="pl-btn pl-btn-outline">Browse Open Roles</a>
                </div>
            </div>

            <div class="pl-stats-grid" style="grid-template-columns: repeat(3, minmax(0, 1fr)); margin-bottom: 26px;">
                <div class="pl-card" style="padding: 18px;">
                    <div class="pl-stat-value" style="color: var(--pl-navy);">{{ $summary['total'] }}</div>
                    <div class="pl-stat-label" style="color: var(--pl-muted);">Applications Submitted</div>
                </div>
                <div class="pl-card" style="padding: 18px;">
                    <div class="pl-stat-value" style="color: var(--pl-teal-dark);">{{ $summary['shortlisted'] }}</div>
                    <div class="pl-stat-label" style="color: var(--pl-muted);">Shortlisted / Interviews</div>
                </div>
                <div class="pl-card" style="padding: 18px;">
                    <div class="pl-stat-value" style="color: #065F46;">{{ $summary['placed'] }}</div>
                    <div class="pl-stat-label" style="color: var(--pl-muted);">Confirmed Placements</div>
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
    </section>
@endsection
