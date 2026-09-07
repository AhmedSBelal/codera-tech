<?php

// namespace App\Http\Controllers\Dashboard;

// use App\Enums\InstallmentStatus;
// use App\Enums\PaymentMethod;
// use App\Enums\Permission;
// use App\Http\Controllers\Controller;
// use App\Models\Group;
// use App\Models\Installment;
// use App\Models\Payment;
// use Illuminate\Http\JsonResponse;
// use Illuminate\Http\Request;
// use Illuminate\Routing\Controllers\Middleware;

// class InstallmentController extends Controller
// {

//     public static function middleware(): array
//     {
//         return [
//             new Middleware('can:' . Permission::VIEW_INSTALLMENTS->value, only: ['index', 'overdue', 'getOverdueInstallments']),
//             new Middleware('can:' . Permission::EDIT_INSTALLMENTS->value, only: ['addPayment', 'markAsOverdue', 'sendReminder']),
//         ];
//     }

//     public function index(Request $request)
//     {

//         $perPage = $request->get('per_page', 10);
//         $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;

//         $installments = Installment::query()
//             ->select('installments.*')
//             ->with(['groupMember', 'groupMember.group', 'groupMember.student', 'payments'])
//             // ═══ Joins عشان نقدر نرتب على تاريخ المحاضرة الحقيقي ═══
//             ->leftJoin('group_members', 'group_members.id', '=', 'installments.group_member_id')
//             ->leftJoin('groups', 'groups.id', '=', 'group_members.group_id')
//             ->leftJoin('lectures', function ($join) {
//                 $join->on('lectures.group_id', '=', 'groups.id')
//                     ->on('lectures.lecture_number', '=', 'installments.due_on_lecture_number');
//             })
//             // ✅ Status Filter
//             ->when($request->status, function ($query, $status) {
//                 return $query->where('installments.status', $status);
//             })
//             // ✅ Group Filter
//             ->when($request->group_id, function ($query, $groupId) {
//                 return $query->where('group_members.group_id', $groupId);
//             })
//             // ✅ Search Filter (اسم الطالب + الإيميل + رقم القسط) - اتحطت جوه مجموعة واحدة
//             //    عشان ما تكسرش باقي الفلاتر (كانت orWhere على مستوى الكويري كله قبل كده وده باغ)
//             ->when($request->search, function ($query, $search) {
//                 return $query->where(function ($q) use ($search) {
//                     $q->whereHas('groupMember.student', function ($qq) use ($search) {
//                         $qq->where('name', 'like', "%{$search}%")
//                             ->orWhere('email', 'like', "%{$search}%");
//                     })
//                         ->orWhere('installments.installment_number', 'like', "%{$search}%");
//                 });
//             })
//             // ═══ الترتيب المطلوب ═══
//             // 1) المدفوع بالكامل (paid) دايمًا آخر حاجة
//             ->orderByRaw("CASE WHEN installments.status = 'paid' THEN 1 ELSE 0 END ASC")
//             // 2) اللي معاهوش تاريخ استحقاق (مفيش محاضرة مرتبطة) يتحط بعد اللي ليه تاريخ
//             ->orderByRaw('lectures.date IS NULL')
//             // 3) الأقرب في التاريخ الأول
//             ->orderBy('lectures.date', 'asc')
//             // 4) لو نفس اليوم: اللي المتبقي عليه أكتر (يعني المفروض يدفع أكتر) الأول
//             ->orderBy('installments.remaining_amount', 'desc')
//             ->paginate($perPage)
//             ->withQueryString();

//         $groups = Group::all();

//         // ═══ Stats ═══
//         $totalInstallments = Installment::count();
//         $paidCount = Installment::where('status', InstallmentStatus::PAID->value)->count();
//         $overdueCount = Installment::where('status', InstallmentStatus::OVERDUE->value)->count();

//         $paymentRate = $totalInstallments > 0
//             ? round(($paidCount / $totalInstallments) * 100, 1)
//             : 0;

