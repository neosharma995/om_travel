<?php

namespace App\Http\Requests\Admin;

use App\Models\PlacementApplication;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePlacementApplicationRequest extends FormRequest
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
        return [
            'status' => ['required', 'string', Rule::in(array_keys(PlacementApplication::STATUSES))],
            'interview_at' => ['nullable', 'date'],
            'interview_mode' => ['nullable', 'string', 'max:100'],
            'placed_company' => ['nullable', 'string', 'max:140'],
            'placed_package' => ['nullable', 'string', 'max:100'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
