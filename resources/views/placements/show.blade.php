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
    <section class="pl-section">
        <div class="pl-container">
            <div style="margin-bottom: 18px;">
                <a href="{{ route('placements.index') }}" class="pl-btn pl-btn-outline pl-btn-sm">&larr; Back to Open Positions</a>
            </div>

            <div class="pl-detail-grid">
                <div class="pl-card">
                    <div class="pl-job-company">{{ $job->company_name }} &bull; {{ $job->department }}</div>
                    <h1 class="pl-section-title" style="margin-top: 6px;">{{ $job->title }}</h1>

                    <div class="pl-meta-list" style="margin: 14px 0 20px;">
                        <span class="pl-chip">{{ $job->jobTypeLabel() }}</span>
                        <span class="pl-chip">{{ $job->workModeLabel() }}</span>
                        <span class="pl-chip">{{ $job->location }}</span>
                        @if ($job->salary_package)
                            <span class="pl-chip">{{ $job->salary_package }}</span>
                        @endif
                    </div>

                    <div class="pl-app-info-grid" style="margin-bottom: 22px;">
                        <div>
                            <div style="color: var(--pl-muted); font-size: 14px;">Experience</div>
                            <strong>{{ $job->experience_level ?: 'Fresher / Open' }}</strong>
                        </div>
                        <div>
                            <div style="color: var(--pl-muted); font-size: 14px;">Openings</div>
                            <strong>{{ $job->openings_count }} {{ $job->openings_count === 1 ? 'Position' : 'Positions' }}</strong>
                        </div>
                        <div>
                            <div style="color: var(--pl-muted); font-size: 14px;">Deadline</div>
                            <strong>{{ $job->deadline ? $job->deadline->format('M d, Y') : 'Open Until Filled' }}</strong>
                        </div>
                        <div>
                            <div style="color: var(--pl-muted); font-size: 14px;">Applications</div>
                            <strong>{{ $job->applications_count }} received</strong>
                        </div>
                    </div>

                    @if ($job->eligibility)
                        <div style="margin-bottom: 18px; padding: 14px 16px; background: var(--pl-accent-soft); border-radius: 10px;">
                            <strong style="color: var(--pl-navy);">Eligibility Criteria:</strong>
                            <span>{{ $job->eligibility }}</span>
                        </div>
                    @endif

                    <h2 style="font-size: 18px; color: var(--pl-navy); margin: 0 0 8px;">About This Role</h2>
                    <div style="white-space: pre-line; color: var(--pl-text); margin-bottom: 20px;">{{ $job->description }}</div>

                    @if ($job->responsibilityLines() !== [])
                        <h2 style="font-size: 18px; color: var(--pl-navy); margin: 0 0 10px;">Key Responsibilities</h2>
                        <ul style="margin: 0 0 20px; padding-left: 20px; display: grid; gap: 6px;">
                            @foreach ($job->responsibilityLines() as $line)
                                <li>{{ $line }}</li>
                            @endforeach
                        </ul>
                    @endif

                    @if (! empty($job->skills))
                        <h2 style="font-size: 18px; color: var(--pl-navy); margin: 0 0 10px;">Preferred Skills</h2>
                        <div class="pl-meta-list">
                            @foreach ($job->skills as $skill)
                                <span class="pl-chip">{{ $skill }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="pl-card">
                    <h2 style="font-family: var(--font-display); font-size: 20px; margin: 0 0 6px; color: var(--pl-navy);">Apply for This Role</h2>
                    <p style="margin: 0 0 18px; font-size: 14px; color: var(--pl-muted);">
                        Upload your latest resume and academic/work profile directly to the placement team.
                    </p>

                    <form action="{{ route('placements.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="placement_job_id" value="{{ $job->id }}">
                        @include('placements._application_fields', ['showJobSelect' => false])
                        <div style="margin-top: 18px;">
                            <button type="submit" class="pl-btn pl-btn-primary" style="width: 100%;">Submit Application &amp; Resume</button>
                        </div>
                    </form>
                </div>
            </div>

            @if ($relatedJobs->isNotEmpty())
                <div style="margin-top: 38px;">
                    <h2 class="pl-section-title" style="font-size: 22px; margin-bottom: 16px;">Similar Openings in {{ $job->department }}</h2>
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
