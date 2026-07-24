{{-- resources/views/dashboard/lectures/attendance/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.attendance.index.title') . ' - ' . $lecture->group->code . ' #' . $lecture->lecture_number)
@section('page-pretitle', __('dashboard.lectures.attendance.index.management'))

@section('page-header')
  <!-- -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.lectures.show', $lecture->slug) }}" class="btn btn-ghost-secondary">
    <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.lectures.attendance.index.back_to_lecture') }}
  </a>
@endsection

@section('content')
  <!-- ════════════════════════════════════════════════════
            Success/Error Messages
        ═══════════════════════════════════════════════════ -->
  {{-- @if(session('success'))
    <div class="alert alert-success alert-dismissible" role="alert">
      <i class="ti ti-check me-2"></i>{{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger alert-dismissible" role="alert">
      <i class="ti ti-alert-circle me-2"></i>{{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  @endif --}}

  <!-- ════════════════════════════════════════════════════
            Lecture Info Banner
        ════════════════════════════════════════════════════ -->
  <div class="row row-deck row-cards mb-3">
    <div class="col-12">
      <div class="card bg-dark">
        <div class="card-body">
          <div class="row align-items-center">
            <div class="col-md-6">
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
            <div class="col-md-6 text-md-end mt-2 mt-md-0">
              @php
                $statusColors = [
                  'scheduled' => 'primary',
                  'delivered' => 'success',
                  'cancelled' => 'danger',
                  'postponed' => 'warning',
                ];
              @endphp
              <span
                class="badge bg-{{ $statusColors[$lecture->status->value] ?? 'secondary' }}-lt text-{{ $statusColors[$lecture->status->value] ?? 'secondary' }}">
                {{ $lecture->status->label() }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════
            Stats Cards
        ════════════════════════════════════════════════════ -->
  <div class="row row-deck row-cards mb-3">
    <div class="col-md-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-grow-1">
              <div class="text-truncate text-muted small">{{ __('dashboard.lectures.attendance.index.total_students') }}
              </div>
              <div class="h1 mb-0">{{ $stats['total'] }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-light text-muted">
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
              <div class="text-truncate text-muted small">{{ __('dashboard.lectures.attendance.index.present') }}</div>
              <div class="h1 mb-0 text-success">{{ $stats['present'] }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-success-lt text-success">
                <i class="ti ti-check"></i>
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
              <div class="text-truncate text-muted small">{{ __('dashboard.lectures.attendance.index.late') }}</div>
              <div class="h1 mb-0 text-warning">{{ $stats['late'] }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-warning-lt text-warning">
                <i class="ti ti-clock"></i>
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
              <div class="text-truncate text-muted small">{{ __('dashboard.lectures.attendance.index.absent') }}</div>
              <div class="h1 mb-0 text-danger">{{ $stats['absent'] }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-danger-lt text-danger">
                <i class="ti ti-x"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════
            Attendance Rate Card
        ════════════════════════════════════════════════════ -->
  <div class="row row-deck row-cards mb-3">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <div class="row align-items-center">
            <div class="col-md-4">
              <div class="text-muted small">{{ __('dashboard.lectures.attendance.index.attendance_rate') }}</div>
              <div class="h1 mb-0">{{ $stats['attendance_rate'] }}%</div>
            </div>
            <div class="col-md-8">
              <div class="progress progress-sm">
                <div class="progress-bar bg-success" style="width: {{ $stats['attendance_rate'] }}%">
                  {{ $stats['attendance_rate'] }}%
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════
            Attendance Form (كل العمليات من هنا)
        ════════════════════════════════════════════════════ -->
  <div class="row row-deck row-cards mb-3">
    <div class="col-12">
      <form method="POST" action="{{ route('dashboard.lectures.attendance.store', $lecture->slug) }}"
        id="attendance-form" class="card">
        @csrf

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="ti ti-calendar-check me-2"></i>
              {{ __('dashboard.lectures.attendance.index.attendance_records') }}
            </h3>
            <div class="card-actions">
              <button type="button" class="btn btn-sm btn-ghost-success" id="mark-all-present">
                <i class="ti ti-check me-1"></i>{{ __('dashboard.lectures.attendance.index.mark_all_present') }}
              </button>
              <button type="button" class="btn btn-sm btn-ghost-danger" id="mark-all-absent">
                <i class="ti ti-x me-1"></i>{{ __('dashboard.lectures.attendance.index.mark_all_absent') }}
              </button>
              {{-- <form action="{{ route('dashboard.lectures.attendance.regenerate', $lecture->slug) }}" method="POST"
                class="d-inline ms-2">
                @csrf
                <button type="submit" class="btn btn-sm btn-ghost-secondary"
                  onclick="return confirm('{{ __('dashboard.lectures.attendance.index.confirm_regenerate') }}')">
                  <i class="ti ti-refresh me-1"></i>{{ __('dashboard.lectures.attendance.index.regenerate_records') }}
                </button>
              </form> --}}
            </div>
          </div>
          <div class="card-body">
            @if($students->count() > 0)
              <div class="table-responsive">
                <table class="table table-vcenter">
                  <thead>
                    <tr>
                      <th style="width: 22%;">{{ __('dashboard.lectures.attendance.index.student') }}</th>
                      <th class="text-center" style="width: 10%;">
                        <i class="ti ti-check text-success"></i> {{ __('dashboard.lectures.attendance.index.present') }}
                      </th>
                      <th class="text-center" style="width: 10%;">
                        <i class="ti ti-clock text-warning"></i> {{ __('dashboard.lectures.attendance.index.late') }}
                      </th>
                      <th class="text-center" style="width: 10%;">
                        <i class="ti ti-x text-danger"></i> {{ __('dashboard.lectures.attendance.index.absent') }}
                      </th>
                      <th class="text-center" style="width: 10%;">
                        <i class="ti ti-shield-check text-info"></i> {{ __('dashboard.lectures.attendance.index.excused') }}
                      </th>
                      <th style="width: 10%;">{{ __('dashboard.lectures.attendance.index.minutes_late') }}</th>
                      <th style="width: 18%;">{{ __('dashboard.lectures.attendance.index.notes') }}</th>
                      {{-- <th class="w-1">{{ __('dashboard.lectures.attendance.index.actions') }}</th> --}}
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($students as $member)
                      @if($member->student)
                        @php
                          $attendance = $attendanceMap[$member->student_id] ?? null;
                          $currentStatus = $attendance?->status?->value ?? 'absent';
                        @endphp
                        <tr>
                          <td>
                            <div class="d-flex align-items-center">
                              <span class="avatar avatar-sm me-2"
                                style="background-image: url({{ $member->student->avatar ?? asset('defaults/images/user-default.png') }})"></span>
                              <div>
                                <div class="fw-bold">{{ $member->student->name }}</div>
                                <small class="text-muted">{{ $member->student->email ?? '' }}</small>
                              </div>
                            </div>
                            <input type="hidden" name="attendances[{{ $loop->index }}][student_id]"
                              value="{{ $member->student_id }}">
                          </td>
                          <td class="text-center">
                            <input type="radio" name="attendances[{{ $loop->index }}][status]" value="present"
                              class="attendance-radio" {{ $currentStatus === 'present' ? 'checked' : '' }}>
                          </td>
                          <td class="text-center">
                            <input type="radio" name="attendances[{{ $loop->index }}][status]" value="late"
                              class="attendance-radio" {{ $currentStatus === 'late' ? 'checked' : '' }}>
                          </td>
                          <td class="text-center">
                            <input type="radio" name="attendances[{{ $loop->index }}][status]" value="absent"
                              class="attendance-radio" {{ $currentStatus === 'absent' ? 'checked' : '' }}>
                          </td>
                          <td class="text-center">
                            <input type="radio" name="attendances[{{ $loop->index }}][status]" value="excused"
                              class="attendance-radio" {{ $currentStatus === 'excused' ? 'checked' : '' }}>
                          </td>
                          <td>
                            <input type="number" class="form-control form-control-sm minutes-late-input"
                              name="attendances[{{ $loop->index }}][minutes_late]"
                              value="{{ $attendance?->minutes_late ?? '' }}" min="0" max="180" placeholder="0">
                          </td>
                          <td>
                            <textarea class="form-control form-control-sm notes-textarea"
                              name="attendances[{{ $loop->index }}][notes]" rows="2"
                              placeholder="{{ __('dashboard.lectures.attendance.index.optional') }}"
                              style="resize: vertical; min-height: 60px;">{{ $attendance?->notes ?? '' }}</textarea>
                          {{-- </td>
                          <td>
                            @if($attendance)
                              <form
                                action="{{ route('dashboard.lectures.attendance.destroy', [$lecture->slug, $attendance->id]) }}"
                                method="POST" class="d-inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-icon btn-ghost-danger"
                                  title="{{ __('dashboard.lectures.attendance.index.delete') }}" data-bs-toggle="tooltip">
                                  <i class="ti ti-trash"></i>
                                </button>
                              </form>
                            @endif
                          </td> --}}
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
            <div class="d-flex justify-content-end">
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
    document.addEventListener('DOMContentLoaded', function () {
      const form = document.getElementById('attendance-form');
      const submitBtn = document.getElementById('submit-btn');

      // Mark All Present
      document.getElementById('mark-all-present')?.addEventListener('click', function () {
        document.querySelectorAll('input[name*="[status]"][value="present"]').forEach(radio => {
          radio.checked = true;
        });
        document.querySelectorAll('.minutes-late-input').forEach(input => {
          input.value = '';
        });
      });

      // Mark All Absent
      document.getElementById('mark-all-absent')?.addEventListener('click', function () {
        document.querySelectorAll('input[name*="[status]"][value="absent"]').forEach(radio => {
          radio.checked = true;
        });
        document.querySelectorAll('.minutes-late-input').forEach(input => {
          input.value = '';
        });
      });

      // Form Submission
      form?.addEventListener('submit', function (e) {
        if (submitBtn.disabled) {
          e.preventDefault();
          return;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __("dashboard.lectures.attendance.index.saving") }}';
      });

      // Delete confirmation
      document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function (e) {
          e.preventDefault();
          Swal.fire({
            title: '{{ __("dashboard.lectures.attendance.index.delete_confirm_title") }}',
            text: '{{ __("dashboard.lectures.attendance.index.delete_confirm") }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '{{ __("dashboard.lectures.attendance.index.delete") }}',
            cancelButtonText: '{{ __("dashboard.lectures.attendance.index.cancel") }}',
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