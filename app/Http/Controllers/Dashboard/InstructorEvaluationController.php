<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Lecture;
use App\Models\InstructorEvaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InstructorEvaluationController extends Controller
{
    /**
     * عرض تقييمات المدرب للطلاب في محاضرة معينة
     */
    public function index(Request $request, string $slug)
    {
        $lecture = Lecture::where('slug', $slug)
            ->with(['group', 'instructor', 'instructorEvaluations.student'])
            ->firstOrFail();

        $evaluations = $lecture->instructorEvaluations()
            ->with('student')
            ->orderBy('participation_score', 'desc')
            ->get();

        $stats = [
            'total' => $evaluations->count(),
            'evaluated' => $evaluations->whereNotNull('participation_score')->count(),
            'pending' => $evaluations->whereNull('participation_score')->count(),
            'average_participation' => round($evaluations->avg('participation_score') ?? 0, 2),
            'average_understanding' => round($evaluations->avg('understanding_score') ?? 0, 2),
            'average_homework' => round($evaluations->avg('homework_completion') ?? 0, 2),
            'excellent' => $evaluations->where('participation_score', '>=', 4)->count(),
            'needs_attention' => $evaluations->where('participation_score', '<=', 2)->count(),
        ];

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'lecture' => $lecture,
                    'evaluations' => $evaluations,
                    'stats' => $stats,
                ],
                'message' => __('dashboard.lectures.evaluations.instructors.controller.instructor_evaluations_retrieved_successfully')
            ]);
        }

        return view('dashboard.lectures.evaluations.instructor.index', compact('lecture', 'evaluations', 'stats'));
    }

    /**
     * عرض تقييم طالب معين من المدرب
     */
    public function show(Request $request, string $slug, InstructorEvaluation $evaluation)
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
                'message' => __('dashboard.lectures.evaluations.instructors.controller.instructor_evaluation_retrieved_successfully')
            ]);
        }

        return view('dashboard.lectures.evaluations.instructor.show', compact('lecture', 'evaluation'));
    }

    /**
     * إنشاء أو تحديث تقييم المدرب لطالب
     */
    public function store(Request $request, string $slug)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'participation_score' => 'required|integer|min:1|max:5',
            'understanding_score' => 'required|integer|min:1|max:5',
            'homework_completion' => 'required|integer|min:1|max:5',
            'instructor_notes' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            // نتأكد إن المدرب موجود
            $instructorId = $lecture->instructor_id ?? auth()->id();

            // نتحقق إن التقييم مش موجود بالفعل
            $existingEvaluation = InstructorEvaluation::where('lecture_id', $lecture->id)
                ->where('student_id', $validated['student_id'])
                ->first();

            if ($existingEvaluation) {
                $existingEvaluation->update([
                    'participation_score' => $validated['participation_score'],
                    'understanding_score' => $validated['understanding_score'],
                    'homework_completion' => $validated['homework_completion'],
                    'instructor_notes' => $validated['instructor_notes'] ?? null,
                ]);
                $evaluation = $existingEvaluation;
            } else {
                $evaluation = InstructorEvaluation::create([
                    'lecture_id' => $lecture->id,
                    'instructor_id' => $instructorId,
                    'student_id' => $validated['student_id'],
                    'participation_score' => $validated['participation_score'],
                    'understanding_score' => $validated['understanding_score'],
                    'homework_completion' => $validated['homework_completion'],
                    'instructor_notes' => $validated['instructor_notes'] ?? null,
                ]);
            }

            DB::commit();

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $evaluation,
                    'message' => __('dashboard.lectures.evaluations.instructors.controller.instructor_evaluation_saved_successfully')
                ]);
            }

            return redirect()
                ->route('dashboard.lectures.instructor-evaluations.index', $lecture->slug)
                ->with('success', __('dashboard.lectures.evaluations.instructors.controller.instructor_evaluation_saved_successfully'));

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Instructor evaluation save failed', [
                'lecture_id' => $lecture->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', __('dashboard.lectures.evaluations.instructors.controller.instructor_evaluation_save_failed'));
        }
    }

    /**
     * تحديث تقييم المدرب لطالب
     */
    public function update(Request $request, string $slug, InstructorEvaluation $evaluation)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        if ($evaluation->lecture_id !== $lecture->id) {
            abort(404);
        }

        $validated = $request->validate([
            'participation_score' => 'required|integer|min:1|max:5',
            'understanding_score' => 'required|integer|min:1|max:5',
            'homework_completion' => 'required|integer|min:1|max:5',
            'instructor_notes' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $evaluation->update([
                'participation_score' => $validated['participation_score'],
                'understanding_score' => $validated['understanding_score'],
                'homework_completion' => $validated['homework_completion'],
                'instructor_notes' => $validated['instructor_notes'] ?? null,
            ]);

            DB::commit();

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $evaluation,
                    'message' => __('dashboard.lectures.evaluations.instructors.controller.instructor_evaluation_updated_successfully')
                ]);
            }

            return redirect()
                ->back()
                ->with('success', __('dashboard.lectures.evaluations.instructors.controller.instructor_evaluation_updated_successfully'));

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Instructor evaluation update failed', [
                'evaluation_id' => $evaluation->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', __('dashboard.lectures.evaluations.instructors.controller.instructor_evaluation_update_failed'));
        }
    }

    /**
     * حذف تقييم المدرب لطالب
     */
    public function destroy(Request $request, string $slug, InstructorEvaluation $evaluation)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        if ($evaluation->lecture_id !== $lecture->id) {
            abort(404);
        }

        try {
            $evaluation->delete();

            return redirect()
                ->back()
                ->with('success', __('dashboard.lectures.evaluations.instructors.controller.instructor_evaluation_deleted_successfully'));

        } catch (\Exception $e) {
            \Log::error('Instructor evaluation deletion failed', [
                'evaluation_id' => $evaluation->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', __('dashboard.lectures.evaluations.instructors.controller.instructor_evaluation_deletion_failed'));
        }
    }

    /**
     * تقييم جماعي لكل الطلاب
     */
    public function bulkStore(Request $request, string $slug)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'evaluations' => 'required|array|min:1',
            'evaluations.*.student_id' => 'required|exists:students,id',
            'evaluations.*.participation_score' => 'required|integer|min:1|max:5',
            'evaluations.*.understanding_score' => 'required|integer|min:1|max:5',
            'evaluations.*.homework_completion' => 'required|integer|min:1|max:5',
            'evaluations.*.instructor_notes' => 'nullable|string|max:1000',
        ]);

        try {
            DB::beginTransaction();

            $instructorId = $lecture->instructor_id ?? auth()->id();
            $savedCount = 0;

            foreach ($validated['evaluations'] as $evalData) {
                $existingEvaluation = InstructorEvaluation::where('lecture_id', $lecture->id)
                    ->where('student_id', $evalData['student_id'])
                    ->first();

                if ($existingEvaluation) {
                    $existingEvaluation->update([
                        'participation_score' => $evalData['participation_score'],
                        'understanding_score' => $evalData['understanding_score'],
                        'homework_completion' => $evalData['homework_completion'],
                        'instructor_notes' => $evalData['instructor_notes'] ?? null,
                    ]);
                } else {
                    InstructorEvaluation::create([
                        'lecture_id' => $lecture->id,
                        'instructor_id' => $instructorId,
                        'student_id' => $evalData['student_id'],
                        'participation_score' => $evalData['participation_score'],
                        'understanding_score' => $evalData['understanding_score'],
                        'homework_completion' => $evalData['homework_completion'],
                        'instructor_notes' => $evalData['instructor_notes'] ?? null,
                    ]);
                }

                $savedCount++;
            }

            DB::commit();

            return redirect()
                ->back()
                ->with('success', __('dashboard.lectures.evaluations.instructors.controller.bulk_evaluations_saved_successfully', ['count' => $savedCount]));

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Bulk instructor evaluation save failed', [
                'lecture_id' => $lecture->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', __('dashboard.lectures.evaluations.instructors.controller.bulk_evaluations_save_failed'));
        }
    }
}