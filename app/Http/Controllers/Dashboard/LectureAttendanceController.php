<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\AttendanceStatus;
use App\Http\Controllers\Controller;
use App\Models\Lecture;
use App\Models\LectureAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LectureAttendanceController extends Controller
{
    /**
     * صفحة الحضور الرئيسية (كل العمليات من هنا)
     */
    public function index(Request $request, Lecture $lecture)
    {
        // التحقق من الصلاحية
        // abort_unless(auth()->user()->can('manage-attendance'), 403);

        $students = $lecture->group->activeMembers()->with('student')->get();

        $attendances = $lecture->attendances()
            ->with(['student', 'markedByUser'])
            ->orderBy('student_id')
            ->get();

        // Build attendance map for easy access
        $attendanceMap = $attendances->keyBy('student_id');

        $stats = [
            'total' => $students->count(),
            'present' => $attendances->where('status', AttendanceStatus::Present)->count(),
            'absent' => $attendances->where('status', AttendanceStatus::Absent)->count(),
            'late' => $attendances->where('status', AttendanceStatus::Late)->count(),
            'excused' => $attendances->where('status', AttendanceStatus::Excused)->count(),
            'attendance_rate' => $attendances->count() > 0
                ? round(
                    ($attendances->where('status', AttendanceStatus::Present)->count()
                        + $attendances->where('status', AttendanceStatus::Late)->count())
                    / $attendances->count() * 100,
                    1
                )
                : 0,
        ];

        return view('dashboard.lectures.attendance.index', compact(
            'lecture',
            'students',
            'attendances',
            'attendanceMap',
            'stats'
        ));
    }

    /**
     * حفظ/تحديث الحضور الجماعي
     */
    public function store(Request $request, Lecture $lecture)
    {
        $validated = $request->validate([
            'attendances' => 'required|array|min:1',
            'attendances.*.student_id' => 'required|exists:students,id',
            'attendances.*.status' => [
                'required',
                'string',
                function ($attribute, $value, $fail) {
                    if (!in_array($value, AttendanceStatus::values())) {
                        $fail(__('dashboard.lectures.attendance.invalid_status'));
                    }
                }
            ],
            'attendances.*.check_in_time' => 'nullable|date_format:H:i',
            'attendances.*.minutes_late' => 'nullable|integer|min:0|max:180',
            'attendances.*.notes' => 'nullable|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $markedCount = 0;

            foreach ($validated['attendances'] as $data) {
                $status = AttendanceStatus::from($data['status']);

                // ✅ استخدام updateOrCreate - لو موجود يحدثه، لو مش موجود ينشئه
                $lecture->attendances()->updateOrCreate(
                    [
                        'student_id' => $data['student_id'],
                    ],
                    [
                        'status' => $status,
                        'check_in_time' => $data['check_in_time'] ?? null,
                        'minutes_late' => $data['minutes_late'] ?? 0,
                        'notes' => $data['notes'] ?? null,
                        'marked_by' => auth()->id(),
                    ]
                );

                $markedCount++;
            }

            DB::commit();

            return redirect()
                ->route('dashboard.lectures.attendance.index', $lecture->slug)
                ->with('success', __('dashboard.lectures.attendance.attendance_marked_successfully', ['count' => $markedCount]));

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Attendance marking failed', [
                'lecture_id' => $lecture->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', __('dashboard.lectures.attendance.attendance_marking_failed'));
        }
    }

    /**
     * حذف سجل حضور
     */
    // public function destroy(Request $request, Lecture $lecture, LectureAttendance $attendance)
    // {
    //     // abort_unless(auth()->user()->can('manage-attendance'), 403);

    //     if ($attendance->lecture_id !== $lecture->id) {
    //         abort(404);
    //     }

    //     try {
    //         $attendance->delete();

    //         return redirect()
    //             ->back()
    //             ->with('success', __('dashboard.lectures.attendance.attendance_deleted_successfully'));

    //     } catch (\Exception $e) {
    //         \Log::error('Attendance deletion failed', [
    //             'attendance_id' => $attendance->id,
    //             'error' => $e->getMessage(),
    //         ]);

    //         return redirect()
    //             ->back()
    //             ->with('error', __('dashboard.lectures.attendance.attendance_deletion_failed'));
    //     }
    // }

    /**
     * إعادة توليد سجلات الحضور
     */
    // public function regenerate(Request $request, Lecture $lecture)
    // {
    //     // abort_unless(auth()->user()->can('manage-attendance'), 403);

    //     try {
    //         $createdCount = $lecture->generateAttendanceRecords();

    //         return redirect()
    //             ->back()
    //             ->with('success', __('dashboard.lectures.attendance.attendance_regenerated_successfully', ['count' => $createdCount]));

    //     } catch (\Exception $e) {
    //         \Log::error('Attendance regeneration failed', [
    //             'lecture_id' => $lecture->id,
    //             'error' => $e->getMessage(),
    //         ]);

    //         return redirect()
    //             ->back()
    //             ->with('error', __('dashboard.lectures.attendance.attendance_regeneration_failed'));
    //     }
    // }
}