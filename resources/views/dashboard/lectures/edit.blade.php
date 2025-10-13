{{-- dashboard.lectures.edit --}}
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.edit.title'))
@section('page-pretitle', __('dashboard.lectures.edit.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.lectures.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.lectures.edit.back') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.lectures.edit.edit_lecture') }}</h3>
            </div>
            <div class="card-body">
                <form id="lectureForm" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="id" value="{{ $lecture->id }}">
                    
                    <div class="mb-3">
                        <label for="group_id" class="form-label">{{ __('dashboard.lectures.edit.group') }}</label>
                        <select class="form-select" id="group_id" name="group_id" required>
                            <option value="">{{ __('dashboard.lectures.edit.select_group') }}</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}" {{ old('group_id', $lecture->group_id) == $group->id ? 'selected' : '' }}>
                                    {{ $group->name ?: $group->code }}
                                </option>
                            @endforeach
                        </select>
                        @error('group_id')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="lecture_number" class="form-label">{{ __('dashboard.lectures.edit.lecture_number') }}</label>
                        <input type="number" class="form-control" id="lecture_number" name="lecture_number" 
                               value="{{ old('lecture_number', $lecture->lecture_number) }}" min="1" required>
                        @error('lecture_number')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="date" class="form-label">{{ __('dashboard.lectures.edit.date') }}</label>
                        <input type="date" class="form-control" id="date" name="date" 
                               value="{{ old('date', $lecture->date->format('Y-m-d')) }}" required>
                        @error('date')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_time" class="form-label">{{ __('dashboard.lectures.edit.start_time') }}</label>
                            <input type="time" class="form-control" id="start_time" name="start_time" 
                                   value="{{ old('start_time', $lecture->start_time->format('H:i')) }}" required>
                            @error('start_time')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_time" class="form-label">{{ __('dashboard.lectures.edit.end_time') }}</label>
                            <input type="time" class="form-control" id="end_time" name="end_time" 
                                   value="{{ old('end_time', $lecture->end_time->format('H:i')) }}" required>
                            @error('end_time')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="instructor_id" class="form-label">{{ __('dashboard.lectures.edit.instructor') }}</label>
                        <select class="form-select" id="instructor_id" name="instructor_id">
                            <option value="">{{ __('dashboard.lectures.edit.select_instructor') }}</option>
                            @foreach($instructors as $instructor)
                                <option value="{{ $instructor->id }}" {{ old('instructor_id', $lecture->instructor_id) == $instructor->id ? 'selected' : '' }}>
                                    {{ $instructor->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('instructor_id')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="topics_covered" class="form-label">{{ __('dashboard.lectures.edit.topics_covered') }}</label>
                        <textarea class="form-control" id="topics_covered" name="topics_covered" 
                                  rows="4" placeholder="{{ __('dashboard.lectures.edit.topics_placeholder') }}">{{ old('topics_covered', $lecture->topics_covered) }}</textarea>
                        @error('topics_covered')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="delivered" name="delivered" value="1" 
                                   {{ old('delivered', $lecture->delivered) ? 'checked' : '' }}>
                            <label class="form-check-label" for="delivered">
                                {{ __('dashboard.lectures.edit.mark_as_delivered') }}
                            </label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="enable_evaluations" name="enable_evaluations" value="1" 
                                   {{ old('enable_evaluations', $lecture->enable_evaluations ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="enable_evaluations">
                                {{ __('dashboard.lectures.edit.enable_evaluations') }}
                            </label>
                        </div>
                    </div>
                    
                    <!-- Evaluations Section -->
                    <div id="evaluationsSection" class="mb-3" style="{{ old('enable_evaluations', $lecture->enable_evaluations ?? false) ? '' : 'display: none;' }}">
                        <h4>{{ __('dashboard.lectures.edit.student_evaluations') }}</h4>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>{{ __('dashboard.lectures.edit.student_name') }}</th>
                                        <th>{{ __('dashboard.lectures.edit.participation_score') }}</th>
                                        <th>{{ __('dashboard.lectures.edit.understanding_score') }}</th>
                                        <th>{{ __('dashboard.lectures.edit.homework_completion') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($lecture->group))
                                        @foreach($lecture->group->activeMembers()->with('student')->get() as $member)
                                            @php
                                                $student = $member->student;
                                                $existingEvaluation = $lecture->instructorEvaluations()->where('student_id', $student->id)->first();
                                            @endphp
                                            <tr>
                                                <td>{{ $student->name }}</td>
                                                <td>
                                                    <select class="form-select" name="evaluations[{{ $student->id }}][participation_score]">
                                                        <option value="">{{ __('dashboard.lectures.edit.select_score') }}</option>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <option value="{{ $i }}" {{ old("evaluations.{$student->id}.participation_score", $existingEvaluation->participation_score ?? '') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                                        @endfor
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-select" name="evaluations[{{ $student->id }}][understanding_score]">
                                                        <option value="">{{ __('dashboard.lectures.edit.select_score') }}</option>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <option value="{{ $i }}" {{ old("evaluations.{$student->id}.understanding_score", $existingEvaluation->understanding_score ?? '') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                                        @endfor
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-select" name="evaluations[{{ $student->id }}][homework_completion]">
                                                        <option value="">{{ __('dashboard.lectures.edit.select_score') }}</option>
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <option value="{{ $i }}" {{ old("evaluations.{$student->id}.homework_completion", $existingEvaluation->homework_completion ?? '') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                                        @endfor
                                                    </select>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="4" class="p-2">
                                                    <div class="mb-2">
                                                        <label class="form-label small">{{ __('dashboard.lectures.edit.instructor_notes') }}</label>
                                                        <textarea class="form-control" name="evaluations[{{ $student->id }}][instructor_notes]" rows="2" placeholder="{{ __('dashboard.lectures.edit.notes_placeholder') }}">{{ old("evaluations.{$student->id}.instructor_notes", $existingEvaluation->instructor_notes ?? '') }}</textarea>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('dashboard.lectures.index') }}" class="btn btn-secondary me-2">
                            {{ __('dashboard.lectures.edit.cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary" id="saveButton">
                            {{ __('dashboard.lectures.edit.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.lectures.edit.help') }}</h3>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h5>{{ __('dashboard.lectures.edit.lecture_number_note') }}</h5>
                    <p class="text-muted">{{ __('dashboard.lectures.edit.lecture_number_description') }}</p>
                </div>
                
                <div class="mb-3">
                    <h5>{{ __('dashboard.lectures.edit.date_note') }}</h5>
                    <p class="text-muted">{{ __('dashboard.lectures.edit.date_description') }}</p>
                </div>
                
                <div class="mb-3">
                    <h5>{{ __('dashboard.lectures.edit.instructor_note') }}</h5>
                    <p class="text-muted">{{ __('dashboard.lectures.edit.instructor_description') }}</p>
                </div>
                
                <div class="mb-3">
                    <h5>{{ __('dashboard.lectures.edit.evaluations_note') }}</h5>
                    <p class="text-muted">{{ __('dashboard.lectures.edit.evaluations_description') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<!-- Make sure SweetAlert2 is loaded -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('lectureForm');
    const saveButton = document.getElementById('saveButton');
    const enableEvaluationsCheckbox = document.getElementById('enable_evaluations');
    const evaluationsSection = document.getElementById('evaluationsSection');
    
    // Set form action
    form.action = '{{ route("dashboard.lectures.update", $lecture->id) }}';
    
    // Toggle evaluations section based on checkbox
    enableEvaluationsCheckbox.addEventListener('change', function() {
        if (this.checked) {
            evaluationsSection.style.display = 'block';
        } else {
            evaluationsSection.style.display = 'none';
        }
    });
    
    // Form submission
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate time
        const startTime = document.getElementById('start_time').value;
        const endTime = document.getElementById('end_time').value;
        
        if (startTime >= endTime) {
            Swal.fire({
                icon: 'error',
                title: '{{ __("dashboard.lectures.edit.time_error") }}',
                text: '{{ __("dashboard.lectures.edit.end_time_after_start") }}'
            });
            return;
        }
        
        // Show loading state
        saveButton.disabled = true;
        saveButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __("dashboard.lectures.edit.saving") }}';
        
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
                    title: '{{ __("dashboard.lectures.edit.success") }}',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    // Redirect to show page
                    window.location.href = '{{ route("dashboard.lectures.show", $lecture->id) }}';
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __("dashboard.lectures.edit.error") }}',
                    text: data.message || '{{ __("dashboard.lectures.edit.save_error") }}'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: '{{ __("dashboard.lectures.edit.error") }}',
                text: error.message || '{{ __("dashboard.lectures.edit.save_error") }}'
            });
        })
        .finally(() => {
            // Reset button state
            saveButton.disabled = false;
            saveButton.innerHTML = '{{ __("dashboard.lectures.edit.save") }}';
        });
    });
});
</script>
@endpush