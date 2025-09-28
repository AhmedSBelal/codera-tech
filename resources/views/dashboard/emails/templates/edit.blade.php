{{-- resources/views/dashboard/emails/templates/edit.blade.php --}}
@extends('layouts.app')

@section('page-title', 'Edit Email Template')

@push('css')
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <!-- Bootstrap Switch -->
    <link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/bootstrap-switch/css/bootstrap3/bootstrap-switch.min.css') }}">
    <!-- CodeMirror -->
    <link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/codemirror/codemirror.css') }}">
    <link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/codemirror/theme/monokai.css') }}">
    <style>
        /* Enhanced Dark Mode Variables */
        :root {
            /* Light mode colors remain the same... */
            --template-preview-bg: #f8f9fa;
            --template-preview-border: #dee2e6;
            --variable-tag-bg: #007bff;
            --variable-tag-hover: #0056b3;
            --variable-info-bg: #f8f9fa;
            --variable-info-border: #007bff;
            --char-counter-color: #6c757d;
            --tab-nav-bg: #f8f9fa;
            --tab-content-bg: #ffffff;
            --tab-content-border: #dee2e6;
            --help-text-color: #6c757d;
            --info-box-bg: #f8f9fa;
            --modal-overlay: rgba(0, 0, 0, 0.5);
        }

        /* Dark Mode Enhanced Variables */
        [data-theme="dark"], 
        .dark-mode {
            --template-preview-bg: #2c3e50;
            --template-preview-border: #4a5568;
            --variable-tag-bg: #3182ce;
            --variable-tag-hover: #2c5282;
            --variable-info-bg: #2d3748;
            --variable-info-border: #3182ce;
            --char-counter-color: #a0aec0;
            --tab-nav-bg: #2d3748;
            --tab-content-bg: #1a202c;
            --tab-content-border: #4a5568;
            --help-text-color: #a0aec0;
            --info-box-bg: #2d3748;
            --modal-overlay: rgba(0, 0, 0, 0.8);
        }

        /* Base Styles */
        .template-preview {
            border: 2px solid var(--template-preview-border);
            border-radius: 8px;
            padding: 20px;
            background: var(--template-preview-bg);
            max-height: 450px;
            overflow-y: auto;
            transition: all 0.3s ease;
            position: relative;
        }

        .template-preview:hover {
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .template-preview::-webkit-scrollbar {
            width: 8px;
        }

        .template-preview::-webkit-scrollbar-track {
            background: var(--template-preview-bg);
            border-radius: 4px;
        }

        .template-preview::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 4px;
        }

        .template-preview::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }

        .variable-tag {
            background: var(--variable-tag-bg);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            margin: 3px;
            display: inline-block;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            text-decoration: none !important;
        }

        .variable-tag:hover {
            background: var(--variable-tag-hover);
            color: white !important;
            text-decoration: none !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
        }

        .variable-tag:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(0, 123, 255, 0.2);
        }

        .template-variables {
            background: var(--variable-info-bg);
            border: 2px solid var(--variable-info-border);
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 20px;
            position: relative;
        }

        .template-variables::before {
            content: '';
            position: absolute;
            left: -2px;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--variable-info-border);
            border-radius: 2px 0 0 2px;
        }

        .template-variables h6 {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 12px;
        }

        .template-variables p {
            color: var(--muted-foreground);
            margin-bottom: 12px;
            font-size: 14px;
        }

        .variables-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .char-counter {
            font-size: 12px;
            color: var(--char-counter-color);
            float: right;
            margin-top: 5px;
            font-weight: 500;
        }

        .char-counter.text-warning {
            color: var(--warning) !important;
        }

        .char-counter.text-danger {
            color: var(--destructive) !important;
        }

        .summernote-container {
            border: 2px solid var(--border);
            border-radius: 8px;
            transition: border-color 0.2s ease;
        }

        .summernote-container:focus-within {
            border-color: var(--ring);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .summernote-container.border-danger {
            border-color: var(--destructive) !important;
        }

        .form-group.required label:after {
            content: " *";
            color: var(--destructive);
            font-weight: bold;
        }

        .preview-mode {
            display: none;
        }

        .edit-mode {
            display: block;
        }

        .tab-content {
            border: 2px solid var(--tab-content-border);
            border-top: none;
            padding: 24px;
            background: var(--tab-content-bg);
            border-radius: 0 0 8px 8px;
            min-height: 400px;
        }

        .nav-tabs {
            background: var(--tab-nav-bg);
            border-radius: 8px 8px 0 0;
            padding: 8px 8px 0 8px;
            border-bottom: 2px solid var(--tab-content-border);
        }

        .nav-tabs .nav-link {
            border: none;
            border-radius: 6px 6px 0 0;
            color: var(--muted-foreground);
            font-weight: 500;
            padding: 12px 16px;
            margin-right: 4px;
            transition: all 0.2s ease;
        }

        .nav-tabs .nav-link:hover {
            background: var(--accent);
            color: var(--accent-foreground);
        }

        .nav-tabs .nav-link.active {
            background: var(--tab-content-bg);
            color: var(--primary);
            border-bottom: 2px solid var(--primary);
        }

        /* Enhanced Card Styling */
        .card {
            border-radius: 12px;
            transition: all 0.3s ease;
            border: 2px solid var(--border);
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: var(--card-shadow-lg);
        }

        .card-header {
            border-radius: 12px 12px 0 0;
            padding: 16px 20px;
            border-bottom: 2px solid var(--border);
        }

        .card-body {
            padding: 24px;
        }

        /* Enhanced Form Controls */
        .form-control {
            border: 2px solid var(--border);
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--ring);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
            transform: translateY(-1px);
        }

        .form-control.is-invalid {
            border-color: var(--destructive);
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        /* Enhanced Button Styling */
        .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 10px 20px;
            transition: all 0.2s ease;
            border: 2px solid transparent;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .btn:active {
            transform: translateY(0);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, #2563eb 100%);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success) 0%, #16a085 100%);
        }

        .btn-info {
            background: linear-gradient(135deg, var(--info) 0%, #2980b9 100%);
        }

        .btn-outline-secondary {
            color: var(--muted-foreground);
            border-color: var(--border);
        }

        .btn-outline-secondary:hover {
            background: var(--secondary);
            color: var(--secondary-foreground);
        }

        .btn-outline-warning {
            color: var(--warning);
            border-color: var(--warning);
        }

        .btn-outline-warning:hover {
            background: var(--warning);
            color: var(--warning-foreground);
        }

        .btn-outline-danger {
            color: var(--destructive);
            border-color: var(--destructive);
        }

        .btn-outline-danger:hover {
            background: var(--destructive);
            color: var(--destructive-foreground);
        }

        /* Enhanced Info Box */
        .info-box {
            border-radius: 10px;
            border: 2px solid var(--border);
            background: var(--info-box-bg) !important;
            transition: all 0.3s ease;
        }

        .info-box:hover {
            transform: translateY(-2px);
            box-shadow: var(--card-shadow);
        }

        .info-box-icon {
            background: var(--primary) !important;
            border-radius: 8px 0 0 8px;
        }

        /* Enhanced Alert Styling */
        .alert {
            border-radius: 10px;
            border: 2px solid;
            padding: 16px 20px;
        }

        .alert-info {
            background-color: rgba(59, 130, 246, 0.1) !important;
            border-color: var(--info) !important;
            color: var(--info) !important;
        }

        /* Enhanced Help Section */
        .help-section {
            padding: 12px 0;
        }

        .help-section h6 {
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .help-section .list-unstyled li {
            padding: 4px 0;
            color: var(--muted-foreground);
        }

        .help-section small {
            color: var(--help-text-color);
            line-height: 1.5;
        }

        /* Enhanced Modal */
        .modal-content {
            border-radius: 12px;
            border: 2px solid var(--border);
        }

        .modal-header {
            border-radius: 12px 12px 0 0;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary) 100%);
            color: var(--primary-foreground);
            border-bottom: 2px solid var(--border);
        }

        .modal-backdrop {
            background-color: var(--modal-overlay);
        }

        /* CodeMirror Dark Mode Enhancement */
        .dark-mode .CodeMirror {
            background: var(--card) !important;
            color: var(--foreground) !important;
            border: 2px solid var(--border);
            border-radius: 8px;
        }

        .dark-mode .CodeMirror-gutters {
            background: var(--muted) !important;
            border-right: 1px solid var(--border) !important;
        }

        .dark-mode .CodeMirror-linenumber {
            color: var(--muted-foreground) !important;
        }

        /* Enhanced Custom Switch */
        .custom-control-input:checked ~ .custom-control-label::before {
            background-color: var(--primary) !important;
            border-color: var(--primary) !important;
        }

        .custom-control-input:focus ~ .custom-control-label::before {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25) !important;
        }

        /* Responsive Improvements */
        @media (max-width: 768px) {
            .card-body {
                padding: 16px;
            }
            
            .tab-content {
                padding: 16px;
            }
            
            .template-variables {
                padding: 12px;
            }
            
            .variables-list {
                justify-content: center;
            }
            
            .btn-group.d-flex {
                flex-direction: column;
            }
            
            .btn-group.d-flex .btn {
                margin-bottom: 8px;
            }
        }

        /* Loading States */
        .btn[disabled] {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        .btn .fa-spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Enhanced Summernote Dark Mode */
        .dark-mode .note-editor {
            background: var(--card) !important;
            border: 2px solid var(--border) !important;
            border-radius: 8px;
        }

        .dark-mode .note-toolbar {
            background: var(--muted) !important;
            border-bottom: 1px solid var(--border) !important;
        }

        .dark-mode .note-editable {
            background: var(--card) !important;
            color: var(--foreground) !important;
        }

        .dark-mode .dropdown-menu {
            background: var(--popover) !important;
            border: 2px solid var(--border) !important;
        }

        .dark-mode .dropdown-item {
            color: var(--foreground) !important;
        }

        .dark-mode .dropdown-item:hover {
            background: var(--accent) !important;
            color: var(--accent-foreground) !important;
        }

        /* Success/Error Feedback */
        .feedback-success {
            background: rgba(34, 197, 94, 0.1);
            border: 2px solid var(--success);
            color: var(--success);
        }

        .feedback-error {
            background: rgba(239, 68, 68, 0.1);
            border: 2px solid var(--destructive);
            color: var(--destructive);
        }

        /* Improve text readability in dark mode */
        .dark-mode .form-text {
            color: var(--muted-foreground) !important;
        }

        .dark-mode .text-muted {
            color: var(--muted-foreground) !important;
        }

        .dark-mode label {
            color: var(--foreground) !important;
            font-weight: 500;
        }

        .dark-mode .card-title {
            color: var(--foreground) !important;
        }

        /* Enhanced invalid feedback */
        .invalid-feedback {
            font-weight: 500;
            font-size: 13px;
        }

        /* Better focus states for accessibility */
        *:focus {
            outline: 2px solid var(--ring);
            outline-offset: 2px;
        }

        .btn:focus,
        .form-control:focus,
        .variable-tag:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.25);
        }

        /* Edit page specific styles */
        .template-stats {
            background: var(--info-box-bg);
            border: 2px solid var(--border);
            border-radius: 8px;
            padding: 12px;
        }

        .stat-item {
            margin-bottom: 8px;
        }

        .stat-item:last-child {
            margin-bottom: 0;
        }

        .stat-label {
            font-weight: 600;
            color: var(--muted-foreground);
        }

        .stat-value {
            color: var(--primary);
            font-weight: 700;
        }
    </style>
