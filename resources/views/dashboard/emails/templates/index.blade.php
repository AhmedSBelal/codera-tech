{{-- resources/views/dashboard/emails/templates/index.blade.php --}}
@extends('layouts.app')

@section('page-title', 'Email Templates')
@section('page-subtitle', 'Manage your email templates')

@section('breadcrumbs')
  <li class="breadcrumb-item">
    <a href="{{ route('dashboard.emails.index') }}">Emails</a>
  </li>
  <li class="breadcrumb-item active">Templates</li>
@endsection

@section('content')
  <section class="content">
    <div class="container-fluid">
      
      <!-- Page Header with Actions -->
      <div class="row mb-3">
        <div class="col-12">
          <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3">Email Templates</h1>
            <div class="d-flex gap-2">
              <button class="btn btn-outline-secondary" id="toggleFilters" type="button">
                <i class="fas fa-filter mr-1"></i>
                Filters
                @if(request()->hasAny(['search', 'status', 'date_from', 'date_to', 'sort_by']))
                  <span class="badge badge-primary ml-1">{{ collect(request()->only(['search', 'status', 'date_from', 'date_to', 'sort_by']))->filter()->count() }}</span>
                @endif
              </button>
              <a href="{{ route('dashboard.email-templates.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i>
                Create New Template
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Filters Section -->
      <div class="row mb-4" id="filtersSection" style="display: {{ request()->hasAny(['search', 'status', 'date_from', 'date_to', 'sort_by']) ? 'block' : 'none' }};">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <form method="GET" action="{{ route('dashboard.email-templates.index') }}" id="filtersForm">
                <div class="row">
                  <!-- Search -->
                  <div class="col-md-3 mb-3">
                    <label for="search" class="form-label">Search</label>
                    <div class="input-group">
                      <input type="text" class="form-control" id="search" name="search" 
                             value="{{ request('search') }}" 
                             placeholder="Search templates...">
                      <div class="input-group-append">
                        <span class="input-group-text">
                          <i class="fas fa-search"></i>
                        </span>
                      </div>
                    </div>
                  </div>

                  <!-- Status Filter -->
                  <div class="col-md-2 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-control" id="status" name="status">
                      <option value="">All ({{ $filterCounts['total'] }})</option>
                      <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                        Active ({{ $filterCounts['active'] }})
                      </option>
                      <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                        Inactive ({{ $filterCounts['inactive'] }})
                      </option>
                    </select>
                  </div>

                  <!-- Date From -->
                  <div class="col-md-2 mb-3">
                    <label for="date_from" class="form-label">From Date</label>
                    <input type="date" class="form-control" id="date_from" name="date_from" 
                           value="{{ request('date_from') }}">
                  </div>

                  <!-- Date To -->
                  <div class="col-md-2 mb-3">
                    <label for="date_to" class="form-label">To Date</label>
                    <input type="date" class="form-control" id="date_to" name="date_to" 
                           value="{{ request('date_to') }}">
                  </div>

                  <!-- Sort By -->
                  <div class="col-md-2 mb-3">
                    <label for="sort_by" class="form-label">Sort By</label>
                    <select class="form-control" id="sort_by" name="sort_by">
                      <option value="created_at" {{ request('sort_by', 'created_at') === 'created_at' ? 'selected' : '' }}>Created Date</option>
                      <option value="updated_at" {{ request('sort_by') === 'updated_at' ? 'selected' : '' }}>Modified Date</option>
                      <option value="name" {{ request('sort_by') === 'name' ? 'selected' : '' }}>Name</option>
                      <option value="subject" {{ request('sort_by') === 'subject' ? 'selected' : '' }}>Subject</option>
                    </select>
                  </div>

                  <!-- Sort Order -->
                  <div class="col-md-1 mb-3">
                    <label for="sort_order" class="form-label">Order</label>
                    <select class="form-control" id="sort_order" name="sort_order">
                      <option value="desc" {{ request('sort_order', 'desc') === 'desc' ? 'selected' : '' }}>
                        <i class="fas fa-sort-amount-down"></i> Desc
                      </option>
                      <option value="asc" {{ request('sort_order') === 'asc' ? 'selected' : '' }}>
                        <i class="fas fa-sort-amount-up"></i> Asc
                      </option>
                    </select>
                  </div>
                </div>

                <!-- Filter Actions -->
                <div class="row">
                  <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center">
                      <div class="btn-group" role="group">
                        <button type="submit" class="btn btn-primary">
                          <i class="fas fa-search mr-1"></i>
                          Apply Filters
                        </button>
                        <a href="{{ route('dashboard.email-templates.index') }}" class="btn btn-outline-secondary">
                          <i class="fas fa-times mr-1"></i>
                          Clear All
                        </a>
                      </div>
                      
                      <!-- Per Page -->
                      <div class="d-flex align-items-center">
                        <label for="per_page" class="form-label mb-0 mr-2">Show:</label>
                        <select class="form-control form-control-sm" id="per_page" name="per_page" style="width: auto;">
                          <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                          <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                          <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                          <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                        </select>
                        <span class="ml-2 text-muted">per page</span>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Results Summary -->
      @if($templates->total() > 0)
        <div class="row mb-3">
          <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
              <small class="text-muted">
                Showing {{ $templates->firstItem() }} to {{ $templates->lastItem() }} of {{ $templates->total() }} templates
                @if(request()->hasAny(['search', 'status', 'date_from', 'date_to']))
                  <span class="badge badge-info ml-1">Filtered</span>
                @endif
              </small>
              
              <!-- Quick Status Filter Pills -->
              <div class="btn-group btn-group-sm" role="group">
                <a href="{{ request()->fullUrlWithQuery(['status' => '', 'page' => null]) }}" 
                   class="btn {{ !request('status') ? 'btn-primary' : 'btn-outline-primary' }}">
                  All ({{ $filterCounts['total'] }})
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'active', 'page' => null]) }}" 
                   class="btn {{ request('status') === 'active' ? 'btn-success' : 'btn-outline-success' }}">
                  Active ({{ $filterCounts['active'] }})
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'inactive', 'page' => null]) }}" 
                   class="btn {{ request('status') === 'inactive' ? 'btn-warning' : 'btn-outline-warning' }}">
                  Inactive ({{ $filterCounts['inactive'] }})
                </a>
              </div>
            </div>
          </div>
        </div>
      @endif

      <!-- Templates Cards -->
      <div class="row">
        @forelse($templates as $template)
          <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100 {{ $template->is_active ? 'border-primary' : 'border-secondary' }}">
              <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                  {{ Str::limit($template->name, 25) }}
                  @if(!$template->is_active)
                    <span class="badge badge-secondary ml-1">Inactive</span>
                  @endif
                </h5>
                <div class="dropdown">
                  <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown">
                    <i class="fas fa-ellipsis-v"></i>
                  </button>
                  <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="{{ route('dashboard.email-templates.show', $template->id) }}">
                      <i class="fas fa-eye mr-2"></i>View
                    </a>
                    <a class="dropdown-item" href="{{ route('dashboard.email-templates.edit', $template->id) }}">
                      <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <button class="dropdown-item" onclick="duplicateTemplate({{ $template->id }})">
                      <i class="fas fa-copy mr-2"></i>Duplicate
                    </button>
                    <div class="dropdown-divider"></div>
                    <button class="dropdown-item text-danger" onclick="deleteTemplate({{ $template->id }})">
                      <i class="fas fa-trash mr-2"></i>Delete
                    </button>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <p class="card-text">
                  <strong>Subject:</strong><br>
                  <small class="text-muted">{{ Str::limit($template->subject, 60) }}</small>
                </p>
                <p class="card-text">
                  <strong>Preview:</strong><br>
                  <small class="text-muted">{{ Str::limit(strip_tags($template->body), 80) }}</small>
                </p>
              </div>
              <div class="card-footer bg-transparent">
                <small class="text-muted">
                  <i class="fas fa-calendar mr-1"></i>
                  Created {{ $template->created_at->diffForHumans() }}
                </small>
              </div>
            </div>
          </div>
        @empty
          <!-- Empty State -->
          <div class="col-12">
            <div class="card">
              <div class="card-body text-center py-5">
                <div class="mb-4">
                  <i class="fas fa-file-alt fa-4x text-muted"></i>
                </div>
                @if(request()->hasAny(['search', 'status', 'date_from', 'date_to']))
                  <h4 class="text-muted">No Templates Found</h4>
                  <p class="text-muted mb-4">No email templates match your current filters. Try adjusting your search criteria.</p>
                  <a href="{{ route('dashboard.email-templates.index') }}" class="btn btn-outline-primary mr-2">
                    <i class="fas fa-times mr-2"></i>
                    Clear Filters
                  </a>
                @else
                  <h4 class="text-muted">No Email Templates Yet</h4>
                  <p class="text-muted mb-4">Create your first email template to get started with quick email composition.</p>
                @endif
                <a href="{{ route('dashboard.email-templates.create') }}" class="btn btn-primary">
                  <i class="fas fa-plus mr-2"></i>
                  Create Your First Template
                </a>
              </div>
            </div>
          </div>
        @endforelse
      </div>

      <!-- Pagination -->
      @if($templates->hasPages())
        <div class="card-footer clearfix">
            @include('custom.enhanced-pagination', ['paginator' => $templates])
        </div>
      @endif

    </div>
  </section>
