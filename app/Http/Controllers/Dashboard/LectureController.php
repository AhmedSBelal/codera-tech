<?php

// namespace App\Http\Controllers\Dashboard;

// use App\Models\User;
// use App\Models\Group;
// use App\Models\Lecture;
// use Illuminate\Support\Str;
// use Illuminate\Http\Request;
// use Illuminate\Validation\Rule;
// use App\Models\StudentEvaluation;
// use Illuminate\Support\Facades\DB;
// use App\Http\Controllers\Controller;
// use App\Models\InstructorEvaluation;

// class LectureController extends Controller
// {
//     /**
//      * Display a listing of the resource.
//      */
//     public function index(Request $request)
//     {
//         // Validate the request input first
//         $validated = $request->validate([
//             'group_id' => 'nullable|integer|exists:groups,id',
//             'instructor_id' => 'nullable|integer|exists:users,id',
//             'status' => 'nullable|in:delivered,upcoming,past',
//             'date_from' => 'nullable|date',
//             'date_to' => 'nullable|date|after_or_equal:date_from',
//             'per_page' => 'nullable|integer|min:10|max:100'
//         ]);

//         $query = Lecture::with(['group', 'instructor']);

//         // Filter by group
//         if (isset($validated['group_id'])) {
//             $query->where('group_id', $validated['group_id']);
//         }

//         // Filter by instructor
//         if (isset($validated['instructor_id'])) {
//             $query->where('instructor_id', $validated['instructor_id']);
//         }

//         // Filter by status
//         if (isset($validated['status'])) {
//             if ($validated['status'] === 'delivered') {
//                 $query->delivered();
//             } elseif ($validated['status'] === 'upcoming') {
//                 $query->upcoming();
//             } elseif ($validated['status'] === 'past') {
//                 $query->past();
//             }
//         }

//         // Filter by date range
//         if (isset($validated['date_from'])) {
//             $query->where('date', '>=', $validated['date_from']);
//         }

//         if (isset($validated['date_to'])) {
//             $query->where('date', '<=', $validated['date_to']);
//         }

//         $lectures = $query->orderBy('date')
//             ->orderBy('start_time')
//             ->paginate($request->get('per_page', 15));

//         // Return JSON for API requests, view for web requests
//         if ($request->expectsJson() || $request->wantsJson()) {
//             return response()->json([
//                 'success' => true,
//                 'data' => $lectures,
//                 'message' => __('messages.lectures_retrieved_successfully')
//             ]);
//         }

//         $groups = Group::all();
//         $instructors = User::whereHas('roles', function ($query) {
//             $query->where('name', 'instructor');
//         })->get();

//         return view('dashboard.lectures.index', compact('lectures', 'groups', 'instructors'));
//     }

//     /**
//      * Show the form for creating a new resource.
//      */
//     public function create()
//     {
//         $groups = Group::all();
//         $instructors = User::whereHas('roles', function ($query) {
//             $query->where('name', 'instructor');
//         })->get();

//         return view('dashboard.lectures.create', compact('groups', 'instructors'));
//     }

//     /**
//      * Store a newly created resource in storage.
//      */
//     public function store(Request $request)
//     {
//         $validated = $request->validate([
//             'group_id' => 'required|exists:groups,id',
//             'lecture_number' => [
//                 'required',
//                 'integer',
//                 'min:1',
//                 Rule::unique('lectures')->where(function ($query) use ($request) {
//                     return $query->where('group_id', $request->group_id);
//                 })
//             ],
//             'date' => 'required|date|after_or_equal:today',
//             'start_time' => 'required|date_format:H:i',
//             'end_time' => 'required|date_format:H:i|after:start_time',
//             'instructor_id' => 'nullable|exists:users,id',
//             'topics_covered' => 'nullable|string|max:1000',
//             'delivered' => 'boolean',
//         ]);

//         try {
//             $lecture = Lecture::create($validated);

