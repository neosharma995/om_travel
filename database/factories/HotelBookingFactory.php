<?php

namespace Database\Factories;

use App\Models\Hotel;
use App\Models\HotelBooking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HotelBooking>
 */
class HotelBookingFactory extends Factory
{
    protected $model = HotelBooking::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'hotel_id' => Hotel::factory(),
            'user_id' => null,
            'booking_code' => 'HTL-2612-'.strtoupper($this->faker->unique()->bothify('??###')),
            'customer_name' => $this->faker->name(),
            'customer_email' => $this->faker->unique()->safeEmail(),
            'customer_phone' => '+91 98'.$this->faker->numerify('########'),
            'check_in_date' => now()->addDays(10)->toDateString(),
            'check_out_date' => now()->addDays(13)->toDateString(),
            'nights_count' => 3,
            'rooms_count' => 1,
            'guests_count' => 2,
            'meal_plan' => 'breakfast_included',
            'total_price' => 14400.00,
            'special_requests' => null,
            'status' => 'pending',
            'room_allocation' => null,
            'admin_notes' => null,
        ];
    }
}
