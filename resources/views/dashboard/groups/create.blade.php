{{-- dashboard.groups.create --}}
@extends('layouts.app')

@section('page-title', __('dashboard.groups.create.create_group'))
@section('page-pretitle', __('dashboard.groups.create.groups'))
@section('page-title', __('dashboard.groups.create.create_group'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.groups.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.groups.create.back_to_groups') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-12">
        <form method="POST" action="{{ route('dashboard.groups.store') }}" id="group-form">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.groups.create.group_information') }}</h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="code" class="form-label">{{ __('dashboard.groups.create.code') }} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="code" name="code" value="{{ old('code') }}" required>
                            @error('code')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="course_id" class="form-label">{{ __('dashboard.groups.create.course') }} <span class="text-danger">*</span></label>
                            <select class="form-select" id="course_id" name="course_id" required>
                                <option value="">{{ __('dashboard.groups.create.select_course') }}</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                        {{ $course->getTranslation('title', app()->getLocale()) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('course_id')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="branch_id" class="form-label">{{ __('dashboard.groups.create.branch') }} <span class="text-danger">*</span></label>
                            <select class="form-select" id="branch_id" name="branch_id" required>
                                <option value="">{{ __('dashboard.groups.create.select_branch') }}</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                                        {{ $branch->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('branch_id')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="assigned_instructor_id" class="form-label">{{ __('dashboard.groups.create.instructor') }}</label>
                            <select class="form-select" id="assigned_instructor_id" name="assigned_instructor_id">
                                <option value="">{{ __('dashboard.groups.create.select_instructor') }}</option>
                                @foreach($instructors as $instructor)
                                    <option value="{{ $instructor->id }}" {{ old('assigned_instructor_id') == $instructor->id ? 'selected' : '' }}>
                                        {{ $instructor->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('assigned_instructor_id')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4">
                            <label for="delivery_mode" class="form-label">{{ __('dashboard.groups.create.delivery_mode') }} <span class="text-danger">*</span></label>
                            <select class="form-select" id="delivery_mode" name="delivery_mode" required>
                                <option value="">{{ __('dashboard.groups.create.select_delivery_mode') }}</option>
                                <option value="online" {{ old('delivery_mode') == 'online' ? 'selected' : '' }}>
                                    {{ __('dashboard.groups.create.online') }}
                                </option>
                                <option value="offline" {{ old('delivery_mode') == 'offline' ? 'selected' : '' }}>
                                    {{ __('dashboard.groups.create.offline') }}
                                </option>
                                <option value="hybrid" {{ old('delivery_mode') == 'hybrid' ? 'selected' : '' }}>
                                    {{ __('dashboard.groups.create.hybrid') }}
                                </option>
                            </select>
                            @error('delivery_mode')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4">
                            <label for="capacity" class="form-label">{{ __('dashboard.groups.create.capacity') }} <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="capacity" name="capacity" value="{{ old('capacity', 10) }}" min="1" max="1000" required>
                            @error('capacity')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4">
                            <label for="status" class="form-label">{{ __('dashboard.groups.create.status') }} <span class="text-danger">*</span></label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="planned" {{ old('status', 'planned') == 'planned' ? 'selected' : '' }}>
                                    {{ __('dashboard.groups.create.planned') }}
                                </option>
                                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>
                                    {{ __('dashboard.groups.create.active') }}
                                </option>
                                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>
                                    {{ __('dashboard.groups.create.completed') }}
                                </option>
                                <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>
                                    {{ __('dashboard.groups.create.cancelled') }}
                                </option>
                                <option value="postponed" {{ old('status') == 'postponed' ? 'selected' : '' }}>
                                    {{ __('dashboard.groups.create.postponed') }}
                                </option>
                            </select>
                            @error('status')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="start_date" class="form-label">{{ __('dashboard.groups.create.start_date') }} <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                            @error('start_date')
                                <div class="text-danger mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="end_date" class="form-label">{{ __('dashboard.groups.create.end_date') }}</label>
                            <input type="date" class="form-control" id="end_date" name="end_date" value="{{ old('end_date') }}">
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
                    <h3 class="card-title">{{ __('dashboard.groups.create.group_content') }}</h3>
                    <ul class="nav nav-tabs card-header-tabs" data-bs-toggle="tabs">
                        <li class="nav-item">
                            <a href="#arabic-tab" class="nav-link active" data-bs-toggle="tab">
                                <i class="ti ti-language me-2"></i>{{ __('dashboard.groups.create.arabic') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#english-tab" class="nav-link" data-bs-toggle="tab">
                                <i class="ti ti-language me-2"></i>{{ __('dashboard.groups.create.english') }}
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
                                    <label for="ar_name" class="form-label">{{ __('dashboard.groups.create.name') }} ({{ __('dashboard.groups.create.arabic') }}) <span class="text-danger">*</span></label>
                                    <input type="hidden" name="translations[0][language]" value="ar">
                                    <input type="text" class="form-control" id="ar_name" name="translations[0][name]" value="{{ old('translations.0.name') }}" required>
                                    @error('translations.0.name')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_description" class="form-label">{{ __('dashboard.groups.create.description') }} ({{ __('dashboard.groups.create.arabic') }})</label>
                                    <textarea class="form-control" id="ar_description" name="translations[0][description]" rows="3">{{ old('translations.0.description') }}</textarea>
                                    @error('translations.0.description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_notes" class="form-label">{{ __('dashboard.groups.create.notes') }} ({{ __('dashboard.groups.create.arabic') }})</label>
                                    <textarea class="form-control" id="ar_notes" name="translations[0][notes]" rows="3">{{ old('translations.0.notes') }}</textarea>
                                    @error('translations.0.notes')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="ar_materials" class="form-label">{{ __('dashboard.groups.create.materials') }} ({{ __('dashboard.groups.create.arabic') }})</label>
                                    <textarea class="form-control" id="ar_materials" name="translations[0][materials]" rows="3">{{ old('translations.0.materials') }}</textarea>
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
                                    <label for="en_name" class="form-label">{{ __('dashboard.groups.create.name') }} ({{ __('dashboard.groups.create.english') }}) <span class="text-danger">*</span></label>
                                    <input type="hidden" name="translations[1][language]" value="en">
                                    <input type="text" class="form-control" id="en_name" name="translations[1][name]" value="{{ old('translations.1.name') }}" required>
                                    @error('translations.1.name')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_description" class="form-label">{{ __('dashboard.groups.create.description') }} ({{ __('dashboard.groups.create.english') }})</label>
                                    <textarea class="form-control" id="en_description" name="translations[1][description]" rows="3">{{ old('translations.1.description') }}</textarea>
                                    @error('translations.1.description')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_notes" class="form-label">{{ __('dashboard.groups.create.notes') }} ({{ __('dashboard.groups.create.english') }})</label>
                                    <textarea class="form-control" id="en_notes" name="translations[1][notes]" rows="3">{{ old('translations.1.notes') }}</textarea>
                                    @error('translations.1.notes')
                                        <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-12">
                                    <label for="en_materials" class="form-label">{{ __('dashboard.groups.create.materials') }} ({{ __('dashboard.groups.create.english') }})</label>
                                    <textarea class="form-control" id="en_materials" name="translations[1][materials]" rows="3">{{ old('translations.1.materials') }}</textarea>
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
                            <i class="ti ti-device-floppy me-2"></i>{{ __('dashboard.groups.create.create_group') }}
                        </button>
                        <a href="{{ route('dashboard.groups.index') }}" class="btn btn-secondary ms-2">
                            <i class="ti ti-x me-2"></i>{{ __('dashboard.groups.create.cancel') }}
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
        this.setCustomValidity('{{ __("dashboard.groups.create.end_date_before_start") }}');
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
        alert('{{ __("dashboard.groups.create.fill_name_in_both_languages") }}');
        return;
    }
});
</script>
@endpush