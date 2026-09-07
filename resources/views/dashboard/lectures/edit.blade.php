{{-- resources/views/dashboard/lectures/edit.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.edit.title') . ' #' . $lecture->lecture_number)
@section('page-pretitle', $lecture->group->code)

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.lectures.show', $lecture->slug) }}" class="btn btn-ghost-secondary">
        <i class="ti ti-eye me-2"></i>{{ __('dashboard.lectures.edit.view') }}
    </a>
    <a href="{{ route('dashboard.lectures.index') }}" class="btn btn-ghost-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.lectures.edit.back') }}
    </a>
@endsection

@section('content')
    {{-- ✅ Unsaved Changes Alert --}}
    <div id="unsaved-changes-alert" class="alert alert-warning alert-dismissible d-none mb-3" role="alert">
        <i class="ti ti-alert-triangle me-2"></i>
        {{ __('dashboard.lectures.edit.unsaved_changes') ?? 'You have unsaved changes!' }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

    <form method="POST" action="{{ route('dashboard.lectures.update', $lecture->slug) }}" id="lecture-form">
        @csrf
        @method('PUT')

        {{-- ════════════════════════════════════════════════════
            1. Basic Information
        ════════════════════════════════════════════════════ --}}
        <div class="row row-deck row-cards mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="ti ti-info-circle me-2"></i>
                            {{ __('dashboard.lectures.edit.basic_information') }}
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            {{-- Group --}}
                            <div class="col-md-6">
                                <label for="group_id" class="form-label">
                                    {{ __('dashboard.lectures.edit.group') }} <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('group_id') is-invalid @enderror" 
                                        id="group_id" name="group_id" required>
                                    <option value="">{{ __('dashboard.lectures.edit.select_group') }}</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group->id }}" 
                                                {{ old('group_id', $lecture->group_id) == $group->id ? 'selected' : '' }}>
                                            {{ $group->code }} - {{ $group->course->title ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('group_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Lecture Number --}}
                            <div class="col-md-6">
                                <label for="lecture_number" class="form-label">
                                    {{ __('dashboard.lectures.edit.lecture_number') }} <span class="text-danger">*</span>
                                </label>
                                <input type="number" 
                                       class="form-control @error('lecture_number') is-invalid @enderror" 
                                       id="lecture_number" name="lecture_number" 
                                       value="{{ old('lecture_number', $lecture->lecture_number) }}" 
                                       min="1" required>
                                @error('lecture_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Date --}}
                            <div class="col-md-6">
                                <label for="date" class="form-label">
                                    {{ __('dashboard.lectures.edit.date') }} <span class="text-danger">*</span>
                                </label>
                                <input type="date" 
                                       class="form-control @error('date') is-invalid @enderror" 
                                       id="date" name="date" 
                                       value="{{ old('date', $lecture->date->format('Y-m-d')) }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div class="col-md-6">
                                <label for="status" class="form-label">
                                    {{ __('dashboard.lectures.edit.status') }} <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="scheduled" {{ old('status', $lecture->status->value) == 'scheduled' ? 'selected' : '' }}>
                                        {{ __('dashboard.lectures.edit.scheduled') }}
                                    </option>
                                    <option value="delivered" {{ old('status', $lecture->status->value) == 'delivered' ? 'selected' : '' }}>
                                        {{ __('dashboard.lectures.edit.delivered') }}
                                    </option>
                                    <option value="cancelled" {{ old('status', $lecture->status->value) == 'cancelled' ? 'selected' : '' }}>
                                        {{ __('dashboard.lectures.edit.cancelled') }}
                                    </option>
                                    <option value="postponed" {{ old('status', $lecture->status->value) == 'postponed' ? 'selected' : '' }}>
                                        {{ __('dashboard.lectures.edit.postponed') }}
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Start Time --}}
                            <div class="col-md-6">
                                <label for="start_time" class="form-label">
                                    {{ __('dashboard.lectures.edit.start_time') }} <span class="text-danger">*</span>
                                </label>
                                <input type="time" 
                                       class="form-control @error('start_time') is-invalid @enderror" 
                                       id="start_time" name="start_time" 
                                       value="{{ old('start_time', $lecture->start_time ? substr($lecture->start_time, 0, 5) : '') }}" required>
                                @error('start_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- End Time --}}
                            <div class="col-md-6">
                                <label for="end_time" class="form-label">
                                    {{ __('dashboard.lectures.edit.end_time') }} <span class="text-danger">*</span>
                                </label>
                                <input type="time" 
                                       class="form-control @error('end_time') is-invalid @enderror" 
                                       id="end_time" name="end_time" 
                                        value="{{ old('end_time', $lecture->end_time ? substr($lecture->end_time, 0, 5) : '') }}" required>
                                @error('end_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Instructor --}}
                            <div class="col-md-6">
                                <label for="instructor_id" class="form-label">
                                    {{ __('dashboard.lectures.edit.instructor') }}
                                </label>
                                <select class="form-select @error('instructor_id') is-invalid @enderror" 
                                        id="instructor_id" name="instructor_id">
                                    <option value="">{{ __('dashboard.lectures.edit.select_instructor') }}</option>
                                    @foreach($instructors as $instructor)
                                        <option value="{{ $instructor->id }}" 
                                                {{ old('instructor_id', $lecture->instructor_id) == $instructor->id ? 'selected' : '' }}>
                                            {{ $instructor->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('instructor_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Room --}}
                            <div class="col-md-6">
                                <label for="room" class="form-label">
                                    {{ __('dashboard.lectures.edit.room') }}
                                </label>
                                <input type="text" 
                                       class="form-control @error('room') is-invalid @enderror" 
                                       id="room" name="room" 
                                       value="{{ old('room', $lecture->room) }}"
                                       placeholder="{{ __('dashboard.lectures.edit.room_placeholder') }}">
                                @error('room')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Meeting Link --}}
                            <div class="col-12">
                                <label for="meeting_link" class="form-label">
                                    {{ __('dashboard.lectures.edit.meeting_link') }}
                                </label>
                                <input type="url" 
                                       class="form-control @error('meeting_link') is-invalid @enderror" 
                                       id="meeting_link" name="meeting_link" 
                                       value="{{ old('meeting_link', $lecture->meeting_link) }}"
                                       placeholder="https://zoom.us/j/...">
                                @error('meeting_link')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════
            2. Cancel Reason (Conditional)
        ═══════════════════════════════════════════════════ --}}
        <div class="row row-deck row-cards mb-3" id="cancel-reason-card" style="display: none;">
            <div class="col-12">
                <div class="card border-danger">
                    <div class="card-header bg-danger-lt">
                        <h3 class="card-title text-danger">
                            <i class="ti ti-alert-circle me-2"></i>
                            {{ __('dashboard.lectures.edit.cancellation_details') }}
                        </h3>
                    </div>
                    <div class="card-body">
                        <label for="cancel_reason" class="form-label">
                            {{ __('dashboard.lectures.edit.cancel_reason') }} <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('cancel_reason') is-invalid @enderror" 
                                  id="cancel_reason" name="cancel_reason" 
                                  rows="3"
                                  placeholder="{{ __('dashboard.lectures.edit.cancel_reason_placeholder') }}">{{ old('cancel_reason', $lecture->cancel_reason) }}</textarea>
                        @error('cancel_reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════
            3. Content (Topics + Notes)
        ════════════════════════════════════════════════════ --}}
        <div class="row row-deck row-cards mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="ti ti-book me-2"></i>
                            {{ __('dashboard.lectures.edit.content') }}
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="topics_covered" class="form-label">
                                {{ __('dashboard.lectures.edit.topics_covered') }}
                            </label>
                            <textarea class="form-control @error('topics_covered') is-invalid @enderror" 
                                      id="topics_covered" name="topics_covered" 
                                      rows="4"
                                      placeholder="{{ __('dashboard.lectures.edit.topics_placeholder') }}">{{ old('topics_covered', $lecture->topics_covered) }}</textarea>
                            @error('topics_covered')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-0">
                            <label for="notes" class="form-label">
                                {{ __('dashboard.lectures.edit.notes') }}
                            </label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" 
                                      rows="3"
                                      placeholder="{{ __('dashboard.lectures.edit.notes_placeholder') }}">{{ old('notes', $lecture->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════
            4. Attendance
        ════════════════════════════════════════════════════ --}}
        @if($lecture->group->activeMembers->count() > 0)
            <div class="row row-deck row-cards mb-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="ti ti-calendar-check me-2"></i>
                                {{ __('dashboard.lectures.edit.attendance') }}
                            </h3>
                            <div class="card-actions">
                                <button type="button" class="btn btn-sm btn-outline-success" id="mark-all-present">
                                    <i class="ti ti-check me-1"></i>{{ __('dashboard.lectures.edit.mark_all_present') }}
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger" id="mark-all-absent">
                                    <i class="ti ti-x me-1"></i>{{ __('dashboard.lectures.edit.mark_all_absent') }}
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>{{ __('dashboard.lectures.edit.student') }}</th>
                                            <th class="text-center">{{ __('dashboard.lectures.edit.present') }}</th>
                                            <th class="text-center">{{ __('dashboard.lectures.edit.late') }}</th>
                                            <th class="text-center">{{ __('dashboard.lectures.edit.absent') }}</th>
                                            <th class="text-center">{{ __('dashboard.lectures.edit.excused') }}</th>
                                            <th>{{ __('dashboard.lectures.edit.notes') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($lecture->group->activeMembers()->with('student')->get() as $member)
                                            @if($member->student)
                                                @php
                                                    $attendance = $lecture->attendances->where('student_id', $member->student_id)->first();
                                                    $currentStatus = $attendance?->status?->value ?? 'absent';
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <span class="avatar avatar-sm me-2" 
                                                                  style="background-image: url({{ $member->student->avatar ?? asset('defaults/images/user-placeholder.jpg') }})"></span>
                                                            <div>
                                                                <div class="fw-bold">{{ $member->student->name }}</div>
                                                                <small class="text-muted">{{ $member->student->phone ?? '' }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="radio" 
                                                               name="attendances[{{ $member->student_id }}][status]" 
                                                               value="present"
                                                               class="attendance-radio"
                                                               {{ $currentStatus === 'present' ? 'checked' : '' }}>
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="radio" 
                                                               name="attendances[{{ $member->student_id }}][status]" 
                                                               value="late"
                                                               class="attendance-radio"
                                                               {{ $currentStatus === 'late' ? 'checked' : '' }}>
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="radio" 
                                                               name="attendances[{{ $member->student_id }}][status]" 
                                                               value="absent"
                                                               class="attendance-radio"
                                                               {{ $currentStatus === 'absent' ? 'checked' : '' }}>
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="radio" 
                                                               name="attendances[{{ $member->student_id }}][status]" 
                                                               value="excused"
                                                               class="attendance-radio"
                                                               {{ $currentStatus === 'excused' ? 'checked' : '' }}>
                                                    </td>
                                                    <td>
                                                        <input type="text" 
                                                               class="form-control form-control-sm" 
                                                               name="attendances[{{ $member->student_id }}][notes]"
                                                               value="{{ $attendance?->notes ?? '' }}"
                                                               placeholder="{{ __('dashboard.lectures.edit.optional') }}">
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- ════════════════════════════════════════════════════
            5. Instructor Evaluations
        ════════════════════════════════════════════════════ --}}
        @if($lecture->group->activeMembers->count() > 0)
            <div class="row row-deck row-cards mb-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="ti ti-user-check me-2"></i>
                                {{ __('dashboard.lectures.edit.instructor_evaluations') }}
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>{{ __('dashboard.lectures.edit.student') }}</th>
                                            <th class="text-center" style="width: 100px;">
                                                {{ __('dashboard.lectures.edit.participation') }}
                                            </th>
                                            <th class="text-center" style="width: 100px;">
                                                {{ __('dashboard.lectures.edit.understanding') }}
                                            </th>
                                            <th class="text-center" style="width: 100px;">
                                                {{ __('dashboard.lectures.edit.homework') }}
                                            </th>
                                            <th>{{ __('dashboard.lectures.edit.notes') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($lecture->group->activeMembers()->with('student')->get() as $member)
                                            @if($member->student)
                                                @php
                                                    $evaluation = $lecture->instructorEvaluations->where('student_id', $member->student_id)->first();
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <span class="avatar avatar-sm me-2" 
                                                                  style="background-image: url({{ $member->student->avatar ?? asset('defaults/images/user-placeholder.jpg') }})"></span>
                                                            <span>{{ $member->student->name }}</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <select class="form-select form-select-sm" 
                                                                name="instructor_evaluations[{{ $member->student_id }}][participation_score]">
                                                            <option value="">-</option>
                                                            @for($i = 1; $i <= 5; $i++)
                                                                <option value="{{ $i }}" 
                                                                        {{ old("instructor_evaluations.{$member->student_id}.participation_score", $evaluation?->participation_score) == $i ? 'selected' : '' }}>
                                                                    {{ $i }}
                                                                </option>
                                                            @endfor
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <select class="form-select form-select-sm" 
                                                                name="instructor_evaluations[{{ $member->student_id }}][understanding_score]">
                                                            <option value="">-</option>
                                                            @for($i = 1; $i <= 5; $i++)
                                                                <option value="{{ $i }}" 
                                                                        {{ old("instructor_evaluations.{$member->student_id}.understanding_score", $evaluation?->understanding_score) == $i ? 'selected' : '' }}>
                                                                    {{ $i }}
                                                                </option>
                                                            @endfor
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <select class="form-select form-select-sm" 
                                                                name="instructor_evaluations[{{ $member->student_id }}][homework_completion]">
                                                            <option value="">-</option>
                                                            @for($i = 1; $i <= 5; $i++)
                                                                <option value="{{ $i }}" 
                                                                        {{ old("instructor_evaluations.{$member->student_id}.homework_completion", $evaluation?->homework_completion) == $i ? 'selected' : '' }}>
                                                                    {{ $i }}
                                                                </option>
                                                            @endfor
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <input type="text" 
                                                               class="form-control form-control-sm" 
                                                               name="instructor_evaluations[{{ $member->student_id }}][instructor_notes]"
                                                               value="{{ old("instructor_evaluations.{$member->student_id}.instructor_notes", $evaluation?->instructor_notes) }}"
                                                               placeholder="{{ __('dashboard.lectures.edit.optional') }}">
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- ════════════════════════════════════════════════════
            6. Student Evaluations (Read-only)
        ════════════════════════════════════════════════════ --}}
        @if($lecture->studentEvaluations->count() > 0)
            <div class="row row-deck row-cards mb-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="ti ti-star me-2"></i>
                                {{ __('dashboard.lectures.edit.student_evaluations') }}
                            </h3>
                            <div class="card-actions">
                                <a href="{{ route('dashboard.lectures.student-evaluations.index', $lecture->slug) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="ti ti-eye me-1"></i>{{ __('dashboard.lectures.edit.view_all') }}
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info mb-3">
                                <i class="ti ti-info-circle me-2"></i>
                                {{ __('dashboard.lectures.edit.student_evaluations_info') }}
                            </div>
                            
                            <div class="datagrid">
                                @php
                                    $submitted = $lecture->studentEvaluations->whereNotNull('submitted_at');
                                    $total = $lecture->studentEvaluations->count();
                                @endphp
                                <div class="datagrid-item">
                                    <div class="datagrid-title">{{ __('dashboard.lectures.edit.submitted') }}</div>
                                    <div class="datagrid-content">{{ $submitted->count() }} / {{ $total }}</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">{{ __('dashboard.lectures.edit.avg_clarity') }}</div>
                                    <div class="datagrid-content">{{ number_format($submitted->avg('clarity_score') ?? 0, 1) }}/5</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">{{ __('dashboard.lectures.edit.avg_engagement') }}</div>
                                    <div class="datagrid-content">{{ number_format($submitted->avg('engagement_score') ?? 0, 1) }}/5</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">{{ __('dashboard.lectures.edit.avg_overall') }}</div>
                                    <div class="datagrid-content">{{ number_format($submitted->avg('overall_satisfaction') ?? 0, 1) }}/5</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- ════════════════════════════════════════════════════
            7. Lecture Info
        ════════════════════════════════════════════════════ --}}
        <div class="row row-deck row-cards mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="ti ti-info-square me-2"></i>
                            {{ __('dashboard.lectures.edit.lecture_info') }}
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="datagrid">
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.lectures.edit.slug') }}</div>
                                <div class="datagrid-content">
                                    <code class="small">{{ $lecture->slug }}</code>
                                </div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.lectures.edit.created_at') }}</div>
                                <div class="datagrid-content">
                                    {{ $lecture->created_at->format('M d, Y H:i') }}
                                    <br><small class="text-muted">{{ $lecture->created_at->diffForHumans() }}</small>
                                </div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.lectures.edit.updated_at') }}</div>
                                <div class="datagrid-content">
                                    {{ $lecture->updated_at->format('M d, Y H:i') }}
                                    <br><small class="text-muted">{{ $lecture->updated_at->diffForHumans() }}</small>
                                </div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.lectures.edit.duration') }}</div>
                                <div class="datagrid-content">
                                    {{ $lecture->duration_in_minutes }} {{ __('dashboard.lectures.edit.minutes') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════
            8. Quick Links
        ════════════════════════════════════════════════════ --}}
        <div class="row row-deck row-cards mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="ti ti-link me-2"></i>
                            {{ __('dashboard.lectures.edit.quick_links') }}
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <a href="{{ route('dashboard.lectures.show', $lecture->slug) }}" 
                                   class="btn btn-outline-primary w-100">
                                    <i class="ti ti-eye me-2"></i>{{ __('dashboard.lectures.edit.view_lecture') }}
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="{{ route('dashboard.lectures.attendance.index', $lecture->slug) }}" 
                                   class="btn btn-outline-primary w-100">
                                    <i class="ti ti-calendar-check me-2"></i>{{ __('dashboard.lectures.edit.manage_attendance') }}
                                </a>
                            </div>
                            {{-- <div class="col-md-4">
                                <a href="{{ route('dashboard.lectures.student-evaluations.index', $lecture->slug) }}" 
                                   class="btn btn-outline-primary w-100">
                                    <i class="ti ti-star me-2"></i>{{ __('dashboard.lectures.edit.student_evaluations') }}
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="{{ route('dashboard.lectures.instructor-evaluations.index', $lecture->slug) }}" 
                                   class="btn btn-outline-primary w-100">
                                    <i class="ti ti-user-check me-2"></i>{{ __('dashboard.lectures.edit.instructor_evaluations') }}
                                </a>
                            </div> --}}
                            <div class="col-md-4">
                                <a href="{{ route('dashboard.groups.show', $lecture->group->id) }}" 
                                   class="btn btn-outline-primary w-100">
                                    <i class="ti ti-users me-2"></i>{{ __('dashboard.lectures.edit.view_group') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════
            9. Help
        ════════════════════════════════════════════════════ --}}
        <div class="row row-deck row-cards mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="ti ti-help-circle me-2"></i>
                            {{ __('dashboard.lectures.edit.help') }}
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <h5>{{ __('dashboard.lectures.edit.status_help_title') }}</h5>
                                <p class="text-muted mb-0">{{ __('dashboard.lectures.edit.status_help_text') }}</p>
                            </div>
                            <div class="col-md-4">
                                <h5>{{ __('dashboard.lectures.edit.attendance_help_title') }}</h5>
                                <p class="text-muted mb-0">{{ __('dashboard.lectures.edit.attendance_help_text') }}</p>
                            </div>
                            <div class="col-md-4">
                                <h5>{{ __('dashboard.lectures.edit.evaluations_help_title') }}</h5>
                                <p class="text-muted mb-0">{{ __('dashboard.lectures.edit.evaluations_help_text') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════
            10. Form Actions
        ════════════════════════════════════════════════════ --}}
        <div class="row row-deck row-cards mb-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dashboard.lectures.show', $lecture->slug) }}" 
                               class="btn btn-secondary unsaved-check-link">
                                <i class="ti ti-x me-2"></i>{{ __('dashboard.lectures.edit.cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary" id="submit-btn">
                                <i class="ti ti-device-floppy me-2"></i>{{ __('dashboard.lectures.edit.save') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </form>
@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('lecture-form');
    const submitBtn = document.getElementById('submit-btn');
    const statusSelect = document.getElementById('status');
    const cancelReasonCard = document.getElementById('cancel-reason-card');
    const cancelReasonInput = document.getElementById('cancel_reason');
    const startTimeInput = document.getElementById('start_time');
    const endTimeInput = document.getElementById('end_time');
    
    let formModified = false;
    let isSubmitting = false;
    
    // ════════════════════════════════════════════════════
    // 1. Status Change Handler
    // ════════════════════════════════════════════════════
    function handleStatusChange() {
        if (statusSelect.value === 'cancelled') {
            cancelReasonCard.style.display = 'block';
            cancelReasonInput.setAttribute('required', 'required');
        } else {
            cancelReasonCard.style.display = 'none';
            cancelReasonInput.removeAttribute('required');
        }
    }
    
    statusSelect?.addEventListener('change', handleStatusChange);
    handleStatusChange();
    
    // ════════════════════════════════════════════════════
    // 2. Time Validation
    // ════════════════════════════════════════════════════
    function validateTimes() {
        const start = startTimeInput?.value;
        const end = endTimeInput?.value;
        
        if (start && end && end <= start) {
            endTimeInput.setCustomValidity('{{ __("dashboard.lectures.edit.end_time_after_start") }}');
            endTimeInput.classList.add('is-invalid');
        } else {
            endTimeInput?.setCustomValidity('');
            endTimeInput?.classList.remove('is-invalid');
        }
    }
    
    startTimeInput?.addEventListener('change', validateTimes);
    endTimeInput?.addEventListener('change', validateTimes);
    
    // ════════════════════════════════════════════════════
    // 3. Mark All Present/Absent
    // ════════════════════════════════════════════════════
    document.getElementById('mark-all-present')?.addEventListener('click', function() {
        document.querySelectorAll('input[name*="[status]"][value="present"]').forEach(radio => {
            radio.checked = true;
        });
        formModified = true;
    });
    
    document.getElementById('mark-all-absent')?.addEventListener('click', function() {
        document.querySelectorAll('input[name*="[status]"][value="absent"]').forEach(radio => {
            radio.checked = true;
        });
        formModified = true;
    });
    
    // ════════════════════════════════════════════════════
    // 4. Track Form Changes
    // ════════════════════════════════════════════════════
    form?.addEventListener('input', () => { formModified = true; });
    form?.addEventListener('change', () => { formModified = true; });
    
    // ════════════════════════════════════════════════════
    // 5. Unsaved Changes Warning
    // ════════════════════════════════════════════════════
    window.addEventListener('beforeunload', function(e) {
        if (formModified && !isSubmitting) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
    
    document.querySelectorAll('.unsaved-check-link').forEach(link => {
        link.addEventListener('click', async function(e) {
            if (!formModified) return;
            
            e.preventDefault();
            
            const result = await Swal.fire({
                title: '{{ __("dashboard.lectures.edit.unsaved_changes_title") ?? "Unsaved Changes" }}',
                text: '{{ __("dashboard.lectures.edit.unsaved_changes_confirm") ?? "You have unsaved changes. Are you sure you want to leave?" }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: '{{ __("dashboard.lectures.edit.yes_leave") ?? "Yes, leave" }}',
                cancelButtonText: '{{ __("dashboard.lectures.edit.stay") ?? "Stay" }}',
                reverseButtons: true,
            });
            
            if (result.isConfirmed) {
                formModified = false;
                window.location.href = this.href;
            }
        });
    });
    
    // ════════════════════════════════════════════════════
    // 6. Form Submission
    // ════════════════════════════════════════════════════
    form?.addEventListener('submit', function(e) {
        validateTimes();
        if (endTimeInput?.validationMessage) {
            e.preventDefault();
            endTimeInput.reportValidity();
            return;
        }
        
        if (submitBtn.disabled) {
            e.preventDefault();
            return;
        }
        
        if (statusSelect.value === 'cancelled') {
            e.preventDefault();
            
            Swal.fire({
                title: '{{ __("dashboard.lectures.edit.cancel_confirm_title") ?? "Cancel Lecture?" }}',
                text: '{{ __("dashboard.lectures.edit.cancel_confirm_text") ?? "Are you sure you want to cancel this lecture?" }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f59f00',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '{{ __("dashboard.lectures.edit.yes_cancel") ?? "Yes, cancel" }}',
                cancelButtonText: '{{ __("dashboard.lectures.edit.no_keep") ?? "No, keep it" }}',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) {
                    isSubmitting = true;
                    form.submit();
                }
            });
            return;
        }
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __("dashboard.lectures.edit.saving") ?? "Saving..." }}';
        isSubmitting = true;
    });
    
    // ════════════════════════════════════════════════════
    // 7. Restore Button State on Page Show
    // ════════════════════════════════════════════════════
    window.addEventListener('pageshow', function() {
        if (submitBtn?.disabled) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="ti ti-device-floppy me-2"></i>{{ __("dashboard.lectures.edit.save") }}';
            isSubmitting = false;
        }
    });
});
</script>
@endpush