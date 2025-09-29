{{-- resources/views/dashboard/emails/show.blade.php --}}
{{-- @extends('layouts.app')

@section('page-title', __('Email Details'))

@section('page-pretitle', __('Email Management'))
@section('page-title', $email->subject)

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.emails.index') }}" class="btn btn-outline-secondary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M9 11l-4 4l4 4m-4 -4h11a4 4 0 0 0 0 -8h-1" />
    </svg>
    {{ __('Back to List') }}
  </a>

  @if($email->status === 'draft')
    <a href="{{ route('dashboard.emails.edit', $email->id) }}" class="btn btn-primary">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
        <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
        <path d="M16 5l3 3" />
      </svg>
      {{ __('Edit Draft') }}
    </a>
  @endif

  @if($email->status === 'scheduled')
    <button type="button" class="btn btn-warning" onclick="cancelScheduledEmail({{ $email->id }})">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M18 6l-12 12" />
        <path d="M6 6l12 12" />
      </svg>
      {{ __('Cancel Schedule') }}
    </button>
  @endif

  @if($email->status === 'failed')
    <button type="button" class="btn btn-success" onclick="resendEmail({{ $email->id }})">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
        <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
      </svg>
      {{ __('Resend Email') }}
    </button>
  @endif

  @if(in_array($email->status, ['draft', 'failed', 'cancelled']))
    <button type="button" class="btn btn-danger" onclick="deleteEmail({{ $email->id }})">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M4 7l16 0" />
        <path d="M10 11l0 6" />
        <path d="M14 11l0 6" />
        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
      </svg>
      {{ __('Delete') }}
    </button>
  @endif

  <a href="{{ route('dashboard.emails.api.export', $email->id) }}" class="btn btn-outline-primary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M14 3v4a1 1 0 0 0 1 1h4" />
      <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
      <path d="M12 11v6" />
      <path d="M9 14l3 3l3 -3" />
    </svg>
    {{ __('Export Report') }}
  </a>
@endsection

@section('content')
  <div class="row row-cards">
    <!-- Email Overview Card -->
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ __('Email Overview') }}</h3>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-muted">{{ __('Status') }}</label>
                <div>
                  @php
                    $statusColors = [
                      'draft' => 'secondary',
                      'pending' => 'info',
                      'sending' => 'warning',
                      'sent' => 'success',
                      'failed' => 'danger',
                      'scheduled' => 'blue',
                      'cancelled' => 'dark'
                    ];
                    $statusColor = $statusColors[$email->status] ?? 'secondary';
                  @endphp
                  <span class="badge bg-{{ $statusColor }} badge-lg">{{ ucfirst($email->status) }}</span>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-muted">{{ __('Priority') }}</label>
                <div>
                  @php
                    $priorityIcons = [
                      'high' => '⬆️',
                      'normal' => '➡️',
                      'low' => '⬇️'
                    ];
                    $priorityColors = [
                      'high' => 'danger',
                      'normal' => 'info',
                      'low' => 'secondary'
                    ];
                  @endphp
                  <span class="badge bg-{{ $priorityColors[$email->priority] ?? 'info' }}">
                    {{ $priorityIcons[$email->priority] ?? '➡️' }} {{ ucfirst($email->priority ?? 'normal') }}
                  </span>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-muted">{{ __('Sender') }}</label>
                <div class="d-flex align-items-center">
                  <span class="avatar avatar-sm me-2">{{ substr($email->sender->name ?? 'U', 0, 2) }}</span>
                  <div>
                    <div>{{ $email->sender->name ?? __('Unknown') }}</div>
                    <div class="text-muted small">{{ $email->sender->email ?? '' }}</div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-muted">{{ __('Recipient Type') }}</label>
                <div>
                  <span class="badge bg-azure">
                    {{ ucfirst($email->recipient_type) }} ({{ $email->recipient_count }} {{ __('recipients') }})
                  </span>
                </div>
              </div>
            </div>

            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-muted">{{ __('Created At') }}</label>
                <div>{{ $email->created_at->format('M d, Y H:i') }}</div>
              </div>
            </div>

            @if($email->scheduled_at)
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">{{ __('Scheduled For') }}</label>
                  <div class="text-blue">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                      <path d="M16 3l0 4" />
                      <path d="M8 3l0 4" />
                      <path d="M4 11l16 0" />
                      <path d="M12 16l0 0" />
                    </svg>
                    {{ $email->scheduled_at->format('M d, Y H:i') }}
                  </div>
                </div>
              </div>
            @endif

            @if($email->sent_at)
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-muted">{{ __('Sent At') }}</label>
                  <div class="text-success">
                    {{ $email->sent_at->format('M d, Y H:i') }}
                  </div>
                </div>
              </div>
            @endif

            @if($email->error_message)
              <div class="col-12">
                <div class="alert alert-danger" role="alert">
                  <div class="d-flex">
                    <div>
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 9v4" />
                        <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z" />
                        <path d="M12 16h.01" />
                      </svg>
                    </div>
                    <div>
                      <h4 class="alert-title">{{ __('Error Message') }}</h4>
                      <div class="text-muted">{{ $email->error_message }}</div>
                    </div>
                  </div>
                </div>
              </div>
            @endif

            @if($email->send_copy_to_sender)
              <div class="col-12">
                <div class="alert alert-info" role="alert">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                    <path d="M3 7l9 6l9 -6" />
                  </svg>
                  {{ __('A copy of this email was sent to the sender') }}
                </div>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>

    <!-- Email Content Card -->
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ __('Email Content') }}</h3>
        </div>
        <div class="card-body">
          <div class="mb-4">
            <label class="form-label text-muted">{{ __('Subject') }}</label>
            <h3 class="mb-0">{{ $email->subject }}</h3>
          </div>

          <div class="mb-0">
            <label class="form-label text-muted">{{ __('Message Body') }}</label>
            <div class="card bg-light">
              <div class="card-body">
                <div class="email-body-content">
                  {!! $email->body !!}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Attachments Card -->
    @if($email->attachments && count($email->attachments) > 0)
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M15 7l-6.5 6.5a1.5 1.5 0 0 0 3 3l6.5 -6.5a3 3 0 0 0 -6 -6l-6.5 6.5a4.5 4.5 0 0 0 9 9l6.5 -6.5" />
              </svg>
              {{ __('Attachments') }} ({{ count($email->attachments) }})
            </h3>
          </div>
          <div class="list-group list-group-flush">
            @foreach($email->attachments as $index => $attachment)
              <div class="list-group-item">
                <div class="row align-items-center">
                  <div class="col-auto">
                    <span class="avatar avatar-sm" style="background-image: url({{ asset('tabler/dist/dist/img/file-icon.svg') }})"></span>
                  </div>
                  <div class="col text-truncate">
                    <div class="text-reset d-block">{{ $attachment['name'] ?? __('Attachment') . ' ' . ($index + 1) }}</div>
                    <div class="text-muted text-truncate mt-n1">
                      {{ strtoupper(pathinfo($attachment['name'] ?? '', PATHINFO_EXTENSION)) }}
                      @if(isset($attachment['mime']))
                        • {{ $attachment['mime'] }}
                      @endif
                    </div>
                  </div>
                  <div class="col-auto">
                    <a href="{{ route('dashboard.emails.api.download-attachment', [$email->id, $index]) }}" class="btn btn-sm btn-primary">
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                        <path d="M7 11l5 5l5 -5" />
                        <path d="M12 4l0 12" />
                      </svg>
                      {{ __('Download') }}
                    </a>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    @endif

    <!-- Recipients Card -->
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ __('Recipients') }} ({{ $email->recipients->count() }})</h3>
        </div>
        <div class="table-responsive">
          <table class="table table-vcenter card-table">
            <thead>
              <tr>
                <th>{{ __('Name') }}</th>
                <th>{{ __('Email') }}</th>
                <th>{{ __('Type') }}</th>
                <th>{{ __('Status') }}</th>
                <th class="w-1"></th>
              </tr>
            </thead>
            <tbody>
              @forelse($email->recipients as $recipient)
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <span class="avatar avatar-sm me-2">{{ substr($recipient->name, 0, 2) }}</span>
                      {{ $recipient->name }}
                    </div>
                  </td>
                  <td class="text-muted">{{ $recipient->email }}</td>
                  <td>
                    @if($recipient->user_id)
                      <span class="badge bg-blue">{{ __('System User') }}</span>
                    @else
                      <span class="badge bg-secondary">{{ __('Custom') }}</span>
                    @endif
                  </td>
                  <td>
                    @if(isset($recipient->status))
                      @php
                        $recipientStatusColors = [
                          'pending' => 'info',
                          'sent' => 'success',
                          'failed' => 'danger',
                          'bounced' => 'warning'
                        ];
                      @endphp
                      <span class="badge bg-{{ $recipientStatusColors[$recipient->status] ?? 'secondary' }}">
                        {{ ucfirst($recipient->status) }}
                      </span>
                    @else
                      <span class="text-muted">-</span>
                    @endif
                  </td>
                  <td>
                    @if($recipient->user_id)
                      <a href="{{ route('dashboard.users.show', $recipient->user_id) }}" class="btn btn-sm btn-ghost-primary">
                        {{ __('View User') }}
                      </a>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center text-muted">{{ __('No recipients found') }}</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('css')
  <style>
    .email-body-content {
      font-family: inherit;
      line-height: 1.6;
    }
    
    .email-body-content img {
      max-width: 100%;
      height: auto;
    }
    
    .email-body-content table {
      border-collapse: collapse;
      width: 100%;
    }
    
    .email-body-content table td,
    .email-body-content table th {
      border: 1px solid #ddd;
      padding: 8px;
    }
  </style>
