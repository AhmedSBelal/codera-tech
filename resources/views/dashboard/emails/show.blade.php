{{-- resources/views/dashboard/emails/show.blade.php --}}
@extends('layouts.app')

@section('page-title', 'Email Details')
@section('page-subtitle', $email->subject)

@section('breadcrumbs')
  <li class="breadcrumb-item">
    <a href="{{ route('dashboard.emails.index') }}">Emails</a>
  </li>
  <li class="breadcrumb-item active">Details</li>
@endsection

@section('page-actions')
  <div class="btn-group" role="group">
    @if($email->status === 'scheduled')
      <button type="button" class="btn btn-warning btn-sm" onclick="cancelEmail({{ $email->id }})">
        <i class="fas fa-times"></i> Cancel
      </button>
    @endif
    
    @if($email->status === 'failed')
      <button type="button" class="btn btn-success btn-sm" onclick="resendEmail({{ $email->id }})">
        <i class="fas fa-redo"></i> Resend
      </button>
    @endif
    
    <a href="{{ route('dashboard.emails.index') }}" class="btn btn-secondary btn-sm">
      <i class="fas fa-arrow-left"></i> Back to List
    </a>
  </div>
@endsection

@section('content')
  <div class="container-fluid">
    <div class="row">
      <!-- Email Content -->
      <div class="col-md-8">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-envelope mr-2"></i>
              {{ $email->subject }}
            </h3>
            <div class="card-tools">
              @php
                $statusClass = match($email->status) {
                  'sent' => 'badge-success',
                  'failed' => 'badge-danger',
                  'scheduled' => 'badge-primary',
                  'sending' => 'badge-info',
                  'cancelled' => 'badge-secondary',
                  default => 'badge-warning'
                };
              @endphp
              <span class="badge {{ $statusClass }}">{{ strtoupper($email->status) }}</span>
            </div>
          </div>
          
          <div class="card-body">
            <!-- Email Metadata -->
            <div class="row mb-4">
              <div class="col-md-6">
                <dl class="row">
                  <dt class="col-sm-4">From:</dt>
                  <dd class="col-sm-8">{{ $email->sender->name }} &lt;{{ $email->sender->email }}&gt;</dd>
                  
                  <dt class="col-sm-4">Priority:</dt>
                  <dd class="col-sm-8">
                    @php
                      $priorityClass = match($email->priority) {
                        'high' => 'badge-danger',
                        'low' => 'badge-secondary',
                        default => 'badge-info'
                      };
                    @endphp
                    <span class="badge {{ $priorityClass }}">{{ strtoupper($email->priority) }}</span>
                  </dd>
                  
                  <dt class="col-sm-4">Recipients:</dt>
                  <dd class="col-sm-8">
                    <span class="badge badge-info">{{ $email->recipient_count }}</span>
                    <small class="text-muted">({{ ucfirst($email->recipient_type) }})</small>
                  </dd>
                </dl>
              </div>
              
              <div class="col-md-6">
                <dl class="row">
                  <dt class="col-sm-4">Created:</dt>
                  <dd class="col-sm-8">{{ $email->created_at->format('M d, Y H:i') }}</dd>
                  
                  @if($email->scheduled_at)
                    <dt class="col-sm-4">Scheduled:</dt>
                    <dd class="col-sm-8">{{ $email->scheduled_at->format('M d, Y H:i') }}</dd>
                  @endif
                  
                  @if($email->sent_at)
                    <dt class="col-sm-4">Sent:</dt>
                    <dd class="col-sm-8">{{ $email->sent_at->format('M d, Y H:i') }}</dd>
                  @endif
                  
                  @if($email->error_message)
                    <dt class="col-sm-4">Error:</dt>
                    <dd class="col-sm-8">
                      <span class="text-danger">{{ $email->error_message }}</span>
                    </dd>
                  @endif
                </dl>
              </div>
            </div>

            <!-- Attachments -->
            @if($email->attachments && count($email->attachments) > 0)
              <div class="mb-4">
                <h5>
                  <i class="fas fa-paperclip mr-1"></i>
                  Attachments ({{ count($email->attachments) }})
                </h5>
                <div class="list-group">
                  @foreach($email->attachments as $index => $attachment)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                      <div>
                        <i class="fas fa-file mr-2"></i>
                        {{ $attachment['name'] ?? 'Attachment ' . ($index + 1) }}
                        @if(isset($attachment['mime']))
                          <small class="text-muted">({{ $attachment['mime'] }})</small>
                        @endif
                      </div>
                      @if(isset($attachment['path']) && file_exists(storage_path('app/private/' . $attachment['path'])))
                        <a href="{{ route('dashboard.emails.download-attachment', [$email->id, $index]) }}" 
                          class="btn btn-sm btn-outline-primary">
                          <i class="fas fa-download"></i>
                        </a>
                      @else
                        <span class="text-danger">
                          <i class="fas fa-exclamation-triangle"></i> File not found
                        </span>
                      @endif
                    </div>
                  @endforeach
                </div>
              </div>
            @endif

            <!-- Email Body -->
            <div class="mb-4">
              <h5>Message</h5>
              <div class="border p-3 bg-light" style="min-height: 200px;">
                {!! $email->body !!}
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Recipients Sidebar -->
      <div class="col-md-4">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-users mr-1"></i>
              Recipients ({{ $email->recipients->count() }})
            </h3>
          </div>
          
          <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 400px;">
              <table class="table table-sm table-striped mb-0">
                <thead class="thead-light sticky-top">
                  <tr>
                    <th>Recipient</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($email->recipients as $recipient)
                    <tr>
                      <td>
                        <div>
                          <strong>{{ $recipient->name }}</strong>
                          <br>
                          <small class="text-muted">{{ $recipient->email }}</small>
                        </div>
                      </td>
                      <td>
                        @php
                          $recipientStatusClass = match($recipient->status) {
                            'sent' => 'success',
                            'failed' => 'danger',
                            default => 'secondary'
                          };
                        @endphp
                        <span class="badge badge-{{ $recipientStatusClass }}">
                          {{ ucfirst($recipient->status ?? 'pending') }}
                        </span>
                        
                        @if($recipient->sent_at)
                          <br>
                          <small class="text-muted">
                            {{ $recipient->sent_at->format('M d, H:i') }}
                          </small>
                        @endif
                        
                        @if($recipient->error_message)
                          <br>
                          <small class="text-danger" title="{{ $recipient->error_message }}">
                            <i class="fas fa-exclamation-triangle"></i>
                          </small>
                        @endif
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="2" class="text-center text-muted py-3">
                        No recipients found
                      </td>
                    </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
          
          @if($email->recipients->count() > 0)
            <div class="card-footer">
              @php
                $sentCount = $email->recipients->where('status', 'sent')->count();
                $failedCount = $email->recipients->where('status', 'failed')->count();
                $pendingCount = $email->recipients->where('status', null)->count();
              @endphp
              
              <div class="row text-center">
                @if($sentCount > 0)
                  <div class="col">
                    <small class="text-success">
                      <i class="fas fa-check"></i> {{ $sentCount }} Sent
                    </small>
                  </div>
                @endif
                
                @if($failedCount > 0)
                  <div class="col">
                    <small class="text-danger">
                      <i class="fas fa-times"></i> {{ $failedCount }} Failed
                    </small>
                  </div>
                @endif
                
                @if($pendingCount > 0)
                  <div class="col">
                    <small class="text-muted">
                      <i class="fas fa-clock"></i> {{ $pendingCount }} Pending
                    </small>
                  </div>
                @endif
              </div>
            </div>
          @endif
        </div>

        <!-- Email Actions -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">
              <i class="fas fa-cog mr-1"></i>
              Actions
            </h3>
          </div>
          
          <div class="card-body">
            @if($email->status === 'scheduled')
              <button type="button" class="btn btn-warning btn-block mb-2" onclick="cancelEmail({{ $email->id }})">
                <i class="fas fa-times mr-1"></i>
                Cancel Scheduled Email
              </button>
            @endif
            
            @if($email->status === 'failed')
              <button type="button" class="btn btn-success btn-block mb-2" onclick="resendEmail({{ $email->id }})">
                <i class="fas fa-redo mr-1"></i>
                Resend Email
              </button>
            @endif
            
            @if(in_array($email->status, ['sent', 'failed']))
              <a href="{{ route('dashboard.emails.create', ['duplicate' => $email->id]) }}" 
                class="btn btn-primary btn-block mb-2">
                <i class="fas fa-copy mr-1"></i>
                Duplicate Email
              </a>
            @endif
            
            <button type="button" class="btn btn-info btn-block mb-2" onclick="exportEmailData({{ $email->id }})">
              <i class="fas fa-download mr-1"></i>
              Export Report
            </button>
            
            @if($email->status === 'sent')
              <button type="button" class="btn btn-secondary btn-block" onclick="viewDeliveryReport({{ $email->id }})">
                <i class="fas fa-chart-bar mr-1"></i>
                Delivery Report
              </button>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Delivery Report Modal -->
  <div class="modal fade" id="delivery-report-modal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">
            <i class="fas fa-chart-bar mr-1"></i>
            Delivery Report
          </h4>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body" id="delivery-report-content">
          <!-- Content loaded via AJAX -->
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
  <script>
    $(document).ready(function() {
        // Auto-refresh for scheduled/sending emails
        @if(in_array($email->status, ['scheduled', 'sending']))
            setInterval(function() {
                location.reload();
            }, 30000); // Refresh every 30 seconds
        @endif
    });

    // Cancel scheduled email
    function cancelEmail(emailId) {
        Swal.fire({
            title: 'Cancel Email?',
            text: 'Are you sure you want to cancel this scheduled email?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, cancel it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `{{ route('dashboard.emails.cancel', ':id') }}`.replace(':id', emailId),
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Cancelled!', response.message, 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to cancel email', 'error');
                    }
                });
            }
        });
    }

    // Resend failed email
    function resendEmail(emailId) {
        Swal.fire({
            title: 'Resend Email?',
            text: 'This will attempt to resend the email to all failed recipients.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, resend it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `{{ route('dashboard.emails.resend', ':id') }}`.replace(':id', emailId),
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Sent!', response.message, 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Failed to resend email', 'error');
                    }
                });
            }
        });
    }

    // View delivery report
    function viewDeliveryReport(emailId) {
        $('#delivery-report-content').html(`
            <div class="text-center">
                <div class="spinner-border" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
                <p class="mt-2">Loading delivery report...</p>
            </div>
        `);
        
        $('#delivery-report-modal').modal('show');
        
        // This would fetch delivery metrics from your analytics
        setTimeout(() => {
            const reportHtml = `
                <div class="row">
                    <div class="col-md-6">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <h3>{{ $email->recipients->where('status', 'sent')->count() }}</h3>
                                <p>Successfully Delivered</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card bg-danger text-white">
                            <div class="card-body text-center">
                                <h3>{{ $email->recipients->where('status', 'failed')->count() }}</h3>
                                <p>Failed Deliveries</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    <h5>Delivery Timeline</h5>
                    <div class="timeline">
                        @foreach($email->recipients->whereNotNull('sent_at')->sortBy('sent_at') as $recipient)
                            <div class="timeline-item">
                                <small class="text-muted">{{ $recipient->sent_at->format('H:i:s') }}</small>
                                - Delivered to {{ $recipient->name }}
                            </div>
                        @endforeach
                    </div>
                </div>
            `;
            
            $('#delivery-report-content').html(reportHtml);
        }, 1000);
    }

    // Export email data
    function exportEmailData(emailId) {
        const link = document.createElement('a');
        link.href = `{{ route('dashboard.emails.export', ':id') }}`.replace(':id', emailId);
        link.download = `email-${emailId}-report.csv`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
  </script>
@endpush