{{-- resources/views/dashboard/emails/partials/recent-emails.blade.php --}}
<div class="card">
  <div class="card-header">
    <h3 class="card-title">
      <i class="fas fa-history"></i> Recent Emails
    </h3>
    <div class="card-tools">
      <a href="{{ route('dashboard.emails.index') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-list"></i> View All
      </a>
      <button type="button" class="btn btn-tool" data-card-widget="collapse">
        <i class="fas fa-minus"></i>
      </button>
    </div>
  </div>
  
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-striped table-sm">
        <thead>
          <tr>
            <th>Subject</th>
            <th>Recipients</th>
            <th>Status</th>
            <th>Sent</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="recent-emails-tbody">
          @forelse($recentEmails ?? [] as $email)
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  @if($email->priority === 'high')
                    <i class="fas fa-exclamation text-danger mr-1" title="High Priority"></i>
                  @endif
                  <a href="{{ route('dashboard.emails.show', $email->id) }}" 
                     class="text-decoration-none" 
                     title="{{ $email->subject }}">
                    {{ Str::limit($email->subject, 30) }}
                  </a>
                </div>
              </td>
              <td>
                <span class="badge badge-info">{{ $email->recipients_count ?? 0 }}</span>
              </td>
              <td>
                @php
                  $statusClasses = [
                    'pending' => 'warning',
                    'sending' => 'info',
                    'sent' => 'success',
                    'scheduled' => 'primary',
                    'failed' => 'danger',
                    'cancelled' => 'secondary',
                    'draft' => 'secondary'
                  ];
                  $statusClass = $statusClasses[$email->status] ?? 'secondary';
                @endphp
                <span class="badge badge-{{ $statusClass }}">
                  {{ ucfirst($email->status) }}
                </span>
              </td>
              <td>
                @if($email->sent_at)
                  <span title="{{ $email->sent_at->format('Y-m-d H:i:s') }}">
                    {{ $email->sent_at->diffForHumans() }}
                  </span>
                @elseif($email->scheduled_at)
                  <span class="text-muted" title="{{ $email->scheduled_at->format('Y-m-d H:i:s') }}">
                    Scheduled for {{ $email->scheduled_at->format('M j, H:i') }}
                  </span>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>
              <td>
                <div class="btn-group" role="group">
                  <a href="{{ route('dashboard.emails.show', $email->id) }}" 
                     class="btn btn-sm btn-outline-info" 
                     title="View Details">
                    <i class="fas fa-eye"></i>
                  </a>
                  
                  @if($email->status === 'draft')
                    <a href="{{ route('dashboard.emails.edit', $email->id) }}" 
                       class="btn btn-sm btn-outline-primary" 
                       title="Edit Draft">
                      <i class="fas fa-edit"></i>
                    </a>
                  @endif
                  
                  @if($email->status === 'scheduled')
                    <button onclick="cancelEmail({{ $email->id }})" 
                            class="btn btn-sm btn-outline-warning" 
                            title="Cancel Scheduled">
                      <i class="fas fa-times"></i>
                    </button>
                  @endif
                  
                  @if($email->status === 'failed')
                    <button onclick="resendEmail({{ $email->id }})" 
                            class="btn btn-sm btn-outline-success" 
                            title="Resend">
                      <i class="fas fa-redo"></i>
                    </button>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">
                <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                No emails found
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
  
  @if(count($recentEmails ?? []) > 0)
    <div class="card-footer text-center">
      <a href="{{ route('dashboard.emails.index') }}" class="btn btn-sm btn-outline-primary">
        View All Emails <i class="fas fa-arrow-right"></i>
      </a>
    </div>
  @endif
</div>

@push('js')
  <script>
    // Cancel scheduled email
    function cancelEmail(emailId) {
        if (confirm('Are you sure you want to cancel this scheduled email?')) {
            $.ajax({
                url: `{{ route('dashboard.emails.index') }}/${emailId}/cancel`,
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            .done(function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    refreshRecentEmails();
                } else {
                    toastr.error(response.message);
                }
            })
            .fail(function() {
                toastr.error('Failed to cancel email');
            });
        }
    }

    // Resend failed email
    function resendEmail(emailId) {
        if (confirm('Are you sure you want to resend this email?')) {
            $.ajax({
                url: `{{ route('dashboard.emails.index') }}/${emailId}/resend`,
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            .done(function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    refreshRecentEmails();
                } else {
                    toastr.error(response.message);
                }
            })
            .fail(function() {
                toastr.error('Failed to resend email');
            });
        }
    }

    // Refresh recent emails
    function refreshRecentEmails() {
        $.get('{{ route("dashboard.emails.recent") }}')
            .done(function(response) {
                if (response.success) {
                    $('#recent-emails-tbody').html(response.html);
                }
            })
            .fail(function() {
                console.error('Failed to refresh recent emails');
            });
    }

    // Auto-refresh every 2 minutes
    setInterval(function() {
        refreshRecentEmails();
    }, 120000);
  </script>
@endpush