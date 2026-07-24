{{-- resources/views/dashboard/lectures/attendance/edit.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.attendance.edit.edit_attendance') . ' - ' . $attendance->student->name)
@section('page-pretitle', $lecture->group->code . ' #' . $lecture->lecture_number)

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.lectures.attendance.index', $lecture->slug) }}" class="btn btn-ghost-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.lectures.attendance.edit.back') }}
    </a>
@endsection

@section('content')
    <div class="row row-deck row-cards mb-3">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <span class="avatar avatar-lg me-3" 
                              style="background-image: url({{ $attendance->student->avatar ?? asset('defaults/images/user-placeholder.jpg') }})"></span>
                        <div>
                            <div class="fw-bold">{{ $attendance->student->name }}</div>
                            <div class="text-muted small">
                                {{ $lecture->group->code }} • {{ __('dashboard.lectures.attendance.edit.lecture') }} #{{ $lecture->lecture_number }} • 
                                {{ $lecture->date->format('d M Y') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row row-deck row-cards mb-3">
        <div class="col-md-8">
            <form method="POST" action="{{ route('dashboard.lectures.attendance.update', [$lecture->slug, $attendance->id]) }}">
                @csrf
                @method('PUT')

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="ti ti-edit me-2"></i>
                            {{ __('dashboard.lectures.attendance.edit.edit_attendance') }}
                        </h3>
                    </div>
                    <div class="card-body">
                        {{-- Status --}}
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.lectures.attendance.edit.status') }}</label>
                            <div class="row g-2">
                                <div class="col-md-3">
                                    <div class="form-check form-check-inline p-3 bg-light rounded w-100">
                                        <input class="form-check-input" type="radio" name="status" id="status-present" value="present" 
                                               {{ $attendance->status->value === 'present' ? 'checked' : '' }}>
                                        <label class="form-check-label w-100" for="status-present">
                                            <i class="ti ti-check text-success me-1"></i>
                                            {{ __('dashboard.lectures.attendance.edit.present') }}
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check form-check-inline p-3 bg-light rounded w-100">
                                        <input class="form-check-input" type="radio" name="status" id="status-late" value="late"
                                               {{ $attendance->status->value === 'late' ? 'checked' : '' }}>
                                        <label class="form-check-label w-100" for="status-late">
                                            <i class="ti ti-clock text-warning me-1"></i>
                                            {{ __('dashboard.lectures.attendance.edit.late') }}
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check form-check-inline p-3 bg-light rounded w-100">
                                        <input class="form-check-input" type="radio" name="status" id="status-absent" value="absent"
                                               {{ $attendance->status->value === 'absent' ? 'checked' : '' }}>
                                        <label class="form-check-label w-100" for="status-absent">
                                            <i class="ti ti-x text-danger me-1"></i>
                                            {{ __('dashboard.lectures.attendance.edit.absent') }}
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-check form-check-inline p-3 bg-light rounded w-100">
                                        <input class="form-check-input" type="radio" name="status" id="status-excused" value="excused"
                                               {{ $attendance->status->value === 'excused' ? 'checked' : '' }}>
                                        <label class="form-check-label w-100" for="status-excused">
                                            <i class="ti ti-shield-check text-info me-1"></i>
                                            {{ __('dashboard.lectures.attendance.edit.excused') }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('status')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Check-in Time --}}
                        <div class="mb-3">
                            <label for="check_in_time" class="form-label">{{ __('dashboard.lectures.attendance.edit.check_in_time') }}</label>
                            <input type="time" 
                                   class="form-control @error('check_in_time') is-invalid @enderror" 
                                   id="check_in_time" 
                                   name="check_in_time"
                                   value="{{ old('check_in_time', $attendance->check_in_time) }}">
                            @error('check_in_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Minutes Late --}}
                        <div class="mb-3">
                            <label for="minutes_late" class="form-label">{{ __('dashboard.lectures.attendance.edit.minutes_late') }}</label>
                            <input type="number" 
                                   class="form-control @error('minutes_late') is-invalid @enderror" 
                                   id="minutes_late" 
                                   name="minutes_late"
                                   value="{{ old('minutes_late', $attendance->minutes_late) }}"
                                   min="0" 
                                   max="180">
                            @error('minutes_late')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Notes --}}
                        <div class="mb-0">
                            <label for="notes" class="form-label">{{ __('dashboard.lectures.attendance.edit.notes') }}</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" 
                                      name="notes"
                                      rows="3">{{ old('notes', $attendance->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dashboard.lectures.attendance.index', $lecture->slug) }}" class="btn btn-ghost-secondary">
                                <i class="ti ti-x me-2"></i>{{ __('dashboard.lectures.attendance.edit.cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-2"></i>{{ __('dashboard.lectures.attendance.edit.save') }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- Sidebar --}}
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.lectures.attendance.edit.current_status') }}</h3>
                </div>
                <div class="card-body">
                    @php
                        $statusConfig = [
                            'present' => ['color' => 'success', 'icon' => 'check'],
                            'late' => ['color' => 'warning', 'icon' => 'clock'],
                            'absent' => ['color' => 'danger', 'icon' => 'x'],
                            'excused' => ['color' => 'info', 'icon' => 'shield-check'],
                        ];
                        $config = $statusConfig[$attendance->status->value] ?? $statusConfig['absent'];
                    @endphp
                    <div class="text-center mb-3">
                        <span class="badge bg-{{ $config['color'] }}-lt text-{{ $config['color'] }} fs-3 p-3">
                            <i class="ti ti-{{ $config['icon'] }} me-2"></i>
                            {{ $attendance->status->label() }}
                        </span>
                    </div>
                    <div class="datagrid">
                        <div class="datagrid-item">
                            <div class="datagrid-title">{{ __('dashboard.lectures.attendance.edit.check_in') }}</div>
                            <div class="datagrid-content">{{ $attendance->check_in_time ?? '-' }}</div>
                        </div>
                        <div class="datagrid-item">
                            <div class="datagrid-title">{{ __('dashboard.lectures.attendance.edit.minutes_late') }}</div>
                            <div class="datagrid-content">{{ $attendance->minutes_late > 0 ? $attendance->minutes_late . ' ' . __('dashboard.lectures.attendance.edit.minutes') : '-' }}</div>
                        </div>
                        <div class="datagrid-item">
                            <div class="datagrid-title">{{ __('dashboard.lectures.attendance.edit.marked_by') }}</div>
                            <div class="datagrid-content">{{ $attendance->markedByUser?->name ?? '-' }}</div>
                        </div>
                        <div class="datagrid-item">
                            <div class="datagrid-title">{{ __('dashboard.lectures.attendance.edit.updated_at') }}</div>
                            <div class="datagrid-content">{{ $attendance->updated_at?->diffForHumans() ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection