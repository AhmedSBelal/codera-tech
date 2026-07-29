<!-- resources/views/dashboard/groups/index.blade.php -->
@extends('layouts.app')

@push('css')
    <style>
        /* --- Custom Styles for a Better UX --- */
        .page-actions .btn-primary {
            background-color: #4f46e5;
            border-color: #4f46e5;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            transition: background-color 0.2s, border-color 0.2s;
        }

        .page-actions .btn-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
            color: white;
        }

        .page-actions .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            transition: background-color 0.2s, border-color 0.2s;
        }

        .page-actions .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #5a6268;
            color: white;
        }

        /* Advanced filters */
        .advanced-filters {
            background: var(--tblr-bg-surface-secondary, #f8fafc);
            border-bottom: 1px solid var(--tblr-border-color, #e6e8eb);
            padding: 1rem;
        }

        .advanced-filters .form-label {
            font-size: .75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: var(--tblr-muted);
            margin-bottom: .25rem;
        }

        .filter-section-title {
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--tblr-primary);
            margin-bottom: .5rem;
            display: flex;
            align-items: center;
            gap: .35rem;
        }

        .filter-section-title::before {
            content: '';
            display: inline-block;
            width: 3px;
            height: 12px;
            background: var(--tblr-primary);
            border-radius: 2px;
        }

        .range-inputs {
            display: flex;
            gap: .5rem;
            align-items: center;
        }

        .range-inputs .range-separator {
            color: var(--tblr-muted);
            font-size: .85rem;
            flex-shrink: 0;
        }

        /* ══════════════════════════════════════════════════════════
                               ACTIVE FILTERS BAR — Improved visibility
                            ══════════════════════════════════════════════════════════ */
        .active-filters {
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            align-items: center;
            padding: .75rem 1rem;
            background: var(--tblr-primary-lt, #e7f0fd);
            border-bottom: 1px solid var(--tblr-border-color, #e6e8eb);
        }

        .active-filters .filter-label {
            font-size: .8rem;
            font-weight: 700;
            color: var(--tblr-primary, #206bc4);
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .active-filter-badge {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .3rem .65rem;
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: .8rem;
            line-height: 1.4;
            color: #1f2937;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
            font-weight: 500;
        }

        .active-filter-badge strong {
            color: #111827;
            font-weight: 700;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .02em;
        }

        .active-filter-badge .filter-value {
            color: #1f2937;
            font-weight: 500;
        }

        .active-filter-badge a {
            color: #6b7280;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            transition: all .15s ease;
            margin-inline-start: .15rem;
        }

        .active-filter-badge a:hover {
            color: #ffffff;
            background: #dc2626;
        }

        .active-filter-badge a:hover svg {
            stroke-width: 2.5;
        }
    </style>
@endpush

@section('page-title', __('dashboard.groups.index.groups'))
@section('page-pretitle', __('dashboard.groups.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <div class="page-actions d-flex gap-2">
        @can(\App\Enums\Permission::CREATE_GROUPS->value)
            <a href="{{ route('dashboard.groups.create') }}" class="btn-primary">
                <x-icon name="plus" class="icon me-2" />
                {{ __('dashboard.groups.index.create_group') }}
            </a>
        @endcan
    </div>
@endsection

@section('content')

    @php

        $deliveryModeMap = [
            'online' => ['color' => 'bg-blue-lt', 'icon' => 'world'],
            'offline' => ['color' => 'bg-orange-lt', 'icon' => 'building'],
            'hybrid' => ['color' => 'bg-purple-lt', 'icon' => 'device-laptop'],
        ];

        /* ── Collect active filters for the "active filters" bar ────── */
        $activeFilters = [];
        if (request('status')) $activeFilters['status'] = __('dashboard.groups.index.status');
        if (request('delivery_mode')) $activeFilters['delivery_mode'] = __('dashboard.groups.index.delivery_mode');
        if (request('branch_id')) $activeFilters['branch_id'] = __('dashboard.groups.index.branch');
        if (request('instructor_id')) $activeFilters['instructor_id'] = __('dashboard.groups.index.instructor');
        if (request('course_id')) $activeFilters['course_id'] = __('dashboard.groups.index.course');
        if (request('members_from') || request('members_to')) $activeFilters['members'] = __('dashboard.groups.index.members');
        if (request('capacity_from') || request('capacity_to')) $activeFilters['capacity'] = __('dashboard.groups.index.capacity');
        if (request('start_date_from') || request('start_date_to')) $activeFilters['start_dates'] = __('dashboard.groups.index.start_date');
        if (request('end_date_from') || request('end_date_to')) $activeFilters['end_dates'] = __('dashboard.groups.index.end_date');

        $hasActiveFilters = count($activeFilters) > 0;
    @endphp

    <div class="row row-deck row-cards">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.groups.index.groups_list') }}</h3>
                </div>

                <!-- ════════════════════════════════════════════════════
                                     SEARCH + BASIC FILTERS (via x-table-filter)
                                ════════════════════════════════════════════════════ -->
                <x-table-filter :action="route('dashboard.groups.index')"
                    :search-placeholder="__('dashboard.groups.index.search_groups')">
                    <div class="col-md-3">
                        <label class="form-label">{{ __('dashboard.groups.index.status') }}</label>
                        <select name="status" class="form-select">
                            <option value="">{{ __('dashboard.groups.index.all_statuses') }}</option>
                            @foreach(['active' => __('dashboard.groups.index.active'), 'planned' => __('dashboard.groups.index.planned'), 'completed' => __('dashboard.groups.index.completed'), 'cancelled' => __('dashboard.groups.index.cancelled'), 'on-hold' => __('dashboard.groups.index.on_hold')] as $value => $label)
                                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">{{ __('dashboard.groups.index.delivery_mode') }}</label>
                        <select name="delivery_mode" class="form-select">
                            <option value="">{{ __('dashboard.groups.index.all_modes') }}</option>
                            <option value="online" @selected(request('delivery_mode') === 'online')>
                                {{ __('dashboard.groups.index.online') }}
                            </option>
                            <option value="offline" @selected(request('delivery_mode') === 'offline')>
                                {{ __('dashboard.groups.index.offline') }}
                            </option>
                            <option value="hybrid" @selected(request('delivery_mode') === 'hybrid')>
                                {{ __('dashboard.groups.index.hybrid') }}
                            </option>
                        </select>
                    </div>
                </x-table-filter>

                <!-- ════════════════════════════════════════════════════
                                     ADVANCED FILTERS
                                ════════════════════════════════════════════════════ -->
                <div class="advanced-filters">
                    <form action="{{ route('dashboard.groups.index') }}" method="GET" id="advanced-filters-form">

                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        @if(request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        @endif
                        @if(request('delivery_mode'))
                            <input type="hidden" name="delivery_mode" value="{{ request('delivery_mode') }}">
                        @endif

                        <div class="row g-3">

                            <!-- ── Branch / Instructor / Course ─────── -->
                            <div class="col-md-4">
                                <div class="filter-section-title">
                                    {{ __('dashboard.groups.index.filter_by_reference') }}
                                </div>
                                <div class="row g-2">
                                    <div class="col-12">
                                        <label class="form-label">{{ __('dashboard.groups.index.branch') }}</label>
                                        <!-- الفرع -->
                                        <select name="branch_id" class="form-select form-select-sm">
                                            <option value="">{{ __('dashboard.groups.index.all_branches') }}</option>
                                            @foreach($branches as $branch)
                                                <option value="{{ $branch->id }}" @selected(request('branch_id') == $branch->id)>
                                                    {{ $branch->name }} {{-- يعمل بسرعة فائقة الآن --}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12">
                                    <label class="form-label">{{ __('dashboard.groups.index.instructor') }}</label>
                                    <!-- المدرب -->
                                    <select name="instructor_id" class="form-select form-select-sm">
                                        <option value="">{{ __('dashboard.groups.index.all_instructors') }}</option>
                                        @foreach($instructors as $instructor)
                                            <option value="{{ $instructor->id }}" @selected(request('instructor_id') == $instructor->id)>
                                                {{ $instructor->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">{{ __('dashboard.groups.index.course') }}</label>
                                        <!-- الدورة -->
                                        <select name="course_id" class="form-select form-select-sm">
                                            <option value="">{{ __('dashboard.groups.index.all_courses') }}</option>
                                            @foreach($courses as $course)
                                                <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>
                                                    {{ $course->title }} {{-- يعمل بسرعة فائقة الآن --}}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <!-- ── Members Range ────────────────────── -->
                            <div class="col-md-4">
                                <div class="filter-section-title">
                                    {{ __('dashboard.groups.index.filter_by_capacity') }}
                                </div>
                                <div class="row g-2">
                                    <div class="col-12">
                                        <label class="form-label">{{ __('dashboard.groups.index.active_members') }}</label>
                                        <div class="range-inputs">
                                            <input type="number" name="members_from" class="form-control form-control-sm"
                                                value="{{ request('members_from') }}" min="0"
                                                placeholder="{{ __('dashboard.groups.index.from') }}">
                                            <span class="range-separator">
                                                @if(app()->getLocale() === 'ar') ← @else → @endif
                                            </span>
                                            <input type="number" name="members_to" class="form-control form-control-sm"
                                                value="{{ request('members_to') }}" min="0"
                                                placeholder="{{ __('dashboard.groups.index.to') }}">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">{{ __('dashboard.groups.index.capacity') }}</label>
                                        <div class="range-inputs">
                                            <input type="number" name="capacity_from" class="form-control form-control-sm"
                                                value="{{ request('capacity_from') }}" min="0"
                                                placeholder="{{ __('dashboard.groups.index.from') }}">
                                            <span class="range-separator">
                                                @if(app()->getLocale() === 'ar') ← @else → @endif
                                            </span>
                                            <input type="number" name="capacity_to" class="form-control form-control-sm"
                                                value="{{ request('capacity_to') }}" min="0"
                                                placeholder="{{ __('dashboard.groups.index.to') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ── Start Date Range ─────────────────── -->
                            <div class="col-md-4">
                                <div class="filter-section-title">
                                    {{ __('dashboard.groups.index.filter_by_date') }}
                                </div>
                                <div class="row g-2">
                                    <div class="col-12">
                                        <label class="form-label">{{ __('dashboard.groups.index.start_date') }}</label>
                                        <div class="range-inputs">
                                            <input type="date" name="start_date_from" class="form-control form-control-sm"
                                                value="{{ request('start_date_from') }}">
                                            <span class="range-separator">
                                                @if(app()->getLocale() === 'ar') ← @else → @endif
                                            </span>
                                            <input type="date" name="start_date_to" class="form-control form-control-sm"
                                                value="{{ request('start_date_to') }}">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">{{ __('dashboard.groups.index.end_date') }}</label>
                                        <div class="range-inputs">
                                            <input type="date" name="end_date_from" class="form-control form-control-sm"
                                                value="{{ request('end_date_from') }}">
                                            <span class="range-separator">
                                                @if(app()->getLocale() === 'ar') ← @else → @endif
                                            </span>
                                            <input type="date" name="end_date_to" class="form-control form-control-sm"
                                                value="{{ request('end_date_to') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ── Action Buttons ──────────────────── -->
                            <div class="col-12 d-flex justify-content-end gap-2 pt-2 border-top">
                                @if($hasActiveFilters || request('search'))
                                    <a href="{{ route('dashboard.groups.index') }}" class="btn btn-sm btn-ghost-secondary">
                                        <x-icon name="x" class="icon me-1" />
                                        {{ __('dashboard.groups.index.clear_filters') }}
                                    </a>
                                @endif
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <x-icon name="filter" class="icon me-1" />
                                    {{ __('dashboard.groups.index.apply_filters') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- ════════════════════════════════════════════════════
                                     ACTIVE FILTERS BAR
                                ════════════════════════════════════════════════════ -->
                @if($hasActiveFilters || request('search'))
                    <div class="active-filters">
                        <x-icon name="filter" class="icon icon-sm text-primary" />
                        <span class="filter-label">{{ __('dashboard.groups.index.active_filters') }}:</span>

                        @if(request('search'))
                            <span class="active-filter-badge">
                                <strong>{{ __('dashboard.groups.index.search') }}:</strong>
                                <span class="filter-value">{{ request('search') }}</span>
                                <a href="{{ request()->fullUrlWithoutQuery('search') }}"
                                    title="{{ __('dashboard.groups.index.remove') }}">
                                    <x-icon name="x" class="icon icon-xs" />
                                </a>
                            </span>
                        @endif

                        @if(request('status'))
                            <span class="active-filter-badge">
                                <strong>{{ __('dashboard.groups.index.status') }}:</strong>
                                <span class="filter-value">{{ __('dashboard.groups.index.' . request('status')) }}</span>
                                <a href="{{ request()->fullUrlWithoutQuery('status') }}"
                                    title="{{ __('dashboard.groups.index.remove') }}">
                                    <x-icon name="x" class="icon icon-xs" />
                                </a>
                            </span>
                        @endif

                        @if(request('delivery_mode'))
                            <span class="active-filter-badge">
                                <strong>{{ __('dashboard.groups.index.delivery_mode') }}:</strong>
                                <span class="filter-value">{{ __('dashboard.groups.index.' . request('delivery_mode')) }}</span>
                                <a href="{{ request()->fullUrlWithoutQuery('delivery_mode') }}"
                                    title="{{ __('dashboard.groups.index.remove') }}">
                                    <x-icon name="x" class="icon icon-xs" />
                                </a>
                            </span>
                        @endif

                        @if(request('branch_id'))
                            @php $branch = $branches->firstWhere('id', request('branch_id')); @endphp
                            @if($branch)
                                <span class="active-filter-badge">
                                    <strong>{{ __('dashboard.groups.index.branch') }}:</strong>
                                    <span class="filter-value">{{ $branch->name }}</span>
                                    <a href="{{ request()->fullUrlWithoutQuery('branch_id') }}"
                                        title="{{ __('dashboard.groups.index.remove') }}">
                                        <x-icon name="x" class="icon icon-xs" />
                                    </a>
                                </span>
                            @endif
                        @endif

                        @if(request('instructor_id'))
                            @php $instructor = $instructors->firstWhere('id', request('instructor_id')); @endphp
                            @if($instructor)
                                <span class="active-filter-badge">
                                    <strong>{{ __('dashboard.groups.index.instructor') }}:</strong>
                                    <span class="filter-value">{{ $instructor->name }}</span>
                                    <a href="{{ request()->fullUrlWithoutQuery('instructor_id') }}"
                                        title="{{ __('dashboard.groups.index.remove') }}">
                                        <x-icon name="x" class="icon icon-xs" />
                                    </a>
                                </span>
                            @endif
                        @endif
                        <!-- مثال للدورة -->
                        @if(request('course_id'))
                            @php $course = $courses->firstWhere('id', request('course_id')); @endphp
                            @if($course)
                                <span class="active-filter-badge">
                                    <strong>{{ __('dashboard.groups.index.course') }}:</strong>
                                    <span class="filter-value">{{ $course->title }}</span>
                                    <a href="{{ request()->fullUrlWithoutQuery('course_id') }}">
                                        <x-icon name="x" class="icon icon-xs" />
                                    </a>
                                </span>
                            @endif
                        @endif

                        @if(request('members_from') || request('members_to'))
                            <span class="active-filter-badge">
                                <strong>{{ __('dashboard.groups.index.members') }}:</strong>
                                <span class="filter-value">
                                    {{ request('members_from') ?: 0 }}
                                    <span class="range-separator">
                                        @if(app()->getLocale() === 'ar') ← @else → @endif
                                    </span>
                                    {{ request('members_to') ?: '∞' }}
                                </span>
                                <a href="{{ request()->fullUrlWithoutQuery(['members_from', 'members_to']) }}"
                                    title="{{ __('dashboard.groups.index.remove') }}">
                                    <x-icon name="x" class="icon icon-xs" />
                                </a>
                            </span>
                        @endif

                        @if(request('capacity_from') || request('capacity_to'))
                            <span class="active-filter-badge">
                                <strong>{{ __('dashboard.groups.index.capacity') }}:</strong>
                                <span class="filter-value">
                                    {{ request('capacity_from') ?: 0 }}
                                    <span class="range-separator">
                                        @if(app()->getLocale() === 'ar') ← @else → @endif
                                    </span>
                                    {{ request('capacity_to') ?: '∞' }}
                                </span>
                                <a href="{{ request()->fullUrlWithoutQuery(['capacity_from', 'capacity_to']) }}"
                                    title="{{ __('dashboard.groups.index.remove') }}">
                                    <x-icon name="x" class="icon icon-xs" />
                                </a>
                            </span>
                        @endif

                        @if(request('start_date_from') || request('start_date_to'))
                            <span class="active-filter-badge">
                                <strong>{{ __('dashboard.groups.index.start_date') }}:</strong>
                                <span class="filter-value">
                                    {{ request('start_date_from') ? \Carbon\Carbon::parse(request('start_date_from'))->format('M d, Y') : '...' }}
                                    <span class="range-separator">
                                        @if(app()->getLocale() === 'ar') ← @else → @endif
                                    </span>
                                    {{ request('start_date_to') ? \Carbon\Carbon::parse(request('start_date_to'))->format('M d, Y') : '...' }}
                                </span>
                                <a href="{{ request()->fullUrlWithoutQuery(['start_date_from', 'start_date_to']) }}"
                                    title="{{ __('dashboard.groups.index.remove') }}">
                                    <x-icon name="x" class="icon icon-xs" />
                                </a>
                            </span>
                        @endif

                        @if(request('end_date_from') || request('end_date_to'))
                            <span class="active-filter-badge">
                                <strong>{{ __('dashboard.groups.index.end_date') }}:</strong>
                                <span class="filter-value">
                                    {{ request('end_date_from') ? \Carbon\Carbon::parse(request('end_date_from'))->format('M d, Y') : '...' }}
                                    <span class="range-separator">
                                        @if(app()->getLocale() === 'ar') ← @else → @endif
                                    </span>
                                    {{ request('end_date_to') ? \Carbon\Carbon::parse(request('end_date_to'))->format('M d, Y') : '...' }}
                                </span>
                                <a href="{{ request()->fullUrlWithoutQuery(['end_date_from', 'end_date_to']) }}"
                                    title="{{ __('dashboard.groups.index.remove') }}">
                                    <x-icon name="x" class="icon icon-xs" />
                                </a>
                            </span>
                        @endif

                        <a href="{{ route('dashboard.groups.index') }}" class="btn btn-sm btn-ghost-danger ms-auto">
                            <x-icon name="x" class="icon icon-sm me-1" />
                            {{ __('dashboard.groups.index.clear_all') }}
                        </a>
                    </div>
                @endif

                <!-- ════════════════════════════════════════════════════
                                     DATA TABLE
                                ════════════════════════════════════════════════════ -->
                <x-data-table id="groups-table" :show-checkboxes="false" :has-rows="$groups->isNotEmpty()"
                    :empty-title="__('dashboard.groups.index.no_groups_found')" :empty-colspan="9">
                    <x-slot:header>
                        <th>{{ __('dashboard.groups.index.group_code') }}</th>
                        <th>{{ __('dashboard.groups.index.course') }}</th>
                        <th>{{ __('dashboard.groups.index.branch') }}</th>
                        <th>{{ __('dashboard.groups.index.instructor') }}</th>
                        <th>{{ __('dashboard.groups.index.delivery_mode') }}</th>
                        <th>{{ __('dashboard.groups.index.members') }}</th>
                        <th>{{ __('dashboard.groups.index.status') }}</th>
                        <th>{{ __('dashboard.groups.index.start_date') }}</th>
                        <th class="w-1">{{ __('dashboard.groups.index.actions') }}</th>
                    </x-slot:header>

                    <x-slot:emptyIcon>
                        <x-icon name="users" class="icon icon-4x text-muted" />
                    </x-slot:emptyIcon>

                    <x-slot:emptyAction>
                        @can(\App\Enums\Permission::CREATE_GROUPS->value)
                            <a href="{{ route('dashboard.groups.create') }}" class="btn btn-primary">
                                <x-icon name="plus" class="icon me-2" />
                                {{ __('dashboard.groups.index.create_first_group') }}
                            </a>
                        @endcan
                    </x-slot:emptyAction>

                    @foreach($groups as $group)
                        <tr>
                            <!-- Group Code + Name -->
                            <td>
                                <div class="d-flex py-1 align-items-center">
                                    <span class="avatar me-2 bg-primary-lt text-primary">
                                        <x-icon name="users" class="icon" />
                                    </span>
                                    <div class="flex-fill">
                                        @can(\App\Enums\Permission::VIEW_GROUPS->value)
                                            <a href="{{ route('dashboard.groups.show', $group->id) }}"
                                                class="text-reset text-decoration-none">
                                                <div class="font-weight-medium">{{ $group->code }}</div>
                                            </a>
                                        @else
                                            <div class="font-weight-medium">{{ $group->code }}</div>
                                        @endcan
                                        <div class="text-secondary small">{{ $group->name }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Course -->
                            <td>
                                <div class="text-secondary">{{ $group->course->title ?? '—' }}</div>
                            </td>

                            <!-- Branch -->
                            <td>
                                @if($group->branch)
                                    <span class="badge bg-azure-lt">{{ $group->branch->name }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            <!-- Instructor -->
                            <td>
                                @if($group->instructor)
                                    <div class="d-flex align-items-center">
                                        <span class="avatar avatar-sm me-2"
                                            style="background-image: url(https://ui-avatars.com/api/?name={{ urlencode($group->instructor->name) }}&background=random&color=fff)"></span>
                                        <div class="text-secondary">{{ $group->instructor->name }}</div>
                                    </div>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>

                            <!-- Delivery Mode -->
                            <td>
                                @php
                                    $deliveryMode = $group->delivery_mode instanceof \App\Enums\DeliveryMode 
                                        ? $group->delivery_mode 
                                        : \App\Enums\DeliveryMode::tryFrom($group->delivery_mode);
                                @endphp
                                @if($deliveryMode)
                                    <span class="badge badge-sm bg-{{ $deliveryMode->color() }}-lt text-{{ $deliveryMode->color() }}">
                                        <x-icon :name="$deliveryMode->icon()" class="icon icon-sm me-1" />
                                        {{ $deliveryMode->label() }}
                                    </span>
                                @else
                                    <span class="badge badge-sm bg-secondary-lt text-secondary">
                                        <x-icon name="help-circle" class="icon icon-sm me-1" />
                                        {{ __('dashboard.groups.index.unknown') }}
                                    </span>
                                @endif
                            </td>

                            <!-- Members -->
                            <td>
                                @php
                                    $activeCount = $group->active_members_count ?? $group->activeMembers()->count();
                                    $capacity = $group->capacity ?: 1;
                                    $percentage = min(100, ($activeCount / $capacity) * 100);
                                    $barColor = $percentage >= 90 ? 'bg-red' : ($percentage >= 70 ? 'bg-warning' : 'bg-primary');
                                @endphp
                                <div class="d-flex align-items-center gap-2">
                                    <div class="font-weight-medium" style="min-width: 45px;">
                                        <span class="text-body">{{ $activeCount }}</span>
                                        <span class="text-secondary">/ {{ $group->capacity }}</span>
                                    </div>
                                    <div class="progress progress-sm flex-fill" style="width: 60px;">
                                        <div class="progress-bar {{ $barColor }}" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                            </td>

                            <!-- Status -->
                            <td>
                                @php
                                    $status = $group->status instanceof \App\Enums\GroupStatus 
                                        ? $group->status 
                                        : \App\Enums\GroupStatus::tryFrom($group->status);
                                @endphp
                                @if($status)
                                    <span class="badge badge-sm bg-{{ $status->color() }}-lt text-{{ $status->color() }}">
                                        <x-icon name="{{ $status->icon() }}" class="icon icon-sm me-1" />
                                        {{ $status->label() }}
                                    </span>
                                @else
                                    <span class="badge badge-sm bg-secondary-lt text-secondary">
                                        <x-icon name="help-circle" class="icon icon-sm me-1" />
                                        {{ $group->status }}
                                    </span>
                                @endif
                            </td>

                            <!-- Dates -->
                            <td>
                                <div class="d-flex flex-column">
                                    <div class="text-secondary">
                                        <x-icon name="calendar-event" class="icon icon-sm me-1" />
                                        {{ $group->start_date->format('M d, Y') }}
                                    </div>
                                    @if($group->end_date)
                                        <div class="text-muted small">
                                            <span class="range-separator">
                                                @if(app()->getLocale() === 'ar') ← @else → @endif
                                            </span>
                                            {{ $group->end_date->format('M d, Y') }}
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <!-- Actions -->
                            <td>
                                @php
                                    $actions = [];

                                    // View action
                                    $actions[] = [
                                        'key' => 'view',
                                        'type' => 'link',
                                        'url' => route('dashboard.groups.show', $group->id),
                                        'class' => 'btn btn-sm btn-icon btn-ghost-secondary',
                                        'title' => __('dashboard.groups.index.view'),
                                        'icon' => 'eye',
                                        'permission' => \App\Enums\Permission::VIEW_GROUPS->value,
                                    ];

                                    // Edit action
                                    $actions[] = [
                                        'key' => 'edit',
                                        'type' => 'link',
                                        'url' => route('dashboard.groups.edit', $group->id),
                                        'class' => 'btn btn-sm btn-icon btn-ghost-primary',
                                        'title' => __('dashboard.groups.index.edit'),
                                        'icon' => 'edit',
                                        'permission' => \App\Enums\Permission::EDIT_GROUPS->value,
                                    ];

                                    // Members action
                                    $actions[] = [
                                        'key' => 'members',
                                        'type' => 'link',
                                        'url' => route('dashboard.groups.members.index', $group->id),
                                        'class' => 'btn btn-sm btn-icon btn-ghost-secondary',
                                        'title' => __('dashboard.groups.index.manage_members'),
                                        'icon' => 'users',
                                        'permission' => \App\Enums\Permission::VIEW_GROUPS->value,
                                    ];

                                    // Schedules action
                                    $actions[] = [
                                        'key' => 'schedules',
                                        'type' => 'link',
                                        'url' => route('dashboard.groups.schedules', $group->id),
                                        'class' => 'btn btn-sm btn-icon btn-ghost-secondary',
                                        'title' => __('dashboard.groups.index.manage_schedules'),
                                        'icon' => 'calendar-check',
                                        'permission' => \App\Enums\Permission::VIEW_GROUPS->value,
                                    ];

                                    // Toggle status action
                                    $actions[] = [
                                        'key' => 'toggle',
                                        'type' => 'form',
                                        'url' => route('dashboard.groups.toggle-status', $group->id),
                                        'method' => 'POST',
                                        'class' => 'toggle-status-form btn btn-sm btn-icon btn-ghost-' . ($group->status === 'active' ? 'warning' : 'success'),
                                        'title' => $group->status === 'active' ? __('dashboard.groups.index.deactivate') : __('dashboard.groups.index.activate'),
                                        'icon' => $group->status === 'active' ? 'toggle-off' : 'toggle-on',
                                        'data-group-name' => $group->code,
                                        'data-current-status' => $group->status,
                                        'permission' => \App\Enums\Permission::TOGGLE_GROUP_STATUS->value,
                                    ];

                                    // Delete action
                                    $actions[] = [
                                        'key' => 'delete',
                                        'type' => 'form',
                                        'url' => route('dashboard.groups.destroy', $group->id),
                                        'method' => 'DELETE',
                                        'class' => 'btn btn-sm btn-icon btn-ghost-danger delete-btn',
                                        'title' => __('dashboard.groups.index.delete'),
                                        'icon' => 'trash',
                                        'permission' => \App\Enums\Permission::DELETE_GROUPS->value,
                                    ];

                                    // ✅ فلتر حسب الصلاحيات
                                    $actions = array_filter($actions, function ($action) {
                                        return auth()->user()->can($action['permission']);
                                    });
                                    $actions = array_values($actions);

                                    $threshold = 3;
                                    $total = count($actions);
                                    $useDropdown = $total > $threshold;

                                    if ($useDropdown) {
                                        $inlineActions = array_slice($actions, 0, 2);
                                        $dropdownActions = array_slice($actions, 2);
                                    } else {
                                        $inlineActions = $actions;
                                        $dropdownActions = [];
                                    }
                                @endphp

                                <div class="btn-list flex-nowrap">

                                    @if(count($actions) === 0)
                                        <span class="text-muted">—</span>
                                    @endif

                                    @foreach($inlineActions as $action)
                                        @if($action['type'] === 'link')
                                            <a href="{{ $action['url'] }}"
                                            class="{{ $action['class'] }}"
                                            title="{{ $action['title'] }}"
                                            aria-label="{{ $action['title'] }} {{ $group->code }}">
                                                <x-icon :name="$action['icon']" class="icon" />
                                            </a>
                                        @elseif($action['type'] === 'form')
                                            <form action="{{ $action['url'] }}" method="POST" class="d-inline {{ $action['class'] }}"
                                                @if(isset($action['data-group-name']))
                                                data-group-name="{{ $action['data-group-name'] }}"
                                                @endif
                                                @if(isset($action['data-current-status']))
                                                data-current-status="{{ $action['data-current-status'] }}"
                                                @endif>
                                                @csrf
                                                @if($action['method'] !== 'POST')
                                                    @method($action['method'])
                                                @endif
                                                <button type="submit"
                                                        class="{{ $action['class'] }}"
                                                        title="{{ $action['title'] }}"
                                                        aria-label="{{ $action['title'] }} {{ $group->code }}">
                                                    <x-icon :name="$action['icon']" class="icon" />
                                                </button>
                                            </form>
                                        @endif
                                    @endforeach

                                    @if($useDropdown)
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                                data-bs-toggle="dropdown" aria-expanded="false"
                                                title="{{ __('dashboard.groups.index.more_actions') }}">
                                                <x-icon name="dots-vertical" class="icon" />
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                @foreach($dropdownActions as $action)
                                                    @if($action['key'] === 'members')
                                                        <a class="dropdown-item" href="{{ $action['url'] }}">
                                                            <x-icon :name="$action['icon']" class="icon me-2" />
                                                            {{ __('dashboard.groups.index.manage_members') }}
                                                        </a>
                                                    @elseif($action['key'] === 'schedules')
                                                        <a class="dropdown-item" href="{{ $action['url'] }}">
                                                            <x-icon :name="$action['icon']" class="icon me-2" />
                                                            {{ __('dashboard.groups.index.manage_schedules') }}
                                                        </a>
                                                    @elseif($action['key'] === 'toggle')
                                                        <form action="{{ $action['url'] }}" method="POST" class="toggle-status-form d-block"
                                                            data-group-name="{{ $group->code }}" data-current-status="{{ $group->status }}">
                                                            @csrf
                                                            <button type="submit"
                                                                class="dropdown-item text-{{ $group->status === 'active' ? 'warning' : 'success' }}">
                                                                <x-icon :name="$action['icon']" class="icon me-2" />
                                                                {{ $group->status === 'active' ? __('dashboard.groups.index.deactivate') : __('dashboard.groups.index.activate') }}
                                                            </button>
                                                        </form>
                                                    @elseif($action['key'] === 'delete')
                                                        <div class="dropdown-divider"></div>
                                                        <form action="{{ $action['url'] }}" method="POST" class="delete-form d-block">
                                                            @csrf
                                                            @method($action['method'])
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <x-icon :name="$action['icon']" class="icon me-2" />
                                                                {{ __('dashboard.groups.index.delete') }}
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-data-table>

                <x-pagination :paginator="$groups" />
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    Swal.fire({
                        title: '{{ __("dashboard.groups.index.delete_confirm_title") }}',
                        text: '{{ __("dashboard.groups.index.delete_confirm") }}',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '{{ __("dashboard.groups.index.yes_delete") }}',
                        cancelButtonText: '{{ __("dashboard.groups.index.cancel") }}',
                        reverseButtons: true,
                    }).then((result) => {
                        if (result.isConfirmed) form.submit();
                    });
                });
            });

            document.querySelectorAll('.toggle-status-form').forEach(form => {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const groupName = form.dataset.groupName;
                    const currentStatus = form.dataset.currentStatus;
                    const newStatus = currentStatus === 'active' ? '{{ __("dashboard.groups.index.inactive") }}' : '{{ __("dashboard.groups.index.active") }}';

                    Swal.fire({
                        title: '{{ __("dashboard.groups.index.toggle_confirm_title") }}',
                        html: '{{ __("dashboard.groups.index.toggle_confirm") }}'.replace(':name', groupName).replace(':status', newStatus),
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: currentStatus === 'active' ? '#fd7e14' : '#2fb344',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '{{ __("dashboard.groups.index.yes_toggle") }}',
                        cancelButtonText: '{{ __("dashboard.groups.index.cancel") }}',
                        reverseButtons: true,
                    }).then((result) => {
                        if (result.isConfirmed) form.submit();
                    });
                });
            });

        });
    </script>
@endpush