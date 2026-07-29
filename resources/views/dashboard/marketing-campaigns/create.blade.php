{{-- resources/views/dashboard/marketing-campaigns/create.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.campaigns.create.create_campaign'))
@section('page-pretitle', __('dashboard.campaigns.create.management'))

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.marketing-campaigns.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.campaigns.create.back') }}
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.campaigns.create.create_campaign') }}</h3>
            </div>
            <form action="{{ route('dashboard.marketing-campaigns.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.campaigns.create.name') }} <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name') }}" required autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.campaigns.create.description') }}</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                  rows="3">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('dashboard.campaigns.create.course') }}</label>
                            <select name="course_id" class="form-select @error('course_id') is-invalid @enderror">
                                <option value="">{{ __('dashboard.campaigns.create.none') }}</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                        {{ $course->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('course_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('dashboard.campaigns.create.branch') }}</label>
                            <select name="branch_id" class="form-select @error('branch_id') is-invalid @enderror">
                                <option value="">{{ __('dashboard.campaigns.create.none') }}</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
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
                            <label class="form-label">{{ __('dashboard.campaigns.create.start_date') }} <span class="text-danger">*</span></label>
                            <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" 
                                   value="{{ old('start_date', date('Y-m-d')) }}" required>
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('dashboard.campaigns.create.end_date') }}</label>
                            <input type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror" 
                                   value="{{ old('end_date') }}">
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.campaigns.create.budget') }} <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="budget" class="form-control @error('budget') is-invalid @enderror" 
                                   value="{{ old('budget', 0) }}" step="0.01" min="0" required>
                            <span class="input-group-text">EGP</span>
                        </div>
                        @error('budget')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.campaigns.create.status') }}</label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>{{ __('dashboard.campaigns.create.draft') }}</option>
                            <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>{{ __('dashboard.campaigns.create.active') }}</option>
                            <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>{{ __('dashboard.campaigns.create.completed') }}</option>
                            <option value="cancelled" {{ old('status') === 'cancelled' ? 'selected' : '' }}>{{ __('dashboard.campaigns.create.cancelled') }}</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-check me-2"></i>{{ __('dashboard.campaigns.create.create') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection