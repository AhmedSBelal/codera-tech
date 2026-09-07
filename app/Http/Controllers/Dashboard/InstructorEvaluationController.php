<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\GroupMember;
use App\Models\InstructorEvaluation;
use App\Models\Lecture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InstructorEvaluationController extends Controller
{
    /**
     * Display a listing of instructor evaluations
     */
    public function index(Request $request, string $slug)
    {
        $lecture = Lecture::where('slug', $slug)
            ->with(['group', 'instructor', 'instructorEvaluations.student'])
            ->firstOrFail();

        $evaluations = $lecture->instructorEvaluations()
            ->with('student')
            ->orderBy('created_at', 'desc')
            ->get();

        // نجيب كل الطلاب النشطين في الجروب
        $students = GroupMember::where('group_id', $lecture->group_id)
            ->where('status', 'active')
            ->with('student')
            ->get();

        // الطلاب اللي لسه معندهمش تقييم
        $evaluatedStudentIds = $evaluations->pluck('student_id')->toArray();
        $pendingStudents = $students->reject(function ($member) use ($evaluatedStudentIds) {
            return in_array($member->student_id, $evaluatedStudentIds);
        });

        $stats = [
            'total' => $students->count(),
            'evaluated' => $evaluations->count(),
            'pending' => $students->count() - $evaluations->count(),
            'evaluation_rate' => $students->count() > 0
                ? round(($evaluations->count() / $students->count()) * 100)
                : 0,
            'avg_participation' => round($evaluations->avg('participation_score') ?? 0, 1),
            'avg_understanding' => round($evaluations->avg('understanding_score') ?? 0, 1),
            'avg_homework' => round($evaluations->avg('homework_completion') ?? 0, 1),
        ];

        return view('dashboard.lectures.evaluations.instructor.index', compact('lecture', 'evaluations', 'stats', 'students', 'pendingStudents'));
    }

    /**
     * Store a newly created evaluation
     */
    public function store(Request $request, string $slug)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'participation_score' => 'required|integer|min:1|max:5',
            'understanding_score' => 'required|integer|min:1|max:5',
            'homework_completion' => 'required|integer|min:1|max:5',
            'instructor_notes' => 'required|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            // نتأكد إن التقييم مش موجود بالفعل (يطابق الـ unique constraint)
            $exists = InstructorEvaluation::where('lecture_id', $lecture->id)
                ->where('instructor_id', $lecture->instructor_id)
                ->where('student_id', $validated['student_id'])
                ->first();

            if ($exists) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => __('dashboard.lectures.evaluations.instructors.controller.evaluation_already_exists'),
                    ], 422);
                }

                return back()
                    ->withInput()
                    ->with('error', __('dashboard.lectures.evaluations.instructors.controller.evaluation_already_exists'));
            }

            $evaluation = InstructorEvaluation::create([
                'lecture_id' => $lecture->id,
                'instructor_id' => $lecture->instructor_id,
                'student_id' => $validated['student_id'],
                'participation_score' => $validated['participation_score'],
                'understanding_score' => $validated['understanding_score'],
                'homework_completion' => $validated['homework_completion'],
                'instructor_notes' => $validated['instructor_notes'],
            ]);

            DB::commit();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => __('dashboard.lectures.evaluations.instructors.controller.evaluation_created_successfully'),
                    'evaluation' => $evaluation->load('student'),
                ]);
            }

            return redirect()
                ->route('dashboard.lectures.instructor-evaluations.index', $lecture->slug)
                ->with('success', __('dashboard.lectures.evaluations.instructors.controller.evaluation_created_successfully'));

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Instructor evaluation creation failed', [
                'lecture_id' => $lecture->id,
                'error' => $e->getMessage(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.lectures.evaluations.instructors.controller.evaluation_creation_failed'),
                ], 500);
            }

            return back()
                ->withInput()
                ->with('error', __('dashboard.lectures.evaluations.instructors.controller.evaluation_creation_failed'));
        }
    }

    /**
     * Update the specified evaluation
     */
    public function update(Request $request, string $slug, $evaluationId)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        $evaluation = InstructorEvaluation::where('lecture_id', $lecture->id)
            ->where('id', $evaluationId)
            ->firstOrFail();

        $validated = $request->validate([
            'participation_score' => 'required|integer|min:1|max:5',
            'understanding_score' => 'required|integer|min:1|max:5',
            'homework_completion' => 'required|integer|min:1|max:5',
            'instructor_notes' => 'required|string|max:1000',
        ]);

        try {
            $evaluation->update([
                'participation_score' => $validated['participation_score'],
                'understanding_score' => $validated['understanding_score'],
                'homework_completion' => $validated['homework_completion'],
                'instructor_notes' => $validated['instructor_notes'],
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => __('dashboard.lectures.evaluations.instructors.controller.evaluation_updated_successfully'),
                    'evaluation' => $evaluation->fresh('student'),
                ]);
            }

            return redirect()
                ->route('dashboard.lectures.instructor-evaluations.index', $lecture->slug)
                ->with('success', __('dashboard.lectures.evaluations.instructors.controller.evaluation_updated_successfully'));

        } catch (\Exception $e) {
            \Log::error('Instructor evaluation update failed', [
                'evaluation_id' => $evaluation->id,
                'error' => $e->getMessage(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.lectures.evaluations.instructors.controller.evaluation_update_failed'),
                ], 500);
            }

            return back()
                ->withInput()
                ->with('error', __('dashboard.lectures.evaluations.instructors.controller.evaluation_update_failed'));
        }
    }
}
