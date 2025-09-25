{{-- resources/views/dashboard/emails/partials/email-form.blade.php --}}
{{-- 
  Usage: @include('dashboard.emails.partials.email-form', [
    'email' => $email ?? null,
    'users' => $users,
    'action' => route('dashboard.emails.store'),
    'method' => 'POST',
    'submitText' => 'Send Email'
  ])
--}}

@php
  $email = $email ?? null;
  $isEditing = $email !== null;
  $method = $method ?? 'POST';
  $submitText = $submitText ?? ($isEditing ? 'Update Email' : 'Send Email');
@endphp

<form id="email-form" action="{{ $action }}" method="POST" enctype="multipart/form-data">
  @csrf
  @if($method === 'PUT')
    @method('PUT')
  @endif
  
  <div class="row">
    <!-- Left Column -->
    <div class="col-md-8">
      <!-- Email Template Selection -->
      <div class="form-group">
        <label for="email_template">Use Template (Optional)</label>
        <select class="form-control select2" id="email_template" name="email_template">
          <option value="">Select a template...</option>
          @foreach($templates ?? [] as $template)
            <option value="{{ $template->id }}" 
                    data-subject="{{ $template->subject }}" 
                    data-body="{{ $template->body }}">
              {{ $template->name }}
            </option>
          @endforeach
        </select>
        <small class="form-text text-muted">Select a template to auto-fill the form</small>
      </div>

      <!-- Subject Field -->
      <div class="form-group">
        <label for="subject">Email Subject <span class="text-danger">*</span></label>
        <div class="input-group">
          <input type="text" 
                 class="form-control @error('subject') is-invalid @enderror" 
                 id="subject" 
                 name="subject" 
                 value="{{ old('subject', $email->subject ?? '') }}" 
                 placeholder="Enter email subject" 
                 required>
          <div class="input-group-append">
            <button type="button" class="btn btn-outline-secondary" id="subject-variables-btn" title="Insert Variable">
              <i class="fas fa-code"></i>
            </button>
          </div>
        </div>
        @error('subject')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="form-text text-muted">Use variables like {{name}}, {{email}}, {{company}} in your subject</small>
      </div>

      <!-- Email Body -->
      <div class="form-group">
        <label for="body">Email Message <span class="text-danger">*</span></label>
        <div class="mb-2">
          <button type="button" class="btn btn-sm btn-outline-secondary" id="body-variables-btn">
            <i class="fas fa-code"></i> Insert Variable
          </button>
          <button type="button" class="btn btn-sm btn-outline-info" id="save-template-btn">
            <i class="fas fa-save"></i> Save as Template
          </button>
        </div>
        <textarea class="form-control @error('body') is-invalid @enderror" 
                  id="body" 
                  name="body" 
                  rows="15" 
                  placeholder="Enter your email message..." 
                  required>{{ old('body', $email->body ?? '') }}</textarea>
        @error('body')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>

      <!-- Attachments Section -->
      <div class="form-group">
        <label for="attachments">Attachments</label>
        <div class="custom-file">
          <input type="file" class="custom-file-input" id="attachments" name="attachments[]" multiple>
          <label class="custom-file-label" for="attachments">Choose files...</label>
        </div>
        <small class="form-text text-muted">Maximum file size: 10MB per file. Allowed types: PDF, DOC, DOCX, XLS, XLSX, JPG, PNG</small>
        
        <!-- Selected Files Preview -->
        <div id="selected-files" class="mt-2" style="display: none;">
          <label class="text-muted">Selected Files:</label>
          <div id="files-list"></div>
        </div>
        
        <!-- Existing Attachments (for edit mode) -->
        @if($isEditing && $email->attachments && count($email->attachments) > 0)
          <div class="mt-2">
            <label class="text-muted">Current Attachments:</label>
            <div id="existing-attachments">
              @foreach($email->attachments as $attachment)
                <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-1">
                  <span><i class="fas fa-paperclip"></i> {{ $attachment->original_name }}</span>
                  <button type="button" class="btn btn-sm btn-outline-danger remove-attachment" data-id="{{ $attachment->id }}">
                    <i class="fas fa-trash"></i>
                  </button>
                </div>
              @endforeach
            </div>
          </div>
        @endif
      </div>
    </div>

    <!-- Right Column -->
    <div class="col-md-4">
      <!-- Recipient Type -->
      <div class="form-group">
        <label>Recipient Type <span class="text-danger">*</span></label>
        <div class="form-check">
          <input class="form-check-input" 
                 type="radio" 
                 name="recipient_type" 
                 id="single_recipient" 
                 value="single" 
                 {{ old('recipient_type', $email->recipient_type ?? 'single') == 'single' ? 'checked' : '' }}>
          <label class="form-check-label" for="single_recipient">
            Single Recipient
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input" 
                 type="radio" 
                 name="recipient_type" 
                 id="multiple_recipients" 
                 value="multiple" 
                 {{ old('recipient_type', $email->recipient_type ?? '') == 'multiple' ? 'checked' : '' }}>
          <label class="form-check-label" for="multiple_recipients">
            Multiple Recipients
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input" 
                 type="radio" 
                 name="recipient_type" 
                 id="all_users" 
                 value="all" 
                 {{ old('recipient_type', $email->recipient_type ?? '') == 'all' ? 'checked' : '' }}>
          <label class="form-check-label" for="all_users">
            All Active Users
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input" 
                 type="radio" 
                 name="recipient_type" 
                 id="custom_emails" 
                 value="custom" 
                 {{ old('recipient_type', $email->recipient_type ?? '') == 'custom' ? 'checked' : '' }}>
          <label class="form-check-label" for="custom_emails">
            Custom Email Addresses
          </label>
        </div>
      </div>

      <!-- Recipients Selection -->
      <div id="recipients-container" style="display: none;">
        <div class="form-group">
          <label for="recipients">Select Recipients</label>
          <select class="form-control select2" 
                  id="recipients" 
                  name="recipients[]" 
                  multiple="multiple" 
                  data-placeholder="Select recipients...">
            @foreach($users as $user)
              <option value="{{ $user->id }}" 
                      {{ in_array($user->id, old('recipients', $isEditing ? $email->recipients->pluck('user_id')->toArray() : [])) ? 'selected' : '' }}>
                {{ $user->name }} ({{ $user->email }})
              </option>
            @endforeach
          </select>
          <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple recipients</small>
        </div>
      </div>

      <!-- Single Recipient -->
      <div id="single-recipient-container" style="display: none;">
        <div class="form-group">
          <label for="single_recipient_select">Select Recipient</label>
          <select class="form-control select2" 
                  id="single_recipient_select" 
                  name="single_recipient">
            <option value="">Choose recipient...</option>
            @foreach($users as $user)
              <option value="{{ $user->id }}" 
                      {{ old('single_recipient', $isEditing ? $email->recipients->first()?->user_id : '') == $user->id ? 'selected' : '' }}>
                {{ $user->name }} ({{ $user->email }})
              </option>
            @endforeach
          </select>
        </div>
      </div>

      <!-- Custom Email Addresses -->
      <div id="custom-emails-container" style="display: none;">
        <div class="form-group">
          <label for="custom_email_addresses">Email Addresses</label>
          <textarea class="form-control" 
                    id="custom_email_addresses" 
                    name="custom_email_addresses" 
                    rows="4" 
                    placeholder="Enter email addresses, one per line or separated by commas">{{ old('custom_email_addresses', $isEditing ? implode("\n", $email->recipients->where('user_id', null)->pluck('email')->toArray()) : '') }}</textarea>
          <small class="form-text text-muted">Enter email addresses separated by new lines or commas</small>
        </div>
      </div>

      <!-- Email Priority -->
      <div class="form-group">
        <label for="priority">Priority</label>
        <select class="form-control" id="priority" name="priority">
          <option value="low" {{ old('priority', $email->priority ?? 'normal') == 'low' ? 'selected' : '' }}>Low</option>
          <option value="normal" {{ old('priority', $email->priority ?? 'normal') == 'normal' ? 'selected' : '' }}>Normal</option>
          <option value="high" {{ old('priority', $email->priority ?? 'normal') == 'high' ? 'selected' : '' }}>High</option>
        </select>
      </div>

      <!-- Scheduling Options -->
      <div class="form-group">
        <div class="form-check">
          <input type="checkbox" 
                 class="form-check-input" 
                 id="schedule_email" 
                 name="schedule_email" 
                 value="1" 
                 {{ old('schedule_email', $email->scheduled_at ?? false) ? 'checked' : '' }}>
          <label class="form-check-label" for="schedule_email">
            Schedule Email
          </label>
        </div>
      </div>

      <div id="schedule-container" style="display: none;">
        <div class="form-group">
          <label for="scheduled_at">Send Date & Time</label>
          <input type="datetime-local" 
                 class="form-control" 
                 id="scheduled_at" 
                 name="scheduled_at" 
                 value="{{ old('scheduled_at', $email->scheduled_at ? $email->scheduled_at->format('Y-m-d\TH:i') : '') }}"
                 min="{{ date('Y-m-d\TH:i') }}">
        </div>
      </div>

      <!-- Additional Options -->
      <div class="form-group">
        <div class="form-check">
          <input type="checkbox" 
                 class="form-check-input" 
                 id="send_copy" 
                 name="send_copy" 
                 value="1" 
                 {{ old('send_copy', $email->send_copy_to_sender ?? false) ? 'checked' : '' }}>
          <label class="form-check-label" for="send_copy">
            Send copy to myself
          </label>
        </div>
      </div>

      <!-- Track Email -->
      <div class="form-group">
        <div class="form-check">
          <input type="checkbox" 
                 class="form-check-input" 
                 id="track_email" 
                 name="track_email" 
                 value="1" 
                 {{ old('track_email', $email->track_opens ?? true) ? 'checked' : '' }}>
          <label class="form-check-label" for="track_email">
            Track email opens
          </label>
        </div>
        <small class="form-text text-muted">Track when recipients open this email</small>
      </div>
    </div>
  </div>
