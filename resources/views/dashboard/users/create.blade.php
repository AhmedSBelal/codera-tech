@extends('layouts.app')

@section('page-title', 'Create User')
@section('page-subtitle', 'Add a new user to the system')

@section('breadcrumbs')
  <li class="breadcrumb-item">
    <a href="{{ route('dashboard.users.index') }}">
      <i class="fas fa-users"></i> Users
    </a>
  </li>
  <li class="breadcrumb-item active">Create</li>
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.users.index') }}" class="btn btn-secondary btn-sm">
    <i class="fas fa-arrow-left"></i> Back to Users
  </a>
@endsection

@section('content')

<div class="container-fluid">
    <!-- Single form wrapping everything -->
    <form action="{{ route('dashboard.users.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-md-8">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-user-plus"></i> User Information
                        </h3>
                    </div>
                    <div class="card-body">
                        <!-- Basic Information -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name') }}" 
                                           required
                                           placeholder="Enter user's full name">
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           id="email" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                           required
                                           placeholder="user@example.com">
                                    @error('email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone Number</label>
                                    <input type="text" 
                                           class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" 
                                           name="phone" 
                                           value="{{ old('phone') }}"
                                           placeholder="+1234567890">
                                    @error('phone')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="language">Preferred Language <span class="text-danger">*</span></label>
                                    <select class="form-control @error('language') is-invalid @enderror" 
                                            id="language" 
                                            name="language" 
                                            required>
                                        <option value="">Select Language</option>
                                        <option value="en" {{ old('language', 'en') == 'en' ? 'selected' : '' }}>
                                            English
                                        </option>
                                        <option value="ar" {{ old('language') == 'ar' ? 'selected' : '' }}>
                                            Arabic
                                        </option>
                                    </select>
                                    @error('language')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Avatar Upload -->
                        <div class="form-group">
                            <label for="avatar">Profile Avatar</label>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" 
                                           class="custom-file-input @error('avatar') is-invalid @enderror" 
                                           id="avatar" 
                                           name="avatar"
                                           accept="image/jpeg,image/png,image/jpg,image/gif">
                                    <label class="custom-file-label" for="avatar">Choose file</label>
                                </div>
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-secondary" id="clearAvatar">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            @error('avatar')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle"></i> Max size: 2MB. Formats: JPEG, PNG, JPG, GIF
                            </small>
                            
                            <!-- Avatar Preview -->
                            <div id="avatarPreview" class="mt-2" style="display: none;">
                                <img id="previewImage" src="" alt="Avatar Preview" class="img-thumbnail" style="max-width: 150px; max-height: 150px;">
                            </div>
                        </div>

                        <!-- Account Status -->
                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input class="custom-control-input" 
                                       type="checkbox" 
                                       id="is_active" 
                                       name="is_active" 
                                       value="1" 
                                       {{ old('is_active', false) ? 'checked' : '' }}>
                                <label for="is_active" class="custom-control-label">
                                    <strong>Account Active</strong>
                                    <br><small class="text-muted">Note: Account will remain inactive until email verification</small>
                                </label>
                            </div>
                        </div>

                        <!-- Password Information Alert -->
                        <div class="alert alert-info">
                            <h6><i class="fas fa-key"></i> Password Information</h6>
                            <p class="mb-1">New users will be created with the default password: <code>password</code></p>
                            <small class="text-muted">
                                <i class="fas fa-shield-alt"></i> Users must change their password on first login.
                                <br><i class="fas fa-envelope"></i> A verification email will be sent to activate the account.
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Roles and Permissions Card - NOW INSIDE THE FORM -->
            <div class="col-md-4">
                <div class="card card-secondary">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-user-shield"></i> Roles & Permissions 
                            <small class="text-muted">(0 roles, 0 permissions)</small>
                        </h3>
                    </div>
                    <div class="card-body">
                        <!-- Roles Section -->
                        <div class="form-group">
                            <label>
                                <i class="fas fa-users-cog"></i> Assign Roles 
                                <span class="badge badge-primary" id="roleCount">0</span>
                            </label>
                            <small class="form-text text-muted mb-2">
                                Roles provide predefined sets of permissions
                            </small>
                            
                            <!-- Role Search -->
                            <div class="input-group input-group-sm mb-2">
                                <input type="text" class="form-control" id="roleSearch" placeholder="Search roles...">
                                <div class="input-group-append">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                </div>
                            </div>
                            
                            @if($roles->count() > 0)
                                <div class="roles-container" style="max-height: 200px; overflow-y: auto;">
                                    @foreach($roles as $role)
                                        <div class="custom-control custom-checkbox mb-2 role-item">
                                            <input class="custom-control-input role-checkbox" 
                                                   type="checkbox" 
                                                   id="role_{{ $role->id }}" 
                                                   name="roles[]" 
                                                   value="{{ $role->name }}"
                                                   {{ in_array($role->name, old('roles', [])) ? 'checked' : '' }}
                                                   data-role-id="{{ $role->id }}">
                                            <label for="role_{{ $role->id }}" class="custom-control-label">
                                                <span class="badge badge-info mr-1">{{ $role->label ?? $role->name }}</span>
                                                @if($role->description)
                                                    <small class="text-muted d-block">{{ $role->description }}</small>
                                                @endif
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center text-muted py-3">
                                    <i class="fas fa-users-slash fa-2x mb-2"></i>
                                    <p>No roles available</p>
                                </div>
                            @endif
                            @error('roles')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <hr>

                        <!-- Permissions Section -->
                        <div class="form-group">
                            <label>
                                <i class="fas fa-key"></i> Direct Permissions
                                <span class="badge badge-secondary" id="permissionCount">0</span>
                            </label>
                            <small class="text-muted d-block mb-2">
                                Additional permissions beyond role permissions
                            </small>
                            
                            <!-- Permission Search -->
                            <div class="input-group input-group-sm mb-2">
                                <input type="text" class="form-control" id="permissionSearch" placeholder="Search permissions...">
                                <div class="input-group-append">
                                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                                </div>
                            </div>
                            
                            @if($permissions->count() > 0)
                                <div class="permissions-container" style="max-height: 300px; overflow-y: auto;">
                                    @php
                                        $groupedPermissions = $permissions->groupBy(function($permission) {
                                            $parts = explode(' ', $permission->name);
                                            return count($parts) > 1 ? $parts[1] : 'general';
                                        });
                                    @endphp
                                    
                                    @foreach($groupedPermissions as $group => $groupPermissions)
                                        <div class="permission-group mb-3">
                                            <h6 class="text-primary font-weight-bold text-capitalize">
                                                <i class="fas fa-folder-open"></i> {{ str_replace(['_', '-'], ' ', $group) }}
                                                <small class="text-muted">({{ $groupPermissions->count() }})</small>
                                            </h6>
                                            
                                            @foreach($groupPermissions as $permission)
                                                <div class="custom-control custom-checkbox ml-3 mb-1 permission-item">
                                                    <input class="custom-control-input permission-checkbox" 
                                                           type="checkbox" 
                                                           id="permission_{{ $permission->id }}" 
                                                           name="permissions[]" 
                                                           value="{{ $permission->name }}"
                                                           {{ in_array($permission->name, old('permissions', [])) ? 'checked' : '' }}>
                                                    <label for="permission_{{ $permission->id }}" class="custom-control-label small">
                                                        {{ $permission->label ?? ucfirst(str_replace(['_', '-'], ' ', $permission->name)) }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center text-muted py-3">
                                    <i class="fas fa-key-slash fa-2x mb-2"></i>
                                    <p>No permissions available</p>
                                </div>
                            @endif
                            @error('permissions')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Quick Actions -->
                        <div class="mt-3">
                            <div class="btn-group btn-group-sm d-flex" role="group">
                                <button type="button" class="btn btn-outline-primary flex-fill" id="selectAllRoles">
                                    <i class="fas fa-check-double"></i> All Roles
                                </button>
                                <button type="button" class="btn btn-outline-secondary flex-fill" id="clearAllRoles">
                                    <i class="fas fa-times"></i> Clear
                                </button>
                            </div>
                            <div class="btn-group btn-group-sm d-flex mt-2" role="group">
                                <button type="button" class="btn btn-outline-primary flex-fill" id="selectAllPermissions">
                                    <i class="fas fa-check-double"></i> All Permissions
                                </button>
                                <button type="button" class="btn btn-outline-secondary flex-fill" id="clearAllPermissions">
                                    <i class="fas fa-times"></i> Clear
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions - Outside the row but inside the form -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-user-plus"></i> Create User
                        </button>
                        <a href="{{ route('dashboard.users.index') }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        
                        <!-- Form Summary -->
                        <div class="float-right">
                            <small class="text-muted">
                                <span id="formSummary">Fill user details and assign roles/permissions</span>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection

@push('css')
<style>
.permission-group {
    border-left: 3px solid #007bff;
    padding-left: 10px;
    margin-left: 5px;
}

.roles-container, .permissions-container {
    border: 1px solid #dee2e6;
    border-radius: 4px;
    padding: 10px;
    background-color: #f8f9fa;
}

.custom-control-label small {
    font-size: 0.8em;
    color: #6c757d;
    line-height: 1.2;
}

.badge {
    font-size: 0.75em;
}

#avatarPreview {
    text-align: center;
}

.btn-group.d-flex .btn {
    flex: 1;
}
</style>
<style>
    /* Replace the existing .roles-container, .permissions-container styles with this */
.roles-container, .permissions-container {
    border: 1px solid #dee2e6;
    border-radius: 4px;
    padding: 10px;
    background-color: #ffffff;
    color: #212529;
}

/* Dark theme support */
@media (prefers-color-scheme: dark) {
    .roles-container, .permissions-container {
        background-color: #2d3748;
        color: #e2e8f0;
        border-color: #4a5568;
    }
}

/* For AdminLTE dark mode class */
.dark-mode .roles-container, 
.dark-mode .permissions-container {
    background-color: #2d3748;
    color: #e2e8f0;
    border-color: #4a5568;
}

/* Additional dark theme text contrast */
.dark-mode .roles-container .custom-control-label,
.dark-mode .permissions-container .custom-control-label {
    color: #e2e8f0;
}

.dark-mode .roles-container .text-muted,
.dark-mode .permissions-container .text-muted {
    color: #a0aec0 !important;
}
</style>
@endpush

@push('js')
<script>
$(document).ready(function() {
    // File input label update
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).siblings('.custom-file-label').addClass('selected').html(fileName || 'Choose file');
    });

    // Avatar preview functionality
    $('#avatar').on('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#previewImage').attr('src', e.target.result);
                $('#avatarPreview').show();
            };
            reader.readAsDataURL(file);
        } else {
            $('#avatarPreview').hide();
        }
    });

    // Clear avatar
    $('#clearAvatar').click(function() {
        $('#avatar').val('');
        $('.custom-file-label').html('Choose file').removeClass('selected');
        $('#avatarPreview').hide();
    });

    // Quick action buttons
    $('#selectAllRoles').click(function() {
        $('.role-checkbox').prop('checked', true);
        updateSelectionCounts();
    });

    $('#clearAllRoles').click(function() {
        $('.role-checkbox').prop('checked', false);
        $('#roleSearch').val('').trigger('keyup');
        updateSelectionCounts();
    });

    $('#selectAllPermissions').click(function() {
        $('.permission-checkbox').prop('checked', true);
        updateSelectionCounts();
    });

    $('#clearAllPermissions').click(function() {
        $('.permission-checkbox').prop('checked', false);
        $('#permissionSearch').val('').trigger('keyup');
        updateSelectionCounts();
    });

    // Auto-select role permissions when role is toggled
    $('.role-checkbox').change(function() {
        const roleId = $(this).data('role-id');
        const isChecked = $(this).is(':checked');
        const roleName = $(this).val();
        
        if (isChecked) {
            autoSelectRolePermissions(roleId, roleName);
        }
        
        updateSelectionCounts();
    });

    // Form validation and submission
    $('form').submit(function(e) {
        const selectedRoles = $('.role-checkbox:checked').length;
        const selectedPermissions = $('.permission-checkbox:checked').length;
        
        // Show loading state
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Creating User...');
        
        // Debug: Log selected values
        console.log('Submitting form with:');
        console.log('Roles:', $('.role-checkbox:checked').map(function() { return this.value; }).get());
        console.log('Permissions:', $('.permission-checkbox:checked').map(function() { return this.value; }).get());
        
        // Re-enable button after 15 seconds as failsafe
        setTimeout(function() {
            submitBtn.prop('disabled', false).html(originalText);
        }, 15000);
        
        return true; // Allow form submission
    });

    // Real-time counters
    $('.role-checkbox, .permission-checkbox').change(function() {
        updateSelectionCounts();
    });

    function updateSelectionCounts() {
        const roleCount = $('.role-checkbox:checked').length;
        const permissionCount = $('.permission-checkbox:checked').length;
        
        $('#roleCount').text(roleCount);
        $('#permissionCount').text(permissionCount);
        
        // Update card header
        $('.card-secondary .card-title').html(`
            <i class="fas fa-user-shield"></i> Roles & Permissions 
            <small class="text-muted">(${roleCount} roles, ${permissionCount} permissions)</small>
        `);

        // Update form summary
        const name = $('#name').val();
        const email = $('#email').val();
        let summary = 'Fill user details';
        
        if (name && email) {
            summary = `Ready to create: ${name}`;
            if (roleCount > 0 || permissionCount > 0) {
                summary += ` (${roleCount} roles + ${permissionCount} permissions)`;
            }
        }
        
        $('#formSummary').text(summary);
    }

    // Search functionality for roles
    $('#roleSearch').on('keyup', function() {
        const searchTerm = $(this).val().toLowerCase();
        $('.role-item').each(function() {
            const $item = $(this);
            const roleText = $item.find('label').text().toLowerCase();
            $item.toggle(roleText.includes(searchTerm));
        });
    });

    // Search functionality for permissions
    $('#permissionSearch').on('keyup', function() {
        const searchTerm = $(this).val().toLowerCase();
        $('.permission-group').each(function() {
            const $group = $(this);
            let hasVisiblePermissions = false;
            
            $group.find('.permission-item').each(function() {
                const $item = $(this);
                const permText = $item.find('label').text().toLowerCase();
                const shouldShow = permText.includes(searchTerm);
                $item.toggle(shouldShow);
                if (shouldShow) hasVisiblePermissions = true;
            });
            
            $group.toggle(hasVisiblePermissions);
        });
    });

    // Initialize counters and form summary
    updateSelectionCounts();
    
    // Update form summary when basic fields change
    $('#name, #email').on('input', function() {
        updateSelectionCounts();
    });
});
</script>
@endpush