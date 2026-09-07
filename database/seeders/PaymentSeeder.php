<?php

namespace Database\Seeders;

use App\Enums\InstallmentStatus;
use App\Models\GroupMember;
use App\Models\Installment;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. إنشاء دفعات كاملة (full payment)
        GroupMember::factory(5)
            ->create(['payment_method' => 'full'])
            ->each(function ($groupMember) {
                Payment::factory()->create([
                    'group_member_id' => $groupMember->id,
                    'amount' => $groupMember->total_cost,
                    'installment_id' => null,
                ]);
            });

        // 2. إنشاء دفعات للأقساط
        $pendingInstallments = Installment::where('status', InstallmentStatus::PENDING->value)->get();

        if ($pendingInstallments->isNotEmpty()) {
            $countToPay = (int) ($pendingInstallments->count() * 0.6);
            $installmentsToPay = $pendingInstallments->random($countToPay);

            foreach ($installmentsToPay as $installment) {
                // ننشئ دفعة للقسط ونمرر له الـ ID مباشرة
                Payment::factory()->create([
                    'group_member_id' => $installment->group_member_id,
                    'amount' => $installment->due_amount,
                    'installment_id' => $installment->id, // <-- الحل هنا
                ]);

                // نحدث حالة القسط بس (مفيش حاجة للـ associate())
                $installment->status = InstallmentStatus::PAID->value;
                $installment->paid_at = now(); // ممكن نستخدم now() أو تاريخ الدفعة اللي اتعملت
                $installment->save();
            }
        }
    }
}