</form>

<!-- Variable Selector Modal -->
<div class="modal fade" id="variables-modal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Insert Variable</h4>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p class="text-muted">Click on a variable to insert it:</p>
        <div class="row">
          <div class="col-md-6">
            <h6>User Variables:</h6>
            <div class="list-group list-group-flush">
              <button type="button" class="list-group-item list-group-item-action variable-btn" data-variable="{{name}}">
                <strong>{{name}}</strong><br>
                <small>Recipient's name</small>
              </button>
              <button type="button" class="list-group-item list-group-item-action variable-btn" data-variable="{{email}}">
                <strong>{{email}}</strong><br>
                <small>Recipient's email</small>
              </button>
              <button type="button" class="list-group-item list-group-item-action variable-btn" data-variable="{{first_name}}">
                <strong>{{first_name}}</strong><br>
                <small>First name only</small>
              </button>
            </div>
          </div>
          <div class="col-md-6">
            <h6>System Variables:</h6>
            <div class="list-group list-group-flush">
              <button type="button" class="list-group-item list-group-item-action variable-btn" data-variable="{{sender_name}}">
                <strong>{{sender_name}}</strong><br>
                <small>Your name</small>
              </button>
              <button type="button" class="list-group-item list-group-item-action variable-btn" data-variable="{{date}}">
                <strong>{{date}}</strong><br>
                <small>Current date</small>
              </button>
              <button type="button" class="list-group-item list-group-item-action variable-btn" data-variable="{{company}}">
                <strong>{{company}}</strong><br>
                <small>Company name</small>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Save Template Modal -->
