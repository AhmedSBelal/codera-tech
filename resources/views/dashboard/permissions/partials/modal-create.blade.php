<!-- resources/views/dashboard/permissions/partials/modal-create.blade.php -->
<div class="modal modal-blur fade" id="createPermissionModal" tabindex="-1" aria-labelledby="createPermissionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="createPermissionForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="createPermissionModalLabel">{{ __('dashboard.permissions.create.modal_title') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('dashboard.permissions.create.close_label') }}"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <!-- Label field (now first and required) -->
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.permissions.create.label_label') }}</label>
                            <input type="text" name="label" id="permissionLabel" class="form-control" placeholder="{{ __('dashboard.permissions.create.label_placeholder') }}" required>
                            <div class="invalid-feedback">{{ __('dashboard.permissions.create.label_invalid') }}</div>
                        </div>
                        
                        <!-- Auto-generated permission name (read-only preview) -->
                        <div class="col-md-6">
                            <label class="form-label">{{ __('dashboard.permissions.create.permission_name_label') }}</label>
                            <input type="text" id="permissionNamePreview" class="form-control" readonly disabled placeholder="{{ __('dashboard.permissions.create.auto_generated') }}">
                            <small class="form-hint">{{ __('dashboard.permissions.create.auto_generated_hint') }}</small>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.permissions.create.module_label') }}</label>
                            <select name="module" class="form-select" required>
                                <option value="">{{ __('dashboard.permissions.create.select_module') }}</option>
                                @foreach($modules as $module)
                                    <option value="{{ $module }}">{{ ucfirst($module) }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">{{ __('dashboard.permissions.create.module_invalid') }}</div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.permissions.create.guard_name_label') }}</label>
                            <select name="guard_name" class="form-select" required>
                                <option value="">{{ __('dashboard.permissions.create.select_guard') }}</option>
                                @foreach($guards as $guard)
                                    <option value="{{ $guard }}" @if($guard === 'web') selected @endif>{{ ucfirst($guard) }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback">{{ __('dashboard.permissions.create.guard_invalid') }}</div>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label">{{ __('dashboard.permissions.create.description_label') }}</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="{{ __('dashboard.permissions.create.description_placeholder') }}"></textarea>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-check form-switch">
                                <input type="checkbox" name="is_active" class="form-check-input" checked>
                                <span class="form-check-label">{{ __('dashboard.permissions.create.active_label') }}</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('dashboard.permissions.create.cancel_button') }}</button>
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M12 5l0 14" />
                            <path d="M5 12l14 0" />
                        </svg>
                        {{ __('dashboard.permissions.create.create_button') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
  </div>
  
  @push('js')
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        if (!csrfToken) {
            Swal.fire({
                icon: 'error',
                title: '{{ __("dashboard.permissions.create.error") }}',
                text: '{{ __("dashboard.permissions.create.csrf_not_found") }}',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true
            });
            return;
        }

        // Slug generation function
        function generateSlug(text) {
            return text
                .toString()
                .toLowerCase()
                .trim()
                .replace(/\s+/g, '-')           // Replace spaces with -
                .replace(/[^\w\-]+/g, '')       // Remove all non-word chars
                .replace(/\-\-+/g, '-')         // Replace multiple - with single -
                .replace(/^-+/, '')             // Trim - from start of text
                .replace(/-+$/, '');            // Trim - from end of text
        }

        // Auto-generate permission name from label
        const labelInput = document.getElementById('permissionLabel');
        const namePreview = document.getElementById('permissionNamePreview');
        
        if (labelInput && namePreview) {
            labelInput.addEventListener('input', function() {
                const slug = generateSlug(this.value);
                namePreview.value = slug || '{{ __("dashboard.permissions.create.auto_generated") }}';
            });
        }
  
        // Validate Form Inputs
        function validateForm(form) {
            const inputs = form.querySelectorAll('input[required]:not([disabled]), select[required], textarea[required]');
            let isValid = true;
            
            inputs.forEach(input => {
                const value = input.value.trim();
                let inputValid = true;
  
                if (!value) {
                    inputValid = false;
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
            
            // Clear the preview field
            if (namePreview) {
                namePreview.value = '';
            }
            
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
  
        // Create Permission
        const createForm = document.getElementById('createPermissionForm');
        if (createForm) {
            createForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                if (!validateForm(this)) {
                    Swal.fire({
                        icon: 'warning',
                        title: '{{ __("dashboard.permissions.create.validation_error") }}',
                        text: '{{ __("dashboard.permissions.create.validation_message") }}',
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 4000,
                        timerProgressBar: true
                    });
                    return;
                }
                
                const formData = new FormData(this);
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalBtnContent = submitBtn.innerHTML;
                
                submitBtn.disabled = true;
                submitBtn.classList.add('loading');
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>{{ __("dashboard.permissions.create.creating") }}';
                
                fetch('{{ route("dashboard.permissions.store") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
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
                        const modalElement = document.getElementById('createPermissionModal');
                        const closeButton = modalElement?.querySelector('[data-bs-dismiss="modal"]');
                        if (closeButton) {
                            closeButton.click();
                        }
                        
                        Swal.fire({
                            icon: 'success',
                            title: '{{ __("dashboard.permissions.create.success") }}',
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
                            title: '{{ __("dashboard.permissions.create.validation_error") }}',
                            text: data.message || '{{ __("dashboard.permissions.create.validation_error_message") }}',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 5000,
                            timerProgressBar: true
                        });
                    } else {
                        throw new Error(data.message || '{{ __("dashboard.permissions.create.failed_create") }}');
                    }
                })
                .catch(error => {
                    Swal.fire({
                        icon: 'error',
                        title: '{{ __("dashboard.permissions.create.error") }}',
                        text: error.message || '{{ __("dashboard.permissions.create.unexpected_error") }}',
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
  
        // Reset form when modal is hidden
        const createModal = document.getElementById('createPermissionModal');
        if (createModal) {
            createModal.addEventListener('hidden.bs.modal', function() {
                resetForm('createPermissionForm');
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
        .form-hint {
            color: var(--tblr-muted);
            font-size: 0.8125rem;
        }
        #permissionNamePreview {
            background-color: var(--tblr-bg-surface-secondary);
            cursor: not-allowed;
        }
    </style>
  @endpush