{{-- resources/views/dashboard/emails/index.blade.php --}}
@extends('layouts.app')

@section('page-title', 'Email Management')
@section('page-subtitle', 'Send and manage custom emails')

@section('breadcrumbs')
  <li class="breadcrumb-item active">Emails</li>
@endsection

@section('content')
  <div class="container-fluid">
    <!-- Statistics Cards Row -->
    <div class="row">
      <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
          <div class="inner">
            <h3 id="total-emails">-</h3>
            <p>Total Emails</p>
          </div>
          <div class="icon">
            <i class="fas fa-envelope"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3 id="delivered-emails">-</h3>
            <p>Delivered</p>
          </div>
          <div class="icon">
            <i class="fas fa-check-circle"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
          <div class="inner">
            <h3 id="scheduled-emails">-</h3>
            <p>Scheduled</p>
          </div>
          <div class="icon">
            <i class="fas fa-clock"></i>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
          <div class="inner">
            <h3 id="failed-emails">-</h3>
            <p>Failed</p>
          </div>
          <div class="icon">
            <i class="fas fa-exclamation-triangle"></i>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content Row -->
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Email History</h3>
            <div class="card-tools">
              <a href="{{ route('dashboard.emails.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Compose Email
              </a>
            </div>
          </div>
          
          <!-- Filters -->
          <div class="card-body border-bottom">
            <form id="filter-form" class="form-inline">
              <div class="form-group mr-3">
                <label for="status-filter" class="mr-2">Status:</label>
                <select id="status-filter" name="status" class="form-control form-control-sm">
                  <option value="">All Status</option>
                  <option value="pending">Pending</option>
                  <option value="sending">Sending</option>
                  <option value="sent">Sent</option>
                  <option value="scheduled">Scheduled</option>
                  <option value="failed">Failed</option>
                  <option value="cancelled">Cancelled</option>
                </select>
              </div>
              
              <div class="form-group mr-3">
                <label for="date-range" class="mr-2">Date Range:</label>
                <input type="text" id="date-range" name="date_range" class="form-control form-control-sm" placeholder="Select date range">
              </div>
              
              <div class="form-group mr-3">
                <label for="search" class="mr-2">Search:</label>
                <input type="text" id="search" name="search" class="form-control form-control-sm" placeholder="Subject or recipient">
              </div>
              
              <button type="submit" class="btn btn-primary btn-sm mr-2">
                <i class="fas fa-search"></i> Filter
              </button>
              <button type="button" id="clear-filters" class="btn btn-secondary btn-sm">
                <i class="fas fa-times"></i> Clear
              </button>
            </form>
          </div>

          <!-- Emails Table -->
          <div class="card-body table-responsive p-0">
            <table class="table table-hover text-nowrap" id="emails-table">
              <thead>
                <tr>
                  <th>Subject</th>
                  <th>Recipients</th>
                  <th>Status</th>
                  <th>Priority</th>
                  <th>Scheduled</th>
                  <th>Sent</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="emails-tbody">
                <tr>
                  <td colspan="7" class="text-center">
                    <div class="spinner-border spinner-border-sm" role="status">
                      <span class="sr-only">Loading...</span>
                    </div>
                    Loading emails...
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <div class="card-footer clearfix">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <p class="small text-muted mb-0 mr-3" id="pagination-info">
                            <!-- Updated dynamically by JS -->
                        </p>
                        <div class="d-flex align-items-center">
                            <label for="perPage" class="small text-muted mb-0 mr-2">Show:</label>
                            <select id="perPage" class="form-control form-control-sm" style="width: auto;" onchange="updatePerPage(this.value)">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                            <span class="small text-muted mb-0 ml-2">per page</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <nav class="d-flex justify-content-end">
                        <ul class="pagination pagination-sm mb-0" id="pagination-links">
                            <!-- Populated dynamically by renderPagination -->
                        </ul>
                    </nav>
                </div>
            </div>
            <div class="row mt-2" id="page-jump-container" style="display: none;">
                <div class="col-12">
                    <div class="d-flex justify-content-center">
                        <div class="input-group" style="width: 200px;">
                            <div class="input-group-prepend">
                                <span class="input-group-text input-group-text-sm">
                                    <i class="fas fa-search"></i>
                                </span>
                            </div>
                            <input type="number" class="form-control form-control-sm" id="pageJump" placeholder="Go to page..." min="1">
                            <div class="input-group-append">
                                <button class="btn btn-sm btn-outline-secondary" onclick="jumpToPage()">Go</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Email Details Modal -->
  <div class="modal fade" id="email-details-modal" tabindex="-1">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Email Details</h4>
          <button type="button" class="close" data-dismiss="modal">
            <span>&times;</span>
          </button>
        </div>
        <div class="modal-body" id="email-details-content">
          <!-- Content loaded via AJAX -->
        </div>
      </div>
    </div>
  </div>
