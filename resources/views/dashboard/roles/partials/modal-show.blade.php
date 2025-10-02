{{-- resources/views/dashboard/roles/partials/modal-show.blade.php --}}
<div class="modal modal-blur fade" id="viewRoleModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">{{ __('dashboard.roles.view.modal_title') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        
        <div class="modal-body">
          <!-- Loading State -->
          <div id="viewRoleLoader" class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">{{ __('dashboard.roles.view.loading') }}</span>
            </div>
            <p class="text-muted mt-3">{{ __('dashboard.roles.view.loading_data') }}</p>
          </div>
  
          <!-- Content -->
          <div id="viewRoleContent" style="display: none;">
            <!-- Role Information -->
            <div class="card mb-3">
              <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.roles.view.role_information') }}</h3>
              </div>
              <div class="card-body">
                <div class="row mb-3">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label text-muted">{{ __('dashboard.roles.view.label') }}</label>
                      <div class="fw-bold" id="view_label">-</div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label text-muted">{{ __('dashboard.roles.view.name') }}</label>
                      <div class="fw-bold" id="view_name">-</div>
                    </div>
                  </div>
                </div>
  
                <div class="row mb-3">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label text-secondary small">{{ __('dashboard.roles.view.guard') }}</label>
                      <div id="view_guard">-</div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label text-secondary small">{{ __('dashboard.roles.view.status') }}</label>
                      <div id="view_status">-</div>
                    </div>
                  </div>
                </div>
  
                <div class="mb-3">
                  <label class="form-label text-muted">{{ __('dashboard.roles.view.description') }}</label>
                  <div id="view_description" class="text-muted">{{ __('dashboard.roles.view.no_description') }}</div>
                </div>
  
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label text-muted">{{ __('dashboard.roles.view.created_at') }}</label>
                      <div id="view_created_at">-</div>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label text-muted">{{ __('dashboard.roles.view.updated_at') }}</label>
                      <div id="view_updated_at">-</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
  
            <!-- Statistics -->
            <div class="row mb-3">
              <div class="col-md-6">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">{{ __('dashboard.roles.view.total_permissions') }}</div>
                    </div>
                    <div class="h1 mb-0 text-primary" id="view_permissions_count">0</div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="card">
                  <div class="card-body">
                    <div class="d-flex align-items-center">
                      <div class="subheader">{{ __('dashboard.roles.view.total_users') }}</div>
                    </div>
                    <div class="h1 mb-0 text-primary" id="view_users_count">0</div>
                  </div>
                </div>
              </div>
            </div>
  
            <!-- Permissions -->
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.roles.view.assigned_permissions') }}</h3>
                <div class="ms-auto">
                  <span class="badge badge-outline text-primary" id="view_permissions_badge">
                  0 {{ __('dashboard.roles.view.permissions') }}
                </span>
                </div>
                
              </div>
              <div class="card-body">
                <div id="view_permissions_list">
                  <div class="alert alert-info mb-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                      <path d="M12 9h.01" />
                      <path d="M11 12h1v4h1" />
                    </svg>
                    <div>{{ __('dashboard.roles.view.no_permissions') }}</div>
                  </div>
                </div>
              </div>
            </div>
  
            <!-- Users with this role -->
            <div class="card mt-3" id="view_users_card" style="display: none;">
              <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.roles.view.users_with_role') }}</h3>
              </div>
              <div class="card-body">
                <div id="view_users_list"></div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">
            {{ __('dashboard.roles.view.close') }}
          </button>
          <button type="button" class="btn btn-primary" id="editFromViewBtn" style="display: none;">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
              <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
              <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
              <path d="M16 5l3 3" />
            </svg>
            {{ __('dashboard.roles.view.edit_role') }}
          </button>
        </div>
      </div>
    </div>
  </div>
  
  @push('css')
    <style>
      /* Dark mode enhancements for role view modal */
      [data-bs-theme="dark"] #viewRoleModal .card {
        background-color: var(--tblr-bg-surface);
      }

      [data-bs-theme="dark"] #viewRoleModal .badge {
        border: 1px solid rgba(255, 255, 255, 0.1);
      }

      [data-bs-theme="dark"] #viewRoleModal .text-muted {
        color: var(--tblr-secondary) !important;
      }

      [data-bs-theme="dark"] #viewRoleModal .list-group-item {
        background-color: transparent;
        border-color: var(--tblr-border-color);
      }
    </style>
  @endpush

  @push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const viewRoleModal = document.getElementById('viewRoleModal');
      const viewRoleLoader = document.getElementById('viewRoleLoader');
      const viewRoleContent = document.getElementById('viewRoleContent');
      const editFromViewBtn = document.getElementById('editFromViewBtn');
      const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
      let currentRoleId = null;
  
      // Load role data when view button is clicked
      document.querySelectorAll('[data-bs-target="#viewRoleModal"]').forEach(button => {
        button.addEventListener('click', function() {
          const roleId = this.dataset.roleId;
          currentRoleId = roleId;
          loadRoleData(roleId);
        });
      });
  
      function loadRoleData(roleId) {
        // Show loader, hide content
        viewRoleLoader.style.display = 'block';
        viewRoleContent.style.display = 'none';
        editFromViewBtn.style.display = 'none';
  
        // Fetch role data with extended information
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
          // Populate basic information
          document.getElementById('view_label').textContent = data.label || data.name;
          document.getElementById('view_name').textContent = data.name;
          document.getElementById('view_guard').innerHTML = `<span class="badge badge-outline text-blue">${data.guard_name ? data.guard_name.charAt(0).toUpperCase() + data.guard_name.slice(1) : '-'}</span>`;

          
          const statusBadge = data.is_active 
            ? '<span class="badge badge-outline text-green"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-check" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M9 12l2 2l4 -4" /></svg> {{ __("dashboard.roles.view.active") }}</span>' 
            : '<span class="badge badge-outline text-red"><svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-x" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M10 10l4 4m0 -4l-4 4" /></svg> {{ __("dashboard.roles.view.inactive") }}</span>';
          document.getElementById('view_status').innerHTML = statusBadge;
  
          // Description
          const descElement = document.getElementById('view_description');
          if (data.description) {
            descElement.textContent = data.description;
            descElement.classList.remove('text-muted');
          } else {
            descElement.textContent = '{{ __("dashboard.roles.view.no_description") }}';
            descElement.classList.add('text-muted');
          }
  
          // Dates
          document.getElementById('view_created_at').textContent = data.created_at ? formatDate(data.created_at) : '-';
          document.getElementById('view_updated_at').textContent = data.updated_at ? formatDate(data.updated_at) : '-';
  
          // Statistics
          document.getElementById('view_permissions_count').textContent = data.permissions_count || data.permissions?.length || 0;
          document.getElementById('view_users_count').textContent = data.users_count || 0;
          document.getElementById('view_permissions_badge').innerHTML = `<span class="text-primary fw-semibold">${data.permissions_count || data.permissions?.length || 0} {{ __("dashboard.roles.view.permissions") }}</span>`;
  
          // Display permissions grouped by module
          displayPermissions(data.permissions_detailed || []);
  
          // Display users if available
          if (data.users && data.users.length > 0) {
            displayUsers(data.users);
          }
  
          // Show content, hide loader
          viewRoleLoader.style.display = 'none';
          viewRoleContent.style.display = 'block';
          editFromViewBtn.style.display = 'inline-block';
        })
        .catch(error => {
          console.error('Error loading role:', error);
          Swal.fire({
            icon: 'error',
            title: '{{ __("dashboard.roles.view.error_title") }}',
            text: error.message || '{{ __("dashboard.roles.view.failed_to_load") }}',
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 5000,
            timerProgressBar: true
          });
          
          // Close modal on error
          const modal = bootstrap.Modal.getInstance(viewRoleModal);
          if (modal) modal.hide();
        });
      }
  
      function displayPermissions(permissions) {
        const permissionsList = document.getElementById('view_permissions_list');
        
        if (!permissions || permissions.length === 0) {
          permissionsList.innerHTML = `
            <div class="alert alert-info mb-0">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                <path d="M12 9h.01" />
                <path d="M11 12h1v4h1" />
              </svg>
              <div>{{ __('dashboard.roles.view.no_permissions') }}</div>
            </div>
          `;
          return;
        }
  
        // Group permissions by module
        const groupedPermissions = permissions.reduce((acc, permission) => {
          const module = permission.module || 'Other';
          if (!acc[module]) {
            acc[module] = [];
          }
          acc[module].push(permission);
          return acc;
        }, {});
  
        let html = '';
        Object.keys(groupedPermissions).sort().forEach(module => {
          html += `
            <div class="mb-3">
              <div class="d-flex align-items-center mb-2">
                <span class="fw-bold text-primary">${module.charAt(0).toUpperCase() + module.slice(1)}</span>
                <span class="badge bg-primary-lt text-primary ms-2">${groupedPermissions[module].length}</span>
              </div>
              <div class="row g-2 ms-3">
          `;
          
          groupedPermissions[module].forEach(permission => {
            html += `
              <div class="col-md-6">
                <div class="d-flex align-items-start">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success me-2 mt-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon text-green me-2 mt-1" width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M5 12l5 5l10 -10" />
                  </svg>
                  <div>
                    <div>${permission.label || permission.name}</div>
                    ${permission.description ? `<small class="text-muted">${permission.description}</small>` : ''}
                  </div>
                </div>
              </div>
            `;
          });
          
          html += `
              </div>
            </div>
          `;
        });
  
        permissionsList.innerHTML = html;
      }
  
      function displayUsers(users) {
        const usersCard = document.getElementById('view_users_card');
        const usersList = document.getElementById('view_users_list');
        
        if (!users || users.length === 0) {
          usersCard.style.display = 'none';
          return;
        }
  
        usersCard.style.display = 'block';
        
        let html = '<div class="list-group list-group-flush">';

        const defaultAvatar = "{{ asset('defaults/images/user-default.png') }}";
        const storageUrl = "{{ asset('storage/') }}"; // Get the storage base URL

        users.forEach(user => {
          
          // Build the avatar URL
          let avatarUrl = defaultAvatar;
          if (user.avatar) {
            // If avatar doesn't already have a full URL, prepend storage path
            if (user.avatar.startsWith('http') || user.avatar.startsWith('//')) {
              avatarUrl = user.avatar;
            } else {
              avatarUrl = `${storageUrl}/${user.avatar}`;
            }
          }
          
          html += `
            <div class="list-group-item">
              <div class="row align-items-center">
                <div class="col-auto">
                  <span class="avatar avatar-sm" style="background-image: url(${avatarUrl})"></span>
                </div>
                <div class="col">
                  <div class="fw-bold">${user.name}</div>
                  <div class="text-muted small">${user.email}</div>
                </div>
                <div class="col-auto">
                  ${user.is_active ? '<span class="badge bg-success-lt text-success">Active</span>' : '<span class="badge bg-danger-lt text-danger">Inactive</span>'}
                </div>
              </div>
            </div>
          `;
        });

        html += '</div>';
        
        usersList.innerHTML = html;
      }
  
      function formatDate(dateString) {
        const date = new Date(dateString);
        const options = { 
          year: 'numeric', 
          month: 'short', 
          day: 'numeric',
          hour: '2-digit',
          minute: '2-digit'
        };
        return date.toLocaleDateString('{{ app()->getLocale() }}', options);
      }
  
      // Edit button from view modal
      editFromViewBtn?.addEventListener('click', function() {
        if (!currentRoleId) return;
        
        // Close view modal
        const viewModal = bootstrap.Modal.getInstance(viewRoleModal);
        if (viewModal) viewModal.hide();
        
        // Open edit modal after a short delay
        setTimeout(() => {
          const editModal = new bootstrap.Modal(document.getElementById('editRoleModal'));
          editModal.show();
          
          // Trigger the edit button click to load data
          const editButton = document.querySelector(`[data-bs-target="#editRoleModal"][data-role-id="${currentRoleId}"]`);
          if (editButton) {
            editButton.click();
          }
        }, 300);
      });
  
      // Reset when modal is closed
      if (viewRoleModal) {
        viewRoleModal.addEventListener('hidden.bs.modal', function() {
          currentRoleId = null;
          viewRoleLoader.style.display = 'block';
          viewRoleContent.style.display = 'none';
          editFromViewBtn.style.display = 'none';
        });
      }
    });
  </script>
  @endpush