{{-- dashboard.users.edit --}}

@extends('layouts.app')

@section('page-title', __('dashboard.users.edit.page_title'))
@section('page-pretitle', __('dashboard.users.edit.page_pretitle'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <div class="btn-list">
        <a href="{{ route('dashboard.users.show', $user) }}" class="btn btn-outline-info">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
            </svg>
            {{ __('dashboard.users.edit.view_user') }}
        </a>
        <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 12l14 0"/>
                <path d="M5 12l6 6"/>
                <path d="M5 12l6 -6"/>
            </svg>
            {{ __('dashboard.users.edit.back_to_users') }}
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
        
        /* Branch Cards */
        .branch-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 0.75rem;
        }
        
        .branch-card {
            border: 2px solid var(--tblr-border-color);
            border-radius: var(--tblr-border-radius);
            padding: 1rem;
            transition: all 0.2s;
            cursor: pointer;
            background: var(--tblr-card-bg);
        }
        
        [data-bs-theme="dark"] .branch-card {
            background: rgba(255, 255, 255, 0.03);
            border-color: #334155;
        }
        
        .branch-card:hover {
            border-color: var(--tblr-primary);
            background: var(--tblr-primary-lt);
        }
        
        .branch-card.selected {
            border-color: var(--tblr-primary);
            background: var(--tblr-primary-lt);
        }
        
        .branch-card input[type="checkbox"] {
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
    <form action="{{ route('dashboard.users.update', $user) }}" method="POST" enctype="multipart/form-data" id="editUserForm">
        @csrf
        @method('PUT')
        
        <!-- User Info Header -->
        <div class="user-info-badge">
            <span class="avatar avatar-md" 
                style="background-image: url('{{ $user->avatar ? asset('storage/' . $user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=random' }}')">
            </span>
            <div>
                <strong>{{ $user->name }}</strong>
                <div class="text-muted small">{{ $user->email }}</div>
            </div>
            <div class="ms-auto">
                <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}-lt">
                    {{ $user->is_active ? __('dashboard.users.edit.active') : __('dashboard.users.edit.inactive') }}
                </span>
                @if($user->email_verified_at)
                    <span class="badge bg-info-lt">{{ __('dashboard.users.edit.verified') }}</span>
                @else
                    <span class="badge bg-warning-lt">{{ __('dashboard.users.edit.unverified') }}</span>
                @endif
            </div>
        </div>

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
                            {{ __('dashboard.users.edit.basic_information') }}
                        </h3>
                    </div>
                    <div class="form-section-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label required-field">{{ __('dashboard.users.edit.full_name') }}</label>
                                    <input type="text" 
                                        class="form-control @error('name') is-invalid @enderror" 
                                        id="name" 
                                        name="name" 
                                        value="{{ old('name', $user->name) }}" 
                                        placeholder="{{ __('dashboard.users.edit.enter_full_name') }}"
                                        required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label required-field">{{ __('dashboard.users.edit.email_address') }}</label>
                                    <input type="email" 
                                        class="form-control @error('email') is-invalid @enderror" 
                                        id="email" 
                                        name="email" 
                                        value="{{ old('email', $user->email) }}" 
                                        placeholder="{{ __('dashboard.users.edit.enter_email_address') }}"
                                        required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">{{ __('dashboard.users.edit.phone_number') }}</label>
                                    <input type="tel" 
                                        class="form-control @error('phone') is-invalid @enderror" 
                                        id="phone" 
                                        name="phone" 
                                        value="{{ old('phone', $user->phone) }}" 
                                        placeholder="{{ __('dashboard.users.edit.enter_phone_number') }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- Avatar Upload/Management -->
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.users.edit.profile_avatar') }}</label>
                            <div class="d-flex align-items-start gap-3">
                                <!-- Current Avatar Display -->
                                @if($user->avatar)
                                    <div class="current-avatar">
                                        <img src="{{ asset('storage/' . $user->avatar) }}" 
                                            class="avatar avatar-xl" 
                                            id="current-avatar"
                                            alt="{{ $user->name }}">
                                        <button type="button" 
                                                class="avatar-remove" 
                                                id="remove-avatar-btn"
                                                title="{{ __('dashboard.users.edit.remove_avatar') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="12" height="12" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M18 6l-12 12"/>
                                                <path d="M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    </div>
                                @else
                                    <div class="avatar avatar-xl" style="background-image: url('https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random')"></div>
                                @endif
                                
                                <!-- Upload New Avatar -->
                                <div class="flex-grow-1">
                                    <div class="avatar-upload">
                                        <div class="avatar-preview" onclick="document.getElementById('avatar').click()" id="new-avatar-preview" style="display: none;">
                                            <img id="avatar-img" style="display: none;">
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
                                    
                                    <div class="mt-2">
                                        <button type="button" 
                                                class="btn btn-outline-primary btn-sm" 
                                                onclick="document.getElementById('avatar').click()">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M7 18a4.6 4.4 0 0 1 0 -9a5 4.5 0 0 1 11 2h1a3.5 3.5 0 0 1 0 7h-1"/>
                                                <path d="M9 15l3 -3l3 3"/>
                                                <path d="M12 12l0 9"/>
                                            </svg>
                                            {{ __('dashboard.users.edit.upload_new_avatar') }}
                                        </button>
                                    </div>
                                    
                                    <!-- Hidden field for avatar removal -->
                                    <input type="hidden" id="remove_avatar" name="remove_avatar" value="0">
                                    
                                    <small class="form-hint">{{ __('dashboard.users.edit.avatar_help_text') }}</small>
                                    @error('avatar')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- Account Status -->
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" 
                                type="checkbox" 
                                id="is_active" 
                                name="is_active" 
                                value="1" 
                                {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                {{ __('dashboard.users.edit.account_active') }}
                            </label>
                            <small class="form-hint d-block">{{ __('dashboard.users.edit.account_active_help') }}</small>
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
                            {{ __('dashboard.users.edit.change_password') }}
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
                                <h4>{{ __('dashboard.users.edit.password_update_title') }}</h4>
                                <p class="mb-0">{{ __('dashboard.users.edit.password_update_message') }}</p>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password" class="form-label">{{ __('dashboard.users.edit.new_password') }}</label>
                                    <input type="password" 
                                        class="form-control @error('password') is-invalid @enderror" 
                                        id="password" 
                                        name="password" 
                                        placeholder="{{ __('dashboard.users.edit.enter_new_password') }}">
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
                                    <label for="password_confirmation" class="form-label">{{ __('dashboard.users.edit.confirm_new_password') }}</label>
                                    <input type="password" 
                                        class="form-control @error('password_confirmation') is-invalid @enderror" 
                                        id="password_confirmation" 
                                        name="password_confirmation" 
                                        placeholder="{{ __('dashboard.users.edit.confirm_the_new_password') }}">
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- User Status Info -->
                <div class="form-section">
                    <div class="form-section-header">
                        <h3 class="form-section-title mb-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                                <path d="M12 9h.01"/>
                                <path d="M11 12h1v4h1"/>
                            </svg>
                            {{ __('dashboard.users.edit.account_information') }}
                        </h3>
                    </div>
                    <div class="form-section-body">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex justify-content-between align-items-start px-0">
                                <div class="ms-2 me-auto">
                                    <div class="fw-bold">{{ __('dashboard.users.edit.created') }}</div>
                                    <small class="text-muted">{{ $user->created_at->format('M j, Y \a\t g:i A') }}</small>
                                </div>
                            </div>
                            
                            <div class="list-group-item d-flex justify-content-between align-items-start px-0">
                                <div class="ms-2 me-auto">
                                    <div class="fw-bold">{{ __('dashboard.users.edit.last_updated') }}</div>
                                    <small class="text-muted">{{ $user->updated_at->format('M j, Y \a\t g:i A') }}</small>
                                </div>
                            </div>
                            
                            @if($user->email_verified_at)
                                <div class="list-group-item d-flex justify-content-between align-items-start px-0">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold">{{ __('dashboard.users.edit.email_verified') }}</div>
                                        <small class="text-muted">{{ $user->email_verified_at->format('M j, Y \a\t g:i A') }}</small>
                                    </div>
                                    <span class="badge bg-success-lt">{{ __('dashboard.users.edit.verified') }}</span>
                                </div>
                            @else
                                <div class="list-group-item d-flex justify-content-between align-items-start px-0">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold">{{ __('dashboard.users.edit.email_verification') }}</div>
                                        <small class="text-muted">{{ __('dashboard.users.edit.not_verified_yet') }}</small>
                                    </div>
                                    <span class="badge bg-warning-lt">{{ __('dashboard.users.edit.pending') }}</span>
                                </div>
                            @endif
                        </div>
                        
                        @if(!$user->hasVerifiedEmail())
                            <div class="mt-3">
                                <button type="button" class="btn btn-outline-primary btn-sm w-100" onclick="resendVerification({{ $user->id }})">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                                        <path d="M17 12h-4l2 -2"/>
                                        <path d="M13 14l2 -2"/>
                                    </svg>
                                    {{ __('dashboard.users.edit.resend_verification_email') }}
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
                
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
                            {{ __('dashboard.users.edit.user_roles') }}
                        </h3>
                    </div>
                    <div class="form-section-body">
                        @if($roles->count() > 0)
                            <div class="role-grid">
                                @foreach($roles as $role)
                                    <label class="role-card {{ in_array($role->name, old('roles', $userRoles)) ? 'selected' : '' }}" for="role_{{ $role->name }}">
                                        <input type="checkbox" 
                                                id="role_{{ $role->name }}" 
                                                name="roles[]" 
                                                value="{{ $role->name }}"
                                                {{ in_array($role->name, old('roles', $userRoles)) ? 'checked' : '' }}>
                                        <div class="d-flex align-items-center">
                                            <span class="avatar avatar-sm bg-{{ $role->name === 'super-admin' ? 'danger' : ($role->name === 'admin' ? 'warning' : 'primary') }}-lt me-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M12 6l4 6l5 -4l-2 10h-14l-2 -10l5 4z"/>
                                                </svg>
                                            </span>
                                            <div>
                                                <div class="font-weight-medium">{{ $role->label ?? ucfirst($role->name) }}</div>
                                                <div class="text-muted small">{{ Str::limit($role->description ?? __('dashboard.users.edit.no_description'), 50) }}</div>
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
                                <p class="empty-title">{{ __('dashboard.users.edit.no_roles_available') }}</p>
                                <p class="empty-subtitle text-muted">{{ __('dashboard.users.edit.no_roles_message') }}</p>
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
                            {{ __('dashboard.users.edit.direct_permissions') }}
                        </h3>
                    </div>
                    <div class="form-section-body">
                        @if($permissions->count() > 0)
                            <div class="mb-2">
                                <small class="text-muted">{{ __('dashboard.users.edit.additional_permissions_help') }}</small>
                            </div>
                            <div class="permission-grid">
                                @foreach($permissions as $permission)
                                    <label class="form-check">
                                        <input class="form-check-input" 
                                                type="checkbox" 
                                                name="permissions[]" 
                                                value="{{ $permission->name }}"
                                                {{ in_array($permission->name, old('permissions', $userPermissions)) ? 'checked' : '' }}>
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
                                <p class="empty-title">{{ __('dashboard.users.edit.no_permissions_available') }}</p>
                                <p class="empty-subtitle text-muted">{{ __('dashboard.users.edit.no_permissions_message') }}</p>
                            </div>
                        @endif
                        @error('permissions')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <!-- Branches Section -->
                <div class="form-section">
                    <div class="form-section-header">
                        <h3 class="form-section-title mb-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M3 21h18"/>
                                <path d="M5 21v-14l8 -7v21"/>
                                <path d="M19 21v-10l-6 -4"/>
                            </svg>
                            {{ __('dashboard.users.edit.branches') }}
                        </h3>
                    </div>
                    <div class="form-section-body">
                        @if($branches->count() > 0)
                            <div class="mb-2">
                                <small class="text-muted">{{ __('dashboard.users.edit.branches_help') }}</small>
                            </div>
                            <div class="branch-grid">
                                @foreach($branches as $branch)
                                    <label class="branch-card {{ in_array($branch->id, old('branches', $userBranches)) ? 'selected' : '' }}" for="branch_{{ $branch->id }}">
                                        <input type="checkbox" 
                                                id="branch_{{ $branch->id }}" 
                                                name="branches[]" 
                                                value="{{ $branch->id }}"
                                                {{ in_array($branch->id, old('branches', $userBranches)) ? 'checked' : '' }}>
                                        <div class="d-flex align-items-center">
                                            <span class="avatar avatar-sm bg-primary-lt me-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M3 21h18"/>
                                                    <path d="M5 21v-14l8 -7v21"/>
                                                    <path d="M19 21v-10l-6 -4"/>
                                                </svg>
                                            </span>
                                            <div>
                                                <div class="font-weight-medium">{{ $branch->name }}</div>
                                                <div class="text-muted small">{{ Str::limit($branch->address ?? __('dashboard.users.edit.no_address'), 50) }}</div>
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
                                        <path d="M3 21h18"/>
                                        <path d="M5 21v-14l8 -7v21"/>
                                        <path d="M19 21v-10l-6 -4"/>
                                    </svg>
                                </div>
                                <p class="empty-title">{{ __('dashboard.users.edit.no_branches_available') }}</p>
                                <p class="empty-subtitle text-muted">{{ __('dashboard.users.edit.no_branches_message') }}</p>
                            </div>
                        @endif
                        @error('branches')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
        
        @if($user->id === auth()->id())
            <!-- Self-Edit Warning -->
            <div class="form-section danger-zone">
                <div class="form-section-header">
                    <h3 class="form-section-title mb-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 9v4"/>
                            <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/>
                            <path d="M12 16h.01"/>
                        </svg>
                        {{ __('dashboard.users.edit.self_edit_warning') }}
                    </h3>
                </div>
                <div class="form-section-body">
                    <div class="alert alert-warning mb-0">
                        <div class="d-flex">
                            <div>
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 9v4"/>
                                    <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/>
                                    <path d="M12 16h.01"/>
                                </svg>
                            </div>
                            <div>
                                <h4>{{ __('dashboard.users.edit.self_edit_title') }}</h4>
                                <p class="mb-0">{{ __('dashboard.users.edit.self_edit_message') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        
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
                            {{ __('dashboard.users.edit.cancel') }}
                        </a>
                        
                        <button type="submit" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M5 12l5 5l10 -10"/>
                            </svg>
                            {{ __('dashboard.users.edit.update_user') }}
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
            // Avatar management functionality
            const avatarInput = document.getElementById('avatar');
            const avatarImg = document.getElementById('avatar-img');
            const avatarPlaceholder = document.getElementById('avatar-placeholder');
            const newAvatarPreview = document.getElementById('new-avatar-preview');
            const currentAvatar = document.getElementById('current-avatar');
            const removeAvatarBtn = document.getElementById('remove-avatar-btn');
            const removeAvatarInput = document.getElementById('remove_avatar');
            
            // New avatar upload preview
            if (avatarInput) {
                avatarInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            avatarImg.src = e.target.result;
                            avatarImg.style.display = 'block';
                            avatarPlaceholder.style.display = 'none';
                            newAvatarPreview.style.display = 'inline-block';
                            
                            // Reset remove avatar flag
                            removeAvatarInput.value = '0';
                            if (currentAvatar) {
                                currentAvatar.style.opacity = '0.5';
                            }
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
            
            // Remove current avatar
            if (removeAvatarBtn) {
                removeAvatarBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    // Set remove flag
                    removeAvatarInput.value = '1';
                    
                    // Visual feedback
                    if (currentAvatar) {
                        currentAvatar.style.opacity = '0.3';
                        currentAvatar.style.filter = 'grayscale(100%)';
                    }
                    
                    // Hide remove button
                    removeAvatarBtn.style.display = 'none';
                    
                    // Clear any new upload
                    avatarInput.value = '';
                    newAvatarPreview.style.display = 'none';
                    avatarImg.style.display = 'none';
                    avatarPlaceholder.style.display = 'block';
                    
                    // Show undo option
                    showUndoRemoveOption();
                });
            }
            
            function showUndoRemoveOption() {
                if (currentAvatar && currentAvatar.parentNode) {
                    const undoBtn = document.createElement('button');
                    undoBtn.type = 'button';
                    undoBtn.className = 'btn btn-outline-warning btn-sm mt-2';
                    undoBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 14l-4 -4l4 -4"/><path d="M5 10h11a4 4 0 1 1 0 8h-1"/></svg> {{ __('dashboard.users.edit.undo_remove') }}';
                    
                    undoBtn.addEventListener('click', function() {
                        // Reset remove flag
                        removeAvatarInput.value = '0';
                        
                        // Restore avatar appearance
                        if (currentAvatar) {
                            currentAvatar.style.opacity = '1';
                            currentAvatar.style.filter = 'none';
                        }
                        
                        // Show remove button again
                        if (removeAvatarBtn) {
                            removeAvatarBtn.style.display = 'flex';
                        }
                        
                        // Remove undo button
                        undoBtn.remove();
                    });
                    
                    currentAvatar.parentNode.appendChild(undoBtn);
                }
            }
            
            // Role card selection visual feedback
            const roleCheckboxes = document.querySelectorAll('input[name="roles[]"]');
            roleCheckboxes.forEach(checkbox => {
                const card = checkbox.closest('.role-card');
                
                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        card.classList.add('selected');
                    } else {
                        card.classList.remove('selected');
                    }
                });
            });
            
            // Branch card selection visual feedback
            const branchCheckboxes = document.querySelectorAll('input[name="branches[]"]');
            branchCheckboxes.forEach(checkbox => {
                const card = checkbox.closest('.branch-card');
                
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
                    '{{ __('dashboard.users.edit.very_weak') }}',
                    '{{ __('dashboard.users.edit.weak') }}',
                    '{{ __('dashboard.users.edit.fair') }}',
                    '{{ __('dashboard.users.edit.good') }}',
                    '{{ __('dashboard.users.edit.strong') }}'
                ];
                const widths = [20, 40, 60, 80, 100];
                
                strengthBar.style.width = widths[strength - 1] + '%';
                strengthBar.style.backgroundColor = colors[strength - 1];
                strengthText.textContent = labels[strength - 1];
            }
            
            // Auto-focus first field
            const firstInput = document.getElementById('name');
            if (firstInput) {
                firstInput.focus();
            }
            
            // Prevent accidental form closure
            let formChanged = false;
            const form = document.getElementById('editUserForm');
            const formInputs = form.querySelectorAll('input, select, textarea');
            
            formInputs.forEach(input => {
                input.addEventListener('change', () => {
                    formChanged = true;
                });
            });
            
            // Warn before leaving if form has changes
            window.addEventListener('beforeunload', function(e) {
                if (formChanged) {
                    e.preventDefault();
                    e.returnValue = '';
                    return e.returnValue;
                }
            });
            
            // Don't warn when submitting form
            form.addEventListener('submit', function() {
                formChanged = false;
            });
        });

        // Resend verification email function (outside DOMContentLoaded to be accessible globally)
        function resendVerification(userId) {
            // Create a temporary form
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("dashboard.users.resend-verification", ":userId") }}'.replace(':userId', userId);
            
            // Add CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            form.appendChild(csrfInput);
            
            // Append to body and submit
            document.body.appendChild(form);
            form.submit();
        }
    </script>
@endpush