{{-- resources/views/dashboard/emails/create.blade.php --}}
@extends('layouts.app')

@section('page-title', 'Compose Email')
@section('page-subtitle', 'Send custom emails to users')

@section('breadcrumbs')
  <li class="breadcrumb-item">
    <a href="{{ route('dashboard.emails.index') }}">Emails</a>
  </li>
  <li class="breadcrumb-item active">Compose</li>
@endsection

@section('content')
  <section class="content">
    <div class="container-fluid">
      <form id="email-form" method="POST" action="{{ route('dashboard.emails.api.send') }}" enctype="multipart/form-data">
        @csrf
        
        <div class="row">
          <!-- Main Email Form -->
          <div class="col-md-8">
            <div class="card card-primary card-outline">
              <div class="card-header">
                <h3 class="card-title">
                  <i class="fas fa-envelope mr-1"></i>
                  Compose Email
                </h3>
              </div>
              
              <div class="card-body">
                <!-- Recipients Section -->
                <div class="form-group">
                  <label>Send To <span class="text-danger">*</span></label>
                  <div class="row">
                    <div class="col-md-4">
                      <div class="icheck-primary">
                        <input type="radio" name="recipient_type" id="single_recipient" value="single" checked>
                        <label for="single_recipient">Single User</label>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="icheck-primary">
                        <input type="radio" name="recipient_type" id="multiple_recipients" value="multiple">
                        <label for="multiple_recipients">Multiple Users</label>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="icheck-primary">
                        <input type="radio" name="recipient_type" id="all_users" value="all">
                        <label for="all_users">All Users</label>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Single Recipient -->
                <div class="form-group" id="single-recipient-section">
                  <label for="single_recipient_select">Select User <span class="text-danger">*</span></label>
                  <select name="single_recipient" id="single_recipient_select" class="form-control select2" style="width: 100%;">
                    <option value="">Choose a user...</option>
                  </select>
                  <div class="invalid-feedback" id="single-recipient-error" style="display: none;"></div>
                  @error('single_recipient')
                    <div class="text-danger small">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Multiple Recipients -->
                <div class="form-group" id="multiple-recipients-section" style="display: none;">
                  <label for="multiple_recipient_select">Select Users <span class="text-danger">*</span></label>
                  <select name="multiple_recipients[]" id="multiple_recipient_select" class="form-control select2" multiple style="width: 100%;">
                  </select>
                  <div class="invalid-feedback" id="multiple-recipients-error" style="display: none;"></div>
                  @error('multiple_recipients')
                    <div class="text-danger small">{{ $message }}</div>
                  @enderror
                </div>

                <!-- All Users Info -->
                <div class="alert alert-info" id="all-users-info" style="display: none;">
                  <i class="fas fa-info-circle"></i>
                  This email will be sent to all active users in the system.
                </div>

                <!-- Custom Email -->
                <div class="form-group">
                  <label for="custom_email">Additional Email (Optional)</label>
                  <input type="email" name="custom_email" id="custom_email" class="form-control" placeholder="external@example.com">
                  <small class="form-text text-muted">Add an external email address to the recipients list</small>
                  <div class="invalid-feedback" id="custom-email-error" style="display: none;"></div>
                  @error('custom_email')
                    <div class="text-danger small">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Subject -->
                <div class="form-group">
                  <label for="subject">Subject <span class="text-danger">*</span></label>
                  <input type="text" name="subject" id="subject" class="form-control" placeholder="Enter email subject" value="{{ old('subject', $duplicateEmail->subject ?? '') }}" required>
                  <div class="invalid-feedback" id="subject-error" style="display: none;"></div>
                  @error('subject')
                    <div class="text-danger small">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Message Body -->
                <div class="form-group">
                  <label for="body">Message <span class="text-danger">*</span></label>
                  <div id="summernote">{!! old('body', $duplicateEmail->body ?? '') !!}</div>
                  <input type="hidden" name="body" id="body-input">
                  <div class="invalid-feedback" id="body-error" style="display: none;"></div>
                  @error('body')
                    <div class="text-danger small">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Attachments -->
                <div class="form-group">
                  <label for="attachments">Attachments</label>
                  <div class="input-group">
                    <div class="custom-file">
                      <input type="file" name="attachments[]" class="custom-file-input" id="attachments" multiple accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.gif">
                      <label class="custom-file-label" for="attachments">Choose files...</label>
                    </div>
                  </div>
                  <small class="form-text text-muted">
                    <i class="fas fa-info-circle"></i>
                    Maximum 5 files, 10MB each. Allowed: PDF, DOC, DOCX, TXT, JPG, JPEG, PNG, GIF
                  </small>
                  <div id="attachment-preview" class="mt-2"></div>
                  <div class="invalid-feedback" id="attachments-error" style="display: none;"></div>
                  @error('attachments')
                    <div class="text-danger small">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>
          </div>

          <!-- Email Options Sidebar -->
          <div class="col-md-4">
            <!-- Email Templates -->
            <div class="card card-info card-outline">
              <div class="card-header">
                <h3 class="card-title">
                  <i class="fas fa-file-alt mr-1"></i>
                  Templates
                </h3>
              </div>
              <div class="card-body">
                <div class="form-group">
                  <label for="template_select">Use Template</label>
                  <select id="template_select" class="form-control select2" style="width: 100%;">
                    <option value="">Choose template...</option>
                  </select>
                  <button type="button" id="load-template" class="btn btn-sm btn-outline-primary mt-2" style="display: none;">
                    <i class="fas fa-download"></i> Load Template
                  </button>
                </div>
                <div class="text-center mt-2">
                  <a href="{{ route('dashboard.email-templates.create') }}" class="btn btn-sm btn-success" target="_blank">
                    <i class="fas fa-plus"></i> Create New Template
                  </a>
                </div>
              </div>
            </div>

            <!-- Email Options -->
            <div class="card card-warning card-outline">
              <div class="card-header">
                <h3 class="card-title">
                  <i class="fas fa-cog mr-1"></i>
                  Options
                </h3>
              </div>
              <div class="card-body">
                <!-- Priority -->
                <div class="form-group">
                  <label for="priority">Priority</label>
                  <select name="priority" id="priority" class="form-control">
                    <option value="normal">Normal</option>
                    <option value="high">High</option>
                    <option value="low">Low</option>
                  </select>
                </div>

                <!-- Schedule Email -->
                <div class="form-group">
                  <div class="icheck-primary">
                    <input type="checkbox" name="schedule_email" id="schedule_email" value="1">
                    <label for="schedule_email">
                      <i class="fas fa-clock"></i> Schedule Email
                    </label>
                  </div>
                </div>

                <div class="form-group" id="schedule-datetime" style="display: none;">
                  <label for="schedule_date">Schedule Date & Time <span class="text-danger">*</span></label>
                  <div class="row">
                    <div class="col-md-6">
                      <input type="date" name="schedule_date_part" id="schedule_date_part" class="form-control" min="{{ date('Y-m-d') }}">
                      <small class="text-muted">Date</small>
                    </div>
                    <div class="col-md-6">
                      <input type="time" name="schedule_time_part" id="schedule_time_part" class="form-control">
                      <small class="text-muted">Time</small>
                    </div>
                  </div>
                  <input type="hidden" name="schedule_date" id="schedule_date">
                  <div class="invalid-feedback" id="schedule-date-error" style="display: none;"></div>
                  @error('schedule_date')
                    <div class="text-danger small">{{ $message }}</div>
                  @enderror
                </div>

                <!-- Send Copy -->
                <div class="form-group">
                  <div class="icheck-primary">
                    <input type="checkbox" name="send_copy" id="send_copy" value="1">
                    <label for="send_copy">
                      <i class="fas fa-copy"></i> Send copy to me
                    </label>
                  </div>
                </div>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="card card-success card-outline">
              <div class="card-body">
                <button type="submit" class="btn btn-primary btn-block" id="send-btn">
                  <i class="fas fa-paper-plane mr-1"></i>
                  <span id="send-btn-text">Send Email</span>
                </button>
                <button type="button" class="btn btn-secondary btn-block" id="save-draft-btn">
                  <i class="fas fa-save mr-1"></i>
                  Save as Draft
                </button>
                <a href="{{ route('dashboard.emails.index') }}" class="btn btn-outline-secondary btn-block">
                  <i class="fas fa-arrow-left mr-1"></i>
                  Back to List
                </a>
              </div>
            </div>

            <!-- Email Preview -->
            <div class="card card-secondary card-outline">
              <div class="card-header">
                <h3 class="card-title">
                  <i class="fas fa-eye mr-1"></i>
                  Preview
                </h3>
              </div>
              <div class="card-body">
                <div class="border p-3 bg-light" style="min-height: 150px; max-height: 300px; overflow-y: auto; border-radius: 5px;">
                  <div id="email-preview">
                    <p class="text-muted text-center">
                      <i class="fas fa-eye-slash"></i><br>
                      Preview will appear here as you type...
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
  </section>
