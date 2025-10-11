{{-- dashboard.groups.edit --}}
@extends('layouts.app')

@section('page-title', __('dashboard.groups.edit.edit_group'))
@section('page-pretitle', __('dashboard.groups.edit.groups'))
@section('page-title', __('dashboard.groups.edit.edit_group'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.groups.show', $group->id) }}" class="btn btn-outline-primary">
        <i class="ti ti-eye me-2"></i>{{ __('dashboard.groups.edit.view_group') }}
    </a>
    <a href="{{ route('dashboard.groups.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.groups.edit.back_to_groups') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-12">
        <form method="POST" action="{{ route('dashboard.groups.update', $group->id) }}" id="group-form">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.groups.edit.group_information') }}</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="code" class="form-label">{{ __('dashboard.groups.edit.code') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="code" name="code" value="{{ old('code', $group->code) }}" required>
                            @error('code')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="course_id" class="form-label">{{ __('dashboard.groups.edit.course') }} <span class="text-danger">*</span></label>
                            <select class="form-select" id="course_id" name="course_id" required>
                                <option value="">{{ __('dashboard.groups.edit.select_course') }}</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ old('course_id', $group->course_id) == $course->id ? 'selected' : '' }}>
                                        {{ $course->getTranslation('title', app()->getLocale()) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('course_id')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="branch_id" class="form-label">{{ __('dashboard.groups.edit.branch') }} <span class="text-danger">*</span></label>
                            <select class="form-select" id="branch_id" name="branch_id" required>
                                <option value="">{{ __('dashboard.groups.edit.select_branch') }}</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ old('branch_id', $group->branch_id) == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('branch_id')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="assigned_instructor_id" class="form-label">{{ __('dashboard.groups.edit.instructor') }}</label>
                            <select class="form-select" id="assigned_instructor_id" name="assigned_instructor_id">
                                <option value="">{{ __('dashboard.groups.edit.select_instructor') }}</option>
                                @foreach($instructors as $instructor)
                                    <option value="{{ $instructor->id }}" {{ old('assigned_instructor_id', $group->assigned_instructor_id) == $instructor->id ? 'selected' : '' }}>
                                        {{ $instructor->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('assigned_instructor_id')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4">
                            <label for="delivery_mode" class="form-label">{{ __('dashboard.groups.edit.delivery_mode') }} <span class="text-danger">*</span></label>
                            <select class="form-select" id="delivery_mode" name="delivery_mode" required>
                                <option value="">{{ __('dashboard.groups.edit.select_delivery_mode') }}</option>
                                <option value="online" {{ old('delivery_mode', $group->delivery_mode) == 'online' ? 'selected' : '' }}>
                                    {{ __('dashboard.groups.edit.online') }}
                                </option>
                                <option value="offline" {{ old('delivery_mode', $group->delivery_mode) == 'offline' ? 'selected' : '' }}>
                                    {{ __('dashboard.groups.edit.offline') }}
                                </option>
                                <option value="hybrid" {{ old('delivery_mode', $group->delivery_mode) == 'hybrid' ? 'selected' : '' }}>
                                    {{ __('dashboard.groups.edit.hybrid') }}
                                </option>
                            </select>
                            @error('delivery_mode')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4">
                            <label for="capacity" class="form-label">{{ __('dashboard.groups.edit.capacity') }} <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="capacity" name="capacity" value="{{ old('capacity', $group->capacity) }}" min="1" max="1000" required>
                            @error('capacity')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4">
                            <label for="status" class="form-label">{{ __('dashboard.groups.edit.status') }} <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="planned" {{ old('status', $group->status) == 'planned' ? 'selected' : '' }}>
                                    {{ __('dashboard.groups.edit.planned') }}
                                </option>
                                <option value="active" {{ old('status', $group->status) == 'active' ? 'selected' : '' }}>
                                    {{ __('dashboard.groups.edit.active') }}
                                </option>
                                <option value="completed" {{ old('status', $group->status) == 'completed' ? 'selected' : '' }}>
                                    {{ __('dashboard.groups.edit.completed') }}
                                </option>
                                <option value="cancelled" {{ old('status', $group->status) == 'cancelled' ? 'selected' : '' }}>
                                    {{ __('dashboard.groups.edit.cancelled') }}
                                </option>
                                <option value="postponed" {{ old('status', $group->status) == 'postponed' ? 'selected' : '' }}>
                                    {{ __('dashboard.groups.edit.postponed') }}
                                </option>
                            </select>
                            @error('status')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="start_date" class="form-label">{{ __('dashboard.groups.edit.start_date') }} <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date', $group->start_date->format('Y-m-d')) }}" required>
                            @error('start_date')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="end_date" class="form-label">{{ __('dashboard.groups.edit.end_date') }}</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" value="{{ old('end_date', $group->end_date?->format('Y-m-d')) }}">
                            @error('end_date')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Translations -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.groups.edit.group_content') }}</h3>
                    <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                        <li class="nav-item">
                            <a href="#arabic-tab" class="nav-link active" data-bs-toggle="tab">
                                <i class="ti ti-language me-2"></i>{{ __('dashboard.groups.edit.arabic') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#english-tab" class="nav-link" data-bs-toggle="tab">
                                <i class="ti ti-language me-2"></i>{{ __('dashboard.groups.edit.english') }}
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <!-- Arabic Tab -->
                        <div class="tab-pane active show" id="arabic-tab">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="ar_name" class="form-label">{{ __('dashboard.groups.edit.name') }} ({{ __('dashboard.groups.edit.arabic') }}) <span class="text-danger">*</span></label>
                                    <input type="hidden" name="translations[0][language]" value="ar">
                                    <input type="text" class="form-control" id="ar_name" name="translations[0][name]" value="{{ old('translations.0.name', $group->getTranslation('name', 'ar')) }}" required>
                                    @error('translations.0.name')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_description" class="form-label">{{ __('dashboard.groups.edit.description') }} ({{ __('dashboard.groups.edit.arabic') }})</label>
                                    <textarea class="form-control" id="ar_description" name="translations[0][description]" rows="3">{{ old('translations.0.description', $group->getTranslation('description', 'ar')) }}</textarea>
                                    @error('translations.0.description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_notes" class="form-label">{{ __('dashboard.groups.edit.notes') }} ({{ __('dashboard.groups.edit.arabic') }})</label>
                                    <textarea class="form-control" id="ar_notes" name="translations[0][notes]" rows="3">{{ old('translations.0.notes', $group->getTranslation('notes', 'ar')) }}</textarea>
                                    @error('translations.0.notes')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_materials" class="form-label">{{ __('dashboard.groups.edit.materials') }} ({{ __('dashboard.groups.edit.arabic') }})</label>
                                    <textarea class="form-control" id="ar_materials" name="translations[0][materials]" rows="3">{{ old('translations.0.materials', $group->getTranslation('materials', 'ar')) }}</textarea>
                                    @error('translations.0.materials')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <!-- English Tab -->
                        <div class="tab-pane" id="english-tab">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="en_name" class="form-label">{{ __('dashboard.groups.edit.name') }} ({{ __('dashboard.groups.edit.english') }}) <span class="text-danger">*</span></label>
                                    <input type="hidden" name="translations[1][language]" value="en">
                                    <input type="text" class="form-control" id="en_name" name="translations[1][name]" value="{{ old('translations.1.name', $group->getTranslation('name', 'en')) }}" required>
                                    @error('translations.1.name')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_description" class="form-label">{{ __('dashboard.groups.edit.description') }} ({{ __('dashboard.groups.edit.english') }})</label>
                                    <textarea class="form-control" id="en_description" name="translations[1][description]" rows="3">{{ old('translations.1.description', $group->getTranslation('description', 'en')) }}</textarea>
                                    @error('translations.1.description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_notes" class="form-label">{{ __('dashboard.groups.edit.notes') }} ({{ __('dashboard.groups.edit.english') }})</label>
                                    <textarea class="form-control" id="en_notes" name="translations[1][notes]" rows="3">{{ old('translations.1.notes', $group->getTranslation('notes', 'en')) }}</textarea>
                                    @error('translations.1.notes')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_materials" class="form-label">{{ __('dashboard.groups.edit.materials') }} ({{ __('dashboard.groups.edit.english') }})</label>
                                    <textarea class="form-control" id="en_materials" name="translations[1][materials]" rows="3">{{ old('translations.1.materials', $group->getTranslation('materials', 'en')) }}</textarea>
                                    @error('translations.1.materials')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="card">
                <div class="card-body">
                    <div class="d-flex">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy me-2"></i>{{ __('dashboard.groups.edit.update_group') }}
                        </button>
                        <a href="{{ route('dashboard.groups.show', $group->id) }}" class="btn btn-outline-primary ms-2">
                            <i class="ti ti-eye me-2"></i>{{ __('dashboard.groups.edit.view_group') }}
                        </a>
                        <a href="{{ route('dashboard.groups.index') }}" class="btn btn-secondary ms-2">
                            <i class="ti ti-x me-2"></i>{{ __('dashboard.groups.edit.cancel') }}
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('js')
<script>
// Date validation
document.getElementById('end_date')?.addEventListener('change', function() {
    const startDate = document.getElementById('start_date').value;
    const endDate = this.value;
    
    if (startDate && endDate && endDate < startDate) {
        this.setCustomValidity('{{ __("dashboard.groups.edit.end_date_before_start") }}');
    } else {
        this.setCustomValidity('');
    }
});

// Form validation
document.getElementById('group-form')?.addEventListener('submit', function(e) {
    const arName = document.getElementById('ar_name')?.value;
    const enName = document.getElementById('en_name')?.value;
    
    if (!arName || !enName) {
        e.preventDefault();
        alert('{{ __("dashboard.groups.edit.fill_name_in_both_languages") }}');
        return;
    }
});
</script>
@endpush