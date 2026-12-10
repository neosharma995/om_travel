<?php

namespace Database\Factories;

use App\Models\Cab;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Cab>
 */
class CabFactory extends Factory
{
    protected $model = Cab::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->unique()->randomElement([
            'Toyota Innova Crysta',
            'Mahindra Scorpio-N 4x4',
            'Suzuki Ertiga Mountain',
            'Force Tempo Traveller 12-Seater',
            'Toyota Fortuner Alpine',
            'Swift Dzire Comfort',
        ]).' '.$this->faker->numberBetween(1, 99);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'category' => $this->faker->randomElement(['suv', 'sedan', '4x4', 'tempo_traveller']),
            'transmission' => $this->faker->randomElement(['manual', 'automatic']),
            'fuel_type' => $this->faker->randomElement(['diesel', 'petrol']),
            'seats' => $this->faker->randomElement([4, 6, 7, 12]),
            'luggage_capacity' => $this->faker->numberBetween(3, 8),
            'has_ac' => true,
            'driver_included' => true,
            'price_per_day' => $this->faker->numberBetween(2800, 6800),
            'price_per_km' => $this->faker->numberBetween(15, 28),
            'base_location' => $this->faker->randomElement([
                'Shimla, Himachal Pradesh',
                'Manali, Himachal Pradesh',
                'Chandigarh, India',
                'Dharamshala, Himachal Pradesh',
            ]),
            'features' => ['Seasoned Hill Driver', 'AC & Heater', 'Music & Charging Ports', 'Permit & Toll Guidance'],
            'description' => $this->faker->paragraph(2),
            'image' => '/images/cabs/innova-crysta.jpg',
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
