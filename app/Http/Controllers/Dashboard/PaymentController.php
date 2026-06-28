<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Payment;
use App\Models\GroupMember;
use App\Models\Installment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class PaymentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $payments = Payment::with(['groupMember', 'groupMember.group', 'installment', 'receivedByUser'])
            ->when($request->date_from, function ($query, $dateFrom) {
                return $query->whereDate('payment_date', '>=', $dateFrom);
            })
            ->when($request->date_to, function ($query, $dateTo) {
                return $query->whereDate('payment_date', '<=', $dateTo);
            })
            ->when($request->group_id, function ($query, $groupId) {
                return $query->whereHas('groupMember', function ($q) use ($groupId) {
                    $q->where('group_id', $groupId);
                });
            })
            ->when($request->branch_id, function ($query, $branchId) {
                return $query->whereHas('groupMember.group', function ($q) use ($branchId) {
                    $q->where('branch_id', $branchId);
                });
            })
            ->orderBy('payment_date', 'desc')
            ->paginate(10);
            
        return response()->json($payments);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'group_member_id' => 'required|exists:group_members,id',
            'installment_id' => 'nullable|exists:installments,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'transaction_id' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $payment = Payment::create([
            'group_member_id' => $request->group_member_id,
            'installment_id' => $request->installment_id,
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'notes' => $request->notes,
            'received_by' => auth()->id(),
        ]);

        // Update installment status if linked
        if ($request->installment_id) {
            $installment = Installment::find($request->installment_id);
            $installment->update([
                'status' => \App\Enums\InstallmentStatus::PAID->value,
                'paid_at' => now(),
            ]);
        }

        return response()->json($payment, 201);
    }

    public function show(Payment $payment): JsonResponse
    {
        $payment->load(['groupMember', 'groupMember.group', 'installment', 'receivedByUser']);
        return response()->json($payment);
    }

    public function update(Request $request, Payment $payment): JsonResponse
    {
        $request->validate([
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'transaction_id' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $payment->update($request->all());
        return response()->json($payment);
    }

    public function destroy(Payment $payment): JsonResponse
    {
        // Update installment status if linked
        if ($payment->installment_id) {
            $installment = Installment::find($payment->installment_id);
            $installment->update([
                'status' => \App\Enums\InstallmentStatus::PENDING->value,
                'paid_at' => null,
            ]);
        }

        $payment->delete();
        return response()->json(['message' => 'Payment deleted successfully']);
    }
}