{{-- resources/views/dashboard/lectures/attendance/create.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.attendance.index.mark_attendance') . ' - ' . $lecture->group->code . ' #' . $lecture->lecture_number)
@section('page-pretitle', __('dashboard.lectures.attendance.index.management'))

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.lectures.attendance.index', $lecture->slug) }}" class="btn btn-ghost-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.lectures.attendance.index.back') }}
    </a>
@endsection

@section('content')
    {{-- ════════════════════════════════════════════════════
        Lecture Info Banner
    ════════════════════════════════════════════════════ --}}
    <div class="row row-deck row-cards mb-3">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-lg bg-primary-lt text-primary me-3">
                            <i class="ti ti-book"></i>
                        </div>
                        <div>
                            <div class="fw-bold">{{ $lecture->group->code }} - {{ $lecture->group->course->title ?? '' }}</div>
                            <div class="text-muted small">
                                {{ __('dashboard.lectures.attendance.index.lecture') }} #{{ $lecture->lecture_number }} • 
                                {{ $lecture->date->format('d M Y') }} • 
                                {{ $lecture->time_range }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ════════════════════════════════════════════════════
        Attendance Form
    ════════════════════════════════════════════════════ --}}
    <div class="row row-deck row-cards mb-3">
        <div class="col-12">
            <form method="POST" action="{{ route('dashboard.lectures.attendance.store', $lecture->slug) }}" id="attendance-form">
                @csrf

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="ti ti-calendar-check me-2"></i>
                            {{ __('dashboard.lectures.attendance.index.mark_attendance') }}
                        </h3>
                        <div class="card-actions">
                            <button type="button" class="btn btn-sm btn-ghost-success" id="mark-all-present">
                                <i class="ti ti-check me-1"></i>{{ __('dashboard.lectures.attendance.index.mark_all_present') }}
                            </button>
                            <button type="button" class="btn btn-sm btn-ghost-danger" id="mark-all-absent">
                                <i class="ti ti-x me-1"></i>{{ __('dashboard.lectures.attendance.index.mark_all_absent') }}
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($students->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-vcenter">
                                    <thead>
                                        <tr>
                                            <th style="width: 25%;">{{ __('dashboard.lectures.attendance.index.student') }}</th>
                                            <th class="text-center" style="width: 15%;">
                                                <i class="ti ti-check text-success"></i> {{ __('dashboard.lectures.attendance.index.present') }}
                                            </th>
                                            <th class="text-center" style="width: 15%;">
                                                <i class="ti ti-clock text-warning"></i> {{ __('dashboard.lectures.attendance.index.late') }}
                                            </th>
                                            <th class="text-center" style="width: 15%;">
                                                <i class="ti ti-x text-danger"></i> {{ __('dashboard.lectures.attendance.index.absent') }}
                                            </th>
                                            <th class="text-center" style="width: 15%;">
                                                <i class="ti ti-shield-check text-info"></i> {{ __('dashboard.lectures.attendance.index.excused') }}
                                            </th>
                                            <th style="width: 15%;">{{ __('dashboard.lectures.attendance.index.minutes_late') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($students as $member)
                                            @if($member->student)
                                                @php
                                                    $existingAttendance = $lecture->attendances->where('student_id', $member->student_id)->first();
                                                    $currentStatus = $existingAttendance?->status?->value ?? 'absent';
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <span class="avatar avatar-sm me-2" 
                                                                  style="background-image: url({{ $member->student->avatar ?? asset('defaults/images/user-placeholder.jpg') }})"></span>
                                                            <div>
                                                                <div class="fw-bold">{{ $member->student->name }}</div>
                                                                <small class="text-muted">{{ $member->student->email ?? '' }}</small>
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
                                                        <input type="number" 
                                                               class="form-control form-control-sm minutes-late-input"
                                                               name="attendances[{{ $member->student_id }}][minutes_late]"
                                                               value="{{ $existingAttendance?->minutes_late ?? '' }}"
                                                               min="0" 
                                                               max="180"
                                                               placeholder="0">
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="ti ti-users-off display-1 text-muted"></i>
                                <p class="mt-3 text-muted">{{ __('dashboard.lectures.attendance.index.no_students') }}</p>
                            </div>
                        @endif
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dashboard.lectures.attendance.index', $lecture->slug) }}" class="btn btn-ghost-secondary">
                                <i class="ti ti-x me-2"></i>{{ __('dashboard.lectures.attendance.index.cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary" id="submit-btn">
                                <i class="ti ti-device-floppy me-2"></i>{{ __('dashboard.lectures.attendance.index.save_attendance') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('attendance-form');
            const submitBtn = document.getElementById('submit-btn');
            
            // Mark All Present
            document.getElementById('mark-all-present')?.addEventListener('click', function() {
                document.querySelectorAll('input[name*="[status]"][value="present"]').forEach(radio => {
                    radio.checked = true;
                });
                document.querySelectorAll('.minutes-late-input').forEach(input => {
                    input.value = '';
                });
            });
            
            // Mark All Absent
            document.getElementById('mark-all-absent')?.addEventListener('click', function() {
                document.querySelectorAll('input[name*="[status]"][value="absent"]').forEach(radio => {
                    radio.checked = true;
                });
                document.querySelectorAll('.minutes-late-input').forEach(input => {
                    input.value = '';
                });
            });
            
            // Form Submission
            form?.addEventListener('submit', function(e) {
                if (submitBtn.disabled) {
                    e.preventDefault();
                    return;
                }
                
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __("dashboard.lectures.attendance.index.saving") }}';
            });
        });
    </script>
@endpush