{{-- resources/views/dashboard/users/create.blade.php --}}

@extends('layouts.app')

@section('page-title', __('dashboard.users.create.page_title'))
@section('page-pretitle', __('dashboard.users.create.page_pretitle'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <div class="btn-list">
        <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 12l14 0"/>
                <path d="M5 12l6 6"/>
                <path d="M5 12l6 -6"/>
            </svg>
            {{ __('dashboard.users.create.back_to_users') }}
        </a>
    </div>
@endsection

@push('css')
    <style>
        /* Base Form Sections */
        .form-section {
            background: var(--tblr-card-bg, #fff);
            border: 1px solid var(--tblr-border-color);
            border-radius: var(--tblr-border-radius);
            margin-bottom: 1.5rem;
        }
        
        [data-bs-theme="dark"] .form-section {
            background: #1e293b;
            border-color: #334155;
        }
        
        .form-section-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--tblr-border-color);
            background: var(--tblr-bg-surface-secondary);
            border-radius: var(--tblr-border-radius) var(--tblr-border-radius) 0 0;
        }
        
        [data-bs-theme="dark"] .form-section-header {
            background: rgba(255, 255, 255, 0.03);
            border-bottom-color: #334155;
        }
        
        .form-section-body {
            padding: 1.5rem;
        }
        
        /* Form Controls Dark Mode */
        [data-bs-theme="dark"] .form-control {
            background-color: rgba(255, 255, 255, 0.05);
            border-color: #334155;
            color: #e2e8f0;
        }
        
        [data-bs-theme="dark"] .form-control:focus {
            background-color: rgba(255, 255, 255, 0.08);
            border-color: var(--tblr-primary);
            color: #e2e8f0;
        }
        
        [data-bs-theme="dark"] .form-control::placeholder {
            color: #64748b;
        }
        
        [data-bs-theme="dark"] .form-label {
            color: #e2e8f0;
        }
        
        [data-bs-theme="dark"] .form-hint {
            color: #94a3b8;
        }
        
        /* Avatar */
        .avatar-upload {
            position: relative;
            display: inline-block;
        }
        
        .avatar-preview {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 3px solid var(--tblr-border-color);
            object-fit: cover;
            background: var(--tblr-bg-surface-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--tblr-muted);
            font-size: 2rem;
            cursor: pointer;
            transition: all 0.2s;
            position: relative;
        }
        
        [data-bs-theme="dark"] .avatar-preview {
            background: rgba(255, 255, 255, 0.05);
            border-color: #334155;
        }
        
        .avatar-preview:hover {
            border-color: var(--tblr-primary);
            background: var(--tblr-primary-lt);
        }
        
        .avatar-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }
        
        .avatar-remove {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--tblr-danger);
            color: white;
            border: 2px solid white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 12px;
        }
        
        .avatar-remove:hover {
            background: var(--tblr-danger-darken-10);
        }
        
        .avatar-upload input[type="file"] {
            display: none;
        }
        
        /* Permissions Grid */
        .permission-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 0.5rem;
            max-height: 300px;
            overflow-y: auto;
            padding: 0.5rem;
            border: 1px solid var(--tblr-border-color);
            border-radius: var(--tblr-border-radius);
            background: var(--tblr-bg-surface-secondary);
        }
        
        [data-bs-theme="dark"] .permission-grid {
            background: rgba(255, 255, 255, 0.03);
            border-color: #334155;
        }
        
        /* Role Cards */
        .role-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0.75rem;
        }
        
        .role-card {
            border: 2px solid var(--tblr-border-color);
            border-radius: var(--tblr-border-radius);
            padding: 1rem;
            transition: all 0.2s;
            cursor: pointer;
            background: var(--tblr-card-bg);
        }
        
        [data-bs-theme="dark"] .role-card {
            background: rgba(255, 255, 255, 0.03);
            border-color: #334155;
        }
        
        .role-card:hover {
            border-color: var(--tblr-primary);
            background: var(--tblr-primary-lt);
        }
        
        .role-card.selected {
            border-color: var(--tblr-primary);
            background: var(--tblr-primary-lt);
        }
        
        .role-card input[type="checkbox"] {
            display: none;
        }
        
        /* Password Strength */
        .password-strength {
            margin-top: 0.5rem;
        }
        
        .strength-indicator {
            height: 4px;
            border-radius: 2px;
            background: var(--tblr-border-color);
            overflow: hidden;
            margin-bottom: 0.5rem;
        }
        
        .strength-bar {
            height: 100%;
            transition: all 0.3s;
            border-radius: inherit;
        }
        
        /* Required Field */
        .required-field::after {
            content: " *";
            color: var(--tblr-danger);
            font-weight: bold;
        }
        
        /* User Info Badge */
        .user-info-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: var(--tblr-bg-surface-secondary);
            border-radius: var(--tblr-border-radius);
            border: 1px solid var(--tblr-border-color);
            margin-bottom: 1rem;
        }
        
        [data-bs-theme="dark"] .user-info-badge {
            background: rgba(255, 255, 255, 0.05);
            border-color: #334155;
        }
        
        /* Danger Zone */
        .danger-zone {
            border: 1px solid var(--tblr-danger);
            border-radius: var(--tblr-border-radius);
            background: var(--tblr-danger-lt);
        }
        
        .danger-zone .form-section-header {
            background: var(--tblr-danger);
            color: white;
            border-bottom-color: var(--tblr-danger);
        }

        .current-avatar {
            position: relative;
            display: inline-block;
        }
        
        /* Dark Mode Text Colors */
        [data-bs-theme="dark"] .fw-bold,
        [data-bs-theme="dark"] .font-weight-medium {
            color: #e2e8f0;
        }
        
        [data-bs-theme="dark"] .text-muted {
            color: #94a3b8 !important;
        }
        
        [data-bs-theme="dark"] .alert-info {
            background-color: rgba(23, 162, 184, 0.15);
            border-color: rgba(23, 162, 184, 0.3);
            color: #e2e8f0;
        }
        
        [data-bs-theme="dark"] .list-group-item {
            background-color: transparent;
            border-color: #334155;
            color: #e2e8f0;
        }
    </style>
