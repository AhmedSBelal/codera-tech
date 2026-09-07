<?php

namespace Database\Factories;

use App\Enums\PaymentMethodType;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GroupMember>
 */
class GroupMemberFactory extends Factory
{
    protected $model = GroupMember::class;

    public function definition(): array
    {
        $totalCost = $this->faker->randomFloat(2, 1500, 5000);

        return [
            'group_id' => Group::factory()->withTranslations(),
            'student_id' => Student::factory(),
            'joined_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'status' => 'active', // افترض أن الحالة 'active'
            'total_cost' => $totalCost,
            'payment_method' => $this->faker->randomElement(PaymentMethodType::cases())->value,
            'discount_amount' => $this->faker->boolean(30) ? $this->faker->randomFloat(2, 0, $totalCost * 0.2) : 0,
        ];
    }
}
