<?php

namespace Database\Factories;

use App\Models\Lead;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'guardian_phone' => fake()->phoneNumber(),
            'education_level' => fake()->randomElement([
                'Elementary',
                'Middle School',
                'High School',
                'University',
                'Graduate',
            ]),
            'age' => fake()->numberBetween(5, 65),
            'notes' => fake()->optional(0.6)->paragraph(),
            'created_by' => User::factory(),
            'updated_by' => null,
        ];
    }

    /**
     * Create an elementary school student profile.
     */
    public function elementary(): static
    {
        return $this->state(fn (array $attributes) => [
            'education_level' => 'Elementary',
            'age' => fake()->numberBetween(5, 11),
        ]);
    }

    /**
     * Create a middle school student profile.
     */
    public function middleSchool(): static
    {
        return $this->state(fn (array $attributes) => [
            'education_level' => 'Middle School',
            'age' => fake()->numberBetween(12, 14),
        ]);
    }

    /**
     * Create a high school student profile.
     */
    public function highSchool(): static
    {
        return $this->state(fn (array $attributes) => [
            'education_level' => 'High School',
            'age' => fake()->numberBetween(15, 18),
        ]);
    }

    /**
     * Create a university student profile.
     */
    public function university(): static
    {
        return $this->state(fn (array $attributes) => [
            'education_level' => 'University',
            'age' => fake()->numberBetween(18, 25),
        ]);
    }

    /**
     * Create a student profile from a lead.
     */
    public function fromLead(Lead $lead): static
    {
        return $this->state(fn (array $attributes) => [
            'course_id' => $lead->interested_course_id,
            'branch_id' => $lead->branch_id,
            'preferred_mode' => $lead->preferred_mode,
            'notes' => $lead->message,
        ]);
    }
}