//         $stats = [
//             'total' => $totalInstallments,
//             'paid' => $paidCount,
//             'overdue' => $overdueCount,
//             'payment_rate' => $paymentRate,
//             'total_due' => (float) Installment::sum('due_amount'),
//             'total_collected' => (float) Installment::sum('paid_amount'),
//             'total_outstanding' => (float) Installment::sum('remaining_amount'),
//         ];

//         return view('dashboard.installments.index', compact('installments', 'groups', 'overdueCount', 'stats'));
//     }


//     public function addPayment(Request $request, Installment $installment): JsonResponse
//     {
//         if ($installment->isPaid()) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'This installment is already fully paid.',
//             ], 422);
//         }

//         $request->validate([
//             'amount' => ['required', 'numeric', 'min:0.01', 'max:' . (float) $installment->remaining_amount],
//             'payment_method' => 'required|in:' . implode(',', array_column(PaymentMethod::cases(), 'value')),
//             'payment_date' => 'required|date',
//             'transaction_id' => 'nullable|string|max:255',
//             'notes' => 'nullable|string|max:500',
//         ]);

//         Payment::create([
//             'group_member_id' => $installment->group_member_id,
//             'installment_id' => $installment->id,
//             'amount' => $request->amount,
//             'payment_date' => $request->payment_date,
//             'payment_method' => $request->payment_method,
//             'transaction_id' => $request->transaction_id,
//             'notes' => $request->notes,
//             'received_by' => auth()->id(),
//         ]);

//         $installment->registerPayment((float) $request->amount);

//         return response()->json([
//             'success' => true,
//             'message' => __('dashboard.installment.controller.payment_recorded_successfully'),
//             'status' => $installment->status->value,
//         ]);
//     }

//     public function getOverdueInstallments(): JsonResponse
//     {
//         $overdueInstallments = Installment::with(['groupMember', 'groupMember.group'])
//             ->where('status', InstallmentStatus::OVERDUE->value)
//             ->orderBy('due_on_lecture_number')
//             ->get();

//         return response()->json($overdueInstallments);
//     }

//     public function markAsOverdue(): JsonResponse
//     {
//         $groups = Group::with('lectures')->get();

//         foreach ($groups as $group) {
//             $currentLectureNumber = $group->lectures()->where('status', 'completed')->count();

//             Installment::whereHas('groupMember', function ($query) use ($group) {
//                 $query->where('group_id', $group->id);
//             })
//                 ->where('due_on_lecture_number', '<=', $currentLectureNumber)
//                 ->where('status', InstallmentStatus::PENDING->value)
//                 ->update(['status' => InstallmentStatus::OVERDUE->value]);
//         }

//         return response()->json(['message' => 'Overdue installments marked successfully']);
//     }

//     public function overdue()
//     {
//         $overdueInstallments = Installment::with(['groupMember', 'groupMember.group', 'groupMember.group.course'])
//             ->where('status', InstallmentStatus::OVERDUE->value)
//             ->orderBy('due_on_lecture_number')
//             ->get();

//         return view('dashboard.installments.overdue', compact('overdueInstallments'));
//     }

//     public function sendReminder(Request $request): JsonResponse
//     {
//         $request->validate([
//             'installment_ids' => 'required|array',
//             'installment_ids.*' => 'exists:installments,id',
//             'reminder_method' => 'required|in:email,sms,both',
//             'message' => 'nullable|string|max:500',
//         ]);

//         $installmentIds = $request->installment_ids;
//         $reminderMethod = $request->reminder_method;
//         $customMessage = $request->message;

//         $successCount = 0;
//         $errorCount = 0;
//         $errors = [];

//         foreach ($installmentIds as $installmentId) {
//             try {
//                 $installment = Installment::with(['groupMember', 'groupMember.student'])->findOrFail($installmentId);
//                 $student = $installment->groupMember->student;

//                 $message = $customMessage ?: $this->getDefaultReminderMessage($installment);

