{{-- resources/views/dashboard/leads/create.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.leads.create.create_title'))
@section('page-pretitle', __('dashboard.leads.create.management'))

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
                        <h3 class="card-title">{{ __('dashboard.leads.create.create_new') }}</h3>
                        <div class="card-actions">
                            <a href="{{ route('dashboard.leads.index') }}" class="btn btn-ghost-primary">
                                <i class="ti ti-list me-1"></i>{{ __('dashboard.leads.create.view_all') }}
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('dashboard.leads.store') }}">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.create.full_name') }} *</label>
                                    <input type="text" class="form-control @error('full_name') is-invalid @enderror" name="full_name" value="{{ old('full_name') }}" required autofocus>
                                    @error('full_name')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.create.email') }}</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}">
                                    @error('email')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.create.phone') }} *</label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" required>
                                    @error('phone')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.create.branch') }}</label>
                                    <select class="form-select @error('branch_id') is-invalid @enderror" name="branch_id">
                                        <option value="">{{ __('dashboard.leads.create.select_branch') }}</option>
                                        @foreach($branches as $branch)
                                            <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('branch_id')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.create.interested_course') }}</label>
                                    <select class="form-select @error('interested_course_id') is-invalid @enderror" name="interested_course_id">
                                        <option value="">{{ __('dashboard.leads.create.select_course') }}</option>
                                        @foreach($courses as $course)
                                            <option value="{{ $course->id }}" {{ old('interested_course_id') == $course->id ? 'selected' : '' }}>{{ $course->title }}</option>
                                        @endforeach
                                    </select>
                                    @error('interested_course_id')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.create.preferred_mode') }}</label>
                                    <select class="form-select @error('preferred_mode') is-invalid @enderror" name="preferred_mode">
                                        <option value="">{{ __('dashboard.leads.create.select_mode') }}</option>
                                        <option value="Online" {{ old('preferred_mode') == 'Online' ? 'selected' : '' }}>Online</option>
                                        <option value="On-site" {{ old('preferred_mode') == 'On-site' ? 'selected' : '' }}>On-site</option>
                                        <option value="Hybrid" {{ old('preferred_mode') == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                                        <option value="Phone Call" {{ old('preferred_mode') == 'Phone Call' ? 'selected' : '' }}>Phone Call</option>
                                    </select>
                                    @error('preferred_mode')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.create.source') }} *</label>
                                    <select class="form-select @error('source') is-invalid @enderror" name="source" required>
                                        <option value="">{{ __('dashboard.leads.create.select_source') }}</option>
                                        @foreach($sources as $value => $label)
                                            <option value="{{ $value }}" {{ old('source') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('source')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">{{ __('dashboard.leads.create.status') }} *</label>
                                    <select class="form-select @error('status') is-invalid @enderror" name="status" required>
                                        @foreach($statuses as $value => $label)
                                            <option value="{{ $value }}" {{ old('status', App\Enums\LeadStatus::New->value) == $value ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('status')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.leads.create.message') }}</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" name="message" rows="3" placeholder="{{ __('dashboard.leads.create.message_placeholder') }}">{{ old('message') }}</textarea>
                                @error('message')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                            </div>
                            
                            <div class="card-footer bg-transparent">
                                <div class="d-flex">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ti ti-device-floppy me-2"></i>{{ __('dashboard.leads.create.save') }}
                                    </button>
                                    <a href="{{ route('dashboard.leads.index') }}" class="btn btn-link">{{ __('dashboard.leads.create.cancel') }}</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection