@extends('layouts.admin')

@section('title', 'Placement Jobs')
@section('page_title', 'Placement Jobs & Drives')

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">All Placement Openings</h2>
                <div style="font-size: 12.5px; color: var(--admin-muted); margin-top: 2px;">
                    Post jobs, internships, and seasonal hospitality drives for the Placements Portal
                </div>
            </div>
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                @php $trashedJobsCount = \App\Models\TrashItem::query()->where('item_type', 'placement_job')->count(); @endphp
                <a href="{{ route('admin.trash.index', ['type' => 'placement_job']) }}" class="btn btn-outline btn-sm">
                    Trashed Jobs ({{ $trashedJobsCount }})
                </a>
                <a href="{{ route('placements.index') }}" target="_blank" class="btn btn-outline btn-sm">Open Portal &nearr;</a>
                <a href="{{ route('admin.placement-jobs.create') }}" class="btn btn-primary">+ Post Job</a>
            </div>
        </div>

        <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; flex-wrap: wrap;">
            <div class="filter-tabs">
                <a href="{{ route('admin.placement-jobs.index') }}" class="filter-tab {{ $currentStatus === '' ? 'is-active' : '' }}">All</a>
                @foreach (\App\Models\PlacementJob::STATUSES as $key => $label)
                    <a href="{{ route('admin.placement-jobs.index', ['status' => $key, 'search' => $search]) }}" class="filter-tab {{ $currentStatus === $key ? 'is-active' : '' }}">{{ $label }}</a>
                @endforeach
            </div>

            <form action="{{ route('admin.placement-jobs.index') }}" method="GET" style="display: flex; gap: 8px; align-items: center;">
                @if ($currentStatus !== '')
                    <input type="hidden" name="status" value="{{ $currentStatus }}">
                @endif
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Search job title, company, location..." style="min-width: 240px;">
                <button type="submit" class="btn btn-outline btn-sm">Search</button>
            </form>
        </div>

        <form action="{{ route('admin.placement-jobs.bulk') }}" method="POST" id="placementJobsBulkForm">
            @csrf
            <div class="bulk-toolbar" id="placementJobsBulkBar" style="display: none; align-items: center; justify-content: space-between; gap: 12px; background: #E9F6F9; border: 1px solid #C4E7F0; padding: 10px 16px; border-radius: 10px; margin-bottom: 16px;">
                <div style="font-weight: 700; color: var(--admin-sidebar); font-size: 13.5px;">
                    <span id="placementJobsSelectedCount">0</span> jobs selected
                </div>
                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                    <button type="submit" name="action" value="open" class="btn btn-outline btn-sm" style="color: #065F46; border-color: #A7F3D0;">Mark Open</button>
                    <button type="submit" name="action" value="closed" class="btn btn-outline btn-sm">Close Applications</button>
                    <button type="submit" name="action" value="draft" class="btn btn-outline btn-sm">Move to Draft</button>
                    <button type="submit" name="action" value="trash" class="btn btn-outline btn-sm" style="color: #92400E; border-color: #FCD34D;">Move to Trash</button>
                    <button type="submit" name="action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Permanently delete selected jobs?')">Delete Permanently</button>
                </div>
            </div>
        </form>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 38px; text-align: center;">
                            <input type="checkbox" id="selectAllPlacementJobs" aria-label="Select all jobs">
                        </th>
                        <th>Role &amp; Company</th>
                        <th>Department &amp; Type</th>
                        <th>Location &amp; Package</th>
                        <th>Applicants</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jobs as $job)
                        <tr>
                            <td style="text-align: center;">
                                <input type="checkbox" name="ids[]" value="{{ $job->id }}" form="placementJobsBulkForm" class="placement-job-checkbox" aria-label="Select {{ $job->title }}">
                            </td>
                            <td>
                                <strong>{{ $job->title }}</strong>
                                @if ($job->is_featured)
                                    <span class="badge badge-info" style="margin-left: 4px;">Priority</span>
                                @endif
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $job->company_name }}</div>
                            </td>
                            <td>
                                <div>{{ $job->department }}</div>
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $job->jobTypeLabel() }} &bull; {{ $job->workModeLabel() }}</div>
                            </td>
                            <td>
                                <div>{{ $job->location }}</div>
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $job->salary_package ?: 'Package N/A' }} &bull; {{ $job->openings_count }} seat(s)</div>
                            </td>
                            <td>
                                <a href="{{ route('admin.placement-applications.index', ['job_id' => $job->id]) }}" style="font-weight: 700; color: var(--admin-sidebar);">
                                    {{ $job->applications_count }}
                                </a>
                            </td>
                            <td>{{ $job->deadline ? $job->deadline->format('M d, Y') : 'Rolling' }}</td>
                            <td>
                                <span class="badge {{ $job->status === 'open' ? 'badge-success' : ($job->status === 'closed' ? 'badge-warning' : 'badge-neutral') }}">
                                    {{ $job->statusLabel() }}
                                </span>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.placement-jobs.show', $job) }}" class="btn btn-view btn-sm">View</a>
                                    <a href="{{ route('admin.placement-jobs.edit', $job) }}" class="btn btn-outline btn-sm">Edit</a>
                                    <form action="{{ route('admin.placement-jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Move this placement job to Trash?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Trash</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" style="text-align: center; color: var(--admin-muted); padding: 32px;">No placement jobs posted yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $jobs->links() }}
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const selectAll = document.getElementById('selectAllPlacementJobs');
            const checkboxes = Array.from(document.querySelectorAll('.placement-job-checkbox'));
            const bulkBar = document.getElementById('placementJobsBulkBar');
            const selectedCount = document.getElementById('placementJobsSelectedCount');

            if (!selectAll || !bulkBar || !selectedCount) return;

            const updateBulkBar = () => {
                const count = checkboxes.filter(cb => cb.checked).length;
                selectedCount.textContent = count;
                bulkBar.style.display = count > 0 ? 'flex' : 'none';
                selectAll.checked = count > 0 && count === checkboxes.length;
                selectAll.indeterminate = count > 0 && count < checkboxes.length;
            };

            selectAll.addEventListener('change', () => {
                checkboxes.forEach(cb => { cb.checked = selectAll.checked; });
                updateBulkBar();
            });

            checkboxes.forEach(cb => cb.addEventListener('change', updateBulkBar));
        });
    </script>
@endsection
