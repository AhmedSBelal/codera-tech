<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Lecture;
use App\Models\StudentEvaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentEvaluationController extends Controller
{
    /**
     * عرض تقييمات الطلاب لمحاضرة معينة
     */
    public function index(Request $request, string $slug)
    {
        $lecture = Lecture::where('slug', $slug)
            ->with(['group', 'instructor', 'studentEvaluations.student'])
            ->firstOrFail();

        $evaluations = $lecture->studentEvaluations()
            ->with('student')
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total' => $evaluations->count(),
            'submitted' => $evaluations->whereNotNull('submitted_at')->count(),
            'pending' => $evaluations->whereNull('submitted_at')->count(),
            'average_clarity' => round($evaluations->whereNotNull('submitted_at')->avg('clarity_score') ?? 0, 2),
            'average_engagement' => round($evaluations->whereNotNull('submitted_at')->avg('engagement_score') ?? 0, 2),
            'average_time_management' => round($evaluations->whereNotNull('submitted_at')->avg('time_management_score') ?? 0, 2),
            'average_overall' => round($evaluations->whereNotNull('submitted_at')->avg('overall_satisfaction') ?? 0, 2),
        ];

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'lecture' => $lecture,
                    'evaluations' => $evaluations,
                    'stats' => $stats,
                ],
                'message' => __('dashboard.lectures.evaluations.students.controller.student_evaluations_retrieved_successfully')
            ]);
        }

        return view('dashboard.lectures.evaluations.students.index', compact('lecture', 'evaluations', 'stats'));
    }

    /**
     * عرض تقييم طالب معين
     */
    public function show(Request $request, string $slug, StudentEvaluation $evaluation)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        if ($evaluation->lecture_id !== $lecture->id) {
            abort(404);
        }

        $evaluation->load(['student', 'instructor']);

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $evaluation,
                'message' => __('dashboard.lectures.evaluations.students.controller.student_evaluation_retrieved_successfully')
            ]);
        }

        return view('dashboard.lectures.evaluations.students.show', compact('lecture', 'evaluation'));
    }

    /**
     * إرسال تقييم من الطالب (عبر token)
     */
    public function submit(Request $request, string $token)
    {
        $evaluation = StudentEvaluation::where('evaluation_token', $token)
            ->whereNull('submitted_at')
            ->firstOrFail();

        // التحقق من صلاحية الـ token
        if ($evaluation->token_expires_at && $evaluation->token_expires_at->isPast()) {
            return redirect()
                ->back()
                ->with('error', __('dashboard.lectures.evaluations.students.controller.token_expired'));
        }

        $validated = $request->validate([
            'clarity_score' => 'required|integer|min:1|max:5',
            'engagement_score' => 'required|integer|min:1|max:5',
            'time_management_score' => 'required|integer|min:1|max:5',
            'overall_satisfaction' => 'required|integer|min:1|max:5',
            'student_feedback' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $evaluation->submit(
                [
                    'clarity_score' => $validated['clarity_score'],
                    'engagement_score' => $validated['engagement_score'],
                    'time_management_score' => $validated['time_management_score'],
                    'overall_satisfaction' => $validated['overall_satisfaction'],
                ],
                $validated['student_feedback'] ?? null
            );

            DB::commit();

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => __('dashboard.lectures.evaluations.students.controller.evaluation_submitted_successfully')
                ]);
            }

            return redirect()
                ->route('evaluation.thank-you')
                ->with('success', __('dashboard.lectures.evaluations.students.controller.evaluation_submitted_successfully'));

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Student evaluation submission failed', [
                'evaluation_id' => $evaluation->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', __('dashboard.lectures.evaluations.students.controller.evaluation_submission_failed'));
        }
    }

    /**
     * إعادة توليد token لتقييم طالب
     */
    public function regenerateToken(Request $request, string $slug, StudentEvaluation $evaluation)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        if ($evaluation->lecture_id !== $lecture->id) {
            abort(404);
        }

        $newToken = $evaluation->regenerateToken();

        return redirect()
            ->back()
            ->with('success', __('dashboard.lectures.evaluations.students.controller.token_regenerated_successfully'));
    }

    /**
     * حذف تقييم طالب
     */
    public function destroy(Request $request, string $slug, StudentEvaluation $evaluation)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        if ($evaluation->lecture_id !== $lecture->id) {
            abort(404);
        }

        try {
            $evaluation->delete();

            return redirect()
                ->back()
                ->with('success', __('dashboard.lectures.evaluations.students.controller.student_evaluations_deleted_successfully'));

        } catch (\Exception $e) {
            \Log::error('Student evaluation deletion failed', [
                'evaluation_id' => $evaluation->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', __('dashboard.lectures.evaluations.students.controller.student_evaluation_deletion_failed'));
        }
    }

    /**
     * عرض نموذج التقييم العام (للطلاب)
     */
    public function showPublicForm(Request $request, string $token)
    {
        $evaluation = StudentEvaluation::where('evaluation_token', $token)
            ->with(['lecture.group', 'instructor', 'student'])
            ->firstOrFail();

        // التحقق من صلاحية الـ token
        if ($evaluation->token_expires_at && $evaluation->token_expires_at->isPast()) {
            return view('evaluation.expired', compact('evaluation'));
        }

        // لو التقييم اتقدم بالفعل
        if ($evaluation->submitted_at) {
            return view('evaluation.already-submitted', compact('evaluation'));
        }

        return view('evaluation.form', compact('evaluation'));
    }

}