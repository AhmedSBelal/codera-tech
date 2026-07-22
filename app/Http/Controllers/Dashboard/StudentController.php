<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Branch;
use App\Models\Student;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;

class StudentController extends Controller
{
    public function index(Request $request)
    {

        abort_unless(auth()->user()->can(\App\Enums\Permission::VIEW_STUDENTS->value), 403);

        $query = Student::with(['profile', 'branches']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status') && $request->status !== '') {
            $query->where('is_active', $request->status);
        }

        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;
        $students = $query->latest()->paginate($perPage)->withQueryString();

        return view('dashboard.students.index', compact('students'));
    }

    public function create()
    {
        abort_unless(auth()->user()->can(\App\Enums\Permission::CREATE_STUDENTS->value), 403);

        $branches = Branch::where('is_active', true)->get();
        return view('dashboard.students.create', compact('branches'));
    }

    public function store(StoreStudentRequest $request)
    {

        abort_unless(auth()->user()->can(\App\Enums\Permission::CREATE_STUDENTS->value), 403);

        try {
            $student = Student::create($request->only([
                'name',
                'email',
                'phone',
            ]));

            $updateData['is_active'] = $request->boolean('is_active');

            $student->update($updateData);

            // Create profile
            $student->profile()->create($request->only([
                'guardian_phone',
                'education_level',
                'age',
                'notes'
            ]));

            // Sync branches
            if ($request->filled('branches')) {
                $student->branches()->sync($request->branches);
            }

            return redirect()->route('dashboard.students.index')
                ->with('success', __('dashboard.students.controller.student_created_success'));
        } catch (\Exception $e) {
            return back()->with('error', __('dashboard.students.controller.student_created_error', ['message' => $e->getMessage()]))
                ->withInput();
        }
    }

    public function show(Student $student)
    {
        $student->load(['profile', 'branches', 'creator', 'updater']);
        return view('dashboard.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        abort_unless(auth()->user()->can(\App\Enums\Permission::EDIT_STUDENTS->value), 403);

        $student->load(['profile', 'branches']);
        $branches = Branch::where('is_active', true)->get();
        return view('dashboard.students.edit', compact('student', 'branches'));
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        abort_unless(auth()->user()->can(\App\Enums\Permission::EDIT_STUDENTS->value), 403);

        try {
            $student->update($request->only([
                'name',
                'email',
                'phone',
            ]));

            $updateData['is_active'] = $request->boolean('is_active');

            $student->update($updateData);

            // Update or create profile
            $student->profile()->updateOrCreate(
                ['student_id' => $student->id],
                $request->only(['guardian_phone', 'education_level', 'age', 'notes'])
            );

            // Sync branches
            if ($request->filled('branches')) {
                $student->branches()->sync($request->branches);
            } else {
                $student->branches()->detach();
            }

            return redirect()->route('dashboard.students.index')
                ->with('success', __('dashboard.students.controller.student_updated_success'));
        } catch (\Exception $e) {
            return back()->with('error', __('dashboard.students.controller.student_updated_error', ['message' => $e->getMessage()]))
                ->withInput();
        }
    }

    public function destroy(Student $student)
    {
        try {
            $student->delete();
            return redirect()->route('dashboard.students.index')
                ->with('success', __('dashboard.students.controller.student_deleted_success'));
        } catch (\Exception $e) {
            return back()->with('error', __('dashboard.students.controller.student_deleted_error', ['message' => $e->getMessage()]));
        }
    }

    public function toggleStatus(Student $student)
    {
        try {
            $student->update(['is_active' => !$student->is_active]);
            return back()->with('success', __('dashboard.students.controller.student_status_updated_success'));
        } catch (\Exception $e) {
            return back()->with('error', __('dashboard.students.controller.student_status_updated_error', ['message' => $e->getMessage()]));
        }
    }

}