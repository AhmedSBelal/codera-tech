<!-- resources/views/dashboard/lectures/show.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.show.lecture_details') . ' #' . $lecture->lecture_number)
@section('page-pretitle', $lecture->group->code)

@section('page-header')
    <!---->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.lectures.edit', $lecture->slug) }}" class="btn btn-primary">
        <x-icon name="edit" class="icon me-2" />
        {{ __('dashboard.lectures.show.edit') }}
    </a>
    
    @php
        $actions = [];
        
        $actions[] = [
            'type' => 'link',
            'url' => route('dashboard.lectures.attendance.index', $lecture->slug),
            'icon' => 'clipboard-check',
            'text' => __('dashboard.lectures.show.mark_attendance'),
        ];
        
        $actions[] = [
            'type' => 'link',
            'url' => route('dashboard.lectures.student-evaluations.index', $lecture->slug),
            'icon' => 'star',
            'text' => __('dashboard.lectures.show.student_evaluations'),
        ];
        
        $actions[] = [
            'type' => 'link',
            'url' => route('dashboard.lectures.instructor-evaluations.index', $lecture->slug),
            'icon' => 'user-check',
            'text' => __('dashboard.lectures.show.instructor_evaluations'),
        ];
        
        if ($lecture->status->value === 'scheduled') {
            $actions[] = [
                'type' => 'form',
                'url' => route('dashboard.lectures.mark-delivered', $lecture->slug),
                'method' => 'POST',
                'icon' => 'check',
                'text' => __('dashboard.lectures.show.mark_delivered'),
                'class' => 'mark-delivered-form',
                'color' => 'success',
            ];
        }
        
        if ($lecture->status->value === 'scheduled') {
            $actions[] = [
                'type' => 'form',
                'url' => route('dashboard.lectures.cancel', $lecture->slug),
                'method' => 'POST',
                'icon' => 'calendar-off',
                'text' => __('dashboard.lectures.show.cancel_lecture'),
                'class' => 'cancel-lecture-form',
                'color' => 'warning',
            ];
        }
        
        $actions[] = [
            'type' => 'form',
            'url' => route('dashboard.lectures.destroy', $lecture->slug),
            'method' => 'DELETE',
            'icon' => 'trash',
            'text' => __('dashboard.lectures.show.delete'),
            'class' => 'delete-form',
            'color' => 'danger',
        ];
        
        $totalActions = count($actions);
        $visibleCount = min(2, $totalActions);
        $hasDropdown = $totalActions > 3;
    @endphp
    
    <div class="btn-list">
        @for ($i = 0; $i < $visibleCount; $i++)
            @php $action = $actions[$i]; @endphp
            
            @if($action['type'] === 'link')
                <a href="{{ $action['url'] }}" class="btn btn-ghost-secondary">
                    <x-icon name="{{ $action['icon'] }}" class="icon me-1" />
                    {{ $action['text'] }}
                </a>
            @else
                <form action="{{ $action['url'] }}" method="POST" class="d-inline {{ $action['class'] }}">
                    @csrf
                    @if($action['method'] !== 'POST')
                        @method($action['method'])
                    @endif
                    <button type="submit" class="btn btn-ghost-{{ $action['color'] ?? 'secondary' }}">
                        <x-icon name="{{ $action['icon'] }}" class="icon me-1" />
                        {{ $action['text'] }}
                    </button>
                </form>
            @endif
        @endfor
        
        @if($hasDropdown)
            <div class="dropdown">
                <button class="btn btn-ghost-secondary dropdown-toggle" data-bs-toggle="dropdown">
                    <x-icon name="dots-vertical" class="icon" />
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    @for ($i = $visibleCount; $i < $totalActions; $i++)
                        @php $action = $actions[$i]; @endphp
                        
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
        
        @if($totalActions === 3)
            @php $action = $actions[2]; @endphp
            
            @if($action['type'] === 'link')
                <a href="{{ $action['url'] }}" class="btn btn-ghost-secondary">
                    <x-icon name="{{ $action['icon'] }}" class="icon me-1" />
                    {{ $action['text'] }}
                </a>
            @else
                <form action="{{ $action['url'] }}" method="POST" class="d-inline {{ $action['class'] }}">
                    @csrf
                    @if($action['method'] !== 'POST')
                        @method($action['method'])
                    @endif
                    <button type="submit" class="btn btn-ghost-{{ $action['color'] ?? 'secondary' }}">
                        <x-icon name="{{ $action['icon'] }}" class="icon me-1" />
                        {{ $action['text'] }}
                    </button>
                </form>
            @endif
        @endif
    </div>
    
    <a href="{{ route('dashboard.lectures.index') }}" class="btn btn-ghost-secondary">
        <x-icon name="arrow-left" class="icon me-2" />
        {{ __('dashboard.lectures.show.back') }}
    </a>
