{{-- resources/views/dashboard/lectures/evaluations/student-evaluations/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.evaluations.student_evaluations') . ' - ' . $lecture->group->code . ' #' . $lecture->lecture_number)
@section('page-pretitle', __('dashboard.lectures.evaluations.student_evaluations'))

@section('page-header')
  <!---->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.lectures.show', $lecture->slug) }}" class="btn btn-outline-primary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.lectures.evaluations.back_to_lecture') }}
    </a>
@endsection

@section('content')
    {{-- ═══ Stats Cards ═══ --}}
    <div class="row row-deck row-cards mb-3">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-truncate">{{ __('dashboard.lectures.evaluations.submission_rate') }}</div>
                            <div class="h1 mb-0 text-primary">{{ $stats['submission_rate'] }}%</div>
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-primary-lt">
                                <i class="ti ti-percentage"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 text-muted small">
                        {{ $stats['submitted'] }} / {{ $stats['total'] }} {{ __('dashboard.lectures.evaluations.submitted') }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1">
                            <div class="text-truncate">{{ __('dashboard.lectures.evaluations.avg_clarity') }}</div>
                            <div class="h1 mb-0 text-warning">{{ number_format($stats['avg_clarity'], 1) }}</div>
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-warning-lt">
                                <i class="ti ti-eye"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($stats['avg_clarity']))
                                <i class="ti ti-star-filled text-warning"></i>
                            @else
                                <i class="ti ti-star text-muted"></i>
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
                            <div class="text-truncate">{{ __('dashboard.lectures.evaluations.avg_engagement') }}</div>
                            <div class="h1 mb-0 text-info">{{ number_format($stats['avg_engagement'], 1) }}</div>
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-info-lt">
                                <i class="ti ti-users"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($stats['avg_engagement']))
                                <i class="ti ti-star-filled text-info"></i>
                            @else
                                <i class="ti ti-star text-muted"></i>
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
                            <div class="text-truncate">{{ __('dashboard.lectures.evaluations.avg_overall') }}</div>
                            <div class="h1 mb-0 text-success">{{ number_format($stats['avg_overall'], 1) }}</div>
                        </div>
                        <div class="ms-3">
                            <div class="avatar avatar-md bg-success-lt">
                                <i class="ti ti-heart"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($stats['avg_overall']))
                                <i class="ti ti-star-filled text-success"></i>
                            @else
                                <i class="ti ti-star text-muted"></i>
                            @endif
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ Evaluations Table ═══ --}}
    <div class="row row-deck row-cards mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="ti ti-star me-2"></i>
                        {{ __('dashboard.lectures.evaluations.student_evaluations_list') }}
                    </h3>
                </div>
                <div class="card-body">
                    @if($evaluations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-vcenter table-hover">
                                <thead>
                                    <tr>
                                        <th>{{ __('dashboard.lectures.evaluations.student') }}</th>
                                        <th class="text-center">{{ __('dashboard.lectures.evaluations.clarity') }}</th>
                                        <th class="text-center">{{ __('dashboard.lectures.evaluations.engagement') }}</th>
                                        <th class="text-center">{{ __('dashboard.lectures.evaluations.time_management') }}</th>
                                        <th class="text-center">{{ __('dashboard.lectures.evaluations.overall') }}</th>
                                        <th>{{ __('dashboard.lectures.evaluations.feedback') }}</th>
                                        <th class="text-center">{{ __('dashboard.lectures.evaluations.status') }}</th>
                                        <th class="w-1">{{ __('dashboard.lectures.evaluations.actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($evaluations as $evaluation)
                                        <tr>
                                            <td>
                                                @if($evaluation->student)
                                                    <div class="d-flex align-items-center">
                                                        <span class="avatar avatar-sm me-2" 
                                                              style="background-image: url({{ $evaluation->student->avatar ?? asset('defaults/images/user-placeholder.jpg') }})"></span>
                                                        <div>
                                                            <div class="fw-bold">{{ $evaluation->student->name }}</div>
                                                            <small class="text-muted">{{ $evaluation->student->email ?? '' }}</small>
                                                        </div>
                                                    </div>
                                                @else
                                                    <span class="text-muted">{{ __('dashboard.lectures.evaluations.student_deleted') }}</span>
                                                @endif
                                            </td>

                                            @if($evaluation->submitted_at)
                                                <td class="text-center">
                                                    <div>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            @if($i <= $evaluation->clarity_score)
                                                                <i class="ti ti-star-filled text-warning" style="font-size: 14px;"></i>
                                                            @else
                                                                <i class="ti ti-star text-muted" style="font-size: 14px;"></i>
                                                            @endif
                                                        @endfor
                                                    </div>
                                                    <small class="text-muted">{{ $evaluation->clarity_score }}/5</small>
                                                </td>
                                                <td class="text-center">
                                                    <div>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            @if($i <= $evaluation->engagement_score)
                                                                <i class="ti ti-star-filled text-info" style="font-size: 14px;"></i>
                                                            @else
                                                                <i class="ti ti-star text-muted" style="font-size: 14px;"></i>
                                                            @endif
                                                        @endfor
                                                    </div>
                                                    <small class="text-muted">{{ $evaluation->engagement_score }}/5</small>
                                                </td>
                                                <td class="text-center">
                                                    <div>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            @if($i <= $evaluation->time_management_score)
                                                                <i class="ti ti-star-filled text-success" style="font-size: 14px;"></i>
                                                            @else
                                                                <i class="ti ti-star text-muted" style="font-size: 14px;"></i>
                                                            @endif
                                                        @endfor
                                                    </div>
                                                    <small class="text-muted">{{ $evaluation->time_management_score }}/5</small>
                                                </td>
                                                <td class="text-center">
                                                    <div>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            @if($i <= $evaluation->overall_satisfaction)
                                                                <i class="ti ti-star-filled text-danger" style="font-size: 14px;"></i>
                                                            @else
                                                                <i class="ti ti-star text-muted" style="font-size: 14px;"></i>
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
                                                        <i class="ti ti-check me-1"></i>
                                                        {{ __('dashboard.lectures.evaluations.submitted') }}
                                                    </span>
                                                    <br>
                                                    <small class="text-muted">{{ $evaluation->submitted_at->diffForHumans() }}</small>
                                                </td>
                                            @else
                                                <td colspan="4" class="text-center text-muted">-</td>
                                                <td>-</td>
                                                <td class="text-center">
                                                    <span class="badge bg-secondary-lt text-secondary">
                                                        <i class="ti ti-clock me-1"></i>
                                                        {{ __('dashboard.lectures.evaluations.pending') }}
                                                    </span>
                                                </td>
                                            @endif

                                            <td>
                                                <div class="btn-list flex-nowrap">
                                                    <a href="{{ route('dashboard.lectures.student-evaluations.show', [$lecture->slug, $evaluation->id]) }}" 
                                                       class="btn btn-sm btn-icon btn-outline-primary"
                                                       title="{{ __('dashboard.lectures.evaluations.view') }}"
                                                       data-bs-toggle="tooltip">
                                                        <i class="ti ti-eye"></i>
                                                    </a>
                                                    @if(!$evaluation->submitted_at)
                                                        <form action="{{ route('dashboard.lectures.student-evaluations.regenerate-token', [$lecture->slug, $evaluation->id]) }}" 
                                                              method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-warning"
                                                                    title="{{ __('dashboard.lectures.evaluations.regenerate_token') }}"
                                                                    data-bs-toggle="tooltip">
                                                                <i class="ti ti-refresh"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="ti ti-star-off display-1 text-muted"></i>
                            <p class="mt-3 text-muted">{{ __('dashboard.lectures.evaluations.no_evaluations') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection