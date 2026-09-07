<?php

namespace Database\Seeders;

use App\Models\Expense;
use Illuminate\Database\Seeder;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        // إنشاء 50 مصروف عشوائي لفروع مختلفة
        Expense::factory(50)->create();
    }
}
