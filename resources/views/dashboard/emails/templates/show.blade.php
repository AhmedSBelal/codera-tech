{{-- resources/views/dashboard/emails/templates/show.blade.php --}}
@extends('layouts.app')

@section('page-title', 'View Email Template')

@push('css')
    <!-- Select2 -->
    <link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('AdminLTE-3.2.0/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css') }}">
    <style>
        /* Enhanced Dark Mode Variables */
        :root {
            /* Light mode colors */
            --template-preview-bg: #f8f9fa;
            --template-preview-border: #dee2e6;
            --variable-tag-bg: #007bff;
            --variable-tag-hover: #0056b3;
            --variable-info-bg: #f8f9fa;
            --variable-info-border: #007bff;
            --tab-nav-bg: #f8f9fa;
            --tab-content-bg: #ffffff;
            --tab-content-border: #dee2e6;
            --help-text-color: #6c757d;
            --info-box-bg: #f8f9fa;
            --modal-overlay: rgba(0, 0, 0, 0.5);
            --code-bg: #f8f9fa;
            --code-border: #e9ecef;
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
            --tab-nav-bg: #2d3748;
            --tab-content-bg: #1a202c;
            --tab-content-border: #4a5568;
            --help-text-color: #a0aec0;
            --info-box-bg: #2d3748;
            --modal-overlay: rgba(0, 0, 0, 0.8);
            --code-bg: #2d3748;
            --code-border: #4a5568;
        }

        /* Base Styles */
        .template-preview {
            border: 2px solid var(--template-preview-border);
            border-radius: 12px;
            padding: 24px;
            background: var(--template-preview-bg);
            max-height: 600px;
            overflow-y: auto;
            transition: all 0.3s ease;
            position: relative;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .template-preview:hover {
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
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
            margin: 3px;
            display: inline-block;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .variable-tag:hover {
            background: var(--variable-tag-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
        }

        .template-variables {
            background: var(--variable-info-bg);
            border: 2px solid var(--variable-info-border);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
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

        .tab-content {
            border: 2px solid var(--tab-content-border);
            border-top: none;
            padding: 24px;
            background: var(--tab-content-bg);
            border-radius: 0 0 12px 12px;
            min-height: 400px;
        }

        .nav-tabs {
            background: var(--tab-nav-bg);
            border-radius: 12px 12px 0 0;
            padding: 8px 8px 0 8px;
            border-bottom: 2px solid var(--tab-content-border);
        }

        .nav-tabs .nav-link {
            border: none;
            border-radius: 8px 8px 0 0;
            color: var(--muted-foreground);
            font-weight: 500;
            padding: 12px 20px;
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
            border-bottom: 3px solid var(--primary);
        }

        /* Enhanced Card Styling */
        .card {
            border-radius: 12px;
            transition: all 0.3s ease;
            border: 2px solid var(--border);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            border-radius: 12px 12px 0 0;
            padding: 20px 24px;
            border-bottom: 2px solid var(--border);
            background: linear-gradient(135deg, var(--card) 0%, var(--muted) 100%);
        }

        .card-body {
            padding: 24px;
        }

        /* Enhanced Button Styling */
        .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 12px 24px;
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

        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            color: var(--primary-foreground);
        }

        /* Enhanced Info Box */
        .info-box {
            border-radius: 12px;
            border: 2px solid var(--border);
            background: var(--info-box-bg) !important;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .info-box:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .info-box-icon {
            background: var(--primary) !important;
            border-radius: 10px 0 0 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Enhanced Alert Styling */
        .alert {
            border-radius: 12px;
            border: 2px solid;
            padding: 20px 24px;
        }

        .alert-info {
            background-color: rgba(59, 130, 246, 0.1) !important;
            border-color: var(--info) !important;
            color: var(--info) !important;
        }

        .alert-success {
            background-color: rgba(34, 197, 94, 0.1) !important;
            border-color: var(--success) !important;
            color: var(--success) !important;
        }

        .alert-warning {
            background-color: rgba(245, 158, 11, 0.1) !important;
            border-color: var(--warning) !important;
            color: var(--warning) !important;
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

        /* Code Display */
        .code-display {
            background: var(--code-bg);
            border: 2px solid var(--code-border);
            border-radius: 8px;
            padding: 16px;
            font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
            font-size: 14px;
            line-height: 1.5;
            overflow-x: auto;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        .dark-mode .code-display {
            background: var(--code-bg);
            color: var(--foreground);
        }

        /* Template Statistics */
        .template-stats {
            background: var(--info-box-bg);
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 20px;
        }

        .stat-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding: 8px 0;
            border-bottom: 1px solid var(--border);
        }

        .stat-item:last-child {
            margin-bottom: 0;
            border-bottom: none;
        }

        .stat-label {
            font-weight: 600;
            color: var(--muted-foreground);
        }

        .stat-value {
            color: var(--primary);
            font-weight: 700;
        }

        /* Status Badge */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-active {
            background: rgba(34, 197, 94, 0.2);
            color: var(--success);
            border: 1px solid var(--success);
        }

        .status-inactive {
            background: rgba(156, 163, 175, 0.2);
            color: var(--muted-foreground);
            border: 1px solid var(--muted-foreground);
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
                padding: 16px;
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
            
            .stat-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .stat-value {
                margin-top: 4px;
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

        /* Copy to clipboard button */
        .copy-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            padding: 4px 8px;
            font-size: 12px;
            opacity: 0.7;
            transition: opacity 0.2s ease;
        }

        .copy-btn:hover {
            opacity: 1;
        }

        /* Template details */
        .template-detail-item {
            margin-bottom: 16px;
        }

        .template-detail-label {
            font-weight: 600;
            color: var(--muted-foreground);
            margin-bottom: 4px;
        }

        .template-detail-value {
            color: var(--foreground);
            font-size: 16px;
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
                                <i class="fas fa-eye mr-2"></i>
                                View Email Template: {{ $template->name }}
                                <span class="status-badge {{ $template->is_active ? 'status-active' : 'status-inactive' }} ml-2">
                                    {{ $template->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </h3>
                            <div class="card-tools">
                                <a href="{{ route('dashboard.email-templates.index') }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-arrow-left mr-1"></i>
                                    Back to Templates
                                </a>
                                <a href="{{ route('dashboard.email-templates.edit', $template->id) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-edit mr-1"></i>
                                    Edit Template
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Left Column - Template Details -->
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
                            <div class="template-detail-item">
                                <div class="template-detail-label">Template Name</div>
                                <div class="template-detail-value">{{ $template->name }}</div>
                            </div>

                            <!-- Subject Line -->
                            <div class="template-detail-item">
                                <div class="template-detail-label">Email Subject</div>
                                <div class="template-detail-value">{{ $template->subject }}</div>
                            </div>

                            <!-- Template Variables Info -->
                            <div class="template-variables">
                                <h6><i class="fas fa-info-circle mr-2"></i>Variables Used in This Template</h6>
                                <p class="mb-2">The following variables are detected in your template content:</p>
                                <div class="variables-list">
                                    @php
                                        $detectedVariables = [];
                                        $allVariables = ['[%name%]', '[%email%]', '[%company%]', '[%phone%]', '[%date%]', '[%time%]', '[%first_name%]', '[%last_name%]'];
                                        $content = $template->subject . ' ' . $template->body;
                                        
                                        foreach ($allVariables as $variable) {
                                            if (strpos($content, $variable) !== false) {
                                                $detectedVariables[] = $variable;
                                            }
                                        }
                                    @endphp
                                    @if(count($detectedVariables) > 0)
                                        @foreach($detectedVariables as $variable)
                                            <span class="variable-tag">{{ $variable }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-muted">No variables detected in this template.</span>
                                    @endif
                                </div>
                            </div>

                            <!-- Template Content Tabs -->
                            <div class="template-detail-item">
                                <div class="template-detail-label">Email Content</div>
                                <ul class="nav nav-tabs" id="contentTabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="preview-tab" data-toggle="tab" href="#preview" role="tab">
                                            <i class="fas fa-eye mr-1"></i>Preview
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="html-tab" data-toggle="tab" href="#html" role="tab">
                                            <i class="fas fa-code mr-1"></i>HTML Source
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="variables-tab" data-toggle="tab" href="#variables" role="tab">
                                            <i class="fas fa-magic mr-1"></i>With Sample Data
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <!-- Preview Tab -->
                                    <div class="tab-pane fade show active" id="preview" role="tabpanel">
                                        <div class="template-preview">
                                            <div class="alert alert-info mb-3">
                                                <strong>Subject:</strong> {{ $template->subject }}
                                            </div>
                                            {!! $template->body !!}
                                        </div>
                                    </div>
                                    
                                    <!-- HTML Source Tab -->
                                    <div class="tab-pane fade" id="html" role="tabpanel">
                                        <div class="position-relative">
                                            <button type="button" class="btn btn-sm btn-outline-secondary copy-btn" onclick="copyToClipboard('html-content')">
                                                <i class="fas fa-copy mr-1"></i>Copy
                                            </button>
                                            <div class="code-display" id="html-content">{{ $template->body }}</div>
                                        </div>
                                    </div>
                                    
                                    <!-- With Sample Data Tab -->
                                    <div class="tab-pane fade" id="variables" role="tabpanel">
                                        <div class="template-preview">
                                            <div class="alert alert-info mb-3">
                                                <strong>Subject:</strong> 
                                                @php
                                                    $sampleSubject = $template->subject;
                                                    $sampleData = [
                                                        '[%name%]' => 'John Doe',
                                                        '[%email%]' => 'john.doe@example.com',
                                                        '[%company%]' => 'Codera Tech',
                                                        '[%phone%]' => '+1 (555) 123-4567',
                                                        '[%date%]' => date('Y-m-d'),
                                                        '[%time%]' => date('H:i:s'),
                                                        '[%first_name%]' => 'John',
                                                        '[%last_name%]' => 'Doe'
                                                    ];
                                                    foreach ($sampleData as $var => $value) {
                                                        $sampleSubject = str_replace($var, '<span class="text-primary font-weight-bold">' . $value . '</span>', $sampleSubject);
                                                    }
                                                @endphp
                                                {!! $sampleSubject !!}
                                            </div>
                                            @php
                                                $sampleBody = $template->body;
                                                foreach ($sampleData as $var => $value) {
                                                    $sampleBody = str_replace($var, '<span class="text-primary font-weight-bold">' . $value . '</span>', $sampleBody);
                                                }
                                            @endphp
                                            {!! $sampleBody !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Statistics & Actions -->
                <div class="col-lg-4">
                    <!-- Template Statistics -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-chart-line mr-2"></i>
                                Template Information
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="template-stats">
                                <div class="stat-item">
                                    <span class="stat-label">Status:</span>
                                    <span class="stat-value">
                                        <span class="status-badge {{ $template->is_active ? 'status-active' : 'status-inactive' }}">
                                            {{ $template->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-label">Created:</span>
                                    <span class="stat-value">{{ $template->created_at->format('M j, Y \a\t g:i A') }}</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-label">Last Updated:</span>
                                    <span class="stat-value">{{ $template->updated_at->format('M j, Y \a\t g:i A') }}</span>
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
                                <div class="stat-item">
                                    <span class="stat-label">Template ID:</span>
                                    <span class="stat-value">#{{ $template->id }}</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-label">Variables Used:</span>
                                    <span class="stat-value">{{ count($detectedVariables) }}</span>
                                </div>
                                <div class="stat-item">
                                    <span class="stat-label">Content Length:</span>
                                    <span class="stat-value">{{ strlen(strip_tags($template->body)) }} characters</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="fas fa-cogs mr-2"></i>
                                Actions
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="btn-group d-flex mb-3" role="group">
                                <a href="{{ route('dashboard.email-templates.edit', $template->id) }}" class="btn btn-primary">
                                    <i class="fas fa-edit mr-1"></i>
                                    Edit Template
                                </a>
                                <button type="button" class="btn btn-info" id="sendTestEmail">
                                    <i class="fas fa-paper-plane mr-1"></i>
                                    Send Test
                                </button>
                            </div>
                            
                            <div class="btn-group d-flex mb-3" role="group">
                                <button type="button" class="btn btn-outline-secondary" onclick="copyToClipboard('template-content-full')">
                                    <i class="fas fa-copy mr-1"></i>
                                    Copy Content
                                </button>
                                <button type="button" class="btn btn-outline-secondary" onclick="printTemplate()">
                                    <i class="fas fa-print mr-1"></i>
                                    Print
                                </button>
                            </div>
                            
                            @if($template->is_active)
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle mr-2"></i>
                                This template is currently <strong>active</strong> and available for use.
                            </div>
                            @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                This template is currently <strong>inactive</strong> and won't appear in selection lists.
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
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
                            The test email will be sent using this template with sample data for variables.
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

    <!-- Hidden content for copying -->
    <div id="template-content-full" style="display: none;">
        Subject: {{ $template->subject }}
        
        Content:
        {{ strip_tags($template->body) }}
    </div>
@endsection

@push('js')
    <!-- Select2 -->
    <script src="{{ asset('AdminLTE-3.2.0/plugins/select2/js/select2.full.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            // Initialize Select2
            $('.select2').select2({
                theme: 'bootstrap4',
                width: '100%'
            });

            // Show test email modal
            $('#sendTestEmail').on('click', function() {
                $('#testEmailModal').modal('show');
            });

            // Handle test email form submission
            $('#testEmailForm').on('submit', function(e) {
                e.preventDefault();
                let button = $(this).find('button[type="submit"]');
                button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i>Sending...');

                $.ajax({
                    url: '{{ route("dashboard.email-templates.api.send-test", $template->id) }}',
                    method: 'POST',
                    data: {
                        test_email: $('#test_email').val(),
                        template_id: {{ $template->id }},
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        button.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i>Send Test');
                        $('#testEmailModal').modal('hide');
                        toastr.success('Test email sent successfully!');
                    },
                    error: function(xhr) {
                        button.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i>Send Test');
                        toastr.error('Failed to send test email: ' + (xhr.responseJSON?.message || 'An error occurred'));
                    }
                });
            });

            // Copy to clipboard function
            window.copyToClipboard = function(elementId) {
                let text = document.getElementById(elementId).innerText;
                navigator.clipboard.writeText(text).then(function() {
                    toastr.success('Content copied to clipboard!');
                }, function(err) {
                    toastr.error('Failed to copy content: ' + err);
                });
            };

            // Print template function
            window.printTemplate = function() {
                let printContent = document.getElementById('preview').innerHTML;
                let originalContent = document.body.innerHTML;
                document.body.innerHTML = printContent;
                window.print();
                document.body.innerHTML = originalContent;
                window.location.reload(); // Reload to restore event listeners
            };

            // Initialize tooltips
            $('[data-toggle="tooltip"]').tooltip();

            // Handle dark mode toggle (if applicable)
            if (localStorage.getItem('theme') === 'dark') {
                $('body').addClass('dark-mode');
            }

            // Responsive tab handling
            $(window).on('resize', function() {
                if ($(window).width() < 768) {
                    $('.nav-tabs').addClass('flex-column');
                } else {
                    $('.nav-tabs').removeClass('flex-column');
                }
            }).trigger('resize');
        });
    </script>
@endpush