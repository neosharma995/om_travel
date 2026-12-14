@extends('layouts.placements')

@section('title', 'Placements & Careers Portal — '.($siteSettings['site_name'] ?? 'OmTravel'))

@section('content')
    <section class="pl-hero" style="background-image: url('{{ asset('images/himachal/manali.jpg') }}');">
        <div class="pl-hero-overlay" aria-hidden="true"></div>
        <div class="pl-hero-decor" aria-hidden="true">
            <img src="{{ asset('images/decor/gallery-plane-trail.png') }}" alt="">
        </div>

        <div class="pl-container pl-hero-container">
            <div class="pl-hero-grid">
                <div class="pl-hero-content">
                    <div class="pl-hero-kicker">
                        <span class="pl-hero-kicker-line"></span>
                        <span class="pl-hero-kicker-text">CAMPUS &amp; INDUSTRY PLACEMENTS</span>
                    </div>
                    <span class="pl-hero-script">Build your future in the Himalayas</span>
                    <h1 class="pl-hero-title">Launch Your Career in Tourism, Hospitality &amp; Aviation</h1>
                    <p class="pl-hero-lead">
                        Browse verified job openings, seasonal resort traineeships, and aviation charter roles curated by our placement team. Upload your resume once and track your shortlisting, interviews, and final offer here.
                    </p>
                    <div class="pl-hero-cta">
                        <a href="#open-positions" class="pl-btn-hero-cyan">
                            <span>Explore Open Drives</span>
                            <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                        </a>
                        <a href="{{ route('placements.apply') }}" class="pl-btn-hero-outline">
                            <span>Submit Resume / Apply Now</span>
                            <svg viewBox="0 0 24 24" fill="currentColor" width="18" height="18" aria-hidden="true"><path d="M21 12c0-.9-.8-1.5-1.9-1.5h-5.2L9.6 3H7.3l2.1 7.5H4.7L2.9 8.1H1l1 3.9-1 3.9h1.9l1.8-2.4h4.7L7.3 21h2.3l4.3-7.5h5.2c1.1 0 1.9-.6 1.9-1.5Z" transform="rotate(-45 12 12)"/></svg>
                        </a>
                    </div>
                </div>

                <div class="pl-stats-grid">
                    <div class="pl-stat-card">
                        <div class="pl-stat-value">{{ $stats['open_roles'] }}</div>
                        <div class="pl-stat-label">Active Placement Drives</div>
                    </div>
                    <div class="pl-stat-card">
                        <div class="pl-stat-value">{{ $stats['total_openings'] }}</div>
                        <div class="pl-stat-label">Total Open Vacancies</div>
                    </div>
                    <div class="pl-stat-card">
                        <div class="pl-stat-value">{{ $stats['partner_companies'] }}</div>
                        <div class="pl-stat-label">Hiring Partner Brands</div>
                    </div>
                    <div class="pl-stat-card">
                        <div class="pl-stat-value">{{ $stats['placed_count'] }}</div>
                        <div class="pl-stat-label">Candidates Placed</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="pl-hero-bottom-curve" aria-hidden="true">
            <svg viewBox="0 0 1440 36" preserveAspectRatio="none" fill="none">
                <path d="M0,0 C420,32 1020,32 1440,0 L1440,36 L0,36 Z" fill="#EDF5F8"/>
            </svg>
        </div>
    </section>

    <div class="pl-hero-search-wrap">
        <div class="pl-container">
            <form action="{{ route('placements.index') }}" method="GET" class="pl-hero-search-bar">
                <div class="pl-search-field">
                    <span class="pl-search-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </span>
                    <div class="pl-search-field-body">
                        <label for="plSearch">KEYWORD OR CITY</label>
                        <input type="text" id="plSearch" name="q" value="{{ $filters['q'] }}" placeholder="Role, company, Shimla...">
                    </div>
                </div>

                <div class="pl-search-field">
                    <span class="pl-search-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                    </span>
                    <div class="pl-search-field-body">
                        <label for="plDepartment">DEPARTMENT</label>
                        <select id="plDepartment" name="department">
                            <option value="">All Departments</option>
                            @foreach ($departments as $departmentName)
                                <option value="{{ $departmentName }}" @selected($filters['department'] === $departmentName)>{{ $departmentName }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="pl-search-field">
                    <span class="pl-search-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </span>
                    <div class="pl-search-field-body">
                        <label for="plJobType">JOB TYPE</label>
                        <select id="plJobType" name="job_type">
                            <option value="">All Types</option>
                            @foreach (\App\Models\PlacementJob::JOB_TYPES as $key => $label)
                                <option value="{{ $key }}" @selected($filters['job_type'] === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="pl-search-field">
                    <span class="pl-search-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </span>
                    <div class="pl-search-field-body">
                        <label for="plWorkMode">WORK MODE</label>
                        <select id="plWorkMode" name="work_mode">
                            <option value="">All Modes</option>
                            @foreach (\App\Models\PlacementJob::WORK_MODES as $key => $label)
                                <option value="{{ $key }}" @selected($filters['work_mode'] === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit" class="pl-hero-search-submit">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" width="16" height="16"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <span>Search</span>
                </button>
            </form>
        </div>
    </div>

    <section class="pl-section" id="open-positions">
        <div class="pl-section-decor pl-section-decor--dhattu" aria-hidden="true">
            <img src="{{ asset('images/decor/himachali-girl-dhattu.png') }}" alt="">
        </div>
        <div class="pl-container">
            <div class="pl-section-head">
                <div>
                    <span class="pl-section-script">Verified Mountain Careers</span>
                    <h2 class="pl-section-title">Open Placement Positions</h2>
                    <p class="pl-section-sub">Filter by department, employment type, or work mode to find your match.</p>
                </div>
                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                    @if (array_filter($filters))
                        <a href="{{ route('placements.index') }}" class="pl-btn pl-btn-outline">Reset Filters</a>
                    @endif
                    <a href="{{ route('placements.apply') }}" class="pl-btn pl-btn-outline">Drop General Resume</a>
                </div>
            </div>

            @if ($jobs->isEmpty())
                <div class="pl-card" style="text-align: center; padding: 40px 20px;">
                    <h3 style="margin: 0 0 8px; color: var(--pl-navy);">No matching openings found right now</h3>
                    <p style="margin: 0 0 18px; color: var(--pl-muted);">Try clearing your filters or upload your resume to our general candidate pool so our placement cell can reach out directly.</p>
                    <a href="{{ route('placements.apply') }}" class="pl-btn pl-btn-primary">Upload Resume to Talent Pool</a>
                </div>
            @else
                <div class="pl-jobs-grid">
                    @foreach ($jobs as $job)
                        <article class="pl-job-card">
                            <div class="pl-job-top">
                                <div>
                                    <div class="pl-job-company">{{ $job->company_name }}</div>
                                    <h3 class="pl-job-title">
                                        <a href="{{ route('placements.show', $job) }}">{{ $job->title }}</a>
                                    </h3>
                                </div>
                                @if ($job->is_featured)
                                    <span class="pl-chip pl-chip-featured">Priority</span>
                                @endif
                            </div>

                            <div class="pl-meta-list">
                                <span class="pl-chip">{{ $job->department }}</span>
                                <span class="pl-chip">{{ $job->jobTypeLabel() }}</span>
                                <span class="pl-chip">{{ $job->workModeLabel() }}</span>
                            </div>

                            <p class="pl-job-summary">{{ $job->summary ?: \Illuminate\Support\Str::limit($job->description, 125) }}</p>

                            <div style="font-size: 14px; color: var(--pl-text); display: grid; gap: 4px;">
                                <div><strong>Location:</strong> {{ $job->location }}</div>
                                @if ($job->salary_package)
                                    <div><strong>Package:</strong> {{ $job->salary_package }}</div>
                                @endif
                                <div><strong>Vacancies:</strong> {{ $job->openings_count }} {{ $job->openings_count === 1 ? 'seat' : 'seats' }}</div>
                            </div>

                            <div class="pl-job-foot">
                                <span style="color: var(--pl-muted);">
                                    {{ $job->deadline ? 'Apply by '.$job->deadline->format('M d, Y') : 'Rolling Applications' }}
                                </span>
                                <a href="{{ route('placements.show', $job) }}" class="pl-btn pl-btn-primary pl-btn-sm">View &amp; Apply</a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($jobs->hasPages())
                    <div style="margin-top: 28px;">
                        {{ $jobs->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>

    @if ($placedHighlights->isNotEmpty())
        <section class="pl-section pl-section-alt">
            <div class="pl-section-decor pl-section-decor--bag" aria-hidden="true">
                <img src="{{ asset('images/decor/traveler-girl-bag.png') }}" alt="">
            </div>
            <div class="pl-container">
                <div class="pl-section-head">
                    <div>
                        <span class="pl-section-script">Alumni Stories</span>
                        <h2 class="pl-section-title">Recent Placement Successes</h2>
                        <p class="pl-section-sub">Candidates successfully placed through the OmTravel Placement Cell.</p>
                    </div>
                </div>

                <div class="pl-highlights-grid">
                    @foreach ($placedHighlights as $highlight)
                        <div class="pl-highlight-card">
                            <span class="pl-badge badge-success" style="margin-bottom: 10px;">Placed</span>
                            <h3 class="pl-highlight-name">{{ $highlight->full_name }}</h3>
                            <p style="margin: 0 0 8px; font-size: 14px; color: var(--pl-muted);">
                                {{ $highlight->qualification }}{{ $highlight->institution ? ' • '.$highlight->institution : '' }}
                            </p>
                            <div style="font-size: 14px; color: var(--pl-navy);">
                                <strong>Company:</strong> {{ $highlight->placed_company ?: ($highlight->job?->company_name ?? 'Hiring Partner') }}
                            </div>
                            @if ($highlight->placed_package)
                                <div style="font-size: 14px; color: var(--pl-teal-dark); font-weight: 600; margin-top: 2px;">
                                    Package: {{ $highlight->placed_package }}
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
