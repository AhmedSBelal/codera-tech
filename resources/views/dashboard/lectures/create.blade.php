{{-- dashboard.lectures.create --}}
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.create.title'))
@section('page-pretitle', __('dashboard.lectures.create.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.lectures.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.lectures.create.back') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.lectures.create.create_lecture') }}</h3>
            </div>
            <div class="card-body">
                <form id="lectureForm" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="group_id" class="form-label">{{ __('dashboard.lectures.create.group') }}</label>
                        <select class="form-select" id="group_id" name="group_id" required>
                            <option value="">{{ __('dashboard.lectures.create.select_group') }}</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}" {{ old('group_id') == $group->id ? 'selected' : '' }}>
                                    {{ $group->name ?: $group->code }}
                                </option>
                            @endforeach
                        </select>
                        @error('group_id')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="lecture_number" class="form-label">{{ __('dashboard.lectures.create.lecture_number') }}</label>
                        <input type="number" class="form-control" id="lecture_number" name="lecture_number" 
                               value="{{ old('lecture_number') }}" min="1" required>
                        @error('lecture_number')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="date" class="form-label">{{ __('dashboard.lectures.create.date') }}</label>
                        <input type="date" class="form-control" id="date" name="date" 
                               value="{{ old('date') }}" min="{{ now()->format('Y-m-d') }}" required>
                        @error('date')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_time" class="form-label">{{ __('dashboard.lectures.create.start_time') }}</label>
                            <input type="time" class="form-control" id="start_time" name="start_time" 
                                   value="{{ old('start_time') }}" required>
                            @error('start_time')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_time" class="form-label">{{ __('dashboard.lectures.create.end_time') }}</label>
                            <input type="time" class="form-control" id="end_time" name="end_time" 
                                   value="{{ old('end_time') }}" required>
                            @error('end_time')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="instructor_id" class="form-label">{{ __('dashboard.lectures.create.instructor') }}</label>
                        <select class="form-select" id="instructor_id" name="instructor_id">
                            <option value="">{{ __('dashboard.lectures.create.select_instructor') }}</option>
                            @foreach($instructors as $instructor)
                                <option value="{{ $instructor->id }}" {{ old('instructor_id') == $instructor->id ? 'selected' : '' }}>
                                    {{ $instructor->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('instructor_id')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="topics_covered" class="form-label">{{ __('dashboard.lectures.create.topics_covered') }}</label>
                        <textarea class="form-control" id="topics_covered" name="topics_covered" 
                                  rows="4" placeholder="{{ __('dashboard.lectures.create.topics_placeholder') }}">{{ old('topics_covered') }}</textarea>
                        @error('topics_covered')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="delivered" name="delivered" value="1" 
                                   {{ old('delivered') ? 'checked' : '' }}>
                            <label class="form-check-label" for="delivered">
                                {{ __('dashboard.lectures.create.mark_as_delivered') }}
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('dashboard.lectures.index') }}" class="btn btn-secondary me-2">
                            {{ __('dashboard.lectures.create.cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary" id="saveButton">
                            {{ __('dashboard.lectures.create.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.lectures.create.help') }}</h3>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h5>{{ __('dashboard.lectures.create.lecture_number_note') }}</h5>
                    <p class="text-muted">{{ __('dashboard.lectures.create.lecture_number_description') }}</p>
                </div>
                
                <div class="mb-3">
                    <h5>{{ __('dashboard.lectures.create.date_note') }}</h5>
                    <p class="text-muted">{{ __('dashboard.lectures.create.date_description') }}</p>
                </div>
                
                <div class="mb-3">
                    <h5>{{ __('dashboard.lectures.create.instructor_note') }}</h5>
                    <p class="text-muted">{{ __('dashboard.lectures.create.instructor_description') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('lectureForm');
    const saveButton = document.getElementById('saveButton');
    
    // Set form action
    form.action = '{{ route("dashboard.lectures.store") }}';
    
    // Store the base URL for the show route
    const showUrlBase = '{{ route("dashboard.lectures.show", ":id") }}';
    
    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate time
        const startTime = document.getElementById('start_time').value;
        const endTime = document.getElementById('end_time').value;
        
        if (startTime >= endTime) {
            Swal.fire({
                icon: 'error',
                title: '{{ __("dashboard.lectures.create.time_error") }}',
                text: '{{ __("dashboard.lectures.create.end_time_after_start") }}'
            });
            return;
        }
        
        // Show loading state
        saveButton.disabled = true;
        saveButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __("dashboard.lectures.create.saving") }}';
        
        // Submit form via AJAX
        const formData = new FormData(form);
        
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(data => {
                    throw new Error(data.message || 'An error occurred');
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: '{{ __("dashboard.lectures.create.success") }}',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    // Redirect to show page
                    window.location.href = showUrlBase.replace(':id', data.data.id);
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __("dashboard.lectures.create.error") }}',
                    text: data.message || '{{ __("dashboard.lectures.create.save_error") }}'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: '{{ __("dashboard.lectures.create.error") }}',
                text: error.message || '{{ __("dashboard.lectures.create.save_error") }}'
            });
        })
        .finally(() => {
            // Reset button state
            saveButton.disabled = false;
            saveButton.innerHTML = '{{ __("dashboard.lectures.create.save") }}';
        });
    });
});
</script>
@endpush