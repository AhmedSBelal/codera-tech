<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\DiscountType;
use App\Models\Course;
use App\Models\CourseDiscount;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourseDiscount>
 */
class CourseDiscountFactory extends Factory
{
    protected $model = CourseDiscount::class;

    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'type' => $this->faker->randomElement(DiscountType::values()),
            'value' => $this->faker->randomFloat(2, 5, 30),
            'reason' => $this->faker->optional()->sentence(),
            'valid_from' => null,
            'valid_to' => null,
            'is_active' => true,
            'created_by' => null,
            'updated_by' => null,
        ];
    }

    public function percentage(string $value = '20.00'): self
    {
        return $this->state([
            'type' => DiscountType::Percentage->value,
            'value' => $value,
        ]);
    }

    public function fixed(string $value = '500.00'): self
    {
        return $this->state([
            'type' => DiscountType::Fixed->value,
            'value' => $value,
        ]);
    }

    public function expired(): self
    {
        return $this->state([
            'valid_from' => now()->subMonths(3),
            'valid_to' => now()->subMonth(),
        ]);
    }

    public function inactive(): self
    {
        return $this->state(['is_active' => false]);
    }
}