@endpush

@push('js')
  <script>
    function cancelScheduledEmail(emailId) {
      Swal.fire({
        title: '{{ __("Are you sure?") }}',
        text: '{{ __("This will cancel the scheduled email.") }}',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d63939',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '{{ __("Yes, cancel it") }}',
        cancelButtonText: '{{ __("No, keep it") }}'
      }).then((result) => {
        if (result.isConfirmed) {
          fetch(`/dashboard/emails/api/${emailId}/cancel`, {
            method: 'DELETE',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
              'Content-Type': 'application/json',
              'Accept': 'application/json'
            }
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              Swal.fire({
                icon: 'success',
                title: '{{ __("Cancelled!") }}',
                text: data.message,
                showConfirmButton: false,
                timer: 2000
              }).then(() => {
                window.location.reload();
              });
            } else {
              Swal.fire('{{ __("Error!") }}', data.message, 'error');
            }
          })
          .catch(error => {
            console.error('Error:', error);
            Swal.fire('{{ __("Error!") }}', '{{ __("Failed to cancel email") }}', 'error');
          });
        }
      });
    }

    function resendEmail(emailId) {
      Swal.fire({
        title: '{{ __("Resend Email?") }}',
        text: '{{ __("This will queue the email for sending again.") }}',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#206bc4',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '{{ __("Yes, resend it") }}',
        cancelButtonText: '{{ __("Cancel") }}'
      }).then((result) => {
        if (result.isConfirmed) {
          fetch(`/dashboard/emails/api/${emailId}/resend`, {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
              'Content-Type': 'application/json',
              'Accept': 'application/json'
            }
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              Swal.fire({
                icon: 'success',
                title: '{{ __("Queued!") }}',
                text: data.message,
                showConfirmButton: false,
                timer: 2000
              }).then(() => {
                window.location.reload();
              });
            } else {
              Swal.fire('{{ __("Error!") }}', data.message, 'error');
            }
          })
          .catch(error => {
            console.error('Error:', error);
            Swal.fire('{{ __("Error!") }}', '{{ __("Failed to resend email") }}', 'error');
          });
        }
      });
    }

    function deleteEmail(emailId) {
      Swal.fire({
        title: '{{ __("Are you sure?") }}',
        text: '{{ __("You won't be able to revert this!") }}',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d63939',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '{{ __("Yes, delete it") }}',
        cancelButtonText: '{{ __("Cancel") }}'
      }).then((result) => {
        if (result.isConfirmed) {
          fetch(`/dashboard/emails/${emailId}`, {
            method: 'DELETE',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
              'Content-Type': 'application/json',
              'Accept': 'application/json'
            }
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              Swal.fire({
                icon: 'success',
                title: '{{ __("Deleted!") }}',
                text: data.message,
                showConfirmButton: false,
                timer: 2000
              }).then(() => {
                window.location.href = '{{ route("dashboard.emails.index") }}';
              });
            } else {
              Swal.fire('{{ __("Error!") }}', data.message, 'error');
            }
          })
          .catch(error => {
            console.error('Error:', error);
            Swal.fire('{{ __("Error!") }}', '{{ __("Failed to delete email") }}', 'error');
          });
        }
      });
    }
  </script>
