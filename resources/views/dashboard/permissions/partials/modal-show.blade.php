<!-- resources/views/dashboard/permissions/partials/modal-show.blade.php -->
<div class="modal modal-blur fade" id="viewPermissionModal" tabindex="-1" aria-labelledby="viewPermissionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewPermissionModalLabel">{{ __('dashboard.permissions.show.modal_title') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('dashboard.permissions.show.close_label') }}"></button>
            </div>
            <div class="modal-body" id="viewPermissionContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">{{ __('dashboard.permissions.show.loading') }}</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('dashboard.permissions.show.close_label') }}</button>
            </div>
        </div>
    </div>
  </div>
  
  <!-- Hidden trigger button for modal -->
  <button type="button" class="d-none" id="viewPermissionModalTrigger" data-bs-toggle="modal" data-bs-target="#viewPermissionModal"></button>
  
  @push('js')
    <script>
      document.addEventListener('DOMContentLoaded', function() {
          const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
          if (!csrfToken) {
              Swal.fire({
                  icon: 'error',
                  title: '{{ __("dashboard.permissions.show.error") }}',
                  text: '{{ __("dashboard.permissions.show.csrf_not_found") }}',
                  toast: true,
                  position: 'top-end',
                  showConfirmButton: false,
                  timer: 5000,
                  timerProgressBar: true
              });
              return;
          }
  
          // Utility function to escape HTML
          function escapeHtml(str) {
              if (!str) return '';
              const div = document.createElement('div');
              div.textContent = str;
              return div.innerHTML;
          }
  
          // Utility function to format dates
          function formatDate(dateStr) {
              if (!dateStr) return '-';
              try {
                  return new Date(dateStr).toLocaleString('{{ app()->getLocale() }}', {
                      year: 'numeric',
                      month: 'short',
                      day: '2-digit',
                      hour: '2-digit',
                      minute: '2-digit'
                  });
              } catch (e) {
                  return dateStr;
              }
          }
  
          // View Permission Details
          window.viewPermission = function(id) {
              // Reset to loading state
              const contentElement = document.getElementById('viewPermissionContent');
              contentElement.innerHTML = `
                  <div class="text-center py-4">
                      <div class="spinner-border text-primary" role="status">
                          <span class="visually-hidden">{{ __('dashboard.permissions.show.loading') }}</span>
                      </div>
                  </div>
              `;
  
              // Open modal by clicking the hidden trigger button
              const triggerButton = document.getElementById('viewPermissionModalTrigger');
              if (triggerButton) {
                  triggerButton.click();
              }
  
              fetch('{{ route("dashboard.permissions.show", ":id") }}'.replace(':id', id), {
                  headers: {
                      'Accept': 'application/json'
                  }
              })
              .then(response => {
                  return response.json().then(data => ({
                      status: response.status,
                      ok: response.ok,
                      data: data
                  }));
              })
              .then(({status, ok, data}) => {
                  if (!ok) {
                      throw new Error(data.message || '{{ __("dashboard.permissions.show.failed_load") }}');
                  }
  
                  const permission = data.permission || data;
                  const content = `
                      <div class="row g-3">
                          <div class="col-md-6">
                              <label class="form-label text-muted">{{ __('dashboard.permissions.show.permission_name') }}</label>
                              <div class="fw-bold"><code class="text-primary">${escapeHtml(permission.name)}</code></div>
                          </div>
                          <div class="col-md-6">
                              <label class="form-label text-muted">{{ __('dashboard.permissions.show.module') }}</label>
                              <div class="fw-bold">
                                  {{--<span class="badge bg-azure-lt">${escapeHtml(permission.module.charAt(0).toUpperCase() + permission.module.slice(1))}</span> --}}
                                  <span class="badge bg-primary-lt text-primary" style="border: 1px solid rgba(var(--tblr-primary-rgb), 0.2);">${escapeHtml(permission.module.charAt(0).toUpperCase() + permission.module.slice(1))}</span>
                              </div>
                          </div>
                          <div class="col-md-6">
                              <label class="form-label text-muted">{{ __('dashboard.permissions.show.label') }}</label>
                              <div class="fw-bold">${permission.label ? escapeHtml(permission.label) : '-'}</div>
                          </div>
                          <div class="col-md-6">
                              <label class="form-label text-muted">{{ __('dashboard.permissions.show.guard_name') }}</label>
                              <div class="fw-bold">
                                  <span class="badge bg-blue-lt text-blue" style="border: 1px solid rgba(var(--tblr-blue-rgb), 0.2);">${escapeHtml(permission.guard_name)}</span>
                              </div>
                          </div>
                          <div class="col-md-6">
                              <label class="form-label text-muted">{{ __('dashboard.permissions.show.status') }}</label>
                              <div class="fw-bold">
                                      ${permission.is_active 
                                        ? '<span class="badge bg-green-lt text-green" style="border: 1px solid rgba(var(--tblr-success-rgb), 0.2);">{{ __("dashboard.permissions.show.active") }}</span>' 
                                        : '<span class="badge bg-secondary-lt text-secondary" style="border: 1px solid rgba(var(--tblr-secondary-rgb), 0.2);">{{ __("dashboard.permissions.show.inactive") }}</span>'}
                              </div>
                          </div>
                          <div class="col-md-6">
                              <label class="form-label text-muted">{{ __('dashboard.permissions.show.created_at') }}</label>
                              <div class="fw-bold">${formatDate(permission.created_at)}</div>
                          </div>
                          ${permission.updated_at ? `
                              <div class="col-md-6">
                                  <label class="form-label text-muted">{{ __('dashboard.permissions.show.updated_at') }}</label>
                                  <div class="fw-bold">${formatDate(permission.updated_at)}</div>
                              </div>
                          ` : ''}
                          ${permission.description ? `
                              <div class="col-12">
                                  <label class="form-label text-muted">{{ __('dashboard.permissions.show.description') }}</label>
                                  <div class="fw-bold">${escapeHtml(permission.description)}</div>
                              </div>
                          ` : ''}
                      </div>
                  `;
                  
                  contentElement.innerHTML = content;
              })
              .catch(error => {
                  // Close modal by clicking the close button - EXACTLY like create modal
                  const modalElement = document.getElementById('viewPermissionModal');
                  const closeButton = modalElement?.querySelector('[data-bs-dismiss="modal"]');
                  if (closeButton) {
                      closeButton.click();
                  }
                  
                  Swal.fire({
                      icon: 'error',
                      title: '{{ __("dashboard.permissions.show.error") }}',
                      text: error.message || '{{ __("dashboard.permissions.show.unexpected_error") }}',
                      toast: true,
                      position: 'top-end',
                      showConfirmButton: false,
                      timer: 5000,
                      timerProgressBar: true
                  });
              });
          };
      });
    </script>
  @endpush
  
  @push('css')
    <style>
        .modal-blur .modal-content {
            background-color: var(--tblr-bg-surface);
            border: none;
        }
    </style>
  @endpush