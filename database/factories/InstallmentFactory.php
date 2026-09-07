<?php

namespace Database\Factories;

use App\Enums\InstallmentStatus;
use App\Models\GroupMember;
use App\Models\Installment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Installment>
 */
class InstallmentFactory extends Factory
{
    protected $model = Installment::class;

    public function definition(): array
    {
        return [
            'group_member_id' => GroupMember::factory(),
            'installment_number' => $this->faker->numberBetween(1, 5),
            'due_amount' => $this->faker->randomFloat(2, 500, 2000),
            'due_on_lecture_number' => $this->faker->numberBetween(1, 20),
            'status' => InstallmentStatus::PENDING->value,
            'paid_at' => null, // هنحدده في حالة الـ paid
        ];
    }

    /**
     * حالة لتعريف قسط تم دفعه.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => InstallmentStatus::PAID->value,
            'paid_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
        ]);
    }
}
