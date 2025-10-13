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
        <div class="col-lg-8 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.lectures.create.create_lecture') }}</h3>
                </div>
                <div class="card-body">
                    <form id="lectureForm" method="POST" action="{{ route('dashboard.lectures.store') }}">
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
                            <div class="col-md-6 col-sm-12 mb-3">
                                <label for="start_time" class="form-label">{{ __('dashboard.lectures.create.start_time') }}</label>
                                <input type="time" class="form-control" id="start_time" name="start_time" 
                                    value="{{ old('start_time') }}" required>
                                @error('start_time')
                                    <div class="form-text text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 col-sm-12 mb-3">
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
                        
                        <!-- Student Evaluations Section -->
                        <div class="mb-3">
                            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-3">
                                <h5 class="mb-2 mb-sm-0">{{ __('dashboard.lectures.create.student_evaluations') }}</h5>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="enable_evaluations" name="enable_evaluations" value="1" 
                                        {{ old('enable_evaluations') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="enable_evaluations">
                                        {{ __('dashboard.lectures.create.enable_evaluations') }}
                                    </label>
                                </div>
                            </div>
                            
                            <div id="evaluations_section" class="card" style="display: {{ old('enable_evaluations') ? 'block' : 'none' }};">
                                <div class="card-header">
                                    <h6 class="card-title">{{ __('dashboard.lectures.create.evaluation_form') }}</h6>
                                    <div class="card-actions">
                                        <div class="spinner-border spinner-border-sm me-2" id="students_loading" style="display: none;"></div>
                                        <span id="students_status" class="text-muted"></span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div id="students_list" class="table-responsive">
                                        <p class="text-muted">{{ __("dashboard.lectures.create.select_group_first") }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
                            <a href="{{ route('dashboard.lectures.index') }}" class="btn btn-secondary">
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
        
        <div class="col-lg-4 col-md-12">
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
                    
                    <div class="mb-3">
                        <h5>{{ __('dashboard.lectures.create.evaluation_note') }}</h5>
                        <p class="text-muted">{{ __('dashboard.lectures.create.evaluation_description') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <style>
        /* --- Styles for better UX on notes field --- */
        .evaluation-notes {
            transition: all 0.2s ease-in-out;
            resize: none;
            min-height: 80px;
        }

        .evaluation-notes:focus {
            transform: scale(1.01);
            box-shadow: 0 0 0 2px rgba(13, 110, 253, 0.25);
            z-index: 10;
            min-height: 120px;
        }
        
        .student-evaluation-card {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            transition: all 0.2s ease-in-out;
        }
        
        .student-evaluation-card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .student-info {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .evaluation-scores {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .score-field {
            flex: 1;
        }
        
        .character-count {
            font-size: 0.75rem;
            color: #6c757d;
            text-align: right;
            margin-top: 5px;
        }
        
        /* --- Media Queries for Responsive Design --- */
        
        /* Large Desktop (1200px and up) */
        @media (min-width: 1200px) {
            .evaluation-scores {
                gap: 15px;
            }
            
            .student-evaluation-card {
                padding: 20px;
            }
        }
        
        /* Desktop (992px to 1199px) */
        @media (min-width: 992px) and (max-width: 1199px) {
            .evaluation-scores {
                gap: 8px;
            }
            
            .score-field {
                min-width: 0;
            }
        }
        
        /* Tablet (768px to 991px) */
        @media (min-width: 768px) and (max-width: 991px) {
            .evaluation-scores {
                flex-wrap: wrap;
                gap: 8px;
            }
            
            .score-field {
                flex: 1 1 calc(50% - 4px);
                min-width: 0;
            }
            
            .student-evaluation-card {
                padding: 12px;
            }
            
            .evaluation-notes {
                min-height: 70px;
            }
            
            .evaluation-notes:focus {
                min-height: 100px;
            }
        }
        
        /* Mobile (576px to 767px) */
        @media (min-width: 576px) and (max-width: 767px) {
            .evaluation-scores {
                flex-direction: column;
                gap: 10px;
            }
            
            .score-field {
                width: 100%;
            }
            
            .student-evaluation-card {
                padding: 12px;
            }
            
            .evaluation-notes {
                min-height: 60px;
            }
            
            .evaluation-notes:focus {
                min-height: 90px;
            }
            
            .character-count {
                font-size: 0.7rem;
            }
            
            #apply_to_all_section .row {
                flex-direction: column;
                gap: 10px;
            }
            
            #apply_to_all_section .col-md-4 {
                width: 100%;
            }
        }
        
        /* Small Mobile (575px and below) */
        @media (max-width: 575px) {
            .student-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            
            .student-info .avatar {
                margin-right: 0;
                margin-bottom: 5px;
            }
            
            .evaluation-scores {
                flex-direction: column;
                gap: 10px;
            }
            
            .score-field {
                width: 100%;
            }
            
            .student-evaluation-card {
                padding: 10px;
                margin-bottom: 12px;
            }
            
            .evaluation-notes {
                min-height: 60px;
                font-size: 14px;
            }
            
            .evaluation-notes:focus {
                min-height: 90px;
            }
            
            .character-count {
                font-size: 0.7rem;
            }
            
            #apply_to_all_section .row {
                flex-direction: column;
                gap: 10px;
            }
            
            #apply_to_all_section .col-md-4 {
                width: 100%;
            }
            
            .card-header {
                padding: 1rem;
            }
            
            .card-body {
                padding: 1rem;
            }
            
            .form-label {
                font-size: 0.875rem;
                margin-bottom: 0.25rem;
            }
            
            .form-select, .form-control {
                font-size: 0.875rem;
            }
            
            .btn {
                font-size: 0.875rem;
                padding: 0.5rem 1rem;
            }
            
            .d-flex.justify-content-end {
                flex-direction: column;
                gap: 10px;
            }
            
            .d-flex.justify-content-end .btn {
                width: 100%;
            }
        }
        
        /* Extra Small Mobile (380px and below) */
        @media (max-width: 380px) {
            .student-evaluation-card {
                padding: 8px;
            }
            
            .evaluation-notes {
                min-height: 50px;
                font-size: 13px;
            }
            
            .evaluation-notes:focus {
                min-height: 80px;
            }
            
            .form-label {
                font-size: 0.8rem;
            }
            
            .form-select, .form-control {
                font-size: 0.8rem;
                padding: 0.375rem 0.75rem;
            }
            
            .btn {
                font-size: 0.8rem;
                padding: 0.375rem 0.75rem;
            }
        }
        
        /* Landscape Orientation for Mobile */
        @media (max-width: 767px) and (orientation: landscape) {
            .evaluation-scores {
                flex-direction: row;
                flex-wrap: wrap;
            }
            
            .score-field {
                flex: 1 1 calc(33.333% - 7px);
                min-width: 0;
            }
            
            .evaluation-notes {
                min-height: 50px;
            }
            
            .evaluation-notes:focus {
                min-height: 70px;
            }
        }
        
        /* Print Styles */
        @media print {
            .student-evaluation-card {
                break-inside: avoid;
                border: 1px solid #ddd;
                margin-bottom: 10px;
            }
            
            .evaluation-notes {
                min-height: auto;
                border: 1px solid #ddd;
            }
            
            .btn, .form-check {
                display: none;
            }
        }
    </style>
@endpush

@push('js')
<script>
// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing...');
    
    // Get DOM elements
    const form = document.getElementById('lectureForm');
    const saveButton = document.getElementById('saveButton');
    const enableEvaluations = document.getElementById('enable_evaluations');
    const evaluationsSection = document.getElementById('evaluations_section');
    const studentsList = document.getElementById('students_list');
    const groupSelect = document.getElementById('group_id');
    const deliveredCheckbox = document.getElementById('delivered');
    const studentsLoading = document.getElementById('students_loading');
    const studentsStatus = document.getElementById('students_status');

    // === Element Check for Debugging ===
    console.log('--- Element Check ---');
    console.log('enableEvaluations element found:', !!enableEvaluations);
    console.log('evaluationsSection element found:', !!evaluationsSection);
    console.log('groupSelect element found:', !!groupSelect);
    console.log('----------------------');
    
    // Generate score options HTML
    const scoreOptions = `
        <option value="">{{ __("dashboard.lectures.create.select_score") }}</option>
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
    `;
    
    // Function to toggle evaluations section
    function toggleEvaluationsSection() {
        if (!enableEvaluations || !evaluationsSection) return;
        
        const isChecked = enableEvaluations.checked;
        evaluationsSection.style.display = isChecked ? 'block' : 'none';
        
        console.log('Evaluations section toggled:', isChecked);
        
        if (isChecked && groupSelect && groupSelect.value) {
            loadStudents();
        }
    }
    
    if (enableEvaluations) {
        enableEvaluations.addEventListener('change', toggleEvaluationsSection);
    }
    
    if (groupSelect) {
        groupSelect.addEventListener('change', function() {
            console.log('Group changed:', this.value);
            if (enableEvaluations && enableEvaluations.checked) {
                loadStudents();
            }
        });
    }
    
    function loadStudents() {
        const groupId = groupSelect ? groupSelect.value : null;
        
        if (!groupId) {
            if (studentsList) {
                studentsList.innerHTML = '<p class="text-muted">{{ __("dashboard.lectures.create.select_group_first") }}</p>';
            }
            return;
        }
        
        console.log('Loading students for group:', groupId);
        
        if (studentsLoading) studentsLoading.style.display = 'inline-block';
        if (studentsStatus) studentsStatus.textContent = '{{ __("dashboard.lectures.create.loading_students") }}';
        
        const xhr = new XMLHttpRequest();
        xhr.open('GET', `/dashboard/api/groups/${groupId}/students`, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.setRequestHeader('Accept', 'application/json');
        
        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]') 
            ? document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            : document.querySelector('input[name="_token"]').value;
            
        if (csrfToken) {
            xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
        }
        
        xhr.onload = function() {
            console.log('Response received:', xhr.status);
            console.log('Response text:', xhr.responseText);
            
            if (xhr.status === 200) {
                try {
                    const data = JSON.parse(xhr.responseText);
                    console.log('Response data:', data);
                    
                    if (data.success) {
                        renderStudentsList(data.data);
                        if (studentsStatus) studentsStatus.textContent = `{{ __("dashboard.lectures.create.students_loaded") }}: ${data.data.length}`;
                    } else {
                        const errorMessage = data.message || '{{ __("dashboard.lectures.create.fetch_students_error") }}';
                        if (studentsList) studentsList.innerHTML = `<p class="text-danger">${errorMessage}</p>`;
                        if (studentsStatus) studentsStatus.textContent = '{{ __("dashboard.lectures.create.error_loading_students") }}';
                    }
                } catch (e) {
                    console.error('Error parsing response:', e);
                    if (studentsList) studentsList.innerHTML = `<p class="text-danger">{{ __("dashboard.lectures.create.fetch_students_error") }}</p>`;
                    if (studentsStatus) studentsStatus.textContent = '{{ __("dashboard.lectures.create.error_loading_students") }}';
                }
            } else {
                console.error('Request failed with status:', xhr.status);
                if (studentsList) studentsList.innerHTML = `<p class="text-danger">Error: ${xhr.status} - ${xhr.statusText}</p>`;
                if (studentsStatus) studentsStatus.textContent = '{{ __("dashboard.lectures.create.error_loading_students") }}';
            }
            if (studentsLoading) studentsLoading.style.display = 'none';
        };
        
        xhr.onerror = function() {
            console.error('Request error');
            if (studentsList) studentsList.innerHTML = `<p class="text-danger">{{ __("dashboard.lectures.create.fetch_students_error") }}</p>`;
            if (studentsStatus) studentsStatus.textContent = '{{ __("dashboard.lectures.create.error_loading_students") }}';
            if (studentsLoading) studentsLoading.style.display = 'none';
        };
        
        xhr.send();
    }

    function renderStudentsList(students) {
        if (!studentsList) return;
        console.log('Rendering students list:', students);
        
        if (students.length === 0) {
            studentsList.innerHTML = '<p class="text-muted">{{ __("dashboard.lectures.create.no_students") }}</p>';
            return;
        }
        
        let html = '';
        
        students.forEach(student => {
            html += `
                <div class="student-evaluation-card">
                    <div class="student-info">
                        <span class="avatar avatar-sm me-2" style="background-image: url(${student.avatar || '{{ asset('images/default-avatar.png') }}'})"></span> 
                        <span class="fw-bold">${student.name}</span>
                    </div>
                    
                    <div class="evaluation-scores">
                        <div class="score-field">
                            <label class="form-label">{{ __("dashboard.lectures.create.participation_score") }}</label>
                            <select name="evaluations[${student.id}][participation_score]" class="form-select form-select-sm">
                                ${scoreOptions}
                            </select>
                        </div>
                        <div class="score-field">
                            <label class="form-label">{{ __("dashboard.lectures.create.understanding_score") }}</label>
                            <select name="evaluations[${student.id}][understanding_score]" class="form-select form-select-sm">
                                ${scoreOptions}
                            </select>
                        </div>
                        <div class="score-field">
                            <label class="form-label">{{ __("dashboard.lectures.create.homework_completion") }}</label>
                            <select name="evaluations[${student.id}][homework_completion]" class="form-select form-select-sm">
                                ${scoreOptions}
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">{{ __("dashboard.lectures.create.notes") }}</label>
                        <textarea 
                            name="evaluations[${student.id}][instructor_notes]" 
                            class="form-control evaluation-notes" 
                            placeholder="{{ __("dashboard.lectures.create.notes_placeholder") }}"
                            maxlength="500"
                            oninput="updateCharacterCount(this, ${student.id})"
                        ></textarea>
                        <div class="character-count" id="char-count-${student.id}">0 / 500</div>
                    </div>
                </div>
            `;
        });
        
        html += `
            <div class="mt-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="apply_to_all" value="1">
                    <label class="form-check-label" for="apply_to_all">
                        {{ __("dashboard.lectures.create.apply_to_all") }}
                    </label>
                </div>
                <div id="apply_to_all_section" style="display: none;" class="mt-2 p-3 border rounded">
                    <h6>{{ __("dashboard.lectures.create.apply_scores_to_all") }}</h6>
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <label class="form-label">{{ __("dashboard.lectures.create.participation_score") }}</label>
                            <select id="all_participation_score" class="form-select form-select-sm">
                                ${scoreOptions}
                            </select>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">{{ __("dashboard.lectures.create.understanding_score") }}</label>
                            <select id="all_understanding_score" class="form-select form-select-sm">
                                ${scoreOptions}
                            </select>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label class="form-label">{{ __("dashboard.lectures.create.homework_completion") }}</label>
                            <select id="all_homework_completion" class="form-select form-select-sm">
                                ${scoreOptions}
                            </select>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">{{ __("dashboard.lectures.create.notes") }}</label>
                        <textarea 
                            id="all_instructor_notes" 
                            class="form-control evaluation-notes" 
                            placeholder="{{ __("dashboard.lectures.create.notes_placeholder") }}"
                            maxlength="500"
                            oninput="updateCharacterCount(this, 'all')"
                        ></textarea>
                        <div class="character-count" id="char-count-all">0 / 500</div>
                    </div>
                    <button type="button" id="apply_scores_btn" class="btn btn-sm btn-primary">{{ __("dashboard.lectures.create.apply_scores") }}</button>
                </div>
            </div>
        `;
        
        studentsList.innerHTML = html;
        
        // Use event delegation for dynamically created elements
        document.addEventListener('click', function(e) {
            if (e.target && e.target.id === 'apply_to_all') {
                const applySection = document.getElementById('apply_to_all_section');
                if (applySection) {
                    applySection.style.display = e.target.checked ? 'block' : 'none';
                }
            }
            
            if (e.target && e.target.id === 'apply_scores_btn') {
                const participationScore = document.getElementById('all_participation_score').value;
                const understandingScore = document.getElementById('all_understanding_score').value;
                const homeworkCompletion = document.getElementById('all_homework_completion').value;
                const instructorNotes = document.getElementById('all_instructor_notes').value;
                
                students.forEach(student => {
                    if (participationScore) {
                        const participationSelect = document.querySelector(`select[name="evaluations[${student.id}][participation_score]"]`);
                        if (participationSelect) participationSelect.value = participationScore;
                    }
                    if (understandingScore) {
                        const understandingSelect = document.querySelector(`select[name="evaluations[${student.id}][understanding_score]"]`);
                        if (understandingSelect) understandingSelect.value = understandingScore;
                    }
                    if (homeworkCompletion) {
                        const homeworkSelect = document.querySelector(`select[name="evaluations[${student.id}][homework_completion]"]`);
                        if (homeworkSelect) homeworkSelect.value = homeworkCompletion;
                    }
                    if (instructorNotes) {
                        const notesTextarea = document.querySelector(`textarea[name="evaluations[${student.id}][instructor_notes]"]`);
                        if (notesTextarea) {
                            notesTextarea.value = instructorNotes;
                            updateCharacterCount(notesTextarea, student.id);
                        }
                    }
                });
                
                showNotification('{{ __("dashboard.lectures.create.scores_applied") }}', 'success');
            }
        });
    }
    
    // Function to update character count
    function updateCharacterCount(textarea, studentId) {
        const charCount = textarea.value.length;
        const maxLength = textarea.getAttribute('maxlength');
        const charCountElement = document.getElementById(`char-count-${studentId}`);
        
        if (charCountElement) {
            charCountElement.textContent = `${charCount} / ${maxLength}`;
            
            // Change color based on character count
            if (charCount > maxLength * 0.9) {
                charCountElement.style.color = '#dc3545'; // Red
            } else if (charCount > maxLength * 0.7) {
                charCountElement.style.color = '#ffc107'; // Yellow
            } else {
                charCountElement.style.color = '#6c757d'; // Gray
            }
        }
    }
    
    // Set form action
    if (form) {
        form.action = '{{ route("dashboard.lectures.store") }}';
    }
    
    // Store the base URL for the show route
    const showUrlBase = '{{ route("dashboard.lectures.show", ":id") }}';
    
    // Form submission
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validate time
            const startTime = document.getElementById('start_time').value;
            const endTime = document.getElementById('end_time').value;
            
            if (startTime >= endTime) {
                showNotification('{{ __("dashboard.lectures.create.time_error") }}', 'error');
                return;
            }
            
            // Validate evaluations if enabled
            if (enableEvaluations && enableEvaluations.checked) {
                const evaluationSelects = document.querySelectorAll('#students_list select');
                let hasAnyScore = false;
                
                evaluationSelects.forEach(select => {
                    if (select.value) {
                        hasAnyScore = true;
                    }
                });
                
                if (!hasAnyScore) {
                    showConfirmDialog(
                        '{{ __("dashboard.lectures.create.no_evaluations_warning") }}',
                        '{{ __("dashboard.lectures.create.no_evaluations_warning_text") }}',
                        function() {
                            submitForm();
                        }
                    );
                    return;
                }
            }
            
            submitForm();
        });
    }
    
    function submitForm() {
        if (!form || !saveButton) return;
        
        // Show loading state
        saveButton.disabled = true;
        saveButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __("dashboard.lectures.create.saving") }}';
        
        // Create and send AJAX request
        const xhr = new XMLHttpRequest();
        xhr.open('POST', form.action, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.setRequestHeader('Accept', 'application/json');
        
        // Get CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]') 
            ? document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            : document.querySelector('input[name="_token"]').value;
            
        if (csrfToken) {
            xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
        }
        
        xhr.onload = function() {
            if (xhr.status === 200) {
                try {
                    const data = JSON.parse(xhr.responseText);
                    if (data.success) {
                        showNotification(data.message, 'success');
                        setTimeout(function() {
                            // Redirect to show page
                            window.location.href = showUrlBase.replace(':id', data.data.id);
                        }, 1500);
                    } else {
                        showNotification(data.message || '{{ __("dashboard.lectures.create.save_error") }}', 'error');
                    }
                } catch (e) {
                    console.error('Error parsing response:', e);
                    showNotification('{{ __("dashboard.lectures.create.save_error") }}', 'error');
                }
            } else {
                showNotification('{{ __("dashboard.lectures.create.save_error") }}', 'error');
            }
            
            // Reset button state
            saveButton.disabled = false;
            saveButton.innerHTML = '{{ __("dashboard.lectures.create.save") }}';
        };
        
        xhr.onerror = function() {
            console.error('Request error');
            showNotification('{{ __("dashboard.lectures.create.save_error") }}', 'error');
            if (saveButton) {
                saveButton.disabled = false;
                saveButton.innerHTML = '{{ __("dashboard.lectures.create.save") }}';
            }
        };
        
        // Get form data
        const formData = new FormData(form);
        xhr.send(formData);
    }
    
    // Auto-enable evaluations when "delivered" is checked
    if (deliveredCheckbox) {
        deliveredCheckbox.addEventListener('change', function() {
            console.log('Delivered checkbox changed:', this.checked);
            
            if (this.checked && enableEvaluations && !enableEvaluations.checked) {
                enableEvaluations.checked = true;
                toggleEvaluationsSection();
            }
        });
    }
    
    // Initialize: Load students if evaluations are enabled and a group is already selected
    if (enableEvaluations && enableEvaluations.checked && groupSelect && groupSelect.value) {
        console.log('Auto-loading students on initialization');
        loadStudents();
    }
    
    // Helper function to show notifications
    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'error' ? 'danger' : 'success'} alert-dismissible`;
        notification.setAttribute('role', 'alert');
        notification.style.position = 'fixed';
        notification.style.top = '20px';
        notification.style.right = '20px';
        notification.style.zIndex = '9999';
        notification.style.minWidth = '300px';
        
        // Adjust for mobile
        if (window.innerWidth <= 575) {
            notification.style.left = '10px';
            notification.style.right = '10px';
            notification.style.minWidth = 'auto';
            notification.style.fontSize = '0.875rem';
        }
        
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        
        document.body.appendChild(notification);
        
        const closeBtn = notification.querySelector('.btn-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                if (document.body.contains(notification)) {
                    document.body.removeChild(notification);
                }
            });
        }
        
        setTimeout(function() {
            if (document.body.contains(notification)) {
                document.body.removeChild(notification);
            }
        }, 3000);
    }
    
    // Helper function to show confirmation dialog
    function showConfirmDialog(title, message, onConfirm) {
        const overlay = document.createElement('div');
        overlay.className = 'modal fade show';
        overlay.style.display = 'block';
        overlay.style.backgroundColor = 'rgba(0, 0, 0, 0.5)';
        overlay.setAttribute('role', 'dialog');
        
        // Adjust for mobile
        if (window.innerWidth <= 575) {
            overlay.style.padding = '10px';
        }
        
        const dialog = document.createElement('div');
        dialog.className = 'modal-dialog';
        
        // Adjust for mobile
        if (window.innerWidth <= 575) {
            dialog.style.margin = '10px';
            dialog.style.maxWidth = 'none';
            dialog.style.width = '100%';
        }
        
        const content = document.createElement('div');
        content.className = 'modal-content';
        
        const header = document.createElement('div');
        header.className = 'modal-header';
        header.innerHTML = `
            <h5 class="modal-title">${title}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        `;
        
        const body = document.createElement('div');
        body.className = 'modal-body';
        body.textContent = message;
        
        const footer = document.createElement('div');
        footer.className = 'modal-footer';
        footer.innerHTML = `
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __("dashboard.lectures.create.cancel") }}</button>
            <button type="button" class="btn btn-primary" id="confirm-btn">{{ __("dashboard.lectures.create.continue_anyway") }}</button>
        `;
        
        // Adjust footer for mobile
        if (window.innerWidth <= 575) {
            footer.style.flexDirection = 'column';
            footer.style.gap = '10px';
        }
        
        content.appendChild(header);
        content.appendChild(body);
        content.appendChild(footer);
        dialog.appendChild(content);
        overlay.appendChild(dialog);
        
        document.body.appendChild(overlay);
        
        const closeBtns = overlay.querySelectorAll('.btn-close, .btn-secondary');
        closeBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                if (document.body.contains(overlay)) {
                    document.body.removeChild(overlay);
                }
            });
        });
        
        const confirmBtn = document.getElementById('confirm-btn');
        if (confirmBtn) {
            confirmBtn.addEventListener('click', function() {
                if (document.body.contains(overlay)) {
                    document.body.removeChild(overlay);
                }
                onConfirm();
            });
        }
        
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                if (document.body.contains(overlay)) {
                    document.body.removeChild(overlay);
                }
            }
        });
    }
    
});
</script>
@endpush