//             $response = [
//                 'success' => true,
//                 'data' => $lecture,
//                 'message' => __('dashboard.lectures.controller.lecture_created_successfully')
//             ];

//             // Return JSON for API requests, redirect for web requests
//             if ($request->expectsJson() || $request->wantsJson()) {
//                 return response()->json($response);
//             }

//             return redirect()
//                 ->route('dashboard.lectures.show', $lecture->id)
//                 ->with('success', $response['message']);

//         } catch (\Exception $e) {
//             $response = [
//                 'success' => false,
//                 'message' => __('dashboard.lectures.controller.lecture_creation_failed'),
//                 'error' => $e->getMessage()
//             ];

//             if ($request->expectsJson() || $request->wantsJson()) {
//                 return response()->json($response, 500);
//             }

//             return redirect()
//                 ->back()
//                 ->withInput()
//                 ->with('error', $response['message']);
//         }
//     }

//     /**
//      * Display the specified resource.
//      */
//     public function show(Request $request, string $id)
//     {
//         $lecture = Lecture::with(['group', 'instructor', 'creator', 'updater'])->findOrFail($id);

//         // Return JSON for API requests, view for web requests
//         if ($request->expectsJson() || $request->wantsJson()) {
//             return response()->json([
//                 'success' => true,
//                 'data' => $lecture,
//                 'message' => __('dashboard.lectures.controller.lecture_retrieved_successfully')
//             ]);
//         }

//         return view('dashboard.lectures.show', compact('lecture'));
//     }

//     /**
//      * Show the form for editing the specified resource.
//      */
//     public function edit(string $id)
//     {
//         $lecture = Lecture::findOrFail($id);
//         $groups = Group::all();
//         $instructors = User::whereHas('roles', function ($query) {
//             $query->where('name', 'instructor');
//         })->get();

//         return view('dashboard.lectures.edit', compact('lecture', 'groups', 'instructors'));
//     }

//     /**
//      * Update the specified resource in storage.
//      */
//     public function update(Request $request, string $id)
//     {
//         $lecture = Lecture::findOrFail($id);

//         $validated = $request->validate([
//             'group_id' => 'required|exists:groups,id',
//             'lecture_number' => [
//                 'required',
//                 'integer',
//                 'min:1',
//                 Rule::unique('lectures')->where(function ($query) use ($request) {
//                     return $query->where('group_id', $request->group_id);
//                 })->ignore($lecture->id)
//             ],
//             'date' => 'required|date',
//             'start_time' => 'required|date_format:H:i',
//             'end_time' => 'required|date_format:H:i|after:start_time',
//             'instructor_id' => 'nullable|exists:users,id',
//             'topics_covered' => 'nullable|string|max:1000',
//             'delivered' => 'boolean',
//         ]);

//         try {
//             $lecture->update($validated);

//             $response = [
//                 'success' => true,
//                 'data' => $lecture,
//                 'message' => __('dashboard.lectures.controller.lecture_updated_successfully')
//             ];

//             // Return JSON for API requests, redirect for web requests
//             if ($request->expectsJson() || $request->wantsJson()) {
//                 return response()->json($response);
//             }

//             return redirect()
//                 ->route('dashboard.lectures.show', $lecture->id)
//                 ->with('success', $response['message']);

//         } catch (\Exception $e) {
//             $response = [
//                 'success' => false,
//                 'message' => __('dashboard.lectures.controller.lecture_update_failed'),
//                 'error' => $e->getMessage()
//             ];

//             if ($request->expectsJson() || $request->wantsJson()) {
//                 return response()->json($response, 500);
//             }

//             return redirect()
//                 ->back()
//                 ->withInput()
//                 ->with('error', $response['message']);
//         }
//     }

//     /**
//      * Remove the specified resource from storage.
//      */
//     public function destroy(Request $request, string $id)
//     {
//         $lecture = Lecture::findOrFail($id);

