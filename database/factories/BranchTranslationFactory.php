<?php

namespace Database\Factories;

use App\Enums\Languages;
use App\Models\Branch;
use App\Models\BranchTranslation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BranchTranslation>
 */
class BranchTranslationFactory extends Factory
{
    protected $model = BranchTranslation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'branch_id' => Branch::factory(),
            'language' => fake()->randomElement([Languages::AR->value, Languages::EN->value]),
            'field_name' => fake()->randomElement(['name', 'address']),
            'field_value' => fake()->sentence(),
        ];
    }

    /**
     * Indicate that this is an Arabic translation.
     */
    public function arabic(): static
    {
        return $this->state(fn (array $attributes) => [
            'language' => Languages::AR->value,
        ]);
    }

    /**
     * Indicate that this is an English translation.
     */
    public function english(): static
    {
        return $this->state(fn (array $attributes) => [
            'language' => Languages::EN->value,
        ]);
    }

    /**
     * Indicate that this is a name field translation.
     */
    public function name(): static
    {
        return $this->state(fn (array $attributes) => [
            'field_name' => 'name',
        ]);
    }

    /**
     * Indicate that this is an address field translation.
     */
    public function address(): static
    {
        return $this->state(fn (array $attributes) => [
            'field_name' => 'address',
        ]);
    }
}
