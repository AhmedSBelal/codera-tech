{{-- resources/views/dashboard/roles/partials/modal-edit.blade.php --}}
<div class="modal modal-blur fade" id="editRoleModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <form id="editRoleForm">
          @csrf
          @method('PUT')
          <input type="hidden" name="role_id" id="edit_role_id">
          
          <div class="modal-header">
            <h5 class="modal-title">{{ __('dashboard.roles.edit.modal_title') }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          
          <div class="modal-body">
            <!-- Loading State -->
            <div id="editRoleLoader" class="text-center py-5">
              <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">{{ __('dashboard.roles.edit.loading') }}</span>
              </div>
              <p class="text-muted mt-3">{{ __('dashboard.roles.edit.loading_data') }}</p>
            </div>
  
            <!-- Form Content -->
            <div id="editRoleContent" style="display: none;">
              <div class="row mb-3">
                <div class="col-lg-6">
                  <label class="form-label required">{{ __('dashboard.roles.edit.label') }}</label>
                  <input type="text" name="label" id="edit_label" class="form-control" placeholder="{{ __('dashboard.roles.edit.label_placeholder') }}" required>
                  <div class="invalid-feedback"></div>
                  <small class="form-hint">{{ __('dashboard.roles.edit.label_hint') }}</small>
                </div>
                
                <div class="col-lg-6">
                  <label class="form-label required">{{ __('dashboard.roles.edit.guard') }}</label>
                  <select name="guard_name" id="edit_guard_name" class="form-select" required>
                    <option value="">{{ __('dashboard.roles.edit.select_guard') }}</option>
                    @foreach($guards as $guard)
                      <option value="{{ $guard }}">{{ ucfirst($guard) }}</option>
                    @endforeach
                  </select>
                  <div class="invalid-feedback"></div>
                </div>
              </div>
  
              <div class="mb-3">
                <label class="form-label">{{ __('dashboard.roles.edit.description') }}</label>
                <textarea name="description" id="edit_description" class="form-control" rows="3" placeholder="{{ __('dashboard.roles.edit.description_placeholder') }}"></textarea>
                <div class="invalid-feedback"></div>
              </div>
  
              <div class="mb-3">
                <label class="form-check form-switch">
                  <input class="form-check-input" type="checkbox" name="is_active" id="edit_is_active">
                  <span class="form-check-label">{{ __('dashboard.roles.edit.is_active') }}</span>
                </label>
              </div>
  
              <div class="mb-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                  <label class="form-label mb-0">{{ __('dashboard.roles.edit.permissions') }}</label>
                  <div class="btn-list">
                    <button type="button" class="btn btn-sm btn-outline-primary" id="selectAllPermissions">
                      {{ __('dashboard.roles.edit.select_all') }}
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAllPermissions">
                      {{ __('dashboard.roles.edit.deselect_all') }}
                    </button>
                  </div>
                </div>
                
                <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                  @if($permissions->isNotEmpty())
                    @foreach($permissions as $module => $modulePermissions)
                      <div class="mb-3">
                        <div class="d-flex align-items-center mb-2">
                          <label class="form-check form-check-inline mb-0">
                            <input class="form-check-input module-checkbox-edit" type="checkbox" data-module="{{ $module }}">
                            <span class="form-check-label fw-bold">{{ ucfirst($module) }}</span>
                          </label>
                          <span class="badge bg-blue-lt ms-2">{{ $modulePermissions->count() }}</span>
                        </div>
                        <div class="row g-2 ms-4">
                          @foreach($modulePermissions as $permission)
                            <div class="col-md-6">
                              <label class="form-check">
                                <input class="form-check-input permission-checkbox-edit" type="checkbox" name="permissions[]" value="{{ $permission->id }}" data-module="{{ $module }}">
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
                      <div>{{ __('dashboard.roles.edit.no_permissions_available') }}</div>
                    </div>
                  @endif
                </div>
              </div>
            </div>
          </div>
          
          <div class="modal-footer">
            <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">
              {{ __('dashboard.roles.edit.cancel') }}
            </button>
            <button type="submit" class="btn btn-primary ms-auto" id="editRoleSubmitBtn" style="display: none;">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 12l5 5l10 -10" />
              </svg>
              {{ __('dashboard.roles.edit.submit') }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
  
  @push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const editRoleForm = document.getElementById('editRoleForm');
      const editRoleModal = document.getElementById('editRoleModal');
      const editRoleLoader = document.getElementById('editRoleLoader');
      const editRoleContent = document.getElementById('editRoleContent');
      const editRoleSubmitBtn = document.getElementById('editRoleSubmitBtn');
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
  
      // Module checkbox functionality for edit modal
      document.querySelectorAll('#editRoleModal .module-checkbox-edit').forEach(moduleCheckbox => {
        moduleCheckbox.addEventListener('change', function() {
          const module = this.dataset.module;
          const permissionCheckboxes = document.querySelectorAll(`#editRoleModal .permission-checkbox-edit[data-module="${module}"]`);
          permissionCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
          });
        });
      });
  
      // Update module checkbox when individual permissions change
      document.querySelectorAll('#editRoleModal .permission-checkbox-edit').forEach(permissionCheckbox => {
        permissionCheckbox.addEventListener('change', function() {
          updateModuleCheckbox(this.dataset.module);
        });
      });
  
      function updateModuleCheckbox(module) {
        const moduleCheckbox = document.querySelector(`#editRoleModal .module-checkbox-edit[data-module="${module}"]`);
        const modulePermissions = document.querySelectorAll(`#editRoleModal .permission-checkbox-edit[data-module="${module}"]`);
        const checkedPermissions = document.querySelectorAll(`#editRoleModal .permission-checkbox-edit[data-module="${module}"]:checked`);
        
        if (moduleCheckbox) {
          moduleCheckbox.checked = modulePermissions.length === checkedPermissions.length;
          moduleCheckbox.indeterminate = checkedPermissions.length > 0 && checkedPermissions.length < modulePermissions.length;
        }
      }
  
      // Select/Deselect all permissions
      document.getElementById('selectAllPermissions')?.addEventListener('click', function() {
        document.querySelectorAll('#editRoleModal .permission-checkbox-edit').forEach(checkbox => {
          checkbox.checked = true;
        });
        document.querySelectorAll('#editRoleModal .module-checkbox-edit').forEach(checkbox => {
          checkbox.checked = true;
          checkbox.indeterminate = false;
        });
      });
  
      document.getElementById('deselectAllPermissions')?.addEventListener('click', function() {
        document.querySelectorAll('#editRoleModal .permission-checkbox-edit').forEach(checkbox => {
          checkbox.checked = false;
        });
        document.querySelectorAll('#editRoleModal .module-checkbox-edit').forEach(checkbox => {
          checkbox.checked = false;
          checkbox.indeterminate = false;
        });
      });
  
      // Load role data when edit button is clicked
      document.querySelectorAll('[data-bs-target="#editRoleModal"]').forEach(button => {
        button.addEventListener('click', function() {
          const roleId = this.dataset.roleId;
          loadRoleData(roleId);
        });
      });
  
      function loadRoleData(roleId) {
        // Show loader, hide content
        editRoleLoader.style.display = 'block';
        editRoleContent.style.display = 'none';
        editRoleSubmitBtn.style.display = 'none';
  
        // Clear previous data
        editRoleForm.reset();
        document.querySelectorAll('#editRoleModal .permission-checkbox-edit').forEach(cb => cb.checked = false);
        document.querySelectorAll('#editRoleModal .module-checkbox-edit').forEach(cb => {
          cb.checked = false;
          cb.indeterminate = false;
        });
        document.querySelectorAll('#editRoleModal .is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('#editRoleModal .invalid-feedback').forEach(el => el.textContent = '');
  
        // Fetch role data
        fetch(`{{ route('dashboard.roles.index') }}/${roleId}`, {
          method: 'GET',
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken
          }
        })
        .then(response => {
          if (!response.ok) throw new Error('Failed to load role data');
          return response.json();
        })
        .then(data => {
          // Populate form fields
          document.getElementById('edit_role_id').value = data.id;
          document.getElementById('edit_label').value = data.label || data.name;
          document.getElementById('edit_guard_name').value = data.guard_name;
          document.getElementById('edit_description').value = data.description || '';
          document.getElementById('edit_is_active').checked = data.is_active;
  
          // Check permissions
          if (data.permissions && Array.isArray(data.permissions)) {
            data.permissions.forEach(permissionId => {
              const checkbox = document.querySelector(`#editRoleModal .permission-checkbox-edit[value="${permissionId}"]`);
              if (checkbox) {
                checkbox.checked = true;
                updateModuleCheckbox(checkbox.dataset.module);
              }
            });
          }
  
          // Show content, hide loader
          editRoleLoader.style.display = 'none';
          editRoleContent.style.display = 'block';
          editRoleSubmitBtn.style.display = 'inline-block';
        })
        .catch(error => {
          console.error('Error loading role:', error);
          Swal.fire({
            icon: 'error',
            title: '{{ __("dashboard.roles.edit.error_title") }}',
            text: error.message || '{{ __("dashboard.roles.edit.failed_to_load") }}',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true
          });
          
          // Close modal on error
          const modal = bootstrap.Modal.getInstance(editRoleModal);
          if (modal) modal.hide();
        });
      }
  
      // Handle form submission
      editRoleForm?.addEventListener('submit', function(e) {
        e.preventDefault();
  
        const roleId = document.getElementById('edit_role_id').value;
        if (!roleId) {
          Swal.fire({
            icon: 'error',
            title: '{{ __("dashboard.roles.edit.error_title") }}',
            text: '{{ __("dashboard.roles.edit.no_role_id") }}',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
          });
          return;
        }
  
        // Clear previous errors
        document.querySelectorAll('#editRoleModal .is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('#editRoleModal .invalid-feedback').forEach(el => el.textContent = '');
  
        const formData = new FormData(this);
        const submitButton = editRoleSubmitBtn;
        const originalButtonText = submitButton.innerHTML;
        
        submitButton.disabled = true;
        submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>{{ __("dashboard.roles.edit.submitting") }}';
  
        fetch(`{{ route('dashboard.roles.index') }}/${roleId}`, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
          },
          body: formData
        })
        .then(response => {
          if (!response.ok && response.status === 422) {
            return response.json().then(data => {
              throw { validation: true, data: data };
            });
          }
          if (!response.ok) throw new Error('Update failed');
          return response.json();
        })
        .then(data => {
          if (data.success) {
            Swal.fire({
              icon: 'success',
              title: '{{ __("dashboard.roles.edit.success_title") }}',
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
          if (error.validation) {
            // Display validation errors
            if (error.data.errors) {
              Object.keys(error.data.errors).forEach(key => {
                const input = editRoleForm.querySelector(`[name="${key}"]`);
                if (input) {
                  input.classList.add('is-invalid');
                  const feedback = input.parentElement.querySelector('.invalid-feedback');
                  if (feedback) {
                    feedback.textContent = error.data.errors[key][0];
                  }
                }
              });
            }
            
            Swal.fire({
              icon: 'error',
              title: '{{ __("dashboard.roles.edit.validation_error") }}',
              text: error.data.message || '{{ __("dashboard.roles.edit.check_form") }}',
              toast: true,
              position: 'top-end',
              showConfirmButton: false,
              timer: 5000,
              timerProgressBar: true
            });
          } else {
            Swal.fire({
              icon: 'error',
              title: '{{ __("dashboard.roles.edit.error_title") }}',
              text: error.message || '{{ __("dashboard.roles.edit.error_message") }}',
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
      if (editRoleModal) {
        editRoleModal.addEventListener('hidden.bs.modal', function() {
          editRoleForm.reset();
          editRoleLoader.style.display = 'block';
          editRoleContent.style.display = 'none';
          editRoleSubmitBtn.style.display = 'none';
          document.querySelectorAll('#editRoleModal .is-invalid').forEach(el => el.classList.remove('is-invalid'));
          document.querySelectorAll('#editRoleModal .invalid-feedback').forEach(el => el.textContent = '');
          document.querySelectorAll('#editRoleModal .permission-checkbox-edit').forEach(cb => cb.checked = false);
          document.querySelectorAll('#editRoleModal .module-checkbox-edit').forEach(cb => {
            cb.checked = false;
            cb.indeterminate = false;
          });
        });
      }
    });
  </script>
  @endpush