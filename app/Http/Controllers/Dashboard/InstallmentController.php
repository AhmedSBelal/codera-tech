<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\GroupMember;
use App\Models\Installment;
use App\Models\Group;
use Illuminate\Http\Request;
use App\Enums\InstallmentStatus;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class InstallmentController extends Controller
{
    public function index(Request $request)
    {

        abort_unless(auth()->user()->can(\App\Enums\Permission::VIEW_INSTALLMENTS->value), 403);

        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;
        $installments = Installment::with(['groupMember', 'groupMember.group', 'payment'])
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($request->group_id, function ($query, $groupId) {
                return $query->whereHas('groupMember', function ($q) use ($groupId) {
                    $q->where('group_id', $groupId);
                });
            })
            ->orderBy('due_on_lecture_number')
            ->paginate($perPage);

        // Get all groups for the filter dropdown
        $groups = Group::all();

        // Get count of overdue installments
        $overdueCount = Installment::where('status', InstallmentStatus::OVERDUE->value)->count();

        return view('dashboard.installments.index', compact('installments', 'groups', 'overdueCount'));
    }

    public function show(Installment $installment)
    {
        $installment->load([
            'groupMember',
            'groupMember.group',
            'groupMember.group.course', // Load course with translations
            'payment'
        ]);

        return view('dashboard.installments.show', compact('installment'));
    }

    public function updateStatus(Request $request, Installment $installment): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:' . implode(',', array_column(InstallmentStatus::cases(), 'value')),
            'paid_at' => 'nullable|date'
        ]);

        $installment->update([
            'status' => $request->status,
            'paid_at' => $request->status === InstallmentStatus::PAID->value ?
                ($request->paid_at ?? now()) : null
        ]);

        return response()->json(['message' => 'Installment status updated successfully']);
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
        // Get current lecture number for each group
        $groups = \App\Models\Group::with('lectures')->get();

        foreach ($groups as $group) {
            $currentLectureNumber = $group->lectures()->where('status', 'completed')->count();

            // Mark installments as overdue if their due lecture has passed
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

                // Prepare message
                $message = $customMessage ?: $this->getDefaultReminderMessage($installment);

                $reminderSent = false;

                // Send email if needed
                if ($reminderMethod === 'email' || $reminderMethod === 'both') {
                    if ($student->email) {
                        \Mail::to($student->email)->send(new \App\Mail\InstallmentReminder($installment, $message));
                        $reminderSent = true;
                    } else {
                        $errors[] = "Student {$student->name} (ID: {$student->id}) has no email address";
                    }
                }

                // Send SMS if needed
                if ($reminderMethod === 'sms' || $reminderMethod === 'both') {
                    if ($student->phone) {
                        $this->sendSMS($student->phone, $message);
                        $reminderSent = true;
                    } else {
                        $errors[] = "Student {$student->name} (ID: {$student->id}) has no phone number";
                    }
                }

                // Count success only if at least one reminder was sent
                if ($reminderSent) {
                    $successCount++;
                } else {
                    $errorCount++;
                }

                // Log the reminder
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
            'errors' => $errors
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
        // Implement your SMS sending logic here
        // This could be using a service like Twilio, Nexmo, etc.
        // For example:

        // $twilio = new \Twilio\Rest\Client(config('services.twilio.sid'), config('services.twilio.token'));
        // $twilio->messages->create(
        //     $phoneNumber,
        //     config('services.twilio.from'),
        //     $message
        // );

        // For now, we'll just log it
        \Log::info("SMS sent to {$phoneNumber}: {$message}");
    }
}