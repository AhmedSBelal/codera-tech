<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\GroupMember;
use App\Models\Installment;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(protected PaymentService $paymentService) {}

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

    /**
     * ✅ الفرق عن النسخة القديمة: بدل ما ننشئ Payment ونحدث القسط
     * المرتبط بيها فقط (ويعتبره Paid بالكامل حتى لو الدفعة أقل من
     * قيمته)، بنعدي على PaymentService::recordPayment() اللي بيوزع
     * المبلغ صح على الأقساط المفتوحة، وبيحدث الـ GroupMember كمان.
     *
     * ده هو بالظبط اللي كان بيسبب "دفعت من الأقساط ومش ظاهر في الجروب":
     * الكود القديم هنا ما كانش بيلمس group_members.total_paid خالص.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'installment_id' => 'required|exists:installments,id', // إجباري في المنطق الجديد
            'amount'         => 'required|numeric|min:0.01',
            'payment_date'   => 'required|date',
            'notes'          => 'nullable|string',
        ]);

        $installment = Installment::with('groupMember.student.account')->findOrFail($request->installment_id);

        try {
            // نستخدم المنطق الجديد الموحد
            $payment = $this->paymentService->payInstallmentFromWallet($installment, (float) $request->amount, [
                'payment_date' => $request->payment_date,
                'notes'        => $request->notes,
            ]);

            return response()->json([
                'success' => true,
                'payment' => $payment,
                'message' => 'تم سداد القسط من المحفظة بنجاح',
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function show(Payment $payment): JsonResponse
    {
        $payment->load(['groupMember', 'groupMember.group', 'installment', 'receivedByUser']);

        return response()->json($payment);
    }

    /**
     * ✅ تعديل دفعة موجودة يقتصر على الحقول الوصفية (تاريخ/طريقة الدفع/
     * ملاحظات/رقم العملية). تعديل المبلغ مش مسموح بيه من هنا عمدًا -
     * لأن تغيير مبلغ دفعة في مكانها بيكسر الـ Audit Trail ويسيب
     * installment/member في حالة غير متسقة. لو المبلغ غلط، استخدم
     * destroy() (اللي بيعكس التأثير بالكامل) وسجل دفعة جديدة صح.
     */
    public function update(Request $request, Payment $payment): JsonResponse
    {
        $request->validate([
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'transaction_id' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $payment->update($request->only([
            'payment_date', 'payment_method', 'transaction_id', 'notes',
        ]));

        return response()->json($payment);
    }

    /**
     * ✅ بدل ما نحذف الدفعة ونحدث القسط المرتبط بيها فقط (زي القديم)،
     * بنعدي على reversePayment() اللي بيعيد حساب القسط والعضو بالكامل
     * من الصفر بناءً على باقي الدفعات الموجودة فعليًا.
     */
    public function destroy(Payment $payment): JsonResponse
    {
        $this->paymentService->reversePayment($payment);

        return response()->json(['message' => 'Payment reversed successfully']);
    }
}
