<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\LeadSource;
use App\Enums\LeadStatus;
use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Course;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Log;

class LeadController extends Controller
{

    public static function middleware(): array
    {
        return [
            new Middleware('can:' . Permission::VIEW_LEADS->value, only: ['index', 'show']),
            new Middleware('can:' . Permission::CREATE_LEADS->value, only: ['create', 'store']),
            new Middleware('can:' . Permission::EDIT_LEADS->value, only: ['edit', 'update', 'convertToStudent']),
            new Middleware('can:' . Permission::DELETE_LEADS->value, only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Add filtering functionality
        $query = Lead::with(['branch', 'interestedCourse', 'student']);
        
        // Search by name, email, or phone
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        
        // Filter by source
        if ($request->filled('source')) {
            $query->where('source_id', $request->input('source')); // بدل source
        }
        
        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;
        $leads = $query->latest()->paginate($perPage)->withQueryString();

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
        $sources = LeadSource::active()->ordered()->get();
        $statuses = LeadStatus::labels();

        return view('dashboard.leads.create', compact('branches', 'courses', 'sources', 'statuses'));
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
            'source_id' => ['required', 'integer', 'exists:lead_sources,id'],
            'message' => 'nullable|string',
            'status' => ['required', 'string', 'in:' . implode(',', LeadStatus::values())],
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
        $lead->load(['branch', 'interestedCourse', 'creator', 'editor', 'student']);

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
        $sources = LeadSource::active()
        ->orWhere('id', $lead->source_id)
        ->ordered()->get();
        $statuses = LeadStatus::labels();

        return view('dashboard.leads.edit', compact('lead', 'branches', 'courses', 'sources', 'statuses'));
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
            'source_id' => ['required', 'integer', 'exists:lead_sources,id'],
            'message' => 'nullable|string',
            'status' => ['required', 'string', 'in:' . implode(',', LeadStatus::values())],
        ]);

        // Add the user who is updating the lead
        $validatedData['updated_by'] = auth()->id();

        $lead->update($validatedData);

        return redirect()->route('dashboard.leads.index')
            ->with('success', __('dashboard.leads.controller.updated_successfully'));
    }

    /**
     * Convert a lead to a student
     */
    public function convertToStudent(Lead $lead)
    {
        try {
            $student = $lead->convertToStudent();

            return redirect()->route('dashboard.students.show', $student)
                ->with('success', __('dashboard.leads.controller.converted_successfully', ['name' => $lead->full_name]));
        } catch (\Exception $e) {
            Log::error('error here >> ' . $e->getMessage());
            return redirect()->back()
                ->with('error', __('dashboard.leads.controller.conversion_failed', ['error' => $e->getMessage()]));
        }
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