@endpush --}}



@extends('layouts.app')

@section('page-title', __('dashboard.emails.show.email_details'))
@section('page-pretitle', __('dashboard.emails.show.email_management'))
@section('page-title', $email->subject)

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.emails.index') }}" class="btn btn-outline-secondary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M9 11l-4 4l4 4m-4 -4h11a4 4 0 0 0 0 -8h-1" />
    </svg>
    {{ __('dashboard.emails.show.back_to_list') }}
  </a>

  @if($email->status === 'draft')
    <a href="{{ route('dashboard.emails.edit', $email->id) }}" class="btn btn-primary">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
        <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
        <path d="M16 5l3 3" />
      </svg>
      {{ __('dashboard.emails.show.edit_draft') }}
    </a>
  @endif

  @if($email->status === 'scheduled')
    <button type="button" class="btn btn-warning" onclick="cancelScheduledEmail({{ $email->id }})">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M18 6l-12 12" />
        <path d="M6 6l12 12" />
      </svg>
      {{ __('dashboard.emails.show.cancel_schedule') }}
    </button>
  @endif

  @if($email->status === 'failed')
    <button type="button" class="btn btn-success" onclick="resendEmail({{ $email->id }})">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
        <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
      </svg>
      {{ __('dashboard.emails.show.resend_email') }}
    </button>
  @endif

  @if(in_array($email->status, ['draft', 'failed', 'cancelled']))
    <button type="button" class="btn btn-danger" onclick="deleteEmail({{ $email->id }})">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M4 7l16 0" />
        <path d="M10 11l0 6" />
        <path d="M14 11l0 6" />
        <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
        <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
      </svg>
      {{ __('dashboard.emails.show.delete') }}
    </button>
  @endif

  <a href="{{ route('dashboard.emails.api.export', $email->id) }}" class="btn btn-outline-primary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M14 3v4a1 1 0 0 0 1 1h4" />
      <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
      <path d="M12 11v6" />
      <path d="M9 14l3 3l3 -3" />
    </svg>
    {{ __('dashboard.emails.show.export_report') }}
  </a>
