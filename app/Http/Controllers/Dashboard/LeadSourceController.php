<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Models\LeadSource;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;

class LeadSourceController extends Controller
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:' . Permission::VIEW_LEAD_SOURCES->value, only: ['index']),
            new Middleware('can:' . Permission::CREATE_LEAD_SOURCES->value, only: ['store']),
            new Middleware('can:' . Permission::EDIT_LEAD_SOURCES->value, only: ['edit', 'update', 'toggleActive']),
            new Middleware('can:' . Permission::DELETE_LEAD_SOURCES->value, only: ['destroy']),
        ];
    }

    public function index(Request $request)
    {
        $query = LeadSource::withCount('leads');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                  ->orWhere('name_ar', 'like', "%{$search}%")
                  ->orWhere('key', 'like', "%{$search}%");
            });
        }

        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;
        $sources = $query->ordered()->paginate($perPage)->withQueryString();

        return view('dashboard.lead-sources.index', compact('sources'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'key'        => 'required|string|max:100|alpha_dash|unique:lead_sources,key',
            'name_en'    => 'required|string|max:255',
            'name_ar'    => 'required|string|max:255',
            'is_active'  => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $leadSource = LeadSource::create($validated);

        $message = __('dashboard.lead_sources.controller.created_successfully');

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message, 'source' => $leadSource]);
        }

        return redirect()->route('dashboard.lead-sources.index')->with('success', $message);
    }

    /**
     * Now used purely as a JSON endpoint (fetched by the edit modal).
     */
    public function edit(LeadSource $leadSource)
    {
        return response()->json(['source' => $leadSource]);
    }

    public function update(Request $request, LeadSource $leadSource)
    {
        $validated = $request->validate([
            'key'        => 'required|string|max:100|alpha_dash|unique:lead_sources,key,' . $leadSource->id,
            'name_en'    => 'required|string|max:255',
            'name_ar'    => 'required|string|max:255',
            'is_active'  => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $leadSource->update($validated);

        $message = __('dashboard.lead_sources.controller.updated_successfully');

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return redirect()->route('dashboard.lead-sources.index')->with('success', $message);
    }

    public function toggleActive(Request $request, LeadSource $leadSource)
    {
        $leadSource->update(['is_active' => !$leadSource->is_active]);

        $message = __('dashboard.lead_sources.controller.updated_successfully');

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return redirect()->back()->with('success', $message);
    }

    public function destroy(Request $request, LeadSource $leadSource)
    {
        if (!$leadSource->canBeDeleted()) {
            $message = __('dashboard.lead_sources.controller.cannot_delete_has_leads', [
                'count' => $leadSource->leadsCount(),
            ]);

            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }

            return redirect()->back()->with('error', $message);
        }

        $leadSource->delete();

        $message = __('dashboard.lead_sources.controller.deleted_successfully');

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return redirect()->route('dashboard.lead-sources.index')->with('success', $message);
    }
}