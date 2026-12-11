<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\EnrollmentType;
use App\Enums\GroupMemberStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentMethodType;
use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\Groups\Members\StoreGroupMemberRequest;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Installment;
use App\Models\Payment;
use App\Services\EnrollmentPricingService;
use App\Services\GroupFinancialStatsService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GroupMemberController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService,
        protected EnrollmentPricingService $pricingService,
        protected GroupFinancialStatsService $statsService,
    ) {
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
                'payments' => fn($q) => $q->latest('payment_date'),
                'installments' => fn($q) => $q->orderBy('installment_number'),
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
            if ($request->filled('payment_status')) {
                $query->wherePaymentStatus($request->payment_status);
            }
        }

        if ($request->filled('has_overdue') && $request->has_overdue === '1') {
            $query->whereHas('installments', fn($q) => $q
                ->whereIn('status', \App\Enums\InstallmentStatus::openValues())
                ->where('remaining_amount', '>', 0)
                ->whereDate('due_date', '<', today()));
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

        $stats = $this->statsService->forGroup($group);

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
    // private function calculateFinancialStats(Group $group): array
    // {
    //     $totalExpected = GroupMember::where('group_id', $group->id)
    //         ->where('status', 'active')
    //         ->sum('total_cost');

    //     $totalPaid = Payment::whereHas('groupMember', function ($q) use ($group) {
    //         $q->where('group_id', $group->id);
    //     })->sum('amount');

    //     $totalRemaining = max(0, $totalExpected - $totalPaid);

    //     $overdueAmount = Installment::whereHas('groupMember', function ($q) use ($group) {
    //         $q->where('group_id', $group->id);
    //     })
    //         ->where('status', '!=', 'paid')
    //         ->where('due_date', '<', now())
    //         ->sum(DB::raw('due_amount - COALESCE(paid_amount, 0)'));

    //     $overdueInstallmentsCount = Installment::whereHas('groupMember', function ($q) use ($group) {
    //         $q->where('group_id', $group->id);
    //     })
    //         ->where('status', '!=', 'paid')
    //         ->where('due_date', '<', now())
    //         ->count();

    //     $activeMembersCount = GroupMember::where('group_id', $group->id)
    //         ->where('status', 'active')
    //         ->count();

    //     $fullyPaidCount = GroupMember::where('group_id', $group->id)
    //         ->where('status', 'active')
    //         ->whereRaw('total_cost <= (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.group_member_id = group_members.id)')
    //         ->count();

    //     $withBalanceCount = $activeMembersCount - $fullyPaidCount;

    //     $collectionRate = $totalExpected > 0
    //         ? round(($totalPaid / $totalExpected) * 100, 1)
    //         : 0;

    //     return [
    //         'total_expected' => (float) $totalExpected,
    //         'total_paid' => (float) $totalPaid,
    //         'total_remaining' => (float) $totalRemaining,
    //         'overdue_amount' => (float) $overdueAmount,
    //         'overdue_installments_count' => $overdueInstallmentsCount,
    //         'active_members_count' => $activeMembersCount,
    //         'fully_paid_count' => $fullyPaidCount,
    //         'with_balance_count' => $withBalanceCount,
    //         'collection_rate' => $collectionRate,
    //     ];
    // }

    /**
     * Show the form for creating a new member (enrollment)
     */
    public function create(Group $group)
    {
        $group->load(['course.deliveryModes', 'discounts', 'course.discounts', 'course.translations']);

        $students = \App\Models\Student::where('is_active', true)
            ->whereDoesntHave(
                'groupMembers',
                fn($q) => $q->where('group_id', $group->id)->occupying()
            )
            ->orderBy('name')
            ->get();

        // نفس الـ Service اللي بيستخدمه store() والـ FormRequest
        $pricing = $this->pricingService->calculate($group, \App\Enums\EnrollmentType::Group);

        $deliveryMode = $group->course->deliveryModes
            ->firstWhere('mode', $group->delivery_mode);
        $installmentsDefault = $deliveryMode->installments_count ?? 1;

        $totalLectures = $group->course->lectures_count;
        $maxInstallments = $totalLectures > 0 ? max(1, (int) floor($totalLectures / 5)) : 1;

        return view('dashboard.groups.members.create', compact(
            'group',
            'students',
            'pricing',
            'installmentsDefault',
            'totalLectures',
            'maxInstallments'
        ));
    }


    /**
     * Store a newly created member (enrollment)
     */
    public function store(StoreGroupMemberRequest $storeGroupMemberRequest, Group $group)
    {
        $validated = $storeGroupMemberRequest->validated();
        $type = EnrollmentType::from($validated['enrollment_type'] ?? 'group');

        // ---------- Business Rules ----------
        if ($group->activeMembers()->count() >= $group->capacity) {
            return back()->with('error', __('dashboard.groups.members.group_is_full'));
        }

        // العضويات التاريخية (left/completed/transferred) مش بتمنع إن الطالب يرجع
        $exists = GroupMember::where('group_id', $group->id)
            ->where('student_id', $validated['student_id'])
            ->occupying()
            ->exists();

        if ($exists) {
            return back()->with('error', __('dashboard.groups.members.student_already_enrolled'));
        }

        // deliveryMode مطلوب للجروب العادي بس
        if ($type === EnrollmentType::Group) {
            $deliveryMode = $group->course->deliveryModes()
                ->where('mode', $group->delivery_mode)
                ->where('is_active', true)
                ->first();

            if (!$deliveryMode) {
                return back()->with('error', __('dashboard.groups.members.delivery_mode_not_available'));
            }
        }

        try {
            DB::beginTransaction();

            $pricing = $this->pricingService->calculate(
                $group,
                $type,
                (float) ($validated['manual_discount_amount'] ?? 0),
                isset($validated['private_price']) ? (float) $validated['private_price'] : null,
            );

            $totalCost = $pricing['total_cost'];

            // ---------- إنشاء العضو ----------
            $member = GroupMember::create([
                'group_id' => $group->id,
                'student_id' => $validated['student_id'],
                'joined_at' => $validated['joined_at'] ?? now(),
                'status' => 'active',
                'enrollment_type' => $type,
                'base_price' => $pricing['base_price'],
                'discount_amount' => $pricing['manual_discount'],
                'total_cost' => $totalCost,
                'total_paid' => 0,
                'payment_method' => $validated['installments_count'] == 1
                    ? PaymentMethodType::FULL->value
                    : PaymentMethodType::INSTALLMENTS->value,
                'notes' => $validated['notes'] ?? null,
            ]);

            // ---------- بناء الأقساط ----------
            // الأقساط بتتسجل كـ "مستحقة" فقط، ومش بتتدفع تلقائيًا.
            $this->paymentService->generateInstallmentsFromSchedule(
                $member,
                $totalCost,
                $validated['installments']
            );

            // ---------- إيداع المبلغ في محفظة الطالب (بدون سداد أي قسط) ----------
            $paymentAmount = (float) ($validated['payment']['amount'] ?? 0);

            if ($paymentAmount > 0) {
                // رفع الإيصال لو موجود
                $receiptPath = null;
                if ($storeGroupMemberRequest->hasFile('payment.receipt_image')) {
                    $receiptPath = $storeGroupMemberRequest
                        ->file('payment.receipt_image')
                        ->store('receipts', 'public');
                }

                $student = $member->student;

                // إنشاء الحساب تلقائيًا لو مش موجود
                $account = $student->account()->firstOrCreate([], ['balance' => 0]);

                $account->credit($paymentAmount, [
                    'type' => \App\Enums\TransactionType::Deposit->value,
                    'direction' => \App\Enums\TransactionDirection::Credit->value,
                    'payment_method' => $validated['payment']['payment_method'],
                    'reference_number' => $validated['payment']['transaction_id'] ?? null,
                    'receipt_image' => $receiptPath,
                    'notes' => 'إيداع عند التسجيل في الجروب',
                    'created_by' => auth()->id(),
                ]);
            }

            DB::commit();

            return redirect()
                ->route('dashboard.groups.members.index', $group)
                ->with('success', __('dashboard.groups.members.student_enrolled_successfully'));

        } catch (\Exception $e) {
            DB::rollBack();

            // تسجيل الخطأ في الـ Log مع تفاصيل كاملة تساعد المطورين في التتبع
            Log::error('فشل تسجيل الطالب في الجروب', [
                'group_id' => $group->id,
                'student_id' => $validated['student_id'] ?? null,
                'error_message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
                'payload' => $validated,
            ]);

            // إرجاع رسالة خطأ عامة للمستخدم بدون تفاصيل تقنية
            return back()
                ->withInput()
                ->with('error', __('dashboard.groups.members.enrollment_failed'));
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
            'installments' => fn($q) => $q->orderBy('installment_number'),
            'payments' => fn($q) => $q->latest('payment_date'),
            'attendances.lecture',
            'transferOut.toGroup',
            'transferIn.fromGroup',
        ]);

        $group->load([
            'discounts' => fn($q) => $q->where('is_active', true)->latest(),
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
        // من غير المعكوس، وعلى التكلفة الفعلية (بعد طرح اللي اتنقل)
        $paidAmount = $member->paid_amount;
        $remainingAmount = $member->remaining_amount;
        $paidPercentage = $member->effective_cost > 0
            ? min(100, round(($paidAmount / $member->effective_cost) * 100))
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

        $member->load(['student', 'installments' => fn($q) => $q->orderBy('installment_number')]);

        // ✅ نفس الإصلاح: من payments مباشرة
        $paidAmount = $member->paid_amount;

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

        if ($member->isTransferred()) {
            return back()->with('error', __('dashboard.groups.members.transfer.errors.member_transferred'));
        }

        // ⚠️ التسعير مقفول مؤقتاً: مفيش discount_amount ولا base_price هنا.
        // validate() بيرجّع الحقول المعرّفة بس، فأي قيمة مالية تتبعت تتجاهل.
        $validated = $request->validate([
            'joined_at' => 'required|date',
            'status' => 'required|in:active,left,suspended,completed',
            'notes' => 'nullable|string',
        ]);

        try {
            $ended = in_array($validated['status'], ['left', 'completed'], true);

            $member->update([
                'joined_at' => $validated['joined_at'],
                'status' => $validated['status'],
                'left_at' => $ended ? ($member->left_at ?? now()) : null,
                'notes' => $validated['notes'] ?? null,
            ]);

            return redirect()
                ->route('dashboard.groups.members.show', [$group, $member])
                ->with('success', __('dashboard.groups.members.member_updated_successfully'));
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', __('dashboard.groups.members.update_failed'));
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
            $member->update(['status' => GroupMemberStatus::Suspended, 'left_at' => now()]);
            $message = __('dashboard.groups.members.member_suspended');
        } elseif ($member->status === GroupMemberStatus::Suspended) {
            $member->update(['status' => GroupMemberStatus::Active, 'left_at' => null]);
            $message = __('dashboard.groups.members.member_activated');
        } else {
            return back()->with('error', __('dashboard.groups.members.transfer.errors.member_transferred'));
        }

        return back()->with('success', $message);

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

        if (!$member->isTransferable()) {
            return back()->with('error', __('dashboard.groups.members.transfer.errors.member_transferred'));
        }

        $member->update([
            'status' => 'left',
            'left_at' => now(),
        ]);

        return back()->with('success', __('dashboard.groups.members.student_removed'));
    }
}