@endsection

@push('css')
  <!-- Select2 -->
  <link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/select2/css/select2.min.css') }}">
  <link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">

    <!-- ADD THIS CSS TO FIX DATETIME PICKER -->
    <style>
      .bootstrap-datetimepicker-widget {
          z-index: 9999 !important;
          position: absolute !important;
      }

      .bootstrap-datetimepicker-widget table td.day:hover,
      .bootstrap-datetimepicker-widget table td.hour:hover,
      .bootstrap-datetimepicker-widget table td.minute:hover,
      .bootstrap-datetimepicker-widget table td.second:hover {
          background: #eee;
          cursor: pointer;
      }

      .bootstrap-datetimepicker-widget table td.active,
      .bootstrap-datetimepicker-widget table td.active:hover {
          background-color: #007bff;
          color: #fff;
      }

      .card-body .bootstrap-datetimepicker-widget {
          z-index: 10000 !important;
      }
    </style>



@endpush

@push('js')
  <!-- Select2 -->
  <script src="{{ asset('AdminLTE-3.2.0/plugins/select2/js/select2.full.min.js') }}"></script>
  <!-- bs-custom-file-input -->
  <script src="{{ asset('AdminLTE-3.2.0/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>

  <script>
    $(document).ready(function() {
        // Initialize components
        initializeComponents();
        
        // Load initial data
        loadUsers();
        loadTemplates();
        
        // Set up event handlers
        setupEventHandlers();
        
        // Set minimum datetime for scheduling
        setMinimumScheduleDate();
    });


    function initializeComponents() {
      // Initialize Select2
      $('.select2').select2({
          theme: 'bootstrap4',
          placeholder: 'Select users...'
      });

      // Initialize file input
      bsCustomFileInput.init();

      // Initialize Summernote (using AdminLTE bundled)
      $('#summernote').summernote({
          height: 300,
          placeholder: 'Write your email message here...',
          toolbar: [
              ['style', ['style']],
              ['font', ['bold', 'italic', 'underline', 'clear']],
              ['fontsize', ['fontsize']],
              ['color', ['color']],
              ['para', ['ul', 'ol', 'paragraph']],
              ['height', ['height']],
              ['table', ['table']],
              ['insert', ['link', 'picture']],
              ['view', ['fullscreen', 'codeview']]
          ]
      });

      // UPDATED: Initialize datetime picker with better configuration
      $('#reservationdatetime').datetimepicker({
          icons: { 
              time: 'far fa-clock',
              date: 'far fa-calendar-alt',
              up: 'fas fa-chevron-up',
              down: 'fas fa-chevron-down',
              previous: 'fas fa-chevron-left',
              next: 'fas fa-chevron-right',
              today: 'fas fa-calendar-check',
              clear: 'far fa-trash-alt',
              close: 'far fa-times'
          },
          format: 'YYYY-MM-DD HH:mm',
          minDate: moment().add(5, 'minutes'),
          sideBySide: false,
          widgetPositioning: {
              horizontal: 'auto',
              vertical: 'bottom'
          },
          keepOpen: false,
          ignoreReadonly: true,
          allowInputToggle: true,
          showClose: true,
          showClear: true,
          showTodayButton: true,
          useCurrent: false
      });

      // Fix click event for calendar icon
      $(document).on('click', '#reservationdatetime .input-group-append', function(e) {
          e.preventDefault();
          e.stopPropagation();
          $('#reservationdatetime').datetimepicker('toggle');
      });

      // Prevent dropdown from closing when clicking inside
      $(document).on('click', '.bootstrap-datetimepicker-widget', function(e) {
          e.stopPropagation();
      });
    }

    function setupEventHandlers() {
        // Recipient type change handler
        $('input[name="recipient_type"]').on('change', function() {
            const type = $(this).val();
            toggleRecipientSections(type);
            updateSendButtonText();
            clearValidationErrors();
        });

        // Schedule email checkbox - UPDATED
        $('#schedule_email').on('change', function() {
            if ($(this).is(':checked')) {
                $('#schedule-datetime').slideDown();
            } else {
                $('#schedule-datetime').slideUp();
                // Clear the schedule date when checkbox is unchecked
                $('#schedule_date').val('');
                clearError('schedule-date');
            }
            updateSendButtonText();
        });

        // File input change handler
        $('#attachments').on('change', function() {
            handleFileSelection(this.files);
        });

        // Template selection
        $('#template_select').on('change', function() {
            if ($(this).val()) {
                $('#load-template').show();
            } else {
                $('#load-template').hide();
            }
        });

        // Load template button
        $('#load-template').on('click', function() {
            const templateId = $('#template_select').val();
            if (templateId) {
                loadTemplate(templateId);
            }
        });

        // Save as Draft button
        $('#save-draft-btn').on('click', function(e) {
            e.preventDefault();
            saveDraft();
        });

        // Form submission
        $('#email-form').on('submit', function(e) {
            e.preventDefault();
            sendEmail();
        });

        // Real-time preview
        let previewTimeout;
        $('#summernote').on('summernote.change', function(we, contents, $editable) {
            clearTimeout(previewTimeout);
            previewTimeout = setTimeout(updatePreview, 500);
        });

        $('#subject').on('input', function() {
            clearTimeout(previewTimeout);
            previewTimeout = setTimeout(updatePreview, 500);
        });

        // Add this inside the setupEventHandlers function
        $('#schedule_date_part, #schedule_time_part').on('change', function() {
            const date = $('#schedule_date_part').val();
            const time = $('#schedule_time_part').val();
            
            if (date && time) {
                const combinedDateTime = date + ' ' + time;
                $('#schedule_date').val(combinedDateTime);
                
                // Validate minimum date
                const selectedDateTime = moment(combinedDateTime);
                const minDateTime = moment().add(5, 'minutes');
                
                if (selectedDateTime.isBefore(minDateTime)) {
                    showFieldError('schedule-date', 'Please select a date and time at least 5 minutes in the future');
                } else {
                    clearError('schedule-date');
                }
            }
        });

    }


    // Load users from API
    function loadUsers() {
        $.get('{{ route("dashboard.emails.api.users.list") }}')
            .done(function(response) {
                if (response.success) {
                    populateUserSelects(response.users);
                } else {
                    showError('Failed to load users: ' + (response.message || 'Unknown error'));
                }
            })
            .fail(function(jqXHR, textStatus, errorThrown) {
                console.error('Failed to load users:', textStatus, errorThrown);
                showError('Failed to load users. Please refresh the page.');
            });
    }

    // Populate user select elements
    function populateUserSelects(users) {
        let options = '';
        users.forEach(function(user) {
            options += `<option value="${user.id}">${escapeHtml(user.name)} (${escapeHtml(user.email)})</option>`;
        });
        
        $('#single_recipient_select, #multiple_recipient_select').append(options);
    }

    // Load email templates
    // function loadTemplates() {
    //     $.get('{{ route("dashboard.email-templates.index") }}', { format: 'json' })
    //         .done(function(response) {
    //             if (response.success && response.templates) {
    //                 let options = '<option value="">Choose template...</option>';
    //                 response.templates.forEach(function(template) {
    //                     options += `<option value="${template.id}" data-subject="${escapeHtml(template.subject)}" data-body="${escapeHtml(template.body)}">${escapeHtml(template.name)}</option>`;
    //                 });
    //                 $('#template_select').html(options);
    //             }
    //         })
    //         .fail(function() {
    //             console.warn('Templates could not be loaded');
    //         });
    // }
    function loadTemplates() {
      $.get('{{ route("dashboard.email-templates.api.dropdown") }}') // New route
      .done(function(response) {
          if (response.success && response.templates) {
              let options = '<option value="">Choose template...</option>';
              response.templates.forEach(function(template) {
                  options += `<option value="${template.id}" data-subject="${escapeHtml(template.subject)}" data-body="${escapeHtml(template.body)}">${escapeHtml(template.name)}</option>`;
              });
              $('#template_select').html(options);
          }
      })
      .fail(function() {
          console.warn('Templates could not be loaded');
          $('#template_select').html('<option value="">Error loading templates</option>');
      });
  }

    // Load selected template
    function loadTemplate(templateId) {
        const option = $(`#template_select option[value="${templateId}"]`);
        const subject = option.data('subject');
        const body = option.data('body');
        
        Swal.fire({
            title: 'Load Template?',
            text: 'This will replace your current content. Continue?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, load it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#subject').val(subject);
                $('#summernote').summernote('code', body);
                updatePreview();
                showSuccess('Template loaded successfully!');
            }
        });
    }

    // Toggle recipient sections based on selection
    function toggleRecipientSections(type) {
        $('#single-recipient-section, #multiple-recipients-section, #all-users-info').hide();
        
        switch(type) {
            case 'single':
                $('#single-recipient-section').slideDown();
                break;
            case 'multiple':
                $('#multiple-recipients-section').slideDown();
                break;
            case 'all':
                $('#all-users-info').slideDown();
                break;
        }
    }

    // Update send button text based on recipients
    function updateSendButtonText() {
        const type = $('input[name="recipient_type"]:checked').val();
        const isScheduled = $('#schedule_email').is(':checked');
        
        let text = isScheduled ? 'Schedule Email' : 'Send Email';
        
        if (type === 'all') {
            text += ' to All Users';
        }
        
        $('#send-btn-text').text(text);
    }

    // Handle file selection
    function handleFileSelection(files) {
        const maxFiles = 5;
        const maxSize = 10 * 1024 * 1024; // 10MB
        const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'text/plain', 'image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        
        clearError('attachments');
        
        if (files.length > maxFiles) {
            showFieldError('attachments', `Maximum ${maxFiles} files allowed`);
            $('#attachments').val('');
            return;
        }
        
        let preview = '';
        let validFiles = true;
        
        Array.from(files).forEach(function(file, index) {
            if (file.size > maxSize) {
                showFieldError('attachments', `File "${file.name}" is too large. Maximum size is 10MB.`);
                validFiles = false;
                return;
            }
            
            if (!allowedTypes.includes(file.type)) {
                showFieldError('attachments', `File type not allowed: ${file.name}`);
                validFiles = false;
                return;
            }
            
            preview += `
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-file mr-2"></i>
                    <strong>${escapeHtml(file.name)}</strong>
                    <small class="text-muted ml-2">(${formatFileSize(file.size)})</small>
                    <button type="button" class="close" aria-label="Close" onclick="removeAttachment(${index})">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            `;
        });
        
        if (!validFiles) {
            $('#attachments').val('');
            $('#attachment-preview').empty();
            return;
        }
        
        $('#attachment-preview').html(preview);
    }

    // Remove attachment
    function removeAttachment(index) {
        const fileInput = document.getElementById('attachments');
        const files = Array.from(fileInput.files);
        files.splice(index, 1);
        
        const dt = new DataTransfer();
        files.forEach(file => dt.items.add(file));
        fileInput.files = dt.files;
        
        handleFileSelection(fileInput.files);
    }

    // Save as draft
    function saveDraft() {
        const content = $('#summernote').summernote('code');
        $('#body-input').val(content);
        
        if (!validateForm(true)) {
            return;
        }
        
        const originalText = $('#save-draft-btn').html();
        $('#save-draft-btn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Saving...');
        
        const formData = new FormData(document.getElementById('email-form'));
        formData.append('is_draft', '1');
        
        // Handle schedule_date - only include if checkbox is checked
        if (!$('#schedule_email').is(':checked')) {
            formData.delete('schedule_date');
        }
        
        // Clean up recipient fields based on recipient_type
        const recipientType = $('input[name="recipient_type"]:checked').val();
        if (recipientType !== 'single') {
            formData.delete('single_recipient');
        }
        if (recipientType !== 'multiple') {
            formData.delete('multiple_recipients[]');
            // Remove all multiple_recipients entries
            const keysToDelete = [];
            for (let pair of formData.entries()) {
                if (pair[0].startsWith('multiple_recipients')) {
                    keysToDelete.push(pair[0]);
                }
            }
            keysToDelete.forEach(key => formData.delete(key));
        }
        
        $.ajax({
            url: '{{ route("dashboard.emails.api.send") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showSuccess(response.message);
                    setTimeout(() => {
                        window.location.href = '{{ route("dashboard.emails.index") }}';
                    }, 1500);
                } else {
                    showError(response.message || 'Failed to save draft');
                    $('#save-draft-btn').prop('disabled', false).html(originalText);
                }
            },
            error: function(xhr) {
                handleFormErrors(xhr);
                $('#save-draft-btn').prop('disabled', false).html(originalText);
            }
        });
    }

    // Send email
    function sendEmail() {
        const content = $('#summernote').summernote('code');
        $('#body-input').val(content);
        
        if (!validateForm()) {
            return;
        }
        
        const originalText = $('#send-btn').html();
        $('#send-btn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Sending...');
        
        const formData = new FormData(document.getElementById('email-form'));
        
        // Handle schedule_date - only include if checkbox is checked
        if (!$('#schedule_email').is(':checked')) {
            formData.delete('schedule_date');
        }
        
        // Clean up recipient fields based on recipient_type
        const recipientType = $('input[name="recipient_type"]:checked').val();
        if (recipientType !== 'single') {
            formData.delete('single_recipient');
        }
        if (recipientType !== 'multiple') {
            formData.delete('multiple_recipients[]');
            // Remove all multiple_recipients entries
            const keysToDelete = [];
            for (let pair of formData.entries()) {
                if (pair[0].startsWith('multiple_recipients')) {
                    keysToDelete.push(pair[0]);
                }
            }
            keysToDelete.forEach(key => formData.delete(key));
        }
        
        $.ajax({
            url: '{{ route("dashboard.emails.api.send") }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    showSuccess(response.message);
                    setTimeout(() => {
                        window.location.href = '{{ route("dashboard.emails.index") }}';
                    }, 2000);
                } else {
                    showError(response.message || 'Failed to send email');
                    resetSendButton();
                }
            },
            error: function(xhr) {
                handleFormErrors(xhr);
                resetSendButton();
            }
        });
    }

    // Form validation
    function validateForm(isDraft = false) {
        clearValidationErrors();
        
        const recipientType = $('input[name="recipient_type"]:checked').val();
        const subject = $('#subject').val().trim();
        const body = $('#summernote').summernote('code');
        
        let isValid = true;
        
        // Subject is always required
        if (!subject) {
            showFieldError('subject', 'Subject is required');
            isValid = false;
        }
        
        // For sending (not draft), require more validation
        if (!isDraft) {
            if (!body || body.trim() === '' || body === '<p><br></p>') {
                showFieldError('body', 'Message body is required');
                isValid = false;
            }
            
            if (recipientType === 'single' && !$('#single_recipient_select').val()) {
                showFieldError('single-recipient', 'Please select a recipient');
                isValid = false;
            }
            
            if (recipientType === 'multiple') {
                const selected = $('#multiple_recipient_select').val();
                if (!selected || selected.length === 0) {
                    showFieldError('multiple-recipients', 'Please select at least one recipient');
                    isValid = false;
                }
            }
            
            if ($('#schedule_email').is(':checked')) {
                const scheduleDate = $('#schedule_date').val();
                if (!scheduleDate) {
                    showFieldError('schedule-date', 'Please select a schedule date and time');
                    isValid = false;
                }
            }
        }
        
        // Focus on first error field
        if (!isValid) {
            const firstError = $('.invalid-feedback:visible').first();
            if (firstError.length) {
                const fieldId = firstError.attr('id').replace('-error', '');
                const field = $(`#${fieldId}`);
                if (field.length) {
                    field.focus();
                }
            }
        }
        
        return isValid;
    }

    // Error handling functions
    function handleFormErrors(xhr) {
        if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
            const errors = xhr.responseJSON.errors;
            for (const field in errors) {
                const fieldName = field.replace('_', '-').replace('[]', '');
                showFieldError(fieldName, errors[field][0]);
            }
        } else {
            let message = 'An error occurred';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }
            showError(message);
        }
    }

    function showFieldError(fieldName, message) {
        const errorElement = $(`#${fieldName}-error`);
        if (errorElement.length) {
            errorElement.text(message).show();
        }
        
        const field = $(`#${fieldName.replace('-', '_')}`);
        if (field.length) {
            field.addClass('is-invalid');
        }
    }

    function clearError(fieldName) {
        const errorElement = $(`#${fieldName}-error`);
        if (errorElement.length) {
            errorElement.hide();
        }
        
        const field = $(`#${fieldName.replace('-', '_')}`);
        if (field.length) {
            field.removeClass('is-invalid');
        }
    }

    function clearValidationErrors() {
        $('.invalid-feedback').hide();
        $('.form-control').removeClass('is-invalid');
    }

    // Update preview
    function updatePreview() {
        const subject = $('#subject').val();
        const content = $('#summernote').summernote('code');
        
        if (!subject && (!content || content.trim() === '' || content === '<p><br></p>')) {
            $('#email-preview').html(`
                <p class="text-muted text-center">
                    <i class="fas fa-eye-slash"></i><br>
                    Preview will appear here as you type...
                </p>
            `);
            return;
        }
        
        let preview = '';
        if (subject) {
            preview += `<div class="border-bottom pb-2 mb-3"><strong>Subject:</strong> ${escapeHtml(subject)}</div>`;
        }
        if (content && content.trim() !== '' && content !== '<p><br></p>') {
            preview += content;
        }
        
        $('#email-preview').html(preview || '<p class="text-muted">No content to preview</p>');
    }

    function setMinimumScheduleDate() {
        // Already handled by datetimepicker initialization
    }

    function resetSendButton() {
        const isScheduled = $('#schedule_email').is(':checked');
        const type = $('input[name="recipient_type"]:checked').val();
        let text = isScheduled ? 'Schedule Email' : 'Send Email';
        if (type === 'all') {
            text += ' to All Users';
        }
        $('#send-btn').prop('disabled', false).html(`<i class="fas fa-paper-plane mr-1"></i> <span id="send-btn-text">${text}</span>`);
    }

    // Utility functions
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.toString().replace(/[&<>"']/g, function(m) { return map[m]; });
    }

    // SweetAlert2 notification functions (using your imported Swal)
    function showSuccess(message) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: message,
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    }

    function showError(message) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: message,
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true
        });
    }
  </script>
@endpush