//                 $reminderSent = false;

//                 if ($reminderMethod === 'email' || $reminderMethod === 'both') {
//                     if ($student->email) {
//                         \Mail::to($student->email)->send(new \App\Mail\InstallmentReminder($installment, $message));
//                         $reminderSent = true;
//                     } else {
//                         $errors[] = "Student {$student->name} (ID: {$student->id}) has no email address";
//                     }
//                 }

//                 if ($reminderMethod === 'sms' || $reminderMethod === 'both') {
//                     if ($student->phone) {
//                         $this->sendSMS($student->phone, $message);
//                         $reminderSent = true;
//                     } else {
//                         $errors[] = "Student {$student->name} (ID: {$student->id}) has no phone number";
//                     }
//                 }

//                 if ($reminderSent) {
//                     $successCount++;
//                 } else {
//                     $errorCount++;
//                 }

//                 $installment->reminders()->create([
//                     'method' => $reminderMethod,
//                     'message' => $message,
//                     'sent_at' => now(),
//                     'sent_by' => auth()->id(),
//                 ]);

//             } catch (\Exception $e) {
//                 $errorCount++;
//                 $errors[] = "Failed to send reminder for installment {$installmentId}: " . $e->getMessage();
//             }
//         }

//         $responseMessage = $successCount > 0
//             ? "Successfully sent {$successCount} reminder(s)"
//             : "No reminders were sent";

//         if ($errorCount > 0) {
//             $responseMessage .= ". {$errorCount} error(s) occurred.";
//         }

//         return response()->json([
//             'success' => $successCount > 0,
//             'message' => $responseMessage,
//             'errors' => $errors,
//         ]);
//     }

//     private function getDefaultReminderMessage($installment): string
//     {
//         $studentName = $installment->groupMember->student->name;
//         $groupName = $installment->groupMember->group->name;
//         $amount = number_format($installment->due_amount, 2);

//         return "Dear {$studentName},\n\nThis is a reminder that you have an overdue payment of {$amount} for {$groupName}. Please make the payment as soon as possible to avoid any inconvenience.\n\nThank you.";
//     }

