{{-- resources/views/dashboard/permissions/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.permissions.index.title'))
@section('page-pretitle', __('dashboard.permissions.index.pretitle'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <div class="btn-list">
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPermissionModal" aria-label="{{ __('dashboard.permissions.index.create_permission') }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 5l0 14" />
                <path d="M5 12l14 0" />
            </svg>
            {{ __('dashboard.permissions.index.create_permission') }}
        </button>
    </div>
@endsection

@push('css')
    <style>
        .stats-card {
            border-left: 4px solid;
        }
        
        .stats-card.primary { border-left-color: var(--tblr-primary); }
        .stats-card.success { border-left-color: var(--tblr-success); }
        .stats-card.warning { border-left-color: var(--tblr-warning); }
        .stats-card.danger  { border-left-color: var(--tblr-danger); }

        .module-badge {
            padding: 4px 12px;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 4px;
            background: var(--tblr-primary-lt);
            color: var(--tblr-primary);
            border: 1px solid var(--tblr-primary-lt);
        }

        [data-bs-theme="dark"] .module-badge {
            background: rgba(var(--tblr-primary-rgb), 0.15);
            color: var(--tblr-primary-lt);
            border-color: rgba(var(--tblr-primary-rgb), 0.25);
        }
        
        .search-box { max-width: 400px; }
        
        .form-control.is-invalid { border-color: var(--tblr-danger); }
        .invalid-feedback {
            display: none;
            color: var(--tblr-danger);
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }
        .form-control.is-invalid ~ .invalid-feedback { display: block; }

        .spinner-border-sm {
            width: 1rem;
            height: 1rem;
            border-width: 0.15em;
        }

        /* Enhanced badge styles for better visibility */
        .badge.bg-green-lt {
            background-color: rgba(var(--tblr-success-rgb), 0.1) !important;
            color: var(--tblr-success) !important;
            border: 1px solid rgba(var(--tblr-success-rgb), 0.2);
        }
        .badge.bg-secondary-lt {
            background-color: rgba(var(--tblr-secondary-rgb), 0.1) !important;
            color: var(--tblr-secondary) !important;
            border: 1px solid rgba(var(--tblr-secondary-rgb), 0.2);
        }
        .badge.bg-blue-lt {
            background-color: rgba(var(--tblr-blue-rgb), 0.1) !important;
            color: var(--tblr-blue) !important;
            border: 1px solid rgba(var(--tblr-blue-rgb), 0.2);
        }

        [data-bs-theme="dark"] .badge.bg-green-lt {
            background-color: rgba(var(--tblr-success-rgb), 0.15) !important;
            color: #7fdf9f !important;
            border-color: rgba(var(--tblr-success-rgb), 0.3);
        }
        [data-bs-theme="dark"] .badge.bg-secondary-lt {
            background-color: rgba(var(--tblr-secondary-rgb), 0.15) !important;
            color: #a8adb7 !important;
            border-color: rgba(var(--tblr-secondary-rgb), 0.3);
        }
        [data-bs-theme="dark"] .badge.bg-blue-lt {
            background-color: rgba(var(--tblr-blue-rgb), 0.15) !important;
            color: #74b5f5 !important;
            border-color: rgba(var(--tblr-blue-rgb), 0.3);
        }

        /* Better code text visibility */
        code.text-primary {
            color: var(--tblr-primary) !important;
            background-color: rgba(var(--tblr-primary-rgb), 0.08);
            padding: 2px 6px;
            border-radius: 3px;
        }
        [data-bs-theme="dark"] code.text-primary {
            background-color: rgba(var(--tblr-primary-rgb), 0.15);
        }
    </style>
@endpush

@section('content')
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card stats-card primary">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">{{ __('dashboard.permissions.index.total_permissions') }}</div>
                    </div>
                    <div class="h1 mb-0">{{ $permissions->total() }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card stats-card success">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">{{ __('dashboard.permissions.index.active') }}</div>
                    </div>
                    <div class="h1 mb-0">{{ $permissions->where('is_active', true)->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card stats-card warning">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">{{ __('dashboard.permissions.index.inactive') }}</div>
                    </div>
                    <div class="h1 mb-0">{{ $permissions->where('is_active', false)->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card stats-card danger">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="subheader">{{ __('dashboard.permissions.index.modules') }}</div>
                    </div>
                    <div class="h1 mb-0">{{ $permissions->unique('module')->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Permissions Table -->
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.permissions.index.permissions_list') }}</h3>
            <div class="card-actions">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportPermissions()" aria-label="{{ __('dashboard.permissions.index.export_permissions') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                        <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                        <path d="M9 15l2 2l4 -4" />
                    </svg>
                    {{ __('dashboard.permissions.index.export') }}
                </button>
            </div>
        </div>

        <x-table-filter
            :action="route('dashboard.permissions.index')"
            :search-placeholder="__('dashboard.permissions.index.search_permissions')"
        >
            <!-- Status -->
            <div class="col-md-2">
                <label for="status" class="form-label">{{ __('dashboard.permissions.index.status') }}</label>
                <select name="status" class="form-select">
                    <option value="">{{ __('dashboard.permissions.index.all_status') }}</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>{{ __('dashboard.permissions.index.active') }}</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>{{ __('dashboard.permissions.index.inactive') }}</option>
                </select>
            </div>
        </x-table-filter>
        
        <!-- ════════════════════════════════════════════════════
             DATA TABLE
             · id            → used by JS to target this table
             · has-rows      → false triggers the empty state
             · empty-colspan → must equal total column count
                               (checkbox col + 7 data cols = 8)
        ════════════════════════════════════════════════════ -->
        <x-data-table
            id="permissions-table"
            :has-rows="$permissions->isNotEmpty()"
            :empty-title="__('dashboard.permissions.index.no_permissions_found')"
            :empty-subtitle="__('dashboard.permissions.index.no_permissions_subtitle')"
            :empty-colspan="8"
            :selected-text="__('dashboard.permissions.index.selected')"
        >
            <!-- ── Header ──────────────────────────────────── -->
            <x-slot:header>
                <th>{{ __('dashboard.permissions.index.name') }}</th>
                <th>{{ __('dashboard.permissions.index.module') }}</th>
                <th>{{ __('dashboard.permissions.index.label') }}</th>
                <th>{{ __('dashboard.permissions.index.guard') }}</th>
                <th>{{ __('dashboard.permissions.index.status') }}</th>
                <th>{{ __('dashboard.permissions.index.created') }}</th>
                <th class="w-1">{{ __('dashboard.permissions.index.actions') }}</th>
            </x-slot:header>

            <!-- ── Bulk-actions slot ───────────────────────── -->
            <x-slot:bulkActions>
                <button type="button" class="btn btn-danger btn-sm" onclick="bulkDeletePermissions()" aria-label="{{ __('dashboard.permissions.index.delete_selected') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 7l16 0" />
                        <path d="M10 11l0 6" />
                        <path d="M14 11l0 6" />
                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                    </svg>
                    {{ __('dashboard.permissions.index.delete_selected') }}
                </button>
            </x-slot:bulkActions>

            <!-- ── Empty-state icon ────────────────────────── -->
            <x-slot:emptyIcon>
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-4x text-muted" width="128" height="128" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                </svg>
            </x-slot:emptyIcon>

            <!-- ── Empty-state action ──────────────────────── -->
            <x-slot:emptyAction>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPermissionModal" aria-label="{{ __('dashboard.permissions.index.create_permission') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 5l0 14" />
                        <path d="M5 12l14 0" />
                    </svg>
                    {{ __('dashboard.permissions.index.create_permission') }}
                </button>
            </x-slot:emptyAction>

            <!-- ── Rows ────────────────────────────────────── -->
            @foreach($permissions as $permission)
                <tr>
                    <!-- Checkbox: class="row-checkbox" + data-id are required by the component -->
                    <td>
                        <input type="checkbox"
                               class="form-check-input row-checkbox"
                               data-id="{{ $permission->id }}"
                               aria-label="{{ __('dashboard.permissions.index.select_permission') }} {{ $permission->name }}">
                    </td>

                    <!-- Name -->
                    <td>
                        <code class="text-primary">{{ $permission->name }}</code>
                    </td>

                    <!-- Module -->
                    <td>
                        <span class="module-badge bg-azure-lt">
                            {{ ucfirst($permission->module) }}
                        </span>
                    </td>

                    <!-- Label -->
                    <td>
                        <div>
                            <strong>{{ $permission->label ?? '-' }}</strong>
                            @if($permission->description)
                                <div class="text-muted small">{{ Str::limit($permission->description, 50) }}</div>
                            @endif
                        </div>
                    </td>

                    <!-- Guard -->
                    <td>
                        <span class="badge bg-blue-lt text-blue">{{ $permission->guard_name }}</span>
                    </td>

                    <!-- Status -->
                    <td>
                        @if($permission->is_active)
                            <span class="badge bg-green-lt text-green">{{ __('dashboard.permissions.index.active') }}</span>
                        @else
                            <span class="badge bg-secondary-lt text-secondary">{{ __('dashboard.permissions.index.inactive') }}</span>
                        @endif
                    </td>

                    <!-- Created -->
                    <td>
                        <span title="{{ $permission->created_at->format('Y-m-d H:i:s') }}">
                            {{ $permission->created_at->format('Y-m-d') }}
                        </span>
                    </td>

                    <!-- Actions -->
                    <td>
                        <div class="btn-list">
                            <button type="button" class="btn btn-sm btn-icon btn-ghost-secondary" 
                                    onclick="viewPermission({{ $permission->id }})"
                                    title="{{ __('dashboard.permissions.index.view_details') }}"
                                    aria-label="{{ __('dashboard.permissions.index.view_permission_details') }} {{ $permission->name }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                    <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                </svg>
                            </button>
                            
                            <button type="button" class="btn btn-sm btn-icon btn-ghost-primary" 
                                    onclick="editPermission({{ $permission->id }})"
                                    title="{{ __('dashboard.permissions.index.edit') }}"
                                    aria-label="{{ __('dashboard.permissions.index.edit_permission') }} {{ $permission->name }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                    <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                    <path d="M16 5l3 3" />
                                </svg>
                            </button>
                            
                            <button type="button" class="btn btn-sm btn-icon btn-ghost-secondary toggle-status-btn" 
                                    onclick="togglePermissionStatus({{ $permission->id }}, this)"
                                    title="{{ __('dashboard.permissions.index.toggle_status') }}"
                                    aria-label="{{ __('dashboard.permissions.index.toggle_permission_status') }} {{ $permission->name }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                    <path d="M8 12l2 2l4 -4" />
                                </svg>
                            </button>
                            
                            <button type="button" class="btn btn-sm btn-icon btn-ghost-danger delete-btn" 
                                    onclick="deletePermission({{ $permission->id }}, this)"
                                    title="{{ __('dashboard.permissions.index.delete') }}"
                                    aria-label="{{ __('dashboard.permissions.index.delete_permission') }} {{ $permission->name }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M4 7l16 0" />
                                    <path d="M10 11l0 6" />
                                    <path d="M14 11l0 6" />
                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-data-table>

        <x-pagination :paginator="$permissions" />
    </div>

    @include('dashboard.permissions.partials.modal-create')
    @include('dashboard.permissions.partials.modal-edit')
    @include('dashboard.permissions.partials.modal-show')
@endsection

<!-- ════════════════════════════════════════════════════════════════════════
     PAGE-SPECIFIC SCRIPTS
     The component handles: select-all, row-checkboxes, bulk-bar show/hide.
     This section only handles: bulk-delete, toggle-status, delete-single, export.
════════════════════════════════════════════════════════════════════════ -->
@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (!csrfToken) {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __("dashboard.permissions.index.error") }}',
                    text: '{{ __("dashboard.permissions.index.csrf_token_not_found") }}',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 5000,
                    timerProgressBar: true
                });
                return;
            }

            // Utility function to escape HTML
            function escapeHtml(str) {
                if (!str) return '';
                const div = document.createElement('div');
                div.textContent = str;
                return div.innerHTML;
            }

            // Utility function to format dates
            function formatDate(dateStr) {
                if (!dateStr) return '-';
                try {
                    return new Date(dateStr).toLocaleString('{{ app()->getLocale() }}', {
                        year: 'numeric',
                        month: 'short',
                        day: '2-digit',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                } catch (e) {
                    return dateStr;
                }
            }

            // Toggle Permission Status
            window.togglePermissionStatus = function(id, button) {
                Swal.fire({
                    title: '{{ __("dashboard.permissions.index.toggle_status") }}',
                    text: '{{ __("dashboard.permissions.index.confirm_toggle_status") }}',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: '{{ __("dashboard.permissions.index.yes_toggle_it") }}',
                    cancelButtonText: '{{ __("dashboard.permissions.index.cancel") }}',
                    confirmButtonColor: 'var(--tblr-primary)',
                    cancelButtonColor: 'var(--tblr-secondary)'
                }).then((result) => {
                    if (result.isConfirmed) {
                        button.disabled = true;
                        button.classList.add('loading');
                        const originalContent = button.innerHTML;
                        button.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
                        
                        fetch('{{ route("dashboard.permissions.toggle-status", ":id") }}'.replace(':id', id), {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(response => {
                            if (!response.ok) throw new Error('{{ __("dashboard.permissions.index.failed_to_toggle_status") }}');
                            const contentType = response.headers.get('content-type');
                            if (!contentType || !contentType.includes('application/json')) {
                                throw new Error('{{ __("dashboard.permissions.index.invalid_response_format") }}');
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: '{{ __("dashboard.permissions.index.success") }}',
                                    text: data.message,
                                    toast: true,
                                    position: 'top-end',
                                    showConfirmButton: false,
                                    timer: 2000,
                                    timerProgressBar: true
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                throw new Error(data.message || '{{ __("dashboard.permissions.index.failed_to_toggle_status") }}');
                            }
                        })
                        .catch(error => {
                            button.disabled = false;
                            button.classList.remove('loading');
                            button.innerHTML = originalContent;
                            
                            Swal.fire({
                                icon: 'error',
                                title: '{{ __("dashboard.permissions.index.error") }}',
                                text: error.message,
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 5000,
                                timerProgressBar: true
                            });
                        });
                    }
                });
            };

            // Delete Permission
            window.deletePermission = function(id, button) {
                Swal.fire({
                    title: '{{ __("dashboard.permissions.index.delete_permission_title") }}',
                    text: '{{ __("dashboard.permissions.index.confirm_delete_permission") }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: '{{ __("dashboard.permissions.index.yes_delete_it") }}',
                    cancelButtonText: '{{ __("dashboard.permissions.index.cancel") }}',
                    confirmButtonColor: 'var(--tblr-danger)',
                    cancelButtonColor: 'var(--tblr-secondary)'
                }).then((result) => {
                    if (result.isConfirmed) {
                        button.disabled = true;
                        button.classList.add('loading');
                        const originalContent = button.innerHTML;
                        button.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
                        
                        fetch('{{ route("dashboard.permissions.destroy", ":id") }}'.replace(':id', id), {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => {
                            if (!response.ok) throw new Error('{{ __("dashboard.permissions.index.failed_to_delete_permission") }}');
                            const contentType = response.headers.get('content-type');
                            if (!contentType || !contentType.includes('application/json')) {
                                throw new Error('{{ __("dashboard.permissions.index.invalid_response_format") }}');
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: '{{ __("dashboard.permissions.index.deleted") }}',
                                    text: data.message,
                                    toast: true,
                                    position: 'top-end',
                                    showConfirmButton: false,
                                    timer: 2000,
                                    timerProgressBar: true
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                throw new Error(data.message || '{{ __("dashboard.permissions.index.failed_to_delete_permission") }}');
                            }
                        })
                        .catch(error => {
                            button.disabled = false;
                            button.classList.remove('loading');
                            button.innerHTML = originalContent;
                            
                            Swal.fire({
                                icon: 'error',
                                title: '{{ __("dashboard.permissions.index.error") }}',
                                text: error.message,
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 5000,
                                timerProgressBar: true
                            });
                        });
                    }
                });
            };

            // Bulk Delete Permissions
            window.bulkDeletePermissions = function() {
                const permissionsTable = document.getElementById('permissions-table');
                // Use the public API exposed by initDataTable()
                const selectedIds = permissionsTable ? permissionsTable._getSelectedIds() : [];
                
                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: '{{ __("dashboard.permissions.index.no_selection") }}',
                        text: '{{ __("dashboard.permissions.index.select_at_least_one") }}',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 4000,
                        timerProgressBar: true
                    });
                    return;
                }
                
                Swal.fire({
                    title: '{{ __("dashboard.permissions.index.delete_selected_permissions_title") }}',
                    text: '{{ __("dashboard.permissions.index.confirm_delete_selected") }}'.replace(':count', selectedIds.length),
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: '{{ __("dashboard.permissions.index.yes_delete_them") }}',
                    cancelButtonText: '{{ __("dashboard.permissions.index.cancel") }}',
                    confirmButtonColor: 'var(--tblr-danger)',
                    cancelButtonColor: 'var(--tblr-secondary)'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: '{{ __("dashboard.permissions.index.deleting") }}',
                            text: '{{ __("dashboard.permissions.index.please_wait") }}',
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        fetch('{{ route("dashboard.permissions.bulk-delete") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({ ids: selectedIds })
                        })
                        .then(response => {
                            if (!response.ok) throw new Error('{{ __("dashboard.permissions.index.failed_to_delete_permissions") }}');
                            const contentType = response.headers.get('content-type');
                            if (!contentType || !contentType.includes('application/json')) {
                                throw new Error('{{ __("dashboard.permissions.index.invalid_response_format") }}');
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: '{{ __("dashboard.permissions.index.deleted") }}',
                                    text: data.message,
                                    toast: true,
                                    position: 'top-end',
                                    showConfirmButton: false,
                                    timer: 2000,
                                    timerProgressBar: true
                                }).then(() => {
                                    window.location.reload();
                                });
                            } else {
                                throw new Error(data.message || '{{ __("dashboard.permissions.index.failed_to_delete_permissions") }}');
                            }
                        })
                        .catch(error => {
                            Swal.fire({
                                icon: 'error',
                                title: '{{ __("dashboard.permissions.index.error") }}',
                                text: error.message,
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 5000,
                                timerProgressBar: true
                            });
                        });
                    }
                });
            };

            // Export Permissions
            window.exportPermissions = function() {
                Swal.fire({
                    title: '{{ __("dashboard.permissions.index.export_permissions_title") }}',
                    text: '{{ __("dashboard.permissions.index.choose_export_format") }}',
                    icon: 'question',
                    showCancelButton: true,
                    showDenyButton: true,
                    confirmButtonText: '{{ __("dashboard.permissions.index.csv") }}',
                    denyButtonText: '{{ __("dashboard.permissions.index.json") }}',
                    cancelButtonText: '{{ __("dashboard.permissions.index.cancel") }}',
                    confirmButtonColor: 'var(--tblr-primary)',
                    denyButtonColor: 'var(--tblr-success)',
                    cancelButtonColor: 'var(--tblr-secondary)'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '{{ route("dashboard.permissions.index") }}?export=csv' + 
                            '&' + new URLSearchParams(window.location.search).toString();
                    } else if (result.isDenied) {
                        window.location.href = '{{ route("dashboard.permissions.index") }}?export=json' + 
                            '&' + new URLSearchParams(window.location.search).toString();
                    }
                });
            };
        });
    </script>
@endpush