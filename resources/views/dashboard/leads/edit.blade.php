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
                    <div class="card-header"><h3 class="card-title">{{ __('dashboard.leads.edit.edit_lead', ['name' => $lead->full_name]) }}</h3></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('dashboard.leads.update', $lead) }}">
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
                                    <label class="form-label">{{ __('dashboard.leads.edit.assigned_to') }}</label>
                                    <select class="form-select @error('assigned_to') is-invalid @enderror" name="assigned_to">
                                        <option value="">{{ __('dashboard.leads.edit.select_student') }}</option>
                                        @foreach($students as $student)
                                            <option value="{{ $student->id }}" {{ old('assigned_to', $lead->assigned_to) == $student->id ? 'selected' : '' }}>{{ $student->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('assigned_to')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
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
                                    <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                                        @foreach($statuses as $value => $label)
                                            <option value="{{ $value }}" {{ old('status', $lead->status) == $value ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('status')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.leads.edit.message') }}</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" name="message" rows="3">{{ old('message', $lead->message) }}</textarea>
                                @error('message')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-2"></i>{{ __('dashboard.leads.edit.update') }}</button>
                                <a href="{{ route('dashboard.leads.index') }}" class="btn btn-link">{{ __('dashboard.leads.edit.cancel') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection