{{-- resources/views/dashboard/lectures/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.index.title'))
@section('page-pretitle', __('dashboard.lectures.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    {{-- <a href="{{ route('dashboard.lectures.create') }}" class="btn btn-primary">
        <i class="ti ti-plus me-2"></i>{{ __('dashboard.lectures.index.add_new') }}
    </a> --}}
@endsection

@section('content')
    <div class="row row-deck row-cards">
        <div class="col-12">
            <div class="card">

                <!-- Filters -->
                <x-table-filter
                    :action="route('dashboard.lectures.index')"
                    :search-placeholder="__('dashboard.lectures.index.search_lectures')"
                >
                    {{-- ✅ Group Filter مع Tom Select --}}
                    <div class="col-md-3">
                        <label for="group_id" class="form-label">{{ __('dashboard.lectures.index.group') }}</label>
                        <select name="group_id" id="group-filter" class="form-select" data-control="tom-select" data-placeholder="{{ __('dashboard.lectures.index.all_groups') }}">
                            <option value="">{{ __('dashboard.lectures.index.all_groups') }}</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>
                                    {{ $group->code }} - {{ $group->course->title ?? '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- ✅ Instructor Filter مع Tom Select --}}
                    <div class="col-md-3">
                        <label for="instructor_id" class="form-label">{{ __('dashboard.lectures.index.instructor') }}</label>
                        <select name="instructor_id" id="instructor-filter" class="form-select" data-control="tom-select" data-placeholder="{{ __('dashboard.lectures.index.all_instructors') }}">
                            <option value="">{{ __('dashboard.lectures.index.all_instructors') }}</option>
                            @foreach($instructors as $instructor)
                                <option value="{{ $instructor->id }}" {{ request('instructor_id') == $instructor->id ? 'selected' : '' }}>
                                    {{ $instructor->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- ✅ Status Filter --}}
                    <div class="col-md-2">
                        <label for="status" class="form-label">{{ __('dashboard.lectures.index.status') }}</label>
                        <select name="status" class="form-select">
                            <option value="">{{ __('dashboard.lectures.index.all_status') }}</option>
                            <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>
                                {{ __('dashboard.lectures.index.scheduled') }}
                            </option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>
                                {{ __('dashboard.lectures.index.delivered') }}
                            </option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                                {{ __('dashboard.lectures.index.cancelled') }}
                            </option>
                            <option value="postponed" {{ request('status') == 'postponed' ? 'selected' : '' }}>
                                {{ __('dashboard.lectures.index.postponed') }}
                            </option>
                        </select>
                    </div>

                    {{-- ✅ Date From --}}
                    <div class="col-md-2">
                        <label for="date_from" class="form-label">{{ __('dashboard.lectures.index.date_from') }}</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>

                    {{-- ✅ Date To --}}
                    <div class="col-md-2">
                        <label for="date_to" class="form-label">{{ __('dashboard.lectures.index.date_to') }}</label>
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>
                </x-table-filter>

                <x-data-table
                    id="lectures-table"
                    :show-checkboxes="false"
                    :has-rows="$lectures->isNotEmpty()"
                    :empty-title="__('dashboard.lectures.index.no_lectures_found')"
                    :empty-colspan="7"
                >
                    <x-slot:header>
                        <th>{{ __('dashboard.lectures.index.group') }}</th>
                        <th>{{ __('dashboard.lectures.index.lecture') }}</th>
                        <th>{{ __('dashboard.lectures.index.date') }}</th>
                        <th>{{ __('dashboard.lectures.index.time') }}</th>
                        <th>{{ __('dashboard.lectures.index.instructor') }}</th>
                        <th>{{ __('dashboard.lectures.index.status') }}</th>
                        <th class="w-1">{{ __('dashboard.lectures.index.actions') }}</th>
                    </x-slot:header>

                    <x-slot:emptyIcon>
                        <i class="ti ti-calendar-off display-4 text-muted"></i>
                    </x-slot:emptyIcon>

                    <x-slot:emptyAction>
                        <a href="{{ route('dashboard.lectures.create') }}" class="btn btn-primary">
                            <i class="ti ti-plus me-2"></i>{{ __('dashboard.lectures.index.add_first_lecture') }}
                        </a>
                    </x-slot:emptyAction>

                    @foreach($lectures as $lecture)
                        @php
                            $statusColors = [
                                'scheduled' => 'primary',
                                'delivered' => 'success',
                                'cancelled' => 'danger',
                                'postponed' => 'warning',
                                'in_progress' => 'info',
                            ];
                            $statusIcons = [
                                'scheduled' => 'calendar-event',
                                'delivered' => 'circle-check',
                                'cancelled' => 'circle-x',
                                'postponed' => 'clock-pause',
                                'in_progress' => 'player-play',
                            ];
                            $statusValue = $lecture->status->value ?? $lecture->status;
                            $statusColor = $statusColors[$statusValue] ?? 'secondary';
                            $statusIcon = $statusIcons[$statusValue] ?? 'help-circle';
                        @endphp
                        <tr>
                            <!-- Group -->
                            <td>
                                <div>
                                    <div class="font-weight-medium">{{ $lecture->group->code }}</div>
                                    <div class="text-muted small text-truncate" style="max-width: 180px;" title="{{ $lecture->group->course->title ?? '' }}">
                                        {{ $lecture->group->course->title ?? '' }}
                                    </div>
                                </div>
                            </td>

                            <!-- Lecture -->
                            <td>
                                <div>
                                    <div class="font-weight-medium">
                                        {{ __('dashboard.lectures.index.lecture_number') }} {{ $lecture->lecture_number }}
                                    </div>
                                    @if($lecture->topics_covered)
                                        <div class="text-muted small text-truncate" style="max-width: 200px;" title="{{ $lecture->topics_covered }}">
                                            {{ Str::limit($lecture->topics_covered, 40) }}
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <!-- Date -->
                            <td>
                                <div class="text-nowrap">
                                    <div>{{ $lecture->date->format('M d, Y') }}</div>
                                    <div class="text-muted small">{{ $lecture->date->diffForHumans() }}</div>
                                </div>
                            </td>

                            <!-- Time -->
                            <td>
                                <div>
                                    <div class="text-nowrap">
                                        <i class="ti ti-clock me-1 text-muted"></i>
                                        {{ $lecture->time_range }}
                                    </div>
                                    <div class="text-muted small">{{ $lecture->duration_in_minutes }} {{ __('dashboard.lectures.index.minutes') }}</div>
                                </div>
                            </td>

                            <!-- Instructor -->
                            <td>
                                @if($lecture->instructor)
                                    <div class="d-flex align-items-center">
                                        <span class="avatar avatar-sm me-2"
                                            style="background-image: url({{ $lecture->instructor->avatar ?? asset('defaults/images/user-placeholder.jpg') }})"></span>
                                        <span>{{ $lecture->instructor->name }}</span>
                                    </div>
                                @else
                                    <span class="text-muted">
                                        <i class="ti ti-user-off me-1"></i>
                                        {{ __('dashboard.lectures.index.not_assigned') }}
                                    </span>
                                @endif
                            </td>

                            <!-- ✅ Status Badge محسّن -->
                            <td>
                                <span class="badge bg-{{ $statusColor }}-lt text-{{ $statusColor }}">
                                    <i class="ti ti-{{ $statusIcon }} me-1"></i>
                                    {{ $lecture->status->label() ?? ucfirst($statusValue) }}
                                </span>
                                
                                <!-- ✅ إحصائيات الحضور لو المحاضرة اتشرحت -->
                                @if($lecture->status->value === 'delivered' && $lecture->attendances->count() > 0)
                                    @php
                                        $attendanceStats = $lecture->attendance_stats;
                                    @endphp
                                    <div class="mt-1">
                                        <small class="text-muted">
                                            <i class="ti ti-users me-1"></i>
                                            {{ $attendanceStats['present'] }}/{{ $attendanceStats['total'] }}
                                        </small>
                                    </div>
                                @endif
                            </td>

                            <!-- ✅ Actions محسّنة - عرض ذكي حسب عدد الإجراءات -->
                            <td>
                                @php
                                    // ✅ نحسب عدد الإجراءات المتاحة
                                    $actions = [];
                                    
                                    // 1. زر View (دائماً موجود)
                                    $actions[] = [
                                        'type' => 'link',
                                        'url' => route('dashboard.lectures.show', $lecture->slug),
                                        'class' => 'btn btn-sm btn-icon btn-primary',
                                        'title' => __('dashboard.lectures.index.view'),
                                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/></svg>',
                                        'text' => __('dashboard.lectures.index.view'),
                                        'show_text' => false,
                                    ];
                                    
                                    // 2. زر Edit (دائماً موجود)
                                    $actions[] = [
                                        'type' => 'link',
                                        'url' => route('dashboard.lectures.edit', $lecture->slug),
                                        'class' => 'btn btn-sm btn-icon btn-outline-primary',
                                        'title' => __('dashboard.lectures.index.edit'),
                                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>',
                                        'text' => __('dashboard.lectures.index.edit'),
                                        'show_text' => false,
                                    ];
                                    
                                    // 3. تسجيل الحضور
                                    $actions[] = [
                                        'type' => 'link',
                                        'url' => route('dashboard.lectures.attendance.index', $lecture->slug),
                                        'class' => 'btn btn-sm btn-icon btn-outline-info',
                                        'title' => __('dashboard.lectures.index.mark_attendance'),
                                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M15 10l-4 4l-2 -2"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"/></svg>',
                                        'text' => __('dashboard.lectures.index.mark_attendance'),
                                        'show_text' => false,
                                    ];
                                    
                                    // 4. تقييم الطلاب للمدرب
                                    $actions[] = [
                                        'type' => 'link',
                                        'url' => route('dashboard.lectures.student-evaluations.index', $lecture->slug),
                                        'class' => 'btn btn-sm btn-icon btn-outline-warning',
                                        'title' => __('dashboard.lectures.index.student_evaluations'),
                                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z"/></svg>',
                                        'text' => __('dashboard.lectures.index.student_evaluations'),
                                        'show_text' => false,
                                    ];
                                    
                                    // 5. تقييم المدرب للطلاب
                                    $actions[] = [
                                        'type' => 'link',
                                        'url' => route('dashboard.lectures.instructor-evaluations.index', $lecture->slug),
                                        'class' => 'btn btn-sm btn-icon btn-outline-purple text-purple',
                                        'title' => __('dashboard.lectures.index.instructor_evaluations'),
                                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 11l3 3l8 -8"/><path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"/></svg>',
                                        'text' => __('dashboard.lectures.index.instructor_evaluations'),
                                        'show_text' => false,
                                    ];
                                    
                                    // 6. Mark as Delivered (بس لو scheduled)
                                    if ($lecture->status->value === 'scheduled') {
                                        $actions[] = [
                                            'type' => 'form',
                                            'url' => route('dashboard.lectures.mark-delivered', $lecture->slug),
                                            'method' => 'POST',
                                            'class' => 'mark-delivered-form',
                                            'button_class' => 'btn btn-sm btn-icon btn-outline-success',
                                            'title' => __('dashboard.lectures.index.mark_delivered'),
                                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l5 5l10 -10"/></svg>',
                                            'text' => __('dashboard.lectures.index.mark_delivered'),
                                            'show_text' => false,
                                        ];
                                    }
                                    
                                    // 7. Cancel (بس لو scheduled)
                                    if ($lecture->status->value === 'scheduled') {
                                        $actions[] = [
                                            'type' => 'form',
                                            'url' => route('dashboard.lectures.cancel', $lecture->slug),
                                            'method' => 'POST',
                                            'class' => 'cancel-lecture-form',
                                            'button_class' => 'btn btn-sm btn-icon btn-outline-warning',
                                            'title' => __('dashboard.lectures.index.cancel_lecture'),
                                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 12a8 8 0 1 0 16 0a8 8 0 0 0 -16 0"/><path d="M12 8v4"/><path d="M12 16h.01"/></svg>',
                                            'text' => __('dashboard.lectures.index.cancel_lecture'),
                                            'show_text' => false,
                                        ];
                                    }
                                    
                                    // 8. Delete (دائماً موجود)
                                    $actions[] = [
                                        'type' => 'form',
                                        'url' => route('dashboard.lectures.destroy', $lecture->slug),
                                        'method' => 'DELETE',
                                        'class' => 'delete-form',
                                        'button_class' => 'btn btn-sm btn-icon btn-outline-danger',
                                        'title' => __('dashboard.lectures.index.delete'),
                                        'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>',
                                        'text' => __('dashboard.lectures.index.delete'),
                                        'show_text' => false,
                                    ];
                                    
                                    $totalActions = count($actions);
                                    $visibleCount = min(2, $totalActions); // أول 2 buttons
                                    $hasDropdown = $totalActions > 3;
                                @endphp

                                <div class="btn-list flex-nowrap">
                                    {{-- ✅ عرض أول 2 إجراءات كـ buttons --}}
                                    @for ($i = 0; $i < $visibleCount; $i++)
                                        @php $action = $actions[$i]; @endphp
                                        
                                        @if($action['type'] === 'link')
                                            <a href="{{ $action['url'] }}" 
                                            class="{{ $action['class'] }}" 
                                            title="{{ $action['title'] }}"
                                            data-bs-toggle="tooltip" 
                                            data-bs-placement="top">
                                                {!! $action['icon'] !!}
                                            </a>
                                        @else
                                            <form action="{{ $action['url'] }}" method="POST" class="d-inline {{ $action['class'] }}">
                                                @csrf
                                                @if($action['method'] !== 'POST')
                                                    @method($action['method'])
                                                @endif
                                                <button type="submit" 
                                                        class="{{ $action['button_class'] }}" 
                                                        title="{{ $action['title'] }}"
                                                        data-bs-toggle="tooltip" 
                                                        data-bs-placement="top">
                                                    {!! $action['icon'] !!}
                                                </button>
                                            </form>
                                        @endif
                                    @endfor

                                    {{-- ✅ Dropdown فيه باقي الإجراءات (لو في أكتر من 3) --}}
                                    @if($hasDropdown)
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" 
                                                    data-bs-toggle="dropdown" 
                                                    aria-expanded="false"
                                                    title="{{ __('dashboard.lectures.index.more_actions') ?? 'More Actions' }}"
                                                    data-bs-toggle="tooltip"
                                                    data-bs-placement="top">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                                    <path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                                    <path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                                </svg>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                {{-- ✅ عرض باقي الإجراءات في الـ dropdown --}}
                                                @for ($i = $visibleCount; $i < $totalActions; $i++)
                                                    @php $action = $actions[$i]; @endphp
                                                    
                                                    @if($action['type'] === 'link')
                                                        <a class="dropdown-item" href="{{ $action['url'] }}">
                                                            {!! str_replace('class="icon"', 'class="icon dropdown-item-icon me-2"', $action['icon']) !!}
                                                            {{ $action['text'] }}
                                                        </a>
                                                    @else
                                                        <form action="{{ $action['url'] }}" method="POST" class="{{ $action['class'] }}">
                                                            @csrf
                                                            @if($action['method'] !== 'POST')
                                                                @method($action['method'])
                                                            @endif
                                                            <button type="submit" class="dropdown-item">
                                                                {!! str_replace('class="icon"', 'class="icon dropdown-item-icon me-2"', $action['icon']) !!}
                                                                {{ $action['text'] }}
                                                            </button>
                                                        </form>
                                                    @endif
                                                    
                                                    {{-- ✅ Divider قبل الإجراءات الخطرة --}}
                                                    @if(in_array($action['text'], [__('dashboard.lectures.index.mark_delivered'), __('dashboard.lectures.index.cancel_lecture')]) && $i < $totalActions - 1)
                                                        <div class="dropdown-divider"></div>
                                                    @endif
                                                @endfor
                                            </div>
                                        </div>
                                    @endif

                                    {{-- ✅ لو في 3 إجراءات بس، عرض التالتة كـ button --}}
                                    @if($totalActions === 3)
                                        @php $action = $actions[2]; @endphp
                                        
                                        @if($action['type'] === 'link')
                                            <a href="{{ $action['url'] }}" 
                                            class="{{ $action['class'] }}" 
                                            title="{{ $action['title'] }}"
                                            data-bs-toggle="tooltip" 
                                            data-bs-placement="top">
                                                {!! $action['icon'] !!}
                                            </a>
                                        @else
                                            <form action="{{ $action['url'] }}" method="POST" class="d-inline {{ $action['class'] }}">
                                                @csrf
                                                @if($action['method'] !== 'POST')
                                                    @method($action['method'])
                                                @endif
                                                <button type="submit" 
                                                        class="{{ $action['button_class'] }}" 
                                                        title="{{ $action['title'] }}"
                                                        data-bs-toggle="tooltip" 
                                                        data-bs-placement="top">
                                                    {!! $action['icon'] !!}
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-data-table>

                <x-pagination :paginator="$lectures" />
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // ✅ Tom Select initialization
            if (typeof TomSelect !== 'undefined') {
                document.querySelectorAll('[data-control="tom-select"]').forEach(el => {
                    new TomSelect(el, {
                        create: false,
                        sortField: {
                            field: 'text',
                            direction: 'asc'
                        },
                        placeholder: el.dataset.placeholder || 'Select...',
                    });
                });
            }

            // ✅ Auto-submit on filter change
            document.querySelectorAll('select[name="group_id"], select[name="instructor_id"], select[name="status"]').forEach(select => {
                select.addEventListener('change', function() {
                    this.closest('form').submit();
                });
            });

            // ✅ Delete confirmation
            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    Swal.fire({
                        title: '{{ __("dashboard.lectures.index.delete_confirm_title") }}',
                        text: '{{ __("dashboard.lectures.index.delete_confirm") }}',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: '{{ __("dashboard.lectures.index.delete_confirm_button") }}',
                        cancelButtonText: '{{ __("dashboard.lectures.index.cancel") }}',
                        reverseButtons: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // ✅ Mark as delivered confirmation
            document.querySelectorAll('.mark-delivered-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    Swal.fire({
                        title: '{{ __("dashboard.lectures.index.mark_delivered_confirm_title") ?? "Mark as Delivered?" }}',
                        text: '{{ __("dashboard.lectures.index.mark_delivered_confirm") }}',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '{{ __("dashboard.lectures.index.yes_mark_delivered") }}',
                        cancelButtonText: '{{ __("dashboard.lectures.index.cancel") }}',
                        reverseButtons: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // ✅ Cancel lecture confirmation
            document.querySelectorAll('.cancel-lecture-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    Swal.fire({
                        title: '{{ __("dashboard.lectures.index.cancel_lecture_confirm_title") ?? "Cancel Lecture?" }}',
                        text: '{{ __("dashboard.lectures.index.cancel_lecture_confirm") ?? "Are you sure you want to cancel this lecture?" }}',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#f59f00',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '{{ __("dashboard.lectures.index.yes_cancel") ?? "Yes, cancel" }}',
                        cancelButtonText: '{{ __("dashboard.lectures.index.cancel") }}',
                        reverseButtons: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endpush