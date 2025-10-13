{{-- dashboard.lectures.show --}}
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.show.lecture_details'))
@section('page-pretitle', __('dashboard.lectures.show.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.lectures.edit', $lecture->id) }}" class="btn btn-primary">
        <i class="ti ti-edit me-2"></i>{{ __('dashboard.lectures.show.edit') }}
    </a>
    <div class="dropdown">
        <button class="btn dropdown-toggle" onclick="toggleDropdown()">
            {{ __('dashboard.lectures.show.actions') }}
        </button>
        <div class="dropdown-menu" id="actions-dropdown">
            @if(!$lecture->delivered)
                <form action="{{ route('dashboard.lectures.mark-delivered', $lecture->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="dropdown-item" onclick="return confirmMarkDelivered()">
                        <i class="ti ti-check me-2"></i>{{ __('dashboard.lectures.show.mark_delivered') }}
                    </button>
                </form>
            @endif
            @if($lecture->delivered && auth()->user()->hasRole('instructor') && $lecture->instructor_id == auth()->id())
                @if(!$lecture->isInstructorEvaluationComplete())
                    <a href="{{ route('lectures.evaluate-students', $lecture->id) }}" class="dropdown-item">
                        <i class="ti ti-star me-2"></i>{{ __('dashboard.lectures.show.evaluate_students') }}
                    </a>
                @endif
            @endif
            <div class="dropdown-divider"></div>
            <button type="button" class="dropdown-item text-danger" onclick="confirmDelete('{{ $lecture->id }}')">
                <i class="ti ti-trash me-2"></i>{{ __('dashboard.lectures.show.delete') }}
            </button>
        </div>
    </div>
    <a href="{{ route('dashboard.lectures.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.lectures.show.back') }}
    </a>
@endsection

