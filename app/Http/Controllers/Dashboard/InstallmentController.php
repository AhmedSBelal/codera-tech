<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\InstallmentStatus;
use App\Enums\PaymentMethod;
use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Installment;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class InstallmentController extends Controller
{
    public function __construct(protected PaymentService $paymentService)
    {
    }

    public static function middleware(): array
    {
        return [
            new Middleware('can:' . Permission::VIEW_INSTALLMENTS->value, only: ['index', 'overdue', 'getOverdueInstallments']),
            new Middleware('can:' . Permission::EDIT_INSTALLMENTS->value, only: ['addPayment', 'markAsOverdue', 'sendReminder']),
        ];
    }

    public function index(Request $request)
    {
        if (!Cache::has('installments_overdue_check')) {
            Artisan::call('installments:mark-overdue');
            Cache::put('installments_overdue_check', true, now()->addHours(2)); // يقفل التحديث لمدة ساعتين
        }

        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;

        $installments = Installment::query()
            ->select('installments.*')
            ->with(['groupMember', 'groupMember.group', 'groupMember.student.account', 'payments'])
            // ═══ Joins عشان نقدر نرتب على تاريخ المحاضرة الحقيقي ═══
            ->leftJoin('group_members', 'group_members.id', '=', 'installments.group_member_id')
            ->leftJoin('groups', 'groups.id', '=', 'group_members.group_id')
            ->leftJoin('lectures', function ($join) {
                $join->on('lectures.group_id', '=', 'groups.id')
                    ->on('lectures.lecture_number', '=', 'installments.due_on_lecture_number');
            })
            // ✅ Status Filter
            ->when(
                $request->status,
                fn($query, $status) => $query->where('installments.status', $status),
                fn($query) => $query->where('installments.status', '!=', InstallmentStatus::TRANSFERRED->value)
            )
            // ✅ Group Filter
            ->when($request->group_id, function ($query, $groupId) {
                return $query->where('group_members.group_id', $groupId);
            })
            // ✅ Search Filter (اسم الطالب + الإيميل + رقم القسط)
            ->when($request->search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->whereHas('groupMember.student', function ($qq) use ($search) {
                        $qq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                        ->orWhere('installments.installment_number', 'like', "%{$search}%");
                });
            })
            // ═══ الترتيب المطلوب ═══
            ->orderByRaw("CASE WHEN installments.status = 'paid' THEN 1 ELSE 0 END ASC")
            ->orderByRaw('lectures.date IS NULL')
            ->orderBy('lectures.date', 'asc')
            ->orderBy('installments.remaining_amount', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        $groups = Group::all();

        // ═══ Stats ═══
        $base = Installment::where('status', '!=', InstallmentStatus::TRANSFERRED->value);

        $totalInstallments = (clone $base)->count();
        $paidCount = (clone $base)->where('status', InstallmentStatus::PAID->value)->count();
        $overdueCount = (clone $base)->where('status', InstallmentStatus::OVERDUE->value)->count();

        $stats = [
            'total' => $totalInstallments,
            'paid' => $paidCount,
            'overdue' => $overdueCount,
            'payment_rate' => $totalInstallments > 0 ? round(($paidCount / $totalInstallments) * 100, 1) : 0,
            // due − transferred عشان القسط المنقول ما يتعدّش مرتين (مرة هنا ومرة في الجروب الجديد)
            'total_due' => (float) Installment::sum(\DB::raw('due_amount - transferred_amount')),
            'total_collected' => (float) Installment::sum('paid_amount'),
            'total_outstanding' => (float) Installment::sum('remaining_amount'),
        ];

        return view('dashboard.installments.index', compact('installments', 'groups', 'overdueCount', 'stats'));
    }

    /**
     * تسجيل دفعة على قسط معين.
     */
    public function addPayment(Request $request, Installment $installment): JsonResponse
    {
        if ($installment->isPaid()) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.installment.controller.already_fully_paid'),
            ], 422);
        }

        if ($installment->isTransferred()) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.groups.members.transfer.errors.installment_transferred'),
            ], 422);
        }

        // جلب المحفظة لعمل الـ Validation
        $account = $installment->groupMember->student->account;
        $walletBalance = $account ? $account->balance : 0;

        // التحقق من إن المبلغ المطلوب أقل من أو يساوي (المتبقي من القسط) و (رصيد المحفظة)
        $maxPayable = min($installment->remaining_amount, $walletBalance);

        $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'max:' . $maxPayable],
            'payment_date' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ], [
            'amount.max' => __('dashboard.installment.controller.amount_exceeds_limit', ['max' => $maxPayable])
        ]);

        try {
            // استدعاء الدالة الجديدة اللي بتخصم من المحفظة
            $this->paymentService->payInstallmentFromWallet($installment, (float) $request->amount, [
                'payment_date' => $request->payment_date,
                'notes' => $request->notes,
            ]);

            $installment->refresh();

            return response()->json([
                'success' => true,
                'message' => __('dashboard.installment.controller.payment_recorded_successfully'),
                'status' => $installment->status->value,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function update(Request $request, Installment $installment): JsonResponse
    {
        $group = $installment->group;

        // عدد محاضرات الكورس اللي بيتشرح في الجروب
        $maxLectures = $group->course->lectures_count;

        if ($installment->isTransferred() || !in_array($installment->status->value, InstallmentStatus::openValues(), true)) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.groups.members.transfer.errors.installment_transferred'),
            ], 422);
        }


        $request->validate([
            'due_on_lecture_number' => [
                'nullable',
                'integer',
                'min:1',
                $maxLectures > 0 ? 'max:' . $maxLectures : 'prohibited',
            ],
        ], [
            'due_on_lecture_number.min' => 'رقم المحاضرة لازم يكون 1 أو أكبر',
            'due_on_lecture_number.max' => "رقم المحاضرة لا يمكن أن يتجاوز عدد محاضرات الكورس ({$maxLectures})",
            'due_on_lecture_number.prohibited' => 'لا توجد محاضرات لهذا الكورس',
            'due_on_lecture_number.integer' => 'رقم المحاضرة لازم يكون رقم صحيح',
        ]);

        $lectureNumber = $request->filled('due_on_lecture_number')
            ? (int) $request->due_on_lecture_number
            : null;

        // تاريخ الاستحقاق ييجي من تاريخ المحاضرة، ولو مش موجود يبقى null
        $dueDate = null;
        if ($lectureNumber && $group) {
            $lecture = $group->lectures()
                ->where('lecture_number', $lectureNumber)   // ← عدّل اسم العمود
                ->first();

            $dueDate = $lecture?->date;                     // ← عدّل اسم عمود التاريخ
        }

        $installment->update([
            'due_on_lecture_number' => $lectureNumber,
            'due_date' => $dueDate,
        ]);

        return response()->json([
            'success' => true,
            'message' => __('dashboard.installment.controller.installment_updated_successfully'),
        ]);
    }


    public function reversePaymentApi(Installment $installment, int $paymentId)
    {
        try {
            $payment = $installment->payments()->findOrFail($paymentId);
            $this->paymentService->reversePayment($payment);

            return response()->json([
                'success' => true,
                'message' => 'تم إلغاء الدفعة بنجاح وإرجاع المبلغ للمحفظة.'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => 'الدفعة غير موجودة.'], 404);
        } catch (\DomainException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            report($e);
            return response()->json(['success' => false, 'message' => 'حصل خطأ أثناء إلغاء الدفعة.'], 500);
        }
    }

    public function getOverdueInstallments(): JsonResponse
    {
        $overdueInstallments = Installment::with(['groupMember', 'groupMember.group'])
            ->where('status', InstallmentStatus::OVERDUE->value)
            ->orderBy('due_on_lecture_number')
            ->get();

        return response()->json($overdueInstallments);
    }

    public function markAsOverdue(): JsonResponse
    {
        $groups = Group::with('lectures')->get();

        foreach ($groups as $group) {
            $currentLectureNumber = (int) $group->lectures()
                ->where('status', \App\Enums\LectureStatus::Delivered->value)
                ->max('lecture_number');
            Installment::whereHas('groupMember', function ($query) use ($group) {
                $query->where('group_id', $group->id);
            })
                ->where('due_on_lecture_number', '<=', $currentLectureNumber)
                ->where('status', InstallmentStatus::PENDING->value)
                ->update(['status' => InstallmentStatus::OVERDUE->value]);
        }

        return response()->json(['message' => __('dashboard.installment.controller.overdue_marked_successfully')]);
    }

    public function overdue()
    {
        $overdueInstallments = Installment::with(['groupMember', 'groupMember.group', 'groupMember.group.course'])
            ->where('status', InstallmentStatus::OVERDUE->value)
            ->orderBy('due_on_lecture_number')
            ->get();

        return view('dashboard.installments.overdue', compact('overdueInstallments'));
    }

    public function sendReminder(Request $request): JsonResponse
    {
        $request->validate([
            'installment_ids' => 'required|array',
            'installment_ids.*' => 'exists:installments,id',
            'reminder_method' => 'required|in:email,sms,both',
            'message' => 'nullable|string|max:500',
        ]);

        $installmentIds = $request->installment_ids;
        $reminderMethod = $request->reminder_method;
        $customMessage = $request->message;

        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        foreach ($installmentIds as $installmentId) {
            try {
                $installment = Installment::with(['groupMember', 'groupMember.student'])->findOrFail($installmentId);
                $student = $installment->groupMember->student;

                $message = $customMessage ?: $this->getDefaultReminderMessage($installment);

                $reminderSent = false;

                if ($reminderMethod === 'email' || $reminderMethod === 'both') {
                    if ($student->email) {
                        \Mail::to($student->email)->send(new \App\Mail\InstallmentReminder($installment, $message));
                        $reminderSent = true;
                    } else {
                        $errors[] = __('dashboard.installment.controller.student_no_email', ['name' => $student->name, 'id' => $student->id]);
                    }
                }

                if ($reminderMethod === 'sms' || $reminderMethod === 'both') {
                    if ($student->phone) {
                        $this->sendSMS($student->phone, $message);
                        $reminderSent = true;
                    } else {
                        $errors[] = __('dashboard.installment.controller.student_no_phone', ['name' => $student->name, 'id' => $student->id]);
                    }
                }

                if ($reminderSent) {
                    $successCount++;
                } else {
                    $errorCount++;
                }

                $installment->reminders()->create([
                    'method' => $reminderMethod,
                    'message' => $message,
                    'sent_at' => now(),
                    'sent_by' => auth()->id(),
                ]);
            } catch (\Exception $e) {
                $errorCount++;
                $errors[] = __('dashboard.installment.controller.reminder_failed', ['id' => $installmentId, 'message' => $e->getMessage()]);
            }
        }

        $responseMessage = $successCount > 0
            ? __('dashboard.installment.controller.reminders_sent_successfully', ['count' => $successCount])
            : __('dashboard.installment.controller.no_reminders_sent');

        if ($errorCount > 0) {
            $responseMessage .= ". " . __('dashboard.installment.controller.errors_occurred', ['count' => $errorCount]);
        }

        return response()->json([
            'success' => $successCount > 0,
            'message' => $responseMessage,
            'errors' => $errors,
        ]);
    }

    private function getDefaultReminderMessage($installment): string
    {
        $studentName = $installment->groupMember->student->name;
        $groupName = $installment->groupMember->group->name;
        $amount = number_format($installment->due_amount, 2);

        return __('dashboard.installment.controller.default_reminder_message', [
            'name' => $studentName,
            'amount' => $amount,
            'group' => $groupName
        ]);
    }

    private function sendSMS($phoneNumber, $message)
    {
        \Log::info("SMS sent to {$phoneNumber}: {$message}");
    }

    /**
     * إلغاء آخر إجراء مالي على القسط.
     */
    public function reversePayment(Installment $installment, int $paymentId)
    {
        $payment = $installment->payments()->findOrFail($paymentId);

        $this->paymentService->reversePayment($payment);

        return back()->with('success', __('dashboard.installment.controller.payment_reversed_successfully'));
    }
}