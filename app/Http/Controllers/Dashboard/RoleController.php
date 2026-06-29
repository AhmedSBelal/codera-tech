<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\Permission;

use function Psy\debug;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        abort_unless(auth()->user()->can(\App\Enums\Permission::VIEW_ROLES->value), 403);
        
        $query = Role::with(['permissions'])
            ->withCount('permissions', 'users');

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('label', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status') && $request->status !== '') {
            $isActive = $request->status === '1' ? true : false;
            $query->where('is_active', $isActive);
        }

        // Filter by guard
        if ($request->has('guard') && !empty($request->guard)) {
            $query->where('guard_name', $request->guard);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;
        $roles = $query->paginate($perPage)->appends($request->except('page'));

        // Get all permissions for the create/edit modals
        $permissions = Permission::where('is_active', true)
            ->orderBy('module')
            ->orderBy('name')
            ->get()
            ->groupBy('module');

        // Get available guards
        $guards = $this->getAvailableGuards();

        // dd($permissions);

        return view('dashboard.roles.index', compact('roles', 'permissions', 'guards'));
    }

    /**
     * Get available guards from config
     */
    private function getAvailableGuards()
    {
        return array_keys(config('auth.guards'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        abort_unless(auth()->user()->can(\App\Enums\Permission::CREATE_ROLES->value), 403);

        $validator = Validator::make($request->all(), [
            'label' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'guard_name' => 'required|string',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
            'is_active' => 'nullable',
        ]);

        // Add custom validation for guard_name
        $validator->after(function ($validator) use ($request) {
            $availableGuards = $this->getAvailableGuards();
            if (!in_array($request->guard_name, $availableGuards)) {
                $validator->errors()->add('guard_name', __('dashboard.roles.controller.invalid_guard'));
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        // Generate slug from label
        $roleName = Str::slug($request->label);

        // Check if role name already exists
        if (Role::where('name', $roleName)->where('guard_name', $request->guard_name)->exists()) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.roles.controller.role_name_exists'),
                'errors' => ['label' => [__('dashboard.roles.controller.role_name_exists')]]
            ], 422);
        }

        try {
            $role = Role::create([
                'name' => $roleName,
                'label' => $request->label,
                'description' => $request->description,
                'guard_name' => $request->guard_name,
                'is_active' => $request->boolean('is_active', true),
            ]);

            // Sync permissions
            
            if ($request->has('permissions') && is_array($request->permissions)) {
                $permissions = Permission::whereIn('id', $request->permissions)->get()->pluck('name')->toArray();
                $role->syncPermissions($permissions);
            }

            return response()->json([
                'success' => true,
                'message' => __('dashboard.roles.controller.role_created_successfully'),
                'role' => $role->load('permissions')
            ]);
        } catch (\Exception $e) {
            \Log::error('Role creation failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('dashboard.roles.controller.failed_to_create_role')
            ], 500);
        }
    }

    public function show(Role $role)
    {

        abort_unless(auth()->user()->can(\App\Enums\Permission::VIEW_ROLE_DETAILS->value), 403);

        $role->load(['permissions', 'users']);
        
        return response()->json([
            'id' => $role->id,
            'name' => $role->name,
            'label' => $role->label,
            'description' => $role->description,
            'guard_name' => $role->guard_name,
            'is_active' => $role->is_active,
            'created_at' => $role->created_at,
            'updated_at' => $role->updated_at,
            'permissions' => $role->permissions->pluck('id')->toArray(),
            'permissions_count' => $role->permissions->count(),
            'permissions_detailed' => $role->permissions->map(function($permission) {
                return [
                    'id' => $permission->id,
                    'name' => $permission->name,
                    'label' => $permission->label,
                    'description' => $permission->description,
                    'module' => $permission->module,
                ];
            }),
            'users_count' => $role->users->count(),
            'users' => $role->users->take(10)->map(function($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'avatar' => $user->avatar,
                    'is_active' => $user->is_active,
                ];
            }),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {

        abort_unless(auth()->user()->can(\App\Enums\Permission::EDIT_ROLES->value), 403);
       
        $validator = Validator::make($request->all(), [
            'label' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'guard_name' => 'required|string',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
            'is_active' => 'nullable',
        ]);

        // Add custom validation for guard_name
        $validator->after(function ($validator) use ($request, $role) {
            $availableGuards = $this->getAvailableGuards();
            if (!in_array($request->guard_name, $availableGuards)) {
                $validator->errors()->add('guard_name', __('dashboard.roles.controller.invalid_guard'));
            }

            // Check if role name already exists (excluding current role)
            $newRoleName = Str::slug($request->label);
            $existingRole = Role::where('name', $newRoleName)
                ->where('guard_name', $request->guard_name)
                ->where('id', '!=', $role->id)
                ->first();
            
            if ($existingRole) {
                $validator->errors()->add('label', __('dashboard.roles.controller.role_name_exists'));
            }
        });

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Generate new slug from label
            $roleName = Str::slug($request->label);

            // Update role
            $role->update([
                'name' => $roleName,
                'label' => $request->label,
                'description' => $request->description,
                'guard_name' => $request->guard_name,
                'is_active' => $request->boolean('is_active', true),
            ]);

            // Sync permissions
           
            if ($request->has('permissions') && is_array($request->permissions)) {
                $permissions = Permission::whereIn('id', $request->permissions)->get()->pluck('name')->toArray();
                $role->syncPermissions($permissions);
            } else {
                // If no permissions are provided, remove all permissions
                $role->syncPermissions([]);
            }

            return response()->json([
                'success' => true,
                'message' => __('dashboard.roles.controller.role_updated_successfully'),
                'role' => $role->load('permissions')
            ]);
        } catch (\Exception $e) {
            \Log::error('Role update failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('dashboard.roles.controller.failed_to_update_role')
            ], 500);
        }
    }

    /**
     * Toggle role status
     */
    public function toggleStatus(Role $role)
    {

        abort_unless(auth()->user()->can(\App\Enums\Permission::EDIT_ROLES->value), 403);

        try {
            $role->update(['is_active' => !$role->is_active]);

            return response()->json([
                'success' => true,
                'message' => __('dashboard.roles.controller.status_updated'),
                'is_active' => $role->is_active
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('dashboard.roles.controller.failed_to_update_status')
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {

        abort_unless(auth()->user()->can(\App\Enums\Permission::DELETE_ROLES->value), 403);

        try {
            // Optional: Check if role has users assigned
            if ($role->users()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.roles.controller.role_has_users', [
                        'count' => $role->users()->count()
                    ])
                ], 422);
            }

            // Store role name for the success message
            $roleName = $role->label ?? $role->name;

            // Delete the role
            $role->delete();

            return response()->json([
                'success' => true,
                'message' => __('dashboard.roles.controller.role_deleted_successfully', [
                    'name' => $roleName
                ])
            ]);
        } catch (\Exception $e) {
            \Log::error('Role deletion failed: ' . $e->getMessage(), [
                'role_id' => $role->id,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => __('dashboard.roles.controller.failed_to_delete_role')
            ], 500);
        }
    }

    /**
     * Bulk delete roles
     */
    public function bulkDelete(Request $request)
    {

        abort_unless(auth()->user()->can(\App\Enums\Permission::DELETE_ROLES->value), 403);

        $validator = Validator::make($request->all(), [
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:roles,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            $count = Role::whereIn('id', $request->ids)->delete();

            return response()->json([
                'success' => true,
                'message' => __('dashboard.roles.controller.bulk_delete_success', ['count' => $count])
            ]);
        } catch (\Exception $e) {
            \Log::error('Bulk delete failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('dashboard.roles.controller.bulk_delete_failed')
            ], 500);
        }
    }
}