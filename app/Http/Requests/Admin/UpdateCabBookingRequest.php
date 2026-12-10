<?php

namespace App\Http\Requests\Admin;

use App\Models\CabBooking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCabBookingRequest extends FormRequest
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
            'status' => ['required', Rule::in(array_keys(CabBooking::STATUSES))],
            'assigned_driver_name' => ['nullable', 'string', 'max:120'],
            'assigned_driver_phone' => ['nullable', 'string', 'max:40'],
            'vehicle_number' => ['nullable', 'string', 'max:40'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
