<!-- resources/views/dashboard/groups/show.blade.php -->
@extends('layouts.app')

@section('page-title', $group->code)
@section('page-pretitle', __('dashboard.groups.show.groups'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    @can(\App\Enums\Permission::EDIT_GROUPS->value)
        <a href="{{ route('dashboard.groups.edit', $group->id) }}" class="btn btn-primary">
            <x-icon name="edit" class="icon me-2" />
            {{ __('dashboard.groups.show.edit_group') }}
        </a>
    @endcan

    <div class="dropdown page-actions-dropdown">
        <button class="btn dropdown-toggle align-text-top"
            onclick="toggleDropdown('actions-dropdown')">{{ __('dashboard.groups.show.actions') }}</button>
        <div class="dropdown-menu" id="actions-dropdown">
            @can(\App\Enums\Permission::VIEW_GROUP_MEMBERS->value)
                <a href="{{ route('dashboard.groups.members.index', $group->id) }}" class="dropdown-item">
                    <x-icon name="users" class="icon me-2" />
                    {{ __('dashboard.groups.show.view_members') }}
                </a>
            @endcan
            @can(\App\Enums\Permission::VIEW_GROUP_SCHEDULES->value)
                <a href="{{ route('dashboard.groups.schedules', $group->id) }}" class="dropdown-item">
                    <x-icon name="calendar" class="icon me-2" />
                    {{ __('dashboard.groups.show.view_schedules') }}
                </a>
            @endcan

            @can(\App\Enums\Permission::TOGGLE_GROUP_STATUS->value)
                <div class="dropdown-divider"></div>
                <form action="{{ route('dashboard.groups.toggle-status', $group->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="dropdown-item">
                        @php
                            $groupStatus = $group->status instanceof \App\Enums\GroupStatus 
                                ? $group->status 
                                : \App\Enums\GroupStatus::tryFrom($group->status);
                        @endphp
                        <x-icon name="{{ $groupStatus && $groupStatus === \App\Enums\GroupStatus::Active ? 'toggle-off' : 'toggle-on' }}" class="icon me-2" />
                        {{ $groupStatus && $groupStatus === \App\Enums\GroupStatus::Active ? __('dashboard.groups.show.deactivate') : __('dashboard.groups.show.activate') }}
                    </button>
                </form>
            @endcan

            @can(\App\Enums\Permission::DELETE_GROUPS->value)
                <div class="dropdown-divider"></div>
                <a class="dropdown-item text-danger" href="#"
                    onclick="confirmDelete('{{ route('dashboard.groups.destroy', $group->id) }}')">
                    <x-icon name="trash" class="icon me-2" />
                    {{ __('dashboard.groups.show.delete_group') }}
                </a>
            @endcan
        </div>
    </div>

    <a href="{{ route('dashboard.groups.index') }}" class="btn btn-ghost-secondary">
        <x-icon name="arrow-left" class="icon me-2" />
        {{ __('dashboard.groups.show.back_to_groups') }}
    </a>
@endsection

@section('content')
    <div class="row row-deck row-cards">
        <!-- Group Header Card -->
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8 mb-3 mb-md-0">
                            <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start">
                                <div class="avatar avatar-xl mb-3 mb-md-0 me-md-4 bg-primary-lt text-primary">
                                    <x-icon name="users" class="icon" style="width: 32px; height: 32px;" />
                                </div>

                                <div class="text-center text-md-start w-100 min-w-0">
                                    <h2 class="mb-1 text-break">{{ $group->code }}</h2>
                                    
                                    @if($group->getTranslation('description', app()->getLocale()))
                                        <p class="text-muted mb-2 text-break">
                                            {{ $group->getTranslation('description', app()->getLocale()) }}
                                        </p>
                                    @endif

                                    <div class="d-flex gap-2 justify-content-center justify-content-md-start flex-wrap">
                                        <!-- ✅ Group Status Badge - باستخدام الـ Enum -->
                                        @php
                                            $groupStatus = $group->status instanceof \App\Enums\GroupStatus 
                                                ? $group->status 
                                                : \App\Enums\GroupStatus::tryFrom($group->status);
                                        @endphp
                                        @if($groupStatus)
                                            <span class="badge bg-{{ $groupStatus->color() }}-lt text-{{ $groupStatus->color() }}">
                                                <x-icon name="{{ $groupStatus->icon() }}" class="icon icon-sm me-1" />
                                                {{ $groupStatus->label() }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-lt text-secondary">
                                                <x-icon name="help-circle" class="icon icon-sm me-1" />
                                                {{ $group->status_label ?? $group->status }}
                                            </span>
                                        @endif

                                        <!-- ✅ Delivery Mode Badge -->
                                        @php
                                            $deliveryMode = $group->delivery_mode instanceof \App\Enums\DeliveryMode 
                                                ? $group->delivery_mode 
                                                : \App\Enums\DeliveryMode::tryFrom($group->delivery_mode);
                                        @endphp

                                        @if($deliveryMode)
                                            <span class="badge bg-{{ $deliveryMode->color() }}-lt text-{{ $deliveryMode->color() }}">
                                                <x-icon name="{{ $deliveryMode->icon() }}" class="icon icon-sm me-1" />
                                                {{ $deliveryMode->label() }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-lt text-secondary">
                                                <x-icon name="help-circle" class="icon icon-sm me-1" />
                                                {{ __('dashboard.groups.show.unknown') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="d-flex flex-column gap-2 w-100">
                                <div class="d-flex gap-2 flex-wrap">
                                    @can(\App\Enums\Permission::VIEW_GROUP_MEMBERS->value)
                                        <a href="{{ route('dashboard.groups.members.index', $group->id) }}" class="btn btn-primary flex-fill text-nowrap">
                                            <x-icon name="users" class="icon me-1" />
                                            {{ __('dashboard.groups.show.manage_members') }}
                                        </a>
                                    @endcan
                                    @can(\App\Enums\Permission::VIEW_GROUP_SCHEDULES->value)
                                        <a href="{{ route('dashboard.groups.schedules', $group->id) }}" class="btn btn-outline-primary flex-fill text-nowrap">
                                            <x-icon name="calendar" class="icon me-1" />
                                            {{ __('dashboard.groups.show.manage_schedules') }}
                                        </a>
                                    @endcan
                                </div>

                                @can(\App\Enums\Permission::ENROLL_STUDENTS_IN_GROUPS->value)
                                    <a href="{{ route('dashboard.groups.members.create', $group) }}" class="btn btn-outline-secondary w-100">
                                        <x-icon name="user-plus" class="icon me-1" />
                                        {{ __('dashboard.groups.show.enroll_student') }}
                                    </a>
                                @endcan
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-truncate">{{ __('dashboard.groups.show.active_members') }}</div>
                            <div class="h1 mb-0">{{ $group->activeMembers()->count() }}</div>
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-blue-lt text-blue">
                                <x-icon name="users" class="icon" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-truncate">{{ __('dashboard.groups.show.available_spots') }}</div>
                            <div class="h1 mb-1">{{ $group->capacity_remaining }}</div>
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-green-lt text-green">
                                <x-icon name="user-plus" class="icon" />
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        @php
                            $capacityPercentage = ($group->activeMembers()->count() / $group->capacity) * 100;
                            $progressColor = $capacityPercentage >= 90 ? 'bg-danger' : ($capacityPercentage >= 70 ? 'bg-warning' : 'bg-primary');
                        @endphp
                        <div class="progress progress-sm">
                            <div class="progress-bar {{ $progressColor }}"
                                style="width: {{ $capacityPercentage }}%"></div>
                        </div>
                        <div class="text-muted mt-1">{{ __('dashboard.groups.show.capacity_usage') }}:
                            {{ round($capacityPercentage) }}%</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div class="avatar avatar-md bg-orange-lt text-orange">
                                <x-icon name="book" class="icon" />
                            </div>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="text-truncate">{{ __('dashboard.groups.show.course') }}</div>
                            <div class="text-truncate fw-bold"
                                title="{{ $group->course->getTranslation('title', app()->getLocale()) }}">
                                {{ Str::limit($group->course->getTranslation('title', app()->getLocale()), 30) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="me-3">
                            <div class="avatar avatar-md bg-purple-lt text-purple">
                                <x-icon name="user" class="icon" />
                            </div>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="text-truncate">{{ __('dashboard.groups.show.instructor') }}</div>
                            <div class="text-truncate fw-bold"
                                title="@if($group->instructor){{ $group->instructor->name }}@else{{ __('dashboard.groups.show.not_assigned') }}@endif">
                                @if($group->instructor)
                                    {{ Str::limit($group->instructor->name, 25) }}
                                @else
                                    <span class="text-muted">{{ __('dashboard.groups.show.not_assigned') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Group Details Tabs -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs">
                        <li class="nav-item">
                            <a href="#overview-tab" class="nav-link active" onclick="showTab('overview-tab')">
                                <x-icon name="info-circle" class="icon me-2" />
                                {{ __('dashboard.groups.show.overview') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#members-tab" class="nav-link" onclick="showTab('members-tab')">
                                <x-icon name="users" class="icon me-2" />
                                {{ __('dashboard.groups.show.members') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#schedules-tab" class="nav-link" onclick="showTab('schedules-tab')">
                                <x-icon name="calendar" class="icon me-2" />
                                {{ __('dashboard.groups.show.schedules') }}
                            </a>
                        </li>
                        @if($group->getTranslation('notes', app()->getLocale()))
                            <li class="nav-item">
                                <a href="#notes-tab" class="nav-link" onclick="showTab('notes-tab')">
                                    <x-icon name="note" class="icon me-2" />
                                    {{ __('dashboard.groups.show.notes') }}
                                </a>
                            </li>
                        @endif
                        @if($group->discounts->isNotEmpty())
                            <li class="nav-item">
                                <a href="#discounts-tab" class="nav-link" onclick="showTab('discounts-tab')">
                                    <x-icon name="discount" class="icon me-2" />
                                    {{ __('dashboard.groups.show.discounts') }}
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <!-- Overview Tab -->
                        <div class="tab-pane active show" id="overview-tab">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="mb-3">{{ __('dashboard.groups.show.basic_information') }}</h4>
                                    <div class="table-responsive">
                                        <table class="table table-vcenter">
                                            <tbody>
                                                <tr>
                                                    <td class="w-50">{{ __('dashboard.groups.show.group_code') }}</td>
                                                    <td class="text-break"><code>{{ $group->code }}</code></td>
                                                </tr>
                                                <tr>
                                                    <td>{{ __('dashboard.groups.show.branch') }}</td>
                                                    <td>{{ $group->branch->name }}</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ __('dashboard.groups.show.capacity') }}</td>
                                                    <td>{{ $group->activeMembers()->count() }}/{{ $group->capacity }}</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ __('dashboard.groups.show.start_date') }}</td>
                                                    <td>{{ $group->start_date->format('Y-m-d') }}</td>
                                                </tr>
                                                <tr>
                                                    <td>{{ __('dashboard.groups.show.end_date') }}</td>
                                                    <td>
                                                        @if($group->end_date)
                                                            {{ $group->end_date->format('Y-m-d') }}
                                                        @else
                                                            <span class="text-muted">{{ __('dashboard.groups.show.not_set') }}</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <!-- ✅ Group Status Row -->
                                                <tr>
                                                    <td>{{ __('dashboard.groups.show.status') }}</td>
                                                    <td>
                                                        @if($groupStatus)
                                                            <span class="badge bg-{{ $groupStatus->color() }}-lt text-{{ $groupStatus->color() }}">
                                                                <x-icon name="{{ $groupStatus->icon() }}" class="icon icon-sm me-1" />
                                                                {{ $groupStatus->label() }}
                                                            </span>
                                                        @else
                                                            {{ $group->status_label ?? $group->status }}
                                                        @endif
                                                    </td>
                                                </tr>
                                                @if($group->getTranslation('description', app()->getLocale()))
                                                    <tr>
                                                        <td>{{ __('dashboard.groups.show.description') }}</td>
                                                        <td>{{ $group->getTranslation('description', app()->getLocale()) }}</td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h4 class="mb-3">{{ __('dashboard.groups.show.next_schedule') }}</h4>
                                    @php
                                        $nextSchedule = $group->getNextSchedule();
                                    @endphp
                                    @if($nextSchedule)
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1">
                                                        <div class="fw-bold">{{ $nextSchedule->day_name }}</div>
                                                        <div class="text-muted">{{ $nextSchedule->time_range }}</div>
                                                        @if($nextSchedule->room)
                                                            <div class="text-muted">{{ __('dashboard.groups.show.room') }}:
                                                                {{ $nextSchedule->room }}</div>
                                                        @endif
                                                        @if($nextSchedule->online_link)
                                                            <div class="text-muted">{{ __('dashboard.groups.show.online') }}</div>
                                                        @endif
                                                    </div>
                                                    <x-icon name="calendar-event" class="icon text-muted ms-3" />
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <x-icon name="calendar-off" class="icon icon-4x text-muted" />
                                                <p class="mt-2 text-muted">
                                                    {{ __('dashboard.groups.show.no_upcoming_schedule') }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Members Tab -->
                        <div class="tab-pane" id="members-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="m-0">{{ __('dashboard.groups.show.group_members') }}</h4>
                                @can(\App\Enums\Permission::ENROLL_STUDENTS_IN_GROUPS->value)
                                    <a href="{{ route('dashboard.groups.members.create', $group) }}" class="btn btn-primary btn-sm">
                                        <x-icon name="user-plus" class="icon me-1" />
                                        {{ __('dashboard.groups.show.enroll_student') }}
                                    </a>
                                @endcan
                            </div>
                            <div class="table-responsive">
                                <table class="table table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>{{ __('dashboard.groups.show.student_name') }}</th>
                                            <th>{{ __('dashboard.groups.show.status') }}</th>
                                            <th>{{ __('dashboard.groups.show.joined_at') }}</th>
                                            <th class="w-1"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($group->activeMembers as $member)
                                            <tr>
                                                <td>
                                                    <div class="d-flex py-1 align-items-center">
                                                        <span class="avatar me-2 bg-secondary-lt text-secondary">
                                                            <x-icon name="user" class="icon" />
                                                        </span>
                                                        <div>{{ $member->student->name ?? '-' }}</div>
                                                    </div>
                                                </td>
                                                <td>
                                                    @php
                                                        $memberStatus = $member->status instanceof \App\Enums\GroupMemberStatus 
                                                            ? $member->status 
                                                            : \App\Enums\GroupMemberStatus::tryFrom($member->status->value ?? $member->status);
                                                    @endphp
                                                    @if($memberStatus)
                                                        <span class="badge bg-{{ $memberStatus->color() }}-lt text-{{ $memberStatus->color() }}">
                                                            <x-icon name="{{ $memberStatus->icon() }}" class="icon icon-sm me-1" />
                                                            {{ $memberStatus->label() }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary-lt text-secondary">
                                                            {{ $member->status_label ?? ucfirst($member->status->value ?? $member->status) }}
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>{{ $member->joined_at->format('Y-m-d') ?? '-' }}</td>
                                                <td>
                                                    <div class="btn-list flex-nowrap">
                                                        @can(\App\Enums\Permission::VIEW_GROUP_MEMBERS->value)
                                                            <a href="{{ route('dashboard.groups.members.show', [$group, $member]) }}"
                                                                class="btn btn-sm btn-outline-primary"
                                                                title="{{ __('dashboard.groups.show.view_member_details') }}"
                                                                data-bs-toggle="tooltip" data-bs-placement="top">
                                                                <x-icon name="eye" class="icon me-1" />
                                                                {{ __('dashboard.groups.show.view') }}
                                                            </a>
                                                        @endcan
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4">
                                                    <x-icon name="users" class="icon icon-4x text-muted" />
                                                    <p class="mt-2 text-muted">{{ __('dashboard.groups.show.no_members') }}</p>
                                                    @can(\App\Enums\Permission::ENROLL_STUDENTS_IN_GROUPS->value)
                                                        <a href="{{ route('dashboard.groups.members.create', $group) }}" class="btn btn-primary">
                                                            <x-icon name="user-plus" class="icon me-2" />
                                                            {{ __('dashboard.groups.show.enroll_first_student') }}
                                                        </a>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @if($group->activeMembers()->count() > 5)
                                <div class="text-center mt-3">
                                    @can(\App\Enums\Permission::VIEW_GROUP_MEMBERS->value)
                                        <a href="{{ route('dashboard.groups.members.index', $group->id) }}"
                                            class="btn btn-outline-primary">
                                            {{ __('dashboard.groups.show.view_all_members') }}
                                        </a>
                                    @endcan
                                </div>
                            @endif
                        </div>

                        <!-- Schedules Tab -->
                        <div class="tab-pane" id="schedules-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="m-0">{{ __('dashboard.groups.show.group_schedules') }}</h4>
                                @can(\App\Enums\Permission::VIEW_GROUP_SCHEDULES->value)
                                    <a href="{{ route('dashboard.groups.schedules', $group->id) }}"
                                        class="btn btn-primary btn-sm">
                                        <x-icon name="calendar-plus" class="icon me-1" />
                                        {{ __('dashboard.groups.show.manage_schedules') }}
                                    </a>
                                @endcan
                            </div>
                            @php
                                $schedules = $group->schedules()->orderBy('day_of_week')->get();
                            @endphp
                            @if($schedules->count() > 0)
                                <div class="timeline timeline-simplify">
                                    @foreach($schedules as $schedule)
                                        <div class="timeline-item">
                                            <div class="timeline-point timeline-point-primary"></div>
                                            <div class="timeline-content">
                                                <div class="timeline-time">{{ $schedule->day_name }}</div>
                                                <div class="timeline-title">{{ $schedule->time_range }}</div>
                                                <div class="timeline-body">
                                                    @if($schedule->room)
                                                        <div class="d-flex align-items-center mb-2">
                                                            <x-icon name="building" class="icon me-2 text-muted" />
                                                            <span>{{ __('dashboard.groups.show.room') }}: {{ $schedule->room }}</span>
                                                        </div>
                                                    @endif
                                                    @if($schedule->online_link)
                                                        <div class="d-flex align-items-center mb-2">
                                                            <x-icon name="world" class="icon me-2 text-muted" />
                                                            <a href="{{ $schedule->online_link }}"
                                                                target="_blank">{{ __('dashboard.groups.show.online_link') }}</a>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <x-icon name="calendar-off" class="icon icon-4x text-muted" />
                                    <p class="mt-2 text-muted">{{ __('dashboard.groups.show.no_schedules') }}</p>
                                    @canany([\App\Enums\Permission::CREATE_GROUP_SCHEDULES->value, \App\Enums\Permission::VIEW_GROUP_SCHEDULES->value])
                                        <a href="{{ route('dashboard.group-schedules.store', $group->id) }}" class="btn btn-primary">
                                            <x-icon name="calendar-plus" class="icon me-2" />
                                            {{ __('dashboard.groups.show.add_first_schedule') }}
                                        </a>
                                    @endcanany
                                </div>
                            @endif
                        </div>

                        <!-- Notes Tab -->
                        @if($group->getTranslation('notes', app()->getLocale()))
                            <div class="tab-pane" id="notes-tab">
                                <h4 class="mb-3">{{ __('dashboard.groups.show.notes') }}</h4>
                                <div class="card">
                                    <div class="card-body">
                                        <p class="mb-0" style="white-space: pre-wrap;">
                                            {{ $group->getTranslation('notes', app()->getLocale()) }}</p>
                                    </div>
                                </div>
                                @can(\App\Enums\Permission::EDIT_GROUPS->value)
                                    <div class="mt-3">
                                        <a href="{{ route('dashboard.groups.edit', $group->id) }}" class="btn btn-outline-primary">
                                            <x-icon name="edit" class="icon me-2" />
                                            {{ __('dashboard.groups.show.edit_notes') }}
                                        </a>
                                    </div>
                                @endcan
                            </div>
                        @endif

                        <!-- Discounts Tab -->
                        @if($group->discounts->isNotEmpty())
                        <div class="tab-pane" id="discounts-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="m-0">{{ __('dashboard.groups.show.group_discounts') }}</h4>
                                @can(\App\Enums\Permission::EDIT_GROUPS->value)
                                    <a href="{{ route('dashboard.groups.edit', $group->id) }}" class="btn btn-primary btn-sm">
                                        <x-icon name="edit" class="icon me-1" />
                                        {{ __('dashboard.groups.show.manage_discounts') }}
                                    </a>
                                @endcan
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table table-vcenter table-hover">
                                    <thead>
                                        <tr>
                                            <th>{{ __('dashboard.groups.show.discount_type') }}</th>
                                            <th>{{ __('dashboard.groups.show.discount_value') }}</th>
                                            <th>{{ __('dashboard.groups.show.reason') }}</th>
                                            <th>{{ __('dashboard.groups.show.valid_from') }}</th>
                                            <th>{{ __('dashboard.groups.show.valid_to') }}</th>
                                            <th>{{ __('dashboard.groups.show.status') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($group->discounts as $discount)
                                            @php
                                                $isExpired = $discount->valid_to && $discount->valid_to->isPast();
                                                $discountTypeValue = $discount->type instanceof \App\Enums\DiscountType 
                                                    ? $discount->type->value 
                                                    : (string) $discount->type;
                                                $discountTypeColors = [
                                                    'percentage' => 'bg-primary-lt text-primary',
                                                    'fixed' => 'bg-indigo-lt text-indigo',
                                                ];
                                                $discountTypeIcons = [
                                                    'percentage' => 'percentage',
                                                    'fixed' => 'currency-dollar',
                                                ];
                                            @endphp
                                            <tr>
                                                <td>
                                                    <span class="badge {{ $discountTypeColors[$discountTypeValue] ?? 'bg-secondary-lt text-secondary' }}">
                                                        <x-icon name="{{ $discountTypeIcons[$discountTypeValue] ?? 'help-circle' }}" class="icon icon-sm me-1" />
                                                        {{ $discountTypeValue === 'percentage' ? __('dashboard.groups.show.percentage') : __('dashboard.groups.show.fixed') }}
                                                    </span>
                                                </td>
                                                <td class="fw-bold">
                                                    @if($discountTypeValue === 'percentage')
                                                        {{ $discount->value }}%
                                                    @else
                                                        {{ number_format($discount->value, 2) }}
                                                    @endif
                                                </td>
                                                <td>{{ $discount->reason ?? '-' }}</td>
                                                <td>
                                                    @if($discount->valid_from)
                                                        <x-icon name="calendar" class="icon me-1 text-muted" />
                                                        {{ $discount->valid_from->format('Y-m-d H:i') }}
                                                    @else
                                                        <span class="text-muted">{{ __('dashboard.groups.show.not_set') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($discount->valid_to)
                                                        <x-icon name="calendar" class="icon me-1 text-muted" />
                                                        {{ $discount->valid_to->format('Y-m-d H:i') }}
                                                    @else
                                                        <span class="text-muted">{{ __('dashboard.groups.show.not_set') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($isExpired)
                                                        <span class="badge bg-danger-lt text-danger">
                                                            <x-icon name="clock" class="icon icon-sm me-1" />
                                                            {{ __('dashboard.groups.show.expired') }}
                                                        </span>
                                                    @elseif($discount->is_active)
                                                        <span class="badge bg-success-lt text-success">
                                                            <x-icon name="circle-check" class="icon icon-sm me-1" />
                                                            {{ __('dashboard.groups.show.active') }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary-lt text-secondary">
                                                            <x-icon name="circle-x" class="icon icon-sm me-1" />
                                                            {{ __('dashboard.groups.show.inactive') }}
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        function showTab(tabId) {
            event.preventDefault();

            const tabs = document.querySelectorAll('.tab-pane');
            tabs.forEach(tab => {
                tab.classList.remove('active', 'show');
            });

            const navLinks = document.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.classList.remove('active');
            });

            const selectedTab = document.getElementById(tabId);
            if (selectedTab) {
                selectedTab.classList.add('active', 'show');
            }

            event.target.classList.add('active');
        }

        function toggleDropdown(dropdownId) {
            const dropdown = document.getElementById(dropdownId);

            const pageActionsDropdowns = document.querySelectorAll('.page-actions-dropdown .dropdown-menu');
            pageActionsDropdowns.forEach(d => {
                if (d.id !== dropdownId) {
                    d.style.display = 'none';
                }
            });

            if (dropdown.style.display === 'block') {
                dropdown.style.display = 'none';
            } else {
                dropdown.style.display = 'block';
            }

            event.stopPropagation();
        }

        document.addEventListener('click', function (event) {
            const isClickInsidePageActions = event.target.closest('.page-actions-dropdown');

            if (!isClickInsidePageActions) {
                const pageActionsDropdowns = document.querySelectorAll('.page-actions-dropdown .dropdown-menu');
                pageActionsDropdowns.forEach(dropdown => {
                    dropdown.style.display = 'none';
                });
            }
        });

        function confirmDelete(url) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: '{{ __("dashboard.groups.show.delete_confirm_title") ?? "Delete Group?" }}',
                    text: '{{ __("dashboard.groups.show.delete_confirm") ?? "Are you sure you want to delete this group? This action cannot be undone." }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: '{{ __("dashboard.groups.show.yes_delete") ?? "Yes, delete" }}',
                    cancelButtonText: '{{ __("dashboard.groups.show.cancel") ?? "Cancel" }}',
                    reverseButtons: true,
                }).then((result) => {
                    if (result.isConfirmed) {
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = url;

                        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = csrfToken;

                        const methodInput = document.createElement('input');
                        methodInput.type = 'hidden';
                        methodInput.name = '_method';
                        methodInput.value = 'DELETE';

                        form.appendChild(csrfInput);
                        form.appendChild(methodInput);
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            } else {
                if (confirm('{{ __("dashboard.groups.show.delete_confirm") }}')) {
                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = url;

                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = csrfToken;

                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';

                    form.appendChild(csrfInput);
                    form.appendChild(methodInput);
                    document.body.appendChild(form);
                    form.submit();
                }
            }
        }
    </script>
@endpush