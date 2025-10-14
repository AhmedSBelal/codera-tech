{{-- resources/views/dashboard/leads/show.blade.php --}}
@extends('layouts.app')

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
                <i class="ti ti-user-plus me-2"></i>{{ __('dashboard.leads.show.convert_to_student') }}
            </button>
        </form>
    @else
        <a href="{{ route('dashboard.students.show', $lead->student->id) }}" class="btn btn-success me-2" title="{{ __('dashboard.leads.show.view_student') }}">
            <i class="ti ti-user-check me-2"></i>{{ __('dashboard.leads.show.view_student') }}
        </a>
    @endif
    
    <a href="{{ route('dashboard.leads.edit', $lead) }}" class="btn btn-primary me-2">
        <i class="ti ti-edit me-2"></i>{{ __('dashboard.leads.show.edit') }}
    </a>
    
    <form action="{{ route('dashboard.leads.destroy', $lead) }}" method="POST" style="display: inline-block;" id="delete-form-{{ $lead->id }}">
        @csrf @method('DELETE')
        <button type="button" class="btn btn-danger" title="{{ __('dashboard.leads.show.delete') }}" onclick="confirmDelete(event, '{{ $lead->id }}')">
            <i class="ti ti-trash me-2"></i>{{ __('dashboard.leads.show.delete') }}
        </button>
    </form>
@endsection

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('dashboard.leads.show.basic_info') }}</h3>
                    @if($lead->status === \App\Enums\LeadStatus::Enrolled)
                        <div class="card-actions">
                            <span class="badge bg-green">{{ __('dashboard.leads.show.enrolled') }}</span>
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
                                <div class="datagrid-content">{{ $lead->email ?? '-' }}</div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.phone') }}</div>
                                <div class="datagrid-content">{{ $lead->phone }}</div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.source') }}</div>
                                <div class="datagrid-content">{{ $lead->source_label }}</div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.status') }}</div>
                                <div class="datagrid-content">
                                    <span class="badge {{ $lead->status === \App\Enums\LeadStatus::Enrolled ? 'bg-green' : 'bg-blue' }}">
                                        {{ $lead->status_label }}
                                    </span>
                                </div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.message') }}</div>
                                <div class="datagrid-content">{{ $lead->message ?: '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">{{ __('dashboard.leads.show.assignment_details') }}</h3></div>
                    <div class="card-body">
                        <div class="datagrid">
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.branch') }}</div>
                                <div class="datagrid-content">{{ $lead->branch->name ?? '-' }}</div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.interested_course') }}</div>
                                <div class="datagrid-content">{{ $lead->interestedCourse->title ?? '-' }}</div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.preferred_mode') }}</div>
                                <div class="datagrid-content">{{ $lead->preferred_mode ?? '-' }}</div>
                            </div>
                            @if($lead->student)
                                <div class="datagrid-item">
                                    <div class="datagrid-title">{{ __('dashboard.leads.show.converted_to_student') }}</div>
                                    <div class="datagrid-content">
                                        <a href="{{ route('dashboard.students.show', $lead->student->id) }}" class="text-reset">
                                            {{ $lead->student->name }}
                                        </a>
                                    </div>
                                </div>
                            @endif
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.created_by') }}</div>
                                <div class="datagrid-content">{{ $lead->creator->name ?? '-' }}</div>
                            </div>
                            <div class="datagrid-item">
                                <div class="datagrid-title">{{ __('dashboard.leads.show.updated_by') }}</div>
                                <div class="datagrid-content">{{ $lead->editor->name ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Show student information if lead has been converted -->
        @if($lead->student)
            <div class="row row-deck row-cards mt-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('dashboard.leads.show.student_information') }}</h3>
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
                                            <div class="datagrid-content">{{ $lead->student->email }}</div>
                                        </div>
                                        <div class="datagrid-item">
                                            <div class="datagrid-title">{{ __('dashboard.leads.show.student_phone') }}</div>
                                            <div class="datagrid-content">{{ $lead->student->phone ?? '-' }}</div>
                                        </div>
                                        <div class="datagrid-item">
                                            <div class="datagrid-title">{{ __('dashboard.leads.show.student_status') }}</div>
                                            <div class="datagrid-content">
                                                @if($lead->student->is_active)
                                                    <span class="badge bg-green">{{ __('dashboard.leads.show.active') }}</span>
                                                @else
                                                    <span class="badge bg-red">{{ __('dashboard.leads.show.inactive') }}</span>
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
                                                <div class="datagrid-content">{{ $lead->student->profile->education_level ?? '-' }}</div>
                                            </div>
                                            <div class="datagrid-item">
                                                <div class="datagrid-title">{{ __('dashboard.leads.show.student_age') }}</div>
                                                <div class="datagrid-content">{{ $lead->student->profile->age ?? '-' }}</div>
                                            </div>
                                            <div class="datagrid-item">
                                                <div class="datagrid-title">{{ __('dashboard.leads.show.student_guardian_phone') }}</div>
                                                <div class="datagrid-content">{{ $lead->student->profile->guardian_phone ?? '-' }}</div>
                                            </div>
                                            <div class="datagrid-item">
                                                <div class="datagrid-title">{{ __('dashboard.leads.show.student_notes') }}</div>
                                                <div class="datagrid-content">{{ $lead->student->profile->notes ?? '-' }}</div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3">
                                <a href="{{ route('dashboard.students.show', $lead->student->id) }}" class="btn btn-primary">
                                    <i class="ti ti-eye me-2"></i>{{ __('dashboard.leads.show.view_student_details') }}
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
        title: '{{ __("dashboard.leads.show.delete_confirm_title") }}', 
        text: '{{ __("dashboard.leads.show.delete_confirm") }}', 
        icon: 'warning', 
        showCancelButton: true,
        confirmButtonColor: '#dc3545', 
        cancelButtonColor: '#6c757d',
        confirmButtonText: '{{ __("dashboard.leads.show.delete_confirm_button") }}', 
        cancelButtonText: '{{ __("dashboard.leads.show.cancel") }}'
    }).then((result) => { 
        if (result.isConfirmed) { 
            document.getElementById('delete-form-' + leadId).submit(); 
        } 
    });
}

function confirmConvert(event, leadId, leadName) {
    event.preventDefault();
    Swal.fire({
        title: '{{ __("dashboard.leads.show.convert_confirm_title") }}', 
        text: '{{ __("dashboard.leads.show.convert_confirm") }}'.replace(':name', leadName), 
        icon: 'info', 
        showCancelButton: true,
        confirmButtonColor: '#059669', 
        cancelButtonColor: '#6c757d',
        confirmButtonText: '{{ __("dashboard.leads.show.convert_confirm_button") }}', 
        cancelButtonText: '{{ __("dashboard.leads.show.cancel") }}'
    }).then((result) => { 
        if (result.isConfirmed) { 
            document.getElementById('convert-form-' + leadId).submit(); 
        } 
    });
}
</script>
@endpush