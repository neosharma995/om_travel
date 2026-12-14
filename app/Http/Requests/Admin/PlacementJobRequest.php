<?php

namespace App\Http\Requests\Admin;

use App\Models\PlacementJob;
use App\Support\SeoPayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PlacementJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $jobId = $this->route('placement_job')?->id;

        return [
            'title' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('placement_jobs', 'slug')->ignore($jobId)],
            'company_name' => ['required', 'string', 'max:140'],
            'department' => ['required', 'string', 'max:100'],
            'job_type' => ['required', 'string', Rule::in(array_keys(PlacementJob::JOB_TYPES))],
            'work_mode' => ['required', 'string', Rule::in(array_keys(PlacementJob::WORK_MODES))],
            'location' => ['required', 'string', 'max:140'],
            'salary_package' => ['nullable', 'string', 'max:100'],
            'experience_level' => ['nullable', 'string', 'max:80'],
            'eligibility' => ['nullable', 'string', 'max:255'],
            'openings_count' => ['required', 'integer', 'min:1', 'max:500'],
            'skills_text' => ['nullable', 'string', 'max:1000'],
            'summary' => ['nullable', 'string', 'max:600'],
            'description' => ['required', 'string', 'max:10000'],
            'responsibilities' => ['nullable', 'string', 'max:5000'],
            'deadline' => ['nullable', 'date'],
            'status' => ['required', 'string', Rule::in(array_keys(PlacementJob::STATUSES))],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            ...SeoPayload::rules(),
        ];
    }
}
