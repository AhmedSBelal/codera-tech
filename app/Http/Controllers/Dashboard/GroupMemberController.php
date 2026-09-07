<?php

// namespace App\Http\Controllers\Dashboard;

// use App\Enums\GroupMemberStatus;
// use App\Enums\InstallmentStatus;
// use App\Enums\Permission;
// use App\Http\Controllers\Controller;
// use App\Models\Group;
// use App\Models\GroupMember;
// use App\Models\Installment;
// use App\Models\Payment;
// use Illuminate\Http\Request;
// use Illuminate\Routing\Controllers\Middleware;
// use Illuminate\Support\Facades\DB;

// class GroupMemberController extends Controller
// {

//     public static function middleware(): array
//     {
//         return [
//             new Middleware('can:' . Permission::VIEW_GROUP_MEMBERS->value, only: ['index', 'show']),
//             new Middleware('can:' . Permission::CREATE_GROUP_MEMBERS->value, only: ['create', 'store']),
//             new Middleware('can:' . Permission::EDIT_GROUP_MEMBERS->value, only: ['edit', 'update']),
//             new Middleware('can:' . Permission::DELETE_GROUP_MEMBERS->value, only: ['destroy']),
//             new Middleware('can:' . Permission::SUSPEND_GROUP_MEMBERS->value, only: ['toggleStatus']),
//         ];
//     }

//     /**
//      * Display a listing of group members with financial statistics
//      */
//     public function index(Request $request, Group $group)
//     {
//         // ✅ تحميل العلاقات الأساسية للجروب
//         $group->load(['course', 'branch', 'instructor']);

//         // ✅ بناء الاستعلام مع eager loading
//         $query = GroupMember::where('group_id', $group->id)
//             ->with([
//                 'student',
//                 'payments' => fn($q) => $q->latest('payment_date'),
//                 'installments' => fn($q) => $q->orderBy('installment_number'),
//             ])
//             ->withCount(['payments', 'installments']);

//         // ═══════════════════════════════════════════════════
//         // الفلاتر
//         // ═══════════════════════════════════════════════════

//         // فلتر الحالة (active, left, completed, suspended)
//         if ($request->filled('status') && $request->status !== 'all') {
//             $query->where('status', $request->status);
//         }

//         // فلتر طريقة الدفع (full, installments)
//         if ($request->filled('payment_method')) {
//             $query->where('payment_method', $request->payment_method);
//         }

//         // فلتر حالة الدفع (paid, partial, unpaid)
//         if ($request->filled('payment_status')) {
//             switch ($request->payment_status) {
//                 case 'paid':
//                     // الطلاب الذين دفعوا بالكامل
//                     $query->whereRaw('total_cost <= (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.group_member_id = group_members.id)');
//                     break;
//                 case 'partial':
//                     // الطلاب الذين دفعوا جزء
//                     $query->whereRaw('total_cost > (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.group_member_id = group_members.id)')
//                         ->whereRaw('(SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.group_member_id = group_members.id) > 0');
//                     break;
//                 case 'unpaid':
//                     // الطلاب الذين لم يدفعوا شيئاً
//                     $query->whereRaw('(SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.group_member_id = group_members.id) = 0');
//                     break;
//             }
//         }

//         // فلتر المتأخرات
//         if ($request->filled('has_overdue') && $request->has_overdue === '1') {
//             $query->whereExists(function ($subquery) {
//                 $subquery->select(DB::raw(1))
//                     ->from('installments')
//                     ->whereColumn('installments.group_member_id', 'group_members.id')
//                     ->where('installments.status', '!=', 'paid')
//                     ->where('installments.due_date', '<', now());
//             });
//         }

//         // فلتر البحث بالاسم أو الإيميل
//         if ($request->filled('search')) {
//             $search = $request->search;
//             $query->whereHas('student', function ($q) use ($search) {
//                 $q->where('name', 'like', "%{$search}%")
//                     ->orWhere('email', 'like', "%{$search}%")
//                     ->orWhere('phone', 'like', "%{$search}%");
//             });
//         }

//         // الترتيب
//         $sortBy = $request->get('sort_by', 'joined_at');
//         $sortOrder = $request->get('sort_order', 'desc');

//         $allowedSorts = ['joined_at', 'total_cost', 'status', 'student_name'];
//         if (!in_array($sortBy, $allowedSorts)) {
//             $sortBy = 'joined_at';
//         }

//         if ($sortBy === 'student_name') {
//             $query->join('students', 'group_members.student_id', '=', 'students.id')
//                 ->orderBy('students.name', $sortOrder)
//                 ->select('group_members.*');
//         } else {
//             $query->orderBy($sortBy, $sortOrder);
//         }

//         // Pagination
//         $members = $query->paginate($request->get('per_page', 10))
//             ->withQueryString();

//         // ═══════════════════════════════════════════════════
//         // حساب الإحصائيات المالية
//         // ═══════════════════════════════════════════════════
//         $stats = $this->calculateFinancialStats($group);

