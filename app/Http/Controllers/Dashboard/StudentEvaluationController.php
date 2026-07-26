<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Lecture;
use App\Models\StudentEvaluation;
use App\Models\GroupMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentEvaluationController extends Controller
{
    /**
     * Display a listing of student evaluations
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

        // نجيب كل الطلاب النشطين في الجروب
        $students = GroupMember::where('group_id', $lecture->group_id)
            ->where('status', 'active')
            ->with('student')
            ->get();

        $stats = [
            'total' => $evaluations->count(),
            'submitted' => $evaluations->whereNotNull('submitted_at')->count(),
            'pending' => $evaluations->whereNull('submitted_at')->count(),
            'submission_rate' => $evaluations->count() > 0 
                ? round(($evaluations->whereNotNull('submitted_at')->count() / $evaluations->count()) * 100) 
                : 0,
            'avg_clarity' => round($evaluations->whereNotNull('submitted_at')->avg('clarity_score') ?? 0, 1),
            'avg_engagement' => round($evaluations->whereNotNull('submitted_at')->avg('engagement_score') ?? 0, 1),
            'avg_overall' => round($evaluations->whereNotNull('submitted_at')->avg('overall_satisfaction') ?? 0, 1),
        ];

        return view('dashboard.lectures.evaluations.students.index', compact('lecture', 'evaluations', 'stats', 'students'));
    }

    /**
     * Store a newly created evaluation
     */
    public function store(Request $request, string $slug)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'clarity_score' => 'required|integer|min:1|max:5',
            'engagement_score' => 'required|integer|min:1|max:5',
            'time_management_score' => 'required|integer|min:1|max:5',
            'overall_satisfaction' => 'required|integer|min:1|max:5',
            'student_feedback' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            // نتأكد إن التقييم مش موجود بالفعل
            $exists = StudentEvaluation::where('lecture_id', $lecture->id)
                ->where('student_id', $validated['student_id'])
                ->first();

            if ($exists) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => __('dashboard.lectures.evaluations.students.controller.evaluation_already_exists'),
                    ], 422);
                }

                return back()
                    ->withInput()
                    ->with('error', __('dashboard.lectures.evaluations.students.controller.evaluation_already_exists'));
            }

            $evaluation = StudentEvaluation::create([
                'lecture_id' => $lecture->id,
                'student_id' => $validated['student_id'],
                'instructor_id' => $lecture->instructor_id,
                'clarity_score' => $validated['clarity_score'],
                'engagement_score' => $validated['engagement_score'],
                'time_management_score' => $validated['time_management_score'],
                'overall_satisfaction' => $validated['overall_satisfaction'],
                'student_feedback' => $validated['student_feedback'] ?? null,
                'submitted_at' => now(),
            ]);

            DB::commit();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => __('dashboard.lectures.evaluations.students.controller.evaluation_created_successfully'),
                    'evaluation' => $evaluation->load('student'),
                ]);
            }

            return redirect()
                ->route('dashboard.lectures.student-evaluations.index', $lecture->slug)
                ->with('success', __('dashboard.lectures.evaluations.students.controller.evaluation_created_successfully'));

        } catch (\Exception $e) {
            DB::rollBack();
            
            \Log::error('Student evaluation creation failed', [
                'lecture_id' => $lecture->id,
                'error' => $e->getMessage(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.lectures.evaluations.students.controller.evaluation_creation_failed'),
                ], 500);
            }

            return back()
                ->withInput()
                ->with('error', __('dashboard.lectures.evaluations.students.controller.evaluation_creation_failed'));
        }
    }

    /**
     * Update the specified evaluation
     */
    public function update(Request $request, string $slug, $evaluationId)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        $evaluation = StudentEvaluation::where('lecture_id', $lecture->id)
            ->where('id', $evaluationId)
            ->firstOrFail();

        $validated = $request->validate([
            'clarity_score' => 'required|integer|min:1|max:5',
            'engagement_score' => 'required|integer|min:1|max:5',
            'time_management_score' => 'required|integer|min:1|max:5',
            'overall_satisfaction' => 'required|integer|min:1|max:5',
            'student_feedback' => 'nullable|string|max:1000',
        ]);

        try {
            $evaluation->update([
                'clarity_score' => $validated['clarity_score'],
                'engagement_score' => $validated['engagement_score'],
                'time_management_score' => $validated['time_management_score'],
                'overall_satisfaction' => $validated['overall_satisfaction'],
                'student_feedback' => $validated['student_feedback'] ?? null,
                'submitted_at' => now(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => __('dashboard.lectures.evaluations.students.controller.evaluation_updated_successfully'),
                    'evaluation' => $evaluation->fresh('student'),
                ]);
            }

            return redirect()
                ->route('dashboard.lectures.student-evaluations.index', $lecture->slug)
                ->with('success', __('dashboard.lectures.evaluations.students.controller.evaluation_updated_successfully'));

        } catch (\Exception $e) {
            \Log::error('Student evaluation update failed', [
                'evaluation_id' => $evaluation->id,
                'error' => $e->getMessage(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.lectures.evaluations.students.controller.evaluation_update_failed'),
                ], 500);
            }

            return back()
                ->withInput()
                ->with('error', __('dashboard.lectures.evaluations.students.controller.evaluation_update_failed'));
        }
    }

    /**
     * Regenerate evaluation token
     */
    public function regenerateToken(string $slug, $evaluationId)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        $evaluation = StudentEvaluation::where('lecture_id', $lecture->id)
            ->where('id', $evaluationId)
            ->firstOrFail();

        try {
            $newToken = $evaluation->regenerateToken();

            return back()->with('success', __('dashboard.lectures.evaluations.students.controller.token_regenerated_successfully'));

        } catch (\Exception $e) {
            \Log::error('Token regeneration failed', [
                'evaluation_id' => $evaluation->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', __('dashboard.lectures.evaluations.students.controller.token_regeneration_failed'));
        }
    }
}