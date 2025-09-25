{{-- resources/views/dashboard/users/index.blade.php --}}
@extends('layouts.app')

@section('page-title', 'Users Management')

@section('page-subtitle', 'User Management')

@section('breadcrumbs')
  <li class="breadcrumb-item">
    <a href="{{ route('dashboard.users.index') }}">
        <i class="fas fa-users"></i>
        Users
    </a>
  </li>
  <li class="breadcrumb-item active">Index</li>
@endsection

@section('content')

    <div class="container-fluid">
        <!-- Search and Filter Section -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Filter Users</h3>
                <div class="card-tools">
                    @can('create users')
                        <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Add New User
                        </a>
                    @endcan
                </div>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('dashboard.users.index') }}">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="search">Search</label>
                                <input type="text" class="form-control" id="search" name="search" 
                                    value="{{ request('search') }}" placeholder="Name, email, or phone">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="">All</option>
                                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="verified">Verification</label>
                                <select class="form-control" id="verified" name="verified">
                                    <option value="">All</option>
                                    <option value="1" {{ request('verified') == '1' ? 'selected' : '' }}>Verified</option>
                                    <option value="0" {{ request('verified') == '0' ? 'selected' : '' }}>Unverified</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="role">Role</label>
                                <select class="form-control" id="role" name="role">
                                    <option value="">All Roles</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>
                                            {{ ucfirst($role->label) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <div class="d-flex">
                                    <button type="submit" class="btn btn-info mr-2">
                                        <i class="fas fa-search"></i> Filter
                                    </button>
                                    <a href="{{ route('dashboard.users.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Clear
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Users Table with Bulk Operations -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Users List</h3>
                <div class="card-tools">
                    <!-- Bulk Actions -->
                    @can('delete users')
                        <button type="button" id="bulk-delete-btn" class="btn btn-danger btn-sm" disabled>
                            <i class="fas fa-trash"></i> Delete Selected (0)
                        </button>
                    @endcan
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th width="40">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="select-all-users">
                                    <label class="custom-control-label" for="select-all-users"></label>
                                </div>
                            </th>
                            <th>Avatar</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Roles</th>
                            <th>Status</th>
                            <th>Verified</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" 
                                            class="custom-control-input user-checkbox" 
                                            id="user{{ $user->id }}"
                                            value="{{ $user->id }}"
                                            data-user-name="{{ $user->name }}"
                                            data-user-email="{{ $user->email }}">
                                        <label class="custom-control-label" for="user{{ $user->id }}"></label>
                                    </div>
                                </td>
                                <td>
                                    <img class="img-circle img-size-32" 
                                        src="{{ $user->avatar_url }}" 
                                        alt="{{ $user->name }}"
                                        onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=6c757d&color=ffffff';">
                                </td>
                                <td>
                                    <strong>{{ $user->name }}</strong>
                                    @if($user->id === auth()->id())
                                        <span class="badge badge-primary badge-sm ml-1">You</span>
                                    @endif
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?? '-' }}</td>
                                <td>
                                    @forelse($user->roles as $role)
                                        <span class="badge badge-info badge-sm">{{ ucfirst($role->label) }}</span>
                                    @empty
                                        <span class="text-muted small">No roles</span>
                                    @endforelse
                                </td>
                                <td>
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" 
                                            class="custom-control-input status-toggle" 
                                            id="status{{ $user->id }}" 
                                            data-id="{{ $user->id }}"
                                            {{ $user->is_active ? 'checked' : '' }}
                                            {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                        <label class="custom-control-label" for="status{{ $user->id }}"></label>
                                    </div>
                                </td>
                                <td>
                                    @if($user->email_verified_at)
                                        <span class="badge badge-success">
                                            <i class="fas fa-check"></i> Verified
                                        </span>
                                    @else
                                        <div class="d-flex align-items-center">
                                            <span class="badge badge-warning mr-1">
                                                <i class="fas fa-clock"></i> Pending
                                            </span>
                                            @can('edit users')
                                                <form action="{{ route('dashboard.users.resend-verification', $user) }}" 
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-xs btn-outline-info" 
                                                            title="Resend Verification Email">
                                                        <i class="fas fa-paper-plane"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $user->created_at->format('M d, Y') }}</small>
                                    @if($user->creator)
                                        <br><small class="text-muted">by {{ $user->creator->name }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        @can('view users')
                                            <a href="{{ route('dashboard.users.show', $user) }}" 
                                            class="btn btn-sm btn-info" title="View User">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        @endcan
                                        @can('edit users')
                                            <a href="{{ route('dashboard.users.edit', $user) }}" 
                                            class="btn btn-sm btn-warning" title="Edit User">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        @endcan
                                        @can('delete users')
                                            @if($user->id !== auth()->id())
                                                <form action="{{ route('dashboard.users.destroy', $user) }}" 
                                                    method="POST" class="d-inline delete-form"
                                                    data-user-name="{{ $user->name }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Delete User">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="btn btn-sm btn-secondary disabled" title="Cannot delete yourself">
                                                    <i class="fas fa-ban"></i>
                                                </span>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-users fa-3x mb-3"></i>
                                        <h5>No users found</h5>
                                        <p>Try adjusting your search criteria or filters.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($users->hasPages())
                <div class="card-footer clearfix">
                    @include('custom.enhanced-pagination', ['paginator' => $users])
                </div>
            @endif
        </div>
    </div>

@endsection

@push('css')
    <style>
    .user-checkbox:checked ~ label::before {
        background-color: #007bff !important;
        border-color: #007bff !important;
    }

    .btn-group .btn {
        border-radius: 0.25rem !important;
        margin-right: 2px;
    }

    .btn-group .btn:last-child {
        margin-right: 0;
    }

    .badge-sm {
        font-size: 0.7rem;
    }

    .table td {
        vertical-align: middle;
    }

    .custom-switch .custom-control-input:disabled ~ .custom-control-label::before {
        background-color: #e9ecef;
        opacity: 0.5;
    }

    .img-circle {
        border: 2px solid #e9ecef;
        transition: border-color 0.2s ease;
    }

    .table-hover tbody tr:hover .img-circle {
        border-color: #007bff;
    }

    #bulk-delete-btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    </style>
@endpush

@push('js')

    <script>

        document.addEventListener('DOMContentLoaded', function() {
            
            // Status toggle with improved error handling
            const statusToggles = document.querySelectorAll('.status-toggle');
            
            statusToggles.forEach(toggle => {
                toggle.addEventListener('change', function() {
                    const userId = this.dataset.id;
                    const isActive = this.checked;
                    const toggleElement = this;
                    
                    // Show loading state
                    toggleElement.disabled = true;
                    
                    const formData = new FormData();
                    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
                    
                    fetch(`/dashboard/users/${userId}/toggle-status`, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        toggleElement.disabled = false;
                        
                        if (data.success) {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: data.toast?.icon || 'success',
                                title: data.toast?.title || 'Status Updated',
                                text: data.toast?.text || data.message,
                                showConfirmButton: false,
                                timer: 3000,
                                timerProgressBar: true,
                                background: '#fff',
                                color: '#333'
                            });
                        } else {
                            Swal.fire({
                                toast: true,
                                position: 'top-end',
                                icon: data.toast?.icon || 'error',
                                title: data.toast?.title || 'Error',
                                text: data.toast?.text || data.message,
                                showConfirmButton: false,
                                timer: 4000,
                                timerProgressBar: true,
                                background: '#fff',
                                color: '#333'
                            });
                            toggleElement.checked = !isActive;
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        toggleElement.disabled = false;
                        toggleElement.checked = !isActive;
                        
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'error',
                            title: 'Connection Error',
                            text: 'Unable to update user status. Please check your connection.',
                            showConfirmButton: false,
                            timer: 4000,
                            timerProgressBar: true,
                            background: '#fff',
                            color: '#333'
                        });
                    });
                });
            });

            // Enhanced delete confirmation
            const deleteForms = document.querySelectorAll('.delete-form');
            
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const formElement = this;
                    const userName = this.dataset.userName;
                    
                    Swal.fire({
                        title: 'Delete User Confirmation',
                        html: `
                            <div class="text-center">
                                <i class="fas fa-exclamation-triangle text-warning" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                                <p class="mb-3">You are about to permanently delete:</p>
                                <h5 class="text-danger font-weight-bold">${userName}</h5>
                                <p class="text-muted small mt-3">This action cannot be undone!</p>
                            </div>
                        `,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="fas fa-trash"></i> Yes, Delete User!',
                        cancelButtonText: '<i class="fas fa-times"></i> Cancel',
                        reverseButtons: true,
                        focusCancel: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Deleting User...',
                                text: 'Please wait while we process your request.',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                showConfirmButton: false,
                                willOpen: () => {
                                    Swal.showLoading();
                                }
                            });
                            
                            formElement.submit();
                        }
                    });
                });
            });

            // Bulk operations functionality
            const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
            const userCheckboxes = document.querySelectorAll('.user-checkbox');
            const selectAllCheckbox = document.getElementById('select-all-users');
            
            // Update bulk buttons state
            function updateBulkButtons() {
                const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
                const count = checkedBoxes.length;
                
                if (bulkDeleteBtn) {
                    bulkDeleteBtn.disabled = count === 0;
                    bulkDeleteBtn.innerHTML = `<i class="fas fa-trash"></i> Delete Selected (${count})`;
                }
            }

            // Select all functionality
            if (selectAllCheckbox) {
                selectAllCheckbox.addEventListener('change', function() {
                    userCheckboxes.forEach(checkbox => {
                        checkbox.checked = this.checked;
                    });
                    updateBulkButtons();
                });
            }

            // Individual checkbox change
            userCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    updateBulkButtons();
                    
                    if (selectAllCheckbox) {
                        const totalCheckboxes = userCheckboxes.length;
                        const checkedCheckboxes = document.querySelectorAll('.user-checkbox:checked').length;
                        selectAllCheckbox.checked = totalCheckboxes === checkedCheckboxes;
                        selectAllCheckbox.indeterminate = checkedCheckboxes > 0 && checkedCheckboxes < totalCheckboxes;
                    }
                });
            });

            // Handle bulk delete
            if (bulkDeleteBtn) {
                bulkDeleteBtn.addEventListener('click', function() {
                    const checkedBoxes = document.querySelectorAll('.user-checkbox:checked');
                    const userIds = Array.from(checkedBoxes).map(cb => cb.value);
                    const userNames = Array.from(checkedBoxes).map(cb => cb.dataset.userName);

                    if (userIds.length === 0) {
                        Swal.fire({
                            icon: 'info',
                            title: 'No Users Selected',
                            text: 'Please select at least one user to delete.',
                            confirmButtonText: 'OK'
                        });
                        return;
                    }

                    Swal.fire({
                        title: `Delete ${userIds.length} User${userIds.length > 1 ? 's' : ''}?`,
                        html: `
                            <div class="text-center">
                                <i class="fas fa-users text-danger" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                                <p class="mb-3">You are about to permanently delete these users:</p>
                                <div class="bg-light p-3 rounded" style="max-height: 200px; overflow-y: auto;">
                                    ${userNames.map(name => `<span class="badge badge-danger m-1">${name}</span>`).join('')}
                                </div>
                                <p class="text-muted small mt-3">This action cannot be undone!</p>
                            </div>
                        `,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: `<i class="fas fa-trash"></i> Delete All ${userIds.length} Users`,
                        cancelButtonText: '<i class="fas fa-times"></i> Cancel',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = '{{ route("dashboard.users.bulk-delete") }}';
                            
                            const csrfInput = document.createElement('input');
                            csrfInput.type = 'hidden';
                            csrfInput.name = '_token';
                            csrfInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                            form.appendChild(csrfInput);
                            
                            userIds.forEach(id => {
                                const input = document.createElement('input');
                                input.type = 'hidden';
                                input.name = 'user_ids[]';
                                input.value = id;
                                form.appendChild(input);
                            });
                            
                            document.body.appendChild(form);
                            form.submit();
                        }
                    });
                });
            }

            // Enhanced search functionality
            const searchInput = document.getElementById('search');
            if (searchInput) {
                let searchTimeout;
                
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    const searchTerm = this.value.trim();
                    
                    if (searchTerm.length >= 2 || searchTerm.length === 0) {
                        searchTimeout = setTimeout(() => {
                            this.closest('form').submit();
                        }, 500);
                    }
                });
            }
        });

    </script>

@endpush