//         // ═══════════════════════════════════════════════════
//         // إرجاع النتيجة
//         // ═══════════════════════════════════════════════════
//         if ($request->expectsJson() || $request->wantsJson()) {
//             return response()->json([
//                 'success' => true,
//                 'data' => [
//                     'group' => $group,
//                     'members' => $members,
//                     'stats' => $stats,
//                 ],
//                 'message' => __('dashboard.groups.members.members_retrieved_successfully')
//             ]);
//         }

//         return view('dashboard.groups.members.index', compact('group', 'members', 'stats'));
//     }

//     /**
//      * حساب الإحصائيات المالية للجروب
//      */
//     private function calculateFinancialStats(Group $group): array
//     {
//         // إجمالي المتوقع (من الأعضاء النشطين فقط)
//         $totalExpected = GroupMember::where('group_id', $group->id)
//             ->where('status', 'active')
//             ->sum('total_cost');

//         // إجمالي المحصل
//         $totalPaid = Payment::whereHas('groupMember', function ($q) use ($group) {
//             $q->where('group_id', $group->id);
//         })->sum('amount');

//         // المتبقي
//         $totalRemaining = max(0, $totalExpected - $totalPaid);

//         // المبلغ المتأخر
//         $overdueAmount = Installment::whereHas('groupMember', function ($q) use ($group) {
//             $q->where('group_id', $group->id);
//         })
//             ->where('status', '!=', 'paid')
//             ->where('due_date', '<', now())
//             ->sum(DB::raw('due_amount - COALESCE(paid_amount, 0)'));

//         // عدد الأقساط المتأخرة
//         $overdueInstallmentsCount = Installment::whereHas('groupMember', function ($q) use ($group) {
//             $q->where('group_id', $group->id);
//         })
//             ->where('status', '!=', 'paid')
//             ->where('due_date', '<', now())
//             ->count();

//         // إحصائيات إضافية
//         $activeMembersCount = GroupMember::where('group_id', $group->id)
//             ->where('status', 'active')
//             ->count();

//         $fullyPaidCount = GroupMember::where('group_id', $group->id)
//             ->where('status', 'active')
//             ->whereRaw('total_cost <= (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.group_member_id = group_members.id)')
//             ->count();

//         $withBalanceCount = $activeMembersCount - $fullyPaidCount;

//         // نسبة التحصيل
//         $collectionRate = $totalExpected > 0
//             ? round(($totalPaid / $totalExpected) * 100, 1)
//             : 0;

//         return [
//             'total_expected' => (float) $totalExpected,
//             'total_paid' => (float) $totalPaid,
//             'total_remaining' => (float) $totalRemaining,
//             'overdue_amount' => (float) $overdueAmount,
//             'overdue_installments_count' => $overdueInstallmentsCount,
//             'active_members_count' => $activeMembersCount,
//             'fully_paid_count' => $fullyPaidCount,
//             'with_balance_count' => $withBalanceCount,
//             'collection_rate' => $collectionRate,
//         ];
//     }

//     /**
//      * Show the form for creating a new member (enrollment)
//      */
//     public function create(Group $group)
//     {
//         $group->load(['course.deliveryModes', 'discounts', 'course.discounts']);

//         $students = \App\Models\Student::where('is_active', true)
//             ->whereDoesntHave(
//                 'groupMembers',
//                 fn($q) =>
//                 $q->where('group_id', $group->id)->where('status', 'active')
//             )
//             ->orderBy('name')
//             ->get();

//         // dd($group);

//         return view('dashboard.groups.members.create', compact('group', 'students'));
//     }

//     /**
//      * Store a newly created member (enrollment)
//      */
//     public function store(Request $request, Group $group)
//     {
//         $validated = $request->validate([
//             'student_id' => 'required|exists:students,id',
//             'joined_at' => 'required|date',
//             'payment_method' => 'required|in:full,installments',
//             'installments_count' => 'nullable|integer|min:1',
//             'manual_discount_amount' => 'nullable|numeric|min:0',
//             'notes' => 'nullable|string',

//             // ✅ بيانات الدفعة (اختيارية - بس لو موجودة لازم تكون كاملة وصحيحة)
//             'payment' => 'nullable|array',
//             'payment.amount' => 'required_with:payment|numeric|min:0.01',
//             'payment.payment_date' => 'required_with:payment|date',
//             'payment.payment_method' => 'required_with:payment|in:cash,bank_transfer,instapay,card,other',
//             'payment.transaction_id' => 'nullable|string|max:255',
//             'payment.receipt_image' => 'nullable|image|max:4096',
//             'payment.notes' => 'nullable|string',
//         ]);

//         // التحقق من السعة
//         if ($group->activeMembers()->count() >= $group->capacity) {
//             return back()->with('error', __('dashboard.groups.members.group_is_full'));
//         }

//         // التحقق من عدم التكرار
//         $exists = GroupMember::where('group_id', $group->id)
//             ->where('student_id', $validated['student_id'])
//             // ->whereIn('status', ['active', 'suspended'])
//             ->exists();

//         if ($exists) {
//             return back()->with('error', __('dashboard.groups.members.student_already_enrolled'));
//         }

//         // delivery mode بييجي من الجروب مش من الفورم
//         $deliveryMode = $group->course->deliveryModes()
//             ->where('mode', $group->delivery_mode)
//             ->where('is_active', true)
//             ->first();

