{{-- resources/views/dashboard/emails/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.emails.index.page_title'))
@section('page-pretitle', __('dashboard.emails.index.page_pretitle'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.emails.create') }}" class="btn btn-primary">
    <!-- SVG icon -->
    {{ __('dashboard.emails.index.send_new_email') }}
  </a>
@endsection

@push('css')
    <style>
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
    }
    .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }
    .email-subject {
        font-weight: 500;
        color: var(--tblr-body-color);
    }
    .email-preview {
        color: var(--tblr-secondary);
        font-size: 0.875rem;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .priority-icon {
        width: 16px;
        height: 16px;
    }
    </style>
@endpush

@section('content')
    <div class="row g-3 mb-4">
    <!-- Stats Cards -->
    <div class="col-sm-6 col-lg-3">
        <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center">
            <div class="subheader">{{ __('dashboard.emails.index.total_sent') }}</div>
            </div>
            <div class="h1 mb-0">{{ $emails->total() }}</div>
        </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center">
            <div class="subheader">{{ __('dashboard.emails.index.delivered') }}</div>
            </div>
            <div class="h1 mb-0 text-success">
            {{ $emails->where('status', 'sent')->count() }}
            </div>
        </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center">
            <div class="subheader">{{ __('dashboard.emails.index.scheduled') }}</div>
            </div>
            <div class="h1 mb-0 text-info">
            {{ $emails->where('status', 'scheduled')->count() }}
            </div>
        </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center">
            <div class="subheader">{{ __('dashboard.emails.index.failed') }}</div>
            </div>
            <div class="h1 mb-0 text-danger">
            {{ $emails->where('status', 'failed')->count() }}
            </div>
        </div>
        </div>
    </div>
    </div>

    <div class="row">
    <div class="col-12">
        <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.emails.index.email_history') }}</h3>
            <div class="card-actions">
            <a href="#" class="btn btn-sm btn-outline-secondary" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5.5 5h13a1 1 0 0 1 .5 1.5l-5 5.5l0 7l-4 -3l0 -4l-5 -5.5a1 1 0 0 1 .5 -1.5"/>
                </svg>
                {{ __('dashboard.emails.index.filters') }}
            </a>
            </div>
        </div>

        <!-- Filters -->
        <div class="collapse {{ request()->hasAny(['status', 'date_from', 'date_to', 'search']) ? 'show' : '' }}" id="filterCollapse">
            <div class="card-body border-bottom">
            <form action="{{ route('dashboard.emails.index') }}" method="GET">
                <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">{{ __('dashboard.emails.index.status') }}</label>
                    <select name="status" class="form-select">
                    <option value="">{{ __('dashboard.emails.index.all_statuses') }}</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>{{ __('dashboard.emails.index.pending') }}</option>
                    <option value="sent" {{ request('status') === 'sent' ? 'selected' : '' }}>{{ __('dashboard.emails.index.sent') }}</option>
                    <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>{{ __('dashboard.emails.index.scheduled') }}</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>{{ __('dashboard.emails.index.failed') }}</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>{{ __('dashboard.emails.index.draft') }}</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>{{ __('dashboard.emails.index.cancelled') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('dashboard.emails.index.from_date') }}</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('dashboard.emails.index.to_date') }}</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('dashboard.emails.index.search') }}</label>
                    <input type="text" name="search" class="form-control" placeholder="{{ __('dashboard.emails.index.search_placeholder') }}" value="{{ request('search') }}">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <circle cx="10" cy="10" r="7"/>
                        <line x1="21" y1="21" x2="15" y2="15"/>
                    </svg>
                    {{ __('dashboard.emails.index.apply_filters') }}
                    </button>
                    @if(request()->hasAny(['status', 'date_from', 'date_to', 'search']))
                    <a href="{{ route('dashboard.emails.index') }}" class="btn btn-link">
                        {{ __('dashboard.emails.index.clear_filters') }}
                    </a>
                    @endif
                </div>
                </div>
            </form>
            </div>
        </div>

        <!-- Email List -->
        @if($emails->isEmpty())
            <div class="empty">
            <div class="empty-img">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="96" height="96" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <rect x="3" y="5" width="18" height="14" rx="2"/>
                <polyline points="3 7 12 13 21 7"/>
                </svg>
            </div>
            <p class="empty-title">{{ __('dashboard.emails.index.no_emails_found') }}</p>
            <p class="empty-subtitle text-muted">
                {{ __('dashboard.emails.index.empty_subtitle') }}
            </p>
            <div class="empty-action">
                <a href="{{ route('dashboard.emails.create') }}" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                {{ __('Send New Email') }}
                </a>
            </div>
            </div>
        @else
            <div class="table-responsive">
            <table class="table card-table table-vcenter text-nowrap datatable">
                <thead>
                <tr>
                    <th>{{ __('dashboard.emails.index.subject') }}</th>
                    <th>{{ __('dashboard.emails.index.recipients') }}</th>
                    <th>{{ __('dashboard.emails.index.status') }}</th>
                    <th>{{ __('dashboard.emails.index.priority') }}</th>
                    <th>{{ __('dashboard.emails.index.date') }}</th>
                    <th class="w-1"></th>
                </tr>
                </thead>
                <tbody>
                @foreach($emails as $email)
                    <tr>
                    <td>
                        <div class="email-subject">
                        @if($email->priority === 'high')
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline text-danger priority-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <line x1="12" y1="5" x2="12" y2="19"/>
                            <line x1="18" y1="11" x2="12" y2="5"/>
                            <line x1="6" y1="11" x2="12" y2="5"/>
                            </svg>
                        @endif
                        {{ $email->subject }}
                        </div>
                        <div class="email-preview">
                        {{ Str::limit(strip_tags($email->body), 60) }}
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-blue-lt">
                        {{ $email->recipient_count }} {{ __('dashboard.emails.index.recipient_count') }}
                        </span>
                    </td>
                    <td>
                        @php
                        $statusConfig = [
                            'sent' => ['color' => 'success', 'label' => __('Sent')],
                            'pending' => ['color' => 'warning', 'label' => __('Pending')],
                            'scheduled' => ['color' => 'info', 'label' => __('Scheduled')],
                            'failed' => ['color' => 'danger', 'label' => __('Failed')],
                            'draft' => ['color' => 'secondary', 'label' => __('Draft')],
                            'cancelled' => ['color' => 'dark', 'label' => __('Cancelled')],
                        ];
                        $status = $statusConfig[$email->status] ?? ['color' => 'secondary', 'label' => $email->status];
                        @endphp
                        <span class="badge bg-{{ $status['color'] }}-lt">
                        <span class="status-dot bg-{{ $status['color'] }}"></span>
                        {{ $status['label'] }}
                        </span>
                    </td>
                    <td>
                        @if($email->priority === 'high')
                        <span class="badge bg-red-lt">{{ __('dashboard.emails.index.high') }}</span>
                        @elseif($email->priority === 'low')
                        <span class="badge bg-gray-lt">{{ __('dashboard.emails.index.low') }}</span>
                        @else
                        <span class="badge bg-azure-lt">{{ __('dashboard.emails.index.normal') }}</span>
                        @endif
                    </td>
                    <td>
                        <div>
                        {{ $email->created_at->format('M d, Y') }}
                        </div>
                        <div class="text-muted small">
                        {{ $email->created_at->format('h:i A') }}
                        </div>
                        @if($email->scheduled_at && $email->status === 'scheduled')
                        <div class="text-info small">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-inline" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <circle cx="12" cy="12" r="9"/>
                            <polyline points="12 7 12 12 15 15"/>
                            </svg>
                            {{ $email->scheduled_at->format('M d, h:i A') }}
                        </div>
                        @endif
                    </td>
                    <td>
                        <div class="btn-list flex-nowrap">
                        <a href="{{ route('dashboard.emails.show', $email->id) }}" class="btn btn-sm btn-ghost-primary" title="{{ __('dashboard.emails.index.view_details') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <circle cx="12" cy="12" r="2"/>
                            <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7"/>
                            </svg>
                        </a>

                        @if($email->status === 'draft')
                            <a href="{{ route('dashboard.emails.edit', $email->id) }}" class="btn btn-sm btn-ghost-warning" title="{{ __('dashboard.emails.index.edit_draft') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                                <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                                <path d="M16 5l3 3"/>
                            </svg>
                            </a>
                        @endif

                        @if($email->status === 'sent')
                            <a href="{{ route('dashboard.emails.create', ['duplicate' => $email->id]) }}" class="btn btn-sm btn-ghost-info" title="{{ __('dashboard.emails.index.duplicate') }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <rect x="8" y="8" width="12" height="12" rx="2"/>
                                <path d="M16 8v-2a2 2 0 0 0 -2 -2h-8a2 2 0 0 0 -2 2v8a2 2 0 0 0 2 2h2"/>
                            </svg>
                            </a>
                        @endif

                        <div class="dropdown">
                            <button class="btn btn-sm btn-ghost-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <circle cx="12" cy="12" r="1"/>
                                <circle cx="12" cy="19" r="1"/>
                                <circle cx="12" cy="5" r="1"/>
                            </svg>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                            @if($email->status === 'failed')
                                <button class="dropdown-item text-warning" onclick="resendEmail({{ $email->id }})">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4"/>
                                    <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4"/>
                                </svg>
                                {{ __('dashboard.emails.index.resend_email') }}
                                </button>
                            @endif
                            @if($email->status === 'scheduled')
                                <button class="dropdown-item text-danger" onclick="cancelScheduled({{ $email->id }})">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <line x1="18" y1="6" x2="6" y2="18"/>
                                    <line x1="6" y1="6" x2="18" y2="18"/>
                                </svg>
                                {{ __('dashboard.emails.index.cancel_scheduled') }}
                                </button>
                            @endif
                            @if(in_array($email->status, ['draft', 'failed', 'cancelled']))
                                <div class="dropdown-divider"></div>
                                <button class="dropdown-item text-danger" onclick="deleteEmail({{ $email->id }})">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <line x1="4" y1="7" x2="20" y2="7"/>
                                    <line x1="10" y1="11" x2="10" y2="17"/>
                                    <line x1="14" y1="11" x2="14" y2="17"/>
                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                </svg>
                                {{ __('dashboard.emails.index.delete') }}
                                </button>
                            @endif
                            </div>
                        </div>
                        </div>
                    </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            </div>

            <!-- Pagination -->
            @if($emails->hasPages())
            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-muted">
                {{ __('dashboard.emails.index.showing') }} 
                <span>{{ $emails->firstItem() }}</span> 
                {{ __('dashboard.emails.index.to') }} 
                <span>{{ $emails->lastItem() }}</span> 
                {{ __('dashboard.emails.index.of') }} 
                <span>{{ $emails->total() }}</span> 
                {{ __('dashboard.emails.index.entries') }}
                </p>
                <ul class="pagination m-0 ms-auto">
                {{ $emails->links('pagination::bootstrap-4') }}
                </ul>
            </div>
            @endif
        @endif
        </div>
    </div>
    </div>
