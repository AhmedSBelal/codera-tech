{{-- resources/views/dashboard/emails/templates/edit.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.emails.templates.edit.edit_email_template'))
@section('page-pretitle', __('dashboard.emails.templates.edit.email_templates'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.email-templates.show', $template->id) }}" class="btn btn-outline-secondary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
      <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
    </svg>
    {{ __('dashboard.emails.templates.edit.view_template') }}
  </a>
  <a href="{{ route('dashboard.email-templates.index') }}" class="btn btn-outline-secondary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M5 12l14 0" />
      <path d="M5 12l6 6" />
      <path d="M5 12l6 -6" />
    </svg>
    {{ __('dashboard.emails.templates.edit.back_to_templates') }}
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

    .metadata-item {
        display: flex;
        align-items: center;
        padding: 8px 0;
    }

    .metadata-item svg {
        margin-right: 8px;
        color: #6c757d;
    }

    .unsaved-changes-warning {
        display: none;
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1050;
        max-width: 300px;
    }
    </style>
@endpush

@section('content')
    <!-- Unsaved Changes Warning -->
    <div class="alert alert-warning alert-dismissible unsaved-changes-warning" role="alert" id="unsavedWarning">
    <div class="d-flex">
        <div>
        <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
            <path d="M10.24 3.957l-8.422 14.06a1.989 1.989 0 0 0 1.7 2.983h16.845a1.989 1.989 0 0 0 1.7 -2.983l-8.423 -14.06a1.989 1.989 0 0 0 -3.4 0z"/>
            <path d="M12 9v4"/>
            <path d="M12 17h.01"/>
        </svg>
        </div>
        <div>
        <strong>{{ __('dashboard.emails.templates.edit.unsaved_changes') }}</strong><br>
        {{ __('dashboard.emails.templates.edit.unsaved_changes_message') }}
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <form method="POST" action="{{ route('dashboard.email-templates.update', $template->id) }}" id="templateForm">
    @csrf
    @method('PUT')
    
    <div class="row">
        <!-- Main Form Column -->
        <div class="col-lg-8">
        <!-- Basic Information Card -->
        <div class="card mb-3">
            <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.templates.edit.basic_information') }}</h3>
            </div>
            <div class="card-body">
            <!-- Template Name -->
            <div class="mb-3">
                <label class="form-label required">{{ __('dashboard.emails.templates.edit.template_name') }}</label>
                <input type="text" 
                    name="name" 
                    class="form-control @error('name') is-invalid @enderror" 
                    placeholder="{{ __('dashboard.emails.templates.edit.template_name_placeholder') }}"
                    value="{{ old('name', $template->name) }}"
                    maxlength="255"
                    required
                    autofocus>
                <small class="form-hint">{{ __('dashboard.emails.templates.edit.template_name_hint') }}</small>
                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email Subject -->
            <div class="mb-3">
                <label class="form-label required">{{ __('dashboard.emails.templates.edit.email_subject') }}</label>
                <div class="input-group">
                <input type="text" 
                        name="subject" 
                        id="subject"
                        class="form-control @error('subject') is-invalid @enderror" 
                        placeholder="{{ __('dashboard.emails.templates.edit.email_subject_placeholder') }}"
                        value="{{ old('subject', $template->subject) }}"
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
                    <li><h6 class="dropdown-header">{{ __('dashboard.emails.templates.edit.insert_variable') }}</h6></li>
                    <li><a class="dropdown-item insert-variable" href="#" data-variable="[%name%]">[%name%]</a></li>
                    <li><a class="dropdown-item insert-variable" href="#" data-variable="[%email%]">[%email%]</a></li>
                    <li><a class="dropdown-item insert-variable" href="#" data-variable="[%first_name%]">[%first_name%]</a></li>
                    <li><a class="dropdown-item insert-variable" href="#" data-variable="[%last_name%]">[%last_name%]</a></li>
                    <li><a class="dropdown-item insert-variable" href="#" data-variable="[%company%]">[%company%]</a></li>
                </ul>
                </div>
                <small class="form-hint d-flex justify-content-between">
                <span>{{ __('dashboard.emails.templates.edit.subject_hint') }}</span>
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
                        {{ old('is_active', $template->is_active) ? 'checked' : '' }}>
                <span class="form-check-label">{{ __('dashboard.emails.templates.edit.active_template') }}</span>
                </label>
                <small class="form-hint">{{ __('dashboard.emails.templates.edit.active_template_hint') }}</small>
            </div>
            </div>
        </div>

        <!-- Email Content Card -->
        <div class="card mb-3">
            <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.templates.edit.email_content') }}</h3>
            </div>
            <div class="card-body">
            <div class="mb-3">
                <label class="form-label required">{{ __('dashboard.emails.templates.edit.email_body') }}</label>
                <textarea name="body" 
                        id="emailBody" 
                        class="form-control @error('body') is-invalid @enderror"
                        style="display: none;">{{ old('body', $template->body) }}</textarea>
                @error('body')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
                <small class="form-hint mt-2">{{ __('dashboard.emails.templates.edit.email_body_hint') }}</small>
            </div>
            </div>
        </div>

        <!-- Preview Card -->
        <div class="card mb-3">
            <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.templates.edit.preview') }}</h3>
            <div class="card-actions">
                <button type="button" class="btn btn-sm btn-primary" id="refreshPreview">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
                    <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
                </svg>
                {{ __('dashboard.emails.templates.edit.refresh') }}
                </button>
            </div>
            </div>
            <div class="card-body">
            <div class="preview-section">
                <div class="mb-3">
                <strong>{{ __('dashboard.emails.templates.edit.subject') }}:</strong>
                <div id="previewSubject" class="text-muted mt-1">{{ $template->subject }}</div>
                </div>
                <div>
                <strong>{{ __('dashboard.emails.templates.edit.content') }}:</strong>
                <div id="previewContent" class="mt-1">{!! $template->body !!}</div>
                </div>
            </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="card">
            <div class="card-body">
            <div class="d-flex justify-content-between">
                <div class="btn-list">
                <a href="{{ route('dashboard.email-templates.index') }}" class="btn" id="cancelBtn">
                    {{ __('dashboard.emails.templates.edit.cancel') }}
                </a>
                <button type="button" class="btn btn-outline-danger" id="deleteBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M4 7l16 0" />
                    <path d="M10 11l0 6" />
                    <path d="M14 11l0 6" />
                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                    </svg>
                    {{ __('dashboard.emails.templates.edit.delete_template') }}
                </button>
                </div>
                <div class="btn-list">
                <button type="button" class="btn btn-outline-primary" id="sendTestBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10 14l11 -11" />
                    <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                    </svg>
                    {{ __('dashboard.emails.templates.edit.send_test_email') }}
                </button>
                <button type="submit" class="btn btn-primary" id="saveBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M6 4h10l4 4v10a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2" />
                    <path d="M12 14m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                    <path d="M14 4l0 4l-6 0l0 -4" />
                    </svg>
                    {{ __('dashboard.emails.templates.edit.save_changes') }}
                </button>
                </div>
            </div>
            </div>
        </div>
        </div>

        <!-- Sidebar Column -->
        <div class="col-lg-4">
        <!-- Template Info Card -->
        <div class="card card-sticky mb-3">
            <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.templates.edit.template_information') }}</h3>
            </div>
            <div class="card-body">
            <div class="metadata-item">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                </svg>
                <div>
                <small class="text-muted">{{ __('dashboard.emails.templates.edit.created_by') }}</small><br>
                <strong>{{ $template->createdBy->name ?? __('dashboard.emails.templates.edit.unknown') }}</strong>
                </div>
            </div>
            
            <div class="metadata-item">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" />
                <path d="M16 3v4" />
                <path d="M8 3v4" />
                <path d="M4 11h16" />
                </svg>
                <div>
                <small class="text-muted">{{ __('dashboard.emails.templates.edit.created_at') }}</small><br>
                <strong title="{{ $template->created_at }}">{{ $template->created_at->format('Y-m-d H:i') }}</strong>
                </div>
            </div>

            @if($template->updated_at && $template->updated_at != $template->created_at)
            <div class="metadata-item">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
                <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
                </svg>
                <div>
                <small class="text-muted">{{ __('dashboard.emails.templates.edit.last_updated') }}</small><br>
                <strong title="{{ $template->updated_at }}">{{ $template->updated_at->diffForHumans() }}</strong>
                @if($template->updatedBy)
                    <br><small class="text-muted">{{ __('dashboard.emails.templates.edit.by') }} {{ $template->updatedBy->name }}</small>
                @endif
                </div>
            </div>
            @endif

            <div class="metadata-item">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                </svg>
                <div>
                <small class="text-muted">{{ __('dashboard.emails.templates.edit.status') }}</small><br>
                @if($template->is_active)
                    <span class="badge bg-success">{{ __('dashboard.emails.templates.edit.active') }}</span>
                @else
                    <span class="badge bg-secondary">{{ __('dashboard.emails.templates.edit.inactive') }}</span>
                @endif
                </div>
            </div>
            </div>
        </div>

        <!-- Available Variables Card -->
        <div class="card mb-3">
            <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.templates.edit.available_variables') }}</h3>
            </div>
            <div class="card-body">
            <p class="text-muted small mb-3">
                {{ __('dashboard.emails.templates.edit.variables_hint') }}
            </p>
            
            <div class="mb-3">
                <h4 class="subheader">{{ __('dashboard.emails.templates.edit.user_information') }}</h4>
                <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-primary variable-badge" data-variable="[%name%]" title="{{ __('dashboard.emails.templates.edit.full_name') }}">[%name%]</span>
                <span class="badge bg-primary variable-badge" data-variable="[%first_name%]" title="{{ __('dashboard.emails.templates.edit.first_name') }}">[%first_name%]</span>
                <span class="badge bg-primary variable-badge" data-variable="[%last_name%]" title="{{ __('dashboard.emails.templates.edit.last_name') }}">[%last_name%]</span>
                <span class="badge bg-primary variable-badge" data-variable="[%email%]" title="{{ __('dashboard.emails.templates.edit.email_address') }}">[%email%]</span>
                <span class="badge bg-primary variable-badge" data-variable="[%phone%]" title="{{ __('dashboard.emails.templates.edit.phone_number') }}">[%phone%]</span>
                </div>
            </div>

            <div class="mb-3">
                <h4 class="subheader">{{ __('dashboard.emails.templates.edit.company_information') }}</h4>
                <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-info variable-badge" data-variable="[%company%]" title="{{ __('dashboard.emails.templates.edit.company_name') }}">[%company%]</span>
                </div>
            </div>

            <div class="mb-0">
                <h4 class="subheader">{{ __('dashboard.emails.templates.edit.date_time') }}</h4>
                <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-success variable-badge" data-variable="[%date%]" title="{{ __('dashboard.emails.templates.edit.current_date') }}">[%date%]</span>
                <span class="badge bg-success variable-badge" data-variable="[%time%]" title="{{ __('dashboard.emails.templates.edit.current_time') }}">[%time%]</span>
                </div>
            </div>
            </div>
        </div>

        <!-- Tips Card -->
        <div class="card">
            <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.templates.edit.tips') }}</h3>
            </div>
            <div class="card-body">
            <ul class="list-unstyled mb-0">
                <li class="mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10" />
                </svg>
                {{ __('dashboard.emails.templates.edit.tip_test_changes') }}
                </li>
                <li class="mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10" />
                </svg>
                {{ __('dashboard.emails.templates.edit.tip_subject_length') }}
                </li>
                <li class="mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10" />
                </svg>
                {{ __('dashboard.emails.templates.edit.tip_changes_affect_emails') }}
                </li>
                <li class="mb-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10" />
                </svg>
                {{ __('dashboard.emails.templates.edit.tip_case_sensitive') }}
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
        let hasUnsavedChanges = false;
        let initialFormData = null;
        
        // Initialize Summernote
        $('#emailBody').summernote({
            height: 300,
            placeholder: '{{ __('dashboard.emails.templates.edit.summernote_placeholder') }}',
            toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'clear']],
            ['fontname', ['fontname']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture']],
            ['view', ['fullscreen', 'codeview', 'help']]
            ],
            callbacks: {
            onChange: function() {
                trackChanges();
            }
            }
        });

        // Store initial form data
        setTimeout(() => {
            initialFormData = getFormData();
        }, 500);

        // Get current form data
        function getFormData() {
            return {
            name: document.querySelector('input[name="name"]').value,
            subject: document.getElementById('subject').value,
            body: $('#emailBody').summernote('code'),
            is_active: document.querySelector('input[name="is_active"]').checked
            };
        }

        // Track changes
        function trackChanges() {
            if (!initialFormData) return;
            
            const currentData = getFormData();
            hasUnsavedChanges = JSON.stringify(initialFormData) !== JSON.stringify(currentData);
            
            if (hasUnsavedChanges) {
            document.getElementById('unsavedWarning').style.display = 'block';
            } else {
            document.getElementById('unsavedWarning').style.display = 'none';
            }
        }

        // Add change listeners
        document.querySelector('input[name="name"]').addEventListener('input', trackChanges);
        document.getElementById('subject').addEventListener('input', trackChanges);
        document.querySelector('input[name="is_active"]').addEventListener('change', trackChanges);

        // Warn before leaving page with unsaved changes
        window.addEventListener('beforeunload', function(e) {
            if (hasUnsavedChanges) {
            e.preventDefault();
            e.returnValue = '';
            return '';
            }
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
            trackChanges();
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
            const subject = subjectInput.value || '{{ __('dashboard.emails.templates.edit.no_subject_yet') }}';
            const content = $('#emailBody').summernote('code') || '<p class="text-muted">{{ __('dashboard.emails.templates.edit.no_content_yet') }}</p>';
            
            document.getElementById('previewSubject').textContent = subject;
            document.getElementById('previewContent').innerHTML = content;
        }

        document.getElementById('refreshPreview').addEventListener('click', updatePreview);
        
        // Auto-update preview on change
        subjectInput.addEventListener('input', updatePreview);

        // Send Test Email
        document.getElementById('sendTestBtn').addEventListener('click', function() {
            Swal.fire({
            title: '{{ __('dashboard.emails.templates.edit.send_test_email') }}',
            html: `
                <div class="mb-3 text-start">
                <label class="form-label">{{ __('dashboard.emails.templates.edit.test_email_address') }}</label>
                <input type="email" id="testEmail" class="form-control" placeholder="{{ __('dashboard.emails.templates.edit.test_email_placeholder') }}" value="{{ auth()->user()->email }}">
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: '{{ __('dashboard.emails.templates.edit.send') }}',
            cancelButtonText: '{{ __('dashboard.emails.templates.edit.cancel') }}',
            preConfirm: () => {
                const email = document.getElementById('testEmail').value;
                if (!email) {
                Swal.showValidationMessage('{{ __('dashboard.emails.templates.edit.please_enter_email') }}');
                return false;
                }
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                Swal.showValidationMessage('{{ __('dashboard.emails.templates.edit.invalid_email') }}');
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
                    title: '{{ __('dashboard.emails.templates.edit.missing_content') }}',
                    text: '{{ __('dashboard.emails.templates.edit.missing_content_message') }}'
                });
                return;
                }

                // Show loading
                Swal.fire({
                title: '{{ __('dashboard.emails.templates.edit.sending') }}',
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
                    title: '{{ __('dashboard.emails.templates.edit.success') }}',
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
                    title: '{{ __('dashboard.emails.templates.edit.error') }}',
                    text: error.message || '{{ __('dashboard.emails.templates.edit.failed_to_send_test_email') }}'
                });
                });
            }
            });
        });

        // Delete Template
        document.getElementById('deleteBtn').addEventListener('click', function() {
            Swal.fire({
            title: '{{ __('dashboard.emails.templates.edit.are_you_sure') }}',
            html: '{{ __('dashboard.emails.templates.edit.delete_confirmation') }} <strong>{{ $template->name }}</strong>. {{ __('dashboard.emails.templates.edit.action_cannot_be_undone') }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d63939',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '{{ __('dashboard.emails.templates.edit.yes_delete_it') }}',
            cancelButtonText: '{{ __('dashboard.emails.templates.edit.cancel') }}'
            }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                title: '{{ __('dashboard.emails.templates.edit.deleting') }}',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
                });

                fetch('{{ route("dashboard.email-templates.destroy", $template->id) }}', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
                })
                .then(response => response.json())
                .then(data => {
                if (data.success) {
                    Swal.fire({
                    icon: 'success',
                    title: '{{ __('dashboard.emails.templates.edit.deleted') }}',
                    text: data.message,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                    }).then(() => {
                    hasUnsavedChanges = false;
                    window.location.href = '{{ route("dashboard.email-templates.index") }}';
                    });
                } else {
                    throw new Error(data.message);
                }
                })
                .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __('dashboard.emails.templates.edit.error') }}',
                    text: error.message || '{{ __('dashboard.emails.templates.edit.failed_to_delete_template') }}',
                    confirmButtonText: '{{ __('dashboard.emails.templates.edit.ok') }}'
                });
                });
            }
            });
        });

        // Cancel button - check for unsaved changes
        document.getElementById('cancelBtn').addEventListener('click', function(e) {
            if (hasUnsavedChanges) {
            e.preventDefault();
            Swal.fire({
                title: '{{ __('dashboard.emails.templates.edit.unsaved_changes') }}',
                text: '{{ __('dashboard.emails.templates.edit.unsaved_changes_confirmation') }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d63939',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '{{ __('dashboard.emails.templates.edit.leave') }}',
                cancelButtonText: '{{ __('dashboard.emails.templates.edit.stay') }}'
            }).then((result) => {
                if (result.isConfirmed) {
                hasUnsavedChanges = false;
                window.location.href = '{{ route("dashboard.email-templates.index") }}';
                }
            });
            }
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
                title: '{{ __('dashboard.emails.templates.edit.validation_error') }}',
                text: '{{ __('dashboard.emails.templates.edit.email_content_empty') }}'
            });
            return false;
            }

            // Show loading state
            saveBtn.disabled = true;
            saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __('dashboard.emails.templates.edit.saving') }}';
            hasUnsavedChanges = false;
        });
        });
    </script>
@endpush