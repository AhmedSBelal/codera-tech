{{-- resources/views/dashboard/students/show.blade.php --}}
@extends('layouts.app')

@push('css')
<style>
    /* Soft status badge */
    .student-status-badge { font-weight: 500; }

    /* Timeline icon with soft background */
    .timeline-event-icon.bg-green-lt {
        background: var(--tblr-green-lt, rgba(var(--tblr-green-rgb), .1)) !important;
        color: var(--tblr-green, #2fb344) !important;
    }
    .timeline-event-icon.bg-blue-lt {
        background: var(--tblr-blue-lt, rgba(var(--tblr-blue-rgb), .1)) !important;
        color: var(--tblr-blue, #206bc4) !important;
    }
</style>
@endpush

@section('page-title', $student->name)
@section('page-pretitle', __('dashboard.students.show.students'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.students.edit', $student) }}" class="btn btn-primary">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
            <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
            <path d="M16 5l3 3"/>
        </svg>
        {{ __('dashboard.students.show.edit') }}
    </a>
    <a href="{{ route('dashboard.students.index') }}" class="btn btn-outline-secondary">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M5 12l14 0"/>
            <path d="M5 12l6 6"/>
            <path d="M5 12l6 -6"/>
        </svg>
        {{ __('dashboard.students.show.back_to_list') }}
    </a>
@endsection

@section('content')
<div class="row row-cards">

    <!-- ═══════════════════════════════════════════════════════════
         MAIN CONTENT
    ════════════════════════════════════════════════════════════ -->
    <div class="col-lg-8">

        <!-- ── Basic Information ─────────────────────────────── -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.students.show.basic_information') }}</h3>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.students.show.full_name') }}</div>
                        <div class="datagrid-content">{{ $student->name }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.students.show.email') }}</div>
                        <div class="datagrid-content">
                            @if($student->email)
                                <a href="mailto:{{ $student->email }}" class="text-reset">{{ $student->email }}</a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.students.show.phone') }}</div>
                        <div class="datagrid-content">
                            @if($student->phone)
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/>
                                </svg>
                                <a href="tel:{{ $student->phone }}" class="text-reset">{{ $student->phone }}</a>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.students.show.status') }}</div>
                        <div class="datagrid-content">
                            @if($student->is_active)
                                <span class="badge badge-sm bg-green-lt student-status-badge">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l5 5l10 -10"/>
                                    </svg>
                                    {{ __('dashboard.students.show.active') }}
                                </span>
                            @else
                                <span class="badge badge-sm bg-red-lt student-status-badge">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M18 6l-12 12"/>
                                        <path d="M6 6l12 12"/>
                                    </svg>
                                    {{ __('dashboard.students.show.inactive') }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Profile Information ───────────────────────────── -->
        @if($student->profile)
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.students.show.profile_information') }}</h3>
                </div>
                <div class="card-body">
                    <div class="datagrid">
                        <div class="datagrid-item">
                            <div class="datagrid-title">{{ __('dashboard.students.show.guardian_phone') }}</div>
                            <div class="datagrid-content">
                                @if($student->profile->guardian_phone)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/>
                                    </svg>
                                    <a href="tel:{{ $student->profile->guardian_phone }}" class="text-reset">{{ $student->profile->guardian_phone }}</a>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </div>
                        </div>
                        <div class="datagrid-item">
                            <div class="datagrid-title">{{ __('dashboard.students.show.education_level') }}</div>
                            <div class="datagrid-content">
                                {{ $student->profile->education_level ?? '—' }}
                            </div>
                        </div>
                        <div class="datagrid-item">
                            <div class="datagrid-title">{{ __('dashboard.students.show.age') }}</div>
                            <div class="datagrid-content">
                                {{ $student->profile->age ? $student->profile->age . ' ' . __('dashboard.students.show.years') : '—' }}
                            </div>
                        </div>
                        @if($student->profile->notes)
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.students.show.notes') }}</div>
                                <div class="datagrid-content">
                                    {{ $student->profile->notes }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- ── Branches ──────────────────────────────────────── -->
        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.students.show.branches') }}</h3>
            </div>
            <div class="card-body">
                @if($student->branches->count() > 0)
                    <div class="d-flex flex-wrap gap-1">
                        @foreach($student->branches as $branch)
                            <span class="badge bg-blue-lt">{{ $branch->name }}</span>
                        @endforeach
                    </div>
                @else
                    <div class="empty">
                        <p class="empty-title">{{ __('dashboard.students.show.no_branches_assigned') }}</p>
                        <p class="empty-subtitle text-muted">
                            {{ __('dashboard.students.show.no_branches_assigned_message') }}
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════════
         SIDEBAR
    ════════════════════════════════════════════════════════════ -->
    <div class="col-lg-4">

        <!-- ── Quick Stats ───────────────────────────────────── -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.students.show.quick_stats') }}</h3>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-6">
                        <div class="card card-sm">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <span class="bg-primary-lt avatar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M3 21l18 0"/>
                                                <path d="M9 8l1 0"/>
                                                <path d="M9 12l1 0"/>
                                                <path d="M9 16l1 0"/>
                                                <path d="M14 8l1 0"/>
                                                <path d="M14 12l1 0"/>
                                                <path d="M14 16l1 0"/>
                                                <path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16"/>
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium">{{ $student->branches->count() }}</div>
                                        <div class="text-muted">{{ __('dashboard.students.show.branches') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card card-sm">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        @if($student->is_active)
                                            <span class="bg-green-lt avatar">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M5 12l5 5l10 -10"/>
                                                </svg>
                                            </span>
                                        @else
                                            <span class="bg-red-lt avatar">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-danger" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M18 6l-12 12"/>
                                                    <path d="M6 6l12 12"/>
                                                </svg>
                                            </span>
                                        @endif
                                    </div>
                                    <div class="col">
                                        <div class="font-weight-medium">
                                            {{ $student->is_active ? __('dashboard.students.show.active') : __('dashboard.students.show.inactive') }}
                                        </div>
                                        <div class="text-muted">{{ __('dashboard.students.show.status') }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Timeline ──────────────────────────────────────── -->
        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.students.show.timeline') }}</h3>
            </div>
            <div class="card-body">
                <ul class="timeline">
                    <li class="timeline-event">
                        <div class="timeline-event-icon bg-blue-lt">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 5l0 14"/>
                                <path d="M5 12l14 0"/>
                            </svg>
                        </div>
                        <div class="card timeline-event-card">
                            <div class="card-body">
                                <div class="text-muted small">{{ $student->created_at->format('M d, Y h:i A') }}</div>
                                <div>{{ __('dashboard.students.show.student_created') }}</div>
                                @if($student->creator)
                                    <div class="text-muted small">{{ __('dashboard.students.show.by') }} {{ $student->creator->name }}</div>
                                @endif
                            </div>
                        </div>
                    </li>
                    @if($student->updated_at != $student->created_at)
                        <li class="timeline-event">
                            <div class="timeline-event-icon bg-green-lt">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                                    <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                                    <path d="M16 5l3 3"/>
                                </svg>
                            </div>
                            <div class="card timeline-event-card">
                                <div class="card-body">
                                    <div class="text-muted small">{{ $student->updated_at->format('M d, Y h:i A') }}</div>
                                    <div>{{ __('dashboard.students.show.last_updated') }}</div>
                                    @if($student->updater)
                                        <div class="text-muted small">{{ __('dashboard.students.show.by') }} {{ $student->updater->name }}</div>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <!-- ── Actions ───────────────────────────────────────── -->
        <div class="card mt-3">
            <div class="card-body">
                <div class="d-flex flex-column gap-2">
                    <form action="{{ route('dashboard.students.toggle-status', $student) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary w-100">
                            @if($student->is_active)
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M6 5m0 1a1 1 0 0 1 1 -1h10a1 1 0 0 1 1 1v12a1 1 0 0 1 -1 1h-10a1 1 0 0 1 -1 -1z"/>
                                    <path d="M9 9l6 0"/>
                                    <path d="M9 13l6 0"/>
                                </svg>
                                {{ __('dashboard.students.show.deactivate_student') }}
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M5 12l5 5l10 -10"/>
                                </svg>
                                {{ __('dashboard.students.show.activate_student') }}
                            @endif
                        </button>
                    </form>

                    <form id="delete-student-form" action="{{ route('dashboard.students.destroy', $student) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M4 7l16 0"/>
                                <path d="M10 11l0 6"/>
                                <path d="M14 11l0 6"/>
                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                            </svg>
                            {{ __('dashboard.students.show.delete_student') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {

    /* ── Delete confirmation with SweetAlert2 ────────────────────── */
    const deleteForm = document.getElementById('delete-student-form');
    if (deleteForm && typeof Swal !== 'undefined') {
        deleteForm.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title:              "{{ __('dashboard.students.show.confirm_delete_title') }}",
                text:               "{{ __('dashboard.students.show.confirm_delete') }}",
                icon:               'warning',
                showCancelButton:   true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor:  '#6c757d',
                confirmButtonText:  "{{ __('dashboard.students.show.yes_delete') }}",
                cancelButtonText:   "{{ __('dashboard.students.show.cancel') }}",
                reverseButtons:     true,
            }).then((result) => {
                if (result.isConfirmed) deleteForm.submit();
            });
        });
    }

});
</script>
@endpush