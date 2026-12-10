<?php

namespace App\Http\Requests;

use App\Models\CabBooking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreCabBookingRequest extends FormRequest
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
        $maxSeats = max(1, (int) ($this->route('cab')?->seats ?? 40));

        return [
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:160'],
            'customer_phone' => ['required', 'string', 'max:40'],
            'trip_type' => ['required', Rule::in(array_keys(CabBooking::TRIP_TYPES))],
            'pickup_location' => ['required', 'string', 'max:180'],
            'dropoff_location' => ['required', 'string', 'max:180'],
            'pickup_date' => ['required', 'date', 'after_or_equal:today'],
            'return_date' => ['nullable', 'date', 'after_or_equal:pickup_date'],
            'pickup_time' => ['nullable', 'string', 'max:20'],
            'passengers' => ['required', 'integer', 'min:1', 'max:'.$maxSeats],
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
                $tripType = (string) $this->input('trip_type');
                $pickup = mb_strtolower(trim((string) $this->input('pickup_location')));
                $dropoff = mb_strtolower(trim((string) $this->input('dropoff_location')));

                if (in_array($tripType, ['one_way', 'airport_transfer'], true)
                    && $pickup !== ''
                    && $dropoff !== ''
                    && $pickup === $dropoff) {
                    $validator->errors()->add(
                        'dropoff_location',
                        'Dropoff location must differ from pickup location for a one-way or airport transfer.'
                    );
                }
            },
        ];
    }
}