@endsection

@section('content')
<div class="row row-cards">
  {{-- Email Overview Card --}}
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.emails.show.email_overview') }}</h3>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label text-muted">{{ __('dashboard.emails.show.status') }}</label>
              <div>
                @php
                  $statusColors = [
                    'draft' => 'secondary',
                    'pending' => 'info',
                    'sending' => 'warning',
                    'sent' => 'success',
                    'failed' => 'danger',
                    'scheduled' => 'blue',
                    'cancelled' => 'dark'
                  ];
                  $statusColor = $statusColors[$email->status] ?? 'secondary';
                @endphp
                <span class="badge bg-{{ $statusColor }} badge-lg">{{ ucfirst($email->status) }}</span>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label text-muted">{{ __('dashboard.emails.show.priority') }}</label>
              <div>
                @php
                  $priorityIcons = [
                    'high' => '⬆️',
                    'normal' => '➡️',
                    'low' => '⬇️'
                  ];
                  $priorityColors = [
                    'high' => 'danger',
                    'normal' => 'info',
                    'low' => 'secondary'
                  ];
                @endphp
                <span class="badge bg-{{ $priorityColors[$email->priority] ?? 'info' }}">
                  {{ $priorityIcons[$email->priority] ?? '➡️' }} {{ ucfirst($email->priority ?? 'normal') }}
                </span>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label text-muted">{{ __('dashboard.emails.show.sender') }}</label>
              <div class="d-flex align-items-center">
                <span class="avatar avatar-sm me-2">{{ substr($email->sender->name ?? 'U', 0, 2) }}</span>
                <div>
                  <div>{{ $email->sender->name ?? __('dashboard.emails.show.unknown') }}</div>
                  <div class="text-muted small">{{ $email->sender->email ?? '' }}</div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label text-muted">{{ __('dashboard.emails.show.recipient_type') }}</label>
              <div>
                <span class="badge bg-azure">
                  {{ ucfirst($email->recipient_type) }} ({{ $email->recipient_count }} {{ __('dashboard.emails.show.recipients') }})
                </span>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="mb-3">
              <label class="form-label text-muted">{{ __('dashboard.emails.show.created_at') }}</label>
              <div>{{ $email->created_at->format('M d, Y H:i') }}</div>
            </div>
          </div>

          @if($email->scheduled_at)
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-muted">{{ __('dashboard.emails.show.scheduled_for') }}</label>
                <div class="text-blue">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                    <path d="M16 3l0 4" />
                    <path d="M8 3l0 4" />
                    <path d="M4 11l16 0" />
                    <path d="M12 16l0 0" />
                  </svg>
                  {{ $email->scheduled_at->format('M d, Y H:i') }}
                </div>
              </div>
            </div>
          @endif

          @if($email->sent_at)
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-muted">{{ __('dashboard.emails.show.sent_at') }}</label>
                <div class="text-success">
                  {{ $email->sent_at->format('M d, Y H:i') }}
                </div>
              </div>
            </div>
          @endif

          @if($email->error_message)
            <div class="col-12">
              <div class="alert alert-danger" role="alert">
                <div class="d-flex">
                  <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M12 9v4" />
                      <path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z" />
                      <path d="M12 16h.01" />
                    </svg>
                  </div>
                  <div>
                    <h4 class="alert-title">{{ __('dashboard.emails.show.error_message') }}</h4>
                    <div class="text-muted">{{ $email->error_message }}</div>
                  </div>
                </div>
              </div>
            </div>
          @endif

          @if($email->send_copy_to_sender)
            <div class="col-12">
              <div class="alert alert-info" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                  <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                  <path d="M3 7l9 6l9 -6" />
                </svg>
                {{ __('dashboard.emails.show.copy_to_sender') }}
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  {{-- Email Content Card --}}
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.emails.show.email_content') }}</h3>
      </div>
      <div class="card-body">
        <div class="mb-4">
          <label class="form-label text-muted">{{ __('dashboard.emails.show.subject') }}</label>
          <h3 class="mb-0">{{ $email->subject }}</h3>
        </div>

        <div class="mb-0">
          <label class="form-label text-muted">{{ __('dashboard.emails.show.message_body') }}</label>
          <div class="card bg-light">
            <div class="card-body">
              <div class="email-body-content">
                {!! $email->body !!}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Attachments Card --}}
  @if($email->attachments && count($email->attachments) > 0)
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
              <path d="M15 7l-6.5 6.5a1.5 1.5 0 0 0 3 3l6.5 -6.5a3 3 0 0 0 -6 -6l-6.5 6.5a4.5 4.5 0 0 0 9 9l6.5 -6.5" />
            </svg>
            {{ __('dashboard.emails.show.attachments') }} ({{ count($email->attachments) }})
          </h3>
        </div>
        <div class="list-group list-group-flush">
          @foreach($email->attachments as $index => $attachment)
            <div class="list-group-item">
              <div class="row align-items-center">
                <div class="col-auto">
                  <span class="avatar avatar-sm" style="background-image: url({{ asset('tabler/dist/dist/img/file-icon.svg') }})"></span>
                </div>
                <div class="col text-truncate">
                  <div class="text-reset d-block">{{ $attachment['name'] ?? __('dashboard.emails.show.attachment') . ' ' . ($index + 1) }}</div>
                  <div class="text-muted text-truncate mt-n1">
                    {{ strtoupper(pathinfo($attachment['name'] ?? '', PATHINFO_EXTENSION)) }}
                    @if(isset($attachment['mime']))
                      • {{ $attachment['mime'] }}
                    @endif
                  </div>
                </div>
                <div class="col-auto">
                  <a href="{{ route('dashboard.emails.api.download-attachment', [$email->id, $index]) }}" class="btn btn-sm btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                      <path d="M7 11l5 5l5 -5" />
                      <path d="M12 4l0 12" />
                    </svg>
                    {{ __('dashboard.emails.show.download') }}
                  </a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  @endif

  {{-- Recipients Card --}}
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.emails.show.recipients') }} ({{ $email->recipients->count() }})</h3>
      </div>
      <div class="table-responsive">
        <table class="table table-vcenter card-table">
          <thead>
            <tr>
              <th>{{ __('dashboard.emails.show.name') }}</th>
              <th>{{ __('dashboard.emails.show.email') }}</th>
              <th>{{ __('dashboard.emails.show.type') }}</th>
              <th>{{ __('dashboard.emails.show.status') }}</th>
              <th class="w-1"></th>
            </tr>
          </thead>
          <tbody>
            @forelse($email->recipients as $recipient)
              <tr>
                <td>
                  <div class="d-flex align-items-center">
                    <span class="avatar avatar-sm me-2">{{ substr($recipient->name, 0, 2) }}</span>
                    {{ $recipient->name }}
                  </div>
                </td>
                <td class="text-muted">{{ $recipient->email }}</td>
                <td>
                  @if($recipient->user_id)
                    <span class="badge bg-blue">{{ __('dashboard.emails.show.system_user') }}</span>
                  @else
                    <span class="badge bg-secondary">{{ __('dashboard.emails.show.custom') }}</span>
                  @endif
                </td>
                <td>
                  @if(isset($recipient->status))
                    @php
                      $recipientStatusColors = [
                        'pending' => 'info',
                        'sent' => 'success',
                        'failed' => 'danger',
                        'bounced' => 'warning'
                      ];
                    @endphp
                    <span class="badge bg-{{ $recipientStatusColors[$recipient->status] ?? 'secondary' }}">
                      {{ ucfirst($recipient->status) }}
                    </span>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </td>
                <td>
                  @if($recipient->user_id)
                    <a href="{{ route('dashboard.users.show', $recipient->user_id) }}" class="btn btn-sm btn-ghost-primary">
                      {{ __('dashboard.emails.show.view_user') }}
                    </a>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted">{{ __('dashboard.emails.show.no_recipients_found') }}</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@push('css')
  <style>
    .email-body-content {
      font-family: inherit;
      line-height: 1.6;
    }
    
    .email-body-content img {
      max-width: 100%;
      height: auto;
    }
    
    .email-body-content table {
      border-collapse: collapse;
      width: 100%;
    }
    
    .email-body-content table td,
    .email-body-content table th {
      border: 1px solid #ddd;
      padding: 8px;
    }
  </style>