@endsection

@section('content')
    @php
        $lectureStatus = $lecture->status instanceof \App\Enums\LectureStatus 
            ? $lecture->status 
            : \App\Enums\LectureStatus::tryFrom($lecture->status->value ?? $lecture->status);
    @endphp

    <!-- ════════════════════════════════════════════════════
        1. معلومات المحاضرة
    ═══════════════════════════════════════════════════ -->
    <div class="row row-deck row-cards mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <x-icon name="info-circle" class="icon me-2" />
                        {{ __('dashboard.lectures.show.lecture_information') }}
                    </h3>
                    <div class="card-actions">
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
                    </div>
                </div>
                <div class="card-body">
                    <!-- Basic Details -->
                    <h4 class="mb-3">{{ __('dashboard.lectures.show.basic_details') }}</h4>
                    <div class="row g-3 mb-4">
                        
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light-lt rounded border-start border-4 border-primary">
                                <div class="avatar avatar-md bg-primary-lt text-primary me-3">
                                    <x-icon name="book" class="icon" />
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="text-muted small text-uppercase fw-bold">
                                        {{ __('dashboard.lectures.show.group') }}
                                    </div>
                                    <div class="mt-1">
                                        <a href="{{ route('dashboard.groups.show', $lecture->group->id) }}" class="fw-bold text-decoration-none text-truncate d-block">
                                            {{ $lecture->group->code }}
                                        </a>
                                        @if($lecture->group->course)
                                            <small class="text-muted text-truncate d-block" title="{{ $lecture->group->course->title }}">
                                                <x-icon name="book" class="icon icon-sm me-1" />
                                                {{ Str::limit($lecture->group->course->title ?? '-', 30) }}
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="d-flex align-items-center p-3 bg-light-lt rounded border-start border-4 border-secondary">
                                <div class="avatar avatar-md bg-secondary-lt text-secondary me-3">
                                    <x-icon name="hash" class="icon" />
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="text-muted small text-uppercase fw-bold">
                                        {{ __('dashboard.lectures.show.lecture_number') }}
                                    </div>
                                    <div class="mt-1 fw-bold">
                                        {{ __('dashboard.lectures.show.lecture') }} {{ $lecture->lecture_number }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="d-flex align-items-center p-3 bg-light-lt rounded border-start border-4 border-success">
                                <div class="avatar avatar-md bg-success-lt text-success me-3">
                                    <x-icon name="calendar" class="icon" />
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="text-muted small text-uppercase fw-bold">
                                        {{ __('dashboard.lectures.show.date') }}
                                    </div>
                                    <div class="mt-1 fw-bold">
                                        {{ $lecture->date->format('d M Y') }}
                                    </div>
                                    <small class="text-muted">{{ $lecture->date->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="d-flex align-items-center p-3 bg-light-lt rounded border-start border-4 border-warning">
                                <div class="avatar avatar-md bg-warning-lt text-warning me-3">
                                    <x-icon name="clock" class="icon" />
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="text-muted small text-uppercase fw-bold">
                                        {{ __('dashboard.lectures.show.time') }}
                                    </div>
                                    <div class="mt-1 fw-bold">
                                        {{ $lecture->time_range }}
                                    </div>
                                    <small class="text-muted">{{ $lecture->duration_in_minutes }} {{ __('dashboard.lectures.show.minutes') }}</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="d-flex align-items-center p-3 bg-light-lt rounded border-start border-4 border-info">
                                <div class="avatar avatar-md bg-info-lt text-info me-3">
                                    <x-icon name="hourglass" class="icon" />
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="text-muted small text-uppercase fw-bold">
                                        {{ __('dashboard.lectures.show.duration') }}
                                    </div>
                                    <div class="mt-1 fw-bold">
                                        {{ $lecture->duration_in_minutes }} {{ __('dashboard.lectures.show.minutes') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Details -->
                    <h4 class="mb-3">{{ __('dashboard.lectures.show.additional_details') }}</h4>
                    <div class="row g-3">
                        <!-- Instructor -->
                        <div class="col-12">
                            <div class="d-flex align-items-center p-3 bg-light-lt rounded border-start border-4 border-primary">
                                <div class="avatar avatar-md bg-primary-lt text-primary me-3">
                                    <x-icon name="user" class="icon" />
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="text-muted small text-uppercase fw-bold">
                                        {{ __('dashboard.lectures.show.instructor') }}
                                    </div>
                                    @if($lecture->instructor)
                                        <div class="d-flex align-items-center mt-1">
                                            <span class="avatar avatar-xs me-2" style="background-image: url({{ $lecture->instructor->avatar ?? asset('defaults/images/user-placeholder.jpg') }})"></span>
                                            <span class="fw-bold text-truncate">{{ $lecture->instructor->name }}</span>
                                        </div>
                                    @else
                                        <div class="mt-1 text-muted">
                                            <x-icon name="user-off" class="icon icon-sm me-1" />
                                            {{ __('dashboard.lectures.show.not_assigned') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Location -->
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start p-3 bg-light-lt rounded border-start border-4 border-purple h-100">
                                <div class="avatar avatar-md bg-purple-lt text-purple me-3">
                                    @if($lecture->effective_room)
                                        <x-icon name="building" class="icon" />
                                    @elseif($lecture->meeting_link)
                                        <x-icon name="video" class="icon" />
                                    @else
                                        <x-icon name="map-pin" class="icon" />
                                    @endif
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="text-muted small text-uppercase fw-bold">
                                        {{ __('dashboard.lectures.show.location') }}
                                    </div>
                                    <div class="mt-1">
                                        @if($lecture->effective_room)
                                            <div class="fw-bold">{{ $lecture->effective_room }}</div>
                                            <small class="text-muted">
                                                <x-icon name="building" class="icon icon-sm me-1" />
                                                {{ __('dashboard.lectures.show.offline') }}
                                            </small>
                                        @elseif($lecture->meeting_link)
                                            <a href="{{ $lecture->meeting_link }}" target="_blank" class="fw-bold text-decoration-none">
                                                <x-icon name="external-link" class="icon icon-sm me-1" />
                                                {{ __('dashboard.lectures.show.online_meeting') }}
                                            </a>
                                            <div class="mt-1">
                                                <a href="{{ $lecture->meeting_link }}" target="_blank" class="btn btn-sm btn-ghost-primary">
                                                    <x-icon name="video" class="icon me-1" />
                                                    {{ __('dashboard.lectures.show.join_meeting') }}
                                                </a>
                                            </div>
                                        @else
                                            <span class="text-muted">
                                                <x-icon name="map-pin-off" class="icon icon-sm me-1" />
                                                {{ __('dashboard.lectures.show.not_set') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Created By -->
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start p-3 bg-light-lt rounded border-start border-4 border-secondary h-100">
                                <div class="avatar avatar-md bg-secondary-lt text-secondary me-3">
                                    <x-icon name="user-plus" class="icon" />
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="text-muted small text-uppercase fw-bold">
                                        {{ __('dashboard.lectures.show.created_by') }}
                                    </div>
                                    <div class="mt-1">
                                        @if($lecture->creator)
                                            <div class="fw-bold text-truncate">{{ $lecture->creator->name }}</div>
                                            <small class="text-muted">
                                                <x-icon name="clock" class="icon icon-sm me-1" />
                                                {{ $lecture->created_at->diffForHumans() }}
                                            </small>
                                        @else
                                            <span class="text-muted">
                                                <x-icon name="settings" class="icon icon-sm me-1" />
                                                {{ __('dashboard.lectures.show.system') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Updated By -->
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start p-3 bg-light-lt rounded border-start border-4 border-warning h-100">
                                <div class="avatar avatar-md bg-warning-lt text-warning me-3">
                                    <x-icon name="edit" class="icon" />
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="text-muted small text-uppercase fw-bold">
                                        {{ __('dashboard.lectures.show.updated_by') }}
                                    </div>
                                    <div class="mt-1">
                                        @if($lecture->updater)
                                            <div class="fw-bold text-truncate">{{ $lecture->updater->name }}</div>
                                            <small class="text-muted">
                                                <x-icon name="clock" class="icon icon-sm me-1" />
                                                {{ $lecture->updated_at->diffForHumans() }}
                                            </small>
                                        @else
                                            <span class="text-muted">
                                                <x-icon name="minus" class="icon icon-sm me-1" />
                                                {{ __('dashboard.lectures.show.never_updated') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Topics Covered -->
                    @if($lecture->topics_covered)
                        <div class="mt-4">
                            <h4 class="mb-3">
                                <x-icon name="list-check" class="icon me-2 text-muted" />
                                {{ __('dashboard.lectures.show.topics_covered') }}
                            </h4>
                            <div class="card bg-light-lt border-start border-4 border-primary">
                                <div class="card-body">
                                    <div class="d-flex align-items-start">
                                        <div class="avatar avatar-md bg-primary-lt text-primary me-3 flex-shrink-0">
                                            <x-icon name="list-details" class="icon" />
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0" style="white-space: pre-wrap; line-height: 1.6;">{{ $lecture->topics_covered }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Notes -->
                    @if($lecture->notes)
                        <div class="mt-4">
                            <h4 class="mb-3">
                                <x-icon name="note" class="icon me-2 text-muted" />
                                {{ __('dashboard.lectures.show.notes') }}
                            </h4>
                            <div class="card bg-light-lt border-start border-4 border-info">
                                <div class="card-body">
                                    <div class="d-flex align-items-start">
                                        <div class="avatar avatar-md bg-info-lt text-info me-3 flex-shrink-0">
                                            <x-icon name="file-text" class="icon" />
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0" style="white-space: pre-wrap; line-height: 1.6;">{{ $lecture->notes }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Cancel Reason -->
                    @if($lecture->cancel_reason)
                        <div class="mt-4">
                            <h4 class="mb-3 text-danger">
                                <x-icon name="alert-circle" class="icon me-1" />
                                {{ __('dashboard.lectures.show.cancellation_reason') }}
                            </h4>
                            <div class="card bg-light-lt border-start border-4 border-danger">
                                <div class="card-body">
                                    <div class="d-flex align-items-start">
                                        <div class="avatar avatar-md bg-danger-lt text-danger me-3 flex-shrink-0">
                                            <x-icon name="alert-triangle" class="icon" />
                                        </div>
                                        <div class="flex-grow-1">
                                            <p class="mb-0">{{ $lecture->cancel_reason }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- ════════════════════════════════════════════════════
        2. Attendance Card
    ════════════════════════════════════════════════════ -->
    @if($lecture->status->value === 'delivered' && $lecture->attendances->count() > 0)
        <div class="row row-deck row-cards mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <x-icon name="clipboard-check" class="icon me-2" />
                            {{ __('dashboard.lectures.show.attendance_summary') }}
                        </h3>
                        <div class="card-actions">
                            <a href="{{ route('dashboard.lectures.attendance.index', $lecture->slug) }}" class="btn btn-sm btn-ghost-primary">
                                <x-icon name="eye" class="icon me-1" />
                                {{ __('dashboard.lectures.show.view_details') }}
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        @php
                            $attendanceStats = $lecture->attendance_stats;
                        @endphp
                        <div class="row g-3">
                            <div class="col-md-3">
                                <div class="card bg-light-lt">
                                    <div class="card-body text-center">
                                        <div class="h1 mb-1 text-primary">{{ $attendanceStats['total'] }}</div>
                                        <div class="text-muted small">{{ __('dashboard.lectures.show.total_students') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light-lt">
                                    <div class="card-body text-center">
                                        <div class="h1 mb-1 text-success">{{ $attendanceStats['present'] }}</div>
                                        <div class="text-muted small">{{ __('dashboard.lectures.show.present') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light-lt">
                                    <div class="card-body text-center">
                                        <div class="h1 mb-1 text-warning">{{ $attendanceStats['late'] }}</div>
                                        <div class="text-muted small">{{ __('dashboard.lectures.show.late') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light-lt">
                                    <div class="card-body text-center">
                                        <div class="h1 mb-1 text-danger">{{ $attendanceStats['absent'] }}</div>
                                        <div class="text-muted small">{{ __('dashboard.lectures.show.absent') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-success" style="width: {{ $attendanceStats['attendance_rate'] }}%">
                                    {{ $attendanceStats['attendance_rate'] }}%
                                </div>
                            </div>
                            <small class="text-muted">{{ __('dashboard.lectures.show.attendance_rate') }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    
    <!-- ════════════════════════════════════════════════════
        3. حالة التقييم
    ════════════════════════════════════════════════════ -->
    @if($lecture->status->value === 'delivered')
        <div class="row row-deck row-cards mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <x-icon name="clipboard-list" class="icon me-2" />
                            {{ __('dashboard.lectures.show.evaluation_status') }}
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <!-- Instructor Evaluations -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <x-icon name="user-check" class="icon icon-sm me-1 text-muted" />
                                        {{ __('dashboard.lectures.show.instructor_evaluation_status') }}
                                    </label>
                                    @php
                                        $totalStudents = $lecture->group->activeMembers->count();
                                        $evaluatedStudents = $lecture->instructorEvaluations->count();
                                        $percentage = $totalStudents > 0 ? ($evaluatedStudents / $totalStudents) * 100 : 0;
                                    @endphp
                                    <div class="progress">
                                        <div class="progress-bar" style="width: {{ $percentage }}%">
                                            {{ $evaluatedStudents }} / {{ $totalStudents }}
                                        </div>
                                    </div>
                                    <small class="form-text text-muted">
                                        @if($lecture->isInstructorEvaluationComplete())
                                            <span class="text-success">
                                                <x-icon name="check" class="icon icon-sm me-1" />
                                                {{ __('dashboard.lectures.show.evaluation_complete') }}
                                            </span>
                                        @else
                                            <span class="text-warning">
                                                <x-icon name="clock" class="icon icon-sm me-1" />
                                                {{ __('dashboard.lectures.show.evaluation_pending') }}
                                            </span>
                                        @endif
                                    </small>
                                </div>
                            </div>
                            
                            <!-- Student Evaluations -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">
                                        <x-icon name="star" class="icon icon-sm me-1 text-muted" />
                                        {{ __('dashboard.lectures.show.student_evaluation_status') }}
                                    </label>
                                    @php
                                        $submittedStudents = $lecture->studentEvaluations->whereNotNull('submitted_at')->count();
                                        $percentage = $totalStudents > 0 ? ($submittedStudents / $totalStudents) * 100 : 0;
                                    @endphp
                                    <div class="progress">
                                        <div class="progress-bar bg-success" style="width: {{ $percentage }}%">
                                            {{ $submittedStudents }} / {{ $totalStudents }}
                                        </div>
                                    </div>
                                    <small class="form-text text-muted">
                                        @if($lecture->isStudentEvaluationComplete())
                                            <span class="text-success">
                                                <x-icon name="check" class="icon icon-sm me-1" />
                                                {{ __('dashboard.lectures.show.evaluation_complete') }}
                                            </span>
                                        @else
                                            <span class="text-warning">
                                                <x-icon name="clock" class="icon icon-sm me-1" />
                                                {{ __('dashboard.lectures.show.evaluation_pending') }}
                                            </span>
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Student Evaluations Summary -->
        @if($lecture->studentEvaluations->whereNotNull('submitted_at')->count() > 0)
            <div class="row row-deck row-cards mb-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <x-icon name="star" class="icon me-2" />
                                {{ __('dashboard.lectures.show.student_evaluations_summary') }}
                            </h3>
                            <div class="card-actions">
                                <a href="{{ route('dashboard.lectures.student-evaluations.index', $lecture->slug) }}" class="btn btn-sm btn-ghost-primary">
                                    <x-icon name="eye" class="icon me-1" />
                                    {{ __('dashboard.lectures.show.view_all') }}
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                @php
                                    $submittedEvaluations = $lecture->studentEvaluations->whereNotNull('submitted_at');
                                    $avgClarity = $submittedEvaluations->avg('clarity_score');
                                    $avgEngagement = $submittedEvaluations->avg('engagement_score');
                                    $avgTimeManagement = $submittedEvaluations->avg('time_management_score');
                                    $avgOverall = $submittedEvaluations->avg('overall_satisfaction');
                                @endphp
                                
                                <div class="col-md-3">
                                    <div class="card bg-light-lt">
                                        <div class="card-body text-center">
                                            <div class="h1 mb-1 text-primary">{{ number_format($avgClarity, 1) }}</div>
                                            <div class="text-muted small">{{ __('dashboard.lectures.show.clarity_score') }}</div>
                                            <div class="mt-2">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= round($avgClarity))
                                                        <x-icon name="star-filled" class="icon text-primary" />
                                                    @else
                                                        <x-icon name="star" class="icon text-muted" />
                                                    @endif
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-3">
                                    <div class="card bg-light-lt">
                                        <div class="card-body text-center">
                                            <div class="h1 mb-1 text-success">{{ number_format($avgEngagement, 1) }}</div>
                                            <div class="text-muted small">{{ __('dashboard.lectures.show.engagement_score') }}</div>
                                            <div class="mt-2">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= round($avgEngagement))
                                                        <x-icon name="star-filled" class="icon text-success" />
                                                    @else
                                                        <x-icon name="star" class="icon text-muted" />
                                                    @endif
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-3">
                                    <div class="card bg-light-lt">
                                        <div class="card-body text-center">
                                            <div class="h1 mb-1 text-info">{{ number_format($avgTimeManagement, 1) }}</div>
                                            <div class="text-muted small">{{ __('dashboard.lectures.show.time_management_score') }}</div>
                                            <div class="mt-2">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= round($avgTimeManagement))
                                                        <x-icon name="star-filled" class="icon text-info" />
                                                    @else
                                                        <x-icon name="star" class="icon text-muted" />
                                                    @endif
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-3">
                                    <div class="card bg-light-lt">
                                        <div class="card-body text-center">
                                            <div class="h1 mb-1 text-warning">{{ number_format($avgOverall, 1) }}</div>
                                            <div class="text-muted small">{{ __('dashboard.lectures.show.overall_satisfaction') }}</div>
                                            <div class="mt-2">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= round($avgOverall))
                                                        <x-icon name="star-filled" class="icon text-warning" />
                                                    @else
                                                        <x-icon name="star" class="icon text-muted" />
                                                    @endif
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif

    <!-- ════════════════════════════════════════════════════
        4. الجدول الزمني
    ════════════════════════════════════════════════════ -->
    <div class="row row-deck row-cards mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <x-icon name="clock" class="icon me-2" />
                        {{ __('dashboard.lectures.show.timeline') }}
                    </h3>
                </div>
                <div class="card-body">
                    <div class="timeline timeline-simplify">
                        <div class="timeline-item">
                            <div class="timeline-point timeline-point-primary"></div>
                            <div class="timeline-content">
                                <div class="timeline-time">{{ $lecture->created_at->format('M d, Y H:i') }}</div>
                                <div class="timeline-title">{{ __('dashboard.lectures.show.created') }}</div>
                                @if($lecture->creator)
                                    <div class="timeline-body text-muted">{{ $lecture->creator->name }}</div>
                                @endif
                            </div>
                        </div>
                        
                        @if($lecture->updated_at != $lecture->created_at)
                            <div class="timeline-item">
                                <div class="timeline-point timeline-point-warning"></div>
                                <div class="timeline-content">
                                    <div class="timeline-time">{{ $lecture->updated_at->format('M d, Y H:i') }}</div>
                                    <div class="timeline-title">{{ __('dashboard.lectures.show.updated') }}</div>
                                    @if($lecture->updater)
                                        <div class="timeline-body text-muted">{{ $lecture->updater->name }}</div>
                                    @endif
                                </div>
                            </div>
                        @endif
                        
                        @if($lecture->status->value === 'delivered')
                            <div class="timeline-item">
                                <div class="timeline-point timeline-point-success"></div>
                                <div class="timeline-content">
                                    <div class="timeline-time">{{ $lecture->updated_at->format('M d, Y H:i') }}</div>
                                    <div class="timeline-title">{{ __('dashboard.lectures.show.marked_delivered') }}</div>
                                </div>
                            </div>
                        @endif
                        
                        @if($lecture->status->value === 'cancelled')
                            <div class="timeline-item">
                                <div class="timeline-point timeline-point-danger"></div>
                                <div class="timeline-content">
                                    <div class="timeline-time">{{ $lecture->updated_at->format('M d, Y H:i') }}</div>
                                    <div class="timeline-title">{{ __('dashboard.lectures.show.cancelled') }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════
        5. إحصائيات سريعة
    ═══════════════════════════════════════════════════ -->
    @if($lecture->status->value === 'delivered')
        <div class="row row-deck row-cards mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <x-icon name="chart-bar" class="icon me-2" />
                            {{ __('dashboard.lectures.show.quick_stats') }}
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <div class="card bg-light-lt text-center">
                                    <div class="card-body">
                                        <div class="h1 mb-1 text-primary">
                                            @if($lecture->attendances->count() > 0)
                                                {{ $lecture->attendance_stats['attendance_rate'] }}%
                                            @else
                                                -
                                            @endif
                                        </div>
                                        <div class="text-muted small">{{ __('dashboard.lectures.show.attendance_rate') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light-lt text-center">
                                    <div class="card-body">
                                        <div class="h1 mb-1 text-purple">
                                            {{ $lecture->instructorEvaluations->count() }} / {{ $lecture->group->activeMembers->count() }}
                                        </div>
                                        <div class="text-muted small">{{ __('dashboard.lectures.show.instructor_evaluations') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light-lt text-center">
                                    <div class="card-body">
                                        <div class="h1 mb-1 text-warning">
                                            {{ $lecture->studentEvaluations->whereNotNull('submitted_at')->count() }} / {{ $lecture->group->activeMembers->count() }}
                                        </div>
                                        <div class="text-muted small">{{ __('dashboard.lectures.show.student_evaluations') }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card bg-light-lt text-center">
                                    <div class="card-body">
                                        <div class="h1 mb-1 text-success">
                                            @if($lecture->studentEvaluations->whereNotNull('submitted_at')->count() > 0)
                                                {{ number_format($lecture->studentEvaluations->whereNotNull('submitted_at')->avg('overall_satisfaction'), 1) }}/5
                                            @else
                                                -
                                            @endif
                                        </div>
                                        <div class="text-muted small">{{ __('dashboard.lectures.show.average_rating') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: '{{ __("dashboard.lectures.show.delete_confirm_title") }}',
                        text: '{{ __("dashboard.lectures.show.delete_confirm") }}',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: '{{ __("dashboard.lectures.show.delete") }}',
                        cancelButtonText: '{{ __("dashboard.lectures.show.cancel") }}',
                        reverseButtons: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
            
            document.querySelectorAll('.mark-delivered-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: '{{ __("dashboard.lectures.show.mark_delivered_confirm_title") ?? "Mark as Delivered?" }}',
                        text: '{{ __("dashboard.lectures.show.mark_delivered_confirm") }}',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '{{ __("dashboard.lectures.show.yes_mark_delivered") ?? "Yes, mark as delivered" }}',
                        cancelButtonText: '{{ __("dashboard.lectures.show.cancel") }}',
                        reverseButtons: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
            
            document.querySelectorAll('.cancel-lecture-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: '{{ __("dashboard.lectures.show.cancel_lecture_confirm_title") ?? "Cancel Lecture?" }}',
                        text: '{{ __("dashboard.lectures.show.cancel_lecture_confirm") ?? "Are you sure you want to cancel this lecture?" }}',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#f59f00',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '{{ __("dashboard.lectures.show.yes_cancel") ?? "Yes, cancel" }}',
                        cancelButtonText: '{{ __("dashboard.lectures.show.cancel") }}',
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