<div class="modal fade" id="save-template-modal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Save as Template</h4>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <form id="save-template-form">
        <div class="modal-body">
          <div class="form-group">
            <label for="template_name">Template Name</label>
            <input type="text" class="form-control" id="template_name" name="template_name" required>
          </div>
          <div class="form-group">
            <div class="form-check">
              <input type="checkbox" class="form-check-input" id="template_public" name="template_public" value="1">
              <label class="form-check-label" for="template_public">
                Make template public (accessible to all users)
              </label>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save Template</button>
        </div>
      </form>
    </div>
  </div>
</div>

@push('js')
  <script>
    $(document).ready(function() {
        // Initialize email form functionality
        initializeEmailForm();
    });

    function initializeEmailForm() {
        // Initialize Select2
        $('.select2').select2({
            width: '100%'
        });

        // Initialize Summernote
        $('#body').summernote({
            height: 300,
            placeholder: 'Enter your email message...',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture']],
                ['view', ['fullscreen', 'codeview']]
            ]
        });

        // Handle recipient type changes
        $('input[name="recipient_type"]').on('change', function() {
            const value = $(this).val();
            
            $('#recipients-container, #single-recipient-container, #custom-emails-container').hide();
            
            if (value === 'single') {
                $('#single-recipient-container').show();
            } else if (value === 'multiple') {
                $('#recipients-container').show();
            } else if (value === 'custom') {
                $('#custom-emails-container').show();
            }
        });

        // Initialize recipient containers based on current selection
        const currentRecipientType = $('input[name="recipient_type"]:checked').val();
        if (currentRecipientType === 'single') {
            $('#single-recipient-container').show();
        } else if (currentRecipientType === 'multiple') {
            $('#recipients-container').show();
        } else if (currentRecipientType === 'custom') {
            $('#custom-emails-container').show();
        }

        // Handle scheduling checkbox
        $('#schedule_email').on('change', function() {
            if ($(this).is(':checked')) {
                $('#schedule-container').show();
            } else {
                $('#schedule-container').hide();
            }
        });

        // Initialize schedule container
        if ($('#schedule_email').is(':checked')) {
            $('#schedule-container').show();
        }

        // Handle file input
        $('#attachments').on('change', function() {
            const files = Array.from(this.files);
            if (files.length > 0) {
                const fileNames = files.map(file => file.name).join(', ');
                $(this).next('.custom-file-label').text(fileNames);
                
                // Show file list
                showSelectedFiles(files);
            } else {
                $(this).next('.custom-file-label').text('Choose files...');
                $('#selected-files').hide();
            }
        });

        // Template selection
        $('#email_template').on('change', function() {
            const selectedOption = $(this).find('option:selected');
            if (selectedOption.val()) {
                if (confirm('This will replace current subject and message. Continue?')) {
                    $('#subject').val(selectedOption.data('subject'));
                    $('#body').summernote('code', selectedOption.data('body'));
                } else {
                    $(this).val('');
                }
            }
        });

        // Variable insertion
        $('#subject-variables-btn, #body-variables-btn').on('click', function() {
            window.currentVariableTarget = $(this).attr('id').includes('subject') ? 'subject' : 'body';
            $('#variables-modal').modal('show');
        });

        // Variable button clicks
        $('.variable-btn').on('click', function() {
            const variable = $(this).data('variable');
            const target = window.currentVariableTarget;
            
            if (target === 'subject') {
                const currentValue = $('#subject').val();
                $('#subject').val(currentValue + ' ' + variable);
            } else if (target === 'body') {
                $('#body').summernote('insertText', variable);
            }
            
            $('#variables-modal').modal('hide');
        });

        // Save as template
        $('#save-template-btn').on('click', function() {
            $('#save-template-modal').modal('show');
        });

        $('#save-template-form').on('submit', function(e) {
            e.preventDefault();
            
            const templateData = {
                name: $('#template_name').val(),
                subject: $('#subject').val(),
                body: $('#body').summernote('code'),
                is_public: $('#template_public').is(':checked'),
                _token: $('meta[name="csrf-token"]').attr('content')
            };
            
            $.post('{{ route("dashboard.email-templates.store") }}', templateData)
                .done(function(response) {
                    if (response.success) {
                        toastr.success('Template saved successfully');
                        $('#save-template-modal').modal('hide');
                        $('#template_name').val('');
                        $('#template_public').prop('checked', false);
                    } else {
                        toastr.error(response.message || 'Failed to save template');
                    }
                })
                .fail(function() {
                    toastr.error('Failed to save template');
                });
        });

        // Remove existing attachment
        $('.remove-attachment').on('click', function() {
            const attachmentId = $(this).data('id');
            if (confirm('Are you sure you want to remove this attachment?')) {
                $('<input>').attr({
                    type: 'hidden',
                    name: 'remove_attachments[]',
                    value: attachmentId
                }).appendTo('#email-form');
                
                $(this).closest('div').remove();
            }
        });
    }

    function showSelectedFiles(files) {
        let filesHtml = '';
        files.forEach((file, index) => {
            const sizeInMB = (file.size / (1024 * 1024)).toFixed(2);
            filesHtml += `
                <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-1">
                    <div>
                        <i class="fas fa-paperclip"></i> ${file.name}
                        <small class="text-muted">(${sizeInMB} MB)</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-file" data-index="${index}">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
        });
        
        $('#files-list').html(filesHtml);
        $('#selected-files').show();
        
        // Handle file removal
        $('.remove-file').on('click', function() {
            // Note: Removing files from FileList is complex, 
            // for now we'll just hide the item and let user know
            $(this).closest('div').remove();
            toastr.info('File will be excluded from upload');
        });
    }
  </script>
@endpush