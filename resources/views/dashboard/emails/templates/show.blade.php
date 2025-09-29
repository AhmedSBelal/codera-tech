{{-- resources/views/dashboard/emails/templates/show.blade.php --}}
@extends('layouts.app')

@section('page-title', $template->name)
@section('page-pretitle', __('dashboard.emails.templates.show.email_templates'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <div class="btn-list">
    <button type="button" class="btn btn-outline-primary" id="sendTestBtn">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M10 14l11 -11" />
        <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
      </svg>
      {{ __('dashboard.emails.templates.show.send_test_email') }}
    </button>
    <button type="button" class="btn btn-outline-secondary" id="duplicateBtn">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <rect x="8" y="8" width="12" height="12" rx="2" />
        <path d="M16 8v-2a2 2 0 0 0 -2 -2h-8a2 2 0 0 0 -2 2v8a2 2 0 0 0 2 2h2" />
      </svg>
      {{ __('dashboard.emails.templates.show.duplicate') }}
    </button>
    <a href="{{ route('dashboard.email-templates.edit', $template->id) }}" class="btn btn-primary">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
        <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
        <path d="M16 5l3 3" />
      </svg>
      {{ __('dashboard.emails.templates.show.edit_template') }}
    </a>
    <a href="{{ route('dashboard.email-templates.index') }}" class="btn btn-outline-secondary">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M5 12l14 0" />
        <path d="M5 12l6 6" />
        <path d="M5 12l6 -6" />
      </svg>
      {{ __('dashboard.emails.templates.show.back_to_templates') }}
    </a>
  </div>
@endsection

@push('css')
    <style>
        .template-content {
            background: #fff;
            border: 1px solid #e6e7e9;
            border-radius: 4px;
            padding: 20px;
            min-height: 200px;
        }

        .metadata-card .list-group-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px;
        }

        .metadata-card .list-group-item strong {
            color: #1e293b;
        }

        .metadata-card .list-group-item .text-muted {
            font-size: 0.875rem;
        }

        .status-badge-large {
            padding: 8px 16px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .card-hover {
            transition: box-shadow 0.2s;
        }

        .card-hover:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .preview-mode-toggle {
            display: inline-flex;
            border-radius: 4px;
            overflow: hidden;
            border: 1px solid #e6e7e9;
        }

        .preview-mode-toggle button {
            padding: 6px 12px;
            border: none;
            background: #fff;
            cursor: pointer;
            transition: all 0.2s;
        }

        .preview-mode-toggle button.active {
            background: #206bc4;
            color: #fff;
        }

        .preview-mode-toggle button:not(.active):hover {
            background: #f1f5f9;
        }

        .code-view {
            display: none;
            background: #1e293b;
            color: #e2e8f0;
            padding: 20px;
            border-radius: 4px;
            font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
            font-size: 0.875rem;
            line-height: 1.6;
            overflow-x: auto;
            max-height: 500px;
        }

        .code-view.active {
            display: block;
        }

        .visual-view {
            display: block;
        }

        .visual-view.hidden {
            display: none;
        }

        .copy-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            opacity: 0.7;
            transition: opacity 0.2s;
        }

        .copy-btn:hover {
            opacity: 1;
        }

        .variable-tag {
            display: inline-block;
            padding: 2px 8px;
            background: #e0f2fe;
            color: #0369a1;
            border-radius: 4px;
            font-family: monospace;
            font-size: 0.85rem;
            margin: 2px;
        }

        .metadata-icon {
            width: 20px;
            height: 20px;
            margin-right: 8px;
            color: #64748b;
        }

        .action-card {
            border: 2px dashed #e6e7e9;
            transition: all 0.2s;
        }

        .action-card:hover {
            border-color: #206bc4;
            background-color: #f8fafc;
        }
    </style>
@endpush

@section('content')
    <div class="row">
    <!-- Main Content Column -->
    <div class="col-lg-8">
        <!-- Template Details Card -->
        <div class="card card-hover mb-3">
        <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.templates.show.template_details') }}</h3>
            <div class="card-actions">
            @if($template->is_active)
                <span class="badge bg-success status-badge-large">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10" />
                </svg>
                {{ __('dashboard.emails.templates.show.active') }}
                </span>
            @else
                <span class="badge bg-secondary status-badge-large">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M18 6l-12 12" />
                    <path d="M6 6l12 12" />
                </svg>
                {{ __('dashboard.emails.templates.show.inactive') }}
                </span>
            @endif
            </div>
        </div>
        <div class="card-body">
            <!-- Template Name -->
            <div class="mb-4">
            <label class="form-label text-muted">{{ __('dashboard.emails.templates.show.template_name') }}</label>
            <h2 class="mb-0">{{ $template->name }}</h2>
            </div>

            <!-- Email Subject -->
            <div class="mb-3">
            <label class="form-label text-muted">{{ __('dashboard.emails.templates.show.email_subject') }}</label>
            <div class="d-flex align-items-center">
                <h4 class="mb-0">{{ $template->subject }}</h4>
                <button type="button" class="btn btn-sm btn-ghost-secondary ms-2" onclick="copyToClipboard('{{ addslashes($template->subject) }}', '{{ __('dashboard.emails.templates.show.copy_subject') }}')" title="{{ __('dashboard.emails.templates.show.copy_subject') }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <rect x="8" y="8" width="12" height="12" rx="2" />
                    <path d="M16 8v-2a2 2 0 0 0 -2 -2h-8a2 2 0 0 0 -2 2v8a2 2 0 0 0 2 2h2" />
                </svg>
                </button>
            </div>
            </div>
        </div>
        </div>

        <!-- Email Content Card -->
        <div class="card card-hover mb-3">
        <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.templates.show.email_content') }}</h3>
            <div class="card-actions">
            <div class="preview-mode-toggle">
                <button type="button" id="visualViewBtn" class="active">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                    <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                </svg>
                {{ __('dashboard.emails.templates.show.visual') }}
                </button>
                <button type="button" id="codeViewBtn">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M7 8l-4 4l4 4" />
                    <path d="M17 8l4 4l-4 4" />
                    <path d="M14 4l-4 16" />
                </svg>
                {{ __('dashboard.emails.templates.show.code') }}
                </button>
            </div>
            </div>
        </div>
        <div class="card-body position-relative">
            <!-- Visual View -->
            <div id="visualView" class="visual-view">
            <div class="template-content">
                {!! $template->body !!}
            </div>
            </div>

            <!-- Code View -->
            <div id="codeView" class="code-view">
            <button type="button" class="btn btn-sm btn-secondary copy-btn" onclick="copyCode()">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <rect x="8" y="8" width="12" height="12" rx="2" />
                <path d="M16 8v-2a2 2 0 0 0 -2 -2h-8a2 2 0 0 0 -2 2v8a2 2 0 0 0 2 2h2" />
                </svg>
                {{ __('dashboard.emails.templates.show.copy') }}
            </button>
            <pre id="codeContent"><code>{{ $template->body }}</code></pre>
            </div>
        </div>
        </div>

        <!-- Variables Used Card -->
        @php
        $usedVariables = [];
        $allVariables = ['[%name%]', '[%email%]', '[%first_name%]', '[%last_name%]', '[%company%]', '[%phone%]', '[%date%]', '[%time%]'];
        $content = $template->subject . ' ' . $template->body;
        foreach ($allVariables as $variable) {
            if (str_contains($content, $variable)) {
            $usedVariables[] = $variable;
            }
        }
        @endphp

        @if(count($usedVariables) > 0)
        <div class="card card-hover mb-3">
        <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.templates.show.variables_used') }}</h3>
            <div class="card-actions">
            <span class="badge bg-azure">{{ count($usedVariables) }}</span>
            </div>
        </div>
        <div class="card-body">
            <p class="text-muted mb-3">{{ __('dashboard.emails.templates.show.variables_used_description') }}</p>
            <div class="d-flex flex-wrap gap-2">
            @foreach($usedVariables as $variable)
                <span class="variable-tag">{{ $variable }}</span>
            @endforeach
            </div>
        </div>
        </div>
        @endif

        <!-- Quick Actions Card -->
        <div class="card action-card">
        <div class="card-body">
            <div class="row g-3">
            <div class="col-md-4">
                <button type="button" class="btn btn-outline-primary w-100" id="sendTestBtnBottom">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10 14l11 -11" />
                    <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                </svg>
                {{ __('dashboard.emails.templates.show.send_test') }}
                </button>
            </div>
            <div class="col-md-4">
                <button type="button" class="btn btn-outline-secondary w-100" id="duplicateBtnBottom">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <rect x="8" y="8" width="12" height="12" rx="2" />
                    <path d="M16 8v-2a2 2 0 0 0 -2 -2h-8a2 2 0 0 0 -2 2v8a2 2 0 0 0 2 2h2" />
                </svg>
                {{ __('dashboard.emails.templates.show.duplicate') }}
                </button>
            </div>
            <div class="col-md-4">
                <button type="button" class="btn btn-outline-danger w-100" id="deleteBtn">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M4 7l16 0" />
                    <path d="M10 11l0 6" />
                    <path d="M14 11l0 6" />
                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                </svg>
                {{ __('dashboard.emails.templates.show.delete') }}
                </button>
            </div>
            </div>
        </div>
        </div>
    </div>

    <!-- Sidebar Column -->
    <div class="col-lg-4">
        <!-- Template Metadata Card -->
        <div class="card metadata-card mb-3">
        <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.templates.show.template_information') }}</h3>
        </div>
        <div class="list-group list-group-flush">
            <!-- Created By -->
            <div class="list-group-item">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" class="icon metadata-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                </svg>
                <span class="text-muted">{{ __('dashboard.emails.templates.show.created_by') }}</span>
            </div>
            <strong>{{ $template->createdBy->name ?? __('dashboard.emails.templates.show.unknown') }}</strong>
            </div>

            <!-- Created At -->
            <div class="list-group-item">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" class="icon metadata-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z" />
                <path d="M16 3v4" />
                <path d="M8 3v4" />
                <path d="M4 11h16" />
                </svg>
                <span class="text-muted">{{ __('dashboard.emails.templates.show.created') }}</span>
            </div>
            <strong title="{{ $template->created_at }}">{{ $template->created_at->format('Y-m-d H:i') }}</strong>
            </div>

            <!-- Updated At -->
            @if($template->updated_at && $template->updated_at != $template->created_at)
            <div class="list-group-item">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" class="icon metadata-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
                <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
                </svg>
                <span class="text-muted">{{ __('dashboard.emails.templates.show.last_updated') }}</span>
            </div>
            <div class="text-end">
                <strong title="{{ $template->updated_at }}">{{ $template->updated_at->diffForHumans() }}</strong>
                @if($template->updatedBy)
                <br><small class="text-muted">{{ __('dashboard.emails.templates.show.by') }} {{ $template->updatedBy->name }}</small>
                @endif
            </div>
            </div>
            @endif

            <!-- Template ID -->
            <div class="list-group-item">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" class="icon metadata-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                <path d="M15 9h-6v6h6z" />
                </svg>
                <span class="text-muted">{{ __('dashboard.emails.templates.show.template_id') }}</span>
            </div>
            <code>#{{ $template->id }}</code>
            </div>
        </div>
        </div>

        <!-- Available Variables Reference -->
        <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.templates.show.available_variables') }}</h3>
        </div>
        <div class="card-body">
            <p class="text-muted small mb-3">
            {{ __('dashboard.emails.templates.show.variables_description') }}
            </p>
            
            <div class="mb-3">
            <h4 class="subheader">{{ __('dashboard.emails.templates.show.user_information') }}</h4>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-primary">[%name%]</span>
                <span class="badge bg-primary">[%first_name%]</span>
                <span class="badge bg-primary">[%last_name%]</span>
                <span class="badge bg-primary">[%email%]</span>
                <span class="badge bg-primary">[%phone%]</span>
            </div>
            </div>

            <div class="mb-3">
            <h4 class="subheader">{{ __('dashboard.emails.templates.show.company') }}</h4>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-info">[%company%]</span>
            </div>
            </div>

            <div class="mb-0">
            <h4 class="subheader">{{ __('dashboard.emails.templates.show.date_time') }}</h4>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-success">[%date%]</span>
                <span class="badge bg-success">[%time%]</span>
            </div>
            </div>
        </div>
        </div>
    </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // View Toggle
        const visualViewBtn = document.getElementById('visualViewBtn');
        const codeViewBtn = document.getElementById('codeViewBtn');
        const visualView = document.getElementById('visualView');
        const codeView = document.getElementById('codeView');

        visualViewBtn.addEventListener('click', function() {
            visualViewBtn.classList.add('active');
            codeViewBtn.classList.remove('active');
            visualView.classList.remove('hidden');
            codeView.classList.remove('active');
        });

        codeViewBtn.addEventListener('click', function() {
            codeViewBtn.classList.add('active');
            visualViewBtn.classList.remove('active');
            visualView.classList.add('hidden');
            codeView.classList.add('active');
        });

        // Send Test Email Function
        function sendTestEmail() {
            Swal.fire({
            title: '{{ __('dashboard.emails.templates.show.send_test_email') }}',
            html: `
                <div class="mb-3 text-start">
                <label class="form-label">{{ __('dashboard.emails.templates.show.test_email_address') }}</label>
                <input type="email" id="testEmail" class="form-control" placeholder="{{ __('dashboard.emails.templates.show.enter_email_address') }}" value="{{ auth()->user()->email }}">
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: '{{ __('dashboard.emails.templates.show.send') }}',
            cancelButtonText: '{{ __('dashboard.emails.templates.show.cancel') }}',
            preConfirm: () => {
                const email = document.getElementById('testEmail').value;
                if (!email) {
                Swal.showValidationMessage('{{ __('dashboard.emails.templates.show.please_enter_email') }}');
                return false;
                }
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                Swal.showValidationMessage('{{ __('dashboard.emails.templates.show.invalid_email') }}');
                return false;
                }
                return email;
            }
            }).then((result) => {
            if (result.isConfirmed) {
                const testEmail = result.value;

                Swal.fire({
                title: '{{ __('dashboard.emails.templates.show.sending') }}',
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
                    template_id: {{ $template->id }}
                })
                })
                .then(response => response.json())
                .then(data => {
                if (data.success) {
                    Swal.fire({
                    icon: 'success',
                    title: '{{ __('dashboard.emails.templates.show.success') }}',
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
                    title: '{{ __('dashboard.emails.templates.show.error') }}',
                    text: error.message || '{{ __('dashboard.emails.templates.show.failed_to_send_test_email') }}'
                });
                });
            }
            });
        }

        // Duplicate Template Function
        function duplicateTemplate() {
            Swal.fire({
            title: '{{ __('dashboard.emails.templates.show.duplicate_template') }}',
            text: '{{ __('dashboard.emails.templates.show.duplicate_description') }}',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '{{ __('dashboard.emails.templates.show.duplicate') }}',
            cancelButtonText: '{{ __('dashboard.emails.templates.show.cancel') }}'
            }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                title: '{{ __('dashboard.emails.templates.show.duplicating') }}',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
                });

                fetch('{{ route("dashboard.email-templates.api.duplicate", $template->id) }}', {
                method: 'POST',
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
                    title: '{{ __('dashboard.emails.templates.show.success') }}',
                    text: data.message,
                    showCancelButton: true,
                    confirmButtonText: '{{ __('dashboard.emails.templates.show.view_copy') }}',
                    cancelButtonText: '{{ __('dashboard.emails.templates.show.stay_here') }}'
                    }).then((result) => {
                    if (result.isConfirmed && data.redirect_url) {
                        window.location.href = data.redirect_url;
                    }
                    });
                } else {
                    throw new Error(data.message);
                }
                })
                .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __('dashboard.emails.templates.show.error') }}',
                    text: error.message || '{{ __('dashboard.emails.templates.show.failed_to_duplicate_template') }}'
                });
                });
            }
            });
        }

        // Delete Template Function
        function deleteTemplate() {
            Swal.fire({
            title: '{{ __('dashboard.emails.templates.show.delete_template') }}',
            text: '{{ __('dashboard.emails.templates.show.action_cannot_be_undone') }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '{{ __('dashboard.emails.templates.show.yes_delete') }}',
            cancelButtonText: '{{ __('dashboard.emails.templates.show.cancel') }}',
            confirmButtonColor: '#d63939',
            cancelButtonColor: '#6c757d'
            }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                title: '{{ __('dashboard.emails.templates.show.deleting') }}',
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
                    title: '{{ __('dashboard.emails.templates.show.deleted') }}',
                    text: data.message,
                    timer: 2000,
                    timerProgressBar: true
                    }).then(() => {
                    window.location.href = '{{ route("dashboard.email-templates.index") }}';
                    });
                } else {
                    throw new Error(data.message);
                }
                })
                .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __('dashboard.emails.templates.show.error') }}',
                    text: error.message || '{{ __('dashboard.emails.templates.show.failed_to_delete_template') }}'
                });
                });
            }
            });
        }

        // Copy to Clipboard Helper Function
        window.copyToClipboard = function(text, message) {
            navigator.clipboard.writeText(text).then(() => {
            Swal.fire({
                icon: 'success',
                title: message || '{{ __('dashboard.emails.templates.show.copied') }}',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
            }).catch(err => {
            console.error('Failed to copy:', err);
            Swal.fire({
                icon: 'error',
                title: '{{ __('dashboard.emails.templates.show.failed_to_copy') }}',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000
            });
            });
        };

        // Copy Code Function
        window.copyCode = function() {
            const codeContent = document.getElementById('codeContent');
            const textToCopy = codeContent.textContent;
            
            navigator.clipboard.writeText(textToCopy).then(() => {
            const copyBtn = document.querySelector('.copy-btn');
            const originalHtml = copyBtn.innerHTML;
            
            copyBtn.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-sm" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 12l5 5l10 -10" />
                </svg>
                {{ __('dashboard.emails.templates.show.copied') }}
            `;
            
            setTimeout(() => {
                copyBtn.innerHTML = originalHtml;
            }, 2000);
            }).catch(err => {
            console.error('Failed to copy code:', err);
            Swal.fire({
                icon: 'error',
                title: '{{ __('dashboard.emails.templates.show.failed_to_copy_code') }}',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000
            });
            });
        };

        // Event Listeners for all buttons
        document.getElementById('sendTestBtn').addEventListener('click', sendTestEmail);
        document.getElementById('sendTestBtnBottom').addEventListener('click', sendTestEmail);
        document.getElementById('duplicateBtn').addEventListener('click', duplicateTemplate);
        document.getElementById('duplicateBtnBottom').addEventListener('click', duplicateTemplate);
        document.getElementById('deleteBtn').addEventListener('click', deleteTemplate);
        });
    </script>
@endpush