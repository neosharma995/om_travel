@extends('layouts.placements')

@section('title', 'Upload Resume & Apply — '.($siteSettings['site_name'] ?? 'OmTravel').' Placements')

@section('content')
    <section class="pl-section">
        <div class="pl-container" style="max-width: 880px;">
            <div class="pl-section-head">
                <div>
                    <h1 class="pl-section-title">Candidate Registration &amp; Resume Upload</h1>
                    <p class="pl-section-sub">Apply directly for an open position or submit your resume to our verified tourism &amp; hospitality placement pool.</p>
                </div>
                <a href="{{ route('placements.index') }}" class="pl-btn pl-btn-outline pl-btn-sm">&larr; All Positions</a>
            </div>

            <div class="pl-card">
                <form action="{{ route('placements.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('placements._application_fields', ['showJobSelect' => true])

                    <div style="margin-top: 22px; display: flex; gap: 12px; flex-wrap: wrap; align-items: center;">
                        <button type="submit" class="pl-btn pl-btn-primary">Submit Application &amp; Resume</button>
                        <a href="{{ route('placements.index') }}" class="pl-btn pl-btn-outline">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