//     private function sendSMS($phoneNumber, $message)
//     {
//         \Log::info("SMS sent to {$phoneNumber}: {$message}");
//     }
// }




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
        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;
 
        $installments = Installment::query()
            ->select('installments.*')
            ->with(['groupMember', 'groupMember.group', 'groupMember.student', 'payments'])
            // ═══ Joins عشان نقدر نرتب على تاريخ المحاضرة الحقيقي ═══
            ->leftJoin('group_members', 'group_members.id', '=', 'installments.group_member_id')
            ->leftJoin('groups', 'groups.id', '=', 'group_members.group_id')
            ->leftJoin('lectures', function ($join) {
                $join->on('lectures.group_id', '=', 'groups.id')
                    ->on('lectures.lecture_number', '=', 'installments.due_on_lecture_number');
            })
            // ✅ Status Filter
            ->when($request->status, function ($query, $status) {
                return $query->where('installments.status', $status);
            })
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
        $totalInstallments = Installment::count();
        $paidCount = Installment::where('status', InstallmentStatus::PAID->value)->count();
        $overdueCount = Installment::where('status', InstallmentStatus::OVERDUE->value)->count();
 
        $paymentRate = $totalInstallments > 0
            ? round(($paidCount / $totalInstallments) * 100, 1)
            : 0;
 
        $stats = [
            'total' => $totalInstallments,
            'paid' => $paidCount,
            'overdue' => $overdueCount,
            'payment_rate' => $paymentRate,
            'total_due' => (float) Installment::sum('due_amount'),
            'total_collected' => (float) Installment::sum('paid_amount'),
            'total_outstanding' => (float) Installment::sum('remaining_amount'),
        ];
 
        return view('dashboard.installments.index', compact('installments', 'groups', 'overdueCount', 'stats'));
    }

 /**
     * تسجيل دفعة على قسط معين.
     *
     * ✅ ده الفرق الوحيد عن النسخة القديمة: بدل ما ننشئ Payment بنفسنا
     * ونحدث القسط يدويًا (ونعتبره Paid بالكامل حتى لو الدفعة أقل من
     * قيمته)، ونسيب group_members.total_paid من غير ما نلمسه خالص -
     * بنعدي على PaymentService::recordPayment() اللي بيوزع المبلغ صح
     * وبيحدث القسط والعضو مع بعض. ده هو بالظبط سبب شكوى "دفعت من
     * الأقساط ومش ظاهر في الجروب".
     */
    public function addPayment(Request $request, Installment $installment): JsonResponse
    {
        if ($installment->isPaid()) {
            return response()->json([
                'success' => false,
                'message' => 'This installment is already fully paid.',
            ], 422);
        }
 
        $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:' . (float) $installment->remaining_amount],
            'payment_method' => 'required|in:' . implode(',', array_column(PaymentMethod::cases(), 'value')),
            'payment_date' => 'required|date',
            'transaction_id' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);
 
        $this->paymentService->recordPayment($installment->groupMember, [
            'amount' => $request->amount,
            'payment_date' => $request->payment_date,
            'payment_method' => $request->payment_method,
            'transaction_id' => $request->transaction_id,
            'notes' => $request->notes,
            'installment_id' => $installment->id,
            'received_by' => auth()->id(),
        ]);
 
        $installment->refresh();
 
        return response()->json([
            'success' => true,
            'message' => __('dashboard.installment.controller.payment_recorded_successfully'),
            'status' => $installment->status->value,
        ]);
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
            $currentLectureNumber = $group->lectures()->where('status', 'completed')->count();
 
            Installment::whereHas('groupMember', function ($query) use ($group) {
                $query->where('group_id', $group->id);
            })
                ->where('due_on_lecture_number', '<=', $currentLectureNumber)
                ->where('status', InstallmentStatus::PENDING->value)
                ->update(['status' => InstallmentStatus::OVERDUE->value]);
        }
 
        return response()->json(['message' => 'Overdue installments marked successfully']);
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
                        $errors[] = "Student {$student->name} (ID: {$student->id}) has no email address";
                    }
                }
 
                if ($reminderMethod === 'sms' || $reminderMethod === 'both') {
                    if ($student->phone) {
                        $this->sendSMS($student->phone, $message);
                        $reminderSent = true;
                    } else {
                        $errors[] = "Student {$student->name} (ID: {$student->id}) has no phone number";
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
                $errors[] = "Failed to send reminder for installment {$installmentId}: " . $e->getMessage();
            }
        }
 
        $responseMessage = $successCount > 0
            ? "Successfully sent {$successCount} reminder(s)"
            : "No reminders were sent";
 
        if ($errorCount > 0) {
            $responseMessage .= ". {$errorCount} error(s) occurred.";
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
 
        return "Dear {$studentName},\n\nThis is a reminder that you have an overdue payment of {$amount} for {$groupName}. Please make the payment as soon as possible to avoid any inconvenience.\n\nThank you.";
    }
 
    private function sendSMS($phoneNumber, $message)
    {
        \Log::info("SMS sent to {$phoneNumber}: {$message}");
    }

    /**
     * إلغاء آخر إجراء مالي على القسط - بيرجع لصفحة القسط بعد ما
     * القسط يتحدث تلقائيًا (عن طريق reversePayment داخل الـ Service).
     *
     * ملحوظة: بيتوقع إن الـ route بياخد payment_id مش installment_id،
     * لأن اللي بيتلغي هو دفعة بعينها وليس "القسط" ككل.
     */
    public function reversePayment(Installment $installment, int $paymentId)
    {
        $payment = $installment->payments()->findOrFail($paymentId);

        $this->paymentService->reversePayment($payment);

        return back()->with('success', __('dashboard.installments.payment_reversed_successfully'));
    }
}