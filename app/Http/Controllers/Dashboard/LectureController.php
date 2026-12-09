<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\LectureStatus;
use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\Lecture;
use App\Models\User;
use App\Services\LectureDeliveryService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class LectureController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:' . Permission::VIEW_LECTURES->value, only: ['index', 'show', 'getGroupLectures']),
            new Middleware('can:' . Permission::CREATE_LECTURES->value, only: ['create', 'store']),
            new Middleware('can:' . Permission::EDIT_LECTURES->value, only: ['edit', 'update', 'cancel']),
            new Middleware('can:' . Permission::DELETE_LECTURES->value, only: ['destroy']),
            new Middleware('can:' . Permission::MARK_LECTURES_AS_DELIVERED->value, only: ['markAsDelivered']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $validated = $request->validate([
            'group_id' => 'nullable|integer|exists:groups,id',
            'instructor_id' => 'nullable|integer|exists:users,id',
            'status' => ['nullable', Rule::in(['scheduled', 'delivered', 'cancelled', 'postponed'])],
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
            'per_page' => 'nullable|integer|min:10|max:100',
        ]);

        $currentLocale = app()->getLocale();
        $languagesToFetch = array_unique([$currentLocale, 'ar']);

        // ✅ تحميل العلاقات المطلوبة
        $query = Lecture::with([
            'group.course.translations' => fn($q) => $q->whereIn('language', $languagesToFetch),
            'instructor',
            'attendances',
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
                'message' => __('dashboard.lectures.controller.lectures_retrieved_successfully'),
            ]);
        }

        $groups = Group::with(['course.translations' => fn($q) => $q->whereIn('language', $languagesToFetch)])
            ->select('id', 'code', 'course_id')
            ->orderBy('code')
            ->get();

        $instructors = User::select('id', 'name')
            ->whereHas('roles', fn($q) => $q->where('name', 'instructor'))
            ->orderBy('name')
            ->get();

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
        $validated = $request->validate([
            'group_id' => 'required|exists:groups,id',
            'lecture_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('lectures')
                    ->where(fn($q) => $q->where('group_id', $request->group_id))
                    ->whereNull('deleted_at'),
            ],
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'instructor_id' => 'nullable|exists:users,id',
            'room' => 'nullable|string|max:255',
            'meeting_link' => 'nullable|url|max:500',
            'topics_covered' => 'nullable|string|max:1000',
        ]);

        try {
            $lecture = Lecture::create($validated);
        } catch (\Throwable $e) {
            report($e);
            $message = __('dashboard.lectures.controller.lecture_creation_failed');

            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $message], 500)
                : back()->withInput()->with('error', $message);
        }

        $message = __('dashboard.lectures.controller.lecture_created_successfully');

        return $request->wantsJson()
            ? response()->json(['success' => true, 'data' => $lecture, 'message' => $message], 201)
            : redirect()->route('dashboard.lectures.show', $lecture->slug)->with('success', $message);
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
                'message' => __('dashboard.lectures.controller.lecture_retrieved_successfully'),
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
    public function update(Request $request, string $slug, LectureDeliveryService $delivery)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            // group_id مقفول: نقل المحاضرة لجروب تاني بيبوّظ الحضور والتقييمات
            'lecture_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('lectures')
                    ->where(fn($query) => $query->where('group_id', $lecture->group_id))
                    ->whereNull('deleted_at')
                    ->ignore($lecture->id),
            ],
            // التاريخ حر (قديم أو قادم) عشان تسجيل المحاضرات السابقة
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',

            // المدرّس إجباري لو الحالة delivered
            'instructor_id' => 'nullable|required_if:status,delivered|exists:users,id',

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

        // لو الحالة بتتحول لـ delivered دلوقتي، التسليم بيتم عن طريق الـ service
        // (بيعمل tokens التقييم ويتأكد من المدرّس) بدل التعديل المباشر.
        $needsDelivery = $validated['status'] === LectureStatus::Delivered->value
            && $lecture->status !== LectureStatus::Delivered;

        try {
            DB::beginTransaction();

            // student_id => group_member_id (أعضاء الجروب بس)
            $memberIds = $lecture->group->members()->pluck('id', 'student_id');

            // 1. Update Lecture
            $lecture->update([
                'lecture_number' => $validated['lecture_number'],
                'date' => $validated['date'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'instructor_id' => $validated['instructor_id'] ?? null,
                // لو هيتسلّم، نسيب الحالة زي ما هي والـ service يغيّرها
                'status' => $needsDelivery ? $lecture->status : $validated['status'],
                'room' => $validated['room'] ?? null,
                'meeting_link' => $validated['meeting_link'] ?? null,
                'topics_covered' => $validated['topics_covered'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'cancel_reason' => $validated['status'] === 'cancelled'
                    ? ($validated['cancel_reason'] ?? null)
                    : null,
                'updated_by' => auth()->id(),
            ]);

            // 2. Save Attendance (لأعضاء الجروب فقط)
            if (!empty($validated['attendances'])) {
                foreach ($validated['attendances'] as $studentId => $data) {
                    if (empty($data['status']) || !$memberIds->has($studentId)) {
                        continue;
                    }

                    $lecture->attendances()->updateOrCreate(
                        ['student_id' => $studentId],
                        [
                            'group_member_id' => $memberIds[$studentId],
                            'status' => $data['status'],
                            'notes' => $data['notes'] ?? null,
                            'marked_by' => auth()->id(),
                        ]
                    );
                }
            }

            // 3. Save Instructor Evaluations (لأعضاء الجروب فقط)
            if (!empty($validated['instructor_evaluations'])) {
                foreach ($validated['instructor_evaluations'] as $studentId => $data) {
                    if (!$memberIds->has($studentId)) {
                        continue;
                    }

                    // لو كل الحقول فاضية، نتخطى
                    if (
                        empty($data['participation_score']) &&
                        empty($data['understanding_score']) &&
                        empty($data['homework_completion'])
                    ) {
                        continue;
                    }

                    $lecture->instructorEvaluations()->updateOrCreate(
                        ['student_id' => $studentId],
                        [
                            'instructor_id' => $lecture->instructor_id,
                            'participation_score' => $data['participation_score'] ?? null,
                            'understanding_score' => $data['understanding_score'] ?? null,
                            'homework_completion' => $data['homework_completion'] ?? null,
                            'instructor_notes' => $data['instructor_notes'] ?? null,
                        ]
                    );
                }
            }

            // 4. التسليم (في نفس الـ transaction)
            if ($needsDelivery) {
                $lecture = $delivery->deliver($lecture);
            }

            DB::commit();

            return redirect()
                ->route('dashboard.lectures.show', $lecture->slug)
                ->with('success', __('dashboard.lectures.controller.lecture_updated_successfully'));

        } catch (\DomainException $e) {
            DB::rollBack();

            return back()->withInput()->with('error', $e->getMessage());

        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()
                ->withInput()
                ->with('error', __('dashboard.lectures.controller.lecture_update_failed'));
        }
    }

    public function destroy(Request $request, string $slug)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        if ($lecture->hasRecords()) {
            $message = __('dashboard.lectures.controller.lecture_has_records');

            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $message], 422)
                : back()->with('error', $message);
        }

        try {
            // مفيش سجلات مرتبطة، فالحذف النهائي آمن وبيحرر رقم المحاضرة والـ slug
            $lecture->forceDelete();
        } catch (\Throwable $e) {
            report($e);
            $message = __('dashboard.lectures.controller.lecture_deletion_failed');

            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $message], 500)
                : back()->with('error', $message);
        }

        $message = __('dashboard.lectures.controller.lecture_deleted_successfully');

        return $request->wantsJson()
            ? response()->json(['success' => true, 'message' => $message])
            : redirect()->route('dashboard.lectures.index')->with('success', $message);
    }

    /**
     * Mark a lecture as delivered.
     */

    public function markAsDelivered(Request $request, string $slug, LectureDeliveryService $delivery)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        try {
            $lecture = $delivery->deliver($lecture);
        } catch (\DomainException $e) {
            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $e->getMessage()], 422)
                : back()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);
            $message = __('dashboard.lectures.controller.failed_to_mark_lecture_as_delivered');

            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $message], 500)
                : back()->with('error', $message);
        }

        $message = __('dashboard.lectures.controller.lecture_marked_as_delivered');

        return $request->wantsJson()
            ? response()->json(['success' => true, 'data' => ['lecture' => $lecture], 'message' => $message])
            : redirect()->route('dashboard.lectures.show', $lecture->slug)->with('success', $message);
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
            'message' => __('dashboard.lectures.controller.group_lectures_retrieved_successfully'),
        ]);
    }

    /**
     * إلغاء محاضرة
     */
    public function cancel(Request $request, string $slug)
    {
        $lecture = Lecture::where('slug', $slug)->firstOrFail();

        $validated = $request->validate(['reason' => 'nullable|string|max:1000']);

        if ($lecture->status !== LectureStatus::Scheduled) {
            $message = __('dashboard.lectures.controller.only_scheduled_can_be_cancelled');

            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $message], 422)
                : back()->with('error', $message);
        }

        try {
            $lecture->cancel($validated['reason'] ?? null);
        } catch (\Throwable $e) {
            report($e);
            $message = __('dashboard.lectures.controller.lecture_cancellation_failed');

            return $request->wantsJson()
                ? response()->json(['success' => false, 'message' => $message], 500)
                : back()->with('error', $message);
        }

        $message = __('dashboard.lectures.controller.lecture_cancelled_successfully');

        return $request->wantsJson()
            ? response()->json(['success' => true, 'data' => ['lecture' => $lecture], 'message' => $message])
            : redirect()->route('dashboard.lectures.show', $lecture->slug)->with('success', $message);
    }
}
