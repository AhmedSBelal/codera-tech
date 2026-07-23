{{-- resources/views/dashboard/groups/index.blade.php --}}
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
            /* ✅ Dark gray — clearly visible */
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
            font-weight: 500;
        }

        .active-filter-badge strong {
            color: #111827;
            /* ✅ Near-black for the label */
            font-weight: 700;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .02em;
        }

        .active-filter-badge .filter-value {
            color: #1f2937;
            /* ✅ Dark gray for the value */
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
        {{-- <a href="{{ route('dashboard.groups.trashed') }}" class="btn-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M4 7l16 0" />
                <path d="M10 11l0 6" />
                <path d="M14 11l0 6" />
                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
            </svg>
            {{ __('dashboard.groups.index.trashed_groups') }}
        </a> --}}
        <a href="{{ route('dashboard.groups.create') }}" class="btn-primary">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M12 5l0 14" />
                <path d="M5 12l14 0" />
            </svg>
            {{ __('dashboard.groups.index.create_group') }}
        </a>
    </div>
@endsection

@section('content')

    <!-- ═══════════════════════════════════════════════════════════════════════
            Status → Badge color map (Tabler "soft" palette)
            ═══════════════════════════════════════════════════════════════════════ -->
    @php
        $statusColorMap = [
            'active' => 'bg-green-lt',
            'planned' => 'bg-blue-lt',
            'completed' => 'bg-teal-lt',
            'cancelled' => 'bg-red-lt',
            'on-hold' => 'bg-orange-lt',
        ];

        $deliveryModeMap = [
            'online' => ['color' => 'bg-blue-lt', 'icon' => 'M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0 M3.6 9h16.8 M3.6 15h16.8 M12 3a9 9 0 0 0 0 18 M12 3a9 9 0 0 1 0 18'],
            'offline' => ['color' => 'bg-orange-lt', 'icon' => 'M3 21l18 0 M4 21v-11 M20 21v-11 M12 21v-11 M4 10l8 -6l8 6 M5.5 10l6.5 -5l6.5 5'],
            'hybrid' => ['color' => 'bg-purple-lt', 'icon' => 'M12 9m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0 M3.6 9h16.8 M3.6 9a16 16 0 0 1 2.7 6 M12 9a16 16 0 0 1 0 12 M12 9a16 16 0 0 0 0 12 M20.4 9a16 16 0 0 0 -2.7 6'],
        ];

        /* ── Collect active filters for the "active filters" bar ────── */
        $activeFilters = [];
        if (request('status'))
            $activeFilters['status'] = __('dashboard.groups.index.status');
        if (request('delivery_mode'))
            $activeFilters['delivery_mode'] = __('dashboard.groups.index.delivery_mode');
        if (request('branch_id'))
            $activeFilters['branch_id'] = __('dashboard.groups.index.branch');
        if (request('instructor_id'))
            $activeFilters['instructor_id'] = __('dashboard.groups.index.instructor');
        if (request('course_id'))
            $activeFilters['course_id'] = __('dashboard.groups.index.course');
        if (request('members_from') || request('members_to'))
            $activeFilters['members'] = __('dashboard.groups.index.members');

        // ✅ أضف ده
        if (request('capacity_from') || request('capacity_to'))
            $activeFilters['capacity'] = __('dashboard.groups.index.capacity');

        if (request('start_date_from') || request('start_date_to'))
            $activeFilters['start_dates'] = __('dashboard.groups.index.start_date');

        // ✅ أضف ده
        if (request('end_date_from') || request('end_date_to'))
            $activeFilters['end_dates'] = __('dashboard.groups.index.end_date');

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

                        {{-- Preserve search/status/delivery_mode from the main filter --}}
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
                                        <select name="branch_id" class="form-select form-select-sm">
                                            <option value="">{{ __('dashboard.groups.index.all_branches') }}</option>
                                            @foreach($branches as $branch)
                                                <option value="{{ $branch->id }}" @selected(request('branch_id') == $branch->id)>
                                                    {{ $branch->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">{{ __('dashboard.groups.index.instructor') }}</label>
                                        <select name="instructor_id" class="form-select form-select-sm">
                                            <option value="">{{ __('dashboard.groups.index.all_instructors') }}</option>
                                            @foreach($instructors as $instructor)
                                                <option value="{{ $instructor->id }}"
                                                    @selected(request('instructor_id') == $instructor->id)>{{ $instructor->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">{{ __('dashboard.groups.index.course') }}</label>
                                        <select name="course_id" class="form-select form-select-sm">
                                            <option value="">{{ __('dashboard.groups.index.all_courses') }}</option>
                                            @foreach($courses as $course)
                                                <option value="{{ $course->id }}" @selected(request('course_id') == $course->id)>
                                                    {{ $course->getTranslation('title', app()->getLocale()) }}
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
                                                @if(app()->getLocale() === 'ar')
                                                    ←
                                                @else
                                                    →
                                                @endif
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
                                                @if(app()->getLocale() === 'ar')
                                                    ←
                                                @else
                                                    →
                                                @endif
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
                                                @if(app()->getLocale() === 'ar')
                                                    ←
                                                @else
                                                    →
                                                @endif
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
                                                @if(app()->getLocale() === 'ar')
                                                    ←
                                                @else
                                                    →
                                                @endif
                                            </span>
                                            <input type="date" name="end_date_to" class="form-control form-control-sm"
                                                value="{{ request('end_date_to') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- ── Action Buttons ───────────────────── -->
                            <div class="col-12 d-flex justify-content-end gap-2 pt-2 border-top">
                                @if($hasActiveFilters || request('search'))
                                    <a href="{{ route('dashboard.groups.index') }}" class="btn btn-sm btn-ghost-secondary">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M18 6l-12 12" />
                                            <path d="M6 6l12 12" />
                                        </svg>
                                        {{ __('dashboard.groups.index.clear_filters') }}
                                    </a>
                                @endif
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M5 5m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                        <path d="M17 5m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                        <path d="M5 7l0 12l7 -3" />
                                        <path d="M17 7l0 12l-7 -3" />
                                    </svg>
                                    {{ __('dashboard.groups.index.apply_filters') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- ════════════════════════════════════════════════════
                                     ACTIVE FILTERS BAR — Improved visibility
                                ════════════════════════════════════════════════════ -->
                @if($hasActiveFilters || request('search'))
                    <div class="active-filters">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-primary" width="24" height="24"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M5 5l7 7l-2 2l-7 -7l2 -2z" />
                            <path d="M13 13l7 7" />
                            <path d="M4 12l4 4" />
                            <path d="M12 4l4 4" />
                        </svg>
                        <span class="filter-label">{{ __('dashboard.groups.index.active_filters') }}:</span>

                        {{-- Search --}}
                        @if(request('search'))
                            <span class="active-filter-badge">
                                <strong>{{ __('dashboard.groups.index.search') }}:</strong>
                                <span class="filter-value">{{ request('search') }}</span>
                                <a href="{{ request()->fullUrlWithoutQuery('search') }}"
                                    title="{{ __('dashboard.groups.index.remove') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-xs" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M18 6l-12 12" />
                                        <path d="M6 6l12 12" />
                                    </svg>
                                </a>
                            </span>
                        @endif

                        {{-- Status --}}
                        @if(request('status'))
                            <span class="active-filter-badge">
                                <strong>{{ __('dashboard.groups.index.status') }}:</strong>
                                <span class="filter-value">{{ __('dashboard.groups.index.' . request('status')) }}</span>
                                <a href="{{ request()->fullUrlWithoutQuery('status') }}"
                                    title="{{ __('dashboard.groups.index.remove') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-xs" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M18 6l-12 12" />
                                        <path d="M6 6l12 12" />
                                    </svg>
                                </a>
                            </span>
                        @endif

                        {{-- Delivery Mode --}}
                        @if(request('delivery_mode'))
                            <span class="active-filter-badge">
                                <strong>{{ __('dashboard.groups.index.delivery_mode') }}:</strong>
                                <span class="filter-value">{{ __('dashboard.groups.index.' . request('delivery_mode')) }}</span>
                                <a href="{{ request()->fullUrlWithoutQuery('delivery_mode') }}"
                                    title="{{ __('dashboard.groups.index.remove') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-xs" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M18 6l-12 12" />
                                        <path d="M6 6l12 12" />
                                    </svg>
                                </a>
                            </span>
                        @endif

                        {{-- Branch --}}
                        @if(request('branch_id'))
                            @php $branch = $branches->firstWhere('id', request('branch_id')); @endphp
                            @if($branch)
                                <span class="active-filter-badge">
                                    <strong>{{ __('dashboard.groups.index.branch') }}:</strong>
                                    <span class="filter-value">{{ $branch->name }}</span>
                                    <a href="{{ request()->fullUrlWithoutQuery('branch_id') }}"
                                        title="{{ __('dashboard.groups.index.remove') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-xs" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M18 6l-12 12" />
                                            <path d="M6 6l12 12" />
                                        </svg>
                                    </a>
                                </span>
                            @endif
                        @endif

                        {{-- Instructor --}}
                        @if(request('instructor_id'))
                            @php $instructor = $instructors->firstWhere('id', request('instructor_id')); @endphp
                            @if($instructor)
                                <span class="active-filter-badge">
                                    <strong>{{ __('dashboard.groups.index.instructor') }}:</strong>
                                    <span class="filter-value">{{ $instructor->name }}</span>
                                    <a href="{{ request()->fullUrlWithoutQuery('instructor_id') }}"
                                        title="{{ __('dashboard.groups.index.remove') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-xs" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M18 6l-12 12" />
                                            <path d="M6 6l12 12" />
                                        </svg>
                                    </a>
                                </span>
                            @endif
                        @endif

                        {{-- Course --}}
                        @if(request('course_id'))
                            @php $course = $courses->firstWhere('id', request('course_id')); @endphp
                            @if($course)
                                <span class="active-filter-badge">
                                    <strong>{{ __('dashboard.groups.index.course') }}:</strong>
                                    <span class="filter-value">{{ $course->getTranslation('title', app()->getLocale()) }}</span>
                                    <a href="{{ request()->fullUrlWithoutQuery('course_id') }}"
                                        title="{{ __('dashboard.groups.index.remove') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-xs" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M18 6l-12 12" />
                                            <path d="M6 6l12 12" />
                                        </svg>
                                    </a>
                                </span>
                            @endif
                        @endif

                        {{-- Members Range --}}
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
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-xs" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M18 6l-12 12" />
                                        <path d="M6 6l12 12" />
                                    </svg>
                                </a>
                            </span>
                        @endif

                        {{-- ✅ Capacity Range --}}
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
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-xs" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M18 6l-12 12" />
                                        <path d="M6 6l12 12" />
                                    </svg>
                                </a>
                            </span>
                        @endif

                        {{-- Start Date Range --}}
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
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-xs" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M18 6l-12 12" />
                                        <path d="M6 6l12 12" />
                                    </svg>
                                </a>
                            </span>
                        @endif

                        {{-- ✅ End Date Range --}}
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
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-xs" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M18 6l-12 12" />
                                        <path d="M6 6l12 12" />
                                    </svg>
                                </a>
                            </span>
                        @endif

                        <a href="{{ route('dashboard.groups.index') }}" class="btn btn-sm btn-ghost-danger ms-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M18 6l-12 12" />
                                <path d="M6 6l12 12" />
                            </svg>
                            {{ __('dashboard.groups.index.clear_all') }}
                        </a>
                    </div>
                @endif

                <!-- ════════════════════════════════════════════════════
                                     DATA TABLE
                                ════════════════════════════════════════════════════ -->
                <x-data-table id="groups-table" :show-checkboxes="false" :has-rows="$groups->isNotEmpty()"
                    :empty-title="__('dashboard.groups.index.no_groups_found')" :empty-colspan="9">
                    <!-- ── Header ──────────────────────────────────── -->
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

                    <!-- ── Empty-state icon ────────────────────────── -->
                    <x-slot:emptyIcon>
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-4x text-muted" width="128" height="128"
                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M3 21v-4a4 4 0 0 1 4 -4h5a4 4 0 0 1 4 4v4" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            <path d="M12 3a4 4 0 1 0 0 8a4 4 0 0 0 0 -8z" />
                            <path d="M21 21v-4a4 4 0 0 0 -3 -3.85" />
                        </svg>
                    </x-slot:emptyIcon>

                    <!-- ── Empty-state action ──────────────────────── -->
                    <x-slot:emptyAction>
                        <a href="{{ route('dashboard.groups.create') }}" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M12 5l0 14" />
                                <path d="M5 12l14 0" />
                            </svg>
                            {{ __('dashboard.groups.index.create_first_group') }}
                        </a>
                    </x-slot:emptyAction>

                    <!-- ── Rows ────────────────────────────────────── -->
                    @foreach($groups as $group)
                        <tr>
                            <!-- Group Code + Name -->
                            <td>
                                <div class="d-flex py-1 align-items-center">
                                    <span class="avatar me-2 bg-primary-lt text-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M3 21v-4a4 4 0 0 1 4 -4h5a4 4 0 0 1 4 4v4" />
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                            <path d="M12 3a4 4 0 1 0 0 8a4 4 0 0 0 0 -8z" />
                                        </svg>
                                    </span>
                                    <div class="flex-fill">
                                        <a href="{{ route('dashboard.groups.show', $group->id) }}"
                                            class="text-reset text-decoration-none">
                                            <div class="font-weight-medium">{{ $group->code }}</div>
                                        </a>
                                        <div class="text-secondary small">{{ $group->name }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Course -->
                            <td>
                                <div class="text-secondary">{{ $group->course->getTranslation('title', app()->getLocale()) }}
                                </div>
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
                                    $mode = $deliveryModeMap[$group->delivery_mode] ?? ['color' => 'bg-secondary-lt', 'icon' => 'M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0'];
                                @endphp
                                <span class="badge badge-sm {{ $mode['color'] }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="{{ $mode['icon'] }}" />
                                    </svg>
                                    {{ $group->delivery_mode }}
                                </span>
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
                                <span class="badge badge-sm {{ $statusColorMap[$group->status] ?? 'bg-secondary-lt' }}">
                                    @if($group->status === 'active')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M5 12l5 5l10 -10" />
                                        </svg>
                                    @elseif($group->status === 'completed')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M5 12l5 5l10 -10" />
                                        </svg>
                                    @elseif($group->status === 'cancelled')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M18 6l-12 12" />
                                            <path d="M6 6l12 12" />
                                        </svg>
                                    @elseif($group->status === 'planned')
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                            <path d="M16 3l0 4" />
                                            <path d="M8 3l0 4" />
                                            <path d="M4 11l16 0" />
                                        </svg>
                                    @endif
                                    {{ $group->status }}
                                </span>
                            </td>

                            <!-- Dates -->
                            <td>
                                <div class="d-flex flex-column">
                                    <div class="text-secondary">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24"
                                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                            <path d="M16 3l0 4" />
                                            <path d="M8 3l0 4" />
                                            <path d="M4 11l16 0" />
                                        </svg>
                                        {{ $group->start_date->format('M d, Y') }}
                                    </div>
                                    @if($group->end_date)
                                        <div class="text-muted small">
                                            <span class="range-separator">
                                                @if(app()->getLocale() === 'ar')
                                                    ←
                                                @else
                                                    →
                                                @endif
                                            </span>
                                            {{ $group->end_date->format('M d, Y') }}
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <!-- Actions (smart inline / dropdown based on count) -->
                            <td>
                                @php
                                    $actions = [];

                                    $actions[] = [
                                        'key' => 'view',
                                        'html' => 
                                        '<a href="' . e(route('dashboard.groups.show', $group->id)) . '"
                                            class="btn btn-sm btn-icon btn-primary"
                                            title="' . e(__('dashboard.groups.index.view')) . '">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                                            </svg>
                                        </a>',
                                    ];

                                    $actions[] = [
                                        'key' => 'edit',
                                        'html' => 
                                        '<a href="' . e(route('dashboard.groups.edit', $group->id)) . '"
                                           class="btn btn-sm btn-icon btn-outline-primary"
                                           title="' . e(__('dashboard.groups.index.edit')) . '">
                                           <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                               <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                               <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                                               <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                                               <path d="M16 5l3 3"/>
                                           </svg>
                                        </a>',
                                    ];

                                    $actions[] = [
                                        'key' => 'members',
                                        'html' => 
                                        '<a href="' . e(route('dashboard.groups.members.index', $group->id)) . '"
                                            class="btn btn-sm btn-icon btn-outline-success"
                                            title="' . e(__('dashboard.groups.index.manage_members')) . '">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0"/>
                                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
                                            </svg>
                                        </a>',
                                    ];

                                    $actions[] = [
                                        'key' => 'schedules',
                                        'html' => 
                                        '<a href="' . e(route('dashboard.groups.schedules', $group->id)) . '"
                                           class="btn btn-sm btn-icon btn-outline-info"
                                           title="' . e(__('dashboard.groups.index.manage_schedules')) . '">
                                           <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                               <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                               <path d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z"/>
                                               <path d="M16 3l0 4"/><path d="M8 3l0 4"/>
                                               <path d="M4 11l16 0"/>
                                               <path d="M11.5 15l1.5 1.5l3 -3"/>
                                           </svg>
                                        </a>',
                                    ];

                                    $actions[] = [
                                        'key' => 'toggle',
                                        'html' => '<form action="' . e(route('dashboard.groups.toggle-status', $group->id)) . '" method="POST" class="toggle-status-form d-inline" data-group-name="' . e($group->code) . '" data-current-status="' . e($group->status) . '">
                                           ' . csrf_field() . '
                                           <button type="submit"
                                                   class="btn btn-sm btn-icon btn-outline-' . ($group->status === 'active' ? 'warning' : 'success') . '"
                                                   title="' . e($group->status === 'active' ? __('dashboard.groups.index.deactivate') : __('dashboard.groups.index.activate')) . '">
                                               <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                   <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                   ' . ($group->status === 'active'
                                            ? '<path d="M18 6l-12 12"/><path d="M6 6l12 12"/>'
                                            : '<path d="M5 12l5 5l10 -10"/>') . '
                                                                                                                                                                                                                   </svg>
                                                                                                                                                                                                               </button>
                                                                                                                                                                                                           </form>',
                                    ];

                                    $actions[] = [
                                        'key' => 'delete',
                                        'html' => '<form action="' . e(route('dashboard.groups.destroy', $group->id)) . '" method="POST" class="delete-form d-inline">
                                               ' . csrf_field() . method_field('DELETE') . '
                                               <button type="submit"
                                                       class="btn btn-sm btn-icon btn-outline-danger"
                                                       title="' . e(__('dashboard.groups.index.delete')) . '">
                                                   <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                       <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                       <path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/>
                                                       <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                                       <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                                   </svg>
                                               </button>
                                           </form>',
                                    ];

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
                                    @foreach($inlineActions as $action)
                                        {!! $action['html'] !!}
                                    @endforeach

                                    @if($useDropdown)
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                                data-bs-toggle="dropdown" aria-expanded="false"
                                                title="{{ __('dashboard.groups.index.more_actions') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                                    <path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                                    <path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                                                </svg>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                @foreach($dropdownActions as $action)
                                                    @if($action['key'] === 'members')
                                                        <a class="dropdown-item"
                                                            href="{{ route('dashboard.groups.members.index', $group->id) }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                                            </svg>
                                                            {{ __('dashboard.groups.index.manage_members') }}
                                                        </a>
                                                    @elseif($action['key'] === 'schedules')
                                                        <a class="dropdown-item"
                                                            href="{{ route('dashboard.groups.schedules', $group->id) }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24"
                                                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path
                                                                    d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                                                <path d="M16 3l0 4" />
                                                                <path d="M8 3l0 4" />
                                                                <path d="M4 11l16 0" />
                                                                <path d="M11.5 15l1.5 1.5l3 -3" />
                                                            </svg>
                                                            {{ __('dashboard.groups.index.manage_schedules') }}
                                                        </a>
                                                    @elseif($action['key'] === 'toggle')
                                                        <form action="{{ route('dashboard.groups.toggle-status', $group->id) }}"
                                                            method="POST" class="toggle-status-form d-block"
                                                            data-group-name="{{ $group->code }}" data-current-status="{{ $group->status }}">
                                                            @csrf
                                                            <button type="submit"
                                                                class="dropdown-item text-{{ $group->status === 'active' ? 'warning' : 'success' }}">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                    @if($group->status === 'active')
                                                                        <path d="M18 6l-12 12" />
                                                                        <path d="M6 6l12 12" />
                                                                    @else
                                                                        <path d="M5 12l5 5l10 -10" />
                                                                    @endif
                                                                </svg>
                                                                {{ $group->status === 'active' ? __('dashboard.groups.index.deactivate') : __('dashboard.groups.index.activate') }}
                                                            </button>
                                                        </form>
                                                    @elseif($action['key'] === 'delete')
                                                        <div class="dropdown-divider"></div>
                                                        <form action="{{ route('dashboard.groups.destroy', $group->id) }}" method="POST"
                                                            class="delete-form d-block">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24"
                                                                    height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                    <path d="M4 7l16 0" />
                                                                    <path d="M10 11l0 6" />
                                                                    <path d="M14 11l0 6" />
                                                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                                </svg>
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

            /* ── Delete confirmation with SweetAlert2 ─────────────────────── */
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

            /* ── Toggle status confirmation with SweetAlert2 ─────────────── */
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