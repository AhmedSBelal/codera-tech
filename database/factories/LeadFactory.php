<?php

namespace Database\Factories;

use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use App\Models\Branch;
use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Lead>
 */
class LeadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'full_name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'preferred_mode' => $this->faker->randomElement(['Online', 'On-site', 'Hybrid', 'Phone Call']),
            'source' => $this->faker->randomElement(LeadSource::values()),
            'message' => $this->faker->paragraph(3),
            'status' => $this->faker->randomElement(LeadStatus::values()),

            // Foreign Keys - This assumes you have data in the other tables.
            // The seeder will ensure this by running the other seeders first.
            'branch_id' => Branch::inRandomOrder()->first()->id,
            'interested_course_id' => Course::inRandomOrder()->first()->id,
            'assigned_to' => Student::inRandomOrder()->first()->id,

            // Track who created/updated the lead
            'created_by' => User::inRandomOrder()->first()->id,
            'updated_by' => $this->faker->randomElement([null, User::inRandomOrder()->first()->id]),
        ];
    }
}