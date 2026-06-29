<!-- resources/views/dashboard/users/index.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.users.index.users_management'))
@section('page-pretitle', __('dashboard.users.index.dashboard'))

@section('page-header')
     <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <div class="btn-list">
        <div class="d-none d-md-flex align-items-center text-secondary me-3">
            <small>{{ __('dashboard.users.index.total_users', ['count' => $users->total()]) }}</small>
        </div>

        @can(\App\Enums\Permission::CREATE_USERS->value)
            <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary d-none d-sm-inline-block">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                </svg>
                {{ __('dashboard.users.index.add_user') }}
            </a>
            <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary d-sm-none btn-icon"
               aria-label="{{ __('dashboard.users.index.add_user') }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                </svg>
            </a>
        @endcan
    </div>
@endsection


@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">

                <!-- Card header — no more manual bulk-actions here -->
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.users.index.users_list') }}</h3>
                </div>

                <!-- Filters -->
                <x-table-filter
                    :action="route('dashboard.users.index')"
                    :search-placeholder="__('dashboard.users.index.search_users')"
                >
                    <div class="col-md-2">
                        <label class="form-label">{{ __('dashboard.users.index.status') }}</label>
                        <select name="status" class="form-select">
                            <option value="">{{ __('dashboard.users.index.all_status') }}</option>
                            <option value="1" @selected(request('status') === '1')>{{ __('dashboard.users.index.active') }}</option>
                            <option value="0" @selected(request('status') === '0')>{{ __('dashboard.users.index.inactive') }}</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">{{ __('dashboard.users.index.verified') }}</label>
                        <select name="verified" class="form-select">
                            <option value="">{{ __('dashboard.users.index.all_verification') }}</option>
                            <option value="1" @selected(request('verified') === '1')>{{ __('dashboard.users.index.verified') }}</option>
                            <option value="0" @selected(request('verified') === '0')>{{ __('dashboard.users.index.unverified') }}</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">{{ __('dashboard.users.index.roles') }}</label>
                        <select name="role" class="form-select">
                            <option value="">{{ __('dashboard.users.index.all_roles') }}</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" @selected(request('role') === $role->name)>
                                    {{ $role->label ?? $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </x-table-filter>

                <!-- ════════════════════════════════════════════════════
                     DATA TABLE
                     · id            → used by JS to target this table
                     · has-rows      → false triggers the empty state
                     · empty-colspan → must equal total column count
                                       (checkbox col + 8 data cols = 9)
                ════════════════════════════════════════════════════ -->
                <x-data-table
                    id="users-table"
                    :has-rows="$users->isNotEmpty()"
                    :empty-title="__('dashboard.users.index.no_users_found')"
                    :empty-subtitle="__('dashboard.users.index.no_users_subtitle')"
                    :empty-colspan="9"
                    :selected-text="__('dashboard.users.index.selected')"
                >

                    <!-- ── Header ──────────────────────────────────── -->
                    <x-slot:header>
                        <th>{{ __('dashboard.users.index.user') }}</th>
                        <th>{{ __('dashboard.users.index.contact') }}</th>
                        <th>{{ __('dashboard.users.index.status') }}</th>
                        <th>{{ __('dashboard.users.index.roles') }}</th>
                        <th>{{ __('dashboard.users.index.staff_profile') }}</th>
                        <th>{{ __('dashboard.users.index.branches') }}</th>
                        <th>{{ __('dashboard.users.index.created') }}</th>
                        <th class="w-1">{{ __('dashboard.users.index.actions') }}</th>
                    </x-slot:header>

                    <!-- ── Bulk-actions slot ───────────────────────── -->
                    <x-slot:bulkActions>
                        @can(App\Enums\Permission::DELETE_USERS->value)
                            <button type="button" class="btn btn-danger btn-sm" id="bulk-delete-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/>
                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                </svg>
                                {{ __('dashboard.users.index.delete_selected') }}
                            </button>
                        @endcan
                    </x-slot:bulkActions>

                    <!-- ── Empty-state action ──────────────────────── -->
                    <x-slot:emptyAction>
                        @can(\App\Enums\Permission::CREATE_USERS->value)
                            <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                                </svg>
                                {{ __('dashboard.users.index.add_first_user') }}
                            </a>
                        @endcan
                    </x-slot:emptyAction>

                    <!-- ── Rows ────────────────────────────────────── -->
                    @foreach($users as $user)
                        <tr>
                            <!-- Checkbox: class="row-checkbox" + data-id are required by the component -->
                            <td>
                                <input type="checkbox"
                                       class="form-check-input row-checkbox"
                                       data-id="{{ $user->id }}">
                            </td>

                            <!-- User -->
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

                            <!-- Contact -->
                            <td>
                                @if($user->phone)
                                    <div class="text-secondary">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/>
                                        </svg>
                                        {{ $user->phone }}
                                    </div>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    <span class="badge badge-sm {{ $user->is_active ? 'bg-green-lt' : 'bg-red-lt' }}">
                                        {{ $user->is_active ? __('dashboard.users.index.active') : __('dashboard.users.index.inactive') }}
                                    </span>
                                    @if($user->email_verified_at)
                                        <span class="badge badge-sm bg-blue-lt">{{ __('dashboard.users.index.verified') }}</span>
                                    @else
                                        <span class="badge badge-sm bg-yellow-lt">{{ __('dashboard.users.index.unverified') }}</span>
                                    @endif
                                </div>
                            </td>

                            <!-- Roles -->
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

                            <!-- Staff Profile -->
                            <td class="staff-profile-col">
                                @if($user->staffProfile)
                                    <div class="d-flex flex-column gap-1">
                                        @if($user->staffProfile->job_title)
                                            <div class="small">
                                                <strong>{{ $user->staffProfile->job_title }}</strong>
                                            </div>
                                        @endif
                                        <div class="d-flex flex-wrap gap-1">
                                            <span class="badge badge-sm {{ $user->staffProfile->is_public ? 'bg-success-lt' : 'bg-secondary-lt' }}">
                                                {{ $user->staffProfile->is_public ? __('dashboard.users.index.public') : __('dashboard.users.index.private') }}
                                            </span>
                                            @if($user->staffProfile->skills && count($user->staffProfile->skills) > 0)
                                                <span class="badge badge-sm bg-info-lt"
                                                      title="{{ implode(', ', $user->staffProfile->skills) }}">
                                                    {{ count($user->staffProfile->skills) }} {{ __('dashboard.users.index.skills') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <span class="text-secondary">{{ __('dashboard.users.index.no_profile') }}</span>
                                @endif
                            </td>

                            <!-- Branches -->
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

                            <!-- Created -->
                            <td>
                                <div class="text-secondary">{{ $user->created_at->format('M d, Y') }}</div>
                                @if($user->creator)
                                    <div class="small text-muted">
                                        {{ __('dashboard.users.index.created_by', ['name' => $user->creator->name]) }}
                                    </div>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td>
                                <div class="btn-list flex-nowrap">

                                    @can(App\Enums\Permission::VIEW_USER_DETAILS->value)
                                        <a href="{{ route('dashboard.users.show', $user) }}"
                                           class="btn btn-sm btn-icon btn-primary"
                                           title="{{ __('dashboard.users.index.view') }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                                            </svg>
                                        </a>
                                    @endcan

                                    @can(App\Enums\Permission::EDIT_USERS->value)
                                        <button type="button"
                                                class="btn btn-sm btn-icon btn-{{ $user->is_active ? 'warning' : 'success' }} toggle-status"
                                                data-user-id="{{ $user->id }}"
                                                data-current-status="{{ $user->is_active ? 'true' : 'false' }}"
                                                title="{{ $user->is_active ? __('dashboard.users.index.deactivate') : __('dashboard.users.index.activate') }}">
                                            @if($user->is_active)
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M6 19a2 2 0 0 1 -2 -2v-4a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2"/>
                                                    <path d="M9 13v-7a3 3 0 0 1 6 0v7"/>
                                                </svg>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M5 13a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v4a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-4z"/>
                                                    <path d="M11 16a1 1 0 1 0 2 0a1 1 0 0 0 -2 0"/>
                                                    <path d="M8 11v-5a4 4 0 0 1 8 0"/>
                                                </svg>
                                            @endif
                                        </button>
                                    @endcan

                                    <div class="dropdown">
                                        <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                                data-bs-toggle="dropdown" aria-expanded="false">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                                <path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                                <path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                            </svg>
                                        </button>
                                        <div class="dropdown-menu">
                                            @can(App\Enums\Permission::EDIT_USERS->value)
                                                <a class="dropdown-item" href="{{ route('dashboard.users.edit', $user) }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                                                        <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                                                        <path d="M16 5l3 3"/>
                                                    </svg>
                                                    {{ __('dashboard.users.index.edit') }}
                                                </a>
                                            @endcan

                                            @can(App\Enums\Permission::MANAGE_STAFF_PROFILES->value)
                                                <a class="dropdown-item" href="{{ route('dashboard.users.staff-profile.show', $user) }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M3 21v-4a4 4 0 0 1 4 -4h5a4 4 0 0 1 4 4v4"/>
                                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                                        <path d="M12 3a4 4 0 1 0 0 8a4 4 0 0 0 0 -8z"/>
                                                        <path d="M21 21v-4a4 4 0 0 0 -3 -3.85"/>
                                                    </svg>
                                                    {{ $user->staffProfile
                                                        ? __('dashboard.users.index.edit_staff_profile')
                                                        : __('dashboard.users.index.create_staff_profile') }}
                                                </a>
                                            @endcan

                                            @unless($user->email_verified_at)
                                                @can(App\Enums\Permission::EDIT_USERS->value)
                                                    <form method="POST"
                                                          action="{{ route('dashboard.users.resend-verification', $user) }}"
                                                          class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="dropdown-item">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z"/>
                                                                <path d="M3 7l9 6l9 -6"/>
                                                            </svg>
                                                            {{ __('dashboard.users.index.resend_verification') }}
                                                        </button>
                                                    </form>
                                                @endcan
                                            @endunless

                                            <div class="dropdown-divider"></div>

                                            @can(App\Enums\Permission::DELETE_USERS->value)
                                                <form method="POST"
                                                      action="{{ route('dashboard.users.destroy', $user) }}"
                                                      class="d-inline delete-user-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="dropdown-item text-danger">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/>
                                                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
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
                    @endforeach

                </x-data-table>

                <!-- Pagination -->
                <x-pagination :paginator="$users" />

            </div>
        </div>
    </div>

    <!-- Hidden bulk-delete form (populated by JS) -->
    @can(App\Enums\Permission::DELETE_USERS->value)
        <form id="bulk-delete-form"
              method="POST"
              action="{{ route('dashboard.users.bulk-delete') }}"
              style="display:none;">
            @csrf
            <div id="bulk-user-ids-container"></div>
        </form>
    @endcan
@endsection

<!-- ════════════════════════════════════════════════════════════════════════
     PAGE-SPECIFIC STYLES  (generic RTL + table styles are in x-data-table)
════════════════════════════════════════════════════════════════════════ -->
@push('css')
<style>
    /* Staff Profile column responsive */
    @media (max-width: 991.98px) { .staff-profile-col { min-width: 150px; } }
    @media (max-width: 767.98px) {
        .staff-profile-col             { min-width: 120px; }
        .staff-profile-col .badge      { font-size: .65rem; padding: .15rem .35rem; }
    }
    [dir="rtl"] .staff-profile-col        { text-align: right; }
    [dir="rtl"] .staff-profile-col .d-flex { flex-direction: column; align-items: flex-start; }

    /* Tooltip cursor on skill badges */
    .badge[title] { cursor: help; }
</style>
@endpush

<!-- ════════════════════════════════════════════════════════════════════════
     PAGE-SPECIFIC SCRIPTS
     The component handles: select-all, row-checkboxes, bulk-bar show/hide.
     This section only handles: bulk-delete, individual-delete, toggle-status.
════════════════════════════════════════════════════════════════════════ -->
@push('js')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const usersTable = document.getElementById('users-table');

    /* ── Bulk delete ────────────────────────────────────────────────── */
    document.getElementById('bulk-delete-btn')?.addEventListener('click', function (e) {
        e.preventDefault();

        // Use the public API exposed by initDataTable()
        const selectedIds = usersTable._getSelectedIds();

        if (selectedIds.length === 0) {
            Swal.fire({
                title: '{{ __('dashboard.users.index.no_users_selected') }}',
                text:  '{{ __('dashboard.users.index.select_users_message') }}',
                icon:  'warning',
                confirmButtonText:  '{{ __('dashboard.users.index.ok') }}',
                confirmButtonColor: '#3085d6',
            });
            return;
        }

        Swal.fire({
            title:              '{{ __('dashboard.users.index.delete_selected_confirm') }}',
            text:               '{{ __('dashboard.users.index.delete_selected_message') }}',
            icon:               'warning',
            showCancelButton:   true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor:  '#6c757d',
            confirmButtonText:  '{{ __('dashboard.users.index.yes_delete') }}',
            cancelButtonText:   '{{ __('dashboard.users.index.cancel') }}',
        }).then((result) => {
            if (!result.isConfirmed) return;

            const container = document.getElementById('bulk-user-ids-container');
            container.innerHTML = '';
            selectedIds.forEach(id => {
                const input  = document.createElement('input');
                input.type   = 'hidden';
                input.name   = 'user_ids[]';
                input.value  = id;
                container.appendChild(input);
            });
            document.getElementById('bulk-delete-form').submit();
        });
    });

    /* ── Individual delete ──────────────────────────────────────────── */
    document.querySelectorAll('.delete-user-form').forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title:              '{{ __('dashboard.users.index.delete_user_confirm') }}',
                text:               '{{ __('dashboard.users.index.delete_user_message') }}',
                icon:               'warning',
                showCancelButton:   true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor:  '#6c757d',
                confirmButtonText:  '{{ __('dashboard.users.index.yes_delete') }}',
                cancelButtonText:   '{{ __('dashboard.users.index.cancel') }}',
            }).then(result => { if (result.isConfirmed) form.submit(); });
        });
    });

    /* ── Toggle active status ───────────────────────────────────────── */
    document.querySelectorAll('.toggle-status').forEach(button => {
        button.addEventListener('click', function () {
            const userId        = this.dataset.userId;
            const originalHtml  = this.innerHTML;

            this.disabled  = true;
            this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status"></span>';

            fetch(`/dashboard/users/${userId}/toggle-status`, {
                method:  'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
            })
            .then(r => r.json())
            .then(data => {
                if (!data.success) throw new Error(data.message);

                if (data.toast) {
                    Swal.mixin({
                        toast: true, position: 'top-end',
                        showConfirmButton: false, timer: 3000, timerProgressBar: true,
                        didOpen: t => {
                            t.addEventListener('mouseenter', Swal.stopTimer);
                            t.addEventListener('mouseleave', Swal.resumeTimer);
                        },
                    }).fire({ icon: data.toast.icon, title: data.toast.title, text: data.toast.text });
                }

                setTimeout(() => location.reload(), 1000);
            })
            .catch(error => {
                Swal.mixin({
                    toast: true, position: 'top-end',
                    showConfirmButton: false, timer: 4000, timerProgressBar: true,
                }).fire({
                    icon: 'error',
                    title: '{{ __('dashboard.users.index.error') }}',
                    text:  error.message || '{{ __('dashboard.users.index.something_went_wrong') }}',
                });

                this.disabled  = false;
                this.innerHTML = originalHtml;
            });
        });
    });

});
</script>
@endpush

