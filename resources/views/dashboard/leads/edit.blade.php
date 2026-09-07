{{-- resources/views/dashboard/leads/edit.blade.php --}}
@extends('layouts.app')

@push('css')
<style>
    .lead-status-badge { font-weight: 500; }
</style>
@endpush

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
                            <div class="card-actions d-flex align-items-center gap-2">
                                <span class="badge badge-sm bg-green-lt lead-status-badge">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M5 12l5 5l10 -10"/>
                                    </svg>
                                    {{ __('dashboard.leads.edit.enrolled') }}
                                </span>
                                @if($lead->student)
                                    <a href="{{ route('dashboard.students.show', $lead->student->id) }}" class="btn btn-sm btn-success">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M5 12l5 5l10 -10"/>
                                        </svg>
                                        {{ __('dashboard.leads.edit.view_student') }}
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
                                    <select class="form-select @error('source_id') is-invalid @enderror" name="source_id" required>
                                        <option value="">{{ __('dashboard.leads.edit.select_source') }}</option>
                                        @foreach($sources as $source)
                                            <option value="{{ $source->id }}" {{ old('source_id', $lead->source_id) == $source->id ? 'selected' : '' }}>{{ $source->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('source')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.edit.status') }} *</label>
                                    <select class="form-select @error('status') is-invalid @enderror" name="status" required {{ $lead->status === \App\Enums\LeadStatus::Enrolled ? 'disabled' : '' }}>
                                        @foreach($statuses as $value => $label)
                                            <option value="{{ $value }}" {{ old('status', $lead->status->value) == $value ? 'selected' : '' }}>{{ $label }}</option>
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
                                <div class="alert alert-info d-flex align-items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                                        <path d="M12 9h.01"/><path d="M11 12h1v4h1"/>
                                    </svg>
                                    <div>{{ __('dashboard.leads.edit.converted_to_student', ['student' => $lead->student->name]) }}</div>
                                </div>
                            @endif

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary" {{ $lead->status === \App\Enums\LeadStatus::Enrolled ? 'disabled' : '' }}>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2"/>
                                        <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>
                                        <path d="M14 14h-4"/><path d="M12 14v-4"/>
                                        <path d="M16 4v4h4"/>
                                    </svg>
                                    {{ __('dashboard.leads.edit.update') }}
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
                        <h3 class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                            </svg>
                            {{ __('dashboard.leads.edit.convert_to_student') }}
                        </h3>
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
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 5l0 14"/><path d="M5 12l14 0"/>
                                    </svg>
                                    {{ __('dashboard.leads.edit.convert_to_student') }}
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
        title:              '{{ __("dashboard.leads.edit.convert_confirm_title") }}',
        text:               '{{ __("dashboard.leads.edit.convert_confirm") }}'.replace(':name', leadName),
        icon:               'info',
        showCancelButton:   true,
        confirmButtonColor: '#059669',
        cancelButtonColor:  '#6c757d',
        confirmButtonText:  '{{ __("dashboard.leads.edit.convert_confirm_button") }}',
        cancelButtonText:   '{{ __("dashboard.leads.edit.cancel") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('convert-form').submit();
        }
    });
}
</script>
@endpush