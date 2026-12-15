<div class="pl-form-grid">
    @if ($showJobSelect ?? true)
        <div class="pl-field-group pl-span-2">
            <label for="placement_job_id" class="pl-label">Select Placement Opening (Optional)</label>
            <select id="placement_job_id" name="placement_job_id" class="pl-select">
                <option value="">General Talent Pool — Consider me for suitable upcoming drives</option>
                @foreach ($openJobs as $openJob)
                    <option value="{{ $openJob->id }}" @selected((int) old('placement_job_id', $selectedJob?->id) === $openJob->id)>
                        {{ $openJob->title }} — {{ $openJob->company_name }} ({{ $openJob->location }})
                    </option>
                @endforeach
            </select>
            @error('placement_job_id') <span class="pl-error">{{ $message }}</span> @enderror
        </div>
    @endif

    <div class="pl-field-group pl-m-full">
        <label for="full_name" class="pl-label">Full Name *</label>
        <input type="text" id="full_name" name="full_name" value="{{ old('full_name', auth()->user()?->name) }}" class="pl-input" placeholder="Enter your full name" required>
        @error('full_name') <span class="pl-error">{{ $message }}</span> @enderror
    </div>

    <div class="pl-field-group pl-m-full">
        <label for="email" class="pl-label">Email Address *</label>
        <input type="email" id="email" name="email" value="{{ old('email', auth()->user()?->email) }}" class="pl-input" placeholder="you@example.com" required>
        @error('email') <span class="pl-error">{{ $message }}</span> @enderror
    </div>

    <div class="pl-field-group">
        <label for="phone" class="pl-label">Phone / WhatsApp *</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="pl-input" placeholder="+91 98765 43210" required>
        @error('phone') <span class="pl-error">{{ $message }}</span> @enderror
    </div>

    <div class="pl-field-group">
        <label for="city" class="pl-label">Current City</label>
        <input type="text" id="city" name="city" value="{{ old('city') }}" class="pl-input" placeholder="e.g., Shimla, Chandigarh">
        @error('city') <span class="pl-error">{{ $message }}</span> @enderror
    </div>

    <div class="pl-field-group pl-m-full">
        <label for="qualification" class="pl-label">Highest Qualification *</label>
        <input type="text" id="qualification" name="qualification" value="{{ old('qualification') }}" class="pl-input" placeholder="e.g., MBA Tourism / BHM / Graduate" required>
        @error('qualification') <span class="pl-error">{{ $message }}</span> @enderror
    </div>

    <div class="pl-field-group pl-m-full">
        <label for="institution" class="pl-label">College / University</label>
        <input type="text" id="institution" name="institution" value="{{ old('institution') }}" class="pl-input" placeholder="e.g., HPU Shimla / IHM Kufri">
        @error('institution') <span class="pl-error">{{ $message }}</span> @enderror
    </div>

    <div class="pl-field-group">
        <label for="graduation_year" class="pl-label">Passing Year</label>
        <input type="number" id="graduation_year" name="graduation_year" value="{{ old('graduation_year') }}" min="1980" max="2035" class="pl-input" placeholder="e.g., 2026">
        @error('graduation_year') <span class="pl-error">{{ $message }}</span> @enderror
    </div>

    <div class="pl-field-group">
        <label for="experience_years" class="pl-label">Work Experience</label>
        <select id="experience_years" name="experience_years" class="pl-select">
            @foreach (['Fresher', '0-1 Years', '1-2 Years', '2-4 Years', '4+ Years'] as $exp)
                <option value="{{ $exp }}" @selected(old('experience_years', 'Fresher') === $exp)>{{ $exp }}</option>
            @endforeach
        </select>
        @error('experience_years') <span class="pl-error">{{ $message }}</span> @enderror
    </div>

    <div class="pl-field-group pl-m-full">
        <label for="current_role" class="pl-label">Current Role (if working)</label>
        <input type="text" id="current_role" name="current_role" value="{{ old('current_role') }}" class="pl-input" placeholder="e.g., Travel Executive (Optional)">
        @error('current_role') <span class="pl-error">{{ $message }}</span> @enderror
    </div>

    <div class="pl-field-group pl-m-full">
        <label for="linkedin_url" class="pl-label">LinkedIn Profile URL</label>
        <input type="url" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url') }}" class="pl-input" placeholder="https://linkedin.com/in/your-profile">
        @error('linkedin_url') <span class="pl-error">{{ $message }}</span> @enderror
    </div>

    <div class="pl-field-group pl-span-2">
        <label for="skills" class="pl-label">Key Skills</label>
        <input type="text" id="skills" name="skills" value="{{ old('skills') }}" class="pl-input" placeholder="e.g., Itinerary Design, Customer Care, Reservations, Hindi/English Fluency">
        @error('skills') <span class="pl-error">{{ $message }}</span> @enderror
    </div>

    <div class="pl-field-group pl-span-2">
        <label for="resume" class="pl-label">Upload Resume (PDF, DOC, DOCX — Max 5 MB) *</label>
        <div class="pl-upload-box">
            <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required data-resume-input="resumeUploadMeta">
            <div id="resumeUploadMeta" class="pl-upload-meta">Accepted formats: PDF, DOC, DOCX up to 5 MB.</div>
        </div>
        @error('resume') <span class="pl-error">{{ $message }}</span> @enderror
    </div>

    <div class="pl-field-group pl-span-2">
        <label for="cover_letter" class="pl-label">Brief Note / Career Objective</label>
        <textarea id="cover_letter" name="cover_letter" class="pl-textarea" placeholder="Tell our placement coordinator about your preferred location, availability, or internship background...">{{ old('cover_letter') }}</textarea>
        @error('cover_letter') <span class="pl-error">{{ $message }}</span> @enderror
    </div>
</div>
