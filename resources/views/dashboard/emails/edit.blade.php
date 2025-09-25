@extends('layouts.app')

@section('page-title', 'Edit Email')
@section('page-subtitle', 'Modify email draft before sending')

@section('breadcrumbs')
<li class="breadcrumb-item"><a href="{{ route('dashboard.emails.index') }}">Emails</a></li>
<li class="breadcrumb-item active">Edit Email</li>
@endsection

@section('page-actions')
<div class="btn-group">
    <a href="{{ route('dashboard.emails.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Emails
    </a>
    <button type="button" class="btn btn-info" id="preview-email">
        <i class="fas fa-eye"></i> Preview
    </button>
</div>
@endsection

@section('content')
<div class="container-fluid">
    <form id="emailForm" action="{{ route('dashboard.emails.update', $email->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Left Column - Email Content -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-edit"></i> Edit Email Content
                        </h3>
                        <div class="card-tools">
                            <button type="button" class="btn btn-sm btn-warning" id="save-draft">
                                <i class="fas fa-save"></i> Save Draft
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- Subject -->
                        <div class="form-group">
                            <label for="subject">Subject <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                                   id="subject" name="subject" value="{{ old('subject', $email->subject) }}" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email Body -->
                        <div class="form-group">
                            <label for="body">Message <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('body') is-invalid @enderror" 
                                      id="body" name="body" rows="15" required>{{ old('body', $email->body) }}</textarea>
                            @error('body')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Rich Text Editor Integration -->
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                // Initialize your preferred rich text editor here
                                // Example for CKEditor, TinyMCE, or Summernote
                            });
                        </script>
                    </div>
                </div>
            </div>

            <!-- Right Column - Recipients & Settings -->
            <div class="col-lg-4">
                <!-- Recipients -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-users"></i> Recipients
                        </h3>
                    </div>
                    <div class="card-body">
                        <!-- Recipient Type -->
                        <div class="form-group">
                            <label>Send To</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="recipient_type" 
                                       id="single" value="single" {{ old('recipient_type', $email->recipient_type) == 'single' ? 'checked' : '' }}>
                                <label class="form-check-label" for="single">Single User</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="recipient_type" 
                                       id="multiple" value="multiple" {{ old('recipient_type', $email->recipient_type) == 'multiple' ? 'checked' : '' }}>
                                <label class="form-check-label" for="multiple">Multiple Users</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="recipient_type" 
                                       id="all" value="all" {{ old('recipient_type', $email->recipient_type) == 'all' ? 'checked' : '' }}>
                                <label class="form-check-label" for="all">All Users</label>
                            </div>
                        </div>

                        <!-- Single Recipient -->
                        <div class="form-group" id="single-recipient-group" style="display: none;">
                            <label for="single_recipient">Select User</label>
                            <select class="form-control select2" id="single_recipient" name="single_recipient">
                                <option value="">Choose user...</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" 
                                            {{ in_array($user->id, $selectedRecipients) ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Multiple Recipients -->
                        <div class="form-group" id="multiple-recipients-group" style="display: none;">
                            <label for="multiple_recipients">Select Users</label>
                            <select class="form-control select2" id="multiple_recipients" name="multiple_recipients[]" multiple>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" 
                                            {{ in_array($user->id, $selectedRecipients) ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Custom Email -->
                        <div class="form-group">
                            <label for="custom_email">Additional Email</label>
                            <input type="email" class="form-control" id="custom_email" name="custom_email" 
                                   value="{{ implode(', ', $customEmails) }}" placeholder="custom@example.com">
                            <small class="form-text text-muted">Optional: Send to additional email address</small>
                        </div>

                        <!-- All Users Info -->
                        <div id="all-users-info" style="display: none;">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                This email will be sent to all active users ({{ $users->count() }} users).
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Email Settings -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-cog"></i> Email Settings
                        </h3>
                    </div>
                    <div class="card-body">
                        <!-- Priority -->
                        <div class="form-group">
                            <label for="priority">Priority</label>
                            <select class="form-control" id="priority" name="priority">
                                <option value="normal" {{ old('priority', $email->priority) == 'normal' ? 'selected' : '' }}>Normal</option>
                                <option value="high" {{ old('priority', $email->priority) == 'high' ? 'selected' : '' }}>High</option>
                                <option value="low" {{ old('priority', $email->priority) == 'low' ? 'selected' : '' }}>Low</option>
                            </select>
                        </div>

                        <!-- Schedule Email -->
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="schedule_email" 
                                       name="schedule_email" value="1" {{ old('schedule_email', $email->scheduled_at ? 1 : 0) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="schedule_email">Schedule Email</label>
                            </div>
                        </div>

                        <!-- Schedule Date -->
                        <div class="form-group" id="schedule-date-group" style="display: none;">
                            <label for="schedule_date">Schedule Date & Time</label>
                            <input type="datetime-local" class="form-control" id="schedule_date" 
                                   name="schedule_date" value="{{ old('schedule_date', $email->scheduled_at ? $email->scheduled_at->format('Y-m-d\TH:i') : '') }}">
                        </div>

                        <!-- Send Copy -->
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="send_copy" 
                                       name="send_copy" value="1" {{ old('send_copy', $email->send_copy_to_sender) ? 'checked' : '' }}>
                                <label class="custom-control-label" for="send_copy">Send copy to myself</label>
                            </div>
                        </div>

                        <!-- File Attachments -->
                        <div class="form-group">
                            <label for="attachments">Attachments</label>
                            <input type="file" class="form-control-file" id="attachments" name="attachments[]" multiple
                                   accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.gif">
                            <small class="form-text text-muted">
                                Max 5 files, 10MB each. Supported: PDF, DOC, DOCX, TXT, JPG, PNG, GIF
                            </small>
                            
                            @if($email->attachments && count($email->attachments) > 0)
                                <div class="mt-2">
                                    <strong>Current attachments:</strong>
                                    <ul class="list-unstyled mt-1">
                                        @foreach($email->attachments as $attachment)
                                            <li class="text-sm">
                                                <i class="fas fa-paperclip"></i> {{ $attachment['name'] ?? 'Unknown file' }}
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-block" id="send-email">
                                <i class="fas fa-paper-plane"></i> Update & Send Email
                            </button>
                            <button type="button" class="btn btn-warning btn-block" id="update-draft">
                                <i class="fas fa-save"></i> Update Draft
                            </button>
                            <a href="{{ route('dashboard.emails.index') }}" class="btn btn-secondary btn-block">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Email Preview Modal -->
<div class="modal fade" id="emailPreviewModal" tabindex="-1" role="dialog" aria-labelledby="emailPreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="emailPreviewModalLabel">Email Preview</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="email-preview">
                    <div class="email-header mb-3 p-3 bg-light border">
                        <strong>Subject:</strong> <span id="preview-subject"></span><br>
                        <strong>From:</strong> {{ auth()->user()->name }} &lt;{{ auth()->user()->email }}&gt;<br>
                        <strong>To:</strong> <span id="preview-recipients"></span>
                    </div>
                    <div class="email-body" id="preview-body">
                        <!-- Email body will be inserted here -->
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/css/select2.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2-bootstrap-theme/0.1.0-beta.10/select2-bootstrap.min.css">
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap',
        placeholder: 'Select users...',
        allowClear: true
    });

    // Handle recipient type changes
    function updateRecipientFields() {
        const recipientType = $('input[name="recipient_type"]:checked').val();
        
        $('#single-recipient-group, #multiple-recipients-group, #all-users-info').hide();
        
        switch(recipientType) {
            case 'single':
                $('#single-recipient-group').show();
                break;
            case 'multiple':
                $('#multiple-recipients-group').show();
                break;
            case 'all':
                $('#all-users-info').show();
                break;
        }
    }

    // Initialize recipient fields
    updateRecipientFields();
    
    // Listen for recipient type changes
    $('input[name="recipient_type"]').change(updateRecipientFields);

    // Handle schedule checkbox
    $('#schedule_email').change(function() {
        if ($(this).is(':checked')) {
            $('#schedule-date-group').show();
            $('#schedule_date').attr('required', true);
        } else {
            $('#schedule-date-group').hide();
            $('#schedule_date').attr('required', false);
        }
    }).trigger('change');

    // Update draft button
    $('#update-draft').click(function(e) {
        e.preventDefault();
        
        const formData = new FormData($('#emailForm')[0]);
        formData.append('save_as_draft', '1');
        
        $.ajax({
            url: '{{ route("dashboard.emails.update", $email->id) }}',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                } else {
                    toastr.error(response.message);
                }
            },
            error: function() {
                toastr.error('Failed to update draft');
            }
        });
    });

    // Email preview
    $('#preview-email').click(function() {
        const subject = $('#subject').val();
        const body = $('#body').val();
        const recipientType = $('input[name="recipient_type"]:checked').val();
        
        let recipients = '';
        switch(recipientType) {
            case 'single':
                const singleUser = $('#single_recipient option:selected').text();
                recipients = singleUser || 'No recipient selected';
                break;
            case 'multiple':
                const multipleUsers = $('#multiple_recipients option:selected').map(function() {
                    return $(this).text();
                }).get();
                recipients = multipleUsers.length > 0 ? multipleUsers.join(', ') : 'No recipients selected';
                break;
            case 'all':
                recipients = 'All Users ({{ $users->count() }} users)';
                break;
        }
        
        const customEmail = $('#custom_email').val();
        if (customEmail) {
            recipients += (recipients ? ', ' : '') + customEmail;
        }
        
        $('#preview-subject').text(subject || 'No subject');
        $('#preview-recipients').text(recipients);
        $('#preview-body').html(body.replace(/\n/g, '<br>') || 'No content');
        
        $('#emailPreviewModal').modal('show');
    });

    // Form validation
    $('#emailForm').submit(function(e) {
        const recipientType = $('input[name="recipient_type"]:checked').val();
        let valid = true;
        let errorMessage = '';

        // Validate recipients based on type
        if (recipientType === 'single') {
            if (!$('#single_recipient').val()) {
                valid = false;
                errorMessage = 'Please select a recipient';
            }
        } else if (recipientType === 'multiple') {
            if (!$('#multiple_recipients').val() || $('#multiple_recipients').val().length === 0) {
                valid = false;
                errorMessage = 'Please select at least one recipient';
            }
        }

        // Validate schedule date if scheduling is enabled
        if ($('#schedule_email').is(':checked')) {
            if (!$('#schedule_date').val()) {
                valid = false;
                errorMessage = 'Please select a schedule date and time';
            } else {
                const scheduleDate = new Date($('#schedule_date').val());
                const now = new Date();
                if (scheduleDate <= now) {
                    valid = false;
                    errorMessage = 'Schedule date must be in the future';
                }
            }
        }

        if (!valid) {
            e.preventDefault();
            toastr.error(errorMessage);
            return false;
        }

        // Show loading state
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        submitBtn.html('<i class="fas fa-spinner fa-spin"></i> Updating...').prop('disabled', true);
        
        // Restore button after 3 seconds if no redirect occurs
        setTimeout(function() {
            submitBtn.html(originalText).prop('disabled', false);
        }, 3000);
    });

    // Auto-save draft every 30 seconds
    setInterval(function() {
        if ($('#subject').val() || $('#body').val()) {
            const formData = new FormData($('#emailForm')[0]);
            formData.append('save_as_draft', '1');
            
            $.ajax({
                url: '{{ route("dashboard.emails.update", $email->id) }}',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if (response.success) {
                        // Show subtle notification
                        const timestamp = new Date().toLocaleTimeString();
                        toastr.info('Draft auto-saved at ' + timestamp, '', {timeOut: 2000});
                    }
                }
            });
        }
    }, 30000); // 30 seconds
});
</script>
@endpush