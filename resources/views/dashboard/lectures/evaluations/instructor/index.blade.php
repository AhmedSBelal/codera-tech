<!-- resources/views/dashboard/lectures/evaluations/instructor-evaluations/index.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.evaluations.instructors.index.instructor_evaluations') . ' - ' . $lecture->group->code . ' #' . $lecture->lecture_number)
@section('page-pretitle', __('dashboard.lectures.evaluations.instructors.index.instructor_evaluations'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#create-evaluation-modal">
    <x-icon name="plus" class="icon me-2" />
    {{ __('dashboard.lectures.evaluations.instructors.index.add_evaluation') }}
  </button>
  <a href="{{ route('dashboard.lectures.show', $lecture->slug) }}" class="btn btn-ghost-secondary">
    <x-icon name="arrow-left" class="icon me-2" />
    {{ __('dashboard.lectures.evaluations.instructors.index.back_to_lecture') }}
  </a>
@endsection

@section('content')
  <!-- ═══ Stats Cards ═══ -->
  <div class="row row-deck row-cards mb-3">
    <div class="col-md-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-grow-1">
              <div class="text-truncate">{{ __('dashboard.lectures.evaluations.instructors.index.evaluation_rate') }}</div>
              <div class="h1 mb-0 text-primary">{{ $stats['evaluation_rate'] }}%</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-primary-lt text-primary">
                <x-icon name="percentage" class="icon" />
              </div>
            </div>
          </div>
          <div class="mt-2 text-muted small">
            {{ $stats['evaluated'] }} / {{ $stats['total'] }} {{ __('dashboard.lectures.evaluations.instructors.index.evaluated') }}
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-grow-1">
              <div class="text-truncate">{{ __('dashboard.lectures.evaluations.instructors.index.avg_participation') }}</div>
              <div class="h1 mb-0 text-warning">{{ number_format($stats['avg_participation'], 1) }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-warning-lt text-warning">
                <x-icon name="users" class="icon" />
              </div>
            </div>
          </div>
          <div class="mt-2">
            @for($i = 1; $i <= 5; $i++)
              @if($i <= round($stats['avg_participation']))
                <x-icon name="star-filled" class="icon text-warning" />
              @else
                <x-icon name="star" class="icon text-muted" />
              @endif
            @endfor
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-grow-1">
              <div class="text-truncate">{{ __('dashboard.lectures.evaluations.instructors.index.avg_understanding') }}</div>
              <div class="h1 mb-0 text-info">{{ number_format($stats['avg_understanding'], 1) }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-info-lt text-info">
                <x-icon name="brain" class="icon" />
              </div>
            </div>
          </div>
          <div class="mt-2">
            @for($i = 1; $i <= 5; $i++)
              @if($i <= round($stats['avg_understanding']))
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
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-grow-1">
              <div class="text-truncate">{{ __('dashboard.lectures.evaluations.instructors.index.avg_homework') }}</div>
              <div class="h1 mb-0 text-success">{{ number_format($stats['avg_homework'], 1) }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-success-lt text-success">
                <x-icon name="clipboard-check" class="icon" />
              </div>
            </div>
          </div>
          <div class="mt-2">
            @for($i = 1; $i <= 5; $i++)
              @if($i <= round($stats['avg_homework']))
                <x-icon name="star-filled" class="icon text-success" />
              @else
                <x-icon name="star" class="icon text-muted" />
              @endif
            @endfor
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ═══ Evaluations Table ═══ -->
  <div class="row row-deck row-cards mb-3">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <x-icon name="user-check" class="icon me-2" />
            {{ __('dashboard.lectures.evaluations.instructors.index.instructor_evaluations_list') }}
          </h3>
        </div>
        <div class="card-body">
          @if($evaluations->count() > 0)
            <div class="table-responsive">
              <table class="table table-vcenter table-hover">
                <thead>
                  <tr>
                    <th>{{ __('dashboard.lectures.evaluations.instructors.index.student') }}</th>
                    <th class="text-center">{{ __('dashboard.lectures.evaluations.instructors.index.participation') }}</th>
                    <th class="text-center">{{ __('dashboard.lectures.evaluations.instructors.index.understanding') }}</th>
                    <th class="text-center">{{ __('dashboard.lectures.evaluations.instructors.index.homework') }}</th>
                    <th class="text-center">{{ __('dashboard.lectures.evaluations.instructors.index.performance') }}</th>
                    <th>{{ __('dashboard.lectures.evaluations.instructors.index.notes') }}</th>
                    <th class="w-1">{{ __('dashboard.lectures.evaluations.instructors.index.actions') }}</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($evaluations as $evaluation)
                    <tr>
                      <td>
                        @if($evaluation->student)
                          <div class="d-flex align-items-center">
                            <span class="avatar avatar-sm me-2 bg-secondary-lt text-secondary">
                              <x-icon name="user" class="icon" />
                            </span>
                            <div>
                              <div class="fw-bold">{{ $evaluation->student->name }}</div>
                              <small class="text-muted">{{ $evaluation->student->email ?? '' }}</small>
                            </div>
                          </div>
                        @else
                          <span class="text-muted">{{ __('dashboard.lectures.evaluations.instructors.index.student_deleted') }}</span>
                        @endif
                      </td>

                      <td class="text-center">
                        <div>
                          @for($i = 1; $i <= 5; $i++)
                            @if($i <= $evaluation->participation_score)
                              <x-icon name="star-filled" class="icon text-warning" style="font-size: 14px;" />
                            @else
                              <x-icon name="star" class="icon text-muted" style="font-size: 14px;" />
                            @endif
                          @endfor
                        </div>
                        <small class="text-muted">{{ $evaluation->participation_score }}/5</small>
                      </td>

                      <td class="text-center">
                        <div>
                          @for($i = 1; $i <= 5; $i++)
                            @if($i <= $evaluation->understanding_score)
                              <x-icon name="star-filled" class="icon text-info" style="font-size: 14px;" />
                            @else
                              <x-icon name="star" class="icon text-muted" style="font-size: 14px;" />
                            @endif
                          @endfor
                        </div>
                        <small class="text-muted">{{ $evaluation->understanding_score }}/5</small>
                      </td>

                      <td class="text-center">
                        <div>
                          @for($i = 1; $i <= 5; $i++)
                            @if($i <= $evaluation->homework_completion)
                              <x-icon name="star-filled" class="icon text-success" style="font-size: 14px;" />
                            @else
                              <x-icon name="star" class="icon text-muted" style="font-size: 14px;" />
                            @endif
                          @endfor
                        </div>
                        <small class="text-muted">{{ $evaluation->homework_completion }}/5</small>
                      </td>

                      <td class="text-center">
                        @php
                          $performanceColors = [
                              'excellent' => 'success',
                              'good' => 'info',
                              'average' => 'warning',
                              'below_average' => 'orange',
                              'poor' => 'danger',
                          ];
                          $performanceColor = $performanceColors[$evaluation->performance_level] ?? 'secondary';
                        @endphp
                        <span class="badge bg-{{ $performanceColor }}-lt text-{{ $performanceColor }}">
                          {{ __('dashboard.lectures.evaluations.instructors.index.performance_' . $evaluation->performance_level) }}
                        </span>
                        <br>
                        <small class="text-muted fw-bold">{{ $evaluation->average_score }}/5</small>
                      </td>

                      <td>
                        @if($evaluation->instructor_notes)
                          <span class="text-truncate d-block" style="max-width: 200px;"
                                title="{{ $evaluation->instructor_notes }}">
                            {{ Str::limit($evaluation->instructor_notes, 50) }}
                          </span>
                        @else
                          <span class="text-muted">-</span>
                        @endif
                      </td>

                      <td>
                        <div class="btn-list flex-nowrap">
                          <!-- View Button (Modal) -->
                          <button type="button" class="btn btn-sm btn-icon btn-ghost-secondary view-evaluation-btn"
                                  data-evaluation-id="{{ $evaluation->id }}"
                                  data-student-name="{{ $evaluation->student->name ?? '-' }}"
                                  data-student-email="{{ $evaluation->student->email ?? '' }}"
                                  data-participation="{{ $evaluation->participation_score }}"
                                  data-understanding="{{ $evaluation->understanding_score }}"
                                  data-homework="{{ $evaluation->homework_completion }}"
                                  data-notes="{{ $evaluation->instructor_notes }}"
                                  data-performance="{{ $evaluation->performance_level }}"
                                  data-average="{{ $evaluation->average_score }}"
                                  data-created-at="{{ $evaluation->created_at->format('d M Y - H:i') }}"
                                  data-created-diff="{{ $evaluation->created_at->diffForHumans() }}"
                                  title="{{ __('dashboard.lectures.evaluations.instructors.index.view') }}">
                            <x-icon name="eye" class="icon" />
                          </button>

                          <!-- Edit Button (Modal) -->
                          <button type="button" class="btn btn-sm btn-icon btn-ghost-primary edit-evaluation-btn"
                                  data-evaluation-id="{{ $evaluation->id }}"
                                  data-participation="{{ $evaluation->participation_score }}"
                                  data-understanding="{{ $evaluation->understanding_score }}"
                                  data-homework="{{ $evaluation->homework_completion }}"
                                  data-notes="{{ $evaluation->instructor_notes }}"
                                  title="{{ __('dashboard.lectures.evaluations.instructors.index.edit') }}">
                            <x-icon name="edit" class="icon" />
                          </button>
                        </div>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <div class="text-center py-5">
              <x-icon name="user-off" class="icon icon-4x text-muted" />
              <p class="mt-3 text-muted">{{ __('dashboard.lectures.evaluations.instructors.index.no_evaluations') }}</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════
            Create Evaluation Modal
        ════════════════════════════════════════════════════ -->
  <div class="modal modal-blur fade" id="create-evaluation-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <form id="create-evaluation-form" method="POST" action="{{ route('dashboard.lectures.instructor-evaluations.store', $lecture->slug) }}">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">
              <x-icon name="plus" class="icon me-2" />
              {{ __('dashboard.lectures.evaluations.instructors.index.create_evaluation') }}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <!-- Student Selection -->
            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.instructors.index.student') }}</label>
              <select name="student_id" class="form-select" required>
                <option value="">{{ __('dashboard.lectures.evaluations.instructors.index.select_student') }}</option>
                @foreach($pendingStudents as $member)
                  @if($member->student)
                    <option value="{{ $member->student_id }}">
                      {{ $member->student->name }}
                    </option>
                  @endif
                @endforeach
              </select>
              @if($pendingStudents->isEmpty())
                <div class="form-text text-warning">
                  <x-icon name="alert-circle" class="icon icon-sm me-1" />
                  {{ __('dashboard.lectures.evaluations.instructors.index.all_students_evaluated') }}
                </div>
              @endif
            </div>

            <!-- Scores -->
            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.instructors.index.participation') }}</label>
              <div class="d-flex align-items-center gap-3">
                @for($i = 1; $i <= 5; $i++)
                  <label class="form-check form-check-inline">
                    <input type="radio" name="participation_score" value="{{ $i }}" class="form-check-input" required>
                    <span class="form-check-label">
                      <x-icon name="star" class="icon text-warning" />
                    </span>
                  </label>
                @endfor
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.instructors.index.understanding') }}</label>
              <div class="d-flex align-items-center gap-3">
                @for($i = 1; $i <= 5; $i++)
                  <label class="form-check form-check-inline">
                    <input type="radio" name="understanding_score" value="{{ $i }}" class="form-check-input" required>
                    <span class="form-check-label">
                      <x-icon name="star" class="icon text-info" />
                    </span>
                  </label>
                @endfor
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.instructors.index.homework') }}</label>
              <div class="d-flex align-items-center gap-3">
                @for($i = 1; $i <= 5; $i++)
                  <label class="form-check form-check-inline">
                    <input type="radio" name="homework_completion" value="{{ $i }}" class="form-check-input" required>
                    <span class="form-check-label">
                      <x-icon name="star" class="icon text-success" />
                    </span>
                  </label>
                @endfor
              </div>
            </div>

            <!-- Notes (required) -->
            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.instructors.index.notes') }}</label>
              <textarea name="instructor_notes" class="form-control" rows="4" required
                        placeholder="{{ __('dashboard.lectures.evaluations.instructors.index.notes_placeholder') }}"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">
              {{ __('dashboard.lectures.evaluations.instructors.index.cancel') }}
            </button>
            <button type="submit" class="btn btn-primary">
              <x-icon name="check" class="icon me-2" />
              {{ __('dashboard.lectures.evaluations.instructors.index.save_evaluation') }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════
            Edit Evaluation Modal
        ════════════════════════════════════════════════════ -->
  <div class="modal modal-blur fade" id="edit-evaluation-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <form id="edit-evaluation-form" method="POST" action="">
          @csrf
          @method('PUT')
          <div class="modal-header">
            <h5 class="modal-title">
              <x-icon name="edit" class="icon me-2" />
              {{ __('dashboard.lectures.evaluations.instructors.index.edit_evaluation') }}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <!-- Scores -->
            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.instructors.index.participation') }}</label>
              <div class="d-flex align-items-center gap-3">
                @for($i = 1; $i <= 5; $i++)
                  <label class="form-check form-check-inline">
                    <input type="radio" name="participation_score" value="{{ $i }}" class="form-check-input edit-score" required>
                    <span class="form-check-label">
                      <x-icon name="star" class="icon text-warning" />
                    </span>
                  </label>
                @endfor
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.instructors.index.understanding') }}</label>
              <div class="d-flex align-items-center gap-3">
                @for($i = 1; $i <= 5; $i++)
                  <label class="form-check form-check-inline">
                    <input type="radio" name="understanding_score" value="{{ $i }}" class="form-check-input edit-score" required>
                    <span class="form-check-label">
                      <x-icon name="star" class="icon text-info" />
                    </span>
                  </label>
                @endfor
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.instructors.index.homework') }}</label>
              <div class="d-flex align-items-center gap-3">
                @for($i = 1; $i <= 5; $i++)
                  <label class="form-check form-check-inline">
                    <input type="radio" name="homework_completion" value="{{ $i }}" class="form-check-input edit-score" required>
                    <span class="form-check-label">
                      <x-icon name="star" class="icon text-success" />
                    </span>
                  </label>
                @endfor
              </div>
            </div>

            <!-- Notes -->
            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.instructors.index.notes') }}</label>
              <textarea name="instructor_notes" class="form-control" rows="4" required
                        placeholder="{{ __('dashboard.lectures.evaluations.instructors.index.notes_placeholder') }}"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">
              {{ __('dashboard.lectures.evaluations.instructors.index.cancel') }}
            </button>
            <button type="submit" class="btn btn-primary">
              <x-icon name="check" class="icon me-2" />
              {{ __('dashboard.lectures.evaluations.instructors.index.update_evaluation') }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════
            View Evaluation Modal
        ════════════════════════════════════════════════════ -->
  <div class="modal modal-blur fade" id="view-evaluation-modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">
            <x-icon name="eye" class="icon me-2" />
            {{ __('dashboard.lectures.evaluations.instructors.index.evaluation_details') }}
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <!-- Student Info -->
          <div class="d-flex align-items-center mb-4 p-3 bg-light-lt rounded">
            <div class="avatar avatar-lg me-3 bg-primary-lt text-primary">
              <x-icon name="user" class="icon" />
            </div>
            <div>
              <h5 class="mb-1" id="view-student-name">-</h5>
              <div class="text-muted" id="view-student-email">-</div>
            </div>
          </div>

          <!-- Scores -->
          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <div class="p-3 bg-light-lt rounded">
                <div class="text-muted small mb-2">{{ __('dashboard.lectures.evaluations.instructors.index.participation') }}</div>
                <div class="d-flex align-items-center gap-2">
                  <div id="view-participation-stars"></div>
                  <span class="fw-bold" id="view-participation-score">0/5</span>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="p-3 bg-light-lt rounded">
                <div class="text-muted small mb-2">{{ __('dashboard.lectures.evaluations.instructors.index.understanding') }}</div>
                <div class="d-flex align-items-center gap-2">
                  <div id="view-understanding-stars"></div>
                  <span class="fw-bold" id="view-understanding-score">0/5</span>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="p-3 bg-light-lt rounded">
                <div class="text-muted small mb-2">{{ __('dashboard.lectures.evaluations.instructors.index.homework') }}</div>
                <div class="d-flex align-items-center gap-2">
                  <div id="view-homework-stars"></div>
                  <span class="fw-bold" id="view-homework-score">0/5</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Performance Level -->
          <div class="mb-4">
            <div class="text-muted small mb-2">{{ __('dashboard.lectures.evaluations.instructors.index.performance') }}</div>
            <div id="view-performance"></div>
          </div>

          <!-- Notes -->
          <div class="mb-4">
            <div class="text-muted small mb-2">{{ __('dashboard.lectures.evaluations.instructors.index.notes') }}</div>
            <div class="p-3 bg-light-lt rounded">
              <p class="mb-0" id="view-notes">-</p>
            </div>
          </div>

          <!-- Meta Info -->
          <div class="border-top pt-3">
            <div class="text-muted small">{{ __('dashboard.lectures.evaluations.instructors.index.evaluated_at') }}</div>
            <div class="fw-bold" id="view-created-at">-</div>
            <small class="text-muted" id="view-created-diff">-</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">
            {{ __('dashboard.lectures.evaluations.instructors.index.close') }}
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Hidden trigger buttons for View/Edit modals (avoids needing window.bootstrap) -->
  <button type="button" class="d-none" id="editEvaluationModalTrigger" data-bs-toggle="modal" data-bs-target="#edit-evaluation-modal"></button>
  <button type="button" class="d-none" id="viewEvaluationModalTrigger" data-bs-toggle="modal" data-bs-target="#view-evaluation-modal"></button>
@endsection

@push('js')
  <script>
    // base URL بدون id، هيتحط الرقم الحقيقي مكان PLACEHOLDER في الـ JS
    const editEvaluationBaseUrl = "{{ route('dashboard.lectures.instructor-evaluations.update', [$lecture->slug, 'PLACEHOLDER']) }}";

    document.addEventListener('DOMContentLoaded', function () {
      // ════════════════════════════════════════════════════
      // Create Evaluation Form
      // ════════════════════════════════════════════════════
      const createForm = document.getElementById('create-evaluation-form');

      createForm?.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch(this.action, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
          },
          body: formData
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            Swal.fire({
              icon: 'success',
              title: '{{ __("dashboard.lectures.evaluations.instructors.index.success") }}',
              text: data.message,
              timer: 2000,
              showConfirmButton: false
            }).then(() => {
              location.reload();
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: '{{ __("dashboard.lectures.evaluations.instructors.index.error") }}',
              text: data.message
            });
          }
        })
        .catch(error => {
          Swal.fire({
            icon: 'error',
            title: '{{ __("dashboard.lectures.evaluations.instructors.index.error") }}',
            text: '{{ __("dashboard.lectures.evaluations.instructors.index.something_went_wrong") }}'
          });
        });
      });

      // ════════════════════════════════════════════════════
      // Edit Evaluation Modal
      // ════════════════════════════════════════════════════
      const editForm = document.getElementById('edit-evaluation-form');

      // دالة آمنة: بتحدد الـ radio بس لو موجود فعلًا بالقيمة دي
      function setRadioIfExists(form, name, value) {
        const input = form.querySelector(`input[name="${name}"][value="${value}"]`);
        if (input) {
          input.checked = true;
        }
      }

      document.querySelectorAll('.edit-evaluation-btn').forEach(btn => {
        btn.addEventListener('click', function () {
          const evaluationId = this.dataset.evaluationId;
          const participation = this.dataset.participation;
          const understanding = this.dataset.understanding;
          const homework = this.dataset.homework;
          const notes = this.dataset.notes;

          // استبدال الـ placeholder برقم التقييم الحقيقي
          editForm.action = editEvaluationBaseUrl.replace('PLACEHOLDER', evaluationId);

          // تحديد الدرجات بأمان
          setRadioIfExists(editForm, 'participation_score', participation);
          setRadioIfExists(editForm, 'understanding_score', understanding);
          setRadioIfExists(editForm, 'homework_completion', homework);

          // Set notes
          editForm.querySelector('textarea[name="instructor_notes"]').value = notes;

          // فتح المودال عن طريق الزرار المخفي
          document.getElementById('editEvaluationModalTrigger').click();
        });
      });

      editForm?.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch(this.action, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-HTTP-Method-Override': 'PUT',
            'Accept': 'application/json',
          },
          body: formData
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            Swal.fire({
              icon: 'success',
              title: '{{ __("dashboard.lectures.evaluations.instructors.index.success") }}',
              text: data.message,
              timer: 2000,
              showConfirmButton: false
            }).then(() => {
              location.reload();
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: '{{ __("dashboard.lectures.evaluations.instructors.index.error") }}',
              text: data.message
            });
          }
        })
        .catch(error => {
          Swal.fire({
            icon: 'error',
            title: '{{ __("dashboard.lectures.evaluations.instructors.index.error") }}',
            text: '{{ __("dashboard.lectures.evaluations.instructors.index.something_went_wrong") }}'
          });
        });
      });

      // ════════════════════════════════════════════════════
      // View Evaluation Modal
      // ════════════════════════════════════════════════════
      document.querySelectorAll('.view-evaluation-btn').forEach(btn => {
        btn.addEventListener('click', function () {
          const studentName = this.dataset.studentName;
          const studentEmail = this.dataset.studentEmail;
          const participation = parseInt(this.dataset.participation);
          const understanding = parseInt(this.dataset.understanding);
          const homework = parseInt(this.dataset.homework);
          const notes = this.dataset.notes;
          const performance = this.dataset.performance;
          const average = this.dataset.average;
          const createdAt = this.dataset.createdAt;
          const createdDiff = this.dataset.createdDiff;

          // Set student info
          document.getElementById('view-student-name').textContent = studentName;
          document.getElementById('view-student-email').textContent = studentEmail;

          // Set scores with stars
          document.getElementById('view-participation-score').textContent = `${participation}/5`;
          document.getElementById('view-participation-stars').innerHTML = generateStars(participation, 'warning');

          document.getElementById('view-understanding-score').textContent = `${understanding}/5`;
          document.getElementById('view-understanding-stars').innerHTML = generateStars(understanding, 'info');

          document.getElementById('view-homework-score').textContent = `${homework}/5`;
          document.getElementById('view-homework-stars').innerHTML = generateStars(homework, 'success');

          // Set performance badge
          const performanceColors = {
            excellent: 'success',
            good: 'info',
            average: 'warning',
            below_average: 'orange',
            poor: 'danger',
          };
          const performanceLabels = {
            excellent: '{{ __("dashboard.lectures.evaluations.instructors.index.performance_excellent") }}',
            good: '{{ __("dashboard.lectures.evaluations.instructors.index.performance_good") }}',
            average: '{{ __("dashboard.lectures.evaluations.instructors.index.performance_average") }}',
            below_average: '{{ __("dashboard.lectures.evaluations.instructors.index.performance_below_average") }}',
            poor: '{{ __("dashboard.lectures.evaluations.instructors.index.performance_poor") }}',
          };
          const color = performanceColors[performance] || 'secondary';
          const label = performanceLabels[performance] || performance;
          document.getElementById('view-performance').innerHTML = `
            <span class="badge bg-${color}-lt text-${color}">${label}</span>
            <span class="ms-2 fw-bold">${average}/5</span>
          `;

          // Set notes
          document.getElementById('view-notes').textContent = notes || '-';

          // Set meta
          document.getElementById('view-created-at').textContent = createdAt;
          document.getElementById('view-created-diff').textContent = createdDiff;

          // فتح المودال عن طريق الزرار المخفي
          document.getElementById('viewEvaluationModalTrigger').click();
        });
      });

      // Helper function to generate stars
      function generateStars(count, color) {
        let stars = '';
        for (let i = 1; i <= 5; i++) {
          if (i <= count) {
            stars += `<i class="ti ti-star-filled text-${color}" style="font-size: 14px;"></i>`;
          } else {
            stars += `<i class="ti ti-star text-muted" style="font-size: 14px;"></i>`;
          }
        }
        return stars;
      }
    });
  </script>
@endpush