<?php

namespace Database\Factories;

use App\Enums\PartnerType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Partner>
 */
class PartnerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'type' => $this->faker->randomElement(PartnerType::values()),
            'notes' => $this->faker->paragraph(2),
            'is_active' => $this->faker->boolean(80), // 80% chance of being true

            // Social Media URLs (making them nullable)
            'facebook_url' => $this->faker->optional(0.6)->url(), // 60% chance to have a value
            'instagram_url' => $this->faker->optional(0.6)->url(),
            'linkedin_url' => $this->faker->optional(0.5)->url(),
            'tiktok_url' => $this->faker->optional(0.4)->url(),
            'website_url' => $this->faker->optional(0.7)->url(),

            // Foreign keys to users
            // This assumes you have users in your database.
            // The seeder will ensure this by running the UserSeeder first.
            'created_by' => User::inRandomOrder()->first()->id,
            'updated_by' => $this->faker->randomElement([null, User::inRandomOrder()->first()->id]),
        ];
    }
}
