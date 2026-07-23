{{-- resources/views/dashboard/groups/show.blade.php --}}
@extends('layouts.app')

@section('page-title', $group->code)
@section('page-pretitle', __('dashboard.groups.show.groups'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.groups.edit', $group->id) }}" class="btn btn-primary">
        <i class="ti ti-edit me-2"></i>{{ __('dashboard.groups.show.edit_group') }}
    </a>
    <div class="dropdown page-actions-dropdown">
        <button class="btn dropdown-toggle align-text-top"
            onclick="toggleDropdown('actions-dropdown')">{{ __('dashboard.groups.show.actions') }}</button>
        <div class="dropdown-menu" id="actions-dropdown">
            <a href="{{ route('dashboard.groups.members.index', $group->id) }}" class="dropdown-item">
                <i class="ti ti-users me-2"></i>{{ __('dashboard.groups.show.view_members') }}
            </a>
            <a href="{{ route('dashboard.groups.schedules', $group->id) }}" class="dropdown-item">
                <i class="ti ti-calendar me-2"></i>{{ __('dashboard.groups.show.view_schedules') }}
            </a>
            <div class="dropdown-divider"></div>
            <form action="{{ route('dashboard.groups.toggle-status', $group->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="dropdown-item">
                    <i class="ti ti-toggle-{{ $group->status == 'active' ? 'off' : 'on' }} me-2"></i>
                    {{ $group->status == 'active' ? __('dashboard.groups.show.deactivate') : __('dashboard.groups.show.activate') }}
                </button>
            </form>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item text-danger" href="#"
                onclick="confirmDelete('{{ route('dashboard.groups.destroy', $group->id) }}')">
                <i class="ti ti-trash me-2"></i>{{ __('dashboard.groups.show.delete_group') }}
            </a>
        </div>
    </div>
    <a href="{{ route('dashboard.groups.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.groups.show.back_to_groups') }}
    </a>
@endsection

@section('content')
    <div class="row row-deck row-cards">
        <!-- Group Header Card -->
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <!-- ════════════════════════════════════════════════════
                            Group Info (Left Side)
                        ════════════════════════════════════════════════════ -->
                        <div class="col-md-8 mb-3 mb-md-0">
                            <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start">
                                <div class="avatar avatar-xl mb-3 mb-md-0 me-md-4"
                                    style="background-image: url({{ asset('defaults/images/group-placeholder.jpeg') }})">
                                </div>

                                <div class="text-center text-md-start w-100 min-w-0">
                                    <h2 class="mb-1 text-break">{{ $group->code }}</h2>
                                    
                                    @if($group->getTranslation('description', app()->getLocale()))
                                        <p class="text-muted mb-2 text-break">
                                            {{ $group->getTranslation('description', app()->getLocale()) }}
                                        </p>
                                    @endif

                                    <div class="d-flex gap-2 justify-content-center justify-content-md-start flex-wrap">
                                        {{-- ✅ Group Status Badge - ألوان محسّنة --}}
                                        @php
                                            $statusColors = [
                                                'active' => 'bg-success-lt text-success',
                                                'planned' => 'bg-info-lt text-info',
                                                'completed' => 'bg-teal-lt text-teal',
                                                'cancelled' => 'bg-danger-lt text-danger',
                                                'postponed' => 'bg-warning-lt text-warning',
                                            ];
                                            $statusIcons = [
                                                'active' => 'circle-check',
                                                'planned' => 'calendar-event',
                                                'completed' => 'circle-check-filled',
                                                'cancelled' => 'circle-x',
                                                'postponed' => 'clock-pause',
                                            ];
                                        @endphp
                                        <span class="badge {{ $statusColors[$group->status] ?? 'bg-secondary-lt text-secondary' }}">
                                            <i class="ti ti-{{ $statusIcons[$group->status] ?? 'help-circle' }} me-1"></i>
                                            {{ $group->status_label }}
                                        </span>

                                        {{-- ✅ Delivery Mode Badge - ألوان محسّنة --}}
                                        @php
                                            $deliveryColors = [
                                                'online' => 'bg-primary-lt text-primary',
                                                'offline' => 'bg-orange-lt text-orange',
                                                'hybrid' => 'bg-purple-lt text-purple',
                                            ];
                                            $deliveryIcons = [
                                                'online' => 'world',
                                                'offline' => 'building',
                                                'hybrid' => 'device-laptop',
                                            ];
                                        @endphp
                                        <span class="badge {{ $deliveryColors[$group->delivery_mode] ?? 'bg-secondary-lt text-secondary' }}">
                                            <i class="ti ti-{{ $deliveryIcons[$group->delivery_mode] ?? 'help-circle' }} me-1"></i>
                                            {{ __('dashboard.groups.show.' . $group->delivery_mode) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ════════════════════════════════════════════════════
                            Actions Buttons (Right Side)
                        ════════════════════════════════════════════════════ -->
                        <div class="col-md-4">
                            <div class="d-flex flex-column gap-2 w-100">
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="{{ route('dashboard.groups.members.index', $group->id) }}" class="btn btn-primary flex-fill text-nowrap">
                                        <i class="ti ti-users me-1"></i>{{ __('dashboard.groups.show.manage_members') }}
                                    </a>
                                    <a href="{{ route('dashboard.groups.schedules', $group->id) }}" class="btn btn-outline-primary flex-fill text-nowrap">
                                        <i class="ti ti-calendar me-1"></i>{{ __('dashboard.groups.show.manage_schedules') }}
                                    </a>
                                </div>

                                <a href="{{ route('dashboard.groups.members.create', $group) }}" class="btn btn-outline-secondary w-100">
                                    <i class="ti ti-user-plus me-1"></i>{{ __('dashboard.groups.show.enroll_student') }}
                                </a>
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
                            <div class="avatar avatar-md bg-blue-lt">
                                <i class="ti ti-users"></i>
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
                            <div class="avatar avatar-md bg-green-lt">
                                <i class="ti ti-user-plus"></i>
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
                            <div class="avatar avatar-md bg-orange-lt">
                                <i class="ti ti-book"></i>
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
                            <div class="avatar avatar-md bg-purple-lt">
                                <i class="ti ti-user"></i>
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
                                <i class="ti ti-info-circle me-2"></i>{{ __('dashboard.groups.show.overview') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#members-tab" class="nav-link" onclick="showTab('members-tab')">
                                <i class="ti ti-users me-2"></i>{{ __('dashboard.groups.show.members') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#schedules-tab" class="nav-link" onclick="showTab('schedules-tab')">
                                <i class="ti ti-calendar me-2"></i>{{ __('dashboard.groups.show.schedules') }}
                            </a>
                        </li>
                        @if($group->getTranslation('notes', app()->getLocale()))
                            <li class="nav-item">
                                <a href="#notes-tab" class="nav-link" onclick="showTab('notes-tab')">
                                    <i class="ti ti-note me-2"></i>{{ __('dashboard.groups.show.notes') }}
                                </a>
                            </li>
                        @endif
                        @if($group->discounts->isNotEmpty())
                            <li class="nav-item">
                                <a href="#discounts-tab" class="nav-link" onclick="showTab('discounts-tab')">
                                    <i class="ti ti-discount-2 me-2"></i>{{ __('dashboard.groups.show.discounts') }}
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
                                                    <i class="ti ti-calendar-event text-muted ms-3"></i>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="card">
                                            <div class="card-body text-center">
                                                <i class="ti ti-calendar-off display-4 text-muted"></i>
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
                                <a href="{{ route('dashboard.groups.members.create', $group) }}" class="btn btn-primary btn-sm">
                                    <i class="ti ti-user-plus me-1"></i>{{ __('dashboard.groups.show.enroll_student') }}
                                </a>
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
                                                        <span class="avatar me-2"
                                                            style="background-image: url({{ asset('defaults/images/student-placeholder.jpeg') }})"></span>
                                                        <div>{{ $member->student->name ?? '-' }}</div>
                                                    </div>
                                                </td>
                                                <td>
                                                    {{-- ✅ Member Status Badge - ألوان محسّنة --}}
                                                    @php
                                                        $memberStatusColors = [
                                                            'active' => 'bg-success-lt text-success',
                                                            'inactive' => 'bg-secondary-lt text-secondary',
                                                            'suspended' => 'bg-warning-lt text-warning',
                                                            'graduated' => 'bg-info-lt text-info',
                                                        ];
                                                        $memberStatusIcons = [
                                                            'active' => 'circle-check',
                                                            'inactive' => 'circle-x',
                                                            'suspended' => 'pause',
                                                            'graduated' => 'award',
                                                        ];
                                                        $memberStatus = $member->status->value ?? 'active';
                                                    @endphp
                                                    <span class="badge {{ $memberStatusColors[$memberStatus] ?? 'bg-secondary-lt text-secondary' }}">
                                                        <i class="ti ti-{{ $memberStatusIcons[$memberStatus] ?? 'help-circle' }} me-1"></i>
                                                        {{ $member->status_label ?? ucfirst($memberStatus) }}
                                                    </span>
                                                </td>
                                                <td>{{ $member->joined_at->format('Y-m-d') ?? '-' }}</td>
                                                <td>
                                                    <div class="btn-list flex-nowrap">
                                                        <a href="{{ route('dashboard.group-members.show', $member->id) }}"
                                                            class="btn btn-sm btn-outline-primary"
                                                            title="{{ __('dashboard.groups.show.view_member_details') }}"
                                                            data-bs-toggle="tooltip" data-bs-placement="top">
                                                            <i class="ti ti-eye me-1"></i>
                                                            {{ __('dashboard.groups.show.view') }}
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4">
                                                    <i class="ti ti-users display-4 text-muted"></i>
                                                    <p class="mt-2 text-muted">{{ __('dashboard.groups.show.no_members') }}</p>
                                                    <a href="{{ route('dashboard.groups.members.create', $group) }}" class="btn btn-primary">
                                                        <i class="ti ti-user-plus me-2"></i>{{ __('dashboard.groups.show.enroll_first_student') }}
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @if($group->activeMembers()->count() > 5)
                                <div class="text-center mt-3">
                                    <a href="{{ route('dashboard.groups.members.index', $group->id) }}"
                                        class="btn btn-outline-primary">
                                        {{ __('dashboard.groups.show.view_all_members') }}
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Schedules Tab -->
                        <div class="tab-pane" id="schedules-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="m-0">{{ __('dashboard.groups.show.group_schedules') }}</h4>
                                <a href="{{ route('dashboard.groups.schedules', $group->id) }}"
                                    class="btn btn-primary btn-sm">
                                    <i class="ti ti-calendar-plus me-1"></i>{{ __('dashboard.groups.show.manage_schedules') }}
                                </a>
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
                                                            <i class="ti ti-building me-2 text-muted"></i>
                                                            <span>{{ __('dashboard.groups.show.room') }}: {{ $schedule->room }}</span>
                                                        </div>
                                                    @endif
                                                    @if($schedule->online_link)
                                                        <div class="d-flex align-items-center mb-2">
                                                            <i class="ti ti-world me-2 text-muted"></i>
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
                                    <i class="ti ti-calendar-off display-1 text-muted"></i>
                                    <p class="mt-2 text-muted">{{ __('dashboard.groups.show.no_schedules') }}</p>
                                    <a href="{{ route('dashboard.groups.schedules', $group->id) }}" class="btn btn-primary">
                                        <i class="ti ti-calendar-plus me-2"></i>{{ __('dashboard.groups.show.add_first_schedule') }}
                                    </a>
                                </div>
                            @endif
                        </div>

                        <!-- Notes Tab (only if notes exist) -->
                        @if($group->getTranslation('notes', app()->getLocale()))
                            <div class="tab-pane" id="notes-tab">
                                <h4 class="mb-3">{{ __('dashboard.groups.show.notes') }}</h4>
                                <div class="card">
                                    <div class="card-body">
                                        <p class="mb-0" style="white-space: pre-wrap;">
                                            {{ $group->getTranslation('notes', app()->getLocale()) }}</p>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <a href="{{ route('dashboard.groups.edit', $group->id) }}" class="btn btn-outline-primary">
                                        <i class="ti ti-edit me-2"></i>{{ __('dashboard.groups.show.edit_notes') }}
                                    </a>
                                </div>
                            </div>
                        @endif

                        <!-- Discounts Tab -->
                        @if($group->discounts->isNotEmpty())
                        <div class="tab-pane" id="discounts-tab">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="m-0">{{ __('dashboard.groups.show.group_discounts') }}</h4>
                                <a href="{{ route('dashboard.groups.edit', $group->id) }}" class="btn btn-primary btn-sm">
                                    <i class="ti ti-edit me-1"></i>{{ __('dashboard.groups.show.manage_discounts') }}
                                </a>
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
                                            @endphp
                                            <tr>
                                                <td>
                                                    {{-- ✅ Discount Type Badge - ألوان محسّنة --}}
                                                    @php
                                                        $discountTypeColors = [
                                                            'percentage' => 'bg-primary-lt text-primary',
                                                            'fixed' => 'bg-indigo-lt text-indigo',
                                                        ];
                                                        $discountTypeIcons = [
                                                            'percentage' => 'percent',
                                                            'fixed' => 'currency-dollar',
                                                        ];
                                                    @endphp
                                                    <span class="badge {{ $discountTypeColors[$discount->type->value] ?? 'bg-secondary-lt text-secondary' }}">
                                                        <i class="ti ti-{{ $discountTypeIcons[$discount->type->value] ?? 'help-circle' }} me-1"></i>
                                                        {{ $discount->type->value == 'percentage' ? __('dashboard.groups.show.percentage') : __('dashboard.groups.show.fixed') }}
                                                    </span>
                                                </td>
                                                <td class="fw-bold">
                                                    @if($discount->type == 'percentage')
                                                        {{ $discount->value }}%
                                                    @else
                                                        {{ number_format($discount->value, 2) }}
                                                    @endif
                                                </td>
                                                <td>{{ $discount->reason ?? '-' }}</td>
                                                <td>
                                                    @if($discount->valid_from)
                                                        <i class="ti ti-calendar me-1 text-muted"></i>
                                                        {{ $discount->valid_from->format('Y-m-d H:i') }}
                                                    @else
                                                        <span class="text-muted">{{ __('dashboard.groups.show.not_set') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($discount->valid_to)
                                                        <i class="ti ti-calendar me-1 text-muted"></i>
                                                        {{ $discount->valid_to->format('Y-m-d H:i') }}
                                                    @else
                                                        <span class="text-muted">{{ __('dashboard.groups.show.not_set') }}</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    {{-- ✅ Discount Status Badge - ألوان محسّنة --}}
                                                    @if($isExpired)
                                                        <span class="badge bg-danger-lt text-danger">
                                                            <i class="ti ti-clock-off me-1"></i>
                                                            {{ __('dashboard.groups.show.expired') }}
                                                        </span>
                                                    @elseif($discount->is_active)
                                                        <span class="badge bg-success-lt text-success">
                                                            <i class="ti ti-circle-check me-1"></i>
                                                            {{ __('dashboard.groups.show.active') }}
                                                        </span>
                                                    @else
                                                        <span class="badge bg-secondary-lt text-secondary">
                                                            <i class="ti ti-circle-off me-1"></i>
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
        // Tab functionality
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

        // Dropdown functionality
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

        // Delete confirmation with SweetAlert2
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
                // Fallback للـ confirm العادي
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