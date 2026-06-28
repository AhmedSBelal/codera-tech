<?php

namespace App\Http\Controllers\Dashboard;


use App\Models\Group;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\GroupMember;
use App\Models\Installment;
use Illuminate\Http\Request;
use App\Enums\InstallmentStatus;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class ReportController extends Controller
{
    public function memberPaymentStatus(): JsonResponse
    {
        // Members who paid in full
        $paidMembers = GroupMember::where('payment_method', 'installments')
            ->whereDoesntHave('installments', function ($query) {
                $query->where('status', '!=', InstallmentStatus::PAID->value);
            })
            ->with(['group', 'installments' => function ($query) {
                $query->where('status', '!=', InstallmentStatus::PAID->value);
            }])
            ->get();

        // Members with outstanding payments
        $unpaidMembers = GroupMember::where('payment_method', 'installments')
            ->whereHas('installments', function ($query) {
                $query->where('status', '!=', InstallmentStatus::PAID->value);
            })
            ->with(['group', 'installments' => function ($query) {
                $query->where('status', '!=', InstallmentStatus::PAID->value);
            }])
            ->get();

        // Calculate outstanding amounts
        foreach ($unpaidMembers as $member) {
            $member->outstanding_amount = $member->installments
                ->where('status', '!=', InstallmentStatus::PAID->value)
                ->sum('due_amount');
        }

        return response()->json([
            'paid_members' => $paidMembers,
            'unpaid_members' => $unpaidMembers,
        ]);
    }

    public function instructorEarnings($groupId): JsonResponse
    {
        $group = Group::with(['members', 'lectures'])->findOrFail($groupId);
        
        // Total payments received for this group
        $totalPayments = Payment::whereHas('groupMember', function ($query) use ($groupId) {
            $query->where('group_id', $groupId);
        })->sum('amount');

        // Calculate instructor earnings based on payment type
        $instructorEarnings = 0;
        if ($group->instructor_payment_type === 'fixed') {
            $instructorEarnings = $group->instructor_payment_value;
        } elseif ($group->instructor_payment_type === 'percentage') {
            $instructorEarnings = ($totalPayments * $group->instructor_payment_value) / 100;
        }

        return response()->json([
            'group' => $group,
            'total_payments' => $totalPayments,
            'instructor_earnings' => $instructorEarnings,
        ]);
    }

    public function groupProfit($groupId): JsonResponse
    {
        $group = Group::with(['members', 'lectures', 'branch'])->findOrFail($groupId);
        
        // Revenue from this group
        $revenue = Payment::whereHas('groupMember', function ($query) use ($groupId) {
            $query->where('group_id', $groupId);
        })->sum('amount');

        // Instructor expenses
        $instructorExpense = 0;
        if ($group->instructor_payment_type === 'fixed') {
            $instructorExpense = $group->instructor_payment_value;
        } elseif ($group->instructor_payment_type === 'percentage') {
            $instructorExpense = ($revenue * $group->instructor_payment_value) / 100;
        }

        // General expenses for this branch during the course period
        $courseStartDate = $group->start_date;
        $courseEndDate = $group->end_date;
        
        $generalExpenses = Expense::where('branch_id', $group->branch_id)
            ->whereBetween('expense_date', [$courseStartDate, $courseEndDate])
            ->sum('amount');

        // Net profit
        $netProfit = $revenue - ($instructorExpense + $generalExpenses);

        return response()->json([
            'group' => $group,
            'revenue' => $revenue,
            'instructor_expense' => $instructorExpense,
            'general_expenses' => $generalExpenses,
            'net_profit' => $netProfit,
        ]);
    }

    public function branchFinancials($branchId): JsonResponse
    {
        $branch = \App\Models\Branch::findOrFail($branchId);
        
        // Expected collections
        $expectedCollections = GroupMember::whereHas('group', function ($query) use ($branchId) {
            $query->where('branch_id', $branchId);
        })->sum('total_cost');

        // Actual collections
        $actualCollections = Payment::whereHas('groupMember', function ($query) use ($branchId) {
            $query->whereHas('group', function ($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            });
        })->sum('amount');

        // Outstanding debt
        $outstandingDebt = $expectedCollections - $actualCollections;

        // Calculate profit/loss
        $profitLoss = 0;
        $groups = Group::where('branch_id', $branchId)->get();
        
        foreach ($groups as $group) {
            $revenue = Payment::whereHas('groupMember', function ($query) use ($group) {
                $query->where('group_id', $group->id);
            })->sum('amount');

            $instructorExpense = 0;
            if ($group->instructor_payment_type === 'fixed') {
                $instructorExpense = $group->instructor_payment_value;
            } elseif ($group->instructor_payment_type === 'percentage') {
                $instructorExpense = ($revenue * $group->instructor_payment_value) / 100;
            }

            $generalExpenses = Expense::where('branch_id', $branchId)
                ->whereBetween('expense_date', [$group->start_date, $group->end_date])
                ->sum('amount');

            $profitLoss += ($revenue - ($instructorExpense + $generalExpenses));
        }

        return response()->json([
            'branch' => $branch,
            'expected_collections' => $expectedCollections,
            'actual_collections' => $actualCollections,
            'outstanding_debt' => $outstandingDebt,
            'profit_loss' => $profitLoss,
        ]);
    }

    public function monthlyCollectionReport(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $collections = Payment::whereBetween('payment_date', [$startDate, $endDate])
            ->selectRaw('SUM(amount) as total_amount, b.id as branch_id, b.name as branch_name')
            ->join('group_members as gm', 'payments.group_member_id', '=', 'gm.id')
            ->join('groups as g', 'gm.group_id', '=', 'g.id')
            ->join('branches as b', 'g.branch_id', '=', 'b.id')
            ->groupBy('b.id', 'b.name')
            ->get();

        return response()->json([
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'collections' => $collections,
            'total_collections' => $collections->sum('total_amount'),
        ]);
    }
}