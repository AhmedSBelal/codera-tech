<!-- resources/views/dashboard/lectures/attendance/index.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.attendance.index.title') . ' - ' . $lecture->group->code . ' #' . $lecture->lecture_number)
@section('page-pretitle', __('dashboard.lectures.attendance.index.management'))

@section('page-header')
  <!-- -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.lectures.show', $lecture->slug) }}" class="btn btn-ghost-secondary">
    <x-icon name="arrow-left" class="icon me-2" />
    {{ __('dashboard.lectures.attendance.index.back_to_lecture') }}
  </a>
@endsection

@section('content')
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
                  <x-icon name="book" class="icon" />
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
                $lectureStatus = $lecture->status instanceof \App\Enums\LectureStatus 
                    ? $lecture->status 
                    : \App\Enums\LectureStatus::tryFrom($lecture->status->value ?? $lecture->status);
              @endphp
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
        </div>
      </div>
    </div>
  </div>

  <!-- ═══════════════════════════════════════════════════
            Stats Cards
        ════════════════════════════════════════════════════ -->
  <div class="row row-deck row-cards mb-3">
    <div class="col-md-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-grow-1">
              <div class="text-truncate text-muted small">{{ __('dashboard.lectures.attendance.index.total_students') }}</div>
              <div class="h1 mb-0">{{ $stats['total'] }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-primary-lt text-primary">
                <x-icon name="users" class="icon" />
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
                <x-icon name="check" class="icon" />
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
                <x-icon name="clock" class="icon" />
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
                <x-icon name="x" class="icon" />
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
            Attendance Form
        ════════════════════════════════════════════════════ -->
  <div class="row row-deck row-cards mb-3">
    <div class="col-12">
      <form method="POST" action="{{ route('dashboard.lectures.attendance.store', $lecture->slug) }}"
        id="attendance-form" class="card">
        @csrf

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <x-icon name="clipboard-check" class="icon me-2" />
              {{ __('dashboard.lectures.attendance.index.attendance_records') }}
            </h3>
            <div class="card-actions">
              <button type="button" class="btn btn-sm btn-ghost-success" id="mark-all-present">
                <x-icon name="check" class="icon me-1" />
                {{ __('dashboard.lectures.attendance.index.mark_all_present') }}
              </button>
              <button type="button" class="btn btn-sm btn-ghost-danger" id="mark-all-absent">
                <x-icon name="x" class="icon me-1" />
                {{ __('dashboard.lectures.attendance.index.mark_all_absent') }}
              </button>
              {{-- ✅ زر Regenerate - type="button" عشان نتجنب nested forms --}}
              <button type="button" class="btn btn-sm btn-ghost-secondary ms-2" id="regenerate-btn">
                <x-icon name="refresh" class="icon me-1" />
                {{ __('dashboard.lectures.attendance.index.regenerate_records') }}
              </button>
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
                        <x-icon name="check" class="icon icon-sm text-success" />
                        {{ __('dashboard.lectures.attendance.index.present') }}
                      </th>
                      <th class="text-center" style="width: 10%;">
                        <x-icon name="clock" class="icon icon-sm text-warning" />
                        {{ __('dashboard.lectures.attendance.index.late') }}
                      </th>
                      <th class="text-center" style="width: 10%;">
                        <x-icon name="x" class="icon icon-sm text-danger" />
                        {{ __('dashboard.lectures.attendance.index.absent') }}
                      </th>
                      <th class="text-center" style="width: 10%;">
                        <x-icon name="shield-check" class="icon icon-sm text-info" />
                        {{ __('dashboard.lectures.attendance.index.excused') }}
                      </th>
                      <th style="width: 10%;">{{ __('dashboard.lectures.attendance.index.minutes_late') }}</th>
                      <th style="width: 18%;">{{ __('dashboard.lectures.attendance.index.notes') }}</th>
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
                              <span class="avatar avatar-sm me-2 bg-secondary-lt text-secondary">
                                <x-icon name="user" class="icon" />
                              </span>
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
                          </td>
                        </tr>
                      @endif
                    @endforeach
                  </tbody>
                </table>
              </div>
            @else
              <div class="text-center py-5">
                <x-icon name="users-off" class="icon icon-4x text-muted" />
                <p class="mt-3 text-muted">{{ __('dashboard.lectures.attendance.index.no_students') }}</p>
              </div>
            @endif
          </div>
          <div class="card-footer">
            <div class="d-flex justify-content-end">
              <button type="submit" class="btn btn-primary" id="submit-btn">
                <x-icon name="save" class="icon me-2" />
                {{ __('dashboard.lectures.attendance.index.save_attendance') }}
              </button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>

  {{-- ✅ Form الـ Regenerate منفصل بره الـ attendance-form --}}
  <form id="regenerate-form" action="{{ route('dashboard.lectures.attendance.regenerate', $lecture->slug) }}" method="POST" class="d-none">
    @csrf
  </form>
@endsection

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const form = document.getElementById('attendance-form');
      const submitBtn = document.getElementById('submit-btn');
      const regenerateForm = document.getElementById('regenerate-form');
      const regenerateBtn = document.getElementById('regenerate-btn');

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

      // ✅ Regenerate with SweetAlert2
      regenerateBtn?.addEventListener('click', function () {
        Swal.fire({
          title: '{{ __("dashboard.lectures.attendance.index.regenerate_confirm_title") ?? "إعادة إنشاء سجلات الحضور؟" }}',
          text: '{{ __("dashboard.lectures.attendance.index.regenerate_confirm_text") ?? "سيتم إضافة الطلاب الجدد فقط. السجلات الموجودة لن تتأثر." }}',
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#206bc4',
          cancelButtonColor: '#6c757d',
          confirmButtonText: '{{ __("dashboard.lectures.attendance.index.yes_regenerate") ?? "نعم، إعادة الإنشاء" }}',
          cancelButtonText: '{{ __("dashboard.lectures.attendance.index.cancel") ?? "إلغاء" }}',
          reverseButtons: true,
        }).then((result) => {
          if (result.isConfirmed) {
            // إظهار loading
            Swal.fire({
              title: '{{ __("dashboard.lectures.attendance.index.regenerating") ?? "جاري إعادة الإنشاء..." }}',
              allowOutsideClick: false,
              allowEscapeKey: false,
              didOpen: () => {
                Swal.showLoading();
              }
            });
            
            // Submit الـ form
            regenerateForm.submit();
          }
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