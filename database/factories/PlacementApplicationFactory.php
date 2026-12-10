<?php

namespace Database\Factories;

use App\Models\PlacementApplication;
use App\Models\PlacementJob;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PlacementApplication>
 */
class PlacementApplicationFactory extends Factory
{
    protected $model = PlacementApplication::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'placement_job_id' => PlacementJob::factory(),
            'user_id' => null,
            'application_code' => 'PLC-2612-'.strtoupper($this->faker->unique()->bothify('??###')),
            'full_name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => '+91 98'.$this->faker->numerify('########'),
            'city' => $this->faker->randomElement(['Shimla', 'Manali', 'Kangra', 'Chandigarh', 'Solan']),
            'qualification' => $this->faker->randomElement(['BBA Tourism & Travel', 'BHM Hospitality', 'MBA Tourism', 'B.Com Graduate']),
            'institution' => $this->faker->randomElement(['HPU Shimla', 'IHM Shimla', 'Chitkara University', 'Central University HP']),
            'graduation_year' => (int) $this->faker->numberBetween(2022, 2026),
            'experience_years' => $this->faker->randomElement(['Fresher', '0-1 Years', '1-2 Years', '2-4 Years']),
            'current_role' => null,
            'skills' => 'Itinerary Design, Customer Service, Reservations, Communication',
            'portfolio_url' => null,
            'linkedin_url' => null,
            'cover_letter' => $this->faker->paragraph(2),
            'resume_path' => 'resumes/sample-resume.pdf',
            'resume_original_name' => 'candidate-resume.pdf',
            'resume_size' => 124500,
            'status' => 'submitted',
            'interview_at' => null,
            'interview_mode' => null,
            'placed_company' => null,
            'placed_package' => null,
            'admin_notes' => null,
        ];
    }
}