//         try {
//             $lecture->delete();

//             $response = [
//                 'success' => true,
//                 'message' => __('dashboard.lectures.controller.lecture_deleted_successfully')
//             ];

//             // Return JSON for API requests, redirect for web requests
//             if ($request->expectsJson() || $request->wantsJson()) {
//                 return response()->json($response);
//             }

//             return redirect()
//                 ->route('dashboard.lectures.index')
//                 ->with('success', $response['message']);

//         } catch (\Exception $e) {
//             $response = [
//                 'success' => false,
//                 'message' => __('dashboard.lectures.controller.lecture_deletion_failed'),
//                 'error' => $e->getMessage()
//             ];

//             if ($request->expectsJson() || $request->wantsJson()) {
//                 return response()->json($response, 500);
//             }

//             return redirect()
//                 ->back()
//                 ->with('error', $response['message']);
//         }
//     }

//     /**
//      * Mark a lecture as delivered.
//      */
//     // public function markAsDelivered(Request $request, string $id)
//     // {
//     //     $lecture = Lecture::findOrFail($id);

//     //     try {
//     //         $lecture->update(['delivered' => true]);

//     //         $response = [
//     //             'success' => true,
//     //             'data' => $lecture,
//     //             'message' => __('dashboard.lectures.controller.lecture_marked_as_delivered')
//     //         ];

//     //         // Return JSON for API requests, redirect for web requests
//     //         if ($request->expectsJson() || $request->wantsJson()) {
//     //             return response()->json($response);
//     //         }

//     //         return redirect()
//     //             ->back()
//     //             ->with('success', $response['message']);

//     //     } catch (\Exception $e) {
//     //         $response = [
//     //             'success' => false,
//     //             'message' => __('dashboard.lectures.controller.failed_to_mark_lecture_as_delivered'),
//     //             'error' => $e->getMessage()
//     //         ];

//     //         if ($request->expectsJson() || $request->wantsJson()) {
//     //             return response()->json($response, 500);
//     //         }

//     //         return redirect()
//     //             ->back()
//     //             ->with('error', $response['message']);
//     //     }
//     // }

//     /**
//      * Get lectures for a specific group.
//      */
//     public function getGroupLectures(Request $request, string $groupId)
//     {
//         $lectures = Lecture::where('group_id', $groupId)
//             ->orderBy('date')
//             ->orderBy('start_time')
//             ->get();

//         return response()->json([
//             'success' => true,
//             'data' => $lectures,
//             'message' => __('dashboard.lectures.controller.group_lectures_retrieved_successfully')
//         ]);
//     }


//     /**
//      * Mark a lecture as delivered and create instructor evaluations.
//      */
//     public function markAsDelivered(Request $request, string $id)
//     {
//         $lecture = Lecture::findOrFail($id);

//         try {
//             // استخدم transaction لضمان تنفيذ جميع العمليات أو لا شيء
//             DB::beginTransaction();

//             // تحديث حالة المحاضرة إلى تم تسليمها
//             $lecture->update(['delivered' => true]);

//             // احصل على جميع الطلاب النشطين في مجموعة المحاضرة
//             $students = $lecture->group->activeMembers()->with('student')->get();

//             // إنشاء رموز فريدة لكل طالب لتقييم المحاضر
//             $evaluationTokens = [];

//             foreach ($students as $member) {
//                 $student = $member->student;

//                 // إنشاء رمز فريد لكل طالب
//                 $token = Str::random(60);
//                 $evaluationTokens[$student->id] = $token;

//                 // حفظ الرمز في جدول تقييمات الطلاب (مع ترك باقي الحقول فارغة حالياً)
//                 StudentEvaluation::updateOrCreate(
//                     [
//                         'lecture_id' => $lecture->id,
//                         'student_id' => $student->id,
//                         'instructor_id' => $lecture->instructor_id,
//                     ],
//                     [
//                         'evaluation_token' => $token,
//                         'token_expires_at' => now()->addDays(7), // الرمز ينتهي بعد 7 أيام
//                     ]
//                 );
//             }

