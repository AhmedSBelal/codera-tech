<?php

namespace Database\Factories;

use App\Models\GroupMember;
use App\Models\Payment;
use App\Models\User;
use App\Enums\PaymentGateway;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        // هنا بنختار عشوائي هل الدفع مرتبط بقسط ولا لا (لحالة الدفع الكامل)
        $hasInstallment = $this->faker->boolean(70); // 70% فرصة يكون مرتبط بقسط

        return [
            'group_member_id' => GroupMember::factory(),
            'installment_id' => $hasInstallment ? null : null, // هنربطه في الـ Seeder
            'amount' => $this->faker->randomFloat(2, 500, 5000),
            'payment_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'payment_method' => $this->faker->randomElement(PaymentGateway::cases())->value,
            'transaction_id' => $this->faker->optional()->uuid(),
            'notes' => $this->faker->optional()->sentence(),
            'received_by' => User::factory(),
        ];
    }
}