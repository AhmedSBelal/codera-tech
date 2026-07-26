<!-- resources/views/dashboard/lectures/evaluations/student-evaluations/index.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.evaluations.students.index.student_evaluations') . ' - ' . $lecture->group->code . ' #' . $lecture->lecture_number)
@section('page-pretitle', __('dashboard.lectures.evaluations.students.index.student_evaluations'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#create-evaluation-modal">
    <x-icon name="plus" class="icon me-2" />
    {{ __('dashboard.lectures.evaluations.students.index.add_evaluation') }}
  </button>
  <a href="{{ route('dashboard.lectures.show', $lecture->slug) }}" class="btn btn-ghost-secondary">
    <x-icon name="arrow-left" class="icon me-2" />
    {{ __('dashboard.lectures.evaluations.students.index.back_to_lecture') }}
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
              <div class="text-truncate">{{ __('dashboard.lectures.evaluations.students.index.submission_rate') }}</div>
              <div class="h1 mb-0 text-primary">{{ $stats['submission_rate'] }}%</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-primary-lt text-primary">
                <x-icon name="percentage" class="icon" />
              </div>
            </div>
          </div>
          <div class="mt-2 text-muted small">
            {{ $stats['submitted'] }} / {{ $stats['total'] }} {{ __('dashboard.lectures.evaluations.students.index.submitted') }}
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-grow-1">
              <div class="text-truncate">{{ __('dashboard.lectures.evaluations.students.index.avg_clarity') }}</div>
              <div class="h1 mb-0 text-warning">{{ number_format($stats['avg_clarity'], 1) }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-warning-lt text-warning">
                <x-icon name="eye" class="icon" />
              </div>
            </div>
          </div>
          <div class="mt-2">
            @for($i = 1; $i <= 5; $i++)
              @if($i <= round($stats['avg_clarity']))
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
              <div class="text-truncate">{{ __('dashboard.lectures.evaluations.students.index.avg_engagement') }}</div>
              <div class="h1 mb-0 text-info">{{ number_format($stats['avg_engagement'], 1) }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-info-lt text-info">
                <x-icon name="users" class="icon" />
              </div>
            </div>
          </div>
          <div class="mt-2">
            @for($i = 1; $i <= 5; $i++)
              @if($i <= round($stats['avg_engagement']))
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
              <div class="text-truncate">{{ __('dashboard.lectures.evaluations.students.index.avg_overall') }}</div>
              <div class="h1 mb-0 text-success">{{ number_format($stats['avg_overall'], 1) }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-success-lt text-success">
                <x-icon name="heart" class="icon" />
              </div>
            </div>
          </div>
          <div class="mt-2">
            @for($i = 1; $i <= 5; $i++)
              @if($i <= round($stats['avg_overall']))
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
            <x-icon name="star" class="icon me-2" />
            {{ __('dashboard.lectures.evaluations.students.index.student_evaluations_list') }}
          </h3>
        </div>
        <div class="card-body">
          @if($evaluations->count() > 0)
            <div class="table-responsive">
              <table class="table table-vcenter table-hover">
                <thead>
                  <tr>
                    <th>{{ __('dashboard.lectures.evaluations.students.index.student') }}</th>
                    <th class="text-center">{{ __('dashboard.lectures.evaluations.students.index.clarity') }}</th>
                    <th class="text-center">{{ __('dashboard.lectures.evaluations.students.index.engagement') }}</th>
                    <th class="text-center">{{ __('dashboard.lectures.evaluations.students.index.time_management') }}</th>
                    <th class="text-center">{{ __('dashboard.lectures.evaluations.students.index.overall') }}</th>
                    <th>{{ __('dashboard.lectures.evaluations.students.index.feedback') }}</th>
                    <th class="text-center">{{ __('dashboard.lectures.evaluations.students.index.status') }}</th>
                    <th class="w-1">{{ __('dashboard.lectures.evaluations.students.index.actions') }}</th>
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
                          <span class="text-muted">{{ __('dashboard.lectures.evaluations.students.index.student_deleted') }}</span>
                        @endif
                      </td>

                      @if($evaluation->submitted_at)
                        <td class="text-center">
                          <div>
                            @for($i = 1; $i <= 5; $i++)
                              @if($i <= $evaluation->clarity_score)
                                <x-icon name="star-filled" class="icon text-warning" style="font-size: 14px;" />
                              @else
                                <x-icon name="star" class="icon text-muted" style="font-size: 14px;" />
                              @endif
                            @endfor
                          </div>
                          <small class="text-muted">{{ $evaluation->clarity_score }}/5</small>
                        </td>
                        <td class="text-center">
                          <div>
                            @for($i = 1; $i <= 5; $i++)
                              @if($i <= $evaluation->engagement_score)
                                <x-icon name="star-filled" class="icon text-info" style="font-size: 14px;" />
                              @else
                                <x-icon name="star" class="icon text-muted" style="font-size: 14px;" />
                              @endif
                            @endfor
                          </div>
                          <small class="text-muted">{{ $evaluation->engagement_score }}/5</small>
                        </td>
                        <td class="text-center">
                          <div>
                            @for($i = 1; $i <= 5; $i++)
                              @if($i <= $evaluation->time_management_score)
                                <x-icon name="star-filled" class="icon text-success" style="font-size: 14px;" />
                              @else
                                <x-icon name="star" class="icon text-muted" style="font-size: 14px;" />
                              @endif
                            @endfor
                          </div>
                          <small class="text-muted">{{ $evaluation->time_management_score }}/5</small>
                        </td>
                        <td class="text-center">
                          <div>
                            @for($i = 1; $i <= 5; $i++)
                              @if($i <= $evaluation->overall_satisfaction)
                                <x-icon name="star-filled" class="icon text-danger" style="font-size: 14px;" />
                              @else
                                <x-icon name="star" class="icon text-muted" style="font-size: 14px;" />
                              @endif
                            @endfor
                          </div>
                          <small class="text-muted fw-bold">{{ $evaluation->overall_satisfaction }}/5</small>
                        </td>
                        <td>
                          @if($evaluation->student_feedback)
                            <span class="text-truncate d-block" style="max-width: 200px;" 
                                  title="{{ $evaluation->student_feedback }}">
                              {{ Str::limit($evaluation->student_feedback, 50) }}
                            </span>
                          @else
                            <span class="text-muted">-</span>
                          @endif
                        </td>
                        <td class="text-center">
                          <span class="badge bg-success-lt text-success">
                            <x-icon name="check" class="icon icon-sm me-1" />
                            {{ __('dashboard.lectures.evaluations.students.index.submitted') }}
                          </span>
                          <br>
                          <small class="text-muted">{{ $evaluation->submitted_at->diffForHumans() }}</small>
                        </td>
                      @else
                        <td colspan="4" class="text-center text-muted">-</td>
                        <td>-</td>
                        <td class="text-center">
                          <span class="badge bg-secondary-lt text-secondary">
                            <x-icon name="clock" class="icon icon-sm me-1" />
                            {{ __('dashboard.lectures.evaluations.students.index.pending') }}
                          </span>
                        </td>
                      @endif

                      <td>
                        <div class="btn-list flex-nowrap">
                          <!-- View Button (Modal) -->
                          <button type="button" class="btn btn-sm btn-icon btn-ghost-secondary view-evaluation-btn"
                                  data-evaluation-id="{{ $evaluation->id }}"
                                  data-student-name="{{ $evaluation->student->name ?? '-' }}"
                                  data-student-email="{{ $evaluation->student->email ?? '' }}"
                                  data-clarity="{{ $evaluation->clarity_score ?? 0 }}"
                                  data-engagement="{{ $evaluation->engagement_score ?? 0 }}"
                                  data-time-management="{{ $evaluation->time_management_score ?? 0 }}"
                                  data-overall="{{ $evaluation->overall_satisfaction ?? 0 }}"
                                  data-feedback="{{ $evaluation->student_feedback ?? '' }}"
                                  data-submitted-at="{{ $evaluation->submitted_at ? $evaluation->submitted_at->format('d M Y - H:i') : '' }}"
                                  data-submitted-diff="{{ $evaluation->submitted_at ? $evaluation->submitted_at->diffForHumans() : '' }}"
                                  data-is-submitted="{{ $evaluation->submitted_at ? '1' : '0' }}"
                                  title="{{ __('dashboard.lectures.evaluations.students.index.view') }}">
                            <x-icon name="eye" class="icon" />
                          </button>

                          <!-- Edit Button (Modal) -->
                            <button type="button" class="btn btn-sm btn-icon btn-ghost-primary edit-evaluation-btn"
                                    data-evaluation-id="{{ $evaluation->id }}"
                                    data-clarity="{{ $evaluation->clarity_score }}"
                                    data-engagement="{{ $evaluation->engagement_score }}"
                                    data-time-management="{{ $evaluation->time_management_score }}"
                                    data-overall="{{ $evaluation->overall_satisfaction }}"
                                    data-feedback="{{ $evaluation->student_feedback ?? '' }}"
                                    title="{{ __('dashboard.lectures.evaluations.students.index.edit') }}">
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
              <x-icon name="star-off" class="icon icon-4x text-muted" />
              <p class="mt-3 text-muted">{{ __('dashboard.lectures.evaluations.students.index.no_evaluations') }}</p>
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
        <form id="create-evaluation-form" method="POST" action="{{ route('dashboard.lectures.student-evaluations.store', $lecture->slug) }}">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">
              <x-icon name="plus" class="icon me-2" />
              {{ __('dashboard.lectures.evaluations.students.index.create_evaluation') }}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <!-- Student Selection -->
            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.students.index.student') }}</label>
              <select name="student_id" class="form-select" required>
                <option value="">{{ __('dashboard.lectures.evaluations.students.index.select_student') }}</option>
                @foreach($students as $member)
                  @if($member->student)
                    <option value="{{ $member->student_id }}">
                      {{ $member->student->name }}
                    </option>
                  @endif
                @endforeach
              </select>
            </div>

            <!-- Scores -->
            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.students.index.clarity') }}</label>
              <div class="d-flex align-items-center gap-3">
                @for($i = 1; $i <= 5; $i++)
                  <label class="form-check form-check-inline">
                    <input type="radio" name="clarity_score" value="{{ $i }}" class="form-check-input" required>
                    <span class="form-check-label">
                      <x-icon name="star" class="icon text-warning" />
                    </span>
                  </label>
                @endfor
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.students.index.engagement') }}</label>
              <div class="d-flex align-items-center gap-3">
                @for($i = 1; $i <= 5; $i++)
                  <label class="form-check form-check-inline">
                    <input type="radio" name="engagement_score" value="{{ $i }}" class="form-check-input" required>
                    <span class="form-check-label">
                      <x-icon name="star" class="icon text-info" />
                    </span>
                  </label>
                @endfor
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.students.index.time_management') }}</label>
              <div class="d-flex align-items-center gap-3">
                @for($i = 1; $i <= 5; $i++)
                  <label class="form-check form-check-inline">
                    <input type="radio" name="time_management_score" value="{{ $i }}" class="form-check-input" required>
                    <span class="form-check-label">
                      <x-icon name="star" class="icon text-success" />
                    </span>
                  </label>
                @endfor
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.students.index.overall') }}</label>
              <div class="d-flex align-items-center gap-3">
                @for($i = 1; $i <= 5; $i++)
                  <label class="form-check form-check-inline">
                    <input type="radio" name="overall_satisfaction" value="{{ $i }}" class="form-check-input" required>
                    <span class="form-check-label">
                      <x-icon name="star" class="icon text-danger" />
                    </span>
                  </label>
                @endfor
              </div>
            </div>

            <!-- Feedback -->
            <div class="mb-3">
              <label class="form-label">{{ __('dashboard.lectures.evaluations.students.index.feedback') }}</label>
              <textarea name="student_feedback" class="form-control" rows="4" placeholder="{{ __('dashboard.lectures.evaluations.students.index.feedback_placeholder') }}"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">
              {{ __('dashboard.lectures.evaluations.students.index.cancel') }}
            </button>
            <button type="submit" class="btn btn-primary">
              <x-icon name="check" class="icon me-2" />
              {{ __('dashboard.lectures.evaluations.students.index.save_evaluation') }}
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
              {{ __('dashboard.lectures.evaluations.students.index.edit_evaluation') }}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <!-- Scores -->
            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.students.index.clarity') }}</label>
              <div class="d-flex align-items-center gap-3">
                @for($i = 1; $i <= 5; $i++)
                  <label class="form-check form-check-inline">
                    <input type="radio" name="clarity_score" value="{{ $i }}" class="form-check-input edit-score" required>
                    <span class="form-check-label">
                      <x-icon name="star" class="icon text-warning" />
                    </span>
                  </label>
                @endfor
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.students.index.engagement') }}</label>
              <div class="d-flex align-items-center gap-3">
                @for($i = 1; $i <= 5; $i++)
                  <label class="form-check form-check-inline">
                    <input type="radio" name="engagement_score" value="{{ $i }}" class="form-check-input edit-score" required>
                    <span class="form-check-label">
                      <x-icon name="star" class="icon text-info" />
                    </span>
                  </label>
                @endfor
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.students.index.time_management') }}</label>
              <div class="d-flex align-items-center gap-3">
                @for($i = 1; $i <= 5; $i++)
                  <label class="form-check form-check-inline">
                    <input type="radio" name="time_management_score" value="{{ $i }}" class="form-check-input edit-score" required>
                    <span class="form-check-label">
                      <x-icon name="star" class="icon text-success" />
                    </span>
                  </label>
                @endfor
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.lectures.evaluations.students.index.overall') }}</label>
              <div class="d-flex align-items-center gap-3">
                @for($i = 1; $i <= 5; $i++)
                  <label class="form-check form-check-inline">
                    <input type="radio" name="overall_satisfaction" value="{{ $i }}" class="form-check-input edit-score" required>
                    <span class="form-check-label">
                      <x-icon name="star" class="icon text-danger" />
                    </span>
                  </label>
                @endfor
              </div>
            </div>

            <!-- Feedback -->
            <div class="mb-3">
              <label class="form-label">{{ __('dashboard.lectures.evaluations.students.index.feedback') }}</label>
              <textarea name="student_feedback" class="form-control" rows="4" placeholder="{{ __('dashboard.lectures.evaluations.students.index.feedback_placeholder') }}"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">
              {{ __('dashboard.lectures.evaluations.students.index.cancel') }}
            </button>
            <button type="submit" class="btn btn-primary">
              <x-icon name="check" class="icon me-2" />
              {{ __('dashboard.lectures.evaluations.students.index.update_evaluation') }}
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
            {{ __('dashboard.lectures.evaluations.students.index.evaluation_details') }}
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
            <div class="col-md-6">
              <div class="p-3 bg-light-lt rounded">
                <div class="text-muted small mb-2">{{ __('dashboard.lectures.evaluations.students.index.clarity') }}</div>
                <div class="d-flex align-items-center gap-2">
                  <div id="view-clarity-stars"></div>
                  <span class="fw-bold" id="view-clarity-score">0/5</span>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="p-3 bg-light-lt rounded">
                <div class="text-muted small mb-2">{{ __('dashboard.lectures.evaluations.students.index.engagement') }}</div>
                <div class="d-flex align-items-center gap-2">
                  <div id="view-engagement-stars"></div>
                  <span class="fw-bold" id="view-engagement-score">0/5</span>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="p-3 bg-light-lt rounded">
                <div class="text-muted small mb-2">{{ __('dashboard.lectures.evaluations.students.index.time_management') }}</div>
                <div class="d-flex align-items-center gap-2">
                  <div id="view-time-management-stars"></div>
                  <span class="fw-bold" id="view-time-management-score">0/5</span>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="p-3 bg-light-lt rounded">
                <div class="text-muted small mb-2">{{ __('dashboard.lectures.evaluations.students.index.overall') }}</div>
                <div class="d-flex align-items-center gap-2">
                  <div id="view-overall-stars"></div>
                  <span class="fw-bold" id="view-overall-score">0/5</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Feedback -->
          <div class="mb-4" id="view-feedback-section" style="display: none;">
            <div class="text-muted small mb-2">{{ __('dashboard.lectures.evaluations.students.index.feedback') }}</div>
            <div class="p-3 bg-light-lt rounded">
              <p class="mb-0" id="view-feedback">-</p>
            </div>
          </div>

          <!-- Meta Info -->
          <div class="border-top pt-3">
            <div class="row">
              <div class="col-md-6">
                <div class="text-muted small">{{ __('dashboard.lectures.evaluations.students.index.status') }}</div>
                <div id="view-status"></div>
              </div>
              <div class="col-md-6" id="view-submitted-section" style="display: none;">
                <div class="text-muted small">{{ __('dashboard.lectures.evaluations.students.index.submitted_at') }}</div>
                <div class="fw-bold" id="view-submitted-at">-</div>
                <small class="text-muted" id="view-submitted-diff">-</small>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">
            {{ __('dashboard.lectures.evaluations.students.index.close') }}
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
    const editEvaluationBaseUrl = "{{ route('dashboard.lectures.student-evaluations.update', [$lecture->slug, 'PLACEHOLDER']) }}";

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
              title: '{{ __("dashboard.lectures.evaluations.students.index.success") }}',
              text: data.message,
              timer: 2000,
              showConfirmButton: false
            }).then(() => {
              location.reload();
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: '{{ __("dashboard.lectures.evaluations.students.index.error") }}',
              text: data.message
            });
          }
        })
        .catch(error => {
          Swal.fire({
            icon: 'error',
            title: '{{ __("dashboard.lectures.evaluations.students.index.error") }}',
            text: '{{ __("dashboard.lectures.evaluations.students.index.something_went_wrong") }}'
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
          const clarity = this.dataset.clarity;
          const engagement = this.dataset.engagement;
          const timeManagement = this.dataset.timeManagement;
          const overall = this.dataset.overall;
          const feedback = this.dataset.feedback;
          
          // استبدال الـ placeholder برقم التقييم الحقيقي
          editForm.action = editEvaluationBaseUrl.replace('PLACEHOLDER', evaluationId);
          
          // تحديد الدرجات بأمان (من غير ما ينهار لو القيمة 0 أو فاضية)
          setRadioIfExists(editForm, 'clarity_score', clarity);
          setRadioIfExists(editForm, 'engagement_score', engagement);
          setRadioIfExists(editForm, 'time_management_score', timeManagement);
          setRadioIfExists(editForm, 'overall_satisfaction', overall);
          
          // Set feedback
          editForm.querySelector('textarea[name="student_feedback"]').value = feedback;
          
          // 👈 فتح المودال عن طريق الزرار المخفي بدل bootstrap.Modal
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
              title: '{{ __("dashboard.lectures.evaluations.students.index.success") }}',
              text: data.message,
              timer: 2000,
              showConfirmButton: false
            }).then(() => {
              location.reload();
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: '{{ __("dashboard.lectures.evaluations.students.index.error") }}',
              text: data.message
            });
          }
        })
        .catch(error => {
          Swal.fire({
            icon: 'error',
            title: '{{ __("dashboard.lectures.evaluations.students.index.error") }}',
            text: '{{ __("dashboard.lectures.evaluations.students.index.something_went_wrong") }}'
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
          const clarity = parseInt(this.dataset.clarity);
          const engagement = parseInt(this.dataset.engagement);
          const timeManagement = parseInt(this.dataset.timeManagement);
          const overall = parseInt(this.dataset.overall);
          const feedback = this.dataset.feedback;
          const submittedAt = this.dataset.submittedAt;
          const submittedDiff = this.dataset.submittedDiff;
          const isSubmitted = this.dataset.isSubmitted === '1';
          
          // Set student info
          document.getElementById('view-student-name').textContent = studentName;
          document.getElementById('view-student-email').textContent = studentEmail;
          
          // Set scores with stars
          document.getElementById('view-clarity-score').textContent = `${clarity}/5`;
          document.getElementById('view-clarity-stars').innerHTML = generateStars(clarity, 'warning');
          
          document.getElementById('view-engagement-score').textContent = `${engagement}/5`;
          document.getElementById('view-engagement-stars').innerHTML = generateStars(engagement, 'info');
          
          document.getElementById('view-time-management-score').textContent = `${timeManagement}/5`;
          document.getElementById('view-time-management-stars').innerHTML = generateStars(timeManagement, 'success');
          
          document.getElementById('view-overall-score').textContent = `${overall}/5`;
          document.getElementById('view-overall-stars').innerHTML = generateStars(overall, 'danger');
          
          // Set feedback
          if (feedback) {
            document.getElementById('view-feedback').textContent = feedback;
            document.getElementById('view-feedback-section').style.display = 'block';
          } else {
            document.getElementById('view-feedback-section').style.display = 'none';
          }
          
          // Set status
          if (isSubmitted) {
            document.getElementById('view-status').innerHTML = `
              <span class="badge bg-success-lt text-success">
                <i class="ti ti-check me-1"></i>
                {{ __('dashboard.lectures.evaluations.students.index.submitted') }}
              </span>
            `;
            document.getElementById('view-submitted-at').textContent = submittedAt;
            document.getElementById('view-submitted-diff').textContent = submittedDiff;
            document.getElementById('view-submitted-section').style.display = 'block';
          } else {
            document.getElementById('view-status').innerHTML = `
              <span class="badge bg-secondary-lt text-secondary">
                <i class="ti ti-clock me-1"></i>
                {{ __('dashboard.lectures.evaluations.students.index.pending') }}
              </span>
            `;
            document.getElementById('view-submitted-section').style.display = 'none';
          }
          
          // 👈 فتح المودال عن طريق الزرار المخفي بدل bootstrap.Modal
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


