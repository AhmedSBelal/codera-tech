<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\GroupMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GroupMemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = GroupMember::with(['group', 'student']);
        
        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        // Filter by group
        if ($request->has('group_id')) {
            $query->where('group_id', $request->group_id);
        }
        
        // Filter by student
        if ($request->has('student_id')) {
            $query->where('student_id', $request->student_id);
        }
        
        $members = $query->orderBy('joined_at', 'desc')
                       ->paginate($request->get('per_page', 15));
        
        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $members,
                'message' => __('messages.group_members_retrieved_successfully')
            ]);
        }
        
        return view('dashboard.group-members.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $groups = \App\Models\Group::all();
        $students = \App\Models\Student::all();
        
        return view('dashboard.group-members.create', compact('groups', 'students'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'group_id' => 'required|exists:groups,id',
            'student_id' => 'required|exists:students,id',
            'status' => ['required', Rule::in(['active', 'suspended'])],
            'joined_at' => 'required|date',
        ]);
        
        // Check if student is already a member of the group
        $existingMember = GroupMember::where('group_id', $validated['group_id'])
                                    ->where('student_id', $validated['student_id'])
                                    ->first();
        
        if ($existingMember) {
            return response()->json([
                'success' => false,
                'message' => __('messages.student_already_member_of_group')
            ], 400);
        }
        
        try {
            $member = GroupMember::create($validated);
            
            $response = [
                'success' => true,
                'data' => $member,
                'message' => __('messages.group_member_created_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.group-members.show', $member->id)
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('messages.group_member_creation_failed'),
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
        $member = GroupMember::with(['group', 'student'])->findOrFail($id);
        
        // Return JSON for API requests, view for web requests
        if ($request->expectsJson() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $member,
                'message' => __('messages.group_member_retrieved_successfully')
            ]);
        }
        
        return view('dashboard.group-members.show', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $member = GroupMember::findOrFail($id);
        $groups = \App\Models\Group::all();
        $students = \App\Models\Student::all();
        
        return view('dashboard.group-members.edit', compact('member', 'groups', 'students'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $member = GroupMember::findOrFail($id);
        
        $validated = $request->validate([
            'status' => ['required', Rule::in(['active', 'left', 'completed', 'suspended'])],
            'joined_at' => 'required|date',
            'left_at' => 'nullable|date|after_or_equal:joined_at',
        ]);
        
        try {
            $member->update($validated);
            
            $response = [
                'success' => true,
                'data' => $member,
                'message' => __('messages.group_member_updated_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.group-members.show', $member->id)
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('messages.group_member_update_failed'),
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
        $member = GroupMember::findOrFail($id);
        
        try {
            $member->delete();
            
            $response = [
                'success' => true,
                'message' => __('messages.group_member_deleted_successfully')
            ];

            // Return JSON for API requests, redirect for web requests
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json($response);
            }

            return redirect()
                ->route('dashboard.group-members.index')
                ->with('success', $response['message']);

        } catch (\Exception $e) {
            $response = [
                'success' => false,
                'message' => __('messages.group_member_deletion_failed'),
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
     * Mark member as left.
     */
    public function leave(Request $request, string $id)
    {
        $member = GroupMember::findOrFail($id);
        
        try {
            $success = $member->leave();
            
            if (!$success) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.member_cannot_leave')
                ], 400);
            }
            
            $response = [
                'success' => true,
                'data' => $member,
                'message' => __('messages.member_left_successfully')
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
                'message' => __('messages.member_leave_failed'),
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
     * Mark member as completed.
     */
    public function complete(Request $request, string $id)
    {
        $member = GroupMember::findOrFail($id);
        
        try {
            $success = $member->complete();
            
            if (!$success) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.member_cannot_complete')
                ], 400);
            }
            
            $response = [
                'success' => true,
                'data' => $member,
                'message' => __('messages.member_completed_successfully')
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
                'message' => __('messages.member_completion_failed'),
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
     * Suspend member.
     */
    public function suspend(Request $request, string $id)
    {
        $member = GroupMember::findOrFail($id);
        
        try {
            $success = $member->suspend();
            
            if (!$success) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.member_cannot_suspend')
                ], 400);
            }
            
            $response = [
                'success' => true,
                'data' => $member,
                'message' => __('messages.member_suspended_successfully')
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
                'message' => __('messages.member_suspension_failed'),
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
     * Reactivate member.
     */
    public function reactivate(Request $request, string $id)
    {
        $member = GroupMember::findOrFail($id);
        
        try {
            $success = $member->reactivate();
            
            if (!$success) {
                return response()->json([
                    'success' => false,
                    'message' => __('messages.member_cannot_reactivate')
                ], 400);
            }
            
            $response = [
                'success' => true,
                'data' => $member,
                'message' => __('messages.member_reactivated_successfully')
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
                'message' => __('messages.member_reactivation_failed'),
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
}