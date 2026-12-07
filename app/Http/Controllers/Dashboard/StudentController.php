<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\Students\DepositStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Branch;
use App\Models\Student;
use App\Models\StudentAccount;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;

class StudentController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:'.Permission::VIEW_STUDENTS->value, only: ['index', 'show']),
            new Middleware('can:'.Permission::CREATE_STUDENTS->value, only: ['create', 'store']),
            new Middleware('can:'.Permission::EDIT_STUDENTS->value, only: ['edit', 'update']),
            new Middleware('can:'.Permission::DELETE_STUDENTS->value, only: ['destroy']),
            new Middleware('can:'.Permission::TOGGLE_STUDENT_STATUS->value, only: ['toggleStatus']),
        ];
    }

    public function index(Request $request)
    {

        $query = Student::with(['profile', 'branches.translations', 'account']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status') && $request->status !== '') {
            $query->where('is_active', $request->status);
        }

        // Filter by balance
        if ($request->filled('balance_filter')) {
            match ($request->balance_filter) {
                'positive' => $query->withPositiveBalance(),
                'negative' => $query->withNegativeBalance(),
                'zero' => $query->whereHas('account', fn($q) => $q->where('balance', 0)),
                'no_account' => $query->withoutAccount(),
                default => null,
            };
        }

        if ($request->filled('sort_by') && $request->sort_by === 'balance') {
            $order = $request->get('order') === 'asc' ? 'asc' : 'desc';
            $query->leftJoin('student_accounts', 'students.id', '=', 'student_accounts.student_id')
                ->orderByRaw('COALESCE(student_accounts.balance, 0) ' . $order)
                ->select('students.*');
        }

        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;
        $students = $query->latest('students.created_at')->paginate($perPage)->withQueryString();

        // جلب إحصائيات الحسابات للطلاب اللي لسه موجودين بس (مش ممسوحين)
        $activeAccountsQuery = \App\Models\StudentAccount::whereHas('student', function($query) {
            $query->whereNull('deleted_at'); // أو ->withoutTrashed() لو الموديل بيستخدم SoftDeletes
        });

        $stats = [
            'total' => Student::count(),
            'active' => Student::where('is_active', true)->count(),
            'with_balance' => (clone $activeAccountsQuery)->where('balance', '>', 0)->count(),
            'total_balance' => (clone $activeAccountsQuery)->sum('balance'),
        ];

        return view('dashboard.students.index', compact('students', 'stats'));
    }

    public function create()
    {

        $branches = Branch::where('is_active', true)->get();

        return view('dashboard.students.create', compact('branches'));
    }

    public function store(StoreStudentRequest $request)
    {

        try {
            $student = Student::create($request->only([
                'name',
                'email',
                'phone',
            ]));

            $updateData['is_active'] = $request->boolean('is_active');

            $student->update($updateData);

            // Create profile
            $student->profile()->create($request->only([
                'guardian_phone',
                'education_level',
                'age',
                'notes',
            ]));

            // Sync branches
            if ($request->filled('branches')) {
                $student->branches()->sync($request->branches);
            }

            return redirect()->route('dashboard.students.index')
                ->with('success', __('dashboard.students.controller.student_created_success'));
        } catch (\Exception $e) {
            return back()->with('error', __('dashboard.students.controller.student_created_error', ['message' => $e->getMessage()]))
                ->withInput();
        }
    }

    public function show(Student $student)
    {
        $student->load([
            'profile', 
            'branches.translations', 
            'creator', 
            'updater',
            'account',
            'transactions' => function ($q) {
                $q->latest();
            },
            'transactions.creator',
            'transactions.installmentPayments.installment.groupMember.group',
            'transactions.installmentPayments.installment', 
            'allGroups.course.translations', // ✅ عشان اسم الكورس يظهر وميعملش استعلام
            'allGroups.translations',        // ✅ عشان اسم الجروب
            'allGroups.instructor',
             'allGroups.payments', // ✅ جديد: عشان نجيب المدفوعات من الذاكرة
            'installments' => function ($q) {
                $q->orderBy('installment_number', 'asc');
            },
            // ✅ Eager Load العلاقات اللي جوه الكومبوننت عشان نمنع الـ N+1
            'installments.installmentPayments.accountTransaction.creator',
            'installments.groupMember.student.account', 
            'installments.groupMember.group.translations',
            'allGroups.lectures' => function ($q) {
                $q->orderBy('date', 'desc');
            },
            'allGroups.lectures.group.translations', // ✅ جديد: عشان المحاضرات تجيب اسم الجروب من الذاكرة
            'allGroups.lectures.attendances' => function ($q) use ($student) {
                $q->where('student_id', $student->id);
            }
        ]);

        // ✅ جلب كل الخصومات مرة واحدة بدل ما نستعلم جوه اللوب
        $courseIds = $student->allGroups->pluck('course_id')->unique();
        $groupIds = $student->allGroups->pluck('id')->unique();

        $allCourseDiscounts = \App\Models\CourseDiscount::whereIn('course_id', $courseIds)
            ->where('is_active', true)
            ->get();

        $allGroupDiscounts = \App\Models\GroupDiscount::whereIn('group_id', $groupIds)
            ->where('is_active', true)
            ->get();

        return view('dashboard.students.show', compact('student', 'allCourseDiscounts', 'allGroupDiscounts'));
    }

    public function edit(Student $student)
    {

        $student->load(['profile', 'branches']);
        $branches = Branch::where('is_active', true)->get();

        return view('dashboard.students.edit', compact('student', 'branches'));
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {

        try {
            $student->update($request->only([
                'name',
                'email',
                'phone',
            ]));

            $updateData['is_active'] = $request->boolean('is_active');

            $student->update($updateData);

            // Update or create profile
            $student->profile()->updateOrCreate(
                ['student_id' => $student->id],
                $request->only(['guardian_phone', 'education_level', 'age', 'notes'])
            );

            // Sync branches
            if ($request->filled('branches')) {
                $student->branches()->sync($request->branches);
            } else {
                $student->branches()->detach();
            }

            return redirect()->route('dashboard.students.index')
                ->with('success', __('dashboard.students.controller.student_updated_success'));
        } catch (\Exception $e) {
            return back()->with('error', __('dashboard.students.controller.student_updated_error', ['message' => $e->getMessage()]))
                ->withInput();
        }
    }

    public function destroy(Student $student)
    {
        try {
            $student->delete();

            return redirect()->route('dashboard.students.index')
                ->with('success', __('dashboard.students.controller.student_deleted_success'));
        } catch (\Exception $e) {
            return back()->with('error', __('dashboard.students.controller.student_deleted_error', ['message' => $e->getMessage()]));
        }
    }

    public function toggleStatus(Student $student)
    {
        try {
            $student->update(['is_active' => ! $student->is_active]);

            return back()->with('success', __('dashboard.students.controller.student_status_updated_success'));
        } catch (\Exception $e) {
            return back()->with('error', __('dashboard.students.controller.student_status_updated_error', ['message' => $e->getMessage()]));
        }
    }

    public function deposit(DepositStudentRequest $request, Student $student)
    {
        try {
            $account = StudentAccount::firstOrCreate(
                ['student_id' => $student->id],
                ['balance' => 0]
            );

            $account->credit((float) $request->validated('amount'), [
                'type'       => 'deposit',   // تأكد إنها من القيم المسموحة عندك
                'notes'      => $request->validated('notes'),
                'created_by' => auth()->id(),
            ]);

            return response()->json([
                'message' => __('dashboard.students.controller.deposit_success'),
                'balance' => number_format($account->fresh()->balance, 2),
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'message' => __('dashboard.students.controller.deposit_error'),
            ], 500);
        }
    }

}
