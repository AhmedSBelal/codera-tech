<!-- resources/views/dashboard/permissions/partials/modal-edit.blade.php -->
<div class="modal modal-blur fade" id="editPermissionModal" tabindex="-1" aria-labelledby="editPermissionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="editPermissionForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_permission_id">
                <div class="modal-header">
                    <h5 class="modal-title" id="editPermissionModalLabel">{{ __('dashboard.permissions.edit.modal_title') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('dashboard.permissions.edit.close_label') }}"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.permissions.edit.permission_name_label') }}</label>
                            <input type="text" name="name" id="edit_name" class="form-control" required pattern="[a-z0-9-]+">
                            <div class="invalid-feedback">{{ __('dashboard.permissions.edit.permission_name_invalid') }}</div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.permissions.edit.module_label') }}</label>
                            <input type="text" name="module" id="edit_module" class="form-control" required pattern="[a-z0-9-]+">
                            <div class="invalid-feedback">{{ __('dashboard.permissions.edit.module_invalid') }}</div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">{{ __('dashboard.permissions.edit.label_label') }}</label>
                            <input type="text" name="label" id="edit_label" class="form-control" placeholder="{{ __('dashboard.permissions.edit.label_placeholder') }}">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.permissions.edit.guard_name_label') }}</label>
                            <select name="guard_name" id="edit_guard_name" class="form-select" required>
                                <option value="web">{{ __('dashboard.permissions.edit.guard_web') }}</option>
                                <option value="api">{{ __('dashboard.permissions.edit.guard_api') }}</option>
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">{{ __('dashboard.permissions.edit.description_label') }}</label>
                            <textarea name="description" id="edit_description" class="form-control" rows="3" placeholder="{{ __('dashboard.permissions.edit.description_placeholder') }}"></textarea>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-check form-switch">
                                <input type="checkbox" name="is_active" id="edit_is_active" class="form-check-input">
                                <span class="form-check-label">{{ __('dashboard.permissions.edit.active_label') }}</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('dashboard.permissions.edit.cancel_button') }}</button>
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M5 12l5 5l10 -10" />
                        </svg>
                        {{ __('dashboard.permissions.edit.update_button') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Hidden trigger button for modal -->
<button type="button" class="d-none" id="editPermissionModalTrigger" data-bs-toggle="modal" data-bs-target="#editPermissionModal"></button>

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
      if (!csrfToken) {
          Swal.fire({
              icon: 'error',
              title: '{{ __("dashboard.permissions.edit.error") }}',
              text: '{{ __("dashboard.permissions.edit.csrf_not_found") }}',
              toast: true,
              position: 'top-end',
              showConfirmButton: false,
              timer: 5000,
              timerProgressBar: true
          });
          return;
      }

      // Validate Form Inputs
      function validateForm(form) {
          const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
          let isValid = true;
          
          inputs.forEach(input => {
              const value = input.value.trim();
              let inputValid = true;

              if (!value) {
                  inputValid = false;
              } else if (input.name === 'name' || input.name === 'module') {
                  if (!/^[a-z0-9-]+$/.test(value)) {
                      inputValid = false;
                  }
              }

              if (inputValid) {
                  input.classList.remove('is-invalid');
              } else {
                  input.classList.add('is-invalid');
                  isValid = false;
              }
          });
          
          return isValid;
      }

      // Reset Form
      function resetForm(formId) {
          const form = document.getElementById(formId);
          if (!form) return;
          
          form.reset();
          form.querySelectorAll('.is-invalid').forEach(input => {
              input.classList.remove('is-invalid');
          });
          
          // Remove dynamically added error messages
          form.querySelectorAll('.invalid-feedback').forEach(feedback => {
              if (!feedback.hasAttribute('data-original')) {
                  feedback.style.display = 'none';
              }
          });
      }

      // Display server validation errors
      function displayValidationErrors(errors) {
          Object.keys(errors).forEach(fieldName => {
              const input = document.querySelector(`[name="${fieldName}"]`);
              if (input) {
                  input.classList.add('is-invalid');
                  
                  let feedback = input.nextElementSibling;
                  if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                      feedback = document.createElement('div');
                      feedback.classList.add('invalid-feedback');
                      input.parentNode.insertBefore(feedback, input.nextSibling);
                  }
                  
                  feedback.textContent = Array.isArray(errors[fieldName]) 
                      ? errors[fieldName][0] 
                      : errors[fieldName];
                  feedback.style.display = 'block';
              }
          });
      }

      // Edit Permission (Load Data)
      window.editPermission = function(id) {
          fetch('{{ route("dashboard.permissions.edit", ":id") }}'.replace(':id', id), {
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
                  throw new Error(data.message || '{{ __("dashboard.permissions.edit.failed_load") }}');
              }
              
              const permission = data.permission || data;
              document.getElementById('edit_permission_id').value = permission.id;
              document.getElementById('edit_name').value = permission.name;
              document.getElementById('edit_module').value = permission.module;
              document.getElementById('edit_label').value = permission.label || '';
              document.getElementById('edit_guard_name').value = permission.guard_name;
              document.getElementById('edit_description').value = permission.description || '';
              document.getElementById('edit_is_active').checked = permission.is_active;
              
              // Open modal by clicking the hidden trigger button
              const triggerButton = document.getElementById('editPermissionModalTrigger');
              if (triggerButton) {
                  triggerButton.click();
              }
          })
          .catch(error => {
              Swal.fire({
                  icon: 'error',
                  title: '{{ __("dashboard.permissions.edit.error") }}',
                  text: error.message || '{{ __("dashboard.permissions.edit.unexpected_error") }}',
                  toast: true,
                  position: 'top-end',
                  showConfirmButton: false,
                  timer: 5000,
                  timerProgressBar: true
              });
          });
      };

      // Edit Permission (Update)
      const editForm = document.getElementById('editPermissionForm');
      if (editForm) {
          editForm.addEventListener('submit', function(e) {
              e.preventDefault();
              
              if (!validateForm(this)) {
                  Swal.fire({
                      icon: 'warning',
                      title: '{{ __("dashboard.permissions.edit.validation_error") }}',
                      text: '{{ __("dashboard.permissions.edit.validation_message") }}',
                      toast: true,
                      position: 'top-end',
                      showConfirmButton: false,
                      timer: 4000,
                      timerProgressBar: true
                  });
                  return;
              }
              
              const permissionId = document.getElementById('edit_permission_id').value;
              const formData = new FormData(this);
              const submitBtn = this.querySelector('button[type="submit"]');
              const originalBtnContent = submitBtn.innerHTML;
              
              submitBtn.disabled = true;
              submitBtn.classList.add('loading');
              submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __("dashboard.permissions.edit.updating") }}';
              
              fetch('{{ route("dashboard.permissions.update", ":id") }}'.replace(':id', permissionId), {
                  method: 'POST',
                  headers: {
                      'X-CSRF-TOKEN': csrfToken,
                      'Accept': 'application/json',
                      'X-HTTP-Method-Override': 'PUT'
                  },
                  body: formData
              })
              .then(response => {
                  return response.json().then(data => ({
                      status: response.status,
                      ok: response.ok,
                      data: data
                  }));
              })
              .then(({status, ok, data}) => {
                  if (ok && data.success) {
                      // Close modal by clicking the close button
                      const modalElement = document.getElementById('editPermissionModal');
                      const closeButton = modalElement?.querySelector('[data-bs-dismiss="modal"]');
                      if (closeButton) {
                          closeButton.click();
                      }
                      
                      Swal.fire({
                          icon: 'success',
                          title: '{{ __("dashboard.permissions.edit.success") }}',
                          text: data.message,
                          toast: true,
                          position: 'top-end',
                          showConfirmButton: false,
                          timer: 2000,
                          timerProgressBar: true
                      }).then(() => {
                          window.location.reload();
                      });
                  } else if (status === 422 && data.errors) {
                      displayValidationErrors(data.errors);
                      
                      Swal.fire({
                          icon: 'error',
                          title: '{{ __("dashboard.permissions.edit.validation_error") }}',
                          text: data.message || '{{ __("dashboard.permissions.edit.validation_error_message") }}',
                          toast: true,
                          position: 'top-end',
                          showConfirmButton: false,
                          timer: 5000,
                          timerProgressBar: true
                      });
                  } else {
                      throw new Error(data.message || '{{ __("dashboard.permissions.edit.failed_update") }}');
                  }
              })
              .catch(error => {
                  Swal.fire({
                      icon: 'error',
                      title: '{{ __("dashboard.permissions.edit.error") }}',
                      text: error.message || '{{ __("dashboard.permissions.edit.unexpected_error") }}',
                      toast: true,
                      position: 'top-end',
                      showConfirmButton: false,
                      timer: 5000,
                      timerProgressBar: true
                  });
              })
              .finally(() => {
                  submitBtn.disabled = false;
                  submitBtn.classList.remove('loading');
                  submitBtn.innerHTML = originalBtnContent;
              });
          });
      }

      // Reset edit form when modal is hidden
      const editModal = document.getElementById('editPermissionModal');
      if (editModal) {
          editModal.addEventListener('hidden.bs.modal', function() {
              resetForm('editPermissionForm');
          });
      }
  });
</script>
@endpush

@push('css')
  <style>
      .modal-blur .modal-content {
          background-color: var(--tblr-bg-surface);
          border: none;
      }
      .form-control.is-invalid {
          border-color: var(--tblr-danger);
      }
      .form-select.is-invalid {
          border-color: var(--tblr-danger);
      }
      .invalid-feedback {
          color: var(--tblr-danger);
          font-size: 0.875rem;
      }
      .btn.loading {
          pointer-events: none;
          opacity: 0.7;
      }
  </style>
@endpush