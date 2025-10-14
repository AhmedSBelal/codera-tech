{{-- resources/views/dashboard/leads/edit.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.leads.edit.edit_title'))
@section('page-pretitle', __('dashboard.leads.edit.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('content')
<div class="page-body">
    <div class="container-xl">
        <div class="row row-deck row-cards">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('dashboard.leads.edit.edit_lead', ['name' => $lead->full_name]) }}</h3>
                        @if($lead->status === \App\Enums\LeadStatus::Enrolled)
                            <div class="card-actions">
                                <span class="badge bg-green">{{ __('dashboard.leads.edit.enrolled') }}</span>
                                @if($lead->student)
                                    <a href="{{ route('dashboard.students.show', $lead->student->id) }}" class="btn btn-sm btn-success">
                                        <i class="ti ti-user-check me-1"></i>{{ __('dashboard.leads.edit.view_student') }}
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('dashboard.leads.update', $lead) }}" id="update-form">
                            @csrf @method('PUT')
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.edit.full_name') }} *</label>
                                    <input type="text" class="form-control @error('full_name') is-invalid @enderror" name="full_name" value="{{ old('full_name', $lead->full_name) }}" required>
                                    @error('full_name')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.edit.email') }}</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $lead->email) }}">
                                    @error('email')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.edit.phone') }} *</label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone', $lead->phone) }}" required>
                                    @error('phone')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.edit.branch') }}</label>
                                    <select class="form-select @error('branch_id') is-invalid @enderror" name="branch_id">
                                        <option value="">{{ __('dashboard.leads.edit.select_branch') }}</option>
                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}" {{ old('branch_id', $lead->branch_id) == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('branch_id')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.edit.interested_course') }}</label>
                                    <select class="form-select @error('interested_course_id') is-invalid @enderror" name="interested_course_id">
                                        <option value="">{{ __('dashboard.leads.edit.select_course') }}</option>
                                        @foreach($courses as $course)
                                            <option value="{{ $course->id }}" {{ old('interested_course_id', $lead->interested_course_id) == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                                        @endforeach
                                    </select>
                                    @error('interested_course_id')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.edit.preferred_mode') }}</label>
                                    <select class="form-select @error('preferred_mode') is-invalid @enderror" name="preferred_mode">
                                        <option value="">{{ __('dashboard.leads.edit.select_mode') }}</option>
                                        <option value="Online" {{ old('preferred_mode', $lead->preferred_mode) == 'Online' ? 'selected' : '' }}>Online</option>
                                        <option value="On-site" {{ old('preferred_mode', $lead->preferred_mode) == 'On-site' ? 'selected' : '' }}>On-site</option>
                                        <option value="Hybrid" {{ old('preferred_mode', $lead->preferred_mode) == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                                        <option value="Phone Call" {{ old('preferred_mode', $lead->preferred_mode) == 'Phone Call' ? 'selected' : '' }}>Phone Call</option>
                                    </select>
                                    @error('preferred_mode')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.edit.source') }} *</label>
                                    <select class="form-select @error('source') is-invalid @enderror" name="source" required>
                                        <option value="">{{ __('dashboard.leads.edit.select_source') }}</option>
                                        @foreach($sources as $value => $label)
                                            <option value="{{ $value }}" {{ old('source', $lead->source) == $value ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('source')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.edit.status') }} *</label>
                                    <select class="form-select @error('status') is-invalid @enderror" name="status" required {{ $lead->status === \App\Enums\LeadStatus::Enrolled ? 'disabled' : '' }}>
                                        @foreach($statuses as $value => $label)
                                            <option value="{{ $value }}" {{ old('status', $lead->status) == $value ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('status')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                    @if($lead->status === \App\Enums\LeadStatus::Enrolled)
                                        <small class="form-text text-muted">{{ __('dashboard.leads.edit.status_locked') }}</small>
                                    @endif
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.leads.edit.message') }}</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" name="message" rows="3">{{ old('message', $lead->message) }}</textarea>
                                @error('message')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                            </div>
                            
                            @if($lead->status === \App\Enums\LeadStatus::Enrolled && $lead->student)
                                <div class="alert alert-info">
                                    <i class="ti ti-info-circle me-2"></i>
                                    {{ __('dashboard.leads.edit.converted_to_student', ['student' => $lead->student->name]) }}
                                </div>
                            @endif
                            
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary" {{ $lead->status === \App\Enums\LeadStatus::Enrolled ? 'disabled' : '' }}>
                                    <i class="ti ti-device-floppy me-2"></i>{{ __('dashboard.leads.edit.update') }}
                                </button>
                                <a href="{{ route('dashboard.leads.index') }}" class="btn btn-link">{{ __('dashboard.leads.edit.cancel') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Convert to Student Section - Only show if lead is not enrolled -->
        @if($lead->status !== \App\Enums\LeadStatus::Enrolled && !$lead->student)
            <div class="col-12 mt-3">
                <div class="card border-success">
                    <div class="card-header bg-success-lt">
                        <h3 class="card-title">{{ __('dashboard.leads.edit.convert_to_student') }}</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-muted mb-3">{{ __('dashboard.leads.edit.convert_description') }}</p>
                        
                        <form action="{{ route('dashboard.leads.convert', $lead) }}" method="POST" id="convert-form">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.edit.student_name') }}</label>
                                    <input type="text" class="form-control" value="{{ $lead->full_name }}" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.edit.student_email') }}</label>
                                    <input type="email" class="form-control" value="{{ $lead->email }}" readonly>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.edit.student_phone') }}</label>
                                    <input type="tel" class="form-control" value="{{ $lead->phone }}" readonly>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.edit.student_branch') }}</label>
                                    <input type="text" class="form-control" value="{{ $lead->branch->name ?? '-' }}" readonly>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <button type="button" class="btn btn-success" onclick="confirmConvert(event, '{{ $lead->id }}', '{{ $lead->full_name }}')">
                                    <i class="ti ti-user-plus me-2"></i>{{ __('dashboard.leads.edit.convert_to_student') }}
                                </button>
                                <a href="{{ route('dashboard.leads.show', $lead) }}" class="btn btn-link">{{ __('dashboard.leads.edit.cancel') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('js')
<script>
function confirmConvert(event, leadId, leadName) {
    event.preventDefault();
    Swal.fire({
        title: '{{ __("dashboard.leads.edit.convert_confirm_title") }}', 
        text: '{{ __("dashboard.leads.edit.convert_confirm") }}'.replace(':name', leadName), 
        icon: 'info', 
        showCancelButton: true,
        confirmButtonColor: '#059669', 
        cancelButtonColor: '#6c757d',
        confirmButtonText: '{{ __("dashboard.leads.edit.convert_confirm_button") }}', 
        cancelButtonText: '{{ __("dashboard.leads.edit.cancel") }}'
    }).then((result) => { 
        if (result.isConfirmed) { 
            document.getElementById('convert-form').submit(); 
        } 
    });
}
</script>
@endpush