{{-- resources/views/dashboard/roles/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.roles.index.page_title'))
@section('page-pretitle', __('dashboard.roles.index.page_pretitle'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  @can(App\Enums\Permission::CREATE_ROLES->value)
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRoleModal">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M12 5l0 14" />
        <path d="M5 12l14 0" />
      </svg>
      {{ __('dashboard.roles.index.create_button') }}
    </button>
  @endcan
@endsection

@section('content')
  <div class="row row-cards">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ __('dashboard.roles.index.card_title') }}</h3>
        </div>

        <!-- Filters -->
        <x-table-filter
          :action="route('dashboard.roles.index')"
          :search-placeholder="__('dashboard.roles.index.search_roles')"
        >
          {{-- Status --}}
          <div class="col-md-2">
            <label for="status" class="form-label">{{ __('dashboard.users.index.status') }}</label>
            <select name="status" class="form-select">
                <option value="">{{ __('dashboard.roles.index.all_status') }}</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>{{ __('dashboard.roles.index.active') }}</option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>{{ __('dashboard.roles.index.inactive') }}</option>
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
            id="roles-table"
            :has-rows="$roles->isNotEmpty()"
            :empty-title="__('dashboard.roles.index.no_roles')"
            :empty-subtitle="__('dashboard.roles.index.no_roles_description')"
            :empty-colspan="8"
            :selected-text="__('dashboard.roles.index.selected')"
        >
            <!-- ── Header ──────────────────────────────────── -->
            <x-slot:header>
                <th>{{ __('dashboard.roles.index.table.name') }}</th>
                <th>{{ __('dashboard.roles.index.table.guard') }}</th>
                <th>{{ __('dashboard.roles.index.table.permissions') }}</th>
                <th>{{ __('dashboard.roles.index.table.users') }}</th>
                <th>{{ __('dashboard.roles.index.table.status') }}</th>
                <th>{{ __('dashboard.roles.index.table.created_at') }}</th>
                <th class="w-1">{{ __('dashboard.roles.index.table.actions') }}</th>
            </x-slot:header>

            <!-- ── Bulk-actions slot ───────────────────────── -->
            <x-slot:bulkActions>
                @can(App\Enums\Permission::DELETE_ROLES->value)
                    <button type="button" class="btn btn-danger btn-sm" id="bulkDeleteBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M4 7l16 0" />
                            <path d="M10 11l0 6" />
                            <path d="M14 11l0 6" />
                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                        </svg>
                        {{ __('dashboard.roles.index.delete_selected') }}
                    </button>
                @endcan
            </x-slot:bulkActions>

            <!-- ── Empty-state icon ────────────────────────── -->
            <x-slot:emptyIcon>
                <img src="{{ asset('tabler/dist/preview/static/illustrations/undraw_printing_invoices_5r4r.svg') }}" height="128" alt="">
            </x-slot:emptyIcon>

            <!-- ── Empty-state action ──────────────────────── -->
            <x-slot:emptyAction>
                @can(App\Enums\Permission::CREATE_ROLES->value)
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        {{ __('dashboard.roles.index.create_first_role') }}
                    </button>
                @endcan
            </x-slot:emptyAction>

            <!-- ── Rows ────────────────────────────────────── -->
            @forelse($roles as $role)
                <tr>
                    <!-- Checkbox: class="row-checkbox" + data-id are required by the component -->
                    <td>
                        <input type="checkbox"
                               class="form-check-input row-checkbox"
                               data-id="{{ $role->id }}">
                    </td>

                    <!-- Name -->
                    <td>
                        <div class="d-flex flex-column">
                            <span class="fw-bold">{{ $role->label ?? $role->name }}</span>
                            <small class="text-muted">{{ $role->name }}</small>
                            @if($role->description)
                                <small class="text-muted">{{ Str::limit($role->description, 50) }}</small>
                            @endif
                        </div>
                    </td>

                    <!-- Guard -->
                    <td>
                        <span class="badge bg-blue-lt text-blue">{{ ucfirst($role->guard_name) }}</span>
                    </td>

                    <!-- Permissions -->
                    <td>
                        <span class="badge bg-indigo-lt text-indigo">{{ $role->permissions_count }} {{ __('dashboard.roles.index.permissions') }}</span>
                    </td>

                    <!-- Users -->
                    <td>
                        <span class="badge bg-teal-lt text-teal">{{ $role->users_count }} {{ __('dashboard.roles.index.users') }}</span>
                    </td>

                    <!-- Status -->
                    <td>
                        <label class="form-check form-switch m-0">
                            <input class="form-check-input status-toggle" type="checkbox" data-id="{{ $role->id }}" {{ $role->is_active ? 'checked' : '' }}>
                        </label>
                    </td>

                    <!-- Created At -->
                    <td>
                        <span class="text-muted" title="{{ $role->created_at->format('Y-m-d H:i:s') }}">
                            {{ $role->created_at->diffForHumans() }}
                        </span>
                    </td>

                    <!-- Actions -->
                    <td>
                        <div class="btn-list flex-nowrap">
                            <button type="button" class="btn btn-sm btn-icon btn-primary" data-bs-toggle="modal" data-bs-target="#viewRoleModal" data-role-id="{{ $role->id }}" title="{{ __('dashboard.roles.index.view') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                    <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                </svg>
                            </button>

                            @can(App\Enums\Permission::EDIT_ROLES->value)
                                <button type="button" class="btn btn-sm btn-icon btn-warning" data-bs-toggle="modal" data-bs-target="#editRoleModal" data-role-id="{{ $role->id }}" title="{{ __('dashboard.roles.index.edit') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                        <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                        <path d="M16 5l3 3" />
                                    </svg>
                                </button>
                            @endcan

                            @can(App\Enums\Permission::DELETE_ROLES->value)
                                <button type="button" class="btn btn-sm btn-icon btn-danger delete-role" data-id="{{ $role->id }}" title="{{ __('dashboard.roles.index.delete') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M4 7l16 0" />
                                        <path d="M10 11l0 6" />
                                        <path d="M14 11l0 6" />
                                        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                    </svg>
                                </button>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
            @endforelse

        </x-data-table>

        <!-- Pagination -->
        <x-pagination :paginator="$roles" />

      </div>
    </div>
  </div>

  <!-- Include Modals -->
  @include('dashboard.roles.partials.modal-create')
  @include('dashboard.roles.partials.modal-edit')
  @include('dashboard.roles.partials.modal-show')
@endsection

<!-- ════════════════════════════════════════════════════════════════════════
     PAGE-SPECIFIC SCRIPTS
     The component handles: select-all, row-checkboxes, bulk-bar show/hide.
     This section only handles: bulk-delete, toggle-status, delete-single.
════════════════════════════════════════════════════════════════════════ -->
@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const rolesTable = document.getElementById('roles-table');
        
        /* ── Bulk delete ────────────────────────────────────────────── */
        document.getElementById('bulkDeleteBtn')?.addEventListener('click', function() {
            // Use the public API exposed by initDataTable()
            const selectedIds = rolesTable._getSelectedIds();
            
            if (selectedIds.length === 0) return;

            Swal.fire({
                title: '{{ __("dashboard.roles.index.confirm_bulk_delete_title") }}',
                @php
                  $bulkDeleteText = __('dashboard.roles.index.confirm_bulk_delete_text', ['count' => 'PLACEHOLDER_COUNT']);
                @endphp
                text: '{{ $bulkDeleteText }}'.replace('PLACEHOLDER_COUNT', selectedIds.length),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d63939',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '{{ __("dashboard.roles.index.confirm_delete") }}',
                cancelButtonText: '{{ __("dashboard.roles.index.cancel") }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('{{ route("dashboard.roles.bulk-delete") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ ids: selectedIds })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: '{{ __("dashboard.roles.index.deleted") }}',
                                text: data.message,
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            throw new Error(data.message);
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: '{{ __("dashboard.roles.index.error") }}',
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
        });

        /* ── Toggle Status ──────────────────────────────────────────── */
        document.querySelectorAll('.status-toggle').forEach(toggle => {
            toggle.addEventListener('change', function() {
                const roleId = this.dataset.id;
                const newStatus = this.checked;

                fetch(`{{ route('dashboard.roles.index') }}/${roleId}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '{{ __("dashboard.roles.index.status_updated") }}',
                            text: data.message,
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true
                        });
                    } else {
                        this.checked = !newStatus;
                        throw new Error(data.message);
                    }
                })
                .catch(error => {
                    this.checked = !newStatus;
                    Swal.fire({
                        icon: 'error',
                        title: '{{ __("dashboard.roles.index.error") }}',
                        text: error.message,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 5000,
                        timerProgressBar: true
                    });
                });
            });
        });

        /* ── Delete Single Role ─────────────────────────────────────── */
        document.querySelectorAll('.delete-role').forEach(button => {
            button.addEventListener('click', function() {
                const roleId = this.dataset.id;

                Swal.fire({
                    title: '{{ __("dashboard.roles.index.confirm_delete_title") }}',
                    text: '{{ __("dashboard.roles.index.confirm_delete_text") }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d63939',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '{{ __("dashboard.roles.index.confirm_delete") }}',
                    cancelButtonText: '{{ __("dashboard.roles.index.cancel") }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`{{ route('dashboard.roles.index') }}/${roleId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: '{{ __("dashboard.roles.index.deleted") }}',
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
                                throw new Error(data.message);
                            }
                        })
                        .catch(error => {
                            Swal.fire({
                                icon: 'error',
                                title: '{{ __("dashboard.roles.index.error") }}',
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
            });
        });
    });
  </script>
@endpush