<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Branch;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class BranchController extends Controller
{
    /**
     * Display a listing of branches.
     */
    public function index()
    {
        $branches = Branch::with('translations')
            ->latest()
            ->paginate(10);

        return view('dashboard.branches.index', compact('branches'));
    }

    /**
     * Show the form for creating a new branch.
     */
    public function create()
    {
        return view('dashboard.branches.create');
    }

    /**
     * Store a newly created branch in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name_ar' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    $exists = \App\Models\BranchTranslation::where('field_name', 'name')
                        ->where('language', 'ar')
                        ->where('field_value', $value)
                        ->exists();
                    
                    if ($exists) {
                        $fail(__('dashboard.branches.controller.arabic_name_taken'));
                    }
                },
            ],
            'name_en' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->filled('name_en')) {
                        $exists = \App\Models\BranchTranslation::where('field_name', 'name')
                            ->where('language', 'en')
                            ->where('field_value', $value)
                            ->exists();
                        
                        if ($exists) {
                            $fail(__('dashboard.branches.controller.english_name_taken'));
                        }
                    }
                },
            ],
            'address_ar' => 'nullable|string',
            'address_en' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'is_active' => 'sometimes',
        ]);

        DB::beginTransaction();
        try {
            $branch = Branch::create([
                'slug' => Str::slug($request->name_en ?? $request->name_ar),
                'phone' => $request->phone,
                'email' => $request->email,
                'is_active' => $request->has('is_active'),
                'created_by' => Auth::id(),
            ]);

            // Save translations
            $branch->setTranslation('name', $request->name_ar, 'ar');
            if ($request->filled('name_en')) {
                $branch->setTranslation('name', $request->name_en, 'en');
            }

            if ($request->filled('address_ar')) {
                $branch->setTranslation('address', $request->address_ar, 'ar');
            }
            if ($request->filled('address_en')) {
                $branch->setTranslation('address', $request->address_en, 'en');
            }

            DB::commit();

            return redirect()->route('dashboard.branches.index')
                ->with('success', __('dashboard.branches.controller.created_success'));
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating branch: ' . $e->getMessage());
            return back()->with('error', __('dashboard.branches.controller.created_error'))
                ->withInput();
        }
    }


    public function show(Branch $branch)
    {
        // $branch->load('translations', 'groups', 'students', 'enrollments');
        $branch->load('translations');
        
        return view('dashboard.branches.show', compact('branch'));
    }

    /**
     * Show the form for editing the specified branch.
     */
    public function edit(Branch $branch)
    {
        $branch->load('translations');
        
        return view('dashboard.branches.edit', compact('branch'));
    }

    /**
     * Update the specified branch in storage.
     */
    public function update(Request $request, Branch $branch)
    {
        $request->validate([
            'name_ar' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($branch) {
                    $exists = \App\Models\BranchTranslation::where('field_name', 'name')
                        ->where('language', 'ar')
                        ->where('field_value', $value)
                        ->where('branch_id', '!=', $branch->id)
                        ->exists();
                    
                    if ($exists) {
                        $fail(__('dashboard.branches.controller.arabic_name_taken'));
                    }
                },
            ],
            'name_en' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($request, $branch) {
                    if ($request->filled('name_en')) {
                        $exists = \App\Models\BranchTranslation::where('field_name', 'name')
                            ->where('language', 'en')
                            ->where('field_value', $value)
                            ->where('branch_id', '!=', $branch->id)
                            ->exists();
                        
                        if ($exists) {
                            $fail(__('dashboard.branches.controller.english_name_taken'));
                        }
                    }
                },
            ],
            'address_ar' => 'nullable|string',
            'address_en' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'is_active' => 'sometimes',
        ]);

        DB::beginTransaction();
        try {
            $branch->update([
                'slug' => Str::slug($request->name_en ?? $request->name_ar),
                'phone' => $request->phone,
                'email' => $request->email,
                'is_active' => $request->has('is_active'),
                'updated_by' => Auth::id(),
            ]);

            // Update translations
            $branch->setTranslation('name', $request->name_ar, 'ar');
            if ($request->filled('name_en')) {
                $branch->setTranslation('name', $request->name_en, 'en');
            }

            if ($request->filled('address_ar')) {
                $branch->setTranslation('address', $request->address_ar, 'ar');
            }
            if ($request->filled('address_en')) {
                $branch->setTranslation('address', $request->address_en, 'en');
            }

            DB::commit();

            return redirect()->route('dashboard.branches.index')
                ->with('success', __('dashboard.branches.controller.updated_success'));
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error updating branch: ' . $e->getMessage());
            return back()->with('error', __('dashboard.branches.controller.updated_error'))
                ->withInput();
        }
    }

    /**
     * Remove the specified branch from storage.
     */
    public function destroy(Branch $branch)
    {
        try {
            $branch->delete();

            return redirect()->route('dashboard.branches.index')
                ->with('success', __('dashboard.branches.controller.deleted_success'));
        } catch (\Exception $e) {
            return back()->with('error', __('dashboard.branches.controller.deleted_error', ['message' => $e->getMessage()]));
        }
    }

    /**
     * Toggle branch active status.
     */
    public function toggleStatus(Branch $branch)
    {
        try {
            $branch->update([
                'is_active' => !$branch->is_active,
                'updated_by' => Auth::id(),
            ]);

            return back()->with('success', __('dashboard.branches.controller.status_updated_success'));
        } catch (\Exception $e) {
            return back()->with('error', __('dashboard.branches.controller.status_updated_error', ['message' => $e->getMessage()]));
        }
    }
}