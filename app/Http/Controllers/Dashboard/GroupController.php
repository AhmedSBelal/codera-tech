<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class GroupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        abort_unless(auth()->user()->can(\App\Enums\Permission::VIEW_GROUPS->value), 403);

        $query = Group::with(['course', 'branch.translations', 'instructor']);

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by delivery mode
        if ($request->has('delivery_mode') && $request->delivery_mode !== 'all') {
            $query->where('delivery_mode', $request->delivery_mode);
        }

        // Filter by course
        if ($request->has('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        // Filter by branch
        if ($request->has('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        // Filter by instructor
        if ($request->has('instructor_id')) {
            $query->where('assigned_instructor_id', $request->instructor_id);
        }

        // Filter by date range
        if ($request->has('start_date_from')) {
            $query->where('start_date', '>=', $request->start_date_from);
        }

        if ($request->has('start_date_to')) {
            $query->where('start_date', '<=', $request->start_date_to);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhereHas('course', function ($courseQuery) use ($search) {
                        $courseQuery->whereHas('translations', function ($translationQuery) use ($search) {
                            $translationQuery->where('field_name', 'title')
                                ->where('field_value', 'like', "%{$search}%");
                        });
                    });
            });
        }

        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;
        $groups = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', $perPage));

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $groups,
                'message' => __('dashboard.groups.controller.group.groups_retrieved_successfully')
            ]);
        }

        return view('dashboard.groups.index', compact('groups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = \App\Models\Course::all();
        $branches = \App\Models\Branch::all();
        // $instructors = \App\Models\User::where('role', 'instructor')->get();
        $instructors = \App\Models\User::whereHas('roles', function ($query) {
            $query->where('name', 'instructor');
        })->get();

        return view('dashboard.groups.create', compact('courses', 'branches', 'instructors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'branch_id' => 'required|exists:branches,id',
            'code' => 'required|string|max:255|unique:groups,code',
            'delivery_mode' => ['required', Rule::in(['online', 'offline', 'hybrid'])],
            'capacity' => 'required|integer|min:1|max:1000',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => ['required', Rule::in(['planned', 'active', 'completed', 'cancelled', 'postponed'])],
            'assigned_instructor_id' => 'nullable|exists:users,id',
            'translations' => 'required|array|min:1',
            'translations.*.language' => ['required', 'string', Rule::in(['ar', 'en'])],
            'translations.*.name' => 'required|string|max:255',
            'translations.*.notes' => 'nullable|string|max:1000',
            'translations.*.description' => 'nullable|string',
            'translations.*.materials' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $group = Group::create([
                'course_id' => $validated['course_id'],
                'branch_id' => $validated['branch_id'],
                'code' => $validated['code'],
                'delivery_mode' => $validated['delivery_mode'],
                'capacity' => $validated['capacity'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'status' => $validated['status'],
                'assigned_instructor_id' => $validated['assigned_instructor_id'],
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            // Save translations
            foreach ($validated['translations'] as $translation) {
                $group->setTranslation('name', $translation['name'], $translation['language']);

                if (isset($translation['notes'])) {
                    $group->setTranslation('notes', $translation['notes'], $translation['language']);
                }

                if (isset($translation['description'])) {
                    $group->setTranslation('description', $translation['description'], $translation['language']);
                }

                if (isset($translation['materials'])) {
                    $group->setTranslation('materials', $translation['materials'], $translation['language']);
                }
            }

            DB::commit();

            $response = [
                'success' => true,
                'data' => $group,
                'message' => __('dashboard.groups.controller.group.group_created_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.groups.show', $group->id)
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            DB::rollBack();

            $response = [
                'success' => false,
                'message' => __('dashboard.groups.controller.group.group_creation_failed'),
                'error' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $response['message']);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, string $id)
    {
        $group = Group::with([
            'course',
            'branch',
            'instructor',
            'schedules',
            'activeMembers.student',
            'translations'
        ])->findOrFail($id);

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $group,
                'message' => __('dashboard.groups.controller.group.group_retrieved_successfully')
            ]);
        }

        return view('dashboard.groups.show', compact('group'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $group = Group::with(['translations'])->findOrFail($id);
        $courses = \App\Models\Course::all();
        $branches = \App\Models\Branch::all();
        // $instructors = \App\Models\User::where('role', 'instructor')->get();
        $instructors = \App\Models\User::whereHas('roles', function ($query) {
            $query->where('name', 'instructor');
        })->get();

        return view('dashboard.groups.edit', compact('group', 'courses', 'branches', 'instructors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $group = Group::findOrFail($id);

        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'branch_id' => 'required|exists:branches,id',
            'code' => ['required', 'string', 'max:255', Rule::unique('groups', 'code')->ignore($group->id)],
            'delivery_mode' => ['required', Rule::in(['online', 'offline', 'hybrid'])],
            'capacity' => 'required|integer|min:1|max:1000',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => ['required', Rule::in(['planned', 'active', 'completed', 'cancelled', 'postponed'])],
            'assigned_instructor_id' => 'nullable|exists:users,id',
            'translations' => 'required|array|min:1',
            'translations.*.language' => ['required', 'string', Rule::in(['ar', 'en'])],
            'translations.*.name' => 'required|string|max:255',
            'translations.*.notes' => 'nullable|string|max:1000',
            'translations.*.description' => 'nullable|string',
            'translations.*.materials' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $group->update([
                'course_id' => $validated['course_id'],
                'branch_id' => $validated['branch_id'],
                'code' => $validated['code'],
                'delivery_mode' => $validated['delivery_mode'],
                'capacity' => $validated['capacity'],
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'status' => $validated['status'],
                'assigned_instructor_id' => $validated['assigned_instructor_id'],
                'updated_by' => Auth::id(),
            ]);

            // Update translations
            foreach ($validated['translations'] as $translation) {
                $group->setTranslation('name', $translation['name'], $translation['language']);

                if (isset($translation['notes'])) {
                    $group->setTranslation('notes', $translation['notes'], $translation['language']);
                }

                if (isset($translation['description'])) {
                    $group->setTranslation('description', $translation['description'], $translation['language']);
                }

                if (isset($translation['materials'])) {
                    $group->setTranslation('materials', $translation['materials'], $translation['language']);
                }
            }

            DB::commit();

            $response = [
                'success' => true,
                'data' => $group,
                'message' => __('dashboard.groups.controller.group.group_updated_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.groups.show', $group->id)
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            DB::rollBack();

            $response = [
                'success' => false,
                'message' => __('dashboard.groups.controller.group.group_update_failed'),
                'error' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $response['message']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $group = Group::findOrFail($id);

        try {
            $group->delete();

            $response = [
                'success' => true,
                'message' => __('dashboard.groups.controller.group.group_deleted_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.groups.index')
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('dashboard.groups.controller.group.group_deletion_failed'),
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
     * Display group members.
     */
    public function members(Request $request, string $id)
    {
        $group = Group::findOrFail($id);

        $query = $group->members()->with('student');

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $members = $query->orderBy('joined_at', 'desc')
            ->paginate($request->get('per_page', 15));

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $members,
                'message' => __('dashboard.groups.controller.group.group_members_retrieved_successfully')
            ]);
        }

        return view('dashboard.groups.members', compact('group', 'members'));
    }

    /**
     * Display group schedules.
     */
    public function schedules(Request $request, string $id)
    {
        $group = Group::findOrFail($id);

        $schedules = $group->schedules()->orderBy('day_of_week')->orderBy('start_time')->get();

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $schedules,
                'message' => __('dashboard.groups.controller.group.group_schedules_retrieved_successfully')
            ]);
        }

        return view('dashboard.groups.schedules', compact('group', 'schedules'));
    }

    /**
     * Enroll a student in the group.
     */
    public function enrollStudent(Request $request, string $id)
    {
        $group = Group::findOrFail($id);

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'status' => ['nullable', Rule::in(['active', 'suspended'])],
        ]);

        try {
            $member = $group->enrollStudent(
                $validated['student_id'],
                $validated['status'] ?? GroupMember::STATUS_ACTIVE
            );

            $response = [
                'success' => true,
                'data' => $member,
                'message' => __('dashboard.groups.controller.group.student_enrolled_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->back()
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 400);
            }

            return redirect()
                ->back()
                ->with('error', $response['message']);
        }
    }

    /**
     * Remove a student from the group.
     */
    public function removeStudent(Request $request, string $id, string $studentId)
    {
        $group = Group::findOrFail($id);

        try {
            $success = $group->removeStudent($studentId);

            if (!$success) {
                throw new \Exception(__('dashboard.groups.controller.group.student_not_found_in_group'));
            }

            $response = [
                'success' => true,
                'message' => __('dashboard.groups.controller.group.student_removed_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->back()
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => $e->getMessage()
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 400);
            }

            return redirect()
                ->back()
                ->with('error', $response['message']);
        }
    }

    /**
     * Toggle group status.
     */
    public function toggleStatus(Request $request, string $id)
    {
        $group = Group::findOrFail($id);

        try {
            $newStatus = $group->status === Group::STATUS_ACTIVE
                ? Group::STATUS_PLANNED
                : Group::STATUS_ACTIVE;

            $group->update([
                'status' => $newStatus,
                'updated_by' => Auth::id(),
            ]);

            $response = [
                'success' => true,
                'data' => $group,
                'message' => __('dashboard.groups.controller.group.group_status_updated_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->back()
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('dashboard.groups.controller.group.group_status_update_failed'),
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
     * Get next schedule for the group.
     */
    public function getNextSchedule(Request $request, string $id)
    {
        $group = Group::findOrFail($id);

        $nextSchedule = $group->getNextSchedule();

        if (!$nextSchedule) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.groups.controller.group.no_upcoming_schedule')
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $nextSchedule,
            'message' => __('dashboard.groups.controller.group.next_schedule_retrieved_successfully')
        ]);
    }

    /**
     * Display trashed groups.
     */
    public function trashed(Request $request)
    {
        $groups = Group::onlyTrashed()
            ->with(['course', 'branch', 'instructor'])
            ->paginate($request->get('per_page', 15));

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $groups,
                'message' => __('dashboard.groups.controller.group.trashed_groups_retrieved_successfully')
            ]);
        }

        return view('dashboard.groups.trashed', compact('groups'));
    }

    /**
     * Restore a trashed group.
     */
    public function restore(Request $request, string $id)
    {
        $group = Group::onlyTrashed()->findOrFail($id);

        try {
            $group->restore();

            $response = [
                'success' => true,
                'data' => $group,
                'message' => __('dashboard.groups.controller.group.group_restored_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.groups.trashed')
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('dashboard.groups.controller.group.group_restore_failed'),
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
     * Force delete a group permanently.
     */
    public function forceDelete(Request $request, string $id)
    {
        $group = Group::onlyTrashed()->findOrFail($id);

        try {
            $group->forceDelete();

            $response = [
                'success' => true,
                'message' => __('dashboard.groups.controller.group.group_deleted_permanently')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.groups.trashed')
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('dashboard.groups.controller.group.group_permanent_deletion_failed'),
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
     * Empty trash (delete all trashed groups permanently).
     */
    public function emptyTrash(Request $request)
    {
        try {
            Group::onlyTrashed()->forceDelete();

            $response = [
                'success' => true,
                'message' => __('dashboard.groups.controller.group.trash_emptied_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.groups.trashed')
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('dashboard.groups.controller.group.empty_trash_failed'),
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
     * Bulk restore groups.
     */
    public function bulkRestore(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.groups.controller.group.no_groups_selected')
            ], 400);
        }

        try {
            Group::onlyTrashed()->whereIn('id', $ids)->restore();

            return response()->json([
                'success' => true,
                'message' => __('dashboard.groups.controller.group.groups_restored_successfully', ['count' => count($ids)])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.groups.controller.group.bulk_restore_failed'),
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk delete groups permanently.
     */
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.groups.controller.group.no_groups_selected')
            ], 400);
        }

        try {
            Group::onlyTrashed()->whereIn('id', $ids)->forceDelete();

            return response()->json([
                'success' => true,
                'message' => __('dashboard.groups.controller.group.groups_deleted_permanently', ['count' => count($ids)])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.groups.controller.group.bulk_delete_failed'),
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function getGroupStudents(Request $request, Group $group)
    {
        // This line requires the Group model to have an 'activeMembers' relationship
        $members = $group->activeMembers()->with('student')->get();

        $students = $members->map(function ($member) {
            return [
                'id' => $member->student->id,
                'name' => $member->student->name,
                'avatar' => $member->student->avatar_url ?? null, // This needs an accessor in the Student model
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $students
        ]);
    }

}