<?php

namespace Database\Factories;

use App\Enums\ExpenseCategory;
use App\Models\Branch;
use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Expense>
 */
class ExpenseFactory extends Factory
{
    protected $model = Expense::class;

    public function definition(): array
    {
        return [
            'branch_id' => Branch::inRandomOrder()->first()->id,
            'description' => $this->faker->sentence(4),
            'amount' => $this->faker->randomFloat(2, 100, 5000),
            'expense_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'category' => $this->faker->randomElement(ExpenseCategory::cases())->value,
            'created_by' => User::factory(),
        ];
    }
}