@endsection


@push('js')
    <script>
        function resendEmail(emailId) {
            Swal.fire({
                title: '{{ __("dashboard.emails.index.confirm_resend") }}',
                text: '{{ __("dashboard.emails.index.resend_confirmation_text") }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __("dashboard.emails.index.resend_email") }}',
                cancelButtonText: '{{ __("dashboard.emails.index.cancel") }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/dashboard/emails/${emailId}/resend`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: '{{ __("dashboard.emails.index.resend_success") }}',
                                icon: 'success',
                                confirmButtonText: '{{ __("dashboard.emails.index.ok") }}'
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: '{{ __("dashboard.emails.index.failed_resend") }}',
                                text: data.message || '{{ __("dashboard.emails.index.failed_resend") }}',
                                icon: 'error',
                                confirmButtonText: '{{ __("dashboard.emails.index.ok") }}'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            title: '{{ __("dashboard.emails.index.error_occurred") }}',
                            icon: 'error',
                            confirmButtonText: '{{ __("dashboard.emails.index.ok") }}'
                        });
                    });
                }
            });
        }

        function cancelScheduled(emailId) {
            Swal.fire({
                title: '{{ __("dashboard.emails.index.confirm_cancel") }}',
                text: '{{ __("dashboard.emails.index.cancel_confirmation_text") }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __("dashboard.emails.index.cancel_scheduled") }}',
                cancelButtonText: '{{ __("dashboard.emails.index.cancel") }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/dashboard/emails/${emailId}/cancel`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: '{{ __("dashboard.emails.index.cancel_success") }}',
                                icon: 'success',
                                confirmButtonText: '{{ __("dashboard.emails.index.ok") }}'
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: '{{ __("dashboard.emails.index.failed_cancel") }}',
                                text: data.message || '{{ __("dashboard.emails.index.failed_cancel") }}',
                                icon: 'error',
                                confirmButtonText: '{{ __("dashboard.emails.index.ok") }}'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            title: '{{ __("dashboard.emails.index.error_occurred") }}',
                            icon: 'error',
                            confirmButtonText: '{{ __("dashboard.emails.index.ok") }}'
                        });
                    });
                }
            });
        }

        function deleteEmail(emailId) {
            Swal.fire({
                title: '{{ __("dashboard.emails.index.confirm_delete") }}',
                text: '{{ __("dashboard.emails.index.delete_confirmation_text") }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: '{{ __("dashboard.emails.index.delete") }}',
                cancelButtonText: '{{ __("dashboard.emails.index.cancel") }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/dashboard/emails/${emailId}`, {
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: '{{ __("dashboard.emails.index.delete_success") }}',
                                icon: 'success',
                                confirmButtonText: '{{ __("dashboard.emails.index.ok") }}'
                            }).then(() => {
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: '{{ __("dashboard.emails.index.failed_delete") }}',
                                text: data.message || '{{ __("dashboard.emails.index.failed_delete") }}',
                                icon: 'error',
                                confirmButtonText: '{{ __("dashboard.emails.index.ok") }}'
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            title: '{{ __("dashboard.emails.index.error_occurred") }}',
                            icon: 'error',
                            confirmButtonText: '{{ __("dashboard.emails.index.ok") }}'
                        });
                    });
                }
            });
        }
    </script>
@endpush