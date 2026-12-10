@extends('layouts.admin')

@section('title', $job->title)
@section('page_title', 'Placement Drive Details')

@section('content')
    <div class="two-col-grid">
        <div class="panel-card">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">{{ $job->title }}</h2>
                    <div style="font-size: 13px; color: var(--admin-muted);">{{ $job->company_name }} &bull; {{ $job->department }}</div>
                </div>
                <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                    <a href="{{ route('admin.placement-jobs.edit', $job) }}" class="btn btn-primary btn-sm">Edit Job</a>
                    <a href="{{ route('admin.placement-jobs.index') }}" class="btn btn-outline btn-sm">&larr; Back</a>
                </div>
            </div>

            <table class="admin-table" style="margin-bottom: 18px;">
                <tbody>
                    <tr><th>Status</th><td><span class="badge {{ $job->status === 'open' ? 'badge-success' : ($job->status === 'closed' ? 'badge-warning' : 'badge-neutral') }}">{{ $job->statusLabel() }}</span></td></tr>
                    <tr><th>Type &amp; Mode</th><td>{{ $job->jobTypeLabel() }} &bull; {{ $job->workModeLabel() }}</td></tr>
                    <tr><th>Location</th><td>{{ $job->location }}</td></tr>
                    <tr><th>Package</th><td>{{ $job->salary_package ?: '—' }}</td></tr>
                    <tr><th>Vacancies</th><td>{{ $job->openings_count }}</td></tr>
                    <tr><th>Deadline</th><td>{{ $job->deadline ? $job->deadline->format('M d, Y') : 'Rolling' }}</td></tr>
                    <tr><th>Applications</th><td>{{ $job->applications_count }}</td></tr>
                </tbody>
            </table>

            <div style="white-space: pre-line; background: #F7FBFC; border: 1px solid var(--admin-border); border-radius: 12px; padding: 14px;">
                {{ $job->description }}
            </div>
        </div>

        <div class="panel-card">
            <div class="panel-header">
                <h2 class="panel-title">Applicants ({{ $job->applications_count }})</h2>
                <a href="{{ route('admin.placement-applications.index', ['job_id' => $job->id]) }}" class="btn btn-outline btn-sm">Filter All</a>
            </div>

            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Candidate</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($applications as $application)
                            <tr>
                                <td>
                                    <strong>{{ $application->full_name }}</strong>
                                    <div style="font-size: 12px; color: var(--admin-muted);">{{ $application->application_code }} &bull; {{ $application->qualification }}</div>
                                </td>
                                <td>
                                    <span class="badge {{ $application->status === 'placed' ? 'badge-success' : ($application->status === 'rejected' ? 'badge-danger' : 'badge-warning') }}">
                                        {{ $application->statusLabel() }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.placement-applications.show', $application) }}" class="btn btn-outline btn-sm">Review</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="text-align: center; color: var(--admin-muted); padding: 24px;">No applicants for this job yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 14px;">
                {{ $applications->links() }}
            </div>
        </div>
    </div>
@endsection
