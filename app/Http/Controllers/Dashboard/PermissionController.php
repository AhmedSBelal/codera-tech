<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        abort_unless(auth()->user()->can(\App\Enums\Permission::VIEW_PERMISSIONS->value), 403);
        $query = Permission::query();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('label', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('module', 'like', "%{$search}%");
            });
        }

        // Module filter
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        // dd($request->status);

        // Status filter
        if ($request->filled('status') && $request->status !== '') {
            $isActive = $request->status === '1' ? true : false;
            $query->where('is_active', $isActive);
        }

        // Handle export before pagination
        if ($request->has('export')) {
            return $this->export($request->export, $query->get());
        }

        // Pagination
        $perPage = $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50, 100]) ? $perPage : 10;

        $permissions = $query->latest()->paginate($perPage)->withQueryString();
        $modules = $this->getAvailableModules();
        $guards = $this->getAvailableGuards();

        return view('dashboard.permissions.index', compact('permissions', 'modules', 'guards'));
    }

    /**
     * Get available modules from existing permissions or define custom modules
     */
    private function getAvailableModules()
    {
        return config('permission.modules');
    }

    /**
     * Get available guards from config
     */
    private function getAvailableGuards()
    {
        return config('permission.guards');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $availableGuards = $this->getAvailableGuards();
        $validator = Validator::make($request->all(), [
            'module' => 'required|string|max:255|regex:/^[a-z0-9-]+$/',
            'label' => 'required|string|max:255|unique:permissions,label',
            'description' => 'nullable|string|max:1000',
            'guard_name' => [
                'required',
                'string',
                Rule::in($availableGuards)
            ],
            'is_active' => 'nullable',
        ], [
            'name.regex' => __('dashboard.permissions.controller.permission_name_regex'),
            'module.regex' => __('dashboard.permissions.controller.module_name_regex'),
        ]);

        // Add custom validation for guard_name
        $validator->after(function ($validator) use ($request) {
            $availableGuards = $this->getAvailableGuards();
            if (!in_array($request->guard_name, $availableGuards)) {
                $validator->errors()->add('guard_name', __('dashboard.permissions.controller.invalid_guard'));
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
            $permission = Permission::create([
                // 'name' => strtolower($request->name),
                'name' => Str::slug($request->label),
                'module' => strtolower($request->module),
                'label' => $request->label,
                'description' => $request->description,
                'guard_name' => $request->guard_name,
                'is_active' => $request->boolean('is_active', false),
            ]);


            return response()->json([
                'success' => true,
                'message' => __('dashboard.permissions.controller.permission_created_successfully'),
                'permission' => $permission
            ]);
        } catch (\Exception $e) {
            \Log::error('Permission creation failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('dashboard.permissions.controller.failed_to_create_permission')
            ], 500);
        }
    }

    /**
     * Display the specified resource (JSON only for modal).
     */
    public function show(Permission $permission)
    {
        return response()->json($permission);
    }

    /**
     * Show the form for editing the specified resource (JSON only for modal).
     */
    public function edit(Permission $permission)
    {
        return response()->json($permission);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Permission $permission)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:permissions,name,' . $permission->id . '|regex:/^[a-z0-9-]+$/',
            'module' => 'required|string|max:255|regex:/^[a-z0-9-]+$/',
            'label' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:1000',
            'guard_name' => 'required|string|in:web,api',
            'is_active' => 'nullable',
        ], [
            'name.regex' => __('dashboard.permissions.controller.permission_name_regex'),
            'module.regex' => __('dashboard.permissions.controller.module_name_regex'),
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $permission->update([
                // 'name' => strtolower($request->name),
                'name' => Str::slug($request->label),
                'module' => strtolower($request->module),
                'label' => $request->label,
                'description' => $request->description,
                'guard_name' => $request->guard_name,
                'is_active' => $request->boolean('is_active', false),
            ]);

            return response()->json([
                'success' => true,
                'message' => __('dashboard.permissions.controller.permission_updated_successfully'),
                'permission' => $permission->fresh()
            ]);
        } catch (\Exception $e) {
            \Log::error('Permission update failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('dashboard.permissions.controller.failed_to_update_permission')
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {
        try {

        Log::info("Attempting to delete permission '{$permission->name}' (ID: {$permission->id})");
            // Check if permission is being used
            $usersCount = $permission->users()->count();
            $rolesCount = $permission->roles()->count();

            if ($usersCount > 0 || $rolesCount > 0) {Log::warning("Attempted to delete permission '{$permission->name}' which is assigned to {$usersCount} users and {$rolesCount} roles.");
                return response()->json([
                    'success' => false,
                    'message' => __('dashboard.permissions.controller.cannot_delete_permission_assigned', [
                        'users' => $usersCount,
                        'roles' => $rolesCount
                    ])
                ], 422);
                
            }

            $permission->delete();

            return response()->json([
                'success' => true,
                'message' => __('dashboard.permissions.controller.permission_deleted_successfully')
            ]);
        } catch (\Exception $e) {
            \Log::error('Permission deletion failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('dashboard.permissions.controller.failed_to_delete_permission')
            ], 500);
        }
    }

    /**
     * Toggle permission status
     */
    public function toggleStatus(Permission $permission)
    {
        try {
            $permission->update([
                'is_active' => !$permission->is_active
            ]);

            return response()->json([
                'success' => true,
                'message' => __('dashboard.permissions.controller.permission_status_updated_successfully'),
                'is_active' => $permission->is_active
            ]);
        } catch (\Exception $e) {
            \Log::error('Permission toggle status failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('dashboard.permissions.controller.failed_to_toggle_permission_status')
            ], 500);
        }
    }

    /**
     * Bulk delete permissions
     */
    public function bulkDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:permissions,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            $permissions = Permission::whereIn('id', $request->ids)->get();
            $deletedCount = 0;
            $skippedCount = 0;

            foreach ($permissions as $permission) {
                // Skip if permission is assigned to users or roles
                if ($permission->users()->count() > 0 || $permission->roles()->count() > 0) {
                    $skippedCount++;
                    continue;
                }
                $permission->delete();
                $deletedCount++;
            }

            $message = __(':deleted permissions deleted successfully', ['deleted' => $deletedCount]);
            if ($skippedCount > 0) {
                $message .= '. ' . __(':skipped permissions were skipped (in use)', ['skipped' => $skippedCount]);
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'deleted' => $deletedCount,
                'skipped' => $skippedCount
            ]);
        } catch (\Exception $e) {
            \Log::error('Bulk delete failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => __('dashboard.permissions.controller.failed_to_bulk_delete_permissions')
            ], 500);
        }
    }

    /**
     * Export permissions
     */
    protected function export($format, $permissions)
    {
        if ($format === 'csv') {
            $filename = 'permissions-' . date('Y-m-d-His') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $callback = function () use ($permissions) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['ID', 'Name', 'Module', 'Label', 'Guard', 'Status', 'Description', 'Created At']);

                foreach ($permissions as $permission) {
                    fputcsv($file, [
                        $permission->id,
                        $permission->name,
                        $permission->module,
                        $permission->label ?? '',
                        $permission->guard_name,
                        $permission->is_active ? 'Active' : 'Inactive',
                        $permission->description ?? '',
                        $permission->created_at->format('Y-m-d H:i:s'),
                    ]);
                }

                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        if ($format === 'json') {
            $filename = 'permissions-' . date('Y-m-d-His') . '.json';
            return response()->json($permissions)
                ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
        }

        return redirect()->back()->with('error', __('dashboard.permissions.controller.invalid_export_format'));
    }
}