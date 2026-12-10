@extends('layouts.admin')

@section('title', 'Placement Applications')
@section('page_title', 'Student Placement Applications')

@section('content')
    <div class="panel-card">
        <div class="panel-header">
            <div>
                <h2 class="panel-title">Candidate Resumes &amp; Applications</h2>
                <div style="font-size: 12.5px; color: var(--admin-muted); margin-top: 2px;">
                    Review uploaded resumes, schedule interviews, and update placement offers
                </div>
            </div>
            <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                @php $trashedAppsCount = \App\Models\TrashItem::query()->where('item_type', 'placement_application')->count(); @endphp
                <a href="{{ route('admin.trash.index', ['type' => 'placement_application']) }}" class="btn btn-outline btn-sm">
                    Trashed Applications ({{ $trashedAppsCount }})
                </a>
                <a href="{{ route('admin.placement-applications.export', ['status' => $currentStatus, 'job_id' => $currentJobId, 'search' => $search]) }}" class="btn btn-outline btn-sm">
                    Export CSV
                </a>
                <a href="{{ route('admin.placement-jobs.index') }}" class="btn btn-primary btn-sm">Manage Jobs</a>
            </div>
        </div>

        <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; flex-wrap: wrap;">
            <div class="filter-tabs">
                <a href="{{ route('admin.placement-applications.index') }}" class="filter-tab {{ $currentStatus === '' ? 'is-active' : '' }}">
                    All ({{ array_sum($statusCounts) }})
                </a>
                @foreach (\App\Models\PlacementApplication::STATUSES as $key => $label)
                    <a href="{{ route('admin.placement-applications.index', ['status' => $key, 'job_id' => $currentJobId ?: null, 'search' => $search ?: null]) }}" class="filter-tab {{ $currentStatus === $key ? 'is-active' : '' }}">
                        {{ $label }} ({{ $statusCounts[$key] ?? 0 }})
                    </a>
                @endforeach
            </div>

            <form action="{{ route('admin.placement-applications.index') }}" method="GET" style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
                @if ($currentStatus !== '')
                    <input type="hidden" name="status" value="{{ $currentStatus }}">
                @endif
                <select name="job_id" class="form-control" style="max-width: 220px;">
                    <option value="">All Job Drives</option>
                    @foreach ($jobs as $jobOption)
                        <option value="{{ $jobOption->id }}" @selected($currentJobId === $jobOption->id)>{{ $jobOption->title }}</option>
                    @endforeach
                </select>
                <input type="text" name="search" value="{{ $search }}" class="form-control" placeholder="Name, code, email, skill..." style="min-width: 200px;">
                <button type="submit" class="btn btn-outline btn-sm">Filter</button>
            </form>
        </div>

        <form action="{{ route('admin.placement-applications.bulk') }}" method="POST" id="placementAppsBulkForm">
            @csrf
            <div class="bulk-toolbar" id="placementAppsBulkBar" style="display: none; align-items: center; justify-content: space-between; gap: 12px; background: #E9F6F9; border: 1px solid #C4E7F0; padding: 10px 16px; border-radius: 10px; margin-bottom: 16px;">
                <div style="font-weight: 700; color: var(--admin-sidebar); font-size: 13.5px;">
                    <span id="placementAppsSelectedCount">0</span> applications selected
                </div>
                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                    <button type="submit" name="action" value="shortlisted" class="btn btn-outline btn-sm">Shortlist</button>
                    <button type="submit" name="action" value="interview_scheduled" class="btn btn-outline btn-sm">Mark Interview Scheduled</button>
                    <button type="submit" name="action" value="placed" class="btn btn-outline btn-sm" style="color: #065F46; border-color: #A7F3D0;">Mark Placed</button>
                    <button type="submit" name="action" value="rejected" class="btn btn-outline btn-sm">Mark Not Selected</button>
                    <button type="submit" name="action" value="trash" class="btn btn-outline btn-sm" style="color: #92400E; border-color: #FCD34D;">Move to Trash</button>
                    <button type="submit" name="action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Permanently delete selected applications?')">Delete Permanently</button>
                </div>
            </div>
        </form>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 38px; text-align: center;">
                            <input type="checkbox" id="selectAllPlacementApps" aria-label="Select all applications">
                        </th>
                        <th>Candidate</th>
                        <th>Applied Role</th>
                        <th>Education &amp; Exp</th>
                        <th>Resume</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $application)
                        <tr>
                            <td style="text-align: center;">
                                <input type="checkbox" name="ids[]" value="{{ $application->id }}" form="placementAppsBulkForm" class="placement-app-checkbox" aria-label="Select {{ $application->full_name }}">
                            </td>
                            <td>
                                <strong>{{ $application->full_name }}</strong>
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $application->application_code }} &bull; {{ $application->email }}</div>
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $application->phone }}</div>
                            </td>
                            <td>
                                <strong>{{ $application->job?->title ?? 'General Talent Pool' }}</strong>
                                @if ($application->job)
                                    <div style="font-size: 12px; color: var(--admin-muted);">{{ $application->job->company_name }}</div>
                                @endif
                            </td>
                            <td>
                                <div>{{ $application->qualification }}</div>
                                <div style="font-size: 12px; color: var(--admin-muted);">{{ $application->experience_years ?: 'Fresher' }}{{ $application->city ? ' • '.$application->city : '' }}</div>
                            </td>
                            <td>
                                @if ($application->hasStoredResume())
                                    <a href="{{ route('admin.placement-applications.resume', $application) }}" class="btn btn-outline btn-sm">
                                        Download ({{ $application->formattedResumeSize() }})
                                    </a>
                                @else
                                    <span style="font-size: 12px; color: var(--admin-muted);">Missing file</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $application->statusBadgeClass() }}">
                                    {{ $application->statusLabel() }}
                                </span>
                                @if ($application->status === 'placed' && $application->placed_company)
                                    <div style="font-size: 11.5px; color: #065F46; margin-top: 3px;">{{ $application->placed_company }} {{ $application->placed_package ? '('.$application->placed_package.')' : '' }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('admin.placement-applications.show', $application) }}" class="btn btn-view btn-sm">Review</a>
                                    <form action="{{ route('admin.placement-applications.destroy', $application) }}" method="POST" onsubmit="return confirm('Move application to Trash?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Trash</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align: center; color: var(--admin-muted); padding: 32px;">No placement applications found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $applications->links() }}
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const selectAll = document.getElementById('selectAllPlacementApps');
            const checkboxes = Array.from(document.querySelectorAll('.placement-app-checkbox'));
            const bulkBar = document.getElementById('placementAppsBulkBar');
            const selectedCount = document.getElementById('placementAppsSelectedCount');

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