@endsection

@push('css')
  <style>
    /* Custom card styling */
    .card.border-primary {
      border-left: 4px solid #007bff !important;
    }

    .card.border-secondary {
      border-left: 4px solid #6c757d !important;
      opacity: 0.8;
    }

    /* Dropdown menu styling */
    .dropdown-menu {
      box-shadow: 0 0.25rem 0.75rem rgba(0, 0, 0, 0.1);
      border: none;
      border-radius: 0.5rem;
    }

    .dropdown-item {
      padding: 0.5rem 1rem;
      transition: all 0.2s ease;
    }

    .dropdown-item:hover {
      background-color: #f8f9fa;
      padding-left: 1.25rem;
    }

    .dropdown-item.text-danger:hover {
      background-color: #f8d7da;
      color: #721c24 !important;
    }

    /* Card hover effects */
    .card {
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      border: 1px solid #dee2e6;
    }

    .card:hover {
      transform: translateY(-2px);
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }

    /* Badge styling */
    .badge {
      font-size: 0.7em;
    }

    /* Empty state styling */
    .fa-4x {
      font-size: 4em;
    }

    /* Filter styling */
    #filtersSection {
      transition: all 0.3s ease;
    }

    .btn-group .btn {
      border-radius: 0;
    }

    .btn-group .btn:first-child {
      border-top-left-radius: 0.25rem;
      border-bottom-left-radius: 0.25rem;
    }

    .btn-group .btn:last-child {
      border-top-right-radius: 0.25rem;
      border-bottom-right-radius: 0.25rem;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
      }
      
      .btn-group {
        width: 100%;
      }
      
      .btn-group .btn {
        flex: 1;
      }
    }
  </style>