//         if (!$deliveryMode) {
//             return back()->with('error', __('dashboard.groups.members.delivery_mode_not_available'));
//         }

//         $installmentsCount = $validated['payment_method'] === 'installments'
//             ? ($validated['installments_count'] ?? $deliveryMode->installments_count)
//             : 1;


//         // لو عندك عمود max فعلاً بعد ما تضيفه:
//         // if ($installmentsCount > $deliveryMode->max_installments_count) { ... }

//         try {
//             DB::beginTransaction();

//             $basePrice = $deliveryMode->price;
//             $now = now();

//             $isActive = function ($discount) use ($now) {
//                 if (!$discount->is_active)
//                     return false;
//                 if ($discount->valid_from && $discount->valid_from->gt($now))
//                     return false;
//                 if ($discount->valid_to && $discount->valid_to->lt($now))
//                     return false;
//                 return true;
//             };

//             // كل الخصومات التلقائية تتحسب على السعر الأصلي - زي ما هو مطبق في الـ Blade بالظبط
//             $autoDiscountTotal = 0;

//             foreach ($group->course->discounts->filter($isActive) as $discount) {
//                 $autoDiscountTotal += $discount->type->value === 'percentage'
//                     ? round($basePrice * $discount->value / 100, 2)
//                     : (float) $discount->value;
//             }

//             foreach ($group->discounts->filter($isActive) as $discount) {
//                 $autoDiscountTotal += $discount->type->value === 'percentage'
//                     ? round($basePrice * $discount->value / 100, 2)
//                     : (float) $discount->value;
//             }

//             $autoDiscountTotal = min($autoDiscountTotal, $basePrice);

//             // الخصم اليدوي منفصل تماماً، ومحدود بالباقي بعد الخصم التلقائي
//             $manualDiscount = min(
//                 max(0, $validated['manual_discount_amount'] ?? 0),
//                 $basePrice - $autoDiscountTotal
//             );

//             $totalDiscount = $autoDiscountTotal + $manualDiscount;
//             $totalCost = max(0, $basePrice - $totalDiscount);

//             $member = GroupMember::create([
//                 'group_id' => $group->id,
//                 'student_id' => $validated['student_id'],
//                 'joined_at' => $validated['joined_at'] ?? now(),
//                 'status' => 'active',
//                 'discount_amount' => $manualDiscount, // الخصم اليدوي اللي حصل علية الطالب عند تسجيلة في الجروب
//                 'total_cost' => $totalCost,
//                 'total_paid' => 0,
//                 'payment_method' => $validated['payment_method'],
//                 'notes' => $validated['notes'] ?? null,
//             ]);

//             if ($validated['payment_method'] === 'installments' && $installmentsCount > 1) {
//                 $installmentAmount = round($totalCost / $installmentsCount, 2);
//                 $lastInstallmentAmount = $totalCost - ($installmentAmount * ($installmentsCount - 1));

//                 for ($i = 1; $i <= $installmentsCount; $i++) {
//                     Installment::create([
//                         'group_member_id' => $member->id,
//                         'installment_number' => $i,
//                         'due_amount' => $i === $installmentsCount ? $lastInstallmentAmount : $installmentAmount,
//                         'paid_amount' => 0,
//                         'remaining_amount' => $i === $installmentsCount ? $lastInstallmentAmount : $installmentAmount,
//                         'due_date' => now()->addMonths($i - 1),
//                         'status' => 'pending',
//                     ]);
//                 }
//             } else {
//                 Installment::create([
//                     'group_member_id' => $member->id,
//                     'installment_number' => 1,
//                     'due_amount' => $totalCost,
//                     'paid_amount' => 0,
//                     'remaining_amount' => $totalCost,
//                     'due_date' => now(),
//                     'status' => 'pending',
//                 ]);
//             }

//             // ✅ لو المستخدم فعّل "Record a payment received now" وبعت مبلغ فعلي
//             if (!empty($validated['payment']['amount']) && $validated['payment']['amount'] > 0) {

//                 $paymentAmount = (float) $validated['payment']['amount'];

//                 // متطلبش الدفع يتجاوز الـ total_cost
//                 $paymentAmount = min($paymentAmount, $totalCost);

//                 // رفع صورة الإيصال لو موجودة
//                 $receiptPath = null;
//                 if ($request->hasFile('payment.receipt_image')) {
//                     $receiptPath = $request->file('payment.receipt_image')->store('receipts', 'public');
//                 }

//                 // نجيب الأقساط بالترتيب ونوزع المبلغ عليها (يدعم الحالتين full و installments)
//                 $installments = $member->installments()->orderBy('installment_number')->get();

//                 $remainingToApply = $paymentAmount;
//                 $actuallyApplied = 0;

//                 foreach ($installments as $installment) {
//                     if ($remainingToApply <= 0) {
//                         break;
//                     }

//                     $applyAmount = min($remainingToApply, (float) $installment->remaining_amount);

//                     if ($applyAmount <= 0) {
//                         continue;
//                     }

