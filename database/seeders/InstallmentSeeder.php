<?php

namespace Database\Seeders;

use App\Models\GroupMember;
use App\Models\Installment;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder; // <-- 1. استدعاء الـ Sequence

class InstallmentSeeder extends Seeder
{
    public function run(): void
    {
        // هننشئ 10 أعضاء في جروبات (GroupMember) وكل واحد منهم هيكون عليه 3 أقساط
        GroupMember::factory(10)
            ->create(['payment_method' => 'installments'])
            ->each(function ($groupMember) {
                // 2. استخدام الـ Sequence لضمان ترتيب الأقساط
                Installment::factory()
                    ->count(3)
                    ->state(new Sequence(
                        ['installment_number' => 1],
                        ['installment_number' => 2],
                        ['installment_number' => 3],
                    ))
                    ->create([
                        'group_member_id' => $groupMember->id,
                        'due_amount' => $groupMember->total_cost / 3,
                    ]);
            });
    }
}
