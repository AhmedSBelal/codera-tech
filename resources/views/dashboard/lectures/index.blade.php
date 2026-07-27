<!-- resources/views/dashboard/lectures/index.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.index.title'))
@section('page-pretitle', __('dashboard.lectures.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    @can(\App\Enums\Permission::CREATE_LECTURES->value)
        <a href="{{ route('dashboard.lectures.create') }}" class="btn btn-primary">
            <x-icon name="plus" class="icon me-2" />
            {{ __('dashboard.lectures.index.add_new') }}
        </a>
    @endcan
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
                    <!-- ✅ Group Filter مع Tom Select -->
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

                    <!-- ✅ Instructor Filter مع Tom Select -->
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

                    <!-- ✅ Status Filter -->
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

                    <!-- ✅ Date From -->
                    <div class="col-md-2">
                        <label for="date_from" class="form-label">{{ __('dashboard.lectures.index.date_from') }}</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>

                    <!-- ✅ Date To -->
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
                        <x-icon name="calendar-off" class="icon icon-4x text-muted" />
                    </x-slot:emptyIcon>

                    <x-slot:emptyAction>
                        @can(\App\Enums\Permission::CREATE_LECTURES->value)
                            <a href="{{ route('dashboard.lectures.create') }}" class="btn btn-primary">
                                <x-icon name="plus" class="icon me-2" />
                                {{ __('dashboard.lectures.index.add_first_lecture') }}
                            </a>
                        @endcan
                    </x-slot:emptyAction>

                    @foreach($lectures as $lecture)
                        @php
                            $lectureStatus = $lecture->status instanceof \App\Enums\LectureStatus 
                                ? $lecture->status 
                                : \App\Enums\LectureStatus::tryFrom($lecture->status->value ?? $lecture->status);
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
                                        <x-icon name="clock" class="icon icon-sm me-1 text-muted" />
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
                                            style="background-image: url({{ $lecture->instructor->avatar ?? asset('defaults/images/user-default.png') }})"></span>
                                        <span>{{ $lecture->instructor->name }}</span>
                                    </div>
                                @else
                                    <span class="text-muted">
                                        <x-icon name="user-off" class="icon icon-sm me-1" />
                                        {{ __('dashboard.lectures.index.not_assigned') }}
                                    </span>
                                @endif
                            </td>

                            <!-- ✅ Status Badge محسّن -->
                            <td>
                                @if($lectureStatus)
                                    <span class="badge bg-{{ $lectureStatus->color() }}-lt text-{{ $lectureStatus->color() }}">
                                        <x-icon name="{{ $lectureStatus->icon() }}" class="icon icon-sm me-1" />
                                        {{ $lectureStatus->label() }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary-lt text-secondary">
                                        {{ $lecture->status->label() ?? ucfirst($lecture->status->value ?? $lecture->status) }}
                                    </span>
                                @endif
                                
                                <!-- ✅ إحصائيات الحضور لو المحاضرة اتشرحت -->
                                @if($lecture->status->value === 'delivered' && $lecture->attendances->count() > 0)
                                    @php
                                        $attendanceStats = $lecture->attendance_stats;
                                    @endphp
                                    <div class="mt-1">
                                        <small class="text-muted">
                                            <x-icon name="users" class="icon icon-sm me-1" />
                                            {{ $attendanceStats['present'] }}/{{ $attendanceStats['total'] }}
                                        </small>
                                    </div>
                                @endif
                            </td>

                            <!-- ✅ Actions محسّنة مع Permissions -->
                            <td>
                                @php
                                    $actions = [];
                                    
                                    // 1. زر View
                                    $actions[] = [
                                        'type' => 'link',
                                        'url' => route('dashboard.lectures.show', $lecture->slug),
                                        'class' => 'btn btn-sm btn-icon btn-ghost-secondary',
                                        'title' => __('dashboard.lectures.index.view'),
                                        'icon' => 'eye',
                                        'text' => __('dashboard.lectures.index.view'),
                                        'permission' => \App\Enums\Permission::VIEW_LECTURES->value,
                                    ];
                                    
                                    // 2. زر Edit
                                    $actions[] = [
                                        'type' => 'link',
                                        'url' => route('dashboard.lectures.edit', $lecture->slug),
                                        'class' => 'btn btn-sm btn-icon btn-ghost-primary',
                                        'title' => __('dashboard.lectures.index.edit'),
                                        'icon' => 'edit',
                                        'text' => __('dashboard.lectures.index.edit'),
                                        'permission' => \App\Enums\Permission::EDIT_LECTURES->value,
                                    ];
                                    
                                    // 3. تسجيل الحضور
                                    $actions[] = [
                                        'type' => 'link',
                                        'url' => route('dashboard.lectures.attendance.index', $lecture->slug),
                                        'class' => 'btn btn-sm btn-icon btn-ghost-secondary',
                                        'title' => __('dashboard.lectures.index.mark_attendance'),
                                        'icon' => 'clipboard-check',
                                        'text' => __('dashboard.lectures.index.mark_attendance'),
                                        'permission' => \App\Enums\Permission::EDIT_LECTURES->value,
                                    ];
                                    
                                    // 4. تقييم الطلاب للمدرب
                                    $actions[] = [
                                        'type' => 'link',
                                        'url' => route('dashboard.lectures.student-evaluations.index', $lecture->slug),
                                        'class' => 'btn btn-sm btn-icon btn-ghost-secondary',
                                        'title' => __('dashboard.lectures.index.student_evaluations'),
                                        'icon' => 'star',
                                        'text' => __('dashboard.lectures.index.student_evaluations'),
                                        'permission' => \App\Enums\Permission::EVALUATE_STUDENTS_IN_LECTURES->value,
                                    ];
                                    
                                    // 5. تقييم المدرب للطلاب
                                    $actions[] = [
                                        'type' => 'link',
                                        'url' => route('dashboard.lectures.instructor-evaluations.index', $lecture->slug),
                                        'class' => 'btn btn-sm btn-icon btn-ghost-secondary',
                                        'title' => __('dashboard.lectures.index.instructor_evaluations'),
                                        'icon' => 'user-check',
                                        'text' => __('dashboard.lectures.index.instructor_evaluations'),
                                        'permission' => \App\Enums\Permission::EVALUATE_STUDENTS_IN_LECTURES->value,
                                    ];
                                    
                                    // 6. Mark as Delivered (بس لو scheduled)
                                    if ($lecture->status->value === 'scheduled') {
                                        $actions[] = [
                                            'type' => 'form',
                                            'url' => route('dashboard.lectures.mark-delivered', $lecture->slug),
                                            'method' => 'POST',
                                            'class' => 'mark-delivered-form',
                                            'button_class' => 'btn btn-sm btn-icon btn-ghost-success',
                                            'title' => __('dashboard.lectures.index.mark_delivered'),
                                            'icon' => 'check',
                                            'text' => __('dashboard.lectures.index.mark_delivered'),
                                            'permission' => \App\Enums\Permission::MARK_LECTURES_AS_DELIVERED->value,
                                        ];
                                    }
                                    
                                    // 7. Cancel (بس لو scheduled)
                                    if ($lecture->status->value === 'scheduled') {
                                        $actions[] = [
                                            'type' => 'form',
                                            'url' => route('dashboard.lectures.cancel', $lecture->slug),
                                            'method' => 'POST',
                                            'class' => 'cancel-lecture-form',
                                            'button_class' => 'btn btn-sm btn-icon btn-ghost-warning',
                                            'title' => __('dashboard.lectures.index.cancel_lecture'),
                                            'icon' => 'x',
                                            'text' => __('dashboard.lectures.index.cancel_lecture'),
                                            'permission' => \App\Enums\Permission::EDIT_LECTURES->value,
                                        ];
                                    }
                                    
                                    // 8. Delete
                                    $actions[] = [
                                        'type' => 'form',
                                        'url' => route('dashboard.lectures.destroy', $lecture->slug),
                                        'method' => 'DELETE',
                                        'class' => 'delete-form',
                                        'button_class' => 'btn btn-sm btn-icon btn-ghost-danger',
                                        'title' => __('dashboard.lectures.index.delete'),
                                        'icon' => 'trash',
                                        'text' => __('dashboard.lectures.index.delete'),
                                        'permission' => \App\Enums\Permission::DELETE_LECTURES->value,
                                    ];
                                    
                                    // ✅ فلتر حسب الصلاحيات
                                    $actions = array_filter($actions, function ($action) {
                                        return auth()->user()->can($action['permission']);
                                    });
                                    $actions = array_values($actions);
                                    
                                    $totalActions = count($actions);
                                    $visibleCount = min(2, $totalActions);
                                    $hasDropdown = $totalActions > 3;
                                @endphp

                                <div class="btn-list flex-nowrap">

                                    @if($totalActions === 0)
                                        <span class="text-muted">—</span>
                                    @endif

                                    <!-- ✅ عرض أول 2 إجراءات كـ buttons -->
                                    @for ($i = 0; $i < $visibleCount; $i++)
                                        @php $action = $actions[$i]; @endphp
                                        
                                        @if($action['type'] === 'link')
                                            <a href="{{ $action['url'] }}" 
                                            class="{{ $action['class'] }}" 
                                            title="{{ $action['title'] }}"
                                            data-bs-toggle="tooltip" 
                                            data-bs-placement="top">
                                                <x-icon name="{{ $action['icon'] }}" class="icon" />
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
                                                    <x-icon name="{{ $action['icon'] }}" class="icon" />
                                                </button>
                                            </form>
                                        @endif
                                    @endfor

                                    <!-- ✅ Dropdown فيه باقي الإجراءات (لو في أكتر من 3) -->
                                    @if($hasDropdown)
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" 
                                                    data-bs-toggle="dropdown" 
                                                    aria-expanded="false"
                                                    title="{{ __('dashboard.lectures.index.more_actions') ?? 'More Actions' }}"
                                                    data-bs-toggle="tooltip"
                                                    data-bs-placement="top">
                                                <x-icon name="dots-vertical" class="icon" />
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                @for ($i = $visibleCount; $i < $totalActions; $i++)
                                                    @php $action = $actions[$i]; @endphp
                                                    
                                                    @if($action['text'] === __('dashboard.lectures.index.delete'))
                                                        <div class="dropdown-divider"></div>
                                                    @endif
                                                    
                                                    @if($action['type'] === 'link')
                                                        <a class="dropdown-item" href="{{ $action['url'] }}">
                                                            <x-icon name="{{ $action['icon'] }}" class="icon me-2" />
                                                            {{ $action['text'] }}
                                                        </a>
                                                    @else
                                                        <form action="{{ $action['url'] }}" method="POST" class="{{ $action['class'] }}">
                                                            @csrf
                                                            @if($action['method'] !== 'POST')
                                                                @method($action['method'])
                                                            @endif
                                                            <button type="submit" class="dropdown-item">
                                                                <x-icon name="{{ $action['icon'] }}" class="icon me-2" />
                                                                {{ $action['text'] }}
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endfor
                                            </div>
                                        </div>
                                    @endif

                                    <!-- ✅ لو في 3 إجراءات بس، عرض التالتة كـ button -->
                                    @if($totalActions === 3)
                                        @php $action = $actions[2]; @endphp
                                        
                                        @if($action['type'] === 'link')
                                            <a href="{{ $action['url'] }}" 
                                            class="{{ $action['class'] }}" 
                                            title="{{ $action['title'] }}"
                                            data-bs-toggle="tooltip" 
                                            data-bs-placement="top">
                                                <x-icon name="{{ $action['icon'] }}" class="icon" />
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
                                                    <x-icon name="{{ $action['icon'] }}" class="icon" />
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