<?php

namespace Database\Factories;

use App\Models\PlacementJob;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PlacementJob>
 */
class PlacementJobFactory extends Factory
{
    protected $model = PlacementJob::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->unique()->randomElement([
            'Holiday Operations Executive',
            'Himalayan Tour Coordinator',
            'Guest Relations Specialist',
            'Hospitality Front Office Associate',
            'Travel Sales Consultant',
            'Destination Digital Marketer',
            'Aviation Ticketing Officer',
            'Adventure Trek Lead Assistant',
        ]).' '.$this->faker->numberBetween(1, 99);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'company_name' => $this->faker->randomElement([
                'OmTravel Holidays',
                'Pinecrest Resorts Himachal',
                'Himalayan Heli Tours',
                'Dhauladhar Heritage Stays',
                'Shimla Skyline Hospitality',
            ]),
            'department' => $this->faker->randomElement([
                'Travel Operations',
                'Hospitality & Resorts',
                'Sales & Advisory',
                'Aviation & Helitours',
                'Digital Marketing',
            ]),
            'job_type' => $this->faker->randomElement(['full-time', 'internship', 'part-time']),
            'work_mode' => $this->faker->randomElement(['on-site', 'hybrid', 'remote']),
            'location' => $this->faker->randomElement([
                'Shimla, Himachal Pradesh',
                'Manali, Himachal Pradesh',
                'Dharamshala, Himachal Pradesh',
                'Chandigarh, India',
            ]),
            'salary_package' => '₹3.2 LPA – ₹5.0 LPA',
            'experience_level' => '0–2 Years / Freshers Welcome',
            'eligibility' => 'Graduate / Diploma in Tourism, Hospitality or Business',
            'openings_count' => $this->faker->numberBetween(1, 5),
            'skills' => ['Communication', 'Itinerary Planning', 'Customer Care', 'MS Excel'],
            'summary' => $this->faker->sentence(18),
            'description' => $this->faker->paragraphs(3, true),
            'responsibilities' => "Coordinate daily guest itineraries and hotel confirmations\nMaintain accurate booking documentation and vendor follow-ups\nSupport seasonal Himalayan travel operations and client communication",
            'deadline' => now()->addDays(30)->toDateString(),
            'status' => 'open',
            'is_featured' => false,
            'sort_order' => 0,
        ];
    }
}
