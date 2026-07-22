{{-- resources/views/dashboard/marketing-campaigns/edit.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.campaigns.index.edit_campaign'))
@section('page-pretitle', $marketingCampaign->name)

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.marketing-campaigns.show', $marketingCampaign) }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.campaigns.index.back') }}
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.campaigns.index.edit_campaign') }}</h3>
            </div>
            <form action="{{ route('dashboard.marketing-campaigns.update', $marketingCampaign) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.campaigns.index.name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name', $marketingCampaign->name) }}" required autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.campaigns.index.description') }}</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                  rows="3">{{ old('description', $marketingCampaign->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('dashboard.campaigns.index.course') }}</label>
                            <select name="course_id" class="form-select @error('course_id') is-invalid @enderror">
                                <option value="">{{ __('dashboard.campaigns.index.none') }}</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ old('course_id', $marketingCampaign->course_id) == $course->id ? 'selected' : '' }}>
                                        {{ $course->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('course_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('dashboard.campaigns.index.branch') }}</label>
                            <select name="branch_id" class="form-select @error('branch_id') is-invalid @enderror">
                                <option value="">{{ __('dashboard.campaigns.index.none') }}</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ old('branch_id', $marketingCampaign->branch_id) == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('branch_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('dashboard.campaigns.index.start_date') }} <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" 
                                   value="{{ old('start_date', $marketingCampaign->start_date->format('Y-m-d')) }}" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('dashboard.campaigns.index.end_date') }}</label>
                            <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" 
                                   value="{{ old('end_date', $marketingCampaign->end_date?->format('Y-m-d')) }}">
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.campaigns.index.budget') }} <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="budget" class="form-control @error('budget') is-invalid @enderror" 
                                   value="{{ old('budget', $marketingCampaign->budget) }}" step="0.01" min="0" required>
                            <span class="input-group-text">EGP</span>
                        </div>
                        @error('budget')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.campaigns.index.status') }}</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="draft" {{ old('status', $marketingCampaign->status) === 'draft' ? 'selected' : '' }}>{{ __('dashboard.campaigns.index.draft') }}</option>
                            <option value="active" {{ old('status', $marketingCampaign->status) === 'active' ? 'selected' : '' }}>{{ __('dashboard.campaigns.index.active') }}</option>
                            <option value="completed" {{ old('status', $marketingCampaign->status) === 'completed' ? 'selected' : '' }}>{{ __('dashboard.campaigns.index.completed') }}</option>
                            <option value="cancelled" {{ old('status', $marketingCampaign->status) === 'cancelled' ? 'selected' : '' }}>{{ __('dashboard.campaigns.index.cancelled') }}</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-check me-2"></i>{{ __('dashboard.campaigns.index.update') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection