<?php

namespace Database\Factories;

use App\Models\Cab;
use App\Models\CabBooking;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CabBooking>
 */
class CabBookingFactory extends Factory
{
    protected $model = CabBooking::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'cab_id' => Cab::factory(),
            'user_id' => null,
            'booking_code' => 'CAB-2612-'.strtoupper($this->faker->unique()->bothify('??###')),
            'customer_name' => $this->faker->name(),
            'customer_email' => $this->faker->unique()->safeEmail(),
            'customer_phone' => '+91 98'.$this->faker->numerify('########'),
            'trip_type' => 'round_trip',
            'pickup_location' => 'Chandigarh Airport',
            'dropoff_location' => 'Shimla Mall Road',
            'pickup_date' => now()->addDays(7)->toDateString(),
            'return_date' => now()->addDays(9)->toDateString(),
            'pickup_time' => '09:00 AM',
            'passengers' => 3,
            'days_count' => 3,
            'total_price' => 11400.00,
            'special_requests' => null,
            'status' => 'pending',
            'assigned_driver_name' => null,
            'assigned_driver_phone' => null,
            'vehicle_number' => null,
            'admin_notes' => null,
        ];
    }
}