//                     Payment::create([
//                         'group_member_id' => $member->id,
//                         'installment_id' => $installment->id,
//                         'amount' => $applyAmount,
//                         'payment_date' => $validated['payment']['payment_date'] ?? now(),
//                         'payment_method' => $validated['payment']['payment_method'],
//                         'transaction_id' => $validated['payment']['transaction_id'] ?? null,
//                         'receipt_image' => $receiptPath,
//                         'notes' => $validated['payment']['notes'] ?? null,
//                         'received_by' => auth()->id(),
//                     ]);

//                     $installment->paid_amount = (float) $installment->paid_amount + $applyAmount;
//                     $installment->remaining_amount = (float) $installment->remaining_amount - $applyAmount;

//                     if ($installment->remaining_amount <= 0) {
//                         $installment->remaining_amount = 0;
//                         $installment->status = InstallmentStatus::PAID->value;
//                         $installment->paid_at = now();
//                     } else {
//                         $installment->status = InstallmentStatus::PartiallyPaid->value;
//                     }

//                     $installment->save();

//                     $remainingToApply -= $applyAmount;
//                     $actuallyApplied += $applyAmount;
//                 }

//                 $member->total_paid = $actuallyApplied;
//                 $member->last_payment_at = now();
//                 $member->save();
//             }

//             DB::commit();

//             return redirect()
//                 ->route('dashboard.groups.members.index', $group)
//                 ->with('success', __('dashboard.groups.members.student_enrolled_successfully'));

//         } catch (\Exception $e) {
//             DB::rollBack();

//             return back()
//                 ->withInput()
//                 ->with('error', __('dashboard.groups.members.enrollment_failed') . ': ' . $e->getMessage());
//         }
//     }


//     /**
//      * Display the specified member (enrollment) details.
//      */
//     public function show(Group $group, GroupMember $member)
//     {
//         abort_unless(
//             $member->group_id !== null &&
//             $group->id !== null &&
//             $member->group_id === $group->id,
//             404
//         );

//         $member->load([
//             'student',
//             'installments' => fn($q) => $q->orderBy('installment_number'),
//             'payments' => fn($q) => $q->latest('payment_date'),
//             'attendances.lecture',
//         ]);

//         $group->load([
//             'discounts' => fn($q) => $q->where('is_active', true)->latest(),
//         ]);

//         // كل محاضرات الجروب، مرتبة، عشان نبني منها جدول الحضور
//         $lectures = $group->lectures()->orderBy('lecture_number')->get();

//         // خريطة سريعة: lecture_id => attendance record بتاع الطالب ده
//         $attendanceByLecture = $member->attendances->keyBy('lecture_id');

//         $attendanceStats = [
//             'total' => $lectures->count(),
//             'present' => $member->attendances->where('status', 'present')->count(),
//             'absent' => $member->attendances->where('status', 'absent')->count(),
//             'late' => $member->attendances->where('status', 'late')->count(),
//             'excused' => $member->attendances->where('status', 'excused')->count(),
//         ];

//         $paidAmount = $member->total_paid ?? $member->payments->sum('amount');
//         $remainingAmount = max(0, $member->total_cost - $paidAmount);
//         $paidPercentage = $member->total_cost > 0
//             ? min(100, round(($paidAmount / $member->total_cost) * 100))
//             : 0;

//         return view('dashboard.groups.members.show', compact(
//             'group',
//             'member',
//             'paidAmount',
//             'remainingAmount',
//             'paidPercentage',
//             'lectures',
//             'attendanceByLecture',
//             'attendanceStats'
//         ));
//     }

//     /**
//      * Show the form for editing the specified member.
//      */
//     public function edit(Group $group, GroupMember $member)
//     {
//         abort_unless($member->group_id === $group->id, 404);

//         $member->load(['student', 'installments' => fn($q) => $q->orderBy('installment_number')]);

//         $paidAmount = $member->total_paid ?? $member->payments()->sum('amount');

//         return view('dashboard.groups.members.edit', compact('group', 'member', 'paidAmount'));
//     }

//     /**
//      * Update the specified member.
//      */
//     public function update(Request $request, Group $group, GroupMember $member)
//     {
//         abort_unless($member->group_id === $group->id, 404);

//         $validated = $request->validate([
//             'joined_at' => 'required|date',
//             'status' => 'required|in:active,left,suspended,completed',
//             'notes' => 'nullable|string',
//             'discount_amount' => 'nullable|numeric|min:0',
//         ]);

//         $paidAmount = $member->total_paid ?? $member->payments()->sum('amount');

//         // السعر الأساسي (قبل أي خصم) بنرجع نحسبه من delivery mode الحالي بتاع الجروب
//         $deliveryMode = $group->course->deliveryModes()
//             ->where('mode', $group->delivery_mode)
//             ->first();

//         // fallback احترازي لو الـ delivery mode اتشال أو اتغير بعد التسجيل
//         $basePrice = $deliveryMode->price ?? ($member->total_cost + $member->discount_amount);

//         $newDiscount = $validated['discount_amount'] ?? $member->discount_amount;
//         $newTotalCost = max(0, $basePrice - $newDiscount);

//         if ($newTotalCost < $paidAmount) {
//             return back()->withInput()->with(
//                 'error',
//                 __('dashboard.groups.members.discount_below_paid', ['paid' => number_format($paidAmount, 2)])
//             );
//         }