@endsection

@push('css')
  <style>
      .pagination .page-item.active .page-link {
          background-color: #007bff;
          border-color: #007bff;
          color: white;
      }
      .pagination .page-link {
          border-radius: 4px;
          margin: 0 2px;
          transition: all 0.2s ease;
      }
      .pagination .page-link:hover {
          background-color: #f8f9fa;
          border-color: #dee2e6;
          transform: translateY(-1px);
      }
      .pagination .page-item.disabled .page-link {
          background-color: transparent;
          border-color: #dee2e6;
          opacity: 0.5;
      }
  </style>
@endpush

@push('js')
  <script>
    $(document).ready(function() {
        // Initialize date range picker
        $('#date-range').daterangepicker({
            autoUpdateInput: false,
            locale: {
                cancelLabel: 'Clear'
            }
        });

        $('#date-range').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
            loadEmails();
        });

        $('#date-range').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
            loadEmails();
        });

        // Load initial data
        loadEmailStats();
        loadEmails();

        // Filter form submission
        $('#filter-form').on('submit', function(e) {
            e.preventDefault();
            loadEmails();
        });

        // Clear filters
        $('#clear-filters').on('click', function() {
            $('#filter-form')[0].reset();
            loadEmails();
        });

        // Status and search filters
        $('#status-filter, #search').on('change keyup', debounce(function() {
            loadEmails();
        }, 500));

        // Allow Enter key for page jump
        $('#pageJump').on('keypress', function(e) {
            if (e.key === 'Enter') {
                jumpToPage();
            }
        });
    });

    // Load email statistics
    function loadEmailStats() {
        $.get('{{ route("dashboard.emails.api.stats") }}')
            .done(function(response) {
                if (response.success) {
                    $('#total-emails').text(response.stats.total_sent);
                    $('#delivered-emails').text(response.stats.delivered);
                    $('#scheduled-emails').text(response.stats.scheduled);
                    $('#failed-emails').text(response.stats.failed);
                } else {
                    showError('Failed to load email statistics');
                }
            })
            .fail(function(jqXHR, textStatus, errorThrown) {
                console.error('Failed to load email statistics:', textStatus, errorThrown);
                showError('Failed to load email statistics');
            });
    }

    // Load emails with filters and pagination
    function loadEmails(page = 1, perPage = $('#perPage').val() || 10) {
        const formData = $('#filter-form').serialize() + '&per_page=' + perPage;
        
        $('#emails-tbody').html(`
            <tr>
                <td colspan="7" class="text-center">
                    <div class="spinner-border spinner-border-sm" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                    Loading emails...
                </td>
            </tr>
        `);

        $.get('{{ route("dashboard.emails.api.recent") }}?' + formData + '&page=' + page)
            .done(function(response) {
                if (response.success) {
                    renderEmailsTable(response.emails);
                    renderPagination(response.pagination);
                    $('#perPage').val(perPage);
                } else {
                    showError('Failed to load emails: ' + (response.message || 'Unknown error'));
                }
            })
            .fail(function(jqXHR, textStatus, errorThrown) {
                console.error('Failed to load emails:', textStatus, errorThrown);
                $('#emails-tbody').html(`
                    <tr>
                        <td colspan="7" class="text-center text-danger">
                            <i class="fas fa-exclamation-triangle"></i> Failed to load emails
                        </td>
                    </tr>
                `);
                showError('Failed to load emails');
            });
    }

    // Render emails table
    function renderEmailsTable(emails) {
        if (emails.length === 0) {
            $('#emails-tbody').html(`
                <tr>
                    <td colspan="7" class="text-center text-muted">
                        <i class="fas fa-inbox"></i> No emails found
                    </td>
                </tr>
            `);
            return;
        }

        let html = '';
        emails.forEach(function(email) {
            const statusClass = getStatusClass(email.status);
            const priorityBadge = getPriorityBadge(email.priority);
            
            html += `
                <tr>
                    <td>
                        <a href="#" onclick="showEmailDetails(${email.id})" class="text-decoration-none">
                            ${email.subject}
                        </a>
                    </td>
                    <td>
                        <span class="badge badge-info">${email.recipient_count}</span>
                    </td>
                    <td>
                        <span class="badge ${statusClass}">${email.status.toUpperCase()}</span>
                    </td>
                    <td>${priorityBadge}</td>
                    <td>${email.scheduled_at ? formatDate(email.scheduled_at) : '-'}</td>
                    <td>${email.sent_at ? formatDate(email.sent_at) : '-'}</td>
                    <td>
                        <div class="btn-group" role="group">
                            <button onclick="showEmailDetails(${email.id})" class="btn btn-sm btn-info" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            ${email.status === 'scheduled' ? `
                                <button onclick="cancelEmail(${email.id})" class="btn btn-sm btn-warning" title="Cancel">
                                    <i class="fas fa-times"></i>
                                </button>
                            ` : ''}
                            ${email.status === 'failed' ? `
                                <button onclick="resendEmail(${email.id})" class="btn btn-sm btn-success" title="Resend">
                                    <i class="fas fa-redo"></i>
                                </button>
                            ` : ''}
                        </div>
                    </td>
                </tr>
            `;
        });
        
        $('#emails-tbody').html(html);
    }

    // Show email details in modal
    function showEmailDetails(emailId) {
        $('#email-details-content').html('<div class="text-center"><div class="spinner-border" role="status"></div></div>');
        $('#email-details-modal').modal('show');
        
        $.get(`{{ route('dashboard.emails.api.details', ':id') }}`.replace(':id', emailId))
            .done(function(response) {
                if (response.success) {
                    renderEmailDetails(response.email);
                } else {
                    $('#email-details-content').html('<div class="alert alert-danger">Failed to load email details</div>');
                    showError('Failed to load email details: ' + (response.message || 'Unknown error'));
                }
            })
            .fail(function(jqXHR, textStatus, errorThrown) {
                console.error('Failed to load email details:', textStatus, errorThrown);
                $('#email-details-content').html('<div class="alert alert-danger">Error loading email details</div>');
                showError('Error loading email details');
            });
    }

    // Render email details
    function renderEmailDetails(email) {
        const statusClass = getStatusClass(email.status);
        let recipients = '';
        
        email.recipients.forEach(function(recipient) {
            const recipientStatus = recipient.status === 'sent' ? 'success' : 
                                  recipient.status === 'failed' ? 'danger' : 'secondary';
            recipients += `
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <div>
                        <strong>${recipient.name}</strong><br>
                        <small class="text-muted">${recipient.email}</small>
                    </div>
                    <span class="badge badge-${recipientStatus}">${recipient.status}</span>
                </div>
            `;
        });

        const html = `
            <div class="row">
                <div class="col-12">
                    <h5>${email.subject}</h5>
                    <div class="mb-3">
                        <span class="badge ${statusClass} mr-2">${email.status.toUpperCase()}</span>
                        ${getPriorityBadge(email.priority)}
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Sent:</strong> ${email.sent_at ? formatDate(email.sent_at) : 'Not sent'}
                        </div>
                        <div class="col-md-6">
                            <strong>Recipients:</strong> ${email.recipient_count}
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>Message:</strong>
                        <div class="border p-3 mt-2" style="max-height: 300px; overflow-y: auto;">
                            ${email.body}
                        </div>
                    </div>

                    <div class="mb-3">
                        <strong>Recipients:</strong>
                        <div class="mt-2" style="max-height: 300px; overflow-y: auto;">
                            ${recipients}
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        $('#email-details-content').html(html);
    }

    // Cancel scheduled email
    function cancelEmail(emailId) {
        Swal.fire({
            title: 'Are you sure?',
            text: 'Do you want to cancel this scheduled email?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, cancel it!',
            cancelButtonText: 'No'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `{{ route('dashboard.emails.api.cancel', ':id') }}`.replace(':id', emailId),
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                })
                .done(function(response) {
                    if (response.success) {
                        showSuccess(response.message);
                        loadEmails();
                        loadEmailStats();
                    } else {
                        showError(response.message || 'Failed to cancel email');
                    }
                })
                .fail(function(jqXHR, textStatus, errorThrown) {
                    console.error('Failed to cancel email:', textStatus, errorThrown);
                    showError('Failed to cancel email');
                });
            }
        });
    }

    // Resend failed email
    function resendEmail(emailId) {
        Swal.fire({
            title: 'Are you sure?',
            text: 'Do you want to resend this email?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, resend it!',
            cancelButtonText: 'No'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `{{ route('dashboard.emails.api.resend', ':id') }}`.replace(':id', emailId),
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            showSuccess(response.message);
                            // Delay refresh to allow queue to update status
                            setTimeout(() => {
                                loadEmails();
                                loadEmailStats();
                            }, 1000);
                        } else {
                            showError(response.message || 'Failed to resend email');
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.error('Resend email failed:', textStatus, errorThrown, jqXHR.responseJSON);
                        showError('Failed to resend email: ' + (jqXHR.responseJSON?.message || textStatus));
                    }
                });
            }
        });
    }

    // Update per page
    function updatePerPage(perPage) {
        loadEmails(1, perPage);
    }

    // Jump to page
    function jumpToPage() {
        const pageNumber = parseInt($('#pageJump').val());
        const maxPage = parseInt($('#pageJump').attr('max'));
        if (pageNumber && pageNumber >= 1 && pageNumber <= maxPage) {
            loadEmails(pageNumber, $('#perPage').val());
        } else {
            showError(`Please enter a valid page number (1-${maxPage})`);
        }
    }

    // Helper functions
    function getStatusClass(status) {
        const statusClasses = {
            'pending': 'badge-warning',
            'sending': 'badge-info',
            'sent': 'badge-success',
            'scheduled': 'badge-primary',
            'failed': 'badge-danger',
            'cancelled': 'badge-secondary'
        };
        return statusClasses[status] || 'badge-secondary';
    }

    function getPriorityBadge(priority) {
        const priorities = {
            'high': '<span class="badge badge-danger">HIGH</span>',
            'low': '<span class="badge badge-secondary">LOW</span>',
            'normal': '<span class="badge badge-info">NORMAL</span>'
        };
        return priorities[priority] || priorities['normal'];
    }

    function formatDate(dateString) {
        return new Date(dateString).toLocaleDateString() + ' ' + new Date(dateString).toLocaleTimeString();
    }

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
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
            timer: 3000,
            timerProgressBar: true
        });
    }

    function renderPagination(pagination) {
        const currentPage = pagination.current_page;
        const lastPage = pagination.last_page;
        const perPage = pagination.per_page;
        const total = pagination.total;
        let html = '';

        // First page link
        if (currentPage > 3) {
            html += `
                <li class="page-item">
                    <a class="page-link" href="#" onclick="loadEmails(1, ${perPage})" title="First Page">
                        <i class="fas fa-angle-double-left"></i>
                    </a>
                </li>`;
        }

        // Previous page link
        if (currentPage === 1) {
            html += `
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="fas fa-angle-left"></i>
                    </span>
                </li>`;
        } else {
            html += `
                <li class="page-item">
                    <a class="page-link" href="#" onclick="loadEmails(${currentPage - 1}, ${perPage})" rel="prev" title="Previous Page">
                        <i class="fas fa-angle-left"></i>
                    </a>
                </li>`;
        }

        // Page numbers (sliding window)
        const start = Math.max(currentPage - 2, 1);
        const end = Math.min(currentPage + 2, lastPage);

        if (start > 1) {
            html += `
                <li class="page-item">
                    <a class="page-link" href="#" onclick="loadEmails(1, ${perPage})" title="Go to page 1">1</a>
                </li>`;
            if (start > 2) {
                html += `
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>`;
            }
        }

        for (let page = start; page <= end; page++) {
            if (page === currentPage) {
                html += `
                    <li class="page-item active">
                        <span class="page-link font-weight-bold">${page}</span>
                    </li>`;
            } else {
                html += `
                    <li class="page-item">
                        <a class="page-link" href="#" onclick="loadEmails(${page}, ${perPage})" title="Go to page ${page}">${page}</a>
                    </li>`;
            }
        }

        if (end < lastPage) {
            if (end < lastPage - 1) {
                html += `
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>`;
            }
            html += `
                <li class="page-item">
                    <a class="page-link" href="#" onclick="loadEmails(${lastPage}, ${perPage})" title="Go to page ${lastPage}">${lastPage}</a>
                </li>`;
        }

        // Next page link
        if (currentPage < lastPage) {
            html += `
                <li class="page-item">
                    <a class="page-link" href="#" onclick="loadEmails(${currentPage + 1}, ${perPage})" rel="next" title="Next Page">
                        <i class="fas fa-angle-right"></i>
                    </a>
                </li>`;
        } else {
            html += `
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="fas fa-angle-right"></i>
                    </span>
                </li>`;
        }

        // Last page link
        if (currentPage < lastPage - 2) {
            html += `
                <li class="page-item">
                    <a class="page-link" href="#" onclick="loadEmails(${lastPage}, ${perPage})" title="Last Page">
                        <i class="fas fa-angle-double-right"></i>
                    </a>
                </li>`;
        }

        $('#pagination-links').html(html);

        // Update results info
        const firstItem = (currentPage - 1) * perPage + 1;
        const lastItem = Math.min(currentPage * perPage, total);
        $('#pagination-info').text(`Showing ${firstItem} to ${lastItem} of ${total} results`);

        // Show/hide page jump input
        if (lastPage > 10) {
            $('#page-jump-container').show();
            $('#pageJump').attr('max', lastPage);
        } else {
            $('#page-jump-container').hide();
        }
    }
  </script>
@endpush