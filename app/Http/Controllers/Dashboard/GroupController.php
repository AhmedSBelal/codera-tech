<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupDiscount;
use App\Models\GroupMember;
use App\Models\Installment;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        abort_unless(auth()->user()->can(\App\Enums\Permission::VIEW_GROUPS->value), 403);

        $query = Group::with(['course', 'branch.translations', 'instructor']);

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by delivery mode
        if ($request->has('delivery_mode') && $request->delivery_mode !== 'all') {
            $query->where('delivery_mode', $request->delivery_mode);
        }

        // Filter by course
        if ($request->has('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        // Filter by branch
        if ($request->has('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        // Filter by instructor
        if ($request->has('instructor_id')) {
            $query->where('assigned_instructor_id', $request->instructor_id);
        }

        // Filter by date range
        if ($request->has('start_date_from')) {
            $query->where('start_date', '>=', $request->start_date_from);
        }

        if ($request->has('start_date_to')) {
            $query->where('start_date', '<=', $request->start_date_to);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhereHas('course', function ($courseQuery) use ($search) {
                        $courseQuery->whereHas('translations', function ($translationQuery) use ($search) {
                            $translationQuery->where('field_name', 'title')
                                ->where('field_value', 'like', "%{$search}%");
                        });
                    });
            });
        }

        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;
        $groups = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', $perPage));

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $groups,
                'message' => __('dashboard.groups.controller.group.groups_retrieved_successfully')
            ]);
        }

        return view('dashboard.groups.index', compact('groups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = \App\Models\Course::all();
        $branches = \App\Models\Branch::all();
        // $instructors = \App\Models\User::where('role', 'instructor')->get();
        $instructors = \App\Models\User::whereHas('roles', function ($query) {
            $query->where('name', 'instructor');
        })->get();

        return view('dashboard.groups.create', compact('courses', 'branches', 'instructors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'branch_id' => 'required|exists:branches,id',
            'code' => 'required|string|max:255|unique:groups,code',
            'delivery_mode' => ['required', Rule::in(['online', 'offline', 'hybrid'])],
            'capacity' => 'required|integer|min:1|max:1000',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => ['required', Rule::in(['planned', 'active', 'completed', 'cancelled', 'postponed'])],
            'assigned_instructor_id' => 'nullable|exists:users,id',
            'translations' => 'required|array|min:1',
            'translations.*.language' => ['required', 'string', Rule::in(['ar', 'en'])],
            'translations.*.notes' => 'nullable|string|max:1000',
            'translations.*.description' => 'nullable|string',

            // ✅ قواعد التحقق للخصومات
            'discounts' => 'nullable|array',
            'discounts.*.type' => ['required_with:discounts', 'string', Rule::in(['percentage', 'fixed'])],
            'discounts.*.value' => ['required_with:discounts', 'numeric', 'min:0'],
            'discounts.*.reason' => ['nullable', 'string', 'max:255'],
            'discounts.*.valid_from' => 'nullable|date',
            'discounts.*.valid_to' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) use ($request) {
                    // استخراج الفهرس من اسم الحقل (مثلاً: discounts.0.valid_to)
                    if (preg_match('/discounts\.(\d+)\.valid_to/', $attribute, $matches)) {
                        $index = $matches[1];
                        $validFrom = $request->input("discounts.{$index}.valid_from");
                        
                        if ($validFrom) {
                            $from = \Carbon\Carbon::parse($validFrom);
                            $to = \Carbon\Carbon::parse($value);
                            
                            if ($to->lessThanOrEqualTo($from)) {
                                $fail(__('dashboard.groups.validation.valid_to_must_be_after_valid_from'));
                            } elseif ($to->lessThan($from->copy()->addMinutes(5))) {
                                $fail(__('dashboard.groups.validation.valid_to_must_be_at_least_5_minutes'));
                            }
                        }
                    }
                }
            ],
            'discounts.*.is_active' => ['nullable', 'boolean'],
        ]);

        try {
            DB::beginTransaction();

            $group = Group::create([
                'course_id' => $validated['course_id'],
                'branch_id' => $validated['branch_id'],
                'code' => $validated['code'],
                'delivery_mode' => $validated['delivery_mode'],
                'capacity' => $validated['capacity'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'status' => $validated['status'],
                'assigned_instructor_id' => $validated['assigned_instructor_id'],
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            // Save translations
            foreach ($validated['translations'] as $translation) {
                if (isset($translation['notes'])) {
                    $group->setTranslation('notes', $translation['notes'], $translation['language']);
                }
                if (isset($translation['description'])) {
                    $group->setTranslation('description', $translation['description'], $translation['language']);
                }
            }

            // ✅ حفظ الخصومات
            if (!empty($validated['discounts'])) {
                foreach ($validated['discounts'] as $discount) {
                    $group->discounts()->create([
                        'type' => $discount['type'],
                        'value' => $discount['value'],
                        'reason' => $discount['reason'] ?? null,
                        'valid_from' => $discount['valid_from'] ?? null,
                        'valid_to' => $discount['valid_to'] ?? null,
                        'is_active' => filter_var($discount['is_active'] ?? true, FILTER_VALIDATE_BOOLEAN),
                        'created_by' => Auth::id(),
                        'updated_by' => Auth::id(),
                    ]);
                }
            }

            $group->save();
            DB::commit();

            $response = [
                'success' => true,
                'data' => $group,
                'message' => __('dashboard.groups.controller.group_created_successfully')
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()->route('dashboard.groups.show', $group->id)->with('success', $response['message']);

        } catch (\Exception $e) {
            DB::rollBack();
            $response = [
                'success' => false,
                'message' => __('dashboard.groups.controller.group_creation_failed'),
                'error' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()->back()->withInput()->with('error', $response['message']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $group = Group::with([
            'course',
            'branch',
            'instructor',
            'schedules',
            'activeMembers.student',
            'translations',
            'discounts'
        ])->findOrFail($id);

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $group,
                'message' => __('dashboard.groups.controller.group_retrieved_successfully')
            ]);
        }

        return view('dashboard.groups.show', compact('group'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $group = Group::with(['translations'])->findOrFail($id);
        $courses = \App\Models\Course::all();
        $branches = \App\Models\Branch::all();
        // $instructors = \App\Models\User::where('role', 'instructor')->get();
        $instructors = \App\Models\User::whereHas('roles', function ($query) {
            $query->where('name', 'instructor');
        })->get();

        return view('dashboard.groups.edit', compact('group', 'courses', 'branches', 'instructors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $group = Group::findOrFail($id);

        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'branch_id' => 'required|exists:branches,id',
            'code' => ['required', 'string', 'max:255', Rule::unique('groups', 'code')->ignore($group->id)],
            'delivery_mode' => ['required', Rule::in(['online', 'offline', 'hybrid'])],
            'capacity' => 'required|integer|min:1|max:1000',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => ['required', Rule::in(['planned', 'active', 'completed', 'cancelled', 'postponed'])],
            'assigned_instructor_id' => 'nullable|exists:users,id',
            'translations' => 'required|array|min:1',
            'translations.*.language' => ['required', 'string', Rule::in(['ar', 'en'])],
            'translations.*.notes' => 'nullable|string|max:1000',
            'translations.*.description' => 'nullable|string',

            // ✅ قواعد التحقق للخصومات (مع دعم الـ ID للتحديث)
            'discounts' => 'nullable|array',
            'discounts.*.id' => ['nullable', 'integer', 'exists:group_discounts,id'],
            'discounts.*.type' => ['required_with:discounts', 'string', Rule::in(['percentage', 'fixed'])],
            'discounts.*.value' => ['required_with:discounts', 'numeric', 'min:0'],
            'discounts.*.reason' => ['nullable', 'string', 'max:255'],
            'discounts.*.valid_from' => 'nullable|date',
            'discounts.*.valid_to' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) use ($request) {
                    // استخراج الفهرس من اسم الحقل (مثلاً: discounts.0.valid_to)
                    if (preg_match('/discounts\.(\d+)\.valid_to/', $attribute, $matches)) {
                        $index = $matches[1];
                        $validFrom = $request->input("discounts.{$index}.valid_from");
                        
                        if ($validFrom) {
                            $from = \Carbon\Carbon::parse($validFrom);
                            $to = \Carbon\Carbon::parse($value);
                            
                            if ($to->lessThanOrEqualTo($from)) {
                                $fail(__('dashboard.groups.validation.valid_to_must_be_after_valid_from'));
                            } elseif ($to->lessThan($from->copy()->addMinutes(5))) {
                                $fail(__('dashboard.groups.validation.valid_to_must_be_at_least_5_minutes'));
                            }
                        }
                    }
                }
            ],
            'discounts.*.is_active' => ['nullable', 'boolean'],
        ]);

        try {
            DB::beginTransaction();

            $group->update([
                'course_id' => $validated['course_id'],
                'branch_id' => $validated['branch_id'],
                'code' => $validated['code'],
                'delivery_mode' => $validated['delivery_mode'],
                'capacity' => $validated['capacity'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'status' => $validated['status'],
                'assigned_instructor_id' => $validated['assigned_instructor_id'],
                'updated_by' => Auth::id(),
            ]);

            // Update translations
            foreach ($validated['translations'] as $translation) {
                if (isset($translation['notes'])) {
                    $group->setTranslation('notes', $translation['notes'], $translation['language']);
                }
                if (isset($translation['description'])) {
                    $group->setTranslation('description', $translation['description'], $translation['language']);
                }
            }

            // ✅ تحديث الخصومات (إضافة، تعديل، وحذف ما تم إزالته من النموذج)
            if ($request->has('discounts')) {
                $incomingDiscountIds = [];

                if (!empty($validated['discounts'])) {
                    foreach ($validated['discounts'] as $discount) {
                        $discountData = [
                            'type' => $discount['type'],
                            'value' => $discount['value'],
                            'reason' => $discount['reason'] ?? null,
                            'valid_from' => $discount['valid_from'] ?? null,
                            'valid_to' => $discount['valid_to'] ?? null,
                            'is_active' => filter_var($discount['is_active'] ?? true, FILTER_VALIDATE_BOOLEAN),
                            'updated_by' => Auth::id(),
                        ];

                        if (!empty($discount['id'])) {
                            // تحديث خصم موجود
                            $groupDiscount = GroupDiscount::where('id', $discount['id'])->where('group_id', $group->id)->first();
                            if ($groupDiscount) {
                                $groupDiscount->update($discountData);
                                $incomingDiscountIds[] = $groupDiscount->id;
                            }
                        } else {
                            // إضافة خصم جديد
                            $discountData['group_id'] = $group->id;
                            $discountData['created_by'] = Auth::id();
                            $newDiscount = GroupDiscount::create($discountData);
                            $incomingDiscountIds[] = $newDiscount->id;
                        }
                    }
                }

                // حذف الخصومات التي قام المستخدم بإزالتها من النموذج
                if (empty($incomingDiscountIds)) {
                    $group->discounts()->delete();
                } else {
                    $group->discounts()->whereNotIn('id', $incomingDiscountIds)->delete();
                }
            }

            $group->save();
            DB::commit();

            $response = [
                'success' => true,
                'data' => $group,
                'message' => __('dashboard.groups.controller.group_updated_successfully')
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()->route('dashboard.groups.show', $group->id)->with('success', $response['message']);

        } catch (\Exception $e) {
            DB::rollBack();
            $response = [
                'success' => false,
                'message' => __('dashboard.groups.controller.group_update_failed'),
                'error' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()->back()->withInput()->with('error', $response['message']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $group = Group::findOrFail($id);

        try {
            $group->delete();

            $response = [
                'success' => true,
                'message' => __('dashboard.groups.controller.group_deleted_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.groups.index')
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('dashboard.groups.controller.group_deletion_failed'),
                'error' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()
                ->back()
                ->with('error', $response['message']);
        }
    }

    public function members(Request $request, Group $group)
    {
        // ✅ تحميل العلاقات الأساسية للجروب
        $group->load(['course', 'branch', 'instructor']);

        // ✅ بناء الاستعلام مع eager loading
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

        // فلتر الحالة (active, left, completed, suspended)
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // فلتر طريقة الدفع (full, installments)
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // فلتر حالة الدفع (paid, partial, unpaid)
        if ($request->filled('payment_status')) {
            switch ($request->payment_status) {
                case 'paid':
                    // الطلاب الذين دفعوا بالكامل
                    $query->whereRaw('total_cost <= (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.group_member_id = group_members.id)');
                    break;
                case 'partial':
                    // الطلاب الذين دفعوا جزء
                    $query->whereRaw('total_cost > (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.group_member_id = group_members.id)')
                        ->whereRaw('(SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.group_member_id = group_members.id) > 0');
                    break;
                case 'unpaid':
                    // الطلاب الذين لم يدفعوا شيئاً
                    $query->whereRaw('(SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.group_member_id = group_members.id) = 0');
                    break;
            }
        }

        // فلتر المتأخرات
        if ($request->filled('has_overdue') && $request->has_overdue === '1') {
            $query->whereExists(function ($subquery) {
                $subquery->select(DB::raw(1))
                    ->from('installments')
                    ->whereColumn('installments.group_member_id', 'group_members.id')
                    ->where('installments.status', '!=', 'paid')
                    ->where('installments.due_date', '<', now());
            });
        }

        // فلتر البحث بالاسم أو الإيميل
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // الترتيب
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

        // Pagination
        $members = $query->paginate($request->get('per_page', 20))
            ->withQueryString();

        // ═══════════════════════════════════════════════════
        // حساب الإحصائيات المالية
        // ═══════════════════════════════════════════════════
        $stats = $this->calculateFinancialStats($group);

        // ═══════════════════════════════════════════════════
        // إرجاع النتيجة
        // ═══════════════════════════════════════════════════
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'group' => $group,
                    'members' => $members,
                    'stats' => $stats,
                ],
                'message' => __('dashboard.groups.members.members_retrieved_successfully')
            ]);
        }

        return view('dashboard.groups.members', compact('group', 'members', 'stats'));
    }

    /**
     * حساب الإحصائيات المالية للجروب
     */
    private function calculateFinancialStats(Group $group): array
    {
        // إجمالي المتوقع (من الأعضاء النشطين فقط)
        $totalExpected = GroupMember::where('group_id', $group->id)
            ->where('status', 'active')
            ->sum('total_cost');

        // إجمالي المحصل
        $totalPaid = Payment::whereHas('groupMember', function ($q) use ($group) {
            $q->where('group_id', $group->id);
        })->sum('amount');

        // المتبقي
        $totalRemaining = max(0, $totalExpected - $totalPaid);

        // المبلغ المتأخر
        $overdueAmount = Installment::whereHas('groupMember', function ($q) use ($group) {
            $q->where('group_id', $group->id);
        })
            ->where('status', '!=', 'paid')
            ->where('due_date', '<', now())
            ->sum(DB::raw('due_amount - COALESCE(paid_amount, 0)'));

        // عدد الأقساط المتأخرة
        $overdueInstallmentsCount = Installment::whereHas('groupMember', function ($q) use ($group) {
            $q->where('group_id', $group->id);
        })
            ->where('status', '!=', 'paid')
            ->where('due_date', '<', now())
            ->count();

        // إحصائيات إضافية
        $activeMembersCount = GroupMember::where('group_id', $group->id)
            ->where('status', 'active')
            ->count();

        $fullyPaidCount = GroupMember::where('group_id', $group->id)
            ->where('status', 'active')
            ->whereRaw('total_cost <= (SELECT COALESCE(SUM(amount), 0) FROM payments WHERE payments.group_member_id = group_members.id)')
            ->count();

        $withBalanceCount = $activeMembersCount - $fullyPaidCount;

        // نسبة التحصيل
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
     * Display group schedules.
     */
    public function schedules(Request $request, string $id)
    {
        $group = Group::findOrFail($id);

        $schedules = $group->schedules()->orderBy('day_of_week')->orderBy('start_time')->get();

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $schedules,
                'message' => __('dashboard.groups.controller.group_schedules_retrieved_successfully')
            ]);
        }

        return view('dashboard.groups.schedules', compact('group', 'schedules'));
    }

    /**
     * Enroll a student in the group.
     */
    public function enrollStudent(Request $request, string $id)
    {
        $group = Group::findOrFail($id);

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'status' => ['nullable', Rule::in(['active', 'suspended'])],
        ]);

        try {
            $member = $group->enrollStudent(
                $validated['student_id'],
                $validated['status'] ?? GroupMember::STATUS_ACTIVE
            );

            $response = [
                'success' => true,
                'data' => $member,
                'message' => __('dashboard.groups.controller.student_enrolled_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->back()
                ->with('success', $response['message']);

        } catch (\Exception $e) {

            Log::error($e->getMessage());

            $response = [
                'success' => false,
                'message' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 400);
            }

            return redirect()
                ->back()
                ->with('error', $response['message']);
        }
    }

    /**
     * Remove a student from the group.
     */
    public function removeStudent(Request $request, string $id, string $studentId)
    {
        $group = Group::findOrFail($id);

        try {
            $success = $group->removeStudent($studentId);

            if (!$success) {
                throw new \Exception(__('dashboard.groups.controller.student_not_found_in_group'));
            }

            $response = [
                'success' => true,
                'message' => __('dashboard.groups.controller.student_removed_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->back()
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 400);
            }

            return redirect()
                ->back()
                ->with('error', $response['message']);
        }
    }

    /**
     * Toggle group status.
     */
    public function toggleStatus(Request $request, string $id)
    {
        $group = Group::findOrFail($id);

        try {
            $newStatus = $group->status === Group::STATUS_ACTIVE
                ? Group::STATUS_PLANNED
                : Group::STATUS_ACTIVE;

            $group->update([
                'status' => $newStatus,
                'updated_by' => Auth::id(),
            ]);

            $response = [
                'success' => true,
                'data' => $group,
                'message' => __('dashboard.groups.controller.group_status_updated_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->back()
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('dashboard.groups.controller.group_status_update_failed'),
                'error' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()
                ->back()
                ->with('error', $response['message']);
        }
    }

    /**
     * Get next schedule for the group.
     */
    public function getNextSchedule(Request $request, string $id)
    {
        $group = Group::findOrFail($id);

        $nextSchedule = $group->getNextSchedule();

        if (!$nextSchedule) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.groups.controller.no_upcoming_schedule')
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $nextSchedule,
            'message' => __('dashboard.groups.controller.next_schedule_retrieved_successfully')
        ]);
    }

    /**
     * Display trashed groups.
     */
    public function trashed(Request $request)
    {
        $groups = Group::onlyTrashed()
            ->with(['course', 'branch', 'instructor'])
            ->paginate($request->get('per_page', 15));

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $groups,
                'message' => __('dashboard.groups.controller.trashed_groups_retrieved_successfully')
            ]);
        }

        return view('dashboard.groups.trashed', compact('groups'));
    }

    /**
     * Restore a trashed group.
     */
    public function restore(Request $request, string $id)
    {
        $group = Group::onlyTrashed()->findOrFail($id);

        try {
            $group->restore();

            $response = [
                'success' => true,
                'data' => $group,
                'message' => __('dashboard.groups.controller.group_restored_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.groups.trashed')
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('dashboard.groups.controller.group_restore_failed'),
                'error' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()
                ->back()
                ->with('error', $response['message']);
        }
    }

    /**
     * Force delete a group permanently.
     */
    public function forceDelete(Request $request, string $id)
    {
        $group = Group::onlyTrashed()->findOrFail($id);

        try {
            $group->forceDelete();

            $response = [
                'success' => true,
                'message' => __('dashboard.groups.controller.group_deleted_permanently')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.groups.trashed')
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('dashboard.groups.controller.group_permanent_deletion_failed'),
                'error' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()
                ->back()
                ->with('error', $response['message']);
        }
    }

    /**
     * Empty trash (delete all trashed groups permanently).
     */
    public function emptyTrash(Request $request)
    {
        try {
            Group::onlyTrashed()->forceDelete();

            $response = [
                'success' => true,
                'message' => __('dashboard.groups.controller.trash_emptied_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.groups.trashed')
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('dashboard.groups.controller.empty_trash_failed'),
                'error' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()
                ->back()
                ->with('error', $response['message']);
        }
    }

    /**
     * Bulk restore groups.
     */
    public function bulkRestore(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.groups.controller.no_groups_selected')
            ], 400);
        }

        try {
            Group::onlyTrashed()->whereIn('id', $ids)->restore();

            return response()->json([
                'success' => true,
                'message' => __('dashboard.groups.controller.groups_restored_successfully', ['count' => count($ids)])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.groups.controller.bulk_restore_failed'),
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk delete groups permanently.
     */
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.groups.controller.no_groups_selected')
            ], 400);
        }

        try {
            Group::onlyTrashed()->whereIn('id', $ids)->forceDelete();

            return response()->json([
                'success' => true,
                'message' => __('dashboard.groups.controller.groups_deleted_permanently', ['count' => count($ids)])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.groups.controller.bulk_delete_failed'),
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function getGroupStudents(Request $request, Group $group)
    {
        // This line requires the Group model to have an 'activeMembers' relationship
        $members = $group->activeMembers()->with('student')->get();

        $students = $members->map(function ($member) {
            return [
                'id' => $member->student->id,
                'name' => $member->student->name,
                'avatar' => $member->student->avatar_url ?? null, // This needs an accessor in the Student model
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $students
        ]);
    }

}