//         try {
//             DB::beginTransaction();

//             $oldTotalCost = $member->total_cost;

//             $member->update([
//                 'joined_at' => $validated['joined_at'],
//                 'status' => $validated['status'],
//                 'notes' => $validated['notes'] ?? null,
//                 'discount_amount' => $newDiscount,
//                 'total_cost' => $newTotalCost,
//             ]);

//             // لو السعر النهائي اتغير، نعيد توزيع الفرق على الأقساط الغير مدفوعة بس
//             if (bccomp((string) $newTotalCost, (string) $oldTotalCost, 2) !== 0) {
//                 $unpaidInstallments = $member->installments()
//                     ->where('status', '!=', 'paid')
//                     ->orderBy('installment_number')
//                     ->get();

//                 $remainingToDistribute = round($newTotalCost - $paidAmount, 2);

//                 if ($unpaidInstallments->isNotEmpty()) {
//                     $count = $unpaidInstallments->count();
//                     $each = round($remainingToDistribute / $count, 2);

//                     $unpaidInstallments->values()->each(function ($installment, $i) use ($each, $count, $remainingToDistribute) {
//                         $isLast = $i === $count - 1;
//                         $remaining = $isLast
//                             ? round($remainingToDistribute - ($each * ($count - 1)), 2)
//                             : $each;

//                         $installment->update([
//                             'due_amount' => $remaining + $installment->paid_amount,
//                             'remaining_amount' => $remaining,
//                         ]);
//                     });
//                 }
//             }

//             DB::commit();

//             return redirect()
//                 ->route('dashboard.groups.members.show', [$group, $member])
//                 ->with('success', __('dashboard.groups.members.member_updated_successfully'));

//         } catch (\Exception $e) {
//             DB::rollBack();

//             return back()
//                 ->withInput()
//                 ->with('error', __('dashboard.groups.members.update_failed') . ': ' . $e->getMessage());
//         }
//     }

//     /**
//      * Toggle member status (active ↔ inactive)
//      */
//     public function toggleStatus(Group $group, GroupMember $member)
//     {
//         if ($member->group_id !== $group->id) {
//             abort(404);
//         }

//         // ✅ استخدام الـ enum بشكل صحيح
//         if ($member->status === GroupMemberStatus::Active) {
//             $member->update([
//                 'status' => GroupMemberStatus::Suspended,
//                 'left_at' => now(),
//             ]);
//             $message = __('dashboard.groups.members.member_suspended');
//         } else {
//             $member->update([
//                 'status' => GroupMemberStatus::Active,
//                 'left_at' => null,
//             ]);
//             $message = __('dashboard.groups.members.member_activated');
//         }

//         return back()->with('success', $message);
//     }

//     /**
//      * Remove student from group (soft delete)
//      */
//     public function destroy(Group $group, GroupMember $member)
//     {
//         if ($member->group_id !== $group->id) {
//             abort(404);
//         }

//         $member->update([
//             'status' => 'left',
//             'left_at' => now(),
//         ]);

//         return back()->with('success', __('dashboard.groups.members.student_removed'));
//     }
// }



namespace App\Http\Controllers\Dashboard;

use App\Enums\GroupMemberStatus;
use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Installment;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;