@endpush

@push('js')
  <script>
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
        
        // Toggle filters section
        $('#toggleFilters').on('click', function() {
            $('#filtersSection').slideToggle();
            const icon = $(this).find('i');
            icon.toggleClass('fa-filter fa-filter-circle-xmark');
        });
        
        // Auto-submit on per_page change
        $('#per_page').on('change', function() {
            $('#filtersForm').submit();
        });
        
        // Clear search on Escape key
        $('#search').on('keydown', function(e) {
            if (e.key === 'Escape') {
                $(this).val('');
                $('#filtersForm').submit();
            }
        });
        
        // Submit form on Enter in search field
        $('#search').on('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                $('#filtersForm').submit();
            }
        });
        
        // Debounced search (optional - for auto-search as user types)
        let searchTimeout;
        $('#search').on('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                // Uncomment the line below if you want auto-search
                // $('#filtersForm').submit();
            }, 500);
        });
    });

    // Complete EmailUtils helper object  newnewernewrew
    const EmailUtils = {
        showSuccess: function(message) {
            toastr.success(message, 'Success', {
                progressBar: true,
                timeOut: 5000
            });
        },
        
        showError: function(message) {
            toastr.error(message, 'Error', {
                progressBar: true,
                timeOut: 8000
            });
        },
        
        showWarning: function(message) {
            toastr.warning(message, 'Warning', {
                progressBar: true,
                timeOut: 6000
            });
        },
        
        showConfirm: function(title, text, confirmButtonText = 'Yes', cancelButtonText = 'Cancel') {
            // If you're using SweetAlert2
            if (typeof Swal !== 'undefined') {
                return Swal.fire({
                    title: title,
                    text: text,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: confirmButtonText,
                    cancelButtonText: cancelButtonText,
                    reverseButtons: true
                });
            }
            
            // If you're using Bootstrap Modal (fallback)
            return new Promise((resolve) => {
                if (confirm(text)) {
                    resolve({ isConfirmed: true });
                } else {
                    resolve({ isConfirmed: false });
                }
            });
        },
        
        isValidEmail: function(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }
    };

    // Duplicate template function
    function duplicateTemplate(templateId) {
        EmailUtils.showConfirm(
            'Duplicate Template?',
            'This will create a copy of this template that you can modify.',
            'Yes, duplicate it!'
        ).then((result) => {
            if (result.isConfirmed) {
                // Show loading state
                const originalText = event.target.innerHTML;
                event.target.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Duplicating...';
                event.target.disabled = true;

                $.ajax({
                    url: '{{ route("dashboard.email-templates.api.duplicate", ":id") }}'.replace(':id', templateId),
                    method: 'POST',
                    success: function(response) {
                        if (response.success) {
                            EmailUtils.showSuccess(response.message);
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        } else {
                            EmailUtils.showError(response.message);
                            // Restore button state
                            event.target.innerHTML = originalText;
                            event.target.disabled = false;
                        }
                    },
                    error: function(xhr) {
                        let message = 'Failed to duplicate template';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        EmailUtils.showError(message);
                        // Restore button state
                        event.target.innerHTML = originalText;
                        event.target.disabled = false;
                    }
                });
            }
        });
    }

    // Delete template function
    function deleteTemplate(templateId) {
        EmailUtils.showConfirm(
            'Delete Template?',
            'Are you sure you want to delete this template? This action cannot be undone.',
            'Yes, delete it!',
            'Cancel'
        ).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("dashboard.email-templates.destroy", ":id") }}'.replace(':id', templateId),
                    method: 'DELETE',
                    success: function(response) {
                        if (response.success) {
                            EmailUtils.showSuccess(response.message);
                            setTimeout(() => {
                                location.reload();
                            }, 1500);
                        } else {
                            EmailUtils.showError(response.message);
                        }
                    },
                    error: function(xhr) {
                        let message = 'Failed to delete template';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        EmailUtils.showError(message);
                    }
                });
            }
        });
    }

    // Quick use template function (optional - for future use)
    function useTemplate(templateId) {
        window.location.href = '{{ route("dashboard.emails.create") }}?template=' + templateId;
    }
  </script>
@endpush