<?php

namespace App\Http\Requests;

use App\Models\HotelBooking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreHotelBookingRequest extends FormRequest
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
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:160'],
            'customer_phone' => ['required', 'string', 'max:40'],
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'rooms_count' => ['required', 'integer', 'min:1', 'max:20'],
            'guests_count' => ['required', 'integer', 'min:1', 'max:60'],
            'meal_plan' => ['required', Rule::in(array_keys(HotelBooking::MEAL_PLANS))],
            'special_requests' => ['nullable', 'string', 'max:1500'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $hotel = $this->route('hotel');
                $maxPerRoom = max(1, (int) ($hotel?->max_guests_per_room ?? 3));
                $rooms = (int) $this->input('rooms_count', 1);
                $guests = (int) $this->input('guests_count', 1);

                if ($guests > ($rooms * $maxPerRoom)) {
                    $minRooms = (int) ceil($guests / $maxPerRoom);
                    $validator->errors()->add(
                        'rooms_count',
                        "Maximum {$maxPerRoom} guests fit per room. Please select at least {$minRooms} room(s) for {$guests} guests."
                    );
                }

                if ($rooms > $guests) {
                    $validator->errors()->add(
                        'rooms_count',
                        'Number of rooms cannot exceed total number of guests.'
                    );
                }
            },
        ];
    }
}