class GroupMemberController extends Controller
{
    public function __construct(protected PaymentService $paymentService)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:' . Permission::VIEW_GROUP_MEMBERS->value, only: ['index', 'show']),
            new Middleware('can:' . Permission::CREATE_GROUP_MEMBERS->value, only: ['create', 'store']),
            new Middleware('can:' . Permission::EDIT_GROUP_MEMBERS->value, only: ['edit', 'update']),
            new Middleware('can:' . Permission::DELETE_GROUP_MEMBERS->value, only: ['destroy']),
            new Middleware('can:' . Permission::SUSPEND_GROUP_MEMBERS->value, only: ['toggleStatus']),
        ];
    }

    /**
     * Display a listing of group members with financial statistics
     */
    public function index(Request $request, Group $group)
    {
        $group->load(['course', 'branch', 'instructor']);

        $query = GroupMember::where('group_id', $group->id)
            ->with([
                'student',
                'payments' => fn ($q) => $q->latest('payment_date'),
                'installments' => fn ($q) => $q->orderBy('installment_number'),
            ])
            ->withCount(['payments', 'installments']);

        // ═══════════════════════════════════════════════════
        // الفلاتر
        // ═══════════════════════════════════════════════════

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // ✅ فلتر حالة الدفع - نفس مصدر الحقيقة المستخدم في الإحصائيات
        // (SUM(payments) وليس total_paid) عشان الفلتر والإحصائيات دايمًا
        // متفقين مع بعض.
        if ($request->filled('payment_status')) {
            switch ($request->payment_status) {
                case 'paid':
                    $query->whereRaw('total_cost <= (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.group_member_id = group_members.id)');
                    break;
                case 'partial':
                    $query->whereRaw('total_cost > (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.group_member_id = group_members.id)')
                        ->whereRaw('(SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.group_member_id = group_members.id) > 0');
                    break;
                case 'unpaid':
                    $query->whereRaw('(SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.group_member_id = group_members.id) = 0');
                    break;
            }
        }

        if ($request->filled('has_overdue') && $request->has_overdue === '1') {
            $query->whereExists(function ($subquery) {
                $subquery->select(DB::raw(1))
                    ->from('installments')
                    ->whereColumn('installments.group_member_id', 'group_members.id')
                    ->where('installments.status', '!=', 'paid')
                    ->where('installments.due_date', '<', now());
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $sortBy = $request->get('sort_by', 'joined_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $allowedSorts = ['joined_at', 'total_cost', 'status', 'student_name'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'joined_at';
        }

        if ($sortBy === 'student_name') {
            $query->join('students', 'group_members.student_id', '=', 'students.id')
                ->orderBy('students.name', $sortOrder)
                ->select('group_members.*');
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        $members = $query->paginate($request->get('per_page', 10))
            ->withQueryString();

        $stats = $this->calculateFinancialStats($group);

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'group' => $group,
                    'members' => $members,
                    'stats' => $stats,
                ],
                'message' => __('dashboard.groups.members.members_retrieved_successfully'),
            ]);
        }

        return view('dashboard.groups.members.index', compact('group', 'members', 'stats'));
    }

    /**
     * حساب الإحصائيات المالية للجروب - كل الأرقام هنا مبنية على
     * SUM(payments) مباشرة، مفيش أي اعتماد على total_paid.
     */
    private function calculateFinancialStats(Group $group): array
    {
        $totalExpected = GroupMember::where('group_id', $group->id)
            ->where('status', 'active')
            ->sum('total_cost');

        $totalPaid = Payment::whereHas('groupMember', function ($q) use ($group) {
            $q->where('group_id', $group->id);
        })->sum('amount');

        $totalRemaining = max(0, $totalExpected - $totalPaid);

        $overdueAmount = Installment::whereHas('groupMember', function ($q) use ($group) {
            $q->where('group_id', $group->id);
        })
            ->where('status', '!=', 'paid')
            ->where('due_date', '<', now())
            ->sum(DB::raw('due_amount - COALESCE(paid_amount, 0)'));

        $overdueInstallmentsCount = Installment::whereHas('groupMember', function ($q) use ($group) {
            $q->where('group_id', $group->id);
        })
            ->where('status', '!=', 'paid')
            ->where('due_date', '<', now())
            ->count();

        $activeMembersCount = GroupMember::where('group_id', $group->id)
            ->where('status', 'active')
            ->count();

        $fullyPaidCount = GroupMember::where('group_id', $group->id)
            ->where('status', 'active')
            ->whereRaw('total_cost <= (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.group_member_id = group_members.id)')
            ->count();

        $withBalanceCount = $activeMembersCount - $fullyPaidCount;

        $collectionRate = $totalExpected > 0
            ? round(($totalPaid / $totalExpected) * 100, 1)
            : 0;

        return [
            'total_expected' => (float) $totalExpected,
            'total_paid' => (float) $totalPaid,
            'total_remaining' => (float) $totalRemaining,
            'overdue_amount' => (float) $overdueAmount,
            'overdue_installments_count' => $overdueInstallmentsCount,
            'active_members_count' => $activeMembersCount,
            'fully_paid_count' => $fullyPaidCount,
            'with_balance_count' => $withBalanceCount,
            'collection_rate' => $collectionRate,
        ];
    }

    /**
     * Show the form for creating a new member (enrollment)
     */
    public function create(Group $group)
    {
        $group->load(['course.deliveryModes', 'discounts', 'course.discounts']);

        $students = \App\Models\Student::where('is_active', true)
            ->whereDoesntHave(
                'groupMembers',
                fn ($q) => $q->where('group_id', $group->id)->where('status', 'active')
            )
            ->orderBy('name')
            ->get();

        return view('dashboard.groups.members.create', compact('group', 'students'));
    }

    /**
     * Store a newly created member (enrollment)
     *
     * ✅ الفرق عن النسخة القديمة:
     *   - حساب السعر/الخصم زي ما هو (منطق سليم بالفعل)
     *   - بناء الأقساط بقى عن طريق PaymentService::generateInstallments()
     *     اللي بيعالج حالة الخصم 100% بشكل صحيح
     *   - تسجيل الدفعة الأولى (لو موجودة) بقى عن طريق
     *     PaymentService::recordPayment() بدل تكرار منطق التوزيع هنا
     */
    public function store(Request $request, Group $group)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'joined_at' => 'required|date',
            'payment_method' => 'required|in:full,installments',
            'installments_count' => 'nullable|integer|min:1',
            'manual_discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',

            'payment' => 'nullable|array',
            'payment.amount' => 'required_with:payment|numeric|min:0.01',
            'payment.payment_date' => 'required_with:payment|date',
            'payment.payment_method' => 'required_with:payment|in:cash,bank_transfer,instapay,card,other',
            'payment.transaction_id' => 'nullable|string|max:255',
            'payment.receipt_image' => 'nullable|image|max:4096',
            'payment.notes' => 'nullable|string',
        ]);

        if ($group->activeMembers()->count() >= $group->capacity) {
            return back()->with('error', __('dashboard.groups.members.group_is_full'));
        }

        $exists = GroupMember::where('group_id', $group->id)
            ->where('student_id', $validated['student_id'])
            ->exists();

        if ($exists) {
            return back()->with('error', __('dashboard.groups.members.student_already_enrolled'));
        }

        $deliveryMode = $group->course->deliveryModes()
            ->where('mode', $group->delivery_mode)
            ->where('is_active', true)
            ->first();

        if (!$deliveryMode) {
            return back()->with('error', __('dashboard.groups.members.delivery_mode_not_available'));
        }

        $installmentsCount = $validated['payment_method'] === 'installments'
            ? ($validated['installments_count'] ?? $deliveryMode->installments_count)
            : 1;

        try {
            DB::beginTransaction();

            $basePrice = $deliveryMode->price;
            $now = now();

            $isActive = function ($discount) use ($now) {
                if (!$discount->is_active) {
                    return false;
                }
                if ($discount->valid_from && $discount->valid_from->gt($now)) {
                    return false;
                }
                if ($discount->valid_to && $discount->valid_to->lt($now)) {
                    return false;
                }

                return true;
            };

            $autoDiscountTotal = 0;

            foreach ($group->course->discounts->filter($isActive) as $discount) {
                $autoDiscountTotal += $discount->type->value === 'percentage'
                    ? round($basePrice * $discount->value / 100, 2)
                    : (float) $discount->value;
            }

            foreach ($group->discounts->filter($isActive) as $discount) {
                $autoDiscountTotal += $discount->type->value === 'percentage'
                    ? round($basePrice * $discount->value / 100, 2)
                    : (float) $discount->value;
            }

            $autoDiscountTotal = min($autoDiscountTotal, $basePrice);

            $manualDiscount = min(
                max(0, $validated['manual_discount_amount'] ?? 0),
                $basePrice - $autoDiscountTotal
            );

            $totalDiscount = $autoDiscountTotal + $manualDiscount;
            $totalCost = max(0, $basePrice - $totalDiscount);

            $member = GroupMember::create([
                'group_id' => $group->id,
                'student_id' => $validated['student_id'],
                'joined_at' => $validated['joined_at'] ?? now(),
                'status' => 'active',
                'discount_amount' => $manualDiscount,
                'total_cost' => $totalCost,
                'total_paid' => 0,
                'payment_method' => $validated['payment_method'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // ✅ بناء الأقساط - بيعالج حالة الخصم 100% تلقائيًا
            $this->paymentService->generateInstallments($member, $totalCost, $installmentsCount);

            // ✅ تسجيل الدفعة الأولى (لو المستخدم فعّل "Record a payment
            // received now") عن طريق الـ Service - نفس المسار اللي أي
            // دفعة تانية في السيستم هتعدي منه
            if (!empty($validated['payment']['amount']) && $validated['payment']['amount'] > 0) {
                $receiptPath = null;

                if ($request->hasFile('payment.receipt_image')) {
                    $receiptPath = $request->file('payment.receipt_image')->store('receipts', 'public');
                }

                $paymentAmount = min((float) $validated['payment']['amount'], $totalCost);

                if ($paymentAmount > 0) {
                    $this->paymentService->recordPayment($member, [
                        'amount' => $paymentAmount,
                        'payment_date' => $validated['payment']['payment_date'] ?? now(),
                        'payment_method' => $validated['payment']['payment_method'],
                        'transaction_id' => $validated['payment']['transaction_id'] ?? null,
                        'receipt_image' => $receiptPath,
                        'notes' => $validated['payment']['notes'] ?? null,
                        'received_by' => auth()->id(),
                    ]);
                }
            }

            DB::commit();

            return redirect()
                ->route('dashboard.groups.members.index', $group)
                ->with('success', __('dashboard.groups.members.student_enrolled_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', __('dashboard.groups.members.enrollment_failed') . ': ' . $e->getMessage());
        }
    }

    /**
     * Display the specified member (enrollment) details.
     *
     * ✅ الإصلاح الأهم في الملف ده: paidAmount بقى دايمًا SUM(payments)
     * الفعلي وليس member.total_paid المخزنة. ده اللي كان بيخلي هذه
     * الصفحة تختلف عن index() وتظهر الطالب "معلق" وهو مخلص.
     */
    public function show(Group $group, GroupMember $member)
    {
        abort_unless(
            $member->group_id !== null &&
            $group->id !== null &&
            $member->group_id === $group->id,
            404
        );

        $member->load([
            'student',
            'installments' => fn ($q) => $q->orderBy('installment_number'),
            'payments' => fn ($q) => $q->latest('payment_date'),
            'attendances.lecture',
        ]);

        $group->load([
            'discounts' => fn ($q) => $q->where('is_active', true)->latest(),
        ]);

        $lectures = $group->lectures()->orderBy('lecture_number')->get();

        $attendanceByLecture = $member->attendances->keyBy('lecture_id');

        $attendanceStats = [
            'total' => $lectures->count(),
            'present' => $member->attendances->where('status', 'present')->count(),
            'absent' => $member->attendances->where('status', 'absent')->count(),
            'late' => $member->attendances->where('status', 'late')->count(),
            'excused' => $member->attendances->where('status', 'excused')->count(),
        ];

        // ✅ دايمًا من payments مباشرة - مش من total_paid
        $paidAmount = $member->payments->sum('amount');
        $remainingAmount = max(0, $member->total_cost - $paidAmount);
        $paidPercentage = $member->total_cost > 0
            ? min(100, round(($paidAmount / $member->total_cost) * 100))
            : 100;

        return view('dashboard.groups.members.show', compact(
            'group',
            'member',
            'paidAmount',
            'remainingAmount',
            'paidPercentage',
            'lectures',
            'attendanceByLecture',
            'attendanceStats'
        ));
    }

    /**
     * Show the form for editing the specified member.
     */
    public function edit(Group $group, GroupMember $member)
    {
        abort_unless($member->group_id === $group->id, 404);

        $member->load(['student', 'installments' => fn ($q) => $q->orderBy('installment_number')]);

        // ✅ نفس الإصلاح: من payments مباشرة
        $paidAmount = $member->payments()->sum('amount');

        return view('dashboard.groups.members.edit', compact('group', 'member', 'paidAmount'));
    }

    /**
     * Update the specified member.
     *
     * ✅ بعد ما نعدل السعر/الخصم ونعيد توزيع due_amount على الأقساط
     * المفتوحة، بنستدعي recalculateMember() عشان status/remaining لكل
     * قسط، وtotal_paid على العضو، يرجعوا يتزامنوا مع payments فعليًا -
     * بدل ما نسيبهم بالقيم القديمة.
     */
    public function update(Request $request, Group $group, GroupMember $member)
    {
        abort_unless($member->group_id === $group->id, 404);

        $validated = $request->validate([
            'joined_at' => 'required|date',
            'status' => 'required|in:active,left,suspended,completed',
            'notes' => 'nullable|string',
            'discount_amount' => 'nullable|numeric|min:0',
        ]);

        $paidAmount = $member->payments()->sum('amount');

        $deliveryMode = $group->course->deliveryModes()
            ->where('mode', $group->delivery_mode)
            ->first();

        $basePrice = $deliveryMode->price ?? ($member->total_cost + $member->discount_amount);

        $newDiscount = $validated['discount_amount'] ?? $member->discount_amount;
        $newTotalCost = max(0, $basePrice - $newDiscount);

        if ($newTotalCost < $paidAmount) {
            return back()->withInput()->with(
                'error',
                __('dashboard.groups.members.discount_below_paid', ['paid' => number_format($paidAmount, 2)])
            );
        }

        try {
            DB::beginTransaction();

            $oldTotalCost = $member->total_cost;

            $member->update([
                'joined_at' => $validated['joined_at'],
                'status' => $validated['status'],
                'notes' => $validated['notes'] ?? null,
                'discount_amount' => $newDiscount,
                'total_cost' => $newTotalCost,
            ]);

            if (bccomp((string) $newTotalCost, (string) $oldTotalCost, 2) !== 0) {
                $unpaidInstallments = $member->installments()
                    ->where('status', '!=', 'paid')
                    ->orderBy('installment_number')
                    ->get();

                $remainingToDistribute = round($newTotalCost - $paidAmount, 2);

                if ($unpaidInstallments->isNotEmpty()) {
                    $count = $unpaidInstallments->count();
                    $each = round($remainingToDistribute / $count, 2);

                    $unpaidInstallments->values()->each(function ($installment, $i) use ($each, $count, $remainingToDistribute) {
                        $isLast = $i === $count - 1;
                        $remaining = $isLast
                            ? round($remainingToDistribute - ($each * ($count - 1)), 2)
                            : $each;

                        $installment->update([
                            'due_amount' => $remaining + $installment->paid_amount,
                        ]);
                    });
                }

                // ✅ نعيد الحساب من الصفر عشان remaining_amount وstatus
                // على كل قسط، وtotal_paid على العضو، يبقوا متطابقين مع
                // due_amount الجديد وpayments الفعلية
                $this->paymentService->recalculateMember($member->fresh());
            }

            DB::commit();

            return redirect()
                ->route('dashboard.groups.members.show', [$group, $member])
                ->with('success', __('dashboard.groups.members.member_updated_successfully'));
        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', __('dashboard.groups.members.update_failed') . ': ' . $e->getMessage());
        }
    }

    /**
     * Toggle member status (active ↔ inactive)
     */
    public function toggleStatus(Group $group, GroupMember $member)
    {
        if ($member->group_id !== $group->id) {
            abort(404);
        }

        if ($member->status === GroupMemberStatus::Active) {
            $member->update([
                'status' => GroupMemberStatus::Suspended,
                'left_at' => now(),
            ]);
            $message = __('dashboard.groups.members.member_suspended');
        } else {
            $member->update([
                'status' => GroupMemberStatus::Active,
                'left_at' => null,
            ]);
            $message = __('dashboard.groups.members.member_activated');
        }

        return back()->with('success', $message);
    }

    /**
     * Remove student from group (soft delete)
     */
    public function destroy(Group $group, GroupMember $member)
    {
        if ($member->group_id !== $group->id) {
            abort(404);
        }

        $member->update([
            'status' => 'left',
            'left_at' => now(),
        ]);

        return back()->with('success', __('dashboard.groups.members.student_removed'));
    }
}