@endpush

@push('js')
  <script>
    function cancelScheduledEmail(emailId) {
      Swal.fire({
        title: '{{ __('dashboard.emails.show.are_you_sure') }}',
        text: '{{ __('dashboard.emails.show.cancel_email_text') }}',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d63939',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '{{ __('dashboard.emails.show.yes_cancel_it') }}',
        cancelButtonText: '{{ __('dashboard.emails.show.no_keep_it') }}'
      }).then((result) => {
        if (result.isConfirmed) {
          fetch(`/dashboard/emails/api/${emailId}/cancel`, {
            method: 'DELETE',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
              'Content-Type': 'application/json',
              'Accept': 'application/json'
            }
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              Swal.fire({
                icon: 'success',
                title: '{{ __('dashboard.emails.show.cancelled') }}',
                text: data.message,
                showConfirmButton: false,
                timer: 2000
              }).then(() => {
                window.location.reload();
              });
            } else {
              Swal.fire('{{ __('dashboard.emails.show.error') }}', data.message, 'error');
            }
          })
          .catch(error => {
            console.error('Error:', error);
            Swal.fire('{{ __('dashboard.emails.show.error') }}', '{{ __('dashboard.emails.show.failed_to_cancel') }}', 'error');
          });
        }
      });
    }

    function resendEmail(emailId) {
      Swal.fire({
        title: '{{ __('dashboard.emails.show.resend_email') }}',
        text: '{{ __('dashboard.emails.show.resend_email_text') }}',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#206bc4',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '{{ __('dashboard.emails.show.yes_resend_it') }}',
        cancelButtonText: '{{ __('dashboard.emails.show.cancel') }}'
      }).then((result) => {
        if (result.isConfirmed) {
          fetch(`/dashboard/emails/api/${emailId}/resend`, {
            method: 'POST',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
              'Content-Type': 'application/json',
              'Accept': 'application/json'
            }
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              Swal.fire({
                icon: 'success',
                title: '{{ __('dashboard.emails.show.queued') }}',
                text: data.message,
                showConfirmButton: false,
                timer: 2000
              }).then(() => {
                window.location.reload();
              });
            } else {
              Swal.fire('{{ __('dashboard.emails.show.error') }}', data.message, 'error');
            }
          })
          .catch(error => {
            console.error('Error:', error);
            Swal.fire('{{ __('dashboard.emails.show.error') }}', '{{ __('dashboard.emails.show.failed_to_resend') }}', 'error');
          });
        }
      });
    }

    function deleteEmail(emailId) {
      Swal.fire({
        title: '{{ __('dashboard.emails.show.are_you_sure') }}',
        text: '{{ __('dashboard.emails.show.delete_email_text') }}',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d63939',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '{{ __('dashboard.emails.show.yes_delete_it') }}',
        cancelButtonText: '{{ __('dashboard.emails.show.cancel') }}'
      }).then((result) => {
        if (result.isConfirmed) {
          fetch(`/dashboard/emails/${emailId}`, {
            method: 'DELETE',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
              'Content-Type': 'application/json',
              'Accept': 'application/json'
            }
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              Swal.fire({
                icon: 'success',
                title: '{{ __('dashboard.emails.show.deleted') }}',
                text: data.message,
                showConfirmButton: false,
                timer: 2000
              }).then(() => {
                window.location.href = '{{ route("dashboard.emails.index") }}';
              });
            } else {
              Swal.fire('{{ __('dashboard.emails.show.error') }}', data.message, 'error');
            }
          })
          .catch(error => {
            console.error('Error:', error);
            Swal.fire('{{ __('dashboard.emails.show.error') }}', '{{ __('dashboard.emails.show.failed_to_delete') }}', 'error');
          });
        }
      });
    }
  </script>
@endpush