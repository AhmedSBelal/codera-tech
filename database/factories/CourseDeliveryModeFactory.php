<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\DeliveryMode;
use App\Enums\DiscountType;
use App\Models\Course;
use App\Models\CourseDeliveryMode;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourseDeliveryMode>
 */
class CourseDeliveryModeFactory extends Factory
{
    protected $model = CourseDeliveryMode::class;

    public function definition(): array
    {
        return [
            'course_id' => Course::factory(),
            'mode' => $this->faker->randomElement(DeliveryMode::values()),
            'price' => $this->faker->randomFloat(2, 1000, 10000),
            'installments_count' => $this->faker->numberBetween(1, 10),
            'default_discount_type' => null,
            'default_discount_value' => null,
            'is_active' => true,
            'created_by' => null,
            'updated_by' => null,
        ];
    }

    public function online(): self
    {
        return $this->state(['mode' => DeliveryMode::Online->value]);
    }

    public function offline(): self
    {
        return $this->state(['mode' => DeliveryMode::Offline->value]);
    }

    public function hybrid(): self
    {
        return $this->state(['mode' => DeliveryMode::Hybrid->value]);
    }

    public function withDefaultDiscount(DiscountType $type, string $value): self
    {
        return $this->state([
            'default_discount_type' => $type->value,
            'default_discount_value' => $value,
        ]);
    }

    public function inactive(): self
    {
        return $this->state(['is_active' => false]);
    }
}
