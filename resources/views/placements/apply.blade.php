@extends('layouts.placements')

@section('title', 'Upload Resume & Apply — '.($siteSettings['site_name'] ?? 'OmTravel').' Placements')

@section('content')
    <section class="pl-section pl-apply-page">
        <div class="pl-container" style="max-width: 880px;">
            <div class="pl-section-head">
                <div>
                    <h1 class="pl-section-title">Candidate Registration &amp; Resume Upload</h1>
                    <p class="pl-section-sub">Apply directly for an open position or submit your resume to our verified tourism &amp; hospitality placement pool.</p>
                </div>
                <a href="{{ route('placements.index') }}" class="pl-btn pl-btn-outline pl-btn-sm pl-apply-back-btn">&larr; All Positions</a>
            </div>

            <div class="pl-card pl-apply-card">
                <form action="{{ route('placements.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('placements._application_fields', ['showJobSelect' => true])

                    <div class="pl-apply-actions">
                        <a href="{{ route('placements.index') }}" class="pl-btn pl-btn-outline pl-apply-cancel-btn">Cancel</a>
                        <button type="submit" class="pl-btn pl-btn-primary pl-apply-submit-btn">
                            <span>Submit Application</span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" width="13" height="13" aria-hidden="true">
                                <polyline points="9 18 15 12 9 6" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
