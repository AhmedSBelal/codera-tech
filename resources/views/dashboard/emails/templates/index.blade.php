{{-- resources/views/dashboard/emails/templates/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.emails.templates.index.email_templates'))
@section('page-pretitle', __('dashboard.emails.templates.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.email-templates.create') }}" class="btn btn-primary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M12 5l0 14" />
      <path d="M5 12l14 0" />
    </svg>
    {{ __('dashboard.emails.templates.index.create_template') }}
  </a>
@endsection

@push('css')
  <style>
    .template-actions {
      opacity: 0;
      transition: opacity 0.2s;
    }
    
    tr:hover .template-actions {
      opacity: 1;
    }
    
    .badge-status {
      min-width: 70px;
    }
    
    .table-responsive {
      min-height: 400px;
    }
    
    .filter-card {
      position: sticky;
      top: 0;
      z-index: 10;
    }
  </style>
@endpush

@section('content')
  <!-- Filters Card -->
  <div class="card filter-card mb-3">
    <div class="card-body">
      <form method="GET" action="{{ route('dashboard.email-templates.index') }}" id="filterForm">
        <div class="row g-3">
          <!-- Search -->
          <div class="col-md-4">
            <label class="form-label">{{ __('dashboard.emails.templates.index.search') }}</label>
            <input type="text" name="search" class="form-control" placeholder="{{ __('dashboard.emails.templates.index.search_templates') }}" value="{{ request('search') }}">
          </div>

          <!-- Status Filter -->
          <div class="col-md-3">
            <label class="form-label">{{ __('dashboard.emails.templates.index.status') }}</label>
            <select name="status" class="form-select">
              <option value="">{{ __('dashboard.emails.templates.index.all_templates') }} ({{ $filterCounts['total'] }})</option>
              <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                {{ __('dashboard.emails.templates.index.active') }} ({{ $filterCounts['active'] }})
              </option>
              <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                {{ __('dashboard.emails.templates.index.inactive') }} ({{ $filterCounts['inactive'] }})
              </option>
            </select>
          </div>

          <!-- Date From -->
          <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.emails.templates.index.date_from') }}</label>
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
          </div>

          <!-- Date To -->
          <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.emails.templates.index.date_to') }}</label>
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
          </div>

          <!-- Filter Actions -->
          <div class="col-md-1 d-flex align-items-end">
            <div class="btn-list w-100">
              <button type="submit" class="btn btn-primary w-100" title="{{ __('dashboard.emails.templates.index.apply_filters') }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                  <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                  <path d="M21 21l-6 -6" />
                </svg>
              </button>
            </div>
          </div>
        </div>

        <!-- Advanced Filters Row -->
        <div class="row g-3 mt-2">
          <!-- Sort By -->
          <div class="col-md-3">
            <label class="form-label">{{ __('dashboard.emails.templates.index.sort_by') }}</label>
            <select name="sort_by" class="form-select">
              <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>{{ __('dashboard.emails.templates.index.created_date') }}</option>
              <option value="updated_at" {{ request('sort_by') === 'updated_at' ? 'selected' : '' }}>{{ __('dashboard.emails.templates.index.updated_date') }}</option>
              <option value="name" {{ request('sort_by') === 'name' ? 'selected' : '' }}>{{ __('dashboard.emails.templates.index.name') }}</option>
              <option value="subject" {{ request('sort_by') === 'subject' ? 'selected' : '' }}>{{ __('dashboard.emails.templates.index.subject') }}</option>
            </select>
          </div>

          <!-- Sort Order -->
          <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.emails.templates.index.order') }}</label>
            <select name="sort_order" class="form-select">
              <option value="desc" {{ request('sort_order') === 'desc' ? 'selected' : '' }}>{{ __('dashboard.emails.templates.index.descending') }}</option>
              <option value="asc" {{ request('sort_order') === 'asc' ? 'selected' : '' }}>{{ __('dashboard.emails.templates.index.ascending') }}</option>
            </select>
          </div>

          <!-- Per Page -->
          <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.emails.templates.index.per_page') }}</label>
            <select name="per_page" class="form-select">
              <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
              <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
              <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
              <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
            </select>
          </div>

          <!-- Clear Filters -->
          <div class="col-md-5 d-flex align-items-end justify-content-end">
            <a href="{{ route('dashboard.email-templates.index') }}" class="btn btn-outline-secondary">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M18 6l-12 12" />
                <path d="M6 6l12 12" />
              </svg>
              {{ __('dashboard.emails.templates.index.clear_filters') }}
            </a>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Templates Table -->
  <div class="card">
    <div class="card-header">
      <h3 class="card-title">{{ __('dashboard.emails.templates.index.email_templates_list') }}</h3>
      <div class="card-actions">
        <span class="text-muted">{{ __('dashboard.emails.templates.index.total') }}: {{ $templates->total() }}</span>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-vcenter card-table table-striped">
        <thead>
          <tr>
            <th>{{ __('dashboard.emails.templates.index.name') }}</th>
            <th>{{ __('dashboard.emails.templates.index.subject') }}</th>
            <th>{{ __('dashboard.emails.templates.index.status') }}</th>
            <th>{{ __('dashboard.emails.templates.index.created_by') }}</th>
            <th>{{ __('dashboard.emails.templates.index.created_at') }}</th>
            <th>{{ __('dashboard.emails.templates.index.updated_at') }}</th>
            <th class="w-1">{{ __('dashboard.emails.templates.index.actions') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse($templates as $template)
          <tr>
            <!-- Name -->
            <td>
              <div class="d-flex align-items-center">
                <div>
                  <strong>{{ $template->name }}</strong>
                </div>
              </div>
            </td>

            <!-- Subject -->
            <td>
              <div class="text-muted" title="{{ $template->subject }}">
                {{ Str::limit($template->subject, 50) }}
              </div>
            </td>

            <!-- Status -->
            <td>
              @if($template->is_active)
                <span class="badge bg-success badge-status">{{ __('dashboard.emails.templates.index.active') }}</span>
              @else
                <span class="badge bg-secondary badge-status">{{ __('dashboard.emails.templates.index.inactive') }}</span>
              @endif
            </td>

            <!-- Created By -->
            <td>
              <div class="text-muted">
                {{ $template->createdBy->name ?? __('dashboard.emails.templates.index.unknown') }}
              </div>
            </td>

            <!-- Created At -->
            <td>
              <div class="text-muted" title="{{ $template->created_at }}">
                {{ $template->created_at->format('Y-m-d') }}
              </div>
            </td>

            <!-- Updated At -->
            <td>
              <div class="text-muted" title="{{ $template->updated_at }}">
                {{ $template->updated_at->diffForHumans() }}
              </div>
            </td>

            <!-- Actions -->
            <td>
              <div class="btn-list template-actions">
                <!-- View -->
                <a href="{{ route('dashboard.email-templates.show', $template->id) }}" 
                  class="btn btn-sm btn-icon btn-ghost-primary" 
                  title="{{ __('dashboard.emails.templates.index.view') }}">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                    <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                  </svg>
                </a>

                <!-- Edit -->
                <a href="{{ route('dashboard.email-templates.edit', $template->id) }}" 
                  class="btn btn-sm btn-icon btn-ghost-info" 
                  title="{{ __('dashboard.emails.templates.index.edit') }}">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                    <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                    <path d="M16 5l3 3" />
                  </svg>
                </a>

                <!-- Duplicate -->
                <button type="button" 
                        class="btn btn-sm btn-icon btn-ghost-secondary duplicate-btn" 
                        data-template-id="{{ $template->id }}"
                        title="{{ __('dashboard.emails.templates.index.duplicate') }}">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <rect x="8" y="8" width="12" height="12" rx="2" />
                    <path d="M16 8v-2a2 2 0 0 0 -2 -2h-8a2 2 0 0 0 -2 2v8a2 2 0 0 0 2 2h2" />
                  </svg>
                </button>

                <!-- Delete -->
                <button type="button" 
                        class="btn btn-sm btn-icon btn-ghost-danger delete-btn" 
                        data-template-id="{{ $template->id }}"
                        data-template-name="{{ $template->name }}"
                        title="{{ __('dashboard.emails.templates.index.delete') }}">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M4 7l16 0" />
                    <path d="M10 11l0 6" />
                    <path d="M14 11l0 6" />
                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                  </svg>
                </button>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center py-5">
              <div class="empty">
                <div class="empty-icon">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                    <path d="M3 7l9 6l9 -6" />
                  </svg>
                </div>
                <p class="empty-title">{{ __('dashboard.emails.templates.index.no_email_templates_found') }}</p>
                <p class="empty-subtitle text-muted">
                  {{ __('dashboard.emails.templates.index.create_first_template') }}
                </p>
                <div class="empty-action">
                  <a href="{{ route('dashboard.email-templates.create') }}" class="btn btn-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M12 5l0 14" />
                      <path d="M5 12l14 0" />
                    </svg>
                    {{ __('dashboard.emails.templates.index.create_template') }}
                  </a>
                </div>
              </div>
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($templates->hasPages())
    <div class="card-footer d-flex align-items-center">
      <p class="m-0 text-muted">
        {{ __('dashboard.emails.templates.index.showing') }} 
        <span>{{ $templates->firstItem() }}</span> 
        {{ __('dashboard.emails.templates.index.to') }} 
        <span>{{ $templates->lastItem() }}</span> 
        {{ __('dashboard.emails.templates.index.of') }} 
        <span>{{ $templates->total() }}</span> 
        {{ __('dashboard.emails.templates.index.entries') }}
      </p>
      <div class="ms-auto">
        {{ $templates->links() }}
      </div>
    </div>
    @endif
  </div>
@endsection

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // CSRF Token
      const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

      // Delete Template
      document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function() {
          const templateId = this.dataset.templateId;
          const templateName = this.dataset.templateName;

          Swal.fire({
            title: '{{ __('dashboard.emails.templates.index.are_you_sure') }}',
            html: `{{ __('dashboard.emails.templates.index.delete_confirmation') }} <strong>${templateName}</strong>. {{ __('dashboard.emails.templates.index.action_cannot_be_undone') }}`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d63939',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '{{ __('dashboard.emails.templates.index.yes_delete_it') }}',
            cancelButtonText: '{{ __('dashboard.emails.templates.index.cancel') }}'
          }).then((result) => {
            if (result.isConfirmed) {
              // Show loading state
              button.disabled = true;
              button.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

              fetch(`/dashboard/email-templates/${templateId}`, {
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
                    title: '{{ __('dashboard.emails.templates.index.deleted') }}',
                    text: data.message,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                  }).then(() => {
                    window.location.reload();
                  });
                } else {
                  throw new Error(data.message);
                }
              })
              .catch(error => {
                button.disabled = false;
                button.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>';
                
                Swal.fire({
                  icon: 'error',
                  title: '{{ __('dashboard.emails.templates.index.error') }}',
                  text: error.message || '{{ __('dashboard.emails.templates.index.failed_to_delete_template') }}',
                  confirmButtonText: '{{ __('dashboard.emails.templates.index.ok') }}'
                });
              });
            }
          });
        });
      });

      // Duplicate Template
      document.querySelectorAll('.duplicate-btn').forEach(button => {
        button.addEventListener('click', function() {
          const templateId = this.dataset.templateId;
          
          // Show loading state
          button.disabled = true;
          const originalHTML = button.innerHTML;
          button.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

          fetch(`/dashboard/email-templates/api/duplicate/${templateId}`, {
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
                title: '{{ __('dashboard.emails.templates.index.success') }}',
                text: data.message,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
              }).then(() => {
                window.location.reload();
              });
            } else {
              throw new Error(data.message);
            }
          })
          .catch(error => {
            button.disabled = false;
            button.innerHTML = originalHTML;
            
            Swal.fire({
              icon: 'error',
              title: '{{ __('dashboard.emails.templates.index.error') }}',
              text: error.message || '{{ __('dashboard.emails.templates.index.failed_to_duplicate_template') }}',
              confirmButtonText: '{{ __('dashboard.emails.templates.index.ok') }}'
            });
          });
        });
      });

      // Auto-submit form on select change
      document.querySelectorAll('#filterForm select').forEach(select => {
        select.addEventListener('change', function() {
          document.getElementById('filterForm').submit();
        });
      });
    });
  </script>
@endpush