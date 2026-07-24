<?php
namespace App\Http\Controllers\Dashboard;

use App\Enums\LectureStatus;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\InstructorEvaluation;
use App\Models\Lecture;
use App\Models\Student;
use App\Models\StudentEvaluation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LectureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        abort_unless(auth()->user()->can(\App\Enums\Permission::VIEW_LECTURES->value), 403);

        $validated = $request->validate([
            'group_id' => 'nullable|integer|exists:groups,id',
            'instructor_id' => 'nullable|integer|exists:users,id',
            'status' => ['nullable', Rule::in(['scheduled', 'delivered', 'cancelled', 'postponed'])],
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'per_page' => 'nullable|integer|min:10|max:100'
        ]);

        // ✅ تحميل العلاقات المطلوبة
        $query = Lecture::with([
            'group.course',
            'instructor',
            'attendances'
        ]);

        // Filter by group
        if (isset($validated['group_id'])) {
            $query->where('group_id', $validated['group_id']);
        }

        // Filter by instructor
        if (isset($validated['instructor_id'])) {
            $query->where('instructor_id', $validated['instructor_id']);
        }

        // ✅ Filter by status (باستخدام الـ enum)
        if (isset($validated['status'])) {
            $query->where('status', LectureStatus::from($validated['status']));
        }

        // Filter by date range
        if (isset($validated['date_from'])) {
            $query->where('date', '>=', $validated['date_from']);
        }

        if (isset($validated['date_to'])) {
            $query->where('date', '<=', $validated['date_to']);
        }

        // Search
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->whereHas('group', function ($groupQuery) use ($search) {
                    $groupQuery->where('code', 'like', "%{$search}%");
                })
                    ->orWhereHas('group.course.translations', function ($courseQuery) use ($search) {
                        $courseQuery->where('field_name', 'title')
                            ->where('field_value', 'like', "%{$search}%");
                    });
            });
        }

        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;

        $lectures = $query->orderBy('date', 'desc')
            ->orderBy('start_time')
            ->paginate($perPage)
            ->withQueryString();

        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $lectures,
                'message' => __('messages.lectures_retrieved_successfully')
            ]);
        }

        // ✅ نجيب الجروبات مع الكورس عشان نعرض الاسم في الـ dropdown
        $groups = Group::with('course.translations')
            ->select('id', 'code', 'course_id')
            ->orderBy('code')
            ->get();

        $instructors = User::whereHas('roles', function ($query) {
            $query->where('name', 'instructor');
        })->orderBy('name')->get();

        return view('dashboard.lectures.index', compact('lectures', 'groups', 'instructors'));
    }
    // public function index(Request $request)
    // {

    //     abort_unless(auth()->user()->can(\App\Enums\Permission::VIEW_LECTURES->value), 403);

    //     // Validate the request input first
    //     $validated = $request->validate([
    //         'group_id' => 'nullable|integer|exists:groups,id',
    //         'instructor_id' => 'nullable|integer|exists:users,id',
    //         'status' => 'nullable|in:delivered,upcoming,past',
    //         'date_from' => 'nullable|date',
    //         'date_to' => 'nullable|date|after_or_equal:date_from',
    //         'per_page' => 'nullable|integer|min:10|max:100'
    //     ]);

    //     $query = Lecture::with(['group', 'instructor']);

    //     // Filter by group
    //     if (isset($validated['group_id'])) {
    //         $query->where('group_id', $validated['group_id']);
    //     }

    //     // Filter by instructor
    //     if (isset($validated['instructor_id'])) {
    //         $query->where('instructor_id', $validated['instructor_id']);
    //     }

    //     // Filter by status
    //     if (isset($validated['status'])) {
    //         if ($validated['status'] === 'delivered') {
    //             $query->delivered();
    //         } elseif ($validated['status'] === 'upcoming') {
    //             $query->upcoming();
    //         } elseif ($validated['status'] === 'past') {
    //             $query->past();
    //         }
    //     }

    //     // Filter by date range
    //     if (isset($validated['date_from'])) {
    //         $query->where('date', '>=', $validated['date_from']);
    //     }

    //     if (isset($validated['date_to'])) {
    //         $query->where('date', '<=', $validated['date_to']);
    //     }

    //      // Search
    //     if ($request->filled('search')) {
    //         $search = trim($request->search);

    //         $query->whereHas('group', function ($groupQuery) use ($search) {
    //             $groupQuery->where('code', 'like', "%{$search}%");
    //         });
    //     }

    //     $perPage = $request->get('per_page', 10);
    //     $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;
    //     $lectures = $query->orderBy('date')
    //         ->orderBy('start_time')
    //         ->paginate($perPage);

    //     // Return JSON for API requests, view for web requests
    //     if ($request->expectsJson() || $request->wantsJson()) {
    //         return response()->json([
    //             'success' => true,
    //             'data' => $lectures,
    //             'message' => __('messages.lectures_retrieved_successfully')
    //         ]);
    //     }

    //     $groups = Group::select('id', 'code')->get();
    //     // dd($groups);
    //     // dd($groups->select('code'));
    //     $instructors = User::whereHas('roles', function ($query) {
    //         $query->where('name', 'instructor');
    //     })->get();

    //     return view('dashboard.lectures.index', compact('lectures', 'groups', 'instructors'));
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $groups = Group::all();
        $instructors = User::whereHas('roles', function ($query) {
            $query->where('name', 'instructor');
        })->get();

        return view('dashboard.lectures.create', compact('groups', 'instructors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            // تحقق من وجود البيانات المطلوبة
            if (!$request->has('group_id') || !$request->has('lecture_number')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Missing required fields',
                    'errors' => 'Group ID and Lecture Number are required'
                ], 400);
            }

            $validated = $request->validate([
                'group_id' => 'required|exists:groups,id',
                'lecture_number' => [
                    'required',
                    'integer',
                    'min:1',
                    Rule::unique('lectures')->where(function ($query) use ($request) {
                        return $query->where('group_id', $request->group_id);
                    })
                ],
                'date' => 'required|date|after_or_equal:today',
                'start_time' => 'required|date_format:H:i',
                'end_time' => 'required|date_format:H:i|after:start_time',
                'instructor_id' => 'nullable|exists:users,id',
                'topics_covered' => 'nullable|string|max:1000',
                'delivered' => 'sometimes|boolean',
                'enable_evaluations' => 'sometimes|boolean',
                'evaluations' => 'required|array',
                'evaluations.*.participation_score' => 'required|integer|min:1|max:5',
                'evaluations.*.understanding_score' => 'required|integer|min:1|max:5',
                'evaluations.*.homework_completion' => 'required|integer|min:1|max:5',
                'evaluations.*.instructor_notes' => 'required|string|max:1000',
            ]);

            // تحويل القيم المنطقية إلى قيم boolean حقيقية
            $validated['delivered'] = isset($validated['delivered']) ? (bool) $validated['delivered'] : false;
            $validated['enable_evaluations'] = isset($validated['enable_evaluations']) ? (bool) $validated['enable_evaluations'] : false;

            // استخدام transaction لضمان تنفيذ جميع العمليات أو لا شيء
            DB::beginTransaction();

            // إنشاء المحاضرة
            $lecture = Lecture::create($validated);

            // إذا تم تفعيل التقييمات والمحاضرة marked as delivered
            if ($validated['enable_evaluations'] && $validated['delivered'] && isset($validated['evaluations'])) {

                // تعيين معرف المحاضر إذا لم يتم توفيره
                if (!$lecture->instructor_id && auth()->check() && auth()->user()->hasRole('instructor')) {
                    $lecture->update(['instructor_id' => auth()->id()]);
                }

                // إنشاء تقييمات المحاضر للطلاب
                foreach ($validated['evaluations'] as $studentId => $evaluation) {
                    // إنشاء تقييم فقط إذا تم توفير درجة واحدة على الأقل
                    if (
                        isset($evaluation['participation_score']) ||
                        isset($evaluation['understanding_score']) ||
                        isset($evaluation['homework_completion'])
                    ) {

                        InstructorEvaluation::create([
                            'lecture_id' => $lecture->id,
                            'instructor_id' => $lecture->instructor_id ?: auth()->id(),
                            'student_id' => $studentId,
                            'participation_score' => $evaluation['participation_score'] ?? null,
                            'understanding_score' => $evaluation['understanding_score'] ?? null,
                            'homework_completion' => $evaluation['homework_completion'] ?? null,
                            'instructor_notes' => $evaluation['instructor_notes'] ?? null,
                        ]);
                    }
                }

                // إنشاء رموز تقييم للطلاب لتقييم المحاضر
                $students = $lecture->group->activeMembers()->with('student')->get();

                foreach ($students as $member) {
                    $student = $member->student;

                    // إنشاء رمز فريد لكل طالب
                    $token = Str::random(60);

                    // حفظ الرمز في جدول تقييمات الطلاب مع توفير قيم افتراضية للحقول المطلوبة
                    StudentEvaluation::create([
                        'lecture_id' => $lecture->id,
                        'student_id' => $student->id,
                        'instructor_id' => $lecture->instructor_id,
                        'evaluation_token' => $token,
                        'token_expires_at' => now()->addDays(7), // الرمز ينتهي بعد 7 أيام
                        // توفير قيم افتراضية للحقول المطلوبة
                        'clarity_score' => null,
                        'engagement_score' => null,
                        'time_management_score' => null,
                        'overall_satisfaction' => null,
                        'student_feedback' => null,
                    ]);
                }
            }

            DB::commit();

            $response = [
                'success' => true,
                'data' => $lecture,
                'message' => __('dashboard.lectures.controller.lecture_created_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.lectures.show', $lecture->id)
                ->with('success', $response['message']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();

            // إرجاع أخطاء التحقق
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();

            // تسجيل الخطأ للتصحيح
            \Log::error('Lecture creation failed: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());

            $response = [
                'success' => false,
                'message' => __('dashboard.lectures.controller.lecture_creation_failed'),
                'error' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $response['message'] . ': ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, Lecture $lecture)
    {

        $lecture->load([
            'group.course.translations',
            'group.activeMembers.student',
            'instructor',
            'creator',
            'updater',
            'attendances',
            'instructorEvaluations.student',
            'studentEvaluations.student',
        ]);

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $lecture,
                'message' => __('dashboard.lectures.controller.lecture_retrieved_successfully')
            ]);
        }

        return view('dashboard.lectures.show', compact('lecture'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lecture $lecture)
    {
        $groups = Group::all();
        $instructors = User::whereHas('roles', function ($query) {
            $query->where('name', 'instructor');
        })->get();

        return view('dashboard.lectures.edit', compact('lecture', 'groups', 'instructors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $slug)
{
    $lecture = Lecture::where('slug', $slug)->firstOrFail();

    $validated = $request->validate([
        'group_id' => 'required|exists:groups,id',
        'lecture_number' => [
            'required',
            'integer',
            'min:1',
            Rule::unique('lectures')->where(function ($query) use ($request) {
                return $query->where('group_id', $request->group_id);
            })->ignore($lecture->id)
        ],
        'date' => 'required|date',
        'start_time' => 'required|date_format:H:i',
        'end_time' => 'required|date_format:H:i|after:start_time',
        'instructor_id' => 'nullable|exists:users,id',
        'status' => ['required', Rule::in(['scheduled', 'delivered', 'cancelled', 'postponed'])],
        'room' => 'nullable|string|max:255',
        'meeting_link' => 'nullable|url|max:500',
        'topics_covered' => 'nullable|string|max:5000',
        'notes' => 'nullable|string|max:2000',
        'cancel_reason' => 'nullable|required_if:status,cancelled|string|max:1000',
        
        // Attendance
        'attendances' => 'nullable|array',
        'attendances.*.status' => ['nullable', Rule::in(['present', 'absent', 'late', 'excused'])],
        'attendances.*.notes' => 'nullable|string|max:500',
        
        // Instructor Evaluations
        'instructor_evaluations' => 'nullable|array',
        'instructor_evaluations.*.participation_score' => 'nullable|integer|min:1|max:5',
        'instructor_evaluations.*.understanding_score' => 'nullable|integer|min:1|max:5',
        'instructor_evaluations.*.homework_completion' => 'nullable|integer|min:1|max:5',
        'instructor_evaluations.*.instructor_notes' => 'nullable|string|max:1000',
    ]);

    try {
        DB::beginTransaction();

        // 1. Update Lecture
        $lecture->update([
            'group_id' => $validated['group_id'],
            'lecture_number' => $validated['lecture_number'],
            'date' => $validated['date'],
            'start_time' => $validated['start_time'],
            'end_time' => $validated['end_time'],
            'instructor_id' => $validated['instructor_id'] ?? null,
            'status' => $validated['status'],
            'room' => $validated['room'] ?? null,
            'meeting_link' => $validated['meeting_link'] ?? null,
            'topics_covered' => $validated['topics_covered'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'cancel_reason' => $validated['status'] === 'cancelled' ? ($validated['cancel_reason'] ?? null) : null,
            'updated_by' => auth()->id(),
        ]);

        // 2. Save Attendance
        if (!empty($validated['attendances'])) {
            foreach ($validated['attendances'] as $studentId => $data) {
                if (empty($data['status'])) continue;
                
                $lecture->attendances()->updateOrCreate(
                    ['student_id' => $studentId],
                    [
                        'status' => $data['status'],
                        'notes' => $data['notes'] ?? null,
                        'marked_by' => auth()->id(),
                    ]
                );
            }
        }

        // 3. Save Instructor Evaluations
        if (!empty($validated['instructor_evaluations'])) {
            foreach ($validated['instructor_evaluations'] as $studentId => $data) {
                // لو كل الحقول فاضية، نتخطى
                if (empty($data['participation_score']) && 
                    empty($data['understanding_score']) && 
                    empty($data['homework_completion'])) {
                    continue;
                }
                
                $lecture->instructorEvaluations()->updateOrCreate(
                    ['student_id' => $studentId],
                    [
                        'instructor_id' => $lecture->instructor_id ?? auth()->id(),
                        'participation_score' => $data['participation_score'] ?? null,
                        'understanding_score' => $data['understanding_score'] ?? null,
                        'homework_completion' => $data['homework_completion'] ?? null,
                        'instructor_notes' => $data['instructor_notes'] ?? null,
                    ]
                );
            }
        }

        DB::commit();

        return redirect()
            ->route('dashboard.lectures.show', $lecture->slug)
            ->with('success', __('dashboard.lectures.controller.lecture_updated_successfully'));

    } catch (\Exception $e) {
        DB::rollBack();

        \Log::error('Lecture update failed', [
            'lecture_id' => $lecture->id,
            'error' => $e->getMessage(),
        ]);

        return redirect()
            ->back()
            ->withInput()
            ->with('error', __('dashboard.lectures.controller.lecture_update_failed'));
    }
}
    // public function update(Request $request, string $id)
    // {
    //     $lecture = Lecture::findOrFail($id);

    //     $validated = $request->validate([
    //         'group_id' => 'required|exists:groups,id',
    //         'lecture_number' => [
    //             'required',
    //             'integer',
    //             'min:1',
    //             Rule::unique('lectures')->where(function ($query) use ($request) {
    //                 return $query->where('group_id', $request->group_id);
    //             })->ignore($lecture->id)
    //         ],
    //         'date' => 'required|date',
    //         'start_time' => 'required|date_format:H:i',
    //         'end_time' => 'required|date_format:H:i|after:start_time',
    //         'instructor_id' => 'nullable|exists:users,id',
    //         'topics_covered' => 'nullable|string|max:1000',
    //         'delivered' => 'boolean',
    //         'enable_evaluations' => 'sometimes|boolean',
    //         'evaluations' => 'required_if:enable_evaluations,true|array',
    //         'evaluations.*.participation_score' => 'required_if:enable_evaluations,true|integer|min:1|max:5',
    //         'evaluations.*.understanding_score' => 'required_if:enable_evaluations,true|integer|min:1|max:5',
    //         'evaluations.*.homework_completion' => 'required_if:enable_evaluations,true|integer|min:1|max:5',
    //         'evaluations.*.instructor_notes' => 'required_if:enable_evaluations,true|string|max:1000',
    //     ]);

    //     try {
    //         // Convert boolean values to actual boolean
    //         $validated['delivered'] = isset($validated['delivered']) ? (bool) $validated['delivered'] : false;
    //         $validated['enable_evaluations'] = isset($validated['enable_evaluations']) ? (bool) $validated['enable_evaluations'] : false;

    //         // Use transaction to ensure all operations are executed or none
    //         DB::beginTransaction();

    //         // Update the lecture
    //         $lecture->update($validated);

    //         // If evaluations are enabled and lecture is marked as delivered
    //         if ($validated['enable_evaluations'] && $validated['delivered'] && isset($validated['evaluations'])) {
    //             // Set instructor ID if not provided
    //             if (!$lecture->instructor_id && auth()->check() && auth()->user()->hasRole('instructor')) {
    //                 $lecture->update(['instructor_id' => auth()->id()]);
    //             }

    //             // Update or create instructor evaluations for students
    //             foreach ($validated['evaluations'] as $studentId => $evaluation) {
    //                 // Check if evaluation already exists
    //                 $existingEvaluation = InstructorEvaluation::where('lecture_id', $lecture->id)
    //                     ->where('student_id', $studentId)
    //                     ->first();

    //                 $evaluationData = [
    //                     'lecture_id' => $lecture->id,
    //                     'instructor_id' => $lecture->instructor_id ?: auth()->id(),
    //                     'student_id' => $studentId,
    //                     'participation_score' => $evaluation['participation_score'] ?? null,
    //                     'understanding_score' => $evaluation['understanding_score'] ?? null,
    //                     'homework_completion' => $evaluation['homework_completion'] ?? null,
    //                     'instructor_notes' => $evaluation['instructor_notes'] ?? null,
    //                 ];

    //                 if ($existingEvaluation) {
    //                     $existingEvaluation->update($evaluationData);
    //                 } else {
    //                     InstructorEvaluation::create($evaluationData);
    //                 }
    //             }

    //             // Check if student evaluations exist, if not create them
    //             $students = $lecture->group->activeMembers()->with('student')->get();
    //             $existingStudentEvaluations = StudentEvaluation::where('lecture_id', $lecture->id)
    //                 ->pluck('student_id')
    //                 ->toArray();

    //             foreach ($students as $member) {
    //                 $student = $member->student;

    //                 // Create evaluation token only if it doesn't exist
    //                 if (!in_array($student->id, $existingStudentEvaluations)) {
    //                     $token = Str::random(60);

    //                     StudentEvaluation::create([
    //                         'lecture_id' => $lecture->id,
    //                         'student_id' => $student->id,
    //                         'instructor_id' => $lecture->instructor_id,
    //                         'evaluation_token' => $token,
    //                         'token_expires_at' => now()->addDays(7), // Token expires after 7 days
    //                         // Provide default values for required fields
    //                         'clarity_score' => null,
    //                         'engagement_score' => null,
    //                         'time_management_score' => null,
    //                         'overall_satisfaction' => null,
    //                         'student_feedback' => null,
    //                     ]);
    //                 }
    //             }
    //         }

    //         DB::commit();

    //         $response = [
    //             'success' => true,
    //             'data' => $lecture,
    //             'message' => __('dashboard.lectures.controller.lecture_updated_successfully')
    //         ];

    //         // Return JSON for API requests, redirect for web requests
    //         if ($request->expectsJson() || $request->wantsJson()) {
    //             return response()->json($response);
    //         }

    //         return redirect()
    //             ->route('dashboard.lectures.show', $lecture->id)
    //             ->with('success', $response['message']);

    //     } catch (\Illuminate\Validation\ValidationException $e) {
    //         DB::rollBack();

    //         // Return validation errors
    //         if ($request->expectsJson() || $request->wantsJson()) {
    //             return response()->json([
    //                 'success' => false,
    //                 'message' => 'Validation failed',
    //                 'errors' => $e->errors()
    //             ], 422);
    //         }

    //         return redirect()
    //             ->back()
    //             ->withInput()
    //             ->withErrors($e->errors());

    //     } catch (\Exception $e) {
    //         DB::rollBack();

    //         // Log the error for debugging
    //         \Log::error('Lecture update failed: ' . $e->getMessage());
    //         \Log::error('Stack trace: ' . $e->getTraceAsString());

    //         $response = [
    //             'success' => false,
    //             'message' => __('dashboard.lectures.controller.lecture_update_failed'),
    //             'error' => $e->getMessage()
    //         ];

    //         if ($request->expectsJson() || $request->wantsJson()) {
    //             return response()->json($response, 500);
    //         }

    //         return redirect()
    //             ->back()
    //             ->withInput()
    //             ->with('error', $response['message'] . ': ' . $e->getMessage());
    //     }
    // }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $lecture = Lecture::findOrFail($id);

        try {
            $lecture->delete();

            $response = [
                'success' => true,
                'message' => __('dashboard.lectures.controller.lecture_deleted_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.lectures.index')
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('dashboard.lectures.controller.lecture_deletion_failed'),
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
     * Mark a lecture as delivered.
     */
    public function markAsDelivered(Request $request, $slug)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        try {
            // Use transaction to ensure all operations complete or none
            DB::beginTransaction();

            // Update lecture status
            $lecture->update(['delivered' => true]);

            // Set instructor ID if not provided
            if (!$lecture->instructor_id && auth()->check() && auth()->user()->hasRole('instructor')) {
                $lecture->update(['instructor_id' => auth()->id()]);
            }

            DB::commit();

            // Create the public evaluation link
            $evaluationLink = route('evaluation.form', ['slug' => $lecture->slug]);

            $response = [
                'success' => true,
                'data' => [
                    'lecture' => $lecture,
                    'evaluation_link' => $evaluationLink
                ],
                'message' => __('dashboard.lectures.controller.lecture_marked_as_delivered')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.lectures.show', $lecture->slug)
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            DB::rollBack();

            $response = [
                'success' => false,
                'message' => __('dashboard.lectures.controller.failed_to_mark_lecture_as_delivered'),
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
     * Get lectures for a specific group.
     */
    public function getGroupLectures(Request $request, string $groupId)
    {
        $lectures = Lecture::where('group_id', $groupId)
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $lectures,
            'message' => __('dashboard.lectures.controller.group_lectures_retrieved_successfully')
        ]);
    }

    /**
     * إلغاء محاضرة
     */
    public function cancel(Request $request, string $slug)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        try {
            $lecture->cancel($request->input('reason'));

            return redirect()
                ->route('dashboard.lectures.show', $lecture->slug)
                ->with('success', __('dashboard.lectures.controller.lecture_cancelled_successfully'));

        } catch (\Exception $e) {
            \Log::error('Lecture cancellation failed', [
                'lecture_id' => $lecture->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', __('dashboard.lectures.controller.lecture_cancellation_failed'));
        }
    }

}