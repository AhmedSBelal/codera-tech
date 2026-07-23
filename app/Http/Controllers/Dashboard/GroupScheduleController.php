<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\GroupSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GroupScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        abort_unless(auth()->user()->can(\App\Enums\Permission::VIEW_GROUP_SCHEDULES->value), 403);

        // Eager load relationships to prevent N+1 queries
        $query = GroupSchedule::with(['group.course']);

        // Filter by group
        if ($request->has('group_id') && $request->group_id !== '' && $request->group_id !== null) {
            $query->where('group_id', $request->group_id);
        }

        // Filter by day of week
        if ($request->has('day_of_week') && $request->day_of_week !== 'all') {
            $query->where('day_of_week', $request->day_of_week);
        }

        // Filter by delivery mode
        if ($request->has('delivery_mode') && $request->delivery_mode !== '') {
            if ($request->delivery_mode === 'online') {
                $query->whereNotNull('online_link');
            } elseif ($request->delivery_mode === 'offline') {
                $query->whereNotNull('room');
            }
        }

        // Search
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->whereHas('group', function ($groupQuery) use ($search) {
                $groupQuery->where('code', 'like', "%{$search}%");
            });
        }

        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;
        $schedules = $query->orderBy('day_of_week')
            ->orderBy('start_time')
            ->paginate($perPage);

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $schedules,
                'message' => __('dashboard.groups.schedules.controller.group_schedules_retrieved_successfully')
            ]);
        }

        return view('dashboard.groups.schedules.index', compact('schedules'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $groups = \App\Models\Group::all();

        return view('dashboard.groups.schedules.create', compact('groups'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'group_id' => 'required|exists:groups,id',
            'day_of_week' => 'required|integer|min:0|max:6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:255',
            'online_link' => 'nullable|string|max:500',
        ]);

        $group = \App\Models\Group::findOrFail($validated['group_id']);

        // Check if group delivery mode matches the schedule
        if ($group->delivery_mode === 'online' && empty($validated['online_link'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', __('dashboard.groups.schedules.controller.online_link_required_for_online_group'));
        }

        if ($group->delivery_mode === 'offline' && empty($validated['room'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', __('dashboard.groups.schedules.controller.room_required_for_offline_group'));
        }

        // Check for time conflicts
        $conflictingSchedule = GroupSchedule::where('group_id', $validated['group_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where(function ($query) use ($validated) {
                $query->where('start_time', '<', $validated['end_time'])
                    ->where('end_time', '>', $validated['start_time']);
            })
            ->first();

        if ($conflictingSchedule) {
            return redirect()->back()
                ->withInput()
                ->with('error', __('dashboard.groups.schedules.controller.schedule_time_conflict'));
        }

        try {
            DB::beginTransaction();

            $schedule = GroupSchedule::create($validated);

            // ✅ الـ Observer هيتولّد المحاضرات تلقائياً
            // بس لو عايز ترجع عدد المحاضرات المولّدة:
            $lecturesCount = $group->lectures()->count();
            \Log::info("Generated {$lecturesCount} lectures for schedule ID: {$schedule->id}");

            DB::commit();

            $response = [
                'success' => true,
                'data' => $schedule,
                'message' => __('dashboard.groups.schedules.controller.group_schedule_created_successfully'),
                'lectures_generated' => $lecturesCount,
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.groups.schedules', $group->id)
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('GroupSchedule creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $response = [
                'success' => false,
                'message' => __('dashboard.groups.schedules.controller.group_schedule_creation_failed'),
                'error' => config('app.debug') ? $e->getMessage() : null,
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
        // Eager load relationships to prevent N+1 queries
        $schedule = GroupSchedule::with(['group.course'])->findOrFail($id);

        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $schedule,
                'message' => __('dashboard.groups.schedules.controller.group_schedule_retrieved_successfully')
            ]);
        }

        return view('dashboard.groups.schedules.show', compact('schedule'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $schedule = GroupSchedule::with(['group.course'])->findOrFail($id);
        $groups = \App\Models\Group::all();

        return view('dashboard.groups.schedules.edit', compact('schedule', 'groups'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $schedule = GroupSchedule::findOrFail($id);

        $validated = $request->validate([
            'group_id' => 'required|exists:groups,id',
            'day_of_week' => 'required|integer|min:0|max:6',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:255',
            'online_link' => 'nullable|string|max:500',
        ]);

        $group = \App\Models\Group::findOrFail($validated['group_id']);

        // Check if group delivery mode matches the schedule
        if ($group->delivery_mode === 'online' && empty($validated['online_link'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', __('dashboard.groups.schedules.controller.online_link_required_for_online_group'));
        }

        if ($group->delivery_mode === 'offline' && empty($validated['room'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', __('dashboard.groups.schedules.controller.room_required_for_offline_group'));
        }

        // Check for time conflicts (excluding current schedule)
        $conflictingSchedule = GroupSchedule::where('group_id', $validated['group_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where('id', '!=', $schedule->id)
            ->where(function ($query) use ($validated) {
                $query->where('start_time', '<', $validated['end_time'])
                    ->where('end_time', '>', $validated['start_time']);
            })
            ->first();

        if ($conflictingSchedule) {
            return redirect()->back()
                ->withInput()
                ->with('error', __('dashboard.groups.schedules.controller.schedule_time_conflict'));
        }

        try {
            DB::beginTransaction();

            $schedule->update($validated);

            // ✅ الـ Observer هيتحدث المحاضرات تلقائياً
            $updatedLecturesCount = $schedule->lectures()
                ->where('status', \App\Enums\LectureStatus::Scheduled)
                ->count();

            DB::commit();

            $response = [
                'success' => true,
                'data' => $schedule,
                'message' => __('dashboard.groups.schedules.controller.group_schedule_updated_successfully'),
                'lectures_updated' => $updatedLecturesCount,
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.groups.schedules', $group->id)
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('GroupSchedule update failed', [
                'schedule_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $response = [
                'success' => false,
                'message' => __('dashboard.groups.schedules.controller.group_schedule_update_failed'),
                'error' => config('app.debug') ? $e->getMessage() : null,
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
        $schedule = GroupSchedule::findOrFail($id);
        $groupId = $schedule->group_id;

        try {
            DB::beginTransaction();

            // ✅ الـ Observer هيحذف المحاضرات المرتبطة تلقائياً
            $deletedLecturesCount = $schedule->lectures()
                ->where('status', \App\Enums\LectureStatus::Scheduled)
                ->count();

            $schedule->delete();

            DB::commit();

            $response = [
                'success' => true,
                'message' => __('dashboard.groups.schedules.controller.group_schedule_deleted_successfully'),
                'lectures_deleted' => $deletedLecturesCount,
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.groups.schedules', $groupId)
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('GroupSchedule deletion failed', [
                'schedule_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $response = [
                'success' => false,
                'message' => __('dashboard.groups.schedules.controller.group_schedule_deletion_failed'),
                'error' => config('app.debug') ? $e->getMessage() : null,
            ];

            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response, 500);
            }

            return redirect()
                ->back()
                ->with('error', $response['message']);
        }
    }

    // public function destroy(Request $request, string $id)
    // {
    //     $schedule = GroupSchedule::findOrFail($id);

    //     try {
    //         $schedule->delete();

    //         $response = [
    //             'success' => true,
    //             'message' => __('dashboard.groups.schedules.controller.group_schedule_deleted_successfully')
    //         ];

    //         // Return JSON for API requests, redirect for web requests
    //         if ($request->expectsJson() || $request->wantsJson()) {
    //             return response()->json($response);
    //         }

    //         return redirect()
    //             ->route('dashboard.group-schedules.index')
    //             ->with('success', $response['message']);

    //     } catch (\Exception $e) {
    //         $response = [
    //             'success' => false,
    //             'message' => __('dashboard.groups.schedules.controller.group_schedule_deletion_failed'),
    //             'error' => $e->getMessage()
    //         ];

    //         if ($request->expectsJson() || $request->wantsJson()) {
    //             return response()->json($response, 500);
    //         }

    //         return redirect()
    //             ->back()
    //             ->with('error', $response['message']);
    //     }
    // }


    /**
     * Get next occurrence of the schedule.
     */
    public function getNextOccurrence(Request $request, string $id)
    {
        try {
            $schedule = GroupSchedule::findOrFail($id);

            $fromDate = $request->has('from_date')
                ? Carbon::parse($request->from_date)
                : Carbon::now();

            $nextOccurrence = $schedule->getNextOccurrence($fromDate);

            return response()->json([
                'success' => true,
                'data' => [
                    'date' => $nextOccurrence->format('Y-m-d'),
                    'time' => $nextOccurrence->format('H:i'),
                    'datetime' => $nextOccurrence->toISOString(),
                ],
                'message' => __('dashboard.groups.schedules.controller.next_occurrence_retrieved_successfully')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.groups.schedules.controller.failed_to_get_next_occurrence'),
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get previous occurrence of the schedule.
     */
    public function getPreviousOccurrence(Request $request, string $id)
    {
        try {
            $schedule = GroupSchedule::findOrFail($id);

            $fromDate = $request->has('from_date')
                ? Carbon::parse($request->from_date)
                : Carbon::now();

            $previousOccurrence = $schedule->getPreviousOccurrence($fromDate);

            return response()->json([
                'success' => true,
                'data' => [
                    'date' => $previousOccurrence->format('Y-m-d'),
                    'time' => $previousOccurrence->format('H:i'),
                    'datetime' => $previousOccurrence->toISOString(),
                ],
                'message' => __('dashboard.groups.schedules.controller.previous_occurrence_retrieved_successfully')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.groups.schedules.controller.failed_to_get_previous_occurrence'),
                'error' => $e->getMessage()
            ], 500);
        }
    }
}