//             DB::commit();

//             // تحضير الرسالة للعرض مع روابط التقييم
//             $evaluationLinks = [];
//             foreach ($evaluationTokens as $studentId => $token) {
//                 $student = Student::find($studentId);
//                 $evaluationLinks[] = [
//                     'student_name' => $student->name,
//                     'student_email' => $student->email,
//                     'evaluation_link' => route('student.evaluation.form', ['token' => $token])
//                 ];
//             }

//             $response = [
//                 'success' => true,
//                 'data' => [
//                     'lecture' => $lecture,
//                     'evaluation_links' => $evaluationLinks
//                 ],
//                 'message' => __('dashboard.lectures.controller.lecture_marked_as_delivered')
//             ];

//             // Return JSON for API requests, redirect for web requests
//             if ($request->expectsJson() || $request->wantsJson()) {
//                 return response()->json($response);
//             }

//             // تخزين الروابط في الجلسة لعرضها في صفحة العرض
//             session(['evaluation_links' => $evaluationLinks]);

//             return redirect()
//                 ->route('dashboard.lectures.show', $lecture->id)
//                 ->with('success', $response['message']);

//         } catch (\Exception $e) {
//             DB::rollBack();

//             $response = [
//                 'success' => false,
//                 'message' => __('dashboard.lectures.controller.failed_to_mark_lecture_as_delivered'),
//                 'error' => $e->getMessage()
//             ];

//             if ($request->expectsJson() || $request->wantsJson()) {
//                 return response()->json($response, 500);
//             }

//             return redirect()
//                 ->back()
//                 ->with('error', $response['message']);
//         }
//     }

//     /**
//      * Show form for instructor to evaluate students
//      */
//     public function evaluateStudents(Request $request, string $id)
//     {
//         $lecture = Lecture::with(['group.activeMembers.student'])->findOrFail($id);

//         // تحقق من أن المحاضرة تم تسليمها
//         if (!$lecture->delivered) {
//             return redirect()
//                 ->route('dashboard.lectures.show', $lecture->id)
//                 ->with('error', __('dashboard.lectures.controller.cannot_evaluate_undelivered_lecture'));
//         }

//         // تحقق من أن المستخدم هو المحاضر لهذه المحاضرة
//         if ($lecture->instructor_id !== auth()->id()) {
//             abort(403, __('dashboard.lectures.controller.unauthorized_action'));
//         }

//         // احصل على التقييمات الحالية للطلاب في هذه المحاضرة
//         $existingEvaluations = InstructorEvaluation::where('lecture_id', $lecture->id)
//             ->pluck('student_id')
//             ->toArray();

//         return view('dashboard.lectures.evaluate-students', compact('lecture', 'existingEvaluations'));
//     }

//     /**
//      * Store instructor evaluations for students
//      */
//     public function storeStudentEvaluations(Request $request, string $id)
//     {
//         $lecture = Lecture::findOrFail($id);

//         // تحقق من أن المحاضرة تم تسليمها
//         if (!$lecture->delivered) {
//             return redirect()
//                 ->route('dashboard.lectures.show', $lecture->id)
//                 ->with('error', __('dashboard.lectures.controller.cannot_evaluate_undelivered_lecture'));
//         }

//         // تحقق من أن المستخدم هو المحاضر لهذه المحاضرة
//         if ($lecture->instructor_id !== auth()->id()) {
//             abort(403, __('dashboard.lectures.controller.unauthorized_action'));
//         }

//         $validated = $request->validate([
//             'evaluations' => 'required|array',
//             'evaluations.*.student_id' => 'required|exists:students,id',
//             'evaluations.*.participation_score' => 'required|integer|min:1|max:5',
//             'evaluations.*.understanding_score' => 'required|integer|min:1|max:5',
//             'evaluations.*.homework_completion' => 'required|integer|min:1|max:5',
//             'evaluations.*.instructor_notes' => 'nullable|string|max:1000',
//         ]);

