@php
    $mobileUser = auth()->user();
    $firstName = $mobileUser ? explode(' ', trim($mobileUser->name))[0] : 'Candidate';
    $departmentPills = collect([
        ['label' => 'All Roles', 'href' => route('placements.index'), 'active' => empty($filters['department'])],
    ])->merge(
        collect($departments)->map(fn ($dept) => [
            'label' => $dept,
            'href' => route('placements.index', array_merge($filters, ['department' => $dept])),
            'active' => ($filters['department'] ?? '') === $dept,
        ])
    )->all();
@endphp

<div class="m-only m-home-shell">
    {{-- Greeting, Live Job Search Input & 4 Quick Action Tiles --}}
    <section class="m-home-greeting" aria-label="Placements Welcome">
        <h1>Hi, {{ $firstName }}</h1>
        <p>Find tourism, hospitality &amp; aviation roles</p>

        <form action="{{ route('placements.index') }}" method="GET" class="m-inline-search-form">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" width="18" height="18" aria-hidden="true">
                <circle cx="11" cy="11" r="7.5"/>
                <path d="M20 20L16.65 16.65"/>
            </svg>
            <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search role, company, Shimla..." aria-label="Search placements">
            @if (! empty($filters['q']))
                <a href="{{ route('placements.index') }}" class="m-inline-clear" aria-label="Clear search">&times;</a>
            @endif
        </form>

        <div class="m-quick-services">
            <a href="#m-open-drives" class="m-quick-service-tile">
                <span class="m-quick-service-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="20" height="20">
                        <rect x="2" y="7" width="20" height="14" rx="2"/>
                        <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
                    </svg>
                </span>
                <span>Drives</span>
            </a>
            <a href="{{ route('placements.apply') }}" class="m-quick-service-tile">
                <span class="m-quick-service-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="20" height="20">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <line x1="12" y1="18" x2="12" y2="12"/>
                        <polyline points="9 15 12 12 15 15"/>
                    </svg>
                </span>
                <span>Resume</span>
            </a>
            <a href="{{ $mobileUser ? route('placements.my-applications', ['view' => 'applications']) : route('login') }}" class="m-quick-service-tile">
                <span class="m-quick-service-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="20" height="20">
                        <path d="M9 11l3 3L22 4"/>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                    </svg>
                </span>
                <span>My Apps</span>
            </a>
            <a href="{{ route('placements.track') }}" class="m-quick-service-tile">
                <span class="m-quick-service-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" width="20" height="20">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                </span>
                <span>Track</span>
            </a>
        </div>
    </section>

    {{-- 2x2 Compact Stats Strip --}}
    <section class="m-section" aria-label="Placement Highlights">
        <div class="m-pl-kpi-grid">
            <div class="m-pl-kpi-card">
                <strong>{{ $stats['open_roles'] }}</strong>
                <span>Active Drives</span>
            </div>
            <div class="m-pl-kpi-card">
                <strong>{{ $stats['total_openings'] }}</strong>
                <span>Open Seats</span>
            </div>
            <div class="m-pl-kpi-card">
                <strong>{{ $stats['partner_companies'] }}</strong>
                <span>Hiring Partners</span>
            </div>
            <div class="m-pl-kpi-card">
                <strong>{{ $stats['placed_count'] }}</strong>
                <span>Placed Alumni</span>
            </div>
        </div>
    </section>

    {{-- Department Filter Pills & Open Placement Drives --}}
    <section class="m-section" id="m-open-drives" aria-label="Open Placement Drives">
        <div class="m-section-head">
            <h2 class="m-section-title">Open Placement Drives</h2>
            @if (! empty($filters['q']) || ! empty($filters['department']) || ! empty($filters['job_type']) || ! empty($filters['work_mode']))
                <a href="{{ route('placements.index') }}" class="m-section-link">Reset</a>
            @endif
        </div>

        <x-mobile.filter-pills :items="$departmentPills" style="margin-bottom: 12px;" />

        @if ($jobs->isEmpty())
            <div class="m-pl-empty-card">
                <h3>No matching openings found</h3>
                <p>Drop your resume in our talent pool and our placement team will match you.</p>
                <a href="{{ route('placements.apply') }}" class="m-primary-btn">Upload Resume</a>
            </div>
        @else
            <div class="m-list-stack">
                @foreach ($jobs as $job)
                    <a href="{{ route('placements.show', $job) }}" class="m-pl-job-card">
                        <div class="m-pl-job-head">
                            <span class="m-pl-job-company">{{ $job->company_name }}</span>
                            @if ($job->is_featured)
                                <span class="m-status-pill m-status-pill--warning">Priority</span>
                            @else
                                <span class="m-status-pill m-status-pill--info">{{ $job->openings_count }} {{ $job->openings_count === 1 ? 'Seat' : 'Seats' }}</span>
                            @endif
                        </div>

                        <h3 class="m-pl-job-title">{{ $job->title }}</h3>

                        <div class="m-pl-job-chips">
                            <span>{{ $job->location }}</span>
                            <span>{{ $job->jobTypeLabel() }}</span>
                            <span>{{ $job->workModeLabel() }}</span>
                        </div>

                        <div class="m-pl-job-foot">
                            <span class="m-pl-job-salary">{{ $job->salary_package ?: ($job->deadline ? 'By '.$job->deadline->format('M d') : 'Rolling') }}</span>
                            <span class="m-circle-arrow" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="14" height="14">
                                    <polyline points="9 18 15 12 9 6"/>
                                </svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($jobs->hasPages())
                <div style="margin-top: 16px;">
                    {{ $jobs->links() }}
                </div>
            @endif
        @endif
    </section>

    {{-- Upload Resume Banner Card (Matches Travel Plan Trip Card) --}}
    <section class="m-section" aria-label="Submit General Resume">
        <div class="m-plan-banner">
            <div class="m-plan-banner-media">
                <img src="{{ asset('images/himachal/manali.jpg') }}" alt="Upload resume to OmTravel Placement Cell" loading="lazy">
            </div>
            <div class="m-plan-banner-body">
                <h3>Join Our Verified Talent Pool</h3>
                <p>Upload your resume once and get matched with top resorts, travel brands, and charter operators.</p>
                <ul class="m-plan-checks">
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" width="16" height="16"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Direct Partner Shortlisting</span>
                    </li>
                    <li>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" width="16" height="16"><polyline points="20 6 9 17 4 12"/></svg>
                        <span>Live Interview Status Tracking</span>
                    </li>
                </ul>
                <a href="{{ route('placements.apply') }}" class="m-primary-btn">
                    <span>Submit Resume Now</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="15" height="15" aria-hidden="true">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    {{-- Recent Alumni Successes --}}
    @if ($placedHighlights->isNotEmpty())
        <section class="m-section" aria-label="Alumni Stories">
            <div class="m-section-head">
                <h2 class="m-section-title">Recent Placements</h2>
            </div>
            <div class="m-list-stack">
                @foreach ($placedHighlights as $highlight)
                    <div class="m-pl-alumni-card">
                        <div class="m-pl-alumni-avatar" aria-hidden="true">
                            {{ strtoupper(substr($highlight->full_name, 0, 1)) }}
                        </div>
                        <div class="m-pl-alumni-body">
                            <div class="m-pl-alumni-top">
                                <h3>{{ $highlight->full_name }}</h3>
                                <span class="m-status-pill m-status-pill--success">Placed</span>
                            </div>
                            <p>{{ $highlight->placed_company ?: ($highlight->job?->company_name ?? 'Hiring Partner') }}{{ $highlight->placed_package ? ' • '.$highlight->placed_package : '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
