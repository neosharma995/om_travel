@extends('layouts.placements')

@section('title', $job->title.' — '.($siteSettings['site_name'] ?? 'OmTravel').' Placements')
@section('meta_title', $job->seoTitle($job->title.' — '.$job->company_name, $siteSettings['site_name'] ?? 'OmTravel'))
@section('meta_description', $job->seoDescription($job->summary ?: $job->description))
@section('meta_keywords', $job->seoKeywords() ?? '')
@section('meta_robots', $job->seoRobots())
@section('og_image', $job->seoOgImageUrl())

@push('structured_data')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'JobPosting',
    'title' => $job->title,
    'description' => $job->seoDescription($job->summary ?: $job->description),
    'hiringOrganization' => [
        '@type' => 'Organization',
        'name' => $job->company_name,
    ],
    'jobLocation' => [
        '@type' => 'Place',
        'address' => $job->location,
    ],
    'employmentType' => strtoupper(str_replace('-', '_', $job->job_type)),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
    <section class="pl-section pl-detail-page">
        <div class="pl-container">
            <div class="pl-detail-back-wrap" style="margin-bottom: 18px;">
                <a href="{{ route('placements.index') }}" class="pl-btn pl-btn-outline pl-btn-sm">&larr; Back to Open Positions</a>
            </div>

            <div class="pl-detail-grid">
                <div class="pl-card pl-detail-info-card">
                    <div class="pl-job-company">{{ $job->company_name }} &bull; {{ $job->department }}</div>
                    <h1 class="pl-section-title pl-detail-title" style="margin-top: 6px;">{{ $job->title }}</h1>

                    <div class="pl-meta-list pl-detail-chips">
                        <span class="pl-chip">{{ $job->jobTypeLabel() }}</span>
                        <span class="pl-chip">{{ $job->workModeLabel() }}</span>
                        <span class="pl-chip">{{ $job->location }}</span>
                        @if ($job->salary_package)
                            <span class="pl-chip pl-chip--salary">{{ $job->salary_package }}</span>
                        @endif
                    </div>

                    <div class="pl-app-info-grid pl-detail-specs">
                        <div>
                            <div class="pl-detail-spec-label">Experience</div>
                            <strong>{{ $job->experience_level ?: 'Fresher / Open' }}</strong>
                        </div>
                        <div>
                            <div class="pl-detail-spec-label">Openings</div>
                            <strong>{{ $job->openings_count }} {{ $job->openings_count === 1 ? 'Position' : 'Positions' }}</strong>
                        </div>
                        <div>
                            <div class="pl-detail-spec-label">Deadline</div>
                            <strong>{{ $job->deadline ? $job->deadline->format('M d, Y') : 'Open Until Filled' }}</strong>
                        </div>
                        <div>
                            <div class="pl-detail-spec-label">Applications</div>
                            <strong>{{ $job->applications_count }} received</strong>
                        </div>
                    </div>

                    <a href="#pl-apply-form" class="m-only pl-detail-jump-cta">
                        <span>Apply for This Role</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="13" height="13" aria-hidden="true">
                            <polyline points="9 18 15 12 9 6" />
                        </svg>
                    </a>

                    @if ($job->eligibility)
                        <div class="pl-detail-eligibility">
                            <strong>Eligibility Criteria:</strong>
                            <span>{{ $job->eligibility }}</span>
                        </div>
                    @endif

                    <div class="pl-detail-block">
                        <h2 class="pl-detail-subhead">About This Role</h2>
                        <div class="pl-detail-desc">{{ $job->description }}</div>
                    </div>

                    @if ($job->responsibilityLines() !== [])
                        <div class="pl-detail-block">
                            <h2 class="pl-detail-subhead">Key Responsibilities</h2>
                            <ul class="pl-detail-list">
                                @foreach ($job->responsibilityLines() as $line)
                                    <li>{{ $line }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (! empty($job->skills))
                        <div class="pl-detail-block">
                            <h2 class="pl-detail-subhead">Preferred Skills</h2>
                            <div class="pl-meta-list pl-detail-skills">
                                @foreach ($job->skills as $skill)
                                    <span class="pl-chip">{{ $skill }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="pl-card pl-detail-apply-card" id="pl-apply-form">
                    <h2 class="pl-detail-apply-title">Apply for This Role</h2>
                    <p class="pl-detail-apply-sub">
                        Upload your latest resume and academic/work profile directly to the placement team.
                    </p>

                    <form action="{{ route('placements.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="placement_job_id" value="{{ $job->id }}">
                        @include('placements._application_fields', ['showJobSelect' => false])
                        <div class="pl-detail-submit-wrap">
                            <button type="submit" class="pl-btn pl-btn-primary pl-detail-submit-btn">
                                <span>Submit Application</span>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="13" height="13" aria-hidden="true">
                                    <polyline points="9 18 15 12 9 6" />
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if ($relatedJobs->isNotEmpty())
                <div class="pl-detail-related">
                    <h2 class="pl-section-title pl-detail-related-title">Similar Openings in {{ $job->department }}</h2>
                    <div class="pl-jobs-grid">
                        @foreach ($relatedJobs as $related)
                            <article class="pl-job-card">
                                <div class="pl-job-company">{{ $related->company_name }}</div>
                                <h3 class="pl-job-title"><a href="{{ route('placements.show', $related) }}">{{ $related->title }}</a></h3>
                                <div class="pl-meta-list">
                                    <span class="pl-chip">{{ $related->location }}</span>
                                    <span class="pl-chip">{{ $related->jobTypeLabel() }}</span>
                                </div>
                                <div class="pl-job-foot">
                                    <span>{{ $related->salary_package ?: $related->workModeLabel() }}</span>
                                    <a href="{{ route('placements.show', $related) }}" class="pl-btn pl-btn-outline pl-btn-sm">View Role</a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
