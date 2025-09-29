{{-- resources/views/dashboard/emails/create.blade.php --}}

@extends('layouts.app')

@section('page-title', __('dashboard.emails.create.send_email'))
@section('page-pretitle', __('dashboard.emails.create.email_management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.emails.index') }}" class="btn btn-outline-secondary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <line x1="5" y1="12" x2="19" y2="12"/>
      <line x1="5" y1="12" x2="11" y2="18"/>
      <line x1="5" y1="12" x2="11" y2="6"/>
    </svg>
    {{ __('dashboard.emails.create.back_to_emails') }}
  </a>
@endsection

@push('css')
  <style>
    /* General Select2 Styling with Dark Mode Support */
    .select2-container--bootstrap-5 {
      width: 100% !important;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
    }

    .select2-container--bootstrap-5 .select2-selection {
      min-height: calc(1.5em + 1.2rem + 2px);
      padding: 0.6rem 0.9rem;
      border: 1px solid var(--tblr-border-color);
      border-radius: 4px;
      background: var(--tblr-bg-forms);
      color: var(--tblr-body-color);
      font-size: 0.875rem;
      line-height: 1.4285714;
      transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
    }

    /* Fix single selection positioning */
    .select2-container--bootstrap-5 .select2-selection--single {
      display: flex;
      align-items: center;
      height: calc(1.4285714em + 0.875rem + 2px);
      padding: 0.4375rem 2rem 0.4375rem 0.75rem;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
      display: block;
      padding: 0;
      margin: 0;
      line-height: 1.4285714em;
      color: var(--tblr-body-color);
      width: calc(100% - 2rem);
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__clear {
      position: absolute;
      right: 2rem;
      top: 50%;
      transform: translateY(-50%);
      font-size: 1rem;
      line-height: 1;
      color: var(--tblr-body-color);
      opacity: 0.5;
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__clear:hover {
      opacity: 1;
      color: var(--tblr-danger);
    }

    .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
      position: absolute;
      right: 0.75rem;
      top: 50%;
      transform: translateY(-50%);
      height: calc(1.4285714em + 0.875rem);
      transition: transform 0.2s ease;
    }

    /* Ensure no nested user-option divs break layout */
    .select2-selection--single .select2-selection__rendered .user-option {
      display: inline;
    }

    .select2-selection--single .select2-selection__rendered .user-name,
    .select2-selection--single .select2-selection__rendered .user-email {
      display: inline;
    }

    .select2-container--bootstrap-5 .select2-selection--multiple {
      min-height: calc(1.4285714em + 0.875rem + 2px);
      padding: 0.125rem 0.5rem;
    }

    /* Placeholder */
    .select2-container--bootstrap-5 .select2-selection__placeholder {
      color: var(--tblr-secondary);
      opacity: 0.7;
    }

    /* Arrow rotation on open */
    .select2-container--bootstrap-5.select2-container--open .select2-selection__arrow b {
      transform: rotate(180deg);
    }

    /* Dropdown */
    .select2-container--bootstrap-5 .select2-dropdown {
      border: 1px solid var(--tblr-border-color);
      border-radius: 4px;
      background: var(--tblr-bg-surface);
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
      margin-top: 2px;
      overflow: hidden;
    }

    /* Search in dropdown */
    .select2-container--bootstrap-5 .select2-search--dropdown {
      padding: 0.5rem;
      background: var(--tblr-bg-surface);
    }

    .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
      border: 1px solid var(--tblr-border-color);
      border-radius: 4px;
      padding: 0.4375rem 0.75rem;
      font-size: 0.875rem;
      background: var(--tblr-bg-forms);
      color: var(--tblr-body-color);
      outline: none;
    }

    .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field:focus {
      border-color: var(--tblr-primary);
      box-shadow: 0 0 0 0.25rem rgba(var(--tblr-primary-rgb), 0.25);
    }

    /* Results container */
    .select2-container--bootstrap-5 .select2-results__options {
      max-height: 280px;
      overflow-y: auto;
      padding: 0.25rem 0;
    }

    /* Dropdown Options */
    .select2-container--bootstrap-5 .select2-results__option {
      padding: 0.5rem 0.75rem;
      font-size: 0.875rem;
      color: var(--tblr-body-color);
      transition: background-color 0.15s ease, color 0.15s ease;
    }

    .select2-container--bootstrap-5 .select2-results__option--highlighted {
      background-color: var(--tblr-primary);
      color: #fff;
    }

    .select2-container--bootstrap-5 .select2-results__option--selected {
      background-color: rgba(var(--tblr-primary-rgb), 0.1);
      color: var(--tblr-primary);
    }

    .select2-container--bootstrap-5 .select2-results__option[aria-disabled="true"] {
      color: var(--tblr-secondary);
      opacity: 0.5;
    }

    /* Custom user option styling */
    .select2-results__option .user-option {
      display: flex;
      flex-direction: column;
      gap: 0.125rem;
    }

    .select2-results__option .user-name {
      font-weight: 500;
      font-size: 0.875rem;
      color: inherit;
    }

    .select2-results__option .user-email {
      font-size: 0.75rem;
      opacity: 0.7;
    }

    /* Multiple Selection Tags */
    .select2-container--bootstrap-5 .select2-selection__choice {
      background-color: rgba(var(--tblr-primary-rgb), 0.1);
      border: 1px solid rgba(var(--tblr-primary-rgb), 0.3);
      border-radius: 3px;
      padding: 0.25rem 0.5rem;
      margin: 0.125rem;
      color: var(--tblr-primary);
      font-size: 0.8125rem;
      display: inline-flex;
      align-items: center;
      gap: 0.375rem;
    }

    .select2-container--bootstrap-5 .select2-selection__choice__remove {
      color: var(--tblr-primary);
      opacity: 0.7;
      font-weight: bold;
      cursor: pointer;
      transition: opacity 0.15s ease;
      order: 2;
    }

    .select2-container--bootstrap-5 .select2-selection__choice__remove:hover {
      opacity: 1;
      color: var(--tblr-danger);
    }

    /* Select All Option */
    .select2-results__option--select-all {
      border-bottom: 1px solid var(--tblr-border-color);
      font-weight: 600;
      color: var(--tblr-primary);
      padding: 0.75rem;
      background-color: rgba(var(--tblr-primary-rgb), 0.05);
      position: sticky;
      top: 0;
      z-index: 1;
    }

    .select2-results__option--select-all:hover {
      background-color: rgba(var(--tblr-primary-rgb), 0.1);
    }

    /* Focus States */
    .select2-container--bootstrap-5.select2-container--focus .select2-selection,
    .select2-container--bootstrap-5.select2-container--open .select2-selection {
      border-color: var(--tblr-primary);
      box-shadow: 0 0 0 0.25rem rgba(var(--tblr-primary-rgb), 0.25);
    }

    /* Invalid State */
    .is-invalid + .select2-container--bootstrap-5 .select2-selection {
      border-color: var(--tblr-danger);
    }

    .is-invalid + .select2-container--bootstrap-5.select2-container--focus .select2-selection {
      box-shadow: 0 0 0 0.25rem rgba(var(--tblr-danger-rgb), 0.25);
    }

    /* Loading state */
    .select2-container--bootstrap-5 .select2-results__option--loading {
      color: var(--tblr-secondary);
    }

    /* Scrollbar styling for dark mode */
    .select2-results__options::-webkit-scrollbar {
      width: 8px;
    }

    .select2-results__options::-webkit-scrollbar-track {
      background: var(--tblr-bg-surface-secondary);
    }

    .select2-results__options::-webkit-scrollbar-thumb {
      background: var(--tblr-border-color);
      border-radius: 4px;
    }

    .select2-results__options::-webkit-scrollbar-thumb:hover {
      background: var(--tblr-secondary);
    }

    /* Form Select Group (Recipient Type Buttons) Dark Mode Fix */
    .form-selectgroup-item {
      flex: 1;
    }

    .form-selectgroup-input:checked + .form-selectgroup-label {
      background-color: var(--tblr-primary);
      border-color: var(--tblr-primary);
      color: #fff;
      z-index: 1;
    }

    .form-selectgroup-label {
      background-color: var(--tblr-bg-forms);
      border: 1px solid var(--tblr-border-color);
      color: var(--tblr-body-color);
      transition: all 0.2s;
    }

    .form-selectgroup-label:hover {
      background-color: var(--tblr-bg-surface-tertiary);
      border-color: var(--tblr-border-color-dark);
      color: var(--tblr-body-color);
    }

    /* Button Colors Dark Mode Fix */
    .btn-primary {
      color: #fff !important;
      background-color: var(--tblr-primary);
      border-color: var(--tblr-primary);
    }

    .btn-primary:hover,
    .btn-primary:focus {
      color: #fff !important;
      background-color: var(--tblr-primary-darken);
      border-color: var(--tblr-primary-darken);
    }

    .btn-outline-secondary {
      color: var(--tblr-body-color);
      background-color: transparent;
      border-color: var(--tblr-border-color);
    }

    .btn-outline-secondary:hover,
    .btn-outline-secondary:focus {
      color: #fff;
      background-color: var(--tblr-secondary);
      border-color: var(--tblr-secondary);
    }

    .btn-link {
      color: var(--tblr-primary);
      text-decoration: none;
    }

    .btn-link:hover {
      color: var(--tblr-primary-darken);
      text-decoration: underline;
    }

    /* Form Inputs Dark Mode Fix */
    .form-control,
    .form-select {
      color: var(--tblr-body-color);
      background-color: var(--tblr-bg-forms);
      border-color: var(--tblr-border-color);
    }

    .form-control:focus,
    .form-select:focus {
      color: var(--tblr-body-color);
      background-color: var(--tblr-bg-forms);
      border-color: var(--tblr-primary);
      box-shadow: 0 0 0 0.25rem rgba(var(--tblr-primary-rgb), 0.25);
    }

    .form-control::placeholder {
      color: var(--tblr-secondary);
      opacity: 0.7;
    }

    /* Form Hints and Labels */
    .form-hint,
    .form-label {
      color: var(--tblr-body-color);
    }

    /* Summernote Editor Dark Mode Fix */
    .note-editor.note-frame {
      border: 1px solid var(--tblr-border-color);
      border-radius: 0.25rem;
      background: var(--tblr-bg-forms);
      color: var(--tblr-body-color);
    }

    .note-editor .note-toolbar {
      background-color: var(--tblr-bg-surface-secondary);
      border-bottom: 1px solid var(--tblr-border-color);
    }

    .note-editor .note-editable {
      background-color: var(--tblr-bg-forms);
      color: var(--tblr-body-color);
    }

    .note-editor .note-btn {
      color: var(--tblr-body-color);
      background-color: transparent;
    }

    .note-editor .note-btn:hover {
      background-color: var(--tblr-bg-surface-tertiary);
    }

    .note-editor .note-dropdown-menu {
      background-color: var(--tblr-bg-surface);
      border-color: var(--tblr-border-color);
    }

    .note-editor .note-dropdown-item {
      color: var(--tblr-body-color);
    }

    .note-editor .note-dropdown-item:hover {
      background-color: var(--tblr-bg-surface-tertiary);
    }

    /* Attachment Items */
    .attachment-item {
      display: flex;
      align-items: center;
      padding: 0.5rem;
      background: var(--tblr-bg-surface-secondary);
      border-radius: 0.25rem;
      margin-bottom: 0.5rem;
    }
    
    .attachment-item .file-icon {
      width: 32px;
      height: 32px;
      margin-right: 0.75rem;
    }
    
    .attachment-item .file-info {
      flex: 1;
    }
    
    .attachment-item .file-name {
      font-weight: 500;
      font-size: 0.875rem;
      color: var(--tblr-body-color);
    }
    
    .attachment-item .file-size {
      font-size: 0.75rem;
      color: var(--tblr-secondary);
    }

    /* Email Preview */
    #emailPreview {
      border: 1px solid var(--tblr-border-color);
      border-radius: 0.25rem;
      padding: 1rem;
      background: var(--tblr-bg-surface);
      color: var(--tblr-body-color);
      min-height: 150px;
      max-height: 300px;
      overflow-y: auto;
    }
    
    /* Schedule Section */
    .schedule-section {
      display: none;
    }
    
    .schedule-section.active {
      display: block;
    }
    
    /* Invalid State */
    .is-invalid + .note-editor {
      border-color: var(--tblr-danger);
    }
    
    .invalid-feedback {
      display: none;
      color: var(--tblr-danger);
      font-size: 0.875rem;
      margin-top: 0.25rem;
    }
    
    .invalid-feedback.d-block {
      display: block;
    }

    /* Alert Info Box */
    .alert-info {
      background-color: rgba(var(--tblr-info-rgb), 0.1);
      border-color: rgba(var(--tblr-info-rgb), 0.3);
      color: var(--tblr-body-color);
    }

    .alert-info .alert-title {
      color: var(--tblr-info);
    }

    /* Card Elements */
    .card {
      background-color: var(--tblr-bg-surface);
      border-color: var(--tblr-border-color);
    }

    .card-header {
      background-color: var(--tblr-bg-surface-secondary);
      border-bottom-color: var(--tblr-border-color);
    }

    .card-title {
      color: var(--tblr-body-color);
    }
  </style>
