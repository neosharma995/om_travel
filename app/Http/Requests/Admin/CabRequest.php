<?php

namespace App\Http\Requests\Admin;

use App\Models\Cab;
use App\Support\SeoPayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CabRequest extends FormRequest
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
        $cabId = $this->route('cab')?->id;

        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:170', Rule::unique('cabs', 'slug')->ignore($cabId)],
            'category' => ['required', Rule::in(array_keys(Cab::CATEGORIES))],
            'transmission' => ['required', Rule::in(array_keys(Cab::TRANSMISSIONS))],
            'fuel_type' => ['required', Rule::in(array_keys(Cab::FUEL_TYPES))],
            'seats' => ['required', 'integer', 'min:1', 'max:45'],
            'luggage_capacity' => ['required', 'integer', 'min:0', 'max:45'],
            'has_ac' => ['nullable', 'boolean'],
            'driver_included' => ['nullable', 'boolean'],
            'price_per_day' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'price_per_km' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'base_location' => ['required', 'string', 'max:140'],
            'features_text' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            ...SeoPayload::rules(),
        ];
    }
}
