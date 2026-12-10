@extends('layouts.admin')

@section('title', 'Application '.$application->application_code)
@section('page_title', 'Review Candidate '.$application->application_code)

@section('content')
    <div class="two-col-grid">
        <div class="panel-card">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">{{ $application->full_name }}</h2>
                    <div style="font-size: 13px; color: var(--admin-muted);">
                        {{ $application->application_code }} &bull; Applied {{ $application->created_at->format('M d, Y H:i') }}
                    </div>
                </div>
                <a href="{{ route('admin.placement-applications.index') }}" class="btn btn-outline btn-sm">&larr; Back</a>
            </div>

            <table class="admin-table" style="margin-bottom: 18px;">
                <tbody>
                    <tr><th>Applied Opening</th><td>{{ $application->job?->title ?? 'General Talent Pool' }} {{ $application->job ? '('.$application->job->company_name.')' : '' }}</td></tr>
                    <tr><th>Email</th><td>{{ $application->email }}</td></tr>
                    <tr><th>Phone</th><td>{{ $application->phone }}</td></tr>
                    <tr><th>City</th><td>{{ $application->city ?: '—' }}</td></tr>
                    <tr><th>Qualification</th><td>{{ $application->qualification }}</td></tr>
                    <tr><th>Institution</th><td>{{ $application->institution ?: '—' }} {{ $application->graduation_year ? '('.$application->graduation_year.')' : '' }}</td></tr>
                    <tr><th>Experience</th><td>{{ $application->experience_years ?: 'Fresher' }} {{ $application->current_role ? '• '.$application->current_role : '' }}</td></tr>
                    <tr><th>Skills</th><td>{{ $application->skills ?: '—' }}</td></tr>
                    <tr>
                        <th>Links</th>
                        <td>
                            @if ($application->linkedin_url)
                                <a href="{{ $application->linkedin_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">LinkedIn</a>
                            @endif
                            @if ($application->portfolio_url)
                                <a href="{{ $application->portfolio_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline btn-sm">Portfolio</a>
                            @endif
                            @if (! $application->linkedin_url && ! $application->portfolio_url)
                                —
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Uploaded Resume</th>
                        <td>
                            @if ($application->hasStoredResume())
                                <a href="{{ route('admin.placement-applications.resume', $application) }}" class="btn btn-primary btn-sm">
                                    Download {{ $application->resume_original_name }} ({{ $application->formattedResumeSize() }})
                                </a>
                            @else
                                <span style="color: var(--admin-muted);">Resume file unavailable</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>

            @if ($application->cover_letter)
                <h3 style="font-size: 14px; font-weight: 700; margin-bottom: 8px;">Candidate Cover Note</h3>
                <div style="background: #F7FBFC; border: 1px solid var(--admin-border); border-radius: 12px; padding: 14px; white-space: pre-line;">
                    {{ $application->cover_letter }}
                </div>
            @endif
        </div>

        <div class="panel-card">
            <div class="panel-header">
                <h2 class="panel-title">Update Placement Status</h2>
                <span class="badge {{ $application->statusBadgeClass() }}">{{ $application->statusLabel() }}</span>
            </div>

            <form action="{{ route('admin.placement-applications.update', $application) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="status" class="form-label">Application Stage *</label>
                    <select id="status" name="status" class="form-control" required>
                        @foreach (\App\Models\PlacementApplication::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $application->status) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="interview_at" class="form-label">Interview Date &amp; Time</label>
                    <input type="datetime-local" id="interview_at" name="interview_at" value="{{ old('interview_at', $application->interview_at?->format('Y-m-d\TH:i')) }}" class="form-control">
                    @error('interview_at') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="interview_mode" class="form-label">Interview Mode / Location</label>
                    <input type="text" id="interview_mode" name="interview_mode" value="{{ old('interview_mode', $application->interview_mode) }}" class="form-control" placeholder="e.g., Video Call (Google Meet) or Shimla Office">
                    @error('interview_mode') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="placed_company" class="form-label">Placed Company (when Placed)</label>
                    <input type="text" id="placed_company" name="placed_company" value="{{ old('placed_company', $application->placed_company) }}" class="form-control" placeholder="e.g., OmTravel Holidays Pvt. Ltd.">
                    @error('placed_company') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="placed_package" class="form-label">Final Package / Stipend (when Placed)</label>
                    <input type="text" id="placed_package" name="placed_package" value="{{ old('placed_package', $application->placed_package) }}" class="form-control" placeholder="e.g., ₹4.6 LPA">
                    @error('placed_package') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="admin_notes" class="form-label">Coordinator Notes (visible to applicant in My Applications)</label>
                    <textarea id="admin_notes" name="admin_notes" rows="4" class="form-control" placeholder="Shortlisting feedback, interview link/instructions, or joining instructions...">{{ old('admin_notes', $application->admin_notes) }}</textarea>
                    @error('admin_notes') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Save Review &amp; Status</button>
                </div>
            </form>
        </div>
    </div>
@endsection
