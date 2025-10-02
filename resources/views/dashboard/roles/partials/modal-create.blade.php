{{-- resources/views/dashboard/roles/partials/modal-create.blade.php --}}
<div class="modal modal-blur fade" id="createRoleModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <form id="createRoleForm">
          @csrf
          <div class="modal-header">
            <h5 class="modal-title">{{ __('dashboard.roles.create.modal_title') }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          
          <div class="modal-body">
            <div class="row mb-3">
              <div class="col-lg-6">
                <label class="form-label required">{{ __('dashboard.roles.create.label') }}</label>
                <input type="text" name="label" class="form-control" placeholder="{{ __('dashboard.roles.create.label_placeholder') }}" required>
                <div class="invalid-feedback"></div>
                <small class="form-hint">{{ __('dashboard.roles.create.label_hint') }}</small>
              </div>
              
              <div class="col-lg-6">
                <label class="form-label required">{{ __('dashboard.roles.create.guard') }}</label>
                <select name="guard_name" class="form-select" required>
                  <option value="">{{ __('dashboard.roles.create.select_guard') }}</option>
                  @foreach($guards as $guard)
                    <option value="{{ $guard }}">{{ ucfirst($guard) }}</option>
                  @endforeach
                </select>
                <div class="invalid-feedback"></div>
              </div>
            </div>
  
            <div class="mb-3">
              <label class="form-label">{{ __('dashboard.roles.create.description') }}</label>
              <textarea name="description" class="form-control" rows="3" placeholder="{{ __('dashboard.roles.create.description_placeholder') }}"></textarea>
              <div class="invalid-feedback"></div>
            </div>
  
            <div class="mb-3">
              <label class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" checked>
                <span class="form-check-label">{{ __('dashboard.roles.create.is_active') }}</span>
              </label>
            </div>
  
            <div class="mb-3">
              <label class="form-label">{{ __('dashboard.roles.create.permissions') }}</label>
              <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                @if($permissions->isNotEmpty())
                  @foreach($permissions as $module => $modulePermissions)
                    <div class="mb-3">
                      <div class="d-flex align-items-center mb-2">
                        <label class="form-check form-check-inline mb-0">
                          <input class="form-check-input module-checkbox" type="checkbox" data-module="{{ $module }}">
                          <span class="form-check-label fw-bold">{{ ucfirst($module) }}</span>
                        </label>
                        <span class="badge bg-blue-lt ms-2">{{ $modulePermissions->count() }}</span>
                      </div>
                      <div class="row g-2 ms-4">
                        @foreach($modulePermissions as $permission)
                          <div class="col-md-6">
                            <label class="form-check">
                              <input class="form-check-input permission-checkbox" type="checkbox" name="permissions[]" value="{{ $permission->id }}" data-module="{{ $module }}">
                              <span class="form-check-label">
                                {{ $permission->label ?? $permission->name }}
                                @if($permission->description)
                                  <small class="text-muted d-block">{{ $permission->description }}</small>
                                @endif
                              </span>
                            </label>
                          </div>
                        @endforeach
                      </div>
                    </div>
                  @endforeach
                @else
                  <div class="alert alert-info mb-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                      <path d="M12 9h.01" />
                      <path d="M11 12h1v4h1" />
                    </svg>
                    <div>{{ __('dashboard.roles.create.no_permissions_available') }}</div>
                  </div>
                @endif
              </div>
            </div>
          </div>
          
          <div class="modal-footer">
            <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">
              {{ __('dashboard.roles.create.cancel') }}
            </button>
            <button type="submit" class="btn btn-primary ms-auto">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 5l0 14" />
                <path d="M5 12l14 0" />
              </svg>
              {{ __('dashboard.roles.create.submit') }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
  
  @push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const createRoleForm = document.getElementById('createRoleForm');
      const createRoleModal = document.getElementById('createRoleModal');
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
  
      // Module checkbox functionality
      document.querySelectorAll('#createRoleModal .module-checkbox').forEach(moduleCheckbox => {
        moduleCheckbox.addEventListener('change', function() {
          const module = this.dataset.module;
          const permissionCheckboxes = document.querySelectorAll(`#createRoleModal .permission-checkbox[data-module="${module}"]`);
          permissionCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
          });
        });
      });
  
      // Update module checkbox when individual permissions change
      document.querySelectorAll('#createRoleModal .permission-checkbox').forEach(permissionCheckbox => {
        permissionCheckbox.addEventListener('change', function() {
          const module = this.dataset.module;
          const moduleCheckbox = document.querySelector(`#createRoleModal .module-checkbox[data-module="${module}"]`);
          const modulePermissions = document.querySelectorAll(`#createRoleModal .permission-checkbox[data-module="${module}"]`);
          const checkedPermissions = document.querySelectorAll(`#createRoleModal .permission-checkbox[data-module="${module}"]:checked`);
          
          if (moduleCheckbox) {
            moduleCheckbox.checked = modulePermissions.length === checkedPermissions.length;
            moduleCheckbox.indeterminate = checkedPermissions.length > 0 && checkedPermissions.length < modulePermissions.length;
          }
        });
      });
  
      // Handle form submission
      createRoleForm?.addEventListener('submit', function(e) {
        e.preventDefault();
  
        // Clear previous errors
        document.querySelectorAll('#createRoleModal .is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('#createRoleModal .invalid-feedback').forEach(el => el.textContent = '');
  
        const formData = new FormData(this);
        const submitButton = this.querySelector('button[type="submit"]');
        const originalButtonText = submitButton.innerHTML;
        
        submitButton.disabled = true;
        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>{{ __("dashboard.roles.create.submitting") }}';
  
        fetch('{{ route("dashboard.roles.store") }}', {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
          },
          body: formData
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            Swal.fire({
              icon: 'success',
              title: '{{ __("dashboard.roles.create.success_title") }}',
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
          if (error.response && error.response.status === 422) {
            error.response.json().then(data => {
              // Display validation errors
              if (data.errors) {
                Object.keys(data.errors).forEach(key => {
                  const input = createRoleForm.querySelector(`[name="${key}"]`);
                  if (input) {
                    input.classList.add('is-invalid');
                    const feedback = input.parentElement.querySelector('.invalid-feedback');
                    if (feedback) {
                      feedback.textContent = data.errors[key][0];
                    }
                  }
                });
              }
              
              Swal.fire({
                icon: 'error',
                title: '{{ __("dashboard.roles.create.error_title") }}',
                text: data.message,
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true
              });
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: '{{ __("dashboard.roles.create.error_title") }}',
              text: error.message || '{{ __("dashboard.roles.create.error_message") }}',
              toast: true,
              position: 'top-end',
              showConfirmButton: false,
              timer: 5000,
              timerProgressBar: true
            });
          }
        })
        .finally(() => {
          submitButton.disabled = false;
          submitButton.innerHTML = originalButtonText;
        });
      });
  
      // Reset form when modal is closed
      if (createRoleModal) {
        createRoleModal.addEventListener('hidden.bs.modal', function() {
          createRoleForm.reset();
          document.querySelectorAll('#createRoleModal .is-invalid').forEach(el => el.classList.remove('is-invalid'));
          document.querySelectorAll('#createRoleModal .invalid-feedback').forEach(el => el.textContent = '');
          document.querySelectorAll('#createRoleModal .module-checkbox').forEach(cb => {
            cb.checked = false;
            cb.indeterminate = false;
          });
        });
      }
    });
  </script>
  @endpush