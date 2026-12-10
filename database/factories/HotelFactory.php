<?php

namespace Database\Factories;

use App\Models\Destination;
use App\Models\Hotel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Hotel>
 */
class HotelFactory extends Factory
{
    protected $model = Hotel::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->unique()->randomElement([
            'Pinecrest Cedar Chalets',
            'Deodar Ridge Heritage Inn',
            'Spiti Starlight Eco Retreat',
            'Dhauladhar Mist Boutique Resort',
            'Kullu Riverfront Cottages',
            'Shimla Crown Regency Stay',
        ]).' '.$this->faker->numberBetween(1, 99);

        return [
            'destination_id' => Destination::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'property_type' => $this->faker->randomElement(['resort', 'boutique_hotel', 'heritage_stay', 'mountain_camp']),
            'star_rating' => $this->faker->numberBetween(3, 5),
            'location' => $this->faker->randomElement([
                'Old Manali, Himachal Pradesh',
                'Mashobra, Shimla',
                'McLeodganj, Dharamshala',
                'Kaza, Spiti Valley',
            ]),
            'room_type' => 'Deluxe Valley-View Suite',
            'price_per_night' => $this->faker->numberBetween(3200, 9500),
            'max_guests_per_room' => 3,
            'amenities' => ['Valley View Balcony', 'Room Heating', 'High-Speed Wi-Fi', 'In-House Himachali Dining'],
            'summary' => $this->faker->sentence(16),
            'description' => $this->faker->paragraphs(3, true),
            'check_in_time' => '1:00 PM',
            'check_out_time' => '11:00 AM',
            'image' => '/images/hotels/deodar-resort-manali.jpg',
            'rating' => 4.8,
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
