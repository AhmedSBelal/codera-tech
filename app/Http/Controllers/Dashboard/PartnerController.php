<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\PartnerType;
use App\Enums\Permission;
use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\Middleware;

class PartnerController extends Controller
{

    public static function middleware(): array
    {
        return [
            new Middleware('can:' . Permission::VIEW_PARTNERS->value, only: ['index', 'show']),
            new Middleware('can:' . Permission::CREATE_PARTNERS->value, only: ['create', 'store']),
            new Middleware('can:' . Permission::EDIT_PARTNERS->value, only: ['edit', 'update']),
            new Middleware('can:' . Permission::DELETE_PARTNERS->value, only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Start with a query builder
        $query = Partner::query();

        // Filter by name (search)
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by status (active/inactive)
        if ($request->filled('is_active')) {
            // The boolean() method converts '1', 'true', 'on' to true and '0', 'false', 'off' to false
            $query->where('is_active', $request->boolean('is_active'));
        }

        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;
        // Get the paginated results, maintaining the order
        $partners = $query->latest()->paginate($perPage);

        // Append current query parameters to pagination links
        $partners->appends($request->query());

        return view('dashboard.partners.index', compact('partners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $partnerTypes = PartnerType::labels(); // Get labels for the dropdown
        return view('dashboard.partners.create', compact('partnerTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validate the request data (is_active is removed from here)
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:partners,email',
            'phone' => 'nullable|string|max:20',
            'type' => ['required', 'string', 'in:' . implode(',', PartnerType::values())],
            'notes' => 'nullable|string',
            'facebook_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'tiktok_url' => 'nullable|url',
            'website_url' => 'nullable|url',
        ]);

        // 2. Manually handle the checkbox state
        // $request->has('is_active') will be true if checked, false if not.
        $validatedData['is_active'] = $request->has('is_active');

        // 3. Add the user who is creating the partner
        $validatedData['created_by'] = auth()->id();
        $validatedData['updated_by'] = auth()->id();

        // 4. Create the partner
        Partner::create($validatedData);

        // 5. Redirect with a success message
        return redirect()->route('dashboard.partners.index')
            ->with('success', __('dashboard.partners.controller.partner_created_successfully'));

    }

    /**
     * Display the specified resource.
     */
    public function show(Partner $partner)
    {
        // Route-Model Binding automatically finds the partner by ID
        return view('dashboard.partners.show', compact('partner'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Partner $partner)
    {
        $partnerTypes = PartnerType::labels();
        return view('dashboard.partners.edit', compact('partner', 'partnerTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Partner $partner)
    {
        // 1. Validate the request data (is_active is removed from here)
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:partners,email,' . $partner->id,
            'phone' => 'nullable|string|max:20',
            'type' => ['required', 'string', 'in:' . implode(',', PartnerType::values())],
            'notes' => 'nullable|string',
            'facebook_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'tiktok_url' => 'nullable|url',
            'website_url' => 'nullable|url',
        ]);

        // 2. Manually handle the checkbox state
        $validatedData['is_active'] = $request->has('is_active');

        // 3. Add the user who is updating the partner
        $validatedData['updated_by'] = auth()->id();

        // 4. Update the partner
        $partner->update($validatedData);

        // 5. Redirect with a success message
        return redirect()->route('dashboard.partners.index')
            ->with('success', __('dashboard.partners.controller.partner_updated_successfully'));

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Partner $partner)
    {
        // Because you used SoftDeletes, this will perform a "soft delete"
        $partner->delete();

        return redirect()->route('dashboard.partners.index')
            ->with('success', __('dashboard.partners.controller.partner_deleted_successfully'));

    }
}