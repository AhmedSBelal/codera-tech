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
          <div class="ms-auto">
            <div class="btn-list">
              @can(App\Enums\Permission::DELETE_ROLES->value)
                <button type="button" class="btn btn-outline-danger d-none" id="bulkDeleteBtn">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M4 7l16 0" />
                    <path d="M10 11l0 6" />
                    <path d="M14 11l0 6" />
                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                  </svg>
                  {{ __('dashboard.roles.index.delete_selected') }}
                  <span class="badge bg-danger ms-2" id="selectedCount">0</span>
                </button>
              @endcan
            </div>
          </div>
        </div>

        <!-- Filters -->
        <div class="card-body border-bottom">
          <form method="GET" action="{{ route('dashboard.roles.index') }}" id="filterForm">
            <div class="row g-3">
              <div class="col-md-4">
                <div class="input-group">
                  <span class="input-group-text">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                      <path d="M21 21l-6 -6" />
                    </svg>
                  </span>
                  <input type="text" name="search" class="form-control" placeholder="{{ __('dashboard.roles.index.search_placeholder') }}" value="{{ request('search') }}">
                </div>
              </div>
              
              <div class="col-md-3">
                <select name="status" class="form-select">
                  <option value="">{{ __('dashboard.roles.index.all_statuses') }}</option>
                  <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>{{ __('dashboard.roles.index.active') }}</option>
                  <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>{{ __('dashboard.roles.index.inactive') }}</option>
                </select>
              </div>

              <div class="col-md-3">
                <select name="guard" class="form-select">
                  <option value="">{{ __('dashboard.roles.index.all_guards') }}</option>
                  @foreach($guards as $guard)
                    <option value="{{ $guard }}" {{ request('guard') === $guard ? 'selected' : '' }}>{{ ucfirst($guard) }}</option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-2">
                <div class="btn-list w-100">
                  <button type="submit" class="btn btn-primary w-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M5 12l5 5l10 -10" />
                    </svg>
                  </button>
                  <a href="{{ route('dashboard.roles.index') }}" class="btn btn-outline-secondary w-50">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M18 6l-12 12" />
                      <path d="M6 6l12 12" />
                    </svg>
                  </a>
                </div>
              </div>
            </div>
          </form>
        </div>

        <!-- Table -->
        <div class="table-responsive">
          <table class="table card-table table-vcenter text-nowrap datatable">
            <thead>
              <tr>
                <th class="w-1">
                  <input class="form-check-input m-0" type="checkbox" id="selectAll">
                </th>
                <th>{{ __('dashboard.roles.index.table.name') }}</th>
                <th>{{ __('dashboard.roles.index.table.guard') }}</th>
                <th>{{ __('dashboard.roles.index.table.permissions') }}</th>
                <th>{{ __('dashboard.roles.index.table.users') }}</th>
                <th>{{ __('dashboard.roles.index.table.status') }}</th>
                <th>{{ __('dashboard.roles.index.table.created_at') }}</th>
                <th class="w-1">{{ __('dashboard.roles.index.table.actions') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse($roles as $role)
                <tr>
                  <td>
                    <input class="form-check-input m-0 role-checkbox" type="checkbox" value="{{ $role->id }}">
                  </td>
                  <td>
                    <div class="d-flex flex-column">
                      <span class="fw-bold">{{ $role->label ?? $role->name }}</span>
                      <small class="text-muted">{{ $role->name }}</small>
                      @if($role->description)
                        <small class="text-muted">{{ Str::limit($role->description, 50) }}</small>
                      @endif
                    </div>
                  </td>
                  <td>
                    <span class="badge bg-blue-lt text-blue">{{ ucfirst($role->guard_name) }}</span>
                  </td>
                  <td>
                    <span class="badge bg-indigo-lt text-indigo">{{ $role->permissions_count }} {{ __('dashboard.roles.index.permissions') }}</span>
                  </td>
                  <td>
                    <span class="badge bg-teal-lt text-teal">{{ $role->users_count }} {{ __('dashboard.roles.index.users') }}</span>
                  </td>
                  <td>
                    <label class="form-check form-switch m-0">
                      <input class="form-check-input status-toggle" type="checkbox" data-id="{{ $role->id }}" {{ $role->is_active ? 'checked' : '' }}>
                    </label>
                  </td>
                  <td>
                    <span class="text-muted" title="{{ $role->created_at->format('Y-m-d H:i:s') }}">
                      {{ $role->created_at->diffForHumans() }}
                    </span>
                  </td>
                  <td>
                    <div class="btn-list flex-nowrap">
                      {{-- @can(App\Enums\Permission::VIEW_ROLE_DETAILS->value) --}}
                        <button type="button" class="btn btn-sm btn-icon btn-primary" data-bs-toggle="modal" data-bs-target="#viewRoleModal" data-role-id="{{ $role->id }}" title="{{ __('dashboard.roles.index.view') }}">
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                            <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                          </svg>
                        </button>
                      {{-- @endcan --}}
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
                      @can(App\Enums\Permission::DELETE_ROLES)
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
                <tr>
                  <td colspan="8" class="text-center py-5">
                    <div class="empty">
                      <div class="empty-img">
                        <img src="{{ asset('tabler/dist/preview/static/illustrations/undraw_printing_invoices_5r4r.svg') }}" height="128" alt="">
                      </div>
                      <p class="empty-title">{{ __('dashboard.roles.index.no_roles') }}</p>
                      <p class="empty-subtitle text-muted">
                        {{ __('dashboard.roles.index.no_roles_description') }}
                      </p>
                      <div class="empty-action">
                        @can(App\Enums\Permission::CREATE_ROLES)
                          <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                              <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                              <path d="M12 5l0 14" />
                              <path d="M5 12l14 0" />
                            </svg>
                            {{ __('dashboard.roles.index.create_first_role') }}
                          </button>
                        @endcan
                      </div>
                    </div>
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        {{-- @if($roles->hasPages())
          <div class="card-footer d-flex align-items-center">
            <p class="m-0 text-muted">
              {{ __('dashboard.roles.index.showing') }} 
              <span>{{ $roles->firstItem() }}</span> 
              {{ __('dashboard.roles.index.to') }} 
              <span>{{ $roles->lastItem() }}</span> 
              {{ __('dashboard.roles.index.of') }} 
              <span>{{ $roles->total() }}</span> 
              {{ __('dashboard.roles.index.entries') }}
            </p>
            <ul class="pagination m-0 ms-auto">
              {{ $roles->links() }}
            </ul>
          </div>
        @endif --}}

        <x-pagination :paginator="$roles" />


      </div>
    </div>
  </div>

  <!-- Include Modals -->
  @include('dashboard.roles.partials.modal-create')
  @include('dashboard.roles.partials.modal-edit')
  @include('dashboard.roles.partials.modal-show')
@endsection

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        // Select All Checkbox
        const selectAllCheckbox = document.getElementById('selectAll');
        const roleCheckboxes = document.querySelectorAll('.role-checkbox');
        const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
        const selectedCountBadge = document.getElementById('selectedCount');

        function updateBulkDeleteButton() {
            const checkedBoxes = document.querySelectorAll('.role-checkbox:checked');
            if (checkedBoxes.length > 0) {
                bulkDeleteBtn.classList.remove('d-none');
                selectedCountBadge.textContent = checkedBoxes.length;
            } else {
                bulkDeleteBtn.classList.add('d-none');
            }
        }

        selectAllCheckbox?.addEventListener('change', function() {
            roleCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkDeleteButton();
        });

        roleCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                selectAllCheckbox.checked = Array.from(roleCheckboxes).every(cb => cb.checked);
                updateBulkDeleteButton();
            });
        });

        // Bulk Delete
        bulkDeleteBtn?.addEventListener('click', function() {
            const selectedIds = Array.from(document.querySelectorAll('.role-checkbox:checked')).map(cb => cb.value);
            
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

        // Toggle Status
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

        // Delete Single Role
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