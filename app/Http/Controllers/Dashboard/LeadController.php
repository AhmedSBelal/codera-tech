<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Lead;
use App\Models\Branch;
use App\Models\Course;
use App\Models\Student;
use App\Enums\LeadSource;
use App\Enums\LeadStatus;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class LeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Eager load relationships to prevent N+1 queries
        $leads = Lead::with(['branch', 'interestedCourse', 'assignedStudent'])
            ->latest()
            ->paginate(15);

        return view('dashboard.leads.index', compact('leads'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get all data needed for the dropdowns
        $branches = Branch::all();
        $courses = Course::all();
        $students = Student::all();
        $sources = LeadSource::labels();
        $statuses = LeadStatus::labels();

        return view('dashboard.leads.create', compact('branches', 'courses', 'students', 'sources', 'statuses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:leads,email',
            'phone' => 'required|string|max:20',
            'branch_id' => 'nullable|integer|exists:branches,id',
            'interested_course_id' => 'nullable|integer|exists:courses,id',
            'preferred_mode' => 'nullable|string|max:255',
            'source' => ['required', 'string', 'in:' . implode(',', LeadSource::values())],
            'message' => 'nullable|string',
            'status' => ['required', 'string', 'in:' . implode(',', LeadStatus::values())],
            'assigned_to' => 'nullable|integer|exists:students,id',
        ]);

        // Add the user who is creating the lead
        $validatedData['created_by'] = auth()->id();
        $validatedData['updated_by'] = auth()->id();

        Lead::create($validatedData);

        return redirect()->route('dashboard.leads.index')
            ->with('success', __('dashboard.leads.controller.created_successfully'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Lead $lead)
    {
        // Eager load all relationships for the detail view
        $lead->load(['branch', 'interestedCourse', 'assignedStudent', 'creator', 'editor']);

        return view('dashboard.leads.show', compact('lead'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Lead $lead)
    {
        // Get all data needed for the dropdowns
        $branches = Branch::all();
        $courses = Course::all();
        $students = Student::all();
        $sources = LeadSource::labels();
        $statuses = LeadStatus::labels();

        return view('dashboard.leads.edit', compact('lead', 'branches', 'courses', 'students', 'sources', 'statuses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Lead $lead)
    {
        $validatedData = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:leads,email,' . $lead->id, // Ignore current lead's email
            'phone' => 'required|string|max:20',
            'branch_id' => 'nullable|integer|exists:branches,id',
            'interested_course_id' => 'nullable|integer|exists:courses,id',
            'preferred_mode' => 'nullable|string|max:255',
            'source' => ['required', 'string', 'in:' . implode(',', LeadSource::values())],
            'message' => 'nullable|string',
            'status' => ['required', 'string', 'in:' . implode(',', LeadStatus::values())],
            'assigned_to' => 'nullable|integer|exists:students,id',
        ]);

        // Add the user who is updating the lead
        $validatedData['updated_by'] = auth()->id();

        $lead->update($validatedData);

        return redirect()->route('dashboard.leads.index')
            ->with('success', __('dashboard.leads.controller.updated_successfully'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lead $lead)
    {
        // Because you used SoftDeletes, this will perform a "soft delete"
        $lead->delete();

        return redirect()->route('dashboard.leads.index')
            ->with('success', __('dashboard.leads.controller.deleted_successfully'));
    }
}