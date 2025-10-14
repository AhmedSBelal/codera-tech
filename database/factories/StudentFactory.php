<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->optional(0.8)->phoneNumber(), // 80% have phone
            'is_active' => fake()->boolean(90), // 90% chance of being active
            'lead_id' => null, // Will be set when created from a lead
            'created_by' => User::factory(),
            'updated_by' => null,
        ];
    }

    /**
     * Create an active student.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => true,
        ]);
    }

    /**
     * Create an inactive student.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Create a student with a profile.
     */
    public function withProfile(): static
    {
        return $this->afterCreating(function ($student) {
            $student->profile()->create([
                'guardian_phone' => fake()->phoneNumber(),
                'education_level' => fake()->randomElement([
                    'Elementary',
                    'Middle School',
                    'High School',
                    'University',
                    'Graduate'
                ]),
                'age' => fake()->numberBetween(5, 65),
                'notes' => fake()->optional(0.5)->paragraph(),
                'created_by' => $student->created_by,
            ]);
        });
    }

    /**
     * Create a student with branch assignments.
     */
    public function withBranches(int $count = null): static
    {
        return $this->afterCreating(function ($student) use ($count) {
            $branches = \App\Models\Branch::inRandomOrder()
                ->limit($count ?? rand(1, 3))
                ->pluck('id');
            
            $student->branches()->attach($branches);
        });
    }

    /**
     * Create a student from a lead.
     */
    public function fromLead(Lead $lead): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => $lead->full_name,
            'email' => $lead->email,
            'phone' => $lead->phone,
            'lead_id' => $lead->id,
        ]);
    }
}