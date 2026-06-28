{{-- resources/views/dashboard/users/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.users.index.users_management'))
@section('page-pretitle', __('dashboard.users.index.dashboard'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <div class="btn-list">
        <!-- Quick Stats -->
        <div class="d-none d-md-flex align-items-center text-secondary me-3">
            <small>{{ __('dashboard.users.index.total_users', ['count' => $users->total()]) }}</small>
        </div>
        <!-- <div class="d-none d-md-flex align-items-center text-secondary me-3">
            <small>{{ __('dashboard.users.index.with_profiles', ['count' => $users->filter(fn($u) => $u->staffProfile)->count()]) }}</small>
        </div> -->
        <!-- Create New User -->
        @can(\App\Enums\Permission::CREATE_USERS->value)
            <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary d-none d-sm-inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M12 5l0 14" />
                    <path d="M5 12l14 0" />
                </svg>
                {{ __('dashboard.users.index.add_user') }}
            </a>
            <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary d-sm-none btn-icon"
                aria-label="{{ __('dashboard.users.index.add_user') }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M12 5l0 14" />
                    <path d="M5 12l14 0" />
                </svg>
            </a>
        @endcan
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.users.index.users_list') }}</h3>
                    <div class="card-actions">
                        <!-- Bulk Actions -->
                        @can(App\Enums\Permission::DELETE_USERS->value)
                            <div class="dropdown" id="bulk-actions" style="display: none;">
                                <button class="btn btn-outline-danger btn-sm dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <span id="selected-count">0</span> {{ __('dashboard.users.index.selected') }}
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item text-danger" href="#" id="bulk-delete-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M4 7l16 0" />
                                                <path d="M10 11l0 6" />
                                                <path d="M14 11l0 6" />
                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                            </svg>
                                            {{ __('dashboard.users.index.delete_selected') }}
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        @endcan

                    </div>
                </div>

                <!-- Filters -->
                <div class="card-body border-bottom py-3">
                    <form method="GET" action="{{ route('dashboard.users.index') }}" id="filters-form">
                        <div class="row g-3">
                            <!-- Search -->
                            <div class="col-md-4">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control"
                                        placeholder="{{ __('dashboard.users.index.search_users') }}"
                                        value="{{ request('search') }}">
                                    <button type="submit" class="btn btn-outline-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                            <path d="M21 21l-6 -6" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <!-- Status Filter -->
                            <div class="col-md-2">
                                <select name="status" class="form-select">
                                    <option value="">{{ __('dashboard.users.index.all_status') }}</option>
                                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                                        {{ __('dashboard.users.index.active') }}</option>
                                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                                        {{ __('dashboard.users.index.inactive') }}</option>
                                </select>
                            </div>

                            <!-- Verification Filter -->
                            <div class="col-md-2">
                                <select name="verified" class="form-select">
                                    <option value="">{{ __('dashboard.users.index.all_verification') }}</option>
                                    <option value="1" {{ request('verified') === '1' ? 'selected' : '' }}>
                                        {{ __('dashboard.users.index.verified') }}</option>
                                    <option value="0" {{ request('verified') === '0' ? 'selected' : '' }}>
                                        {{ __('dashboard.users.index.unverified') }}</option>
                                </select>
                            </div>

                            <!-- Role Filter -->
                            <div class="col-md-2">
                                <select name="role" class="form-select">
                                    <option value="">{{ __('dashboard.users.index.all_roles') }}</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}" {{ request('role') === $role->name ? 'selected' : '' }}>
                                            {{ $role->label ?? $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Per Page -->
                            <div class="col-md-1">
                                <select name="per_page" class="form-select">
                                    <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                                </select>
                            </div>

                            <!-- Clear Filters -->
                            <div class="col-md-1">
                                <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary w-100"
                                    title="{{ __('dashboard.users.index.clear_filters') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                        <path d="M9 12l6 0" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Users Table -->
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead>
                            <tr>
                                <th class="w-1">
                                    <input type="checkbox" class="form-check-input" id="select-all">
                                </th>
                                <th>{{ __('dashboard.users.index.user') }}</th>
                                <th>{{ __('dashboard.users.index.contact') }}</th>
                                <th>{{ __('dashboard.users.index.status') }}</th>
                                <th>{{ __('dashboard.users.index.roles') }}</th>
                                <th>{{ __('dashboard.users.index.staff_profile') }}</th>
                                <th>{{ __('dashboard.users.index.branches') }}</th>
                                <th>{{ __('dashboard.users.index.created') }}</th>
                                <th class="w-1">{{ __('dashboard.users.index.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="form-check-input user-checkbox"
                                            data-user-id="{{ $user->id }}">
                                    </td>
                                    <td>
                                        <div class="d-flex py-1 align-items-center">
                                            <span class="avatar me-2"
                                                style="background-image: url({{ $user->avatar ? Storage::url($user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=random' }})"></span>
                                            <div class="flex-fill">
                                                <div class="font-weight-medium">{{ $user->name }}</div>
                                                <div class="text-secondary">
                                                    <a href="#" class="text-reset">{{ $user->email }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            @if($user->phone)
                                                <div class="text-secondary">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24"
                                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path
                                                            d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
                                                    </svg>
                                                    {{ $user->phone }}
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            <!-- Active Status -->
                                            <span class="badge badge-sm {{ $user->is_active ? 'bg-green-lt' : 'bg-red-lt' }}">
                                                {{ $user->is_active ? __('dashboard.users.index.active') : __('dashboard.users.index.inactive') }}
                                            </span>
                                            <!-- Email Verification -->
                                            @if($user->email_verified_at)
                                                <span
                                                    class="badge badge-sm bg-blue-lt">{{ __('dashboard.users.index.verified') }}</span>
                                            @else
                                                <span
                                                    class="badge badge-sm bg-yellow-lt">{{ __('dashboard.users.index.unverified') }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($user->roles->count() > 0)
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach($user->roles->take(2) as $role)
                                                    <span class="badge bg-primary-lt">{{ $role->label ?? $role->name }}</span>
                                                @endforeach
                                                @if($user->roles->count() > 2)
                                                    <span class="badge bg-secondary-lt">+{{ $user->roles->count() - 2 }}</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-secondary">{{ __('dashboard.users.index.no_roles') }}</span>
                                        @endif
                                    </td>
                                    <td class="staff-profile-col">
                                        @if($user->staffProfile)
                                            <div class="d-flex flex-column gap-1">
                                                <!-- Job Title -->
                                                @if($user->staffProfile->job_title)
                                                    <div class="small">
                                                        <strong>{{ $user->staffProfile->job_title }}</strong>
                                                    </div>
                                                @endif

                                                <!-- Status Badges -->
                                                <div class="d-flex flex-wrap gap-1">
                                                    <!-- Public Status -->
                                                    <span
                                                        class="badge badge-sm {{ $user->staffProfile->is_public ? 'bg-success-lt' : 'bg-secondary-lt' }}">
                                                        {{ $user->staffProfile->is_public ? __('dashboard.users.index.public') : __('dashboard.users.index.private') }}
                                                    </span>

                                                    <!-- Skills Count -->
                                                    @if($user->staffProfile->skills && count($user->staffProfile->skills) > 0)
                                                        <span class="badge badge-sm bg-info-lt"
                                                            title="{{ implode(', ', $user->staffProfile->skills) }}">
                                                            {{ count($user->staffProfile->skills) }}
                                                            {{ __('dashboard.users.index.skills') }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-secondary">{{ __('dashboard.users.index.no_profile') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($user->branches->isNotEmpty())
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach($user->branches->take(2) as $branch)
                                                    <span class="badge bg-success-lt">{{ $branch->name }}</span>
                                                @endforeach
                                                @if($user->branches->count() > 2)
                                                    <span class="badge bg-secondary-lt">+{{ $user->branches->count() - 2 }}</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-secondary">{{ __('dashboard.users.index.no_branches') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-secondary">
                                            {{ $user->created_at->format('M d, Y') }}
                                        </div>
                                        <div class="small text-muted">
                                            @if($user->creator)
                                                {{ __('dashboard.users.index.created_by', ['name' => $user->creator->name]) }}
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="btn-list flex-nowrap">
                                            <!-- View -->
                                            @can(App\Enums\Permission::VIEW_USER_DETAILS->value)

                                                <a href="{{ route('dashboard.users.show', $user) }}"
                                                class="btn btn-sm btn-icon btn-primary"
                                                title="{{ __('dashboard.users.index.view') }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                        <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                                    </svg>
                                                </a>

                                            @endcan

                                            <!-- Toggle Status -->
                                            @can(App\Enums\Permission::EDIT_USERS->value)
                                                <button type="button"
                                                    class="btn btn-sm btn-icon btn-{{ $user->is_active ? 'warning' : 'success' }} toggle-status"
                                                    data-user-id="{{ $user->id }}"
                                                    data-current-status="{{ $user->is_active ? 'true' : 'false' }}"
                                                    title="{{ $user->is_active ? __('dashboard.users.index.deactivate') : __('dashboard.users.index.activate') }}">
                                                    @if($user->is_active)
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M6 19a2 2 0 0 1 -2 -2v-4a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2" />
                                                            <path d="M9 13v-7a3 3 0 0 1 6 0v7" />
                                                        </svg>
                                                    @else
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-4z" />
                                                            <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0" />
                                                            <path d="M8 11v-5a4 4 0 0 1 8 0" />
                                                        </svg>
                                                    @endif
                                                </button>
                                            @endcan

                                            <!-- Dropdown Menu -->
                                            <div class="dropdown">
                                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                                        <path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                                        <path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                                    </svg>
                                                </button>
                                                <div class="dropdown-menu">
                                                    @can(App\Enums\Permission::EDIT_USERS->value)
                                                        <a class="dropdown-item" href="{{ route('dashboard.users.edit', $user) }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                                stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path
                                                                    d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                                <path
                                                                    d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                                <path d="M16 5l3 3" />
                                                            </svg>
                                                            {{ __('dashboard.users.index.edit') }}
                                                        </a>
                                                    @endcan

                                                    <!-- Staff Profile Actions -->
                                                    @can(App\Enums\Permission::MANAGE_STAFF_PROFILES->value)
                                                        <a class="dropdown-item"
                                                            href="{{ route('dashboard.users.staff-profile.show', $user) }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                                                height="24" viewBox="0 0 24 24" stroke-width="2"
                                                                stroke="currentColor" fill="none" stroke-linecap="round"
                                                                stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M3 21v-4a4 4 0 0 1 4 -4h5a4 4 0 0 1 4 4v4" />
                                                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                                <path d="M12 3a4 4 0 1 0 0 8a4 4 0 0 0 0 -8z" />
                                                                <path d="M21 21v-4a4 4 0 0 0 -3 -3.85" />
                                                            </svg>
                                                            {{ $user->staffProfile ? __('dashboard.users.index.edit_staff_profile') : __('dashboard.users.index.create_staff_profile') }}
                                                        </a>
                                                    @endcan

                                                    @unless($user->email_verified_at)
                                                        @can(App\Enums\Permission::EDIT_USERS->value)
                                                            <form method="POST"
                                                                action="{{ route('dashboard.users.resend-verification', $user) }}"
                                                                class="d-inline">
                                                                @csrf
                                                                <button type="submit" class="dropdown-item">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                                                        height="24" viewBox="0 0 24 24" stroke-width="2"
                                                                        stroke="currentColor" fill="none" stroke-linecap="round"
                                                                        stroke-linejoin="round">
                                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                        <path
                                                                            d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                                                                        <path d="M3 7l9 6l9 -6" />
                                                                    </svg>
                                                                    {{ __('dashboard.users.index.resend_verification') }}
                                                                </button>
                                                            </form>
                                                        @endcan
                                                    @endunless

                                                    <div class="dropdown-divider"></div>

                                                    @can(App\Enums\Permission::DELETE_USERS->value)
                                                        <form method="POST" action="{{ route('dashboard.users.destroy', $user) }}"
                                                            class="d-inline delete-user-form">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                                                    height="24" viewBox="0 0 24 24" stroke-width="2"
                                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                                    stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                    <path d="M4 7l16 0" />
                                                                    <path d="M10 11l0 6" />
                                                                    <path d="M14 11l0 6" />
                                                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                                </svg>
                                                                {{ __('dashboard.users.index.delete') }}
                                                            </button>
                                                        </form>
                                                    @endcan
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="empty">
                                            <div class="empty-img">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-4x text-muted"
                                                    width="128" height="128" viewBox="0 0 24 24" stroke-width="1.5"
                                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <circle cx="9" cy="7" r="4" />
                                                    <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                    <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                                </svg>
                                            </div>
                                            <p class="empty-title">{{ __('dashboard.users.index.no_users_found') }}</p>
                                            <p class="empty-subtitle text-secondary">
                                                {{ __('dashboard.users.index.no_users_subtitle') }}</p>
                                            <div class="empty-action">
                                                @can(\App\Enums\Permission::CREATE_USERS->value)
                                                    <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                            stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                            <path d="M12 5l0 14" />
                                                            <path d="M5 12l14 0" />
                                                        </svg>
                                                        {{ __('dashboard.users.index.add_first_user') }}
                                                    </a>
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
                {{-- @php
                    use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
                    $isRtl = LaravelLocalization::getCurrentLocaleDirection() === 'rtl';
                @endphp

                @if($users->hasPages())
                    <div class="card-footer d-flex align-items-center {{ $isRtl ? 'flex-row-reverse' : '' }} flex-wrap">
                        <!-- Results Info -->
                        <div
                            class="d-flex align-items-center text-secondary {{ $isRtl ? 'order-2 text-end mb-2 mb-md-0' : 'text-start' }} w-100 w-md-auto">
                            <span class="navbar-text">
                                {{ __('dashboard.users.index.showing') }}
                                <span class="fw-semibold text-body">{{ $users->firstItem() ?? 0 }}</span>
                                {{ __('dashboard.users.index.to') }}
                                <span class="fw-semibold text-body">{{ $users->lastItem() ?? 0 }}</span>
                                {{ __('dashboard.users.index.of') }}
                                <span class="fw-semibold text-body">{{ number_format($users->total()) }}</span>
                                {{ __('dashboard.users.index.results') }}
                            </span>
                        </div>

                        <!-- Pagination Controls -->
                        <div
                            class="{{ $isRtl ? 'me-auto order-1' : 'ms-auto' }} d-flex align-items-center flex-wrap justify-content-end w-100 w-md-auto">
                            <!-- Per Page Selector -->
                            <div class="{{ $isRtl ? 'ms-3 order-3' : 'me-3' }} mb-2 mb-md-0">
                                <div class="input-group input-group-sm {{ $isRtl ? 'flex-row-reverse' : '' }}">
                                    @if($isRtl)
                                        <span class="input-group-text">{{ __('dashboard.users.index.per_page') }}</span>
                                        <select class="form-select" id="per-page-select" onchange="changePerPage(this.value)">
                                            <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                                            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                                        </select>
                                        <span class="input-group-text">{{ __('dashboard.users.index.show') }}</span>
                                    @else
                                        <span class="input-group-text">{{ __('dashboard.users.index.show') }}</span>
                                        <select class="form-select" id="per-page-select" onchange="changePerPage(this.value)">
                                            <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                                            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                            <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                                        </select>
                                        <span class="input-group-text">{{ __('dashboard.users.index.per_page') }}</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Pagination Navigation -->
                            <nav aria-label="{{ __('dashboard.users.index.pagination') }}" class="mb-2 mb-md-0">
                                <ul class="pagination pagination-sm m-0">
                                    <!-- First Page Link -->
                                    @if($users->currentPage() > 3)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $users->url(1) }}"
                                                title="{{ __('dashboard.users.index.first_page') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    @if($isRtl)
                                                        <polyline points="13,17 18,12 13,7" />
                                                        <polyline points="6,17 11,12 6,7" />
                                                    @else
                                                        <polyline points="11,17 6,12 11,7" />
                                                        <polyline points="18,17 13,12 18,7" />
                                                    @endif
                                                </svg>
                                            </a>
                                        </li>
                                    @endif

                                    <!-- Previous Page Link -->
                                    @if($users->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link d-flex align-items-center gap-1">
                                                @if($isRtl)
                                                    {{ __('dashboard.users.index.previous') }}
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <polyline points="9,18 15,12 9,6" /> <!-- Right arrow for RTL Previous -->
                                                    </svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <polyline points="15,18 9,12 15,6" /> <!-- Left arrow for LTR Previous -->
                                                    </svg>
                                                    {{ __('dashboard.users.index.previous') }}
                                                @endif
                                            </span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link d-flex align-items-center gap-1"
                                                href="{{ $users->previousPageUrl() }}"
                                                title="{{ __('dashboard.users.index.previous_page') }}">
                                                @if($isRtl)
                                                    {{ __('dashboard.users.index.previous') }}
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <polyline points="9,18 15,12 9,6" /> <!-- Right arrow for RTL Previous -->
                                                    </svg>
                                                @else
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <polyline points="15,18 9,12 15,6" /> <!-- Left arrow for LTR Previous -->
                                                    </svg>
                                                    {{ __('dashboard.users.index.previous') }}
                                                @endif
                                            </a>
                                        </li>
                                    @endif

                                    @php
                                        $start = max(1, $users->currentPage() - 2);
                                        $end = min($users->lastPage(), $users->currentPage() + 2);
                                        $pages = range($start, $end);
                                    @endphp

                                    @if($start > 1)
                                        <li class="page-item disabled">
                                            <span class="page-link">...</span>
                                        </li>
                                    @endif

                                    @foreach($pages as $i)
                                        @if($i == $users->currentPage())
                                            <li class="page-item active">
                                                <span class="page-link">{{ $i }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $users->url($i) }}">{{ $i }}</a>
                                            </li>
                                        @endif
                                    @endforeach

                                    @if($end < $users->lastPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">...</span>
                                        </li>
                                    @endif

                                    <!-- Next Page Link -->
                                    @if($users->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link d-flex align-items-center gap-1" href="{{ $users->nextPageUrl() }}"
                                                title="{{ __('dashboard.users.index.next_page') }}">
                                                @if($isRtl)
                                                    {{ __('dashboard.users.index.next') }}
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <polyline points="15,18 9,12 15,6" /> <!-- Left arrow for RTL Next -->
                                                    </svg>
                                                @else
                                                    {{ __('dashboard.users.index.next') }}
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <polyline points="9,18 15,12 9,6" /> <!-- Right arrow for LTR Next -->
                                                    </svg>
                                                @endif
                                            </a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link d-flex align-items-center gap-1">
                                                @if($isRtl)
                                                    {{ __('dashboard.users.index.next') }}
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <polyline points="15,18 9,12 15,6" /> <!-- Left arrow for RTL Next -->
                                                    </svg>
                                                @else
                                                    {{ __('dashboard.users.index.next') }}
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <polyline points="9,18 15,12 9,6" /> <!-- Right arrow for LTR Next -->
                                                    </svg>
                                                @endif
                                            </span>
                                        </li>
                                    @endif

                                    <!-- Last Page Link -->
                                    @if($users->currentPage() < $users->lastPage() - 2)
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $users->url($users->lastPage()) }}"
                                                title="{{ __('dashboard.users.index.last_page') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    @if($isRtl)
                                                        <polyline points="11,17 6,12 11,7" />
                                                        <polyline points="18,17 13,12 18,7" />
                                                    @else
                                                        <polyline points="13,17 18,12 13,7" />
                                                        <polyline points="6,17 11,12 6,7" />
                                                    @endif
                                                </svg>
                                            </a>
                                        </li>
                                    @endif
                                </ul>
                            </nav>

                            <!-- Quick Jump -->
                            @if($users->lastPage() > 10)
                                <div class="{{ $isRtl ? 'me-3 order-1' : 'ms-3' }} mb-2 mb-md-0">
                                    <div class="input-group input-group-sm {{ $isRtl ? 'flex-row-reverse' : '' }}">
                                        @if($isRtl)
                                            <button class="btn btn-outline-secondary" type="button" onclick="jumpToPage()">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <polyline points="15,18 9,12 15,6" />
                                                </svg>
                                            </button>
                                            <input type="number" class="form-control" id="page-jump" min="1"
                                                max="{{ $users->lastPage() }}" placeholder="{{ $users->currentPage() }}"
                                                style="width: 70px;">
                                            <span class="input-group-text">{{ __('dashboard.users.index.go_to') }}</span>
                                        @else
                                            <span class="input-group-text">{{ __('dashboard.users.index.go_to') }}</span>
                                            <input type="number" class="form-control" id="page-jump" min="1"
                                                max="{{ $users->lastPage() }}" placeholder="{{ $users->currentPage() }}"
                                                style="width: 70px;">
                                            <button class="btn btn-outline-secondary" type="button" onclick="jumpToPage()">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <polyline points="9,18 15,12 9,6" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Additional Page Info (Mobile) -->
                    <div class="card-footer d-block d-md-none border-top-0 pt-0">
                        <div
                            class="d-flex {{ $isRtl ? 'flex-row-reverse' : '' }} justify-content-between align-items-center small text-secondary">
                            <span>
                                {{ __('dashboard.users.index.page') }} {{ $users->currentPage() }}
                                {{ __('dashboard.users.index.of') }} {{ $users->lastPage() }}
                            </span>
                            <span>
                                {{ number_format($users->total()) }} {{ __('dashboard.users.index.results') }}
                            </span>
                        </div>
                    </div>

                    <script>
                        function changePerPage(perPage) {
                            const url = new URL(window.location);
                            url.searchParams.set('per_page', perPage);
                            url.searchParams.delete('page'); // Reset to first page
                            window.location.href = url.toString();
                        }

                        function jumpToPage() {
                            const pageInput = document.getElementById('page-jump');
                            const pageNum = parseInt(pageInput.value);
                            const maxPage = {{ $users->lastPage() }};

                            if (pageNum && pageNum >= 1 && pageNum <= maxPage) {
                                const url = new URL(window.location);
                                url.searchParams.set('page', pageNum);
                                window.location.href = url.toString();
                            } else {
                                pageInput.value = '';
                                pageInput.placeholder = '{{ $users->currentPage() }}';

                                if (typeof Swal !== 'undefined') {
                                    Swal.fire({
                                        toast: true,
                                        position: 'top-end',
                                        showConfirmButton: false,
                                        timer: 2000,
                                        icon: 'warning',
                                        title: '{{ __('dashboard.users.index.invalid_page_number') }}',
                                        text: '{{ __('dashboard.users.index.enter_page_number') }} ' + maxPage
                                    });
                                }
                            }
                        }

                        document.getElementById('page-jump')?.addEventListener('keypress', function (e) {
                            if (e.key === 'Enter') {
                                jumpToPage();
                            }
                        });
                    </script>
                @endif --}}
                <x-pagination :paginator="$users" />

            </div>
        </div>
    </div>

    <!-- Bulk Delete Form -->
    @can(App\Enums\Permission::DELETE_USERS->value)
        <form id="bulk-delete-form" method="POST" action="{{ route('dashboard.users.bulk-delete') }}" style="display: none;">
            @csrf
            <div id="bulk-user-ids-container"></div>
        </form>
    @endcan
@endsection

@push('css')
    <style>
        [dir="rtl"] {
            direction: rtl;
            text-align: right;
        }

        [dir="rtl"] .ms-auto {
            margin-left: auto !important;
            margin-right: unset !important;
        }

        [dir="rtl"] .me-auto {
            margin-right: auto !important;
            margin-left: unset !important;
        }

        [dir="rtl"] .ms-3 {
            margin-left: 1rem !important;
            margin-right: unset !important;
        }

        [dir="rtl"] .me-3 {
            margin-right: 1rem !important;
            margin-left: unset !important;
        }

        [dir="rtl"] .pagination {
            direction: rtl;
        }

        [dir="rtl"] .pagination .page-link {
            margin-left: 0.25rem;
            margin-right: 0;
        }

        [dir="rtl"] .input-group {
            flex-direction: row-reverse;
        }

        [dir="rtl"] .input-group .form-control {
            text-align: right;
        }

        [dir="rtl"] .input-group-text {
            border-radius: 0 !important;
        }

        [dir="rtl"] .input-group .form-select,
        [dir="rtl"] .input-group .form-control[type="number"] {
            border-radius: 0 !important;
        }

        [dir="rtl"] .input-group .btn {
            border-radius: 0 !important;
        }

        /* Ensure pagination icons and text align correctly */
        [dir="rtl"] .page-link {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        [dir="rtl"] .page-link .icon {
            margin-left: 0.25rem;
            margin-right: 0;
        }

        /* Small screen adjustments */
        @media (max-width: 767.98px) {
            .card-footer .d-flex {
                flex-direction: column;
                align-items: stretch !important;
            }

            .card-footer .d-flex>div {
                width: 100% !important;
                margin: 0.5rem 0 !important;
            }

            .card-footer .input-group {
                width: 100%;
            }

            .card-footer .pagination {
                justify-content: center;
            }

            .card-footer .navbar-text {
                text-align: center;
            }
        }

        /* Staff Profile Column Responsive */
        @media (max-width: 991.98px) {
            .staff-profile-col {
                min-width: 150px;
            }
        }

        @media (max-width: 767.98px) {
            .staff-profile-col {
                min-width: 120px;
            }

            .staff-profile-col .badge {
                font-size: 0.65rem;
                padding: 0.15rem 0.35rem;
            }
        }

        /* Skills tooltip styling */
        .badge[title] {
            cursor: help;
        }

        /* RTL Support for Staff Profile Column */
        [dir="rtl"] .staff-profile-col {
            text-align: right;
        }

        [dir="rtl"] .staff-profile-col .d-flex {
            flex-direction: column;
            align-items: flex-start;
        }
    </style>
@endpush

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Auto-submit filters on change
            const filterForm = document.getElementById('filters-form');
            const filterSelects = filterForm.querySelectorAll('select[name="status"], select[name="verified"], select[name="role"], select[name="per_page"]');

            filterSelects.forEach(select => {
                select.addEventListener('change', () => {
                    filterForm.submit();
                });
            });

            // Checkbox functionality
            const selectAllCheckbox = document.getElementById('select-all');
            const userCheckboxes = document.querySelectorAll('.user-checkbox');
            const bulkActionsDiv = document.getElementById('bulk-actions');
            const selectedCountSpan = document.getElementById('selected-count');

            function updateBulkActions() {
                const selectedCheckboxes = document.querySelectorAll('.user-checkbox:checked');
                const selectedCount = selectedCheckboxes.length;

                if (selectedCount > 0) {
                    bulkActionsDiv.style.display = 'block';
                    selectedCountSpan.textContent = selectedCount;
                } else {
                    bulkActionsDiv.style.display = 'none';
                }
            }

            // Select all functionality
            selectAllCheckbox.addEventListener('change', function () {
                userCheckboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                updateBulkActions();
            });

            // Individual checkbox functionality
            userCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function () {
                    const allChecked = Array.from(userCheckboxes).every(cb => cb.checked);
                    const someChecked = Array.from(userCheckboxes).some(cb => cb.checked);

                    selectAllCheckbox.checked = allChecked;
                    selectAllCheckbox.indeterminate = someChecked && !allChecked;

                    updateBulkActions();
                });
            });

            // Bulk delete functionality
            document.getElementById('bulk-delete-btn').addEventListener('click', function (e) {
                e.preventDefault();

                const selectedCheckboxes = document.querySelectorAll('.user-checkbox:checked');
                const selectedIds = Array.from(selectedCheckboxes).map(cb => cb.dataset.userId);

                if (selectedIds.length === 0) {
                    Swal.fire({
                        title: '{{ __('dashboard.users.index.no_users_selected') }}',
                        text: '{{ __('dashboard.users.index.select_users_message') }}',
                        icon: 'warning',
                        confirmButtonText: '{{ __('dashboard.users.index.ok') }}',
                        confirmButtonColor: '#3085d6'
                    });
                    return;
                }

                Swal.fire({
                    title: '{{ __('dashboard.users.index.delete_selected_confirm') }}',
                    text: '{{ __('dashboard.users.index.delete_selected_message') }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: '{{ __('dashboard.users.index.yes_delete') }}',
                    cancelButtonText: '{{ __('dashboard.users.index.cancel') }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const container = document.getElementById('bulk-user-ids-container');
                        container.innerHTML = ''; // مسح القيم القديمة
                        selectedIds.forEach(id => {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = 'user_ids[]'; // لاحظ الأقواس [] ← هذا يجعلها مصفوفة في PHP
                            input.value = id;
                            container.appendChild(input);
                        });
                        document.getElementById('bulk-delete-form').submit();
                    }
                });
            });

            // Individual delete functionality
            document.querySelectorAll('.delete-user-form').forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    Swal.fire({
                        title: '{{ __('dashboard.users.index.delete_user_confirm') }}',
                        text: '{{ __('dashboard.users.index.delete_user_message') }}',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '{{ __('dashboard.users.index.yes_delete') }}',
                        cancelButtonText: '{{ __('dashboard.users.index.cancel') }}'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // Toggle status functionality
            document.querySelectorAll('.toggle-status').forEach(button => {
                button.addEventListener('click', function () {
                    const userId = this.dataset.userId;
                    const currentStatus = this.dataset.currentStatus === 'true';
                    const action = currentStatus ? '{{ __('dashboard.users.index.deactivate') }}' : '{{ __('dashboard.users.index.activate') }}';

                    // Show loading state
                    this.disabled = true;
                    const originalHtml = this.innerHTML;
                    this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span>';

                    fetch(`/dashboard/users/${userId}/toggle-status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Show toast notification
                                if (data.toast) {
                                    const Toast = Swal.mixin({
                                        toast: true,
                                        position: 'top-end',
                                        showConfirmButton: false,
                                        timer: 3000,
                                        timerProgressBar: true,
                                        didOpen: (toast) => {
                                            toast.addEventListener('mouseenter', Swal.stopTimer)
                                            toast.addEventListener('mouseleave', Swal.resumeTimer)
                                        }
                                    });

                                    Toast.fire({
                                        icon: data.toast.icon,
                                        title: data.toast.title,
                                        text: data.toast.text
                                    });
                                }

                                // Reload the page to update the UI
                                setTimeout(() => {
                                    location.reload();
                                }, 1000);
                            } else {
                                throw new Error(data.message);
                            }
                        })
                        .catch(error => {
                            // Show error toast
                            const Toast = Swal.mixin({
                                toast: true,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 4000,
                                timerProgressBar: true
                            });

                            Toast.fire({
                                icon: 'error',
                                title: '{{ __('dashboard.users.index.error') }}',
                                text: error.message || '{{ __('dashboard.users.index.something_went_wrong') }}'
                            });

                            // Restore button state
                            this.disabled = false;
                            this.innerHTML = originalHtml;
                        });
                });
            });
        });
    </script>
@endpush