//         try {
//             DB::beginTransaction();

//             foreach ($validated['evaluations'] as $evaluation) {
//                 InstructorEvaluation::updateOrCreate(
//                     [
//                         'lecture_id' => $lecture->id,
//                         'instructor_id' => auth()->id(),
//                         'student_id' => $evaluation['student_id'],
//                     ],
//                     [
//                         'participation_score' => $evaluation['participation_score'],
//                         'understanding_score' => $evaluation['understanding_score'],
//                         'homework_completion' => $evaluation['homework_completion'],
//                         'instructor_notes' => $evaluation['instructor_notes'] ?? null,
//                     ]
//                 );
//             }

//             DB::commit();

//             return redirect()
//                 ->route('dashboard.lectures.show', $lecture->id)
//                 ->with('success', __('dashboard.lectures.controller.evaluations_saved_successfully'));

//         } catch (\Exception $e) {
//             DB::rollBack();

//             return redirect()
//                 ->back()
//                 ->withInput()
//                 ->with('error', __('dashboard.lectures.controller.failed_to_save_evaluations') . ': ' . $e->getMessage());
//         }
//     }

// }




namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\StudentEvaluation;

use App\Models\Lecture;
use App\Models\Group;
use App\Models\User;
use App\Models\InstructorEvaluation;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LectureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Validate the request input first
        $validated = $request->validate([
            'group_id' => 'nullable|integer|exists:groups,id',
            'instructor_id' => 'nullable|integer|exists:users,id',
            'status' => 'nullable|in:delivered,upcoming,past',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'per_page' => 'nullable|integer|min:10|max:100'
        ]);

        $query = Lecture::with(['group', 'instructor']);

        // Filter by group
        if (isset($validated['group_id'])) {
            $query->where('group_id', $validated['group_id']);
        }

        // Filter by instructor
        if (isset($validated['instructor_id'])) {
            $query->where('instructor_id', $validated['instructor_id']);
        }

        // Filter by status
        if (isset($validated['status'])) {
            if ($validated['status'] === 'delivered') {
                $query->delivered();
            } elseif ($validated['status'] === 'upcoming') {
                $query->upcoming();
            } elseif ($validated['status'] === 'past') {
                $query->past();
            }
        }

        // Filter by date range
        if (isset($validated['date_from'])) {
            $query->where('date', '>=', $validated['date_from']);
        }

        if (isset($validated['date_to'])) {
            $query->where('date', '<=', $validated['date_to']);
        }

        $lectures = $query->orderBy('date')
            ->orderBy('start_time')
            ->paginate($request->get('per_page', 15));

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $lectures,
                'message' => __('messages.lectures_retrieved_successfully')
            ]);
        }

        $groups = Group::all();
        $instructors = User::whereHas('roles', function ($query) {
            $query->where('name', 'instructor');
        })->get();

        return view('dashboard.lectures.index', compact('lectures', 'groups', 'instructors'));
    }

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
    public function show(Request $request, string $id)
    {
        $lecture = Lecture::with([
            'group', 
            'instructor', 
            'creator', 
            'updater',
            'instructorEvaluations.student',
            'studentEvaluations.student'
        ])->findOrFail($id);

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
    public function edit(string $id)
    {
        $lecture = Lecture::findOrFail($id);
        $groups = Group::all();
        $instructors = User::whereHas('roles', function ($query) {
            $query->where('name', 'instructor');
        })->get();

        return view('dashboard.lectures.edit', compact('lecture', 'groups', 'instructors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $lecture = Lecture::findOrFail($id);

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
            'topics_covered' => 'nullable|string|max:1000',
            'delivered' => 'boolean',
            'enable_evaluations' => 'sometimes|boolean',
            'evaluations' => 'required_if:enable_evaluations,true|array',
            'evaluations.*.participation_score' => 'required_if:enable_evaluations,true|integer|min:1|max:5',
            'evaluations.*.understanding_score' => 'required_if:enable_evaluations,true|integer|min:1|max:5',
            'evaluations.*.homework_completion' => 'required_if:enable_evaluations,true|integer|min:1|max:5',
            'evaluations.*.instructor_notes' => 'required_if:enable_evaluations,true|string|max:1000',
        ]);

        try {
            // Convert boolean values to actual boolean
            $validated['delivered'] = isset($validated['delivered']) ? (bool) $validated['delivered'] : false;
            $validated['enable_evaluations'] = isset($validated['enable_evaluations']) ? (bool) $validated['enable_evaluations'] : false;

            // Use transaction to ensure all operations are executed or none
            DB::beginTransaction();

            // Update the lecture
            $lecture->update($validated);

            // If evaluations are enabled and lecture is marked as delivered
            if ($validated['enable_evaluations'] && $validated['delivered'] && isset($validated['evaluations'])) {
                // Set instructor ID if not provided
                if (!$lecture->instructor_id && auth()->check() && auth()->user()->hasRole('instructor')) {
                    $lecture->update(['instructor_id' => auth()->id()]);
                }

                // Update or create instructor evaluations for students
                foreach ($validated['evaluations'] as $studentId => $evaluation) {
                    // Check if evaluation already exists
                    $existingEvaluation = InstructorEvaluation::where('lecture_id', $lecture->id)
                        ->where('student_id', $studentId)
                        ->first();

                    $evaluationData = [
                        'lecture_id' => $lecture->id,
                        'instructor_id' => $lecture->instructor_id ?: auth()->id(),
                        'student_id' => $studentId,
                        'participation_score' => $evaluation['participation_score'] ?? null,
                        'understanding_score' => $evaluation['understanding_score'] ?? null,
                        'homework_completion' => $evaluation['homework_completion'] ?? null,
                        'instructor_notes' => $evaluation['instructor_notes'] ?? null,
                    ];

                    if ($existingEvaluation) {
                        $existingEvaluation->update($evaluationData);
                    } else {
                        InstructorEvaluation::create($evaluationData);
                    }
                }

                // Check if student evaluations exist, if not create them
                $students = $lecture->group->activeMembers()->with('student')->get();
                $existingStudentEvaluations = StudentEvaluation::where('lecture_id', $lecture->id)
                    ->pluck('student_id')
                    ->toArray();

                foreach ($students as $member) {
                    $student = $member->student;

                    // Create evaluation token only if it doesn't exist
                    if (!in_array($student->id, $existingStudentEvaluations)) {
                        $token = Str::random(60);

                        StudentEvaluation::create([
                            'lecture_id' => $lecture->id,
                            'student_id' => $student->id,
                            'instructor_id' => $lecture->instructor_id,
                            'evaluation_token' => $token,
                            'token_expires_at' => now()->addDays(7), // Token expires after 7 days
                            // Provide default values for required fields
                            'clarity_score' => null,
                            'engagement_score' => null,
                            'time_management_score' => null,
                            'overall_satisfaction' => null,
                            'student_feedback' => null,
                        ]);
                    }
                }
            }

            DB::commit();

            $response = [
                'success' => true,
                'data' => $lecture,
                'message' => __('dashboard.lectures.controller.lecture_updated_successfully')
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

            // Return validation errors
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }

            return redirect()
                ->back()
                ->withInput()
                ->withErrors($e->errors());

        } catch (\Exception $e) {
            DB::rollBack();

            // Log the error for debugging
            \Log::error('Lecture update failed: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());

            $response = [
                'success' => false,
                'message' => __('dashboard.lectures.controller.lecture_update_failed'),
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
}