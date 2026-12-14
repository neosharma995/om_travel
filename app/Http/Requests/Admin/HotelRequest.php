<?php

namespace App\Http\Requests\Admin;

use App\Models\Hotel;
use App\Support\SeoPayload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HotelRequest extends FormRequest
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
        $hotelId = $this->route('hotel')?->id;

        return [
            'destination_id' => ['nullable', 'exists:destinations,id'],
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('hotels', 'slug')->ignore($hotelId)],
            'property_type' => ['required', Rule::in(array_keys(Hotel::PROPERTY_TYPES))],
            'star_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'location' => ['required', 'string', 'max:140'],
            'room_type' => ['required', 'string', 'max:120'],
            'price_per_night' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'max_guests_per_room' => ['required', 'integer', 'min:1', 'max:20'],
            'amenities_text' => ['nullable', 'string', 'max:2000'],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:10000'],
            'check_in_time' => ['required', 'string', 'max:40'],
            'check_out_time' => ['required', 'string', 'max:40'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'rating' => ['required', 'numeric', 'min:1', 'max:5'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            ...SeoPayload::rules(),
        ];
    }
}