@endpush

@section('content')
  <form id="emailForm" enctype="multipart/form-data">
    @csrf
    
    <div class="row">
      <div class="col-lg-8">
        <!-- Main Email Form -->
        <div class="card mb-3">
          <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.create.compose_email') }}</h3>
          </div>
          <div class="card-body">
            <!-- Recipient Type -->
            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.emails.create.recipient_type') }}</label>
              <div class="form-selectgroup">
                <label class="form-selectgroup-item">
                  <input type="radio" name="recipient_type" value="single" class="form-selectgroup-input" checked>
                  <span class="form-selectgroup-label">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <circle cx="12" cy="7" r="4"/>
                      <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                    </svg>
                    {{ __('dashboard.emails.create.single_user') }}
                  </span>
                </label>
                <label class="form-selectgroup-item">
                  <input type="radio" name="recipient_type" value="multiple" class="form-selectgroup-input">
                  <span class="form-selectgroup-label">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <circle cx="9" cy="7" r="4"/>
                      <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                      <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                      <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
                    </svg>
                    {{ __('dashboard.emails.create.multiple_users') }}
                  </span>
                </label>
                <label class="form-selectgroup-item">
                  <input type="radio" name="recipient_type" value="all" class="form-selectgroup-input">
                  <span class="form-selectgroup-label">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <circle cx="9" cy="7" r="4"/>
                      <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                      <path d="M16 11h6m-3 -3v6"/>
                    </svg>
                    {{ __('dashboard.emails.create.all_users') }}
                  </span>
                </label>
              </div>
            </div>

            <!-- Single Recipient -->
            <div class="mb-3 recipient-field" id="singleRecipientField">
              <label class="form-label required">{{ __('dashboard.emails.create.select_recipient') }}</label>
              <select name="single_recipient" id="singleRecipient" class="form-select">
                <option value="">{{ __('dashboard.emails.create.choose_a_user') }}</option>
              </select>
              <div class="invalid-feedback" id="single-recipient-error"></div>
            </div>

            <!-- Multiple Recipients -->
            <div class="mb-3 recipient-field" id="multipleRecipientsField" style="display: none;">
              <label class="form-label required">{{ __('dashboard.emails.create.select_recipients') }}</label>
              <select name="multiple_recipients[]" id="multipleRecipients" class="form-select" multiple>
              </select>
              <div class="form-hint">{{ __('dashboard.emails.create.hold_ctrl_cmd') }}</div>
              <div class="invalid-feedback" id="multiple-recipients-error"></div>
            </div>

            <!-- All Users Notice -->
            <div class="mb-3 recipient-field" id="allUsersField" style="display: none;">
              <div class="alert alert-info mb-0">
                <div class="d-flex">
                  <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <circle cx="12" cy="12" r="9"/>
                      <line x1="12" y1="8" x2="12" y2="12"/>
                      <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                  </div>
                  <div>
                    <h4 class="alert-title">{{ __('dashboard.emails.create.sending_to_all_users') }}</h4>
                    <div class="text-muted">{{ __('dashboard.emails.create.all_active_users_notice') }}</div>
                    <div class="text-muted mt-1">
                      <strong>{{ __('dashboard.emails.create.total_recipients') }}</strong> <span id="totalUsersCount">0</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Custom Email -->
            <div class="mb-3">
              <label class="form-label">{{ __('dashboard.emails.create.additional_email') }}</label>
              <input type="email" name="custom_email" id="custom_email" class="form-control" placeholder="email@example.com" value="{{ old('custom_email') }}">
              <div class="form-hint">{{ __('dashboard.emails.create.add_external_email') }}</div>
              <div class="invalid-feedback" id="custom-email-error"></div>
            </div>

            <hr class="my-4">

            <!-- Subject -->
            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.emails.create.subject') }}</label>
              <input type="text" name="subject" id="emailSubject" class="form-control" placeholder="{{ __('dashboard.emails.create.enter_email_subject') }}" value="{{ $duplicateEmail->subject ?? old('subject') }}" required>
              <div class="invalid-feedback" id="subject-error"></div>
            </div>

            <!-- Email Body -->
            <div class="mb-3">
              <label class="form-label required">{{ __('dashboard.emails.create.message') }}</label>
              <div id="summernote">{!! $duplicateEmail->body ?? old('body') !!}</div>
              <input type="hidden" name="body" id="body-input">
              <div class="form-hint">{{ __('dashboard.emails.create.use_html_formatting') }}</div>
              <div class="invalid-feedback" id="body-error"></div>
            </div>

            <!-- Attachments -->
            <div class="mb-3">
              <label class="form-label">{{ __('dashboard.emails.create.attachments') }}</label>
              <input type="file" name="attachments[]" id="attachments" class="form-control" multiple accept=".pdf,.doc,.docx,.txt,.jpg,.jpeg,.png,.gif">
              <div class="form-hint">{{ __('dashboard.emails.create.attachment_limits') }}</div>
              <div id="attachmentsList" class="mt-2"></div>
              <div class="invalid-feedback" id="attachments-error"></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4">
        <!-- Email Templates -->
        <div class="card mb-3">
          <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.create.templates') }}</h3>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label class="form-label">{{ __('dashboard.emails.create.use_template') }}</label>
              <select id="template_select" class="form-select">
                <option value="">{{ __('dashboard.emails.create.choose_template') }}</option>
              </select>
            </div>
            <button type="button" id="load-template" class="btn btn-sm btn-outline-primary w-100" style="display: none;">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"/>
                <polyline points="7 11 12 16 17 11"/>
                <line x1="12" y1="4" x2="12" y2="16"/>
              </svg>
              {{ __('dashboard.emails.create.load_template') }}
            </button>
          </div>
        </div>

        <!-- Email Options -->
        <div class="card mb-3">
          <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.create.options') }}</h3>
          </div>
          <div class="card-body">
            <!-- Priority -->
            <div class="mb-3">
              <label class="form-label">{{ __('dashboard.emails.create.priority') }}</label>
              <select name="priority" class="form-select">
                <option value="normal" selected>{{ __('dashboard.emails.create.normal') }}</option>
                <option value="high">{{ __('dashboard.emails.create.high') }}</option>
                <option value="low">{{ __('dashboard.emails.create.low') }}</option>
              </select>
            </div>

            <!-- Schedule Email -->
            <div class="mb-3">
              <label class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="schedule_email" id="scheduleEmailToggle">
                <span class="form-check-label">{{ __('dashboard.emails.create.schedule_for_later') }}</span>
              </label>
            </div>

            <!-- Schedule Date/Time -->
            <div class="schedule-section" id="scheduleDateSection">
              <div class="mb-3">
                <label class="form-label required">{{ __('dashboard.emails.create.schedule_date_time') }}</label>
                <div class="row g-2">
                  <div class="col-sm-6">
                    <input type="date" name="schedule_date_part" id="schedule_date_part" class="form-control" min="{{ date('Y-m-d') }}">
                    <small class="text-muted">{{ __('dashboard.emails.create.date') }}</small>
                  </div>
                  <div class="col-sm-6">
                    <input type="time" name="schedule_time_part" id="schedule_time_part" class="form-control">
                    <small class="text-muted">{{ __('dashboard.emails.create.time') }}</small>
                  </div>
                </div>
                <input type="hidden" name="schedule_date" id="schedule_date">
                <div class="form-hint">{{ __('dashboard.emails.create.schedule_hint') }}</div>
                <div class="invalid-feedback" id="schedule-date-error"></div>
              </div>
            </div>

            <!-- Send Copy -->
            <div class="mb-3">
              <label class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="send_copy">
                <span class="form-check-label">{{ __('dashboard.emails.create.send_me_copy') }}</span>
              </label>
            </div>
          </div>
        </div>

        <!-- Preview Card -->
        <div class="card mb-3">
          <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.create.preview') }}</h3>
          </div>
          <div class="card-body">
            <div id="emailPreview">
              <p class="text-muted text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                  <circle cx="12" cy="12" r="2"/>
                  <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7"/>
                </svg>
                <br>
                {{ __('dashboard.emails.create.preview_placeholder') }}
              </p>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="card">
          <div class="card-body">
            <div class="d-grid gap-2">
              <button type="submit" name="action" value="send" class="btn btn-primary" id="sendBtn">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                  <line x1="10" y1="14" x2="21" y2="3"/>
                  <path d="M21 3l-6.5 18a0.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a0.55 .55 0 0 1 0 -1l18 -6.5"/>
                </svg>
                <span id="sendBtnText">{{ __('dashboard.emails.create.send_email') }}</span>
              </button>
              <button type="submit" name="action" value="draft" class="btn btn-outline-secondary" id="save-draft-btn">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                  <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                  <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                  <path d="M16 5l3 3"/>
                </svg>
                {{ __('dashboard.emails.create.save_as_draft') }}
              </button>
              <a href="{{ route('dashboard.emails.index') }}" class="btn btn-link">
                {{ __('dashboard.emails.create.cancel') }}
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
@endsection