@endpush

@section('content')
    <form action="{{ route('dashboard.users.store') }}" method="POST" enctype="multipart/form-data" id="createUserForm">
        @csrf
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Basic Information Section -->
                <div class="form-section">
                    <div class="form-section-header">
                        <h3 class="form-section-title mb-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/>
                                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                            </svg>
                            {{ __('dashboard.users.create.basic_information') }}
                        </h3>
                    </div>
                    <div class="form-section-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label required-field">{{ __('dashboard.users.create.full_name') }}</label>
                                    <input type="text" 
                                        class="form-control @error('name') is-invalid @enderror" 
                                        id="name" 
                                        name="name" 
                                        value="{{ old('name') }}" 
                                        placeholder="{{ __('dashboard.users.create.enter_full_name') }}"
                                        required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label required-field">{{ __('dashboard.users.create.email_address') }}</label>
                                    <input type="email" 
                                        class="form-control @error('email') is-invalid @enderror" 
                                        id="email" 
                                        name="email" 
                                        value="{{ old('email') }}" 
                                        placeholder="{{ __('dashboard.users.create.enter_email_address') }}"
                                        required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">{{ __('dashboard.users.create.phone_number') }}</label>
                                    <input type="tel" 
                                        class="form-control @error('phone') is-invalid @enderror" 
                                        id="phone" 
                                        name="phone" 
                                        value="{{ old('phone') }}" 
                                        placeholder="{{ __('dashboard.users.create.enter_phone_number') }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            {{-- <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="language" class="form-label required-field">{{ __('dashboard.users.create.language') }}</label>
                                    <select class="form-select @error('language') is-invalid @enderror" 
                                            id="language" 
                                            name="language" 
                                            required>
                                        <option value="">{{ __('dashboard.users.create.select_language') }}</option>
                                        <option value="en" {{ old('language') === 'en' ? 'selected' : '' }}>{{ __('dashboard.users.create.english') }}</option>
                                        <option value="ar" {{ old('language') === 'ar' ? 'selected' : '' }}>{{ __('dashboard.users.create.arabic') }}</option>
                                    </select>
                                    @error('language')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div> --}}
                        </div>
                        
                        <!-- Avatar Upload -->
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.users.create.profile_avatar') }}</label>
                            <div class="avatar-upload">
                                <div class="avatar-preview" onclick="document.getElementById('avatar').click()">
                                    <img id="avatar-img" style="display: none; width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                                    <span id="avatar-placeholder">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M12 5l0 14"/>
                                            <path d="M5 12l14 0"/>
                                        </svg>
                                    </span>
                                </div>
                                <input type="file" 
                                        class="@error('avatar') is-invalid @enderror" 
                                        id="avatar" 
                                        name="avatar" 
                                        accept="image/jpeg,image/png,image/jpg,image/gif">
                            </div>
                            <small class="form-hint">{{ __('dashboard.users.create.avatar_help_text') }}</small>
                            @error('avatar')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Account Status -->
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" 
                                type="checkbox" 
                                id="is_active" 
                                name="is_active" 
                                value="1" 
                                {{ old('is_active') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                {{ __('dashboard.users.create.account_active') }}
                            </label>
                            <small class="form-hint d-block">{{ __('dashboard.users.create.account_active_help') }}</small>
                        </div>
                    </div>
                </div>
                
                <!-- Password Section -->
                <div class="form-section">
                    <div class="form-section-header">
                        <h3 class="form-section-title mb-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v6a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-6z"/>
                                <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0"/>
                                <path d="M8 11v-4a4 4 0 1 1 8 0v4"/>
                            </svg>
                            {{ __('dashboard.users.create.account_security') }}
                        </h3>
                    </div>
                    <div class="form-section-body">
                        <div class="alert alert-info">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                                <path d="M12 9h.01"/>
                                <path d="M11 12h1v4h1"/>
                            </svg>
                            <div>
                                <h4>{{ __('dashboard.users.create.default_password_policy_title') }}</h4>
                                <p class="mb-0">{{ __('dashboard.users.create.default_password_policy_message') }}</p>
                            </div>
                        </div>
                        
                        {{-- <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label fors="password" class="form-label">{{ __('dashboard.users.create.custom_password') }}</label>
                                    <input type="password" 
                                        class="form-control @error('password') is-invalid @enderror" 
                                        id="password" 
                                        name="password" 
                                        placeholder="{{ __('dashboard.users.create.leave_empty_default_password') }}">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="password-strength" id="passwordStrength" style="display: none;">
                                        <div class="strength-indicator">
                                            <div class="strength-bar" id="strengthBar"></div>
                                        </div>
                                        <small class="text-muted" id="strengthText"></small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">{{ __('dashboard.users.create.confirm_password') }}</label>
                                    <input type="password" 
                                        class="form-control @error('password_confirmation') is-invalid @enderror" 
                                        id="password_confirmation" 
                                        name="password_confirmation" 
                                        placeholder="{{ __('dashboard.users.create.confirm_the_password') }}">
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Roles Section -->
                <div class="form-section">
                    <div class="form-section-header">
                        <h3 class="form-section-title mb-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M10 13a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                <path d="M8 21v-1a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v1"/>
                                <path d="M15 5a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                <path d="M17 10h2a2 2 0 0 1 2 2v1"/>
                                <path d="M5 5a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                <path d="M3 13v-1a2 2 0 0 1 2 -2h2"/>
                            </svg>
                            {{ __('dashboard.users.create.user_roles') }}
                        </h3>
                    </div>
                    <div class="form-section-body">
                        @if($roles->count() > 0)
                            <div class="role-grid">
                                @foreach($roles as $role)
                                    <label class="role-card {{ in_array($role->name, old('roles', [])) ? 'selected' : '' }}" for="role_{{ $role->name }}">
                                        <input type="checkbox" 
                                                id="role_{{ $role->name }}" 
                                                name="roles[]" 
                                                value="{{ $role->name }}"
                                                {{ in_array($role->name, old('roles', [])) ? 'checked' : '' }}>
                                        <div class="d-flex align-items-center">
                                            <span class="avatar avatar-sm bg-{{ $role->name === 'super-admin' ? 'danger' : ($role->name === 'admin' ? 'warning' : 'primary') }}-lt me-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M12 6l4 6l5 -4l-2 10h-14l-2 -10l5 4z"/>
                                                </svg>
                                            </span>
                                            <div>
                                                <div class="font-weight-medium">{{ $role->label ?? ucfirst($role->name) }}</div>
                                                <div class="text-muted small">{{ Str::limit($role->description ?? __('dashboard.users.create.no_description'), 50) }}</div>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <div class="empty">
                                <div class="empty-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 6l4 6l5 -4l-2 10h-14l-2 -10l5 4z"/>
                                    </svg>
                                </div>
                                <p class="empty-title">{{ __('dashboard.users.create.no_roles_available') }}</p>
                                <p class="empty-subtitle text-muted">{{ __('dashboard.users.create.no_roles_message') }}</p>
                            </div>
                        @endif
                        @error('roles')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <!-- Direct Permissions Section -->
                <div class="form-section">
                    <div class="form-section-header">
                        <h3 class="form-section-title mb-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 12l5 5l10 -10"/>
                            </svg>
                            {{ __('dashboard.users.create.direct_permissions') }}
                        </h3>
                    </div>
                    <div class="form-section-body">
                        @if($permissions->count() > 0)
                            <div class="mb-2">
                                <small class="text-muted">{{ __('dashboard.users.create.additional_permissions_help') }}</small>
                            </div>
                            <div class="permission-grid">
                                @foreach($permissions as $permission)
                                    <label class="form-check">
                                        <input class="form-check-input" 
                                                type="checkbox" 
                                                name="permissions[]" 
                                                value="{{ $permission->name }}"
                                                {{ in_array($permission->name, old('permissions', [])) ? 'checked' : '' }}>
                                        <span class="form-check-label">
                                            <span class="form-check-description">
                                                <strong>{{ $permission->label ?? ucfirst(str_replace('.', ' ', $permission->name)) }}</strong>
                                                @if($permission->description)
                                                    <br><small class="text-muted">{{ $permission->description }}</small>
                                                @endif
                                            </span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <div class="empty">
                                <div class="empty-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l5 5l10 -10"/>
                                    </svg>
                                </div>
                                <p class="empty-title">{{ __('dashboard.users.create.no_permissions_available') }}</p>
                                <p class="empty-subtitle text-muted">{{ __('dashboard.users.create.no_permissions_message') }}</p>
                            </div>
                        @endif
                        @error('permissions')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Form Actions -->
        <div class="form-footer">
            <div class="row">
                <div class="col">
                    <div class="btn-list justify-content-end">
                        <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M18 6l-12 12"/>
                                <path d="M6 6l12 12"/>
                            </svg>
                            {{ __('dashboard.users.create.cancel') }}
                        </a>
                        
                        <button type="submit" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 5l0 14"/>
                                <path d="M5 12l14 0"/>
                            </svg>
                            {{ __('dashboard.users.create.create_user') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Avatar preview functionality
            const avatarInput = document.getElementById('avatar');
            const avatarImg = document.getElementById('avatar-img');
            const avatarPlaceholder = document.getElementById('avatar-placeholder');
            
            if (avatarInput) {
                avatarInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            avatarImg.src = e.target.result;
                            avatarImg.style.display = 'block';
                            avatarPlaceholder.style.display = 'none';
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
            
            // Role card selection visual feedback
            const roleCheckboxes = document.querySelectorAll('input[name="roles[]"]');
            roleCheckboxes.forEach(checkbox => {
                const card = checkbox.closest('.role-card');
                
                // Set initial state
                if (checkbox.checked) {
                    card.classList.add('selected');
                }
                
                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        card.classList.add('selected');
                    } else {
                        card.classList.remove('selected');
                    }
                });
            });
            
            // Password strength indicator
            const passwordInput = document.getElementById('password');
            const strengthDiv = document.getElementById('passwordStrength');
            const strengthBar = document.getElementById('strengthBar');
            const strengthText = document.getElementById('strengthText');
            
            if (passwordInput && strengthDiv) {
                passwordInput.addEventListener('input', function() {
                    const password = this.value;
                    
                    if (password.length === 0) {
                        strengthDiv.style.display = 'none';
                        return;
                    }
                    
                    strengthDiv.style.display = 'block';
                    const strength = calculatePasswordStrength(password);
                    updateStrengthIndicator(strength);
                });
            }
            
            function calculatePasswordStrength(password) {
                let score = 0;
                const checks = {
                    length: password.length >= 8,
                    lowercase: /[a-z]/.test(password),
                    uppercase: /[A-Z]/.test(password),
                    numbers: /\d/.test(password),
                    symbols: /[^A-Za-z0-9]/.test(password)
                };
                
                score = Object.values(checks).filter(Boolean).length;
                
                if (password.length >= 12) score += 1;
                if (password.length >= 16) score += 1;
                
                return Math.min(score, 5);
            }
            
            function updateStrengthIndicator(strength) {
                const colors = ['#dc3545', '#fd7e14', '#ffc107', '#20c997', '#198754'];
                const labels = [
                    '{{ __('dashboard.users.create.very_weak') }}',
                    '{{ __('dashboard.users.create.weak') }}',
                    '{{ __('dashboard.users.create.fair') }}',
                    '{{ __('dashboard.users.create.good') }}',
                    '{{ __('dashboard.users.create.strong') }}'
                ];
                const widths = [20, 40, 60, 80, 100];
                
                strengthBar.style.width = widths[strength - 1] + '%';
                strengthBar.style.backgroundColor = colors[strength - 1];
                strengthText.textContent = labels[strength - 1];
            }
            
            // Form submission handling
            const form = document.getElementById('createUserForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.classList.add('loading');
                        
                        // Re-enable after 5 seconds to prevent permanent lock
                        setTimeout(() => {
                            submitBtn.disabled = false;
                            submitBtn.classList.remove('loading');
                        }, 5000);
                    }
                });
            }
            
            // Auto-focus first field
            const firstInput = document.getElementById('name');
            if (firstInput) {
                firstInput.focus();
            }
        });
    </script>
@endpush