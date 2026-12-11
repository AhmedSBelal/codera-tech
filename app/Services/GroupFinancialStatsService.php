<?php

namespace App\Services;

use App\Enums\GroupMemberStatus;
use App\Enums\InstallmentStatus;
use App\Models\Group;
use App\Models\GroupMember;
use Illuminate\Support\Facades\DB;

/**
 * الإحصائيات المالية للجروب — مصدر واحد بدل calculateFinancialStats()
 * المكررة في GroupController و GroupMemberController.
 *
 * الفرق عن القديم:
 *  - الدفعات المعكوسة مستبعدة (القديم كان بيعدّها).
 *  - المتوقع والمحصل بيتحسبوا على نفس مجموعة الأعضاء (القديم كان بيحسب
 *    المتوقع من active بس والمحصل من الكل، فالنسبة ممكن تعدّي 100%).
 *  - العضوية المنقولة بتساهم بالجزء اللي اتدفع فيها بس (total_cost − transferred_out).
 *  - المتأخر بيتحسب من remaining_amount فمفيش عدّ مزدوج للأقساط المنقولة.
 *
 * مجموعة الأعضاء: active + suspended + completed + transferred.
 * الأعضاء left مستبعدين زي ما كانوا مستبعدين من المتوقع قبل كده.
 */
class GroupFinancialStatsService
{
    public function forGroup(Group $group): array
    {
        $statuses = GroupMemberStatus::financialValues();

        $totalExpected = (float) GroupMember::where('group_id', $group->id)
            ->whereIn('status', $statuses)
            ->sum(DB::raw('total_cost - transferred_out_amount'));

        $totalPaid = (float) DB::table('payments')
            ->join('group_members as gm', 'gm.id', '=', 'payments.group_member_id')
            ->where('gm.group_id', $group->id)
            ->whereIn('gm.status', $statuses)
            ->where('payments.status', '!=', 'reversed')
            ->sum('payments.amount');

        $overdue = DB::table('installments')
            ->join('group_members as gm', 'gm.id', '=', 'installments.group_member_id')
            ->where('gm.group_id', $group->id)
            ->whereIn('gm.status', $statuses)
            ->whereIn('installments.status', InstallmentStatus::openValues())
            ->where('installments.remaining_amount', '>', 0)
            ->whereDate('installments.due_date', '<', today())
            ->selectRaw('COUNT(*) AS cnt, COALESCE(SUM(installments.remaining_amount), 0) AS amount')
            ->first();

        $activeMembersCount = GroupMember::where('group_id', $group->id)
            ->where('status', GroupMemberStatus::Active->value)
            ->count();

        $fullyPaidCount = GroupMember::where('group_id', $group->id)
            ->where('status', GroupMemberStatus::Active->value)
            ->wherePaymentStatus('paid')
            ->count();

        return [
            'total_expected' => round($totalExpected, 2),
            'total_paid' => round($totalPaid, 2),
            'total_remaining' => round(max(0, $totalExpected - $totalPaid), 2),
            'overdue_amount' => round((float) $overdue->amount, 2),
            'overdue_installments_count' => (int) $overdue->cnt,
            'active_members_count' => $activeMembersCount,
            'fully_paid_count' => $fullyPaidCount,
            'with_balance_count' => $activeMembersCount - $fullyPaidCount,
            'collection_rate' => $totalExpected > 0 ? round(($totalPaid / $totalExpected) * 100, 1) : 0,
        ];
    }
}