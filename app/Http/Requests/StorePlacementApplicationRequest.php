<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePlacementApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'placement_job_id' => ['nullable', 'integer', 'exists:placement_jobs,id'],
            'full_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:120'],
            'qualification' => ['required', 'string', 'max:140'],
            'institution' => ['nullable', 'string', 'max:160'],
            'graduation_year' => ['nullable', 'integer', 'min:1980', 'max:2035'],
            'experience_years' => ['nullable', 'string', 'max:60'],
            'current_role' => ['nullable', 'string', 'max:120'],
            'skills' => ['nullable', 'string', 'max:500'],
            'portfolio_url' => ['nullable', 'url', 'max:300'],
            'linkedin_url' => ['nullable', 'url', 'max:300'],
            'cover_letter' => ['nullable', 'string', 'max:3000'],
            'resume' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'resume.required' => 'Please upload your resume in PDF, DOC, or DOCX format.',
            'resume.mimes' => 'Resume must be a PDF, DOC, or DOCX document.',
            'resume.max' => 'Resume file size must not exceed 5 MB.',
        ];
    }
}