@section('content')
    <div class="row row-deck row-cards">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.lectures.show.lecture_information') }}</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h4 class="mb-3">{{ __('dashboard.lectures.show.basic_details') }}</h4>
                            <table class="table table-vcenter">
                                <tbody>
                                    <tr>
                                        <td class="w-50">{{ __('dashboard.lectures.show.group') }}</td>
                                        <td>
                                            <a href="{{ route('dashboard.groups.show', $lecture->group->id) }}">
                                                {{ $lecture->group->name ?: $lecture->group->code }}
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>{{ __('dashboard.lectures.show.course') }}</td>
                                        <td>{{ $lecture->group->course->title ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <td>{{ __('dashboard.lectures.show.lecture_number') }}</td>
                                        <td>{{ __('dashboard.lectures.show.lecture') }} {{ $lecture->lecture_number }}</td>
                                    </tr>
                                    <tr>
                                        <td>{{ __('dashboard.lectures.show.date') }}</td>
                                        <td>{{ $lecture->date->format('l, F d, Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td>{{ __('dashboard.lectures.show.time') }}</td>
                                        <td>{{ $lecture->time_range }}</td>
                                    </tr>
                                    <tr>
                                        <td>{{ __('dashboard.lectures.show.duration') }}</td>
                                        <td>{{ $lecture->duration_in_minutes }} {{ __('dashboard.lectures.show.minutes') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h4 class="mb-3">{{ __('dashboard.lectures.show.additional_details') }}</h4>
                            @if($lecture->instructor)
                                <div class="mb-3">
                                    <label class="form-label">{{ __('dashboard.lectures.show.instructor') }}</label>
                                    <div class="form-control-plaintext">
                                        <div class="d-flex align-items-center">
                                            <span class="avatar avatar-sm me-2" style="background-image: url({{ $lecture->instructor->avatar ?? asset('images/default-avatar.png') }})"></span>
                                            <span>{{ $lecture->instructor->name }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.lectures.show.status') }}</label>
                                <div class="form-control-plaintext">
                                    @if($lecture->delivered)
                                        <span class="badge bg-green">{{ __('dashboard.lectures.show.delivered') }}</span>
                                    @elseif($lecture->date->isPast())
                                        <span class="badge bg-red">{{ __('dashboard.lectures.show.missed') }}</span>
                                    @else
                                        <span class="badge bg-blue">{{ __('dashboard.lectures.show.upcoming') }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.lectures.show.created_by') }}</label>
                                <div class="form-control-plaintext">
                                    @if($lecture->creator)
                                        {{ $lecture->creator->name }}
                                    @else
                                        <span class="text-muted">{{ __('dashboard.lectures.show.system') }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.lectures.show.updated_by') }}</label>
                                <div class="form-control-plaintext">
                                    @if($lecture->updater)
                                        {{ $lecture->updater->name }}
                                    @else
                                        <span class="text-muted">{{ __('dashboard.lectures.show.never_updated') }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($lecture->topics_covered)
                        <div class="mt-4">
                            <h4 class="mb-3">{{ __('dashboard.lectures.show.topics_covered') }}</h4>
                            <div class="card">
                                <div class="card-body">
                                    <p>{{ $lecture->topics_covered }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    @if($lecture->delivered)
                        <div class="mt-4">
                            <h4 class="mb-3">{{ __('dashboard.lectures.show.evaluation_status') }}</h4>
                            <div class="card">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">{{ __('dashboard.lectures.show.instructor_evaluation_status') }}</label>
                                                <div class="progress">
                                                    @php
                                                        $totalStudents = $lecture->group->activeMembers()->count();
                                                        $evaluatedStudents = $lecture->instructorEvaluations()->count();
                                                        $percentage = $totalStudents > 0 ? ($evaluatedStudents / $totalStudents) * 100 : 0;
                                                    @endphp
                                                    <div class="progress-bar" style="width: {{ $percentage }}%">
                                                        {{ $evaluatedStudents }} / {{ $totalStudents }}
                                                    </div>
                                                </div>
                                                <small class="form-text text-muted">
                                                    @if($lecture->isInstructorEvaluationComplete())
                                                        <span class="text-success">{{ __('dashboard.lectures.show.evaluation_complete') }}</span>
                                                    @else
                                                        <span class="text-warning">{{ __('dashboard.lectures.show.evaluation_pending') }}</span>
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">{{ __('dashboard.lectures.show.student_evaluation_status') }}</label>
                                                <div class="progress">
                                                    @php
                                                        $totalStudents = $lecture->group->activeMembers()->count();
                                                        $evaluatedStudents = $lecture->studentEvaluations()
                                                            ->whereNotNull('clarity_score')
                                                            ->count();
                                                        $percentage = $totalStudents > 0 ? ($evaluatedStudents / $totalStudents) * 100 : 0;
                                                    @endphp
                                                    <div class="progress-bar" style="width: {{ $percentage }}%">
                                                        {{ $evaluatedStudents }} / {{ $totalStudents }}
                                                    </div>
                                                </div>
                                                <small class="form-text text-muted">
                                                    @if($lecture->isStudentEvaluationComplete())
                                                        <span class="text-success">{{ __('dashboard.lectures.show.evaluation_complete') }}</span>
                                                    @else
                                                        <span class="text-warning">{{ __('dashboard.lectures.show.evaluation_pending') }}</span>
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Instructor Evaluations Section -->
                        <div class="mt-4">
                            <h4 class="mb-3">{{ __('dashboard.lectures.show.instructor_evaluations') }}</h4>
                            <div class="card">
                                <div class="card-body">
                                    @if($lecture->instructorEvaluations()->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-vcenter">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('dashboard.lectures.show.student_name') }}</th>
                                                        <th>{{ __('dashboard.lectures.show.participation_score') }}</th>
                                                        <th>{{ __('dashboard.lectures.show.understanding_score') }}</th>
                                                        <th>{{ __('dashboard.lectures.show.homework_completion') }}</th>
                                                        <th>{{ __('dashboard.lectures.show.instructor_notes') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($lecture->instructorEvaluations()->with('student')->get() as $evaluation)
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="avatar avatar-sm me-2" style="background-image: url({{ $evaluation->student->avatar ?? asset('images/default-avatar.png') }})"></span>
                                                                    <span>{{ $evaluation->student->name }}</span>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                @if($evaluation->participation_score)
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="me-2">
                                                                            @for($i = 1; $i <= 5; $i++)
                                                                                @if($i <= $evaluation->participation_score)
                                                                                    <i class="ti ti-star-filled text-warning"></i>
                                                                                @else
                                                                                    <i class="ti ti-star text-muted"></i>
                                                                                @endif
                                                                            @endfor
                                                                        </div>
                                                                        <span class="badge bg-blue-lt">{{ $evaluation->participation_score }}/5</span>
                                                                    </div>
                                                                @else
                                                                    <span class="text-muted">{{ __('dashboard.lectures.show.not_evaluated') }}</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($evaluation->understanding_score)
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="me-2">
                                                                            @for($i = 1; $i <= 5; $i++)
                                                                                @if($i <= $evaluation->understanding_score)
                                                                                    <i class="ti ti-star-filled text-warning"></i>
                                                                                @else
                                                                                    <i class="ti ti-star text-muted"></i>
                                                                                @endif
                                                                            @endfor
                                                                        </div>
                                                                        <span class="badge bg-blue-lt">{{ $evaluation->understanding_score }}/5</span>
                                                                    </div>
                                                                @else
                                                                    <span class="text-muted">{{ __('dashboard.lectures.show.not_evaluated') }}</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($evaluation->homework_completion)
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="me-2">
                                                                            @for($i = 1; $i <= 5; $i++)
                                                                                @if($i <= $evaluation->homework_completion)
                                                                                    <i class="ti ti-star-filled text-warning"></i>
                                                                                @else
                                                                                    <i class="ti ti-star text-muted"></i>
                                                                                @endif
                                                                            @endfor
                                                                        </div>
                                                                        <span class="badge bg-blue-lt">{{ $evaluation->homework_completion }}/5</span>
                                                                    </div>
                                                                @else
                                                                    <span class="text-muted">{{ __('dashboard.lectures.show.not_evaluated') }}</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($evaluation->instructor_notes)
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="text-truncate d-block me-2" style="max-width: 150px;">
                                                                            {{ $evaluation->instructor_notes }}
                                                                        </span>
                                                                        <div class="btn-list">
                                                                            <button type="button" class="btn btn-sm btn-icon btn-ghost-secondary" 
                                                                                    onclick="showNoteModal('{{ $evaluation->student->name }}', '{{ addslashes($evaluation->instructor_notes) }}')"
                                                                                    title="{{ __('dashboard.lectures.show.view_full_note') }}"
                                                                                    aria-label="{{ __('dashboard.lectures.show.view_full_note') }} {{ $evaluation->student->name }}">
                                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                                                                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                                                                    <line x1="9" y1="9" x2="10" y2="9" />
                                                                                    <line x1="9" y1="13" x2="15" y2="13" />
                                                                                    <line x1="9" y1="17" x2="15" y2="17" />
                                                                                </svg>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    <span class="text-muted">{{ __('dashboard.lectures.show.no_notes') }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="empty">
                                            <div class="empty-img"><img src="{{ asset('images/illustrations/undraw_empty_xct9.svg') }}" height="128" alt="">
                                            </div>
                                            <p class="empty-title">{{ __('dashboard.lectures.show.no_instructor_evaluations') }}</p>
                                            <p class="empty-subtitle text-muted">
                                                {{ __('dashboard.lectures.show.no_instructor_evaluations_desc') }}
                                            </p>
                                            @if(auth()->user()->hasRole('instructor') && $lecture->instructor_id == auth()->id())
                                                <div class="empty-action">
                                                    <a href="{{ route('lectures.evaluate-students', $lecture->id) }}" class="btn btn-primary">
                                                        <i class="ti ti-star me-2"></i>{{ __('dashboard.lectures.show.evaluate_students') }}
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Student Evaluations Section -->
                        <div class="mt-4">
                            <h4 class="mb-3">{{ __('dashboard.lectures.show.student_evaluations') }}</h4>
                            <div class="card">
                                <div class="card-body">
                                    @if($lecture->studentEvaluations()->whereNotNull('clarity_score')->count() > 0)
                                        <div class="table-responsive">
                                            <table class="table table-vcenter">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('dashboard.lectures.show.student_name') }}</th>
                                                        <th>{{ __('dashboard.lectures.show.clarity_score') }}</th>
                                                        <th>{{ __('dashboard.lectures.show.engagement_score') }}</th>
                                                        <th>{{ __('dashboard.lectures.show.time_management_score') }}</th>
                                                        <th>{{ __('dashboard.lectures.show.overall_satisfaction') }}</th>
                                                        <th>{{ __('dashboard.lectures.show.student_feedback') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($lecture->studentEvaluations()->with('student')->whereNotNull('clarity_score')->get() as $evaluation)
                                                        <tr>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <span class="avatar avatar-sm me-2" style="background-image: url({{ $evaluation->student->avatar ?? asset('images/default-avatar.png') }})"></span>
                                                                    <span>{{ $evaluation->student->name }}</span>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                @if($evaluation->clarity_score)
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="me-2">
                                                                            @for($i = 1; $i <= 5; $i++)
                                                                                @if($i <= $evaluation->clarity_score)
                                                                                    <i class="ti ti-star-filled text-warning"></i>
                                                                                @else
                                                                                    <i class="ti ti-star text-muted"></i>
                                                                                @endif
                                                                            @endfor
                                                                        </div>
                                                                        <span class="badge bg-blue-lt">{{ $evaluation->clarity_score }}/5</span>
                                                                    </div>
                                                                @else
                                                                    <span class="text-muted">{{ __('dashboard.lectures.show.not_evaluated') }}</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($evaluation->engagement_score)
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="me-2">
                                                                            @for($i = 1; $i <= 5; $i++)
                                                                                @if($i <= $evaluation->engagement_score)
                                                                                    <i class="ti ti-star-filled text-warning"></i>
                                                                                @else
                                                                                    <i class="ti ti-star text-muted"></i>
                                                                                @endif
                                                                            @endfor
                                                                        </div>
                                                                        <span class="badge bg-blue-lt">{{ $evaluation->engagement_score }}/5</span>
                                                                    </div>
                                                                @else
                                                                    <span class="text-muted">{{ __('dashboard.lectures.show.not_evaluated') }}</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($evaluation->time_management_score)
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="me-2">
                                                                            @for($i = 1; $i <= 5; $i++)
                                                                                @if($i <= $evaluation->time_management_score)
                                                                                    <i class="ti ti-star-filled text-warning"></i>
                                                                                @else
                                                                                    <i class="ti ti-star text-muted"></i>
                                                                                @endif
                                                                            @endfor
                                                                        </div>
                                                                        <span class="badge bg-blue-lt">{{ $evaluation->time_management_score }}/5</span>
                                                                    </div>
                                                                @else
                                                                    <span class="text-muted">{{ __('dashboard.lectures.show.not_evaluated') }}</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($evaluation->overall_satisfaction)
                                                                    <div class="d-flex align-items-center">
                                                                        <div class="me-2">
                                                                            @for($i = 1; $i <= 5; $i++)
                                                                                @if($i <= $evaluation->overall_satisfaction)
                                                                                    <i class="ti ti-star-filled text-warning"></i>
                                                                                @else
                                                                                    <i class="ti ti-star text-muted"></i>
                                                                                @endif
                                                                            @endfor
                                                                        </div>
                                                                        <span class="badge bg-blue-lt">{{ $evaluation->overall_satisfaction }}/5</span>
                                                                    </div>
                                                                @else
                                                                    <span class="text-muted">{{ __('dashboard.lectures.show.not_evaluated') }}</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($evaluation->student_feedback)
                                                                    <div class="d-flex align-items-center">
                                                                        <span class="text-truncate d-block me-2" style="max-width: 150px;">
                                                                            {{ $evaluation->student_feedback }}
                                                                        </span>
                                                                        <div class="btn-list">
                                                                            <button type="button" class="btn btn-sm btn-icon btn-ghost-secondary" 
                                                                                    onclick="showNoteModal('{{ $evaluation->student->name }}', '{{ addslashes($evaluation->student_feedback) }}')"
                                                                                    title="{{ __('dashboard.lectures.show.view_full_feedback') }}"
                                                                                    aria-label="{{ __('dashboard.lectures.show.view_full_feedback') }} {{ $evaluation->student->name }}">
                                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                                    <path d="M21 14l-3 -3h-7a1 1 0 0 1 -1 -1v-6a1 1 0 0 1 1 -1h9a1 1 0 0 1 1 1v10" />
                                                                                    <path d="M14 15v2a1 1 0 0 1 -1 1h-7l-3 3v-10a1 1 0 0 1 1 -1h2" />
                                                                                </svg>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    <span class="text-muted">{{ __('dashboard.lectures.show.no_feedback') }}</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                        
                                        <!-- Average Scores Summary -->
                                        <div class="mt-4">
                                            <h5>{{ __('dashboard.lectures.show.evaluation_summary') }}</h5>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="card">
                                                        <div class="card-body text-center">
                                                            <div class="h1 mb-1">
                                                                @php
                                                                    $avgClarity = $lecture->studentEvaluations()
                                                                        ->whereNotNull('clarity_score')
                                                                        ->avg('clarity_score');
                                                                @endphp
                                                                {{ number_format($avgClarity, 1) }}
                                                            </div>
                                                            <div class="text-muted">{{ __('dashboard.lectures.show.clarity_score') }}</div>
                                                            <div class="mt-2">
                                                                @for($i = 1; $i <= 5; $i++)
                                                                    @if($i <= round($avgClarity))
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
                                                        <div class="card-body text-center">
                                                            <div class="h1 mb-1">
                                                                @php
                                                                    $avgEngagement = $lecture->studentEvaluations()
                                                                        ->whereNotNull('engagement_score')
                                                                        ->avg('engagement_score');
                                                                @endphp
                                                                {{ number_format($avgEngagement, 1) }}
                                                            </div>
                                                            <div class="text-muted">{{ __('dashboard.lectures.show.engagement_score') }}</div>
                                                            <div class="mt-2">
                                                                @for($i = 1; $i <= 5; $i++)
                                                                    @if($i <= round($avgEngagement))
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
                                                        <div class="card-body text-center">
                                                            <div class="h1 mb-1">
                                                                @php
                                                                    $avgTimeManagement = $lecture->studentEvaluations()
                                                                        ->whereNotNull('time_management_score')
                                                                        ->avg('time_management_score');
                                                                @endphp
                                                                {{ number_format($avgTimeManagement, 1) }}
                                                            </div>
                                                            <div class="text-muted">{{ __('dashboard.lectures.show.time_management_score') }}</div>
                                                            <div class="mt-2">
                                                                @for($i = 1; $i <= 5; $i++)
                                                                    @if($i <= round($avgTimeManagement))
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
                                                        <div class="card-body text-center">
                                                            <div class="h1 mb-1">
                                                                @php
                                                                    $avgOverall = $lecture->studentEvaluations()
                                                                        ->whereNotNull('overall_satisfaction')
                                                                        ->avg('overall_satisfaction');
                                                                @endphp
                                                                {{ number_format($avgOverall, 1) }}
                                                            </div>
                                                            <div class="text-muted">{{ __('dashboard.lectures.show.overall_satisfaction') }}</div>
                                                            <div class="mt-2">
                                                                @for($i = 1; $i <= 5; $i++)
                                                                    @if($i <= round($avgOverall))
                                                                        <i class="ti ti-star-filled text-warning"></i>
                                                                    @else
                                                                        <i class="ti ti-star text-muted"></i>
                                                                    @endif
                                                                @endfor
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="empty">
                                            <div class="empty-img"><img src="{{ asset('images/illustrations/undraw_empty_xct9.svg') }}" height="128" alt="">
                                            </div>
                                            <p class="empty-title">{{ __('dashboard.lectures.show.no_student_evaluations') }}</p>
                                            <p class="empty-subtitle text-muted">
                                                {{ __('dashboard.lectures.show.no_student_evaluations_desc') }}
                                            </p>
                                            @if(auth()->user()->hasRole('instructor') && $lecture->instructor_id == auth()->id())
                                                <div class="empty-action">
                                                    <a href="{{ route('mail.evaluation-links', ['lecture_id' => $lecture->id]) }}" class="btn btn-primary">
                                                        <i class="ti ti-mail me-2"></i>{{ __('dashboard.lectures.show.send_evaluation_links') }}
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        @if(session('evaluation_links'))
                            <div class="mt-4">
                                <h4 class="mb-3">{{ __('dashboard.lectures.show.evaluation_links') }}</h4>
                                <div class="card">
                                    <div class="card-body">
                                        <p class="text-muted">{{ __('dashboard.lectures.show.evaluation_links_description') }}</p>
                                        <div class="table-responsive">
                                            <table class="table table-vcenter">
                                                <thead>
                                                    <tr>
                                                        <th>{{ __('dashboard.lectures.show.student_name') }}</th>
                                                        <th>{{ __('dashboard.lectures.show.student_email') }}</th>
                                                        <th>{{ __('dashboard.lectures.show.evaluation_link') }}</th>
                                                        <th>{{ __('dashboard.lectures.show.actions') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach(session('evaluation_links') as $link)
                                                        <tr>
                                                            <td>{{ $link['student_name'] }}</td>
                                                            <td>{{ $link['student_email'] }}</td>
                                                            <td>
                                                                <code class="text-truncate d-block" style="max-width: 200px;">
                                                                    {{ $link['evaluation_link'] }}
                                                                </code>
                                                            </td>
                                                            <td>
                                                                <div class="btn-list">
                                                                    <button type="button" class="btn btn-sm btn-icon btn-ghost-secondary" 
                                                                            onclick="copyToClipboard('{{ $link['evaluation_link'] }}')"
                                                                            title="{{ __('dashboard.lectures.show.copy_link') }}">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2" />
                                                                            <path d="M5 15H4a2 2 0 0 1 -2 -2V4a2 2 0 0 1 2 -2h9a2 2 0 0 1 2 2v1" />
                                                                        </svg>
                                                                    </button>
                                                                    <a href="{{ route('mail.evaluation-links', ['lecture_id' => $lecture->id]) }}" 
                                                                    class="btn btn-sm btn-icon btn-ghost-secondary"
                                                                    title="{{ __('dashboard.lectures.show.send_email') }}">
                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                            <rect x="3" y="5" width="18" height="14" rx="2" />
                                                                            <polyline points="3 7 12 13 21 7" />
                                                                        </svg>
                                                                    </a>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.lectures.show.timeline') }}</h3>
                </div>
                <div class="card-body">
                    <div class="timeline timeline-simplify">
                        <div class="timeline-item">
                            <div class="timeline-point timeline-point-primary"></div>
                            <div class="timeline-content">
                                <div class="timeline-time">{{ $lecture->created_at->format('M d, Y H:i') }}</div>
                                <div class="timeline-title">{{ __('dashboard.lectures.show.created') }}</div>
                                @if($lecture->creator)
                                    <div class="timeline-body text-muted">{{ __('dashboard.lectures.show.created_by') }} {{ $lecture->creator->name }}</div>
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
                                        <div class="timeline-body text-muted">{{ __('dashboard.lectures.show.updated_by') }} {{ $lecture->updater->name }}</div>
                                    @endif
                                </div>
                            </div>
                        @endif
                        @if($lecture->delivered)
                            <div class="timeline-item">
                                <div class="timeline-point timeline-point-success"></div>
                                <div class="timeline-content">
                                    <div class="timeline-time">{{ $lecture->updated_at->format('M d, Y H:i') }}</div>
                                    <div class="timeline-title">{{ __('dashboard.lectures.show.marked_delivered') }}</div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Note Modal -->
    <div class="modal fade" id="noteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="noteModalTitle">{{ __('dashboard.lectures.show.note') }}</h5>
                    <button type="button" class="btn-close" onclick="closeModal()" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="noteModalContent"></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">{{ __('dashboard.lectures.show.close') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        // Store the delete route URL template
        const deleteRouteTemplate = '{{ route("dashboard.lectures.destroy", ":id") }}';

        // Toggle dropdown without Bootstrap
        function toggleDropdown() {
            const dropdown = document.getElementById('actions-dropdown');
            dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('actions-dropdown');
            const button = event.target.closest('.dropdown-toggle');
            
            if (!button && !dropdown.contains(event.target)) {
                dropdown.style.display = 'none';
            }
        });

        // Delete confirmation with SweetAlert2
        function confirmDelete(lectureId) {
            event.preventDefault();
            
            Swal.fire({
                title: '{{ __("dashboard.lectures.show.delete_confirm_title") }}',
                text: '{{ __("dashboard.lectures.show.delete_confirm") }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: '{{ __("dashboard.lectures.show.delete") }}',
                cancelButtonText: '{{ __("dashboard.lectures.show.cancel") }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Create a form and submit it
                    const form = document.createElement('form');
                    form.method = 'POST';
                    // Use the route template and replace the placeholder
                    form.action = deleteRouteTemplate.replace(':id', lectureId);
                    
                    // Add CSRF token
                    const csrfToken = document.createElement('input');
                    csrfToken.type = 'hidden';
                    csrfToken.name = '_token';
                    csrfToken.value = '{{ csrf_token() }}';
                    form.appendChild(csrfToken);
                    
                    // Add method field
                    const methodField = document.createElement('input');
                    methodField.type = 'hidden';
                    methodField.name = '_method';
                    methodField.value = 'DELETE';
                    form.appendChild(methodField);
                    
                    // Submit form
                    document.body.appendChild(form);
                    form.submit();
                }
            });
        }

        // Mark as delivered confirmation
        function confirmMarkDelivered() {
            return confirm('{{ __("dashboard.lectures.show.mark_delivered_confirm") }}');
        }

        // Copy to clipboard function
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                Swal.fire({
                    icon: 'success',
                    title: '{{ __("dashboard.lectures.show.link_copied") }}',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            }, function() {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __("dashboard.lectures.show.copy_failed") }}',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            });
        }

        // Show note modal
        function showNoteModal(studentName, note) {
            document.getElementById('noteModalTitle').innerHTML = 
                '{{ __("dashboard.lectures.show.note_for") }} ' + studentName;
            document.getElementById('noteModalContent').innerHTML = note.replace(/\\n/g, '<br>');
            
            // Create and show modal without Bootstrap
            const modal = document.getElementById('noteModal');
            modal.style.display = 'block';
            modal.classList.add('show');
            document.body.classList.add('modal-open');
            
            // Add backdrop
            if (!document.getElementById('modal-backdrop')) {
                const backdrop = document.createElement('div');
                backdrop.id = 'modal-backdrop';
                backdrop.className = 'modal-backdrop fade show';
                document.body.appendChild(backdrop);
            }
        }

        // Close modal function
        function closeModal() {
            const modal = document.getElementById('noteModal');
            modal.style.display = 'none';
            modal.classList.remove('show');
            document.body.classList.remove('modal-open');
            
            // Remove backdrop
            const backdrop = document.getElementById('modal-backdrop');
            if (backdrop) {
                backdrop.remove();
            }
        }

        // Close modal when clicking on backdrop
        document.addEventListener('click', function(event) {
            if (event.target.id === 'modal-backdrop') {
                closeModal();
            }
        });

        // Close modal when clicking the close button
        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('btn-close')) {
                closeModal();
            }
        });

        // Close modal when pressing the Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const modal = document.getElementById('noteModal');
                if (modal.style.display === 'block') {
                    closeModal();
                }
            }
        });

        // Check for success/error messages in URL
        window.addEventListener('load', function() {
            const urlParams = new URLSearchParams(window.location.search);
            
            if (urlParams.get('success')) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: urlParams.get('success'),
                    timer: 3000,
                    showConfirmButton: false
                });
            }
            
            if (urlParams.get('error')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: urlParams.get('error'),
                    timer: 3000,
                    showConfirmButton: false
                });
            }
        });
    </script>
@endpush