@push('js')
  <script>
    window.addEventListener('load', function() {
        initializeComponents();
        loadUsers();
        loadTemplates();
        setupEventHandlers();
    });

    function initializeComponents() {
      // Initialize Select2 for Single Recipient
      $('#singleRecipient').select2({
        theme: 'bootstrap-5',
        placeholder: '{{ __('dashboard.emails.create.choose_a_user') }}',
        allowClear: true,
        templateResult: formatUserOption,
        templateSelection: formatUserSelection,
        width: '100%'
      });

      // Initialize Select2 for Multiple Recipients
      $('#multipleRecipients').select2({
        theme: 'bootstrap-5',
        placeholder: '{{ __('dashboard.emails.create.select_one_or_more_users') }}',
        closeOnSelect: false,
        templateResult: formatUserOption,
        templateSelection: formatUserSelection,
        dropdownCssClass: 'select2-with-select-all'
      });

      // Add Select All option to multipleRecipients
      $('#multipleRecipients').on('select2:open', function () {
        const $dropdown = $('.select2-results__options');
        if (!$dropdown.find('.select2-results__option--select-all').length) {
          $dropdown.prepend(`
            <div class="select2-results__option select2-results__option--select-all" role="option" data-select2-id="select-all">
              {{ __('dashboard.emails.create.select_all') }}
            </div>
          `);
        }
      });

      // Handle Select All click
      $(document).on('click', '.select2-results__option--select-all', function() {
        const $select = $('#multipleRecipients');
        const allOptions = $select.find('option').map(function() {
          return $(this).val();
        }).get();
        $select.val(allOptions).trigger('change');
        $select.select2('close');
      });

      // Initialize Select2 for Templates
      $('#template_select').select2({
        theme: 'bootstrap-5',
        placeholder: '{{ __('dashboard.emails.create.choose_template') }}'
      });

      // Initialize Summernote
      $('#summernote').summernote({
        height: 300,
        placeholder: '{{ __('dashboard.emails.create.write_email_message') }}',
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
        ],
        callbacks: {
          onChange: function(contents) {
            updatePreview();
          }
        }
      });
    }

    // Format user option in dropdown
    function formatUserOption(user) {
      if (!user.id) {
        return user.text;
      }
      const $option = $(
        `<span class="user-option">
           <span class="user-name">${escapeHtml(user.text.split(' (')[0])}</span>
           <span class="user-email">${user.text.match(/\((.*?)\)/)?.[1] || ''}</span>
         </span>`
      );
      return $option;
    }

    // Format selected user - must return plain text string
    function formatUserSelection(user) {
      if (!user.id) {
        return user.text;
      }
      
      // Return ONLY the name as a plain string (no HTML, no jQuery objects)
      const name = user.text.split(' (')[0].trim();
      return name;
    }

    function setupEventHandlers() {
      // Recipient Type Toggle
      $('input[name="recipient_type"]').on('change', function() {
        toggleRecipientSections($(this).val());
        updatePreview();
        clearValidationErrors();
        updateSendButtonText();
      });

      // Schedule Toggle - Updated with proper boolean handling
      $('#scheduleEmailToggle').on('change', function() {
        const section = $('#scheduleDateSection');
        const isChecked = $(this).is(':checked');
        
        if (isChecked) {
          section.addClass('active');
          $('#schedule_date_part, #schedule_time_part').prop('required', true);
          
          // Set minimum date/time to current + 5 minutes
          const now = new Date();
          now.setMinutes(now.getMinutes() + 5);
          
          const minDate = now.toISOString().split('T')[0];
          const minTime = now.toTimeString().slice(0, 5);
          
          $('#schedule_date_part').attr('min', minDate);
          
          // If selecting today, set minimum time
          $('#schedule_date_part').on('change', function() {
            const selectedDate = $(this).val();
            const today = new Date().toISOString().split('T')[0];
            
            if (selectedDate === today) {
              $('#schedule_time_part').attr('min', minTime);
            } else {
              $('#schedule_time_part').removeAttr('min');
            }
          });
          
        } else {
          section.removeClass('active');
          $('#schedule_date_part, #schedule_time_part').prop('required', false);
          $('#schedule_date_part, #schedule_time_part').val('');
          $('#schedule_date').val('');
          clearError('schedule-date');
        }
        updateSendButtonText();
      });

      // Enhanced schedule date/time combination
      $('#schedule_date_part, #schedule_time_part').on('change', function() {
        const date = $('#schedule_date_part').val();
        const time = $('#schedule_time_part').val();
        
        if (date && time) {
          const combinedDateTime = date + ' ' + time;
          $('#schedule_date').val(combinedDateTime);
          
          // Validate minimum date/time (5 minutes from now)
          const selectedDateTime = new Date(combinedDateTime);
          const minDateTime = new Date();
          minDateTime.setMinutes(minDateTime.getMinutes() + 5);
          
          if (selectedDateTime < minDateTime) {
            showFieldError('schedule-date', '{{ __('dashboard.emails.create.please_select_date_time_future') }}');
          } else {
            clearError('schedule-date');
          }
        } else {
          $('#schedule_date').val('');
          if ($('#scheduleEmailToggle').is(':checked')) {
            showFieldError('schedule-date', '{{ __('dashboard.emails.create.please_select_date_time_scheduling') }}');
          }
        }
      });

      // File Attachments Preview
      $('#attachments').on('change', function(e) {
        handleFileSelection(e.target.files);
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

      // Form submission
      $('#emailForm').on('submit', function(e) {
        e.preventDefault();
        const action = $(e.originalEvent.submitter).val();
        
        if (action === 'draft') {
          saveDraft();
        } else {
          sendEmail();
        }
      });

      // Preview Update
      $('#emailSubject').on('input', updatePreview);
      $('#singleRecipient, #multipleRecipients').on('change', updatePreview);
    }

    function loadUsers() {
      $.get('{{ route("dashboard.emails.api.users.list") }}')
        .done(function(response) {
          if (response.success) {
            populateUserSelects(response.users);
            $('#totalUsersCount').text(response.users.length);
          } else {
            showError('{{ __('dashboard.emails.create.failed_to_load_users') }}');
          }
        })
        .fail(function() {
          showError('{{ __('dashboard.emails.create.failed_to_load_users_refresh') }}');
        });
    }

    function populateUserSelects(users) {
      let options = '';
      users.forEach(function(user) {
        options += `<option value="${user.id}">${escapeHtml(user.name)} (${escapeHtml(user.email)})</option>`;
      });
      
      $('#singleRecipient, #multipleRecipients').append(options);
    }

    function loadTemplates() {
      $.get('{{ route("dashboard.email-templates.api.dropdown") }}')
        .done(function(response) {
          if (response.success && response.templates) {
            let options = '<option value="">{{ __('dashboard.emails.create.choose_template') }}</option>';
            response.templates.forEach(function(template) {
              options += `<option value="${template.id}" data-subject="${escapeHtml(template.subject)}" data-body="${escapeHtml(template.body)}">${escapeHtml(template.name)}</option>`;
            });
            $('#template_select').html(options);
          }
        })
        .fail(function() {
          console.warn('{{ __('dashboard.emails.create.failed_to_load_templates') }}');
        });
    }

    function loadTemplate(templateId) {
      const option = $(`#template_select option[value="${templateId}"]`);
      const subject = option.data('subject');
      const body = option.data('body');
      
      Swal.fire({
        title: '{{ __('dashboard.emails.create.load_template_confirm') }}',
        text: '{{ __('dashboard.emails.create.load_template_warning') }}',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#206bc4',
        cancelButtonColor: '#d63939',
        confirmButtonText: '{{ __('dashboard.emails.create.yes_load_it') }}'
      }).then((result) => {
        if (result.isConfirmed) {
          $('#emailSubject').val(subject);
          $('#summernote').summernote('code', body);
          updatePreview();
          showSuccess('{{ __('dashboard.emails.create.template_loaded_successfully') }}');
        }
      });
    }

    function toggleRecipientSections(type) {
      $('.recipient-field').hide();
      
      switch(type) {
        case 'single':
          $('#singleRecipientField').show();
          break;
        case 'multiple':
          $('#multipleRecipientsField').show();
          break;
        case 'all':
          $('#allUsersField').show();
          break;
      }
    }

    function handleFileSelection(files) {
      const maxFiles = 5;
      const maxSize = 10 * 1024 * 1024; // 10MB
      const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'text/plain', 'image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
      
      clearError('attachments');
      
      if (files.length > maxFiles) {
        showFieldError('attachments', `{{ __('dashboard.emails.create.maximum_files_allowed', ['count' => 5]) }}`);
        $('#attachments').val('');
        return;
      }
      
      let preview = '';
      let validFiles = true;
      
      Array.from(files).forEach(function(file, index) {
        if (file.size > maxSize) {
          showFieldError('attachments', `{{ __('dashboard.emails.create.file_too_large', ['name' => '__FILE_NAME__']) }}`.replace('__FILE_NAME__', escapeHtml(file.name)));
          validFiles = false;
          return;
        }
        
        if (!allowedTypes.includes(file.type)) {
          showFieldError('attachments', `{{ __('dashboard.emails.create.file_type_not_allowed', ['name' => '__FILE_NAME__']) }}`.replace('__FILE_NAME__', escapeHtml(file.name)));
          validFiles = false;
          return;
        }
        
        preview += `
          <div class="attachment-item">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon file-icon text-muted" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
              <path d="M14 3v4a1 1 0 0 0 1 1h4"/>
              <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/>
            </svg>
            <div class="file-info">
              <div class="file-name">${escapeHtml(file.name)}</div>
              <div class="file-size">${formatFileSize(file.size)}</div>
            </div>
            <button type="button" class="btn btn-sm btn-ghost-danger" onclick="removeAttachment(${index})">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <line x1="18" y1="6" x2="6" y2="18"/>
                <line x1="6" y1="6" x2="18" y2="18"/>
              </svg>
            </button>
          </div>
        `;
      });
      
      if (!validFiles) {
        $('#attachments').val('');
        $('#attachmentsList').empty();
        return;
      }
      
      $('#attachmentsList').html(preview);
    }

    function removeAttachment(index) {
      const fileInput = document.getElementById('attachments');
      const files = Array.from(fileInput.files);
      files.splice(index, 1);
      
      const dt = new DataTransfer();
      files.forEach(file => dt.items.add(file));
      fileInput.files = dt.files;
      
      handleFileSelection(fileInput.files);
    }

    function updatePreview() {
      const subject = $('#emailSubject').val() || '{{ __('dashboard.emails.create.no_subject') }}';
      const body = $('#summernote').summernote('code');
      const recipientType = $('input[name="recipient_type"]:checked').val();
      
      let preview = '';
      
      // Subject preview
      preview += `<div class="mb-2"><strong>{{ __('dashboard.emails.create.subject_label') }}</strong><div class="text-muted">${escapeHtml(subject)}</div></div>`;
      
      // Recipients preview
      let recipientText = '{{ __('dashboard.emails.create.no_recipients_selected') }}';
      if (recipientType === 'single') {
        const select = $('#singleRecipient');
        const selectedOption = select.find('option:selected');
        recipientText = selectedOption.text() || '{{ __('dashboard.emails.create.no_recipients_selected') }}';
      } else if (recipientType === 'multiple') {
        const count = $('#multipleRecipients').val()?.length || 0;
        recipientText = count > 0 ? `${count} {{ __('dashboard.emails.create.users_selected') }}` : '{{ __('dashboard.emails.create.no_recipients_selected') }}';
      } else if (recipientType === 'all') {
        recipientText = '{{ __('dashboard.emails.create.all_active_users') }} (' + $('#totalUsersCount').text() + ')';
      }
      
      preview += `<div class="mb-2"><strong>{{ __('dashboard.emails.create.to') }}</strong><div class="text-muted">${recipientText}</div></div>`;
      preview += '<hr>';
      
      // Body preview
      const bodyPreview = body && body.trim() !== '' && body !== '<p><br></p>' 
        ? (body.length > 200 ? body.substring(0, 200) + '...' : body)
        : '<p class="text-muted">{{ __('dashboard.emails.create.no_message') }}</p>';
      
      preview += `<div><strong>{{ __('dashboard.emails.create.message') }}</strong><div class="mt-2">${bodyPreview}</div></div>`;
      
      $('#emailPreview').html(preview);
    }

    // Enhanced form validation with checkbox handling
    function validateForm(isDraft = false) {
      clearValidationErrors();
      
      const recipientType = $('input[name="recipient_type"]:checked').val();
      const subject = $('#emailSubject').val().trim();
      const body = $('#summernote').summernote('code');
      const customEmail = $('#custom_email').val().trim();
      
      let isValid = true;
      
      // Subject is always required
      if (!subject) {
        showFieldError('subject', '{{ __('dashboard.emails.create.subject_required') }}');
        isValid = false;
      }
      
      // Validate custom email format if provided
      if (customEmail && !isValidEmail(customEmail)) {
        showFieldError('custom-email', '{{ __('dashboard.emails.create.invalid_email_address') }}');
        isValid = false;
      }
      
      // For sending (not draft), require more validation
      if (!isDraft) {
        if (!body || body.trim() === '' || body === '<p><br></p>') {
          showFieldError('body', '{{ __('dashboard.emails.create.message_body_required') }}');
          isValid = false;
        }
        
        // Recipient validation
        let hasRecipients = false;
        
        if (recipientType === 'single') {
          const singleRecipient = $('#singleRecipient').val();
          if (!singleRecipient && !customEmail) {
            showFieldError('single-recipient', '{{ __('dashboard.emails.create.please_select_recipient_or_custom_email') }}');
            $('#singleRecipient').next('.select2').addClass('is-invalid');
            isValid = false;
          } else if (singleRecipient || customEmail) {
            hasRecipients = true;
          }
        } else if (recipientType === 'multiple') {
          const selected = $('#multipleRecipients').val();
          if ((!selected || selected.length === 0) && !customEmail) {
            showFieldError('multiple-recipients', '{{ __('dashboard.emails.create.please_select_at_least_one_recipient') }}');
            $('#multipleRecipients').next('.select2').addClass('is-invalid');
            isValid = false;
          } else if ((selected && selected.length > 0) || customEmail) {
            hasRecipients = true;
          }
        } else if (recipientType === 'all') {
          hasRecipients = true; // All users is always valid
        }
        
        // Schedule validation
        if ($('#scheduleEmailToggle').is(':checked')) {
          const scheduleDate = $('#schedule_date').val();
          const datePart = $('#schedule_date_part').val();
          const timePart = $('#schedule_time_part').val();
          
          if (!datePart || !timePart || !scheduleDate) {
            showFieldError('schedule-date', '{{ __('dashboard.emails.create.please_select_date_time_scheduling') }}');
            isValid = false;
          } else {
            // Additional validation for future date
            const selectedDateTime = new Date(scheduleDate);
            const minDateTime = new Date();
            minDateTime.setMinutes(minDateTime.getMinutes() + 5);
            
            if (selectedDateTime < minDateTime) {
              showFieldError('schedule-date', '{{ __('dashboard.emails.create.please_select_date_time_future') }}');
              isValid = false;
            }
          }
        }
      }
      
      return isValid;
    }

    // New centralized FormData cleanup function
    function cleanupFormData(formData) {
      const recipientType = $('input[name="recipient_type"]:checked').val();
      
      // Clean up recipient fields based on type
      if (recipientType !== 'single') {
        formData.delete('single_recipient');
      }
      if (recipientType !== 'multiple') {
        // Remove all multiple_recipients entries
        const keysToDelete = [];
        for (let key of formData.keys()) {
          if (key.startsWith('multiple_recipients')) {
            keysToDelete.push(key);
          }
        }
        keysToDelete.forEach(key => formData.delete(key));
      }
      
      // Handle schedule_email checkbox - convert "on" to proper boolean value
      const scheduleEmailChecked = $('#scheduleEmailToggle').is(':checked');
      formData.delete('schedule_email'); // Remove the default "on" value
      if (scheduleEmailChecked) {
        formData.append('schedule_email', '1');
        
        // Ensure schedule_date is present if scheduling is enabled
        const scheduleDate = $('#schedule_date').val();
        if (scheduleDate) {
          formData.set('schedule_date', scheduleDate);
        }
      } else {
        formData.append('schedule_email', '0');
        formData.delete('schedule_date');
        formData.delete('schedule_date_part');
        formData.delete('schedule_time_part');
      }
      
      // Handle send_copy checkbox - convert "on" to proper boolean value
      const sendCopyChecked = $('input[name="send_copy"]').is(':checked');
      formData.delete('send_copy'); // Remove the default "on" value
      if (sendCopyChecked) {
        formData.append('send_copy', '1');
      } else {
        formData.append('send_copy', '0');
      }
      
      // Clean up custom_email if empty
      const customEmail = formData.get('custom_email');
      if (!customEmail || customEmail.trim() === '') {
        formData.delete('custom_email');
      }
      
      // Clean up priority if it's the default value
      const priority = formData.get('priority');
      if (priority === 'normal') {
        formData.delete('priority'); // Let backend use default
      }
      
      return formData;
    }

    // Updated sendEmail function
    function sendEmail() {
      const content = $('#summernote').summernote('code');
      $('#body-input').val(content);
      
      if (!validateForm()) {
        return;
      }
      
      const originalHtml = $('#sendBtn').html();
      $('#sendBtn').prop('disabled', true).html(`
        <span class="spinner-border spinner-border-sm me-2" role="status"></span>
        {{ __('dashboard.emails.create.sending') }}
      `);
      
      const formData = new FormData(document.getElementById('emailForm'));
      
      // Clean up and properly handle form data
      cleanupFormData(formData);
      
      $.ajax({
        url: '{{ route("dashboard.emails.api.send") }}',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
          if (response.success) {
            showSuccess(response.message);
            setTimeout(() => {
              window.location.href = '{{ route("dashboard.emails.index") }}';
            }, 2000);
          } else {
            showError(response.message || '{{ __('dashboard.emails.create.failed_to_send_email') }}');
            $('#sendBtn').prop('disabled', false).html(originalHtml);
          }
        },
        error: function(xhr) {
          handleFormErrors(xhr);
          $('#sendBtn').prop('disabled', false).html(originalHtml);
        }
      });
    }

    // Updated saveDraft function
    function saveDraft() {
      const content = $('#summernote').summernote('code');
      $('#body-input').val(content);
      
      if (!validateForm(true)) {
        return;
      }
      
      const originalHtml = $('#save-draft-btn').html();
      $('#save-draft-btn').prop('disabled', true).html(`
        <span class="spinner-border spinner-border-sm me-2" role="status"></span>
        {{ __('dashboard.emails.create.saving') }}
      `);
      
      const formData = new FormData(document.getElementById('emailForm'));
      formData.append('is_draft', '1');
      
      // Clean up and properly handle form data
      cleanupFormData(formData);
      
      $.ajax({
        url: '{{ route("dashboard.emails.api.send") }}',
        method: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
          if (response.success) {
            showSuccess(response.message);
            setTimeout(() => {
              window.location.href = '{{ route("dashboard.emails.index") }}';
            }, 1500);
          } else {
            showError(response.message || '{{ __('dashboard.emails.create.failed_to_save_draft') }}');
            $('#save-draft-btn').prop('disabled', false).html(originalHtml);
          }
        },
        error: function(xhr) {
          handleFormErrors(xhr);
          $('#save-draft-btn').prop('disabled', false).html(originalHtml);
        }
      });
    }

    function handleFormErrors(xhr) {
      if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
        const errors = xhr.responseJSON.errors;
        for (const field in errors) {
          const fieldName = field.replace('_', '-').replace('[]', '');
          showFieldError(fieldName, errors[field][0]);
        }
      } else {
        let message = '{{ __('dashboard.emails.create.an_error_occurred') }}';
        if (xhr.responseJSON && xhr.responseJSON.message) {
          message = xhr.responseJSON.message;
        }
        showError(message);
      }
    }

    function showFieldError(fieldName, message) {
      const errorElement = $(`#${fieldName}-error`);
      if (errorElement.length) {
        errorElement.text(message).addClass('d-block');
      }
      
      const field = $(`#${fieldName.replace('-', '_')}`);
      if (field.length) {
        field.addClass('is-invalid');
      }
    }

    function clearError(fieldName) {
      const errorElement = $(`#${fieldName}-error`);
      if (errorElement.length) {
        errorElement.removeClass('d-block').text('');
      }
      
      const field = $(`#${fieldName.replace('-', '_')}`);
      if (field.length) {
        field.removeClass('is-invalid');
      }
    }

    function clearValidationErrors() {
      $('.invalid-feedback').removeClass('d-block').text('');
      $('.form-control, .form-select').removeClass('is-invalid');
      $('.select2-container').removeClass('is-invalid');
    }

    function updateSendButtonText() {
      const type = $('input[name="recipient_type"]:checked').val();
      const isScheduled = $('#scheduleEmailToggle').is(':checked');
      
      let text = isScheduled ? '{{ __('dashboard.emails.create.schedule_email') }}' : '{{ __('dashboard.emails.create.send_email') }}';
      
      if (type === 'all') {
        text += ' {{ __('dashboard.emails.create.to_all_users') }}';
      }
      
      $('#sendBtnText').text(text);
    }

    // Email validation helper
    function isValidEmail(email) {
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      return emailRegex.test(email);
    }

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

    // Debug function to log FormData contents (remove in production)
    function logFormData(formData) {
      console.log('FormData contents:');
      for (let [key, value] of formData.entries()) {
        console.log(key, value);
      }
    }
  </script>
@endpush