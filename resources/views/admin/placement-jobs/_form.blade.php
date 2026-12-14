<div class="form-grid">
    <div class="form-group">
        <label for="title" class="form-label">Job Title *</label>
        <input type="text" id="title" name="title" value="{{ old('title', $job->title) }}" class="form-control" required>
        @error('title') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="slug" class="form-label">Slug (optional)</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $job->slug) }}" class="form-control" placeholder="Auto-generated if empty">
        @error('slug') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="company_name" class="form-label">Hiring Company *</label>
        <input type="text" id="company_name" name="company_name" value="{{ old('company_name', $job->company_name ?: 'OmTravel Holidays Pvt. Ltd.') }}" class="form-control" required>
        @error('company_name') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="department" class="form-label">Department / Track *</label>
        <input type="text" id="department" name="department" value="{{ old('department', $job->department) }}" class="form-control" placeholder="e.g., Travel Operations, Hospitality, Aviation" required>
        @error('department') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="job_type" class="form-label">Employment Type *</label>
        <select id="job_type" name="job_type" class="form-control" required>
            @foreach (\App\Models\PlacementJob::JOB_TYPES as $key => $label)
                <option value="{{ $key }}" @selected(old('job_type', $job->job_type ?: 'full-time') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('job_type') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="work_mode" class="form-label">Work Mode *</label>
        <select id="work_mode" name="work_mode" class="form-control" required>
            @foreach (\App\Models\PlacementJob::WORK_MODES as $key => $label)
                <option value="{{ $key }}" @selected(old('work_mode', $job->work_mode ?: 'on-site') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('work_mode') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="location" class="form-label">Job Location *</label>
        <input type="text" id="location" name="location" value="{{ old('location', $job->location) }}" class="form-control" placeholder="Shimla, Himachal Pradesh" required>
        @error('location') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="salary_package" class="form-label">Compensation / Stipend Package</label>
        <input type="text" id="salary_package" name="salary_package" value="{{ old('salary_package', $job->salary_package) }}" class="form-control" placeholder="e.g., ₹3.8 LPA – ₹5.4 LPA">
        @error('salary_package') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="experience_level" class="form-label">Experience Required</label>
        <input type="text" id="experience_level" name="experience_level" value="{{ old('experience_level', $job->experience_level) }}" class="form-control" placeholder="0–2 Years / Freshers Welcome">
        @error('experience_level') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="openings_count" class="form-label">Openings Count *</label>
        <input type="number" id="openings_count" name="openings_count" value="{{ old('openings_count', $job->openings_count ?: 1) }}" min="1" max="500" class="form-control" required>
        @error('openings_count') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="deadline" class="form-label">Application Deadline</label>
        <input type="date" id="deadline" name="deadline" value="{{ old('deadline', $job->deadline?->format('Y-m-d')) }}" class="form-control">
        @error('deadline') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="status" class="form-label">Listing Status *</label>
        <select id="status" name="status" class="form-control" required>
            @foreach (\App\Models\PlacementJob::STATUSES as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $job->status ?: 'open') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group">
        <label for="sort_order" class="form-label">Sort Order</label>
        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $job->sort_order ?? 0) }}" min="0" class="form-control">
        @error('sort_order') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group" style="justify-content: center;">
        <label class="checkbox-row">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $job->is_featured))>
            <span>Priority / Featured Placement Drive</span>
        </label>
    </div>

    <div class="form-group form-span-2">
        <label for="eligibility" class="form-label">Eligibility Criteria</label>
        <input type="text" id="eligibility" name="eligibility" value="{{ old('eligibility', $job->eligibility) }}" class="form-control" placeholder="e.g., BBA/MBA Tourism or Graduate with hospitality orientation">
        @error('eligibility') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group form-span-2">
        <label for="skills_text" class="form-label">Preferred Skills (comma-separated)</label>
        <input type="text" id="skills_text" name="skills_text" value="{{ old('skills_text', is_array($job->skills) ? implode(', ', $job->skills) : '') }}" class="form-control" placeholder="Itinerary Planning, Guest Care, Reservations, MS Excel">
        @error('skills_text') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group form-span-2">
        <label for="summary" class="form-label">Short Card Summary</label>
        <textarea id="summary" name="summary" class="form-control" rows="2" placeholder="One or two lines shown on the Placements Portal job card...">{{ old('summary', $job->summary) }}</textarea>
        @error('summary') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group form-span-2">
        <label for="description" class="form-label">Full Role Description *</label>
        <textarea id="description" name="description" class="form-control" rows="5" required>{{ old('description', $job->description) }}</textarea>
        @error('description') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="form-group form-span-2">
        <label for="responsibilities" class="form-label">Key Responsibilities (one per line)</label>
        <textarea id="responsibilities" name="responsibilities" class="form-control" rows="4" placeholder="Each line becomes a bullet point on the job detail page...">{{ old('responsibilities', $job->responsibilities) }}</textarea>
        @error('responsibilities') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    @include('admin.partials._seo_fields', ['seoModel' => $job])
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary">Save Placement Job</button>
    <a href="{{ route('admin.placement-jobs.index') }}" class="btn btn-outline">Cancel</a>
</div>
