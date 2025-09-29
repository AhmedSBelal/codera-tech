{{-- resources/views/dashboard/emails/templates/create.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.emails.templates.create.create_email_template'))
@section('page-pretitle', __('dashboard.emails.templates.create.email_templates'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.email-templates.index') }}" class="btn btn-outline-secondary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M5 12l14 0" />
      <path d="M5 12l6 6" />
      <path d="M5 12l6 -6" />
    </svg>
    {{ __('dashboard.emails.templates.create.back_to_templates') }}
  </a>
@endsection

@push('css')
    <style>
    .card-sticky {
        position: sticky;
        top: 20px;
    }
    
    .variable-badge {
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .variable-badge:hover {
        transform: translateY(-2px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .note-editor.note-frame {
        border: 1px solid #e6e7e9;
        border-radius: 4px;
    }
    
    .note-editor.note-frame.is-invalid {
        border-color: #d63939;
    }
    
    .preview-section {
        background: #f8f9fa;
        border: 1px solid #e6e7e9;
        border-radius: 4px;
        padding: 20px;
        min-height: 200px;
    }
    
    .form-control:focus,
    .form-select:focus {
        border-color: #206bc4;
        box-shadow: 0 0 0 0.25rem rgba(32, 107, 196, 0.1);
    }
    
    .char-counter {
        font-size: 0.875rem;
        color: #6c757d;
    }
    
    .char-counter.text-danger {
        color: #d63939 !important;
    }
    </style>
@endpush

@section('content')
    <form method="POST" action="{{ route('dashboard.email-templates.store') }}" id="templateForm">
    @csrf
    
    <div class="row">
        <!-- Main Form Column -->
        <div class="col-lg-8">
        <!-- Basic Information Card -->
        <div class="card mb-3">
            <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.templates.create.basic_information') }}</h3>
            </div>
            <div class="card-body">
            <!-- Template Name -->
            <div class="mb-3">
                <label class="form-label required">{{ __('dashboard.emails.templates.create.template_name') }}</label>
                <input type="text" 
                    name="name" 
                    class="form-control @error('name') is-invalid @enderror" 
                    placeholder="{{ __('dashboard.emails.templates.create.template_name_placeholder') }}"
                    value="{{ old('name') }}"
                    maxlength="255"
                    required
                    autofocus>
                <small class="form-hint">{{ __('dashboard.emails.templates.create.template_name_hint') }}</small>
                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email Subject -->
            <div class="mb-3">
                <label class="form-label required">{{ __('dashboard.emails.templates.create.email_subject') }}</label>
                <div class="input-group">
                <input type="text" 
                        name="subject" 
                        id="subject"
                        class="form-control @error('subject') is-invalid @enderror" 
                        placeholder="{{ __('dashboard.emails.templates.create.email_subject_placeholder') }}"
                        value="{{ old('subject') }}"
                        maxlength="255"
                        required>
                <button class="btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 5l0 14" />
                    <path d="M5 12l14 0" />
                    </svg>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><h6 class="dropdown-header">{{ __('dashboard.emails.templates.create.insert_variable') }}</h6></li>
                    <li><a class="dropdown-item insert-variable" href="#" data-variable="[%name%]">[%name%]</a></li>
                    <li><a class="dropdown-item insert-variable" href="#" data-variable="[%email%]">[%email%]</a></li>
                    <li><a class="dropdown-item insert-variable" href="#" data-variable="[%first_name%]">[%first_name%]</a></li>
                    <li><a class="dropdown-item insert-variable" href="#" data-variable="[%last_name%]">[%last_name%]</a></li>
                    <li><a class="dropdown-item insert-variable" href="#" data-variable="[%company%]">[%company%]</a></li>
                </ul>
                </div>
                <small class="form-hint d-flex justify-content-between">
                <span>{{ __('dashboard.emails.templates.create.subject_hint') }}</span>
                <span class="char-counter" id="subjectCounter">0/255</span>
                </small>
                @error('subject')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Status Toggle -->
            <div class="mb-3">
                <label class="form-check form-switch">
                <input class="form-check-input" 
                        type="checkbox" 
                        name="is_active" 
                        {{ old('is_active') ? 'checked' : '' }}>
                <span class="form-check-label">{{ __('dashboard.emails.templates.create.active_template') }}</span>
                </label>
                <small class="form-hint">{{ __('dashboard.emails.templates.create.active_template_hint') }}</small>
            </div>
            </div>
        </div>

        <!-- Email Content Card -->
        <div class="card mb-3">
            <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.templates.create.email_content') }}</h3>
            </div>
            <div class="card-body">
            <div class="mb-3">
                <label class="form-label required">{{ __('dashboard.emails.templates.create.email_body') }}</label>
                <textarea name="body" 
                        id="emailBody" 
                        class="form-control @error('body') is-invalid @enderror"
                        style="display: none;">{{ old('body') }}</textarea>
                @error('body')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
                <small class="form-hint mt-2">{{ __('dashboard.emails.templates.create.email_body_hint') }}</small>
            </div>
            </div>
        </div>

        <!-- Preview Card -->
        <div class="card mb-3">
            <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.templates.create.preview') }}</h3>
            <div class="card-actions">
                <button type="button" class="btn btn-sm btn-primary" id="refreshPreview">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
                    <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
                </svg>
                {{ __('dashboard.emails.templates.create.refresh') }}
                </button>
            </div>
            </div>
            <div class="card-body">
            <div class="preview-section">
                <div class="mb-3">
                <strong>{{ __('dashboard.emails.templates.create.subject') }}:</strong>
                <div id="previewSubject" class="text-muted mt-1">{{ __('dashboard.emails.templates.create.no_subject_yet') }}</div>
                </div>
                <div>
                <strong>{{ __('dashboard.emails.templates.create.content') }}:</strong>
                <div id="previewContent" class="mt-1">{{ __('dashboard.emails.templates.create.no_content_yet') }}</div>
                </div>
            </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="card">
            <div class="card-body">
            <div class="d-flex justify-content-between">
                <a href="{{ route('dashboard.email-templates.index') }}" class="btn">
                {{ __('dashboard.emails.templates.create.cancel') }}
                </a>
                <div class="btn-list">
                <button type="button" class="btn btn-outline-primary" id="sendTestBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10 14l11 -11" />
                    <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                    </svg>
                    {{ __('dashboard.emails.templates.create.send_test_email') }}
                </button>
                <button type="submit" class="btn btn-primary" id="saveBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                    <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                    <path d="M14 4l0 4l-6 0l0 -4" />
                    </svg>
                    {{ __('dashboard.emails.templates.create.create_template') }}
                </button>
                </div>
            </div>
            </div>
        </div>
        </div>

        <!-- Sidebar Column -->
        <div class="col-lg-4">
        <!-- Available Variables Card -->
        <div class="card card-sticky mb-3">
            <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.templates.create.available_variables') }}</h3>
            </div>
            <div class="card-body">
            <p class="text-muted small mb-3">
                {{ __('dashboard.emails.templates.create.variables_hint') }}
            </p>
            
            <div class="mb-3">
                <h4 class="subheader">{{ __('dashboard.emails.templates.create.user_information') }}</h4>
                <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-primary variable-badge" data-variable="[%name%]" title="{{ __('dashboard.emails.templates.create.full_name') }}">[%name%]</span>
                <span class="badge bg-primary variable-badge" data-variable="[%first_name%]" title="{{ __('dashboard.emails.templates.create.first_name') }}">[%first_name%]</span>
                <span class="badge bg-primary variable-badge" data-variable="[%last_name%]" title="{{ __('dashboard.emails.templates.create.last_name') }}">[%last_name%]</span>
                <span class="badge bg-primary variable-badge" data-variable="[%email%]" title="{{ __('dashboard.emails.templates.create.email_address') }}">[%email%]</span>
                <span class="badge bg-primary variable-badge" data-variable="[%phone%]" title="{{ __('dashboard.emails.templates.create.phone_number') }}">[%phone%]</span>
                </div>
            </div>

            <div class="mb-3">
                <h4 class="subheader">{{ __('dashboard.emails.templates.create.company_information') }}</h4>
                <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-info variable-badge" data-variable="[%company%]" title="{{ __('dashboard.emails.templates.create.company_name') }}">[%company%]</span>
                </div>
            </div>

            <div class="mb-0">
                <h4 class="subheader">{{ __('dashboard.emails.templates.create.date_time') }}</h4>
                <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-success variable-badge" data-variable="[%date%]" title="{{ __('dashboard.emails.templates.create.current_date') }}">[%date%]</span>
                <span class="badge bg-success variable-badge" data-variable="[%time%]" title="{{ __('dashboard.emails.templates.create.current_time') }}">[%time%]</span>
                </div>
            </div>
            </div>
        </div>

        <!-- Tips Card -->
        <div class="card">
            <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.templates.create.tips') }}</h3>
            </div>
            <div class="card-body">
            <ul class="list-unstyled mb-0">
                <li class="mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10" />
                </svg>
                {{ __('dashboard.emails.templates.create.tip_clear_names') }}
                </li>
                <li class="mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10" />
                </svg>
                {{ __('dashboard.emails.templates.create.tip_subject_length') }}
                </li>
                <li class="mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10" />
                </svg>
                {{ __('dashboard.emails.templates.create.tip_test_template') }}
                </li>
                <li class="mb-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10" />
                </svg>
                {{ __('dashboard.emails.templates.create.tip_case_sensitive') }}
                </li>
            </ul>
            </div>
        </div>
        </div>
    </div>
    </form>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Initialize Summernote
        $('#emailBody').summernote({
            height: 300,
            placeholder: '{{ __('dashboard.emails.templates.create.summernote_placeholder') }}',
            toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['fontname', ['fontname']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture']],
            ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });

        // Character counter for subject
        const subjectInput = document.getElementById('subject');
        const subjectCounter = document.getElementById('subjectCounter');
        
        function updateSubjectCounter() {
            const length = subjectInput.value.length;
            subjectCounter.textContent = `${length}/255`;
            if (length > 255) {
            subjectCounter.classList.add('text-danger');
            } else {
            subjectCounter.classList.remove('text-danger');
            }
        }
        
        subjectInput.addEventListener('input', updateSubjectCounter);
        updateSubjectCounter();

        // Insert variables into subject
        document.querySelectorAll('.insert-variable').forEach(link => {
            link.addEventListener('click', function(e) {
            e.preventDefault();
            const variable = this.dataset.variable;
            const cursorPos = subjectInput.selectionStart;
            const textBefore = subjectInput.value.substring(0, cursorPos);
            const textAfter = subjectInput.value.substring(cursorPos);
            subjectInput.value = textBefore + variable + textAfter;
            subjectInput.focus();
            subjectInput.selectionStart = subjectInput.selectionEnd = cursorPos + variable.length;
            updateSubjectCounter();
            });
        });

        // Insert variables into Summernote
        document.querySelectorAll('.variable-badge').forEach(badge => {
            badge.addEventListener('click', function() {
            const variable = this.dataset.variable;
            $('#emailBody').summernote('insertText', variable);
            });
        });

        // Preview functionality
        function updatePreview() {
            const subject = subjectInput.value || '{{ __('dashboard.emails.templates.create.no_subject_yet') }}';
            const content = $('#emailBody').summernote('code') || '<p class="text-muted">{{ __('dashboard.emails.templates.create.no_content_yet') }}</p>';
            
            document.getElementById('previewSubject').textContent = subject;
            document.getElementById('previewContent').innerHTML = content;
        }

        document.getElementById('refreshPreview').addEventListener('click', updatePreview);
        
        // Auto-update preview on change
        subjectInput.addEventListener('input', updatePreview);
        $('#emailBody').on('summernote.change', function() {
            updatePreview();
        });

        // Send Test Email
        document.getElementById('sendTestBtn').addEventListener('click', function() {
            Swal.fire({
            title: '{{ __('dashboard.emails.templates.create.send_test_email') }}',
            html: `
                <div class="mb-3 text-start">
                <label class="form-label">{{ __('dashboard.emails.templates.create.test_email_address') }}</label>
                <input type="email" id="testEmail" class="form-control" placeholder="{{ __('dashboard.emails.templates.create.test_email_placeholder') }}" value="{{ auth()->user()->email }}">
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: '{{ __('dashboard.emails.templates.create.send') }}',
            cancelButtonText: '{{ __('dashboard.emails.templates.create.cancel') }}',
            preConfirm: () => {
                const email = document.getElementById('testEmail').value;
                if (!email) {
                Swal.showValidationMessage('{{ __('dashboard.emails.templates.create.please_enter_email') }}');
                return false;
                }
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                Swal.showValidationMessage('{{ __('dashboard.emails.templates.create.invalid_email') }}');
                return false;
                }
                return email;
            }
            }).then((result) => {
            if (result.isConfirmed) {
                const testEmail = result.value;
                const subject = subjectInput.value;
                const body = $('#emailBody').summernote('code');

                if (!subject || !body) {
                Swal.fire({
                    icon: 'warning',
                    title: '{{ __('dashboard.emails.templates.create.missing_content') }}',
                    text: '{{ __('dashboard.emails.templates.create.missing_content_message') }}'
                });
                return;
                }

                // Show loading
                Swal.fire({
                title: '{{ __('dashboard.emails.templates.create.sending') }}',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
                });

                fetch('{{ route("dashboard.email-templates.api.send-test") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    test_email: testEmail,
                    subject: subject,
                    body: body
                })
                })
                .then(response => response.json())
                .then(data => {
                if (data.success) {
                    Swal.fire({
                    icon: 'success',
                    title: '{{ __('dashboard.emails.templates.create.success') }}',
                    text: data.message,
                    timer: 3000,
                    timerProgressBar: true
                    });
                } else {
                    throw new Error(data.message);
                }
                })
                .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __('dashboard.emails.templates.create.error') }}',
                    text: error.message || '{{ __('dashboard.emails.templates.create.failed_to_send_test_email') }}'
                });
                });
            }
            });
        });

        // Form submission
        document.getElementById('templateForm').addEventListener('submit', function(e) {
            const saveBtn = document.getElementById('saveBtn');
            const body = $('#emailBody').summernote('code').trim();
            
            // Validate body content
            const tempDiv = document.createElement('div');
            tempDiv.innerHTML = body;
            const textContent = tempDiv.textContent || tempDiv.innerText || '';
            
            if (!textContent.trim()) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: '{{ __('dashboard.emails.templates.create.validation_error') }}',
                text: '{{ __('dashboard.emails.templates.create.email_content_empty') }}'
            });
            return false;
            }

            // Show loading state
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __('dashboard.emails.templates.create.creating') }}';
        });
        });
    </script>
@endpush