@endpush


@section('content')
    <section class="content">
        <div class="container-fluid">
            <!-- Content Header -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-edit mr-2"></i>
                                Edit Email Template: {{ $template->name }}
                            </h3>
                            <div class="card-tools">
                                <a href="{{ route('dashboard.email-templates.index') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-arrow-left mr-1"></i>
                                    Back to Templates
                                </a>
                                <a href="{{ route('dashboard.email-templates.show', $template->id) }}" class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-eye mr-1"></i>
                                    View Template
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Form -->
            <form id="templateForm" action="{{ route('dashboard.email-templates.update', $template->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <!-- Left Column - Form Fields -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Template Details</h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Template Name -->
                                <div class="form-group required">
                                    <label for="name">Template Name</label>
                                    <input type="text" 
                                        class="form-control @error('name') is-invalid @enderror" 
                                        id="name" 
                                        name="name" 
                                        value="{{ old('name', $template->name) }}"
                                        placeholder="Enter template name (e.g., Welcome Email, Newsletter Template)"
                                        maxlength="255"
                                        required>
                                    <div class="char-counter">
                                        <span id="name-count">{{ strlen(old('name', $template->name)) }}</span>/255
                                    </div>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Give your template a descriptive name for easy identification.
                                    </small>
                                </div>

                                <!-- Subject Line -->
                                <div class="form-group required">
                                    <label for="subject">Email Subject</label>
                                    <input type="text" 
                                        class="form-control @error('subject') is-invalid @enderror" 
                                        id="subject" 
                                        name="subject" 
                                        value="{{ old('subject', $template->subject) }}"
                                        placeholder="Enter email subject line"
                                        maxlength="255"
                                        required>
                                    <div class="char-counter">
                                        <span id="subject-count">{{ strlen(old('subject', $template->subject)) }}</span>/255
                                    </div>
                                    @error('subject')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        You can use variables like [%name%], [%email%], [%company%] in the subject line.
                                    </small>
                                </div>

                                <!-- Template Variables Info -->
                                <div class="template-variables">
                                    <h6><i class="fas fa-info-circle mr-2"></i>Available Variables</h6>
                                    <p class="mb-2">Click on any variable to insert it into your template:</p>
                                    <div class="variables-list">
                                        <a href="#" class="variable-tag" data-variable="[%name%]">[%name%]</a>
                                        <a href="#" class="variable-tag" data-variable="[%email%]">[%email%]</a>
                                        <a href="#" class="variable-tag" data-variable="[%company%]">[%company%]</a>
                                        <a href="#" class="variable-tag" data-variable="[%phone%]">[%phone%]</a>
                                        <a href="#" class="variable-tag" data-variable="[%date%]">[%date%]</a>
                                        <a href="#" class="variable-tag" data-variable="[%time%]">[%time%]</a>
                                        <a href="#" class="variable-tag" data-variable="[%first_name%]">[%first_name%]</a>
                                        <a href="#" class="variable-tag" data-variable="[%last_name%]">[%last_name%]</a>
                                    </div>
                                </div>

                                <!-- Editor Tabs -->
                                <div class="form-group required">
                                    <label>Email Content</label>
                                    <ul class="nav nav-tabs" id="editorTabs" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="visual-tab" data-toggle="tab" href="#visual" role="tab">
                                                <i class="fas fa-eye mr-1"></i>Visual Editor
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="html-tab" data-toggle="tab" href="#html" role="tab">
                                                <i class="fas fa-code mr-1"></i>HTML Code
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="preview-tab" data-toggle="tab" href="#preview" role="tab">
                                                <i class="fas fa-desktop mr-1"></i>Preview
                                            </a>
                                        </li>
                                    </ul>
                                    <div class="tab-content">
                                        <!-- Visual Editor -->
                                        <div class="tab-pane fade show active" id="visual" role="tabpanel">
                                            <textarea id="body" 
                                                    name="body" 
                                                    class="form-control @error('body') is-invalid @enderror"
                                                    style="display:none;">{{ old('body', $template->body) }}</textarea>
                                            @error('body')
                                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <!-- HTML Code -->
                                        <div class="tab-pane fade" id="html" role="tabpanel">
                                            <textarea id="html-editor" class="form-control" rows="15"></textarea>
                                        </div>
                                        <!-- Preview -->
                                        <div class="tab-pane fade" id="preview" role="tabpanel">
                                            <div class="template-preview" id="template-preview">
                                                <p class="text-muted text-center">
                                                    <i class="fas fa-eye fa-2x mb-3"></i><br>
                                                    Template preview will appear here
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column - Settings & Actions -->
                    <div class="col-lg-4">
                        <!-- Template Settings -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-cog mr-2"></i>
                                    Template Settings
                                </h3>
                            </div>
                            <div class="card-body">
                                <!-- Active Status -->
                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" 
                                            class="custom-control-input" 
                                            id="is_active" 
                                            name="is_active" 
                                            value="1" 
                                            {{ old('is_active', $template->is_active) ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="is_active">
                                            Active Template
                                        </label>
                                    </div>
                                    <small class="form-text text-muted">
                                        Inactive templates won't appear in the template selection list.
                                    </small>
                                </div>

                                <!-- Template Statistics -->
                                <div class="template-stats">
                                    <h6 class="mb-3">
                                        <i class="fas fa-chart-line mr-2"></i>
                                        Template Statistics
                                    </h6>
                                    <div class="stat-item">
                                        <span class="stat-label">Created:</span>
                                        <span class="stat-value">{{ $template->created_at->format('M j, Y') }}</span>
                                    </div>
                                    <div class="stat-item">
                                        <span class="stat-label">Last Updated:</span>
                                        <span class="stat-value">{{ $template->updated_at->format('M j, Y') }}</span>
                                    </div>
                                    @if($template->created_by && isset($template->createdBy))
                                    <div class="stat-item">
                                        <span class="stat-label">Created by:</span>
                                        <span class="stat-value">{{ $template->createdBy->name ?? 'Unknown' }}</span>
                                    </div>
                                    @endif
                                    @if($template->updated_by && $template->updated_by !== $template->created_by && isset($template->updatedBy))
                                    <div class="stat-item">
                                        <span class="stat-label">Last updated by:</span>
                                        <span class="stat-value">{{ $template->updatedBy->name ?? 'Unknown' }}</span>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-save mr-2"></i>
                                    Actions
                                </h3>
                            </div>
                            <div class="card-body">
                                <div class="btn-group d-flex" role="group">
                                    <button type="submit" class="btn btn-primary" id="updateTemplate">
                                        <i class="fas fa-save mr-1"></i>
                                        Update Template
                                    </button>
                                    <button type="button" class="btn btn-info" id="saveAndTest">
                                        <i class="fas fa-paper-plane mr-1"></i>
                                        Test
                                    </button>
                                </div>
                                
                                <hr>
                                
                                <div class="btn-group d-flex" role="group">
                                    <button type="button" class="btn btn-outline-secondary" id="saveDraft">
                                        <i class="fas fa-file-alt mr-1"></i>
                                        Save as Draft
                                    </button>
                                    <button type="reset" class="btn btn-outline-warning" id="resetForm">
                                        <i class="fas fa-undo mr-1"></i>
                                        Reset Changes
                                    </button>
                                </div>
                                
                                <hr>
                                
                                <div class="btn-group d-flex" role="group">
                                    <button type="button" class="btn btn-outline-danger" id="deleteTemplate">
                                        <i class="fas fa-trash mr-1"></i>
                                        Delete Template
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Help -->
                        <div class="card card-info collapsed-card">
                            <div class="card-header">
                                <h3 class="card-title">
                                    <i class="fas fa-question-circle mr-2"></i>
                                    Quick Help
                                </h3>
                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body" style="display: none;">
                                <div class="help-section">
                                    <h6><i class="fas fa-lightbulb mr-1"></i>Tips:</h6>
                                    <ul class="list-unstyled">
                                        <li><i class="fas fa-check text-success mr-2"></i>Use descriptive template names</li>
                                        <li><i class="fas fa-check text-success mr-2"></i>Include variables for personalization</li>
                                        <li><i class="fas fa-check text-success mr-2"></i>Test your template before using</li>
                                        <li><i class="fas fa-check text-success mr-2"></i>Keep mobile devices in mind</li>
                                    </ul>
                                </div>
                                
                                <div class="help-section mt-3">
                                    <h6><i class="fas fa-keyboard mr-1"></i>Shortcuts:</h6>
                                    <small class="text-muted">
                                        <strong>Ctrl+S:</strong> Update template<br>
                                        <strong>Ctrl+Shift+P:</strong> Preview<br>
                                        <strong>Ctrl+Shift+H:</strong> HTML view
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- Test Email Modal -->
    <div class="modal fade" id="testEmailModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Send Test Email
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>
                <form id="testEmailForm">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="test_email">Test Email Address</label>
                            <input type="email" 
                                class="form-control" 
                                id="test_email" 
                                name="test_email" 
                                placeholder="Enter email address to send test"
                                required>
                        </div>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-2"></i>
                            The test email will be sent with sample data for variables.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane mr-1"></i>
                            Send Test
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')

  <!-- Select2 -->
  <script src="{{ asset('AdminLTE-3.2.0/plugins/select2/js/select2.full.min.js') }}"></script>
  <!-- Bootstrap Switch -->
  <script src="{{ asset('AdminLTE-3.2.0/plugins/bootstrap-switch/js/bootstrap-switch.min.js') }}"></script>
  <!-- CodeMirror -->
  <script src="{{ asset('AdminLTE-3.2.0/plugins/codemirror/codemirror.js') }}"></script>
  <script src="{{ asset('AdminLTE-3.2.0/plugins/codemirror/mode/htmlmixed/htmlmixed.js') }}"></script>
  <script src="{{ asset('AdminLTE-3.2.0/plugins/codemirror/mode/xml/xml.js') }}"></script>
  <script src="{{ asset('AdminLTE-3.2.0/plugins/codemirror/mode/javascript/javascript.js') }}"></script>
  <script src="{{ asset('AdminLTE-3.2.0/plugins/codemirror/mode/css/css.js') }}"></script>

  <script>
    $(document).ready(function() {
        // EmailUtils helper object
        const EmailUtils = {
            showSuccess: function(message) {
                if (typeof toastr !== 'undefined') {
                    toastr.success(message, 'Success', {
                        progressBar: true,
                        timeOut: 5000
                    });
                } else {
                    alert('Success: ' + message);
                }
            },
            
            showError: function(message) {
                if (typeof toastr !== 'undefined') {
                    toastr.error(message, 'Error', {
                        progressBar: true,
                        timeOut: 8000
                    });
                } else {
                    alert('Error: ' + message);
                }
            },
            
            showWarning: function(message) {
                if (typeof toastr !== 'undefined') {
                    toastr.warning(message, 'Warning', {
                        progressBar: true,
                        timeOut: 6000
                    });
                } else {
                    alert('Warning: ' + message);
                }
            },
            
            isValidEmail: function(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            }
        };

        // Store original values for reset functionality
        const originalValues = {
            name: $('#name').val(),
            subject: $('#subject').val(),
            body: $('#body').val(),
            is_active: $('#is_active').is(':checked')
        };

        // Initialize Summernote
        $('#body').summernote({
            height: 300,
            minHeight: 200,
            maxHeight: 600,
            focus: false,
            placeholder: 'Write your email template content here...',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ],
            callbacks: {
                onChange: function(contents, $editable) {
                    updatePreview();
                    updateHtmlEditor(contents);
                    // Clear validation error when user starts typing
                    if (contents && contents.trim() !== '<p><br></p>') {
                        $('.summernote-container').removeClass('border-danger');
                        $('#body').siblings('.invalid-feedback').remove();
                    }
                }
            }
        });

        // Initialize CodeMirror for HTML editor
        var htmlEditor = CodeMirror.fromTextArea(document.getElementById('html-editor'), {
            mode: 'htmlmixed',
            theme: 'monokai',
            lineNumbers: true,
            lineWrapping: true,
            autoCloseTags: true,
            matchBrackets: true,
            indentUnit: 2,
            tabSize: 2
        });

        // Character counters
        function updateCharCounter(inputId, counterId, maxLength) {
            const input = $(`#${inputId}`);
            const counter = $(`#${counterId}`);
            const length = input.val().length;
            counter.text(length);
            
            // Remove previous classes
            counter.removeClass('text-warning text-danger');
            
            if (length > maxLength * 0.9) {
                counter.addClass('text-warning');
            }
            
            if (length >= maxLength) {
                counter.addClass('text-danger').removeClass('text-warning');
            }
        }

        $('#name').on('input', function() {
            updateCharCounter('name', 'name-count', 255);
            // Clear validation error
            $(this).removeClass('is-invalid');
            $(this).siblings('.invalid-feedback').remove();
        });

        $('#subject').on('input', function() {
            updateCharCounter('subject', 'subject-count', 255);
            // Clear validation error
            $(this).removeClass('is-invalid');
            $(this).siblings('.invalid-feedback').remove();
        });

        // Initialize counters
        updateCharCounter('name', 'name-count', 255);
        updateCharCounter('subject', 'subject-count', 255);

        // Variable insertion
        $('.variable-tag').on('click', function(e) {
            e.preventDefault();
            const variable = $(this).data('variable');
            
            // Get active tab
            const activeTab = $('.nav-tabs .nav-link.active').attr('href');
            
            if (activeTab === '#visual') {
                $('#body').summernote('insertText', variable);
            } else if (activeTab === '#html') {
                const cursor = htmlEditor.getCursor();
                htmlEditor.replaceRange(variable, cursor);
                htmlEditor.focus();
            }
            
            // Show success feedback
            $(this).addClass('bg-success').removeClass('btn-primary');
            setTimeout(() => {
                $(this).removeClass('bg-success').addClass('btn-primary');
            }, 300);
        });

        // Tab switching
        $('#editorTabs a').on('click', function (e) {
            e.preventDefault();
            $(this).tab('show');
            
            const target = $(this).attr('href');
            
            if (target === '#html') {
                // Update HTML editor with Summernote content
                const summernoteContent = $('#body').summernote('code');
                htmlEditor.setValue(summernoteContent);
                setTimeout(() => htmlEditor.refresh(), 100);
            } else if (target === '#visual') {
                // Update Summernote with HTML editor content
                const htmlContent = htmlEditor.getValue();
                $('#body').summernote('code', htmlContent);
            } else if (target === '#preview') {
                updatePreview();
            }
        });

        // Update preview function
        function updatePreview() {
            let content = $('#body').summernote('code');
            const subject = $('#subject').val();
            
            // Replace variables with sample data for preview
            const sampleData = {
                '[%name%]': 'John Doe',
                '[%email%]': 'john.doe@example.com',
                '[%company%]': 'Example Corp',
                '[%phone%]': '+1 (555) 123-4567',
                '[%date%]': new Date().toLocaleDateString(),
                '[%time%]': new Date().toLocaleTimeString(),
                '[%first_name%]': 'John',
                '[%last_name%]': 'Doe'
            };
            
            Object.keys(sampleData).forEach(key => {
                const regex = new RegExp(key.replace(/[\[\]%]/g, '\\$&'), 'g');
                content = content.replace(regex, `<span class="text-primary font-weight-bold">${sampleData[key]}</span>`);
            });
            
            let previewHtml = '';
            if (subject) {
                let processedSubject = subject;
                Object.keys(sampleData).forEach(key => {
                    const regex = new RegExp(key.replace(/[\[\]%]/g, '\\$&'), 'g');
                    processedSubject = processedSubject.replace(regex, `<span class="text-primary font-weight-bold">${sampleData[key]}</span>`);
                });
                previewHtml += `<div class="alert alert-info mb-3">
                    <strong>Subject:</strong> ${processedSubject}
                </div>`;
            }
            
            previewHtml += content || '<p class="text-muted text-center"><i class="fas fa-eye fa-2x mb-3"></i><br>Start typing to see preview</p>';
            
            $('#template-preview').html(previewHtml);
        }

        // Update HTML editor function
        function updateHtmlEditor(content) {
            if ($('#html-tab').hasClass('active')) {
                htmlEditor.setValue(content);
            }
        }

        // Clear all validation errors
        function clearValidationErrors() {
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();
            $('.summernote-container').removeClass('border-danger');
        }

        // Display validation errors
        function displayValidationErrors(errors) {
            clearValidationErrors();
            
            Object.keys(errors).forEach(fieldName => {
                const fieldElement = $(`[name="${fieldName}"]`);
                const errorMessage = Array.isArray(errors[fieldName]) ? errors[fieldName][0] : errors[fieldName];
                
                if (fieldName === 'body') {
                    // Special handling for Summernote
                    $('.summernote-container').addClass('border-danger');
                    $('.summernote-container').after(`<div class="invalid-feedback d-block">${errorMessage}</div>`);
                } else {
                    fieldElement.addClass('is-invalid');
                    fieldElement.after(`<div class="invalid-feedback">${errorMessage}</div>`);
                }
            });
        }

        // Form validation
        function validateForm() {
            let isValid = true;
            const errors = {};
            
            // Clear previous errors
            clearValidationErrors();
            
            // Validate name
            const name = $('#name').val().trim();
            if (!name) {
                errors.name = ['Template name is required.'];
                isValid = false;
            } else if (name.length > 255) {
                errors.name = ['Template name cannot exceed 255 characters.'];
                isValid = false;
            }
            
            // Validate subject
            const subject = $('#subject').val().trim();
            if (!subject) {
                errors.subject = ['Email subject is required.'];
                isValid = false;
            } else if (subject.length > 255) {
                errors.subject = ['Email subject cannot exceed 255 characters.'];
                isValid = false;
            }
            
            // Validate body content
            const bodyContent = $('#body').summernote('code');
            const cleanBody = bodyContent ? bodyContent.replace(/<[^>]*>/g, '').trim() : '';
            
            if (!bodyContent || bodyContent.trim() === '<p><br></p>' || bodyContent.trim() === '' || !cleanBody) {
                errors.body = ['Email content is required and cannot be empty.'];
                isValid = false;
            } else if (cleanBody.length < 10) {
                errors.body = ['Email content must be at least 10 characters long.'];
                isValid = false;
            }
            
            // Display errors if any
            if (!isValid) {
                displayValidationErrors(errors);
            }
            
            return isValid;
        }

        // Form submission
        $('#templateForm').on('submit', function(e) {
            e.preventDefault();
            
            // Sync content from active editor
            const activeTab = $('.nav-tabs .nav-link.active').attr('href');
            if (activeTab === '#html') {
                $('#body').summernote('code', htmlEditor.getValue());
            }
            
            // Validate form
            if (!validateForm()) {
                EmailUtils.showError('Please fix the validation errors before submitting.');
                return;
            }
            
            // Show loading state
            const submitBtn = $('#updateTemplate');
            const originalText = submitBtn.html();
            submitBtn.html('<i class="fas fa-spinner fa-spin mr-1"></i>Updating...').prop('disabled', true);
            
            // Disable other buttons
            $('#saveAndTest, #saveDraft, #deleteTemplate').prop('disabled', true);
            
            // Submit form
            $.ajax({
                url: $(this).attr('action'),
                method: 'PUT',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        EmailUtils.showSuccess(response.message || 'Template updated successfully!');
                        
                        // Update original values for future reset
                        originalValues.name = $('#name').val();
                        originalValues.subject = $('#subject').val();
                        originalValues.body = $('#body').summernote('code');
                        originalValues.is_active = $('#is_active').is(':checked');
                        
                        // Mark form as clean
                        formChanged = false;
                    } else {
                        EmailUtils.showError(response.message || 'Failed to update template. Please try again.');
                    }
                },
                error: function(xhr) {
                    console.error('Error updating template:', xhr);
                    
                    if (xhr.status === 422) {
                        // Validation errors
                        const response = xhr.responseJSON;
                        if (response.errors) {
                            displayValidationErrors(response.errors);
                            EmailUtils.showError(response.message || 'Please fix the validation errors.');
                        } else {
                            EmailUtils.showError('Validation failed. Please check your input.');
                        }
                    } else if (xhr.status === 404) {
                        EmailUtils.showError('Template not found or you do not have permission to edit it.');
                        setTimeout(() => {
                            window.location.href = '{{ route("dashboard.email-templates.index") }}';
                        }, 2000);
                    } else if (xhr.status === 401) {
                        EmailUtils.showError('You are not authorized. Please log in and try again.');
                        setTimeout(() => {
                            window.location.href = '/login';
                        }, 2000);
                    } else if (xhr.status === 500) {
                        const response = xhr.responseJSON;
                        EmailUtils.showError(response?.message || 'Server error occurred. Please try again.');
                    } else {
                        const response = xhr.responseJSON;
                        EmailUtils.showError(response?.message || 'An unexpected error occurred. Please try again.');
                    }
                },
                complete: function() {
                    // Restore button states
                    submitBtn.html(originalText).prop('disabled', false);
                    $('#saveAndTest, #saveDraft, #deleteTemplate').prop('disabled', false);
                }
            });
        });

        // Save and test
        $('#saveAndTest').on('click', function() {
            // Validate form first
            const activeTab = $('.nav-tabs .nav-link.active').attr('href');
            if (activeTab === '#html') {
                $('#body').summernote('code', htmlEditor.getValue());
            }
            
            if (!validateForm()) {
                EmailUtils.showError('Please fix the validation errors before testing.');
                return;
            }
            
            // Show test modal with current form data
            $('#testEmailModal').modal('show');
        });

        // Test email form
        $('#testEmailForm').on('submit', function(e) {
            e.preventDefault();
            
            const testEmail = $('#test_email').val().trim();
            if (!EmailUtils.isValidEmail(testEmail)) {
                EmailUtils.showError('Please enter a valid email address.');
                $('#test_email').addClass('is-invalid');
                return;
            }
            
            // Clear any previous errors
            $('#test_email').removeClass('is-invalid');
            
            const submitBtn = $(this).find('button[type="submit"]');
            const originalText = submitBtn.html();
            submitBtn.html('<i class="fas fa-spinner fa-spin mr-1"></i>Sending...').prop('disabled', true);
            
            // Prepare data for test
            const formData = {
                test_email: testEmail,
                subject: $('#subject').val(),
                body: $('#body').summernote('code'),
                _token: $('meta[name="csrf-token"]').attr('content')
            };
            
            // Use dedicated test email route
            const testUrl = '{{ route("dashboard.email-templates.api.send-test") }}';
            
            $.ajax({
                url: testUrl,
                method: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        EmailUtils.showSuccess(response.message || 'Test email sent successfully!');
                        $('#testEmailModal').modal('hide');
                        $('#test_email').val(''); // Clear the email field
                    } else {
                        EmailUtils.showError(response.message || 'Failed to send test email.');
                    }
                },
                error: function(xhr) {
                    console.error('Error sending test email:', xhr);
                    const response = xhr.responseJSON;
                    
                    if (xhr.status === 422) {
                        if (response.errors && response.errors.test_email) {
                            $('#test_email').addClass('is-invalid');
                            EmailUtils.showError(response.errors.test_email[0]);
                        } else {
                            EmailUtils.showError(response.message || 'Invalid email address.');
                        }
                    } else {
                        EmailUtils.showError(response?.message || 'Failed to send test email. Please check your email configuration.');
                    }
                },
                complete: function() {
                    submitBtn.html(originalText).prop('disabled', false);
                }
            });
            
        });

        // Clear test email validation on input
        $('#test_email').on('input', function() {
            $(this).removeClass('is-invalid');
        });

        // Save as draft
        $('#saveDraft').on('click', function() {
            $('#is_active').prop('checked', false);
            $('#templateForm').submit();
        });

        // Reset form with SweetAlert
        $('#resetForm').on('click', function(e) {
            e.preventDefault();
            
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Reset Changes?',
                    text: 'Are you sure you want to reset all changes to their original values? This action cannot be undone.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#f39c12',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, reset it!',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true,
                    focusCancel: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        resetFormToOriginal();
                        
                        Swal.fire({
                            title: 'Reset!',
                            text: 'All changes have been reset to original values.',
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end'
                        });
                    }
                });
            } else {
                if (confirm('Are you sure you want to reset all changes?')) {
                    resetFormToOriginal();
                    EmailUtils.showSuccess('Form reset successfully!');
                }
            }
        });

        function resetFormToOriginal() {
            // Reset all fields to original values
            $('#name').val(originalValues.name);
            $('#subject').val(originalValues.subject);
            $('#body').summernote('code', originalValues.body);
            $('#is_active').prop('checked', originalValues.is_active);
            
            // Clear validation errors
            clearValidationErrors();
            
            // Update counters
            updateCharCounter('name', 'name-count', 255);
            updateCharCounter('subject', 'subject-count', 255);
            
            // Update preview
            updatePreview();
            
            // Reset form changed flag
            formChanged = false;
        }

        // Delete template with SweetAlert
        $('#deleteTemplate').on('click', function() {
            const templateName = $('#name').val() || 'this template';
            
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Delete Template?',
                    html: `Are you sure you want to delete the template <strong>"${templateName}"</strong>?<br><br>
                          <span class="text-danger">This action cannot be undone!</span>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel',
                    reverseButtons: true,
                    focusCancel: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        deleteTemplate();
                    }
                });
            } else {
                if (confirm(`Are you sure you want to delete "${templateName}"? This action cannot be undone.`)) {
                    deleteTemplate();
                }
            }
        });

        function deleteTemplate() {
            const deleteBtn = $('#deleteTemplate');
            const originalText = deleteBtn.html();
            deleteBtn.html('<i class="fas fa-spinner fa-spin mr-1"></i>Deleting...').prop('disabled', true);
            
            // Get delete URL from form action by replacing 'update' with 'destroy'
            const deleteUrl = $('#templateForm').attr('action').replace(/\/\d+$/, '') + '/' + $('#templateForm').attr('action').split('/').pop();
            
            $.ajax({
                url: deleteUrl.replace('update', 'destroy'),
                method: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                title: 'Deleted!',
                                text: response.message || 'Template has been deleted successfully.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = window.location.origin + '/dashboard/email-templates';
                            });
                        } else {
                            EmailUtils.showSuccess(response.message || 'Template deleted successfully!');
                            setTimeout(() => {
                                window.location.href = window.location.origin + '/dashboard/email-templates';
                            }, 1500);
                        }
                    } else {
                        EmailUtils.showError(response.message || 'Failed to delete template.');
                    }
                },
                error: function(xhr) {
                    console.error('Error deleting template:', xhr);
                    const response = xhr.responseJSON;
                    EmailUtils.showError(response?.message || 'Failed to delete template. Please try again.');
                },
                complete: function() {
                    deleteBtn.html(originalText).prop('disabled', false);
                }
            });
        }

        // Keyboard shortcuts
        $(document).on('keydown', function(e) {
            if (e.ctrlKey) {
                switch(e.key) {
                    case 's':
                        e.preventDefault();
                        $('#templateForm').submit();
                        break;
                    case 'P':
                        if (e.shiftKey) {
                            e.preventDefault();
                            $('#preview-tab').tab('show');
                        }
                        break;
                    case 'H':
                        if (e.shiftKey) {
                            e.preventDefault();
                            $('#html-tab').tab('show');
                        }
                        break;
                }
            }
        });

        // Auto-save draft functionality (optional)
        let autoSaveTimeout;
        function scheduleAutoSave() {
            clearTimeout(autoSaveTimeout);
            autoSaveTimeout = setTimeout(function() {
                // Only auto-save if there's substantial content and changes
                const name = $('#name').val().trim();
                const subject = $('#subject').val().trim();
                const body = $('#body').summernote('code');
                
                if (formChanged && name && subject && body && body !== '<p><br></p>') {
                    console.log('Auto-saving draft...');
                    // You can implement auto-save functionality here if needed
                }
            }, 30000); // Auto-save every 30 seconds
        }

        // Trigger auto-save on content changes
        $('#name, #subject').on('input', scheduleAutoSave);
        $('#body').on('summernote.change', scheduleAutoSave);

        // Initialize preview
        updatePreview();

        // Show helpful tooltips
        $('[data-toggle="tooltip"]').tooltip();

        // Warn user about unsaved changes
        let formChanged = false;
        $('#templateForm input, #templateForm textarea').on('change input', function() {
            formChanged = true;
        });

        $('#body').on('summernote.change', function() {
            formChanged = true;
        });

        $(window).on('beforeunload', function(e) {
            if (formChanged) {
                const message = 'You have unsaved changes. Are you sure you want to leave?';
                e.returnValue = message;
                return message;
            }
        });

        // Reset form changed flag on successful submission
        $('#templateForm').on('submit', function() {
            if (validateForm()) {
                formChanged = false;
            }
        });
    });
  </script>

@endpush
