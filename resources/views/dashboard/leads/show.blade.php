{{-- resources/views/dashboard/leads/show.blade.php --}}
@extends('layouts.app')

@push('css')
<style>
    /* Status badges soft palette (same as users index) */
    .lead-status-badge { font-weight: 500; }
</style>
@endpush

@php
    /* ══════════════════════════════════════════════════════════════════════
       Status → soft-color map (Tabler "-lt" palette, identical to index)
    ════════════════════════════════════════════════════════════════════ */
    $statusColorMap = [
        \App\Enums\LeadStatus::New->value          => 'bg-blue-lt',
        \App\Enums\LeadStatus::Contacted->value    => 'bg-cyan-lt',
        \App\Enums\LeadStatus::Qualified->value    => 'bg-purple-lt',
        \App\Enums\LeadStatus::Proposal->value     => 'bg-indigo-lt',
        \App\Enums\LeadStatus::Negotiation->value  => 'bg-warning-lt',
        \App\Enums\LeadStatus::Enrolled->value     => 'bg-green-lt',
        \App\Enums\LeadStatus::Lost->value         => 'bg-red-lt',
        \App\Enums\LeadStatus::Closed->value       => 'bg-secondary-lt',
    ];
@endphp

@section('page-title', $lead->full_name)
@section('page-pretitle', __('dashboard.leads.show.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    @if($lead->status !== \App\Enums\LeadStatus::Enrolled && !$lead->student)
        <form action="{{ route('dashboard.leads.convert', $lead) }}" method="POST" style="display: inline-block;" id="convert-form-{{ $lead->id }}">
            @csrf
            <button type="button" class="btn btn-success me-2" title="{{ __('dashboard.leads.show.convert_to_student') }}" onclick="confirmConvert(event, '{{ $lead->id }}', '{{ $lead->full_name }}')">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                </svg>
                {{ __('dashboard.leads.show.convert_to_student') }}
            </button>
        </form>
    @endif

    <a href="{{ route('dashboard.leads.edit', $lead) }}" class="btn btn-primary me-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
            <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
            <path d="M16 5l3 3"/>
        </svg>
        {{ __('dashboard.leads.show.edit') }}
    </a>

    <form action="{{ route('dashboard.leads.destroy', $lead) }}" method="POST" style="display: inline-block;" id="delete-form-{{ $lead->id }}">
        @csrf @method('DELETE')
        <button type="button" class="btn btn-danger" title="{{ __('dashboard.leads.show.delete') }}" onclick="confirmDelete(event, '{{ $lead->id }}')">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/>
                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
            </svg>
            {{ __('dashboard.leads.show.delete') }}
        </button>
    </form>
@endsection

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">

            <!-- ────────────────────────────────────────────────────────
                 BASIC INFO CARD
            ──────────────────────────────────────────────────────── -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('dashboard.leads.show.basic_info') }}</h3>

                        {{-- Enrolled indicator — soft green badge (same palette as index) --}}
                        @if($lead->status === \App\Enums\LeadStatus::Enrolled)
                            <div class="card-actions">
                                <span class="badge badge-sm bg-green-lt lead-status-badge">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l5 5l10 -10"/>
                                    </svg>
                                    {{ __('dashboard.leads.show.enrolled') }}
                                </span>
                            </div>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="datagrid">
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.full_name') }}</div>
                                <div class="datagrid-content">{{ $lead->full_name }}</div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.email') }}</div>
                                <div class="datagrid-content">
                                    @if($lead->email)
                                        <a href="mailto:{{ $lead->email }}" class="text-reset">{{ $lead->email }}</a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.phone') }}</div>
                                <div class="datagrid-content">
                                    @if($lead->phone)
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2"/>
                                        </svg>
                                        {{ $lead->phone }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.source') }}</div>
                                <div class="datagrid-content">
                                    <span class="badge badge-sm bg-azure-lt">{{ $lead->source_label }}</span>
                                </div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.status') }}</div>
                                <div class="datagrid-content">
                                    <span class="badge badge-sm {{ $statusColorMap[$lead->status->value] ?? 'bg-secondary-lt' }} lead-status-badge">
                                        {{ $lead->status_label }}
                                    </span>
                                </div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.message') }}</div>
                                <div class="datagrid-content">{{ $lead->message ?: '—' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ────────────────────────────────────────────────────────
                 ASSIGNMENT DETAILS CARD
            ──────────────────────────────────────────────────────── -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">{{ __('dashboard.leads.show.assignment_details') }}</h3></div>
                    <div class="card-body">
                        <div class="datagrid">
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.branch') }}</div>
                                <div class="datagrid-content">{{ $lead->branch->name ?? '—' }}</div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.interested_course') }}</div>
                                <div class="datagrid-content">{{ $lead->interestedCourse->title ?? '—' }}</div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.preferred_mode') }}</div>
                                <div class="datagrid-content">{{ $lead->preferred_mode ?? '—' }}</div>
                            </div>
                            @if($lead->student)
                                <div class="datagrid-item">
                                    <div class="datagrid-title">{{ __('dashboard.leads.show.converted_to_student') }}</div>
                                    <div class="datagrid-content">
                                        <a href="{{ route('dashboard.students.show', $lead->student->id) }}" class="text-reset">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M5 12l5 5l10 -10"/>
                                            </svg>
                                            {{ $lead->student->name }}
                                        </a>
                                    </div>
                                </div>
                            @endif
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.created_by') }}</div>
                                <div class="datagrid-content">{{ $lead->creator->name ?? '—' }}</div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.updated_by') }}</div>
                                <div class="datagrid-content">{{ $lead->editor->name ?? '—' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ────────────────────────────────────────────────────────
             STUDENT INFORMATION CARD (only if converted)
        ──────────────────────────────────────────────────────── -->
        @if($lead->student)
            <div class="row row-deck row-cards mt-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('dashboard.leads.show.student_information') }}</h3>
                            <div class="card-actions">
                                <span class="badge badge-sm bg-green-lt">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l5 5l10 -10"/>
                                    </svg>
                                    {{ __('dashboard.leads.show.converted_to_student') }}
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="datagrid">
                                        <div class="datagrid-item">
                                            <div class="datagrid-title">{{ __('dashboard.leads.show.student_name') }}</div>
                                            <div class="datagrid-content">{{ $lead->student->name }}</div>
                                        </div>
                                        <div class="datagrid-item">
                                            <div class="datagrid-title">{{ __('dashboard.leads.show.student_email') }}</div>
                                            <div class="datagrid-content">
                                                <a href="mailto:{{ $lead->student->email }}" class="text-reset">{{ $lead->student->email }}</a>
                                            </div>
                                        </div>
                                        <div class="datagrid-item">
                                            <div class="datagrid-title">{{ __('dashboard.leads.show.student_phone') }}</div>
                                            <div class="datagrid-content">{{ $lead->student->phone ?? '—' }}</div>
                                        </div>
                                        <div class="datagrid-item">
                                            <div class="datagrid-title">{{ __('dashboard.leads.show.student_status') }}</div>
                                            <div class="datagrid-content">
                                                @if($lead->student->is_active)
                                                    <span class="badge badge-sm bg-green-lt">
                                                        {{ __('dashboard.leads.show.active') }}
                                                    </span>
                                                @else
                                                    <span class="badge badge-sm bg-red-lt">
                                                        {{ __('dashboard.leads.show.inactive') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="datagrid">
                                        @if($lead->student->profile)
                                            <div class="datagrid-item">
                                                <div class="datagrid-title">{{ __('dashboard.leads.show.student_education_level') }}</div>
                                                <div class="datagrid-content">{{ $lead->student->profile->education_level ?? '—' }}</div>
                                            </div>
                                            <div class="datagrid-item">
                                                <div class="datagrid-title">{{ __('dashboard.leads.show.student_age') }}</div>
                                                <div class="datagrid-content">{{ $lead->student->profile->age ?? '—' }}</div>
                                            </div>
                                            <div class="datagrid-item">
                                                <div class="datagrid-title">{{ __('dashboard.leads.show.student_guardian_phone') }}</div>
                                                <div class="datagrid-content">{{ $lead->student->profile->guardian_phone ?? '—' }}</div>
                                            </div>
                                            <div class="datagrid-item">
                                                <div class="datagrid-title">{{ __('dashboard.leads.show.student_notes') }}</div>
                                                <div class="datagrid-content">{{ $lead->student->profile->notes ?? '—' }}</div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3">
                                <a href="{{ route('dashboard.students.show', $lead->student->id) }}" class="btn btn-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                        <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                                    </svg>
                                    {{ __('dashboard.leads.show.view_student_details') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('js')
<script>
function confirmDelete(event, leadId) {
    event.preventDefault();
    Swal.fire({
        title:              '{{ __("dashboard.leads.show.delete_confirm_title") }}',
        text:               '{{ __("dashboard.leads.show.delete_confirm") }}',
        icon:               'warning',
        showCancelButton:   true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor:  '#6c757d',
        confirmButtonText:  '{{ __("dashboard.leads.show.delete_confirm_button") }}',
        cancelButtonText:   '{{ __("dashboard.leads.show.cancel") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + leadId).submit();
        }
    });
}

function confirmConvert(event, leadId, leadName) {
    event.preventDefault();
    Swal.fire({
        title:              '{{ __("dashboard.leads.show.convert_confirm_title") }}',
        text:               '{{ __("dashboard.leads.show.convert_confirm") }}'.replace(':name', leadName),
        icon:               'info',
        showCancelButton:   true,
        confirmButtonColor: '#059669',
        cancelButtonColor:  '#6c757d',
        confirmButtonText:  '{{ __("dashboard.leads.show.convert_confirm_button") }}',
        cancelButtonText:   '{{ __("dashboard.leads.show.cancel") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('convert-form-' + leadId).submit();
        }
    });
}
</script>
@endpush