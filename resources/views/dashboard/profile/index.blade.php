@extends('layouts.app')

@section('page-title', 'Profile')

@section('content')
  <div class="content">
    <div class="container-fluid">
      <!-- Profile Header -->
      <div class="row">
        <div class="col-12">
          <div class="card card-primary card-outline">
            <div class="card-body box-profile">
              <div class="text-center">
                <img class="profile-user-img img-fluid img-circle"
                  src="{{ auth()->user()->avatar ? Storage::url(auth()->user()->avatar) : asset('defaults/images/user-default.png') }}"
                  alt="User profile picture" style="width: 100px; height: 100px;">
              </div>
              <h3 class="profile-username text-center">{{ auth()->user()->name }}</h3>
              <p class="text-muted text-center">{{ auth()->user()->email }}</p>

              <div class="row text-center">
                <div class="col-4">
                  <div class="description-block">
                    <span class="description-text">Status</span>
                    <h5 class="description-header">
                      <span class="badge {{ auth()->user()->is_active ? 'badge-success' : 'badge-danger' }}">
                        {{ auth()->user()->is_active ? 'Active' : 'Inactive' }}
                      </span>
                    </h5>
                  </div>
                </div>
                <div class="col-4">
                  <div class="description-block">
                    <span class="description-text">Language</span>
                    <h5 class="description-header">{{ strtoupper(auth()->user()->language) }}</h5>
                  </div>
                </div>
                <div class="col-4">
                  <div class="description-block">
                    <span class="description-text">Member Since</span>
                    <h5 class="description-header">{{ auth()->user()->created_at->format('M Y') }}</h5>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Profile Tabs -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header p-2">
              <ul class="nav nav-pills">
                <li class="nav-item"><a class="nav-link active" href="#profile" data-toggle="tab">Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="#security" data-toggle="tab">Security</a></li>
                <li class="nav-item"><a class="nav-link" href="#settings" data-toggle="tab">Settings</a></li>
              </ul>
            </div>
            <div class="card-body">
              <div class="tab-content">
                <!-- Profile Tab -->
                <div class="active tab-pane" id="profile">
                  <form id="profile-form" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="name">Full Name</label>
                          <input type="text" class="form-control" id="name" name="name" value="{{ auth()->user()->name }}"
                            required>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="email">Email</label>
                          <input type="email" class="form-control" id="email" name="email"
                            value="{{ auth()->user()->email }}" required>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="phone">Phone Number</label>
                          <input type="text" class="form-control" id="phone" name="phone"
                            value="{{ auth()->user()->phone }}">
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="language">Language</label>
                          <select class="form-control" id="language" name="language">
                            <option value="en" {{ auth()->user()->language === 'en' ? 'selected' : '' }}>English</option>
                            <option value="ar" {{ auth()->user()->language === 'ar' ? 'selected' : '' }}>Arabic</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class="form-group">
                      <label for="avatar">Profile Picture</label>
                      <div class="input-group">
                        <div class="custom-file">
                          <input type="file" class="custom-file-input" id="avatar" name="avatar" accept="image/*">
                          <label class="custom-file-label" for="avatar">Choose file</label>
                        </div>
                      </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                      <i class="fas fa-save"></i> Update Profile
                    </button>
                  </form>
                </div>

                <!-- Security Tab -->
                <div class="tab-pane" id="security">
                  <!-- Change Password -->
                  <div class="card">
                    <div class="card-header">
                      <h3 class="card-title">Change Password</h3>
                    </div>
                    <div class="card-body">
                      <form id="password-form">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                          <label for="current_password">Current Password</label>
                          <input type="password" class="form-control" id="current_password" name="current_password"
                            required>
                        </div>
                        <div class="form-group">
                          <label for="password">New Password</label>
                          <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="form-group">
                          <label for="password_confirmation">Confirm New Password</label>
                          <input type="password" class="form-control" id="password_confirmation"
                            name="password_confirmation" required>
                        </div>
                        <button type="submit" class="btn btn-warning">
                          <i class="fas fa-key"></i> Change Password
                        </button>
                      </form>
                    </div>
                  </div>

                  <!-- Two Factor Authentication -->
                  <div class="card">
                    <div class="card-header">
                      <h3 class="card-title">Two-Factor Authentication</h3>
                    </div>
                    <div class="card-body">
                      @if(auth()->user()->two_factor_secret)
                        <div class="alert alert-success">
                          <i class="fas fa-shield-alt"></i> Two-factor authentication is enabled for your account.
                        </div>

                        <!-- Show Recovery Codes if available -->
                        @if(session('status') == 'two-factor-authentication-enabled')
                          <div class="alert alert-info">
                            <h5><i class="fas fa-key"></i> Recovery Codes</h5>
                            <p><strong>Store these recovery codes in a secure password manager. They can be used to recover
                                access to your account if your two factor authentication device is lost.</strong></p>
                            <div class="row">
                              @foreach (json_decode(decrypt(auth()->user()->two_factor_recovery_codes), true) as $code)
                                <div class="col-md-6">
                                  <code class="bg-light p-2 d-block mb-2">{{ $code }}</code>
                                </div>
                              @endforeach
                            </div>
                          </div>
                        @endif

                        <div class="row">
                          <div class="col-md-6">
                            <button type="button" class="btn btn-info" onclick="showRecoveryCodes()">
                              <i class="fas fa-eye"></i> Show Recovery Codes
                            </button>
                          </div>
                          <div class="col-md-6">
                            <button type="button" class="btn btn-warning" onclick="regenerateRecoveryCodes()">
                              <i class="fas fa-sync"></i> Regenerate Recovery Codes
                            </button>
                          </div>
                        </div>
                        <hr>
                        <button type="button" class="btn btn-danger" onclick="disableTwoFactor()">
                          <i class="fas fa-times"></i> Disable Two-Factor Authentication
                        </button>
                      @else
                        <div class="alert alert-info">
                          <i class="fas fa-info-circle"></i> Two-factor authentication is not enabled. Enable it for
                          enhanced security.
                        </div>
                        <button type="button" class="btn btn-success" onclick="enableTwoFactor()">
                          <i class="fas fa-shield-alt"></i> Enable Two-Factor Authentication
                        </button>
                      @endif

                      <!-- Two Factor Setup Modal -->
                      <div class="modal fade" id="twoFactorModal" tabindex="-1" aria-labelledby="twoFactorModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="twoFactorModalLabel">Setup Two-Factor Authentication</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body">
                              <div id="qr-code-section" style="display: none;">
                                <div class="text-center mb-4">
                                  <p><strong>1. Scan this QR code with your authenticator app:</strong></p>
                                  <div id="qr-code-container" class="text-center mb-3"></div>
                                  <p class="text-muted">Or manually enter this code: <code id="setup-key"></code></p>
                                </div>

                                <div class="form-group">
                                  <label for="two_factor_code"><strong>2. Enter the 6-digit code from your authenticator
                                      app:</strong></label>
                                  <input type="text" class="form-control" id="two_factor_code" name="code" maxlength="6"
                                    placeholder="123456">
                                </div>

                                <div class="alert alert-warning">
                                  <h6><i class="fas fa-exclamation-triangle"></i> Important:</h6>
                                  <p class="mb-0">Make sure to save your recovery codes after enabling 2FA. You'll need
                                    them if you lose access to your authenticator app.</p>
                                </div>
                              </div>

                              <div id="loading-2fa" class="text-center">
                                <i class="fas fa-spinner fa-spin fa-2x"></i>
                                <p>Setting up two-factor authentication...</p>
                              </div>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                              <button type="button" class="btn btn-success" id="confirm-2fa" onclick="confirmTwoFactor()"
                                style="display: none;">
                                <i class="fas fa-check"></i> Enable 2FA
                              </button>
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- Recovery Codes Modal -->
                      <div class="modal fade" id="recoveryCodesModal" tabindex="-1"
                        aria-labelledby="recoveryCodesModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title" id="recoveryCodesModalLabel">Recovery Codes</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body">
                              <div class="alert alert-warning">
                                <strong>Store these recovery codes in a secure password manager.</strong> They can be used
                                to recover access to your account if your two factor authentication device is lost.
                              </div>
                              <div id="recovery-codes-container">
                                <!-- Recovery codes will be loaded here -->
                              </div>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-primary" onclick="downloadRecoveryCodes()">
                                <i class="fas fa-download"></i> Download
                              </button>
                              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Settings Tab -->
                <div class="tab-pane" id="settings">
                  <!-- Account Actions -->
                  <div class="card">
                    <div class="card-header">
                      <h3 class="card-title">Account Actions</h3>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6">
                          <div class="info-box bg-info">
                            <span class="info-box-icon"><i class="fas fa-sign-out-alt"></i></span>
                            <div class="info-box-content">
                              <span class="info-box-text">Logout</span>
                              <span class="info-box-number">Current Session</span>
                              <div class="progress">
                                <div class="progress-bar" style="width: 100%"></div>
                              </div>
                              <span class="progress-description">
                                <button class="btn btn-sm btn-outline-light" onclick="logout()">
                                  <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                              </span>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="info-box bg-warning">
                            <span class="info-box-icon"><i class="fas fa-users-cog"></i></span>
                            <div class="info-box-content">
                              <span class="info-box-text">All Sessions</span>
                              <span class="info-box-number">Logout Everywhere</span>
                              <div class="progress">
                                <div class="progress-bar" style="width: 100%"></div>
                              </div>
                              <span class="progress-description">
                                <button class="btn btn-sm btn-outline-light" onclick="logoutOtherDevices()">
                                  <i class="fas fa-users-slash"></i> Logout All
                                </button>
                              </span>
                            </div>
                          </div>
                        </div>
                      </div>

                      <!-- Danger Zone -->
                      <div class="card card-danger">
                        <div class="card-header">
                          <h3 class="card-title">Danger Zone</h3>
                        </div>
                        <div class="card-body">
                          <p class="text-muted">
                            Once you delete your account, all of its resources and data will be permanently deleted.
                            Before deleting your account, please download any data or information that you wish to retain.
                          </p>
                          <button type="button" class="btn btn-danger" data-toggle="modal"
                            data-target="#deleteAccountModal">
                            <i class="fas fa-trash-alt"></i> Delete Account
                          </button>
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
    </div>
  </div>

  <!-- Delete Account Modal -->
  <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-danger">
          <h5 class="modal-title text-white" id="deleteAccountModalLabel">Delete Account</h5>
          <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p><strong>Are you sure you want to delete your account?</strong></p>
          <p class="text-muted">This action cannot be undone. All your data will be permanently deleted.</p>
          <div class="form-group">
            <label for="delete_password">Enter your password to confirm:</label>
            <input type="password" class="form-control" id="delete_password" name="delete_password" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-danger" onclick="deleteAccount()">
            <i class="fas fa-trash-alt"></i> Delete My Account
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Hidden logout form -->
  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
  </form>
@endsection

@push('js')

    <script>
    // Helper function to show modal
    function showModal(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.add('show');
        modal.style.display = 'block';
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
        
        // Add backdrop
        const backdrop = document.createElement('div');
        backdrop.classList.add('modal-backdrop', 'fade', 'show');
        backdrop.id = modalId + '-backdrop';
        document.body.appendChild(backdrop);
        
        // Close modal when clicking backdrop
        backdrop.addEventListener('click', () => hideModal(modalId));
        
        // Close modal when clicking X button
        const closeButtons = modal.querySelectorAll('[data-dismiss="modal"], .close');
        closeButtons.forEach(btn => {
            btn.addEventListener('click', () => hideModal(modalId));
        });
    }

    // Helper function to hide modal
    function hideModal(modalId) {
        const modal = document.getElementById(modalId);
        const backdrop = document.getElementById(modalId + '-backdrop');
        
        modal.classList.remove('show');
        modal.style.display = 'none';
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
        
        if (backdrop) {
            backdrop.remove();
        }
    }

    // Profile Form Submission
    document.getElementById('profile-form').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch('{{ route("dashboard.profile.update") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Success!', 'Profile updated successfully.', 'success')
                        .then(() => location.reload());
                } else {
                    alert('Profile updated successfully.');
                    location.reload();
                }
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error!', data.message || 'Something went wrong.', 'error');
                } else {
                    alert('Error: ' + (data.message || 'Something went wrong.'));
                }
            }
        })
        .catch(error => {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error!', 'Network error occurred.', 'error');
            } else {
                alert('Network error occurred.');
            }
        });
    });

    // Password Form Submission
    document.getElementById('password-form').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch('{{ route("dashboard.profile.password.update") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Success!', 'Password changed successfully.', 'success');
                } else {
                    alert('Password changed successfully.');
                }
                document.getElementById('password-form').reset();
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error!', data.message || 'Something went wrong.', 'error');
                } else {
                    alert('Error: ' + (data.message || 'Something went wrong.'));
                }
            }
        })
        .catch(error => {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error!', 'Network error occurred.', 'error');
            } else {
                alert('Network error occurred.');
            }
        });
    });

    // Two Factor Authentication Functions
    function enableTwoFactor() {
        showModal('twoFactorModal');
        document.getElementById('loading-2fa').style.display = 'block';
        document.getElementById('qr-code-section').style.display = 'none';
        document.getElementById('confirm-2fa').style.display = 'none';

        fetch('{{ route("dashboard.two-factor.enable") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Show QR code and setup key
                document.getElementById('qr-code-container').innerHTML = data.qr_code;
                document.getElementById('setup-key').textContent = data.setup_key;

                // Hide loading, show setup section
                document.getElementById('loading-2fa').style.display = 'none';
                document.getElementById('qr-code-section').style.display = 'block';
                document.getElementById('confirm-2fa').style.display = 'inline-block';
            } else {
                hideModal('twoFactorModal');
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error!', data.message || 'Something went wrong.', 'error');
                } else {
                    alert('Error: ' + (data.message || 'Something went wrong.'));
                }
            }
        })
        .catch(error => {
            hideModal('twoFactorModal');
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error!', 'Network error occurred.', 'error');
            } else {
                alert('Network error occurred.');
            }
        });
    }

    function confirmTwoFactor() {
        const code = document.getElementById('two_factor_code').value;

        if (!code || code.length !== 6) {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error!', 'Please enter a valid 6-digit code.', 'error');
            } else {
                alert('Please enter a valid 6-digit code.');
            }
            return;
        }

        fetch('{{ route("dashboard.two-factor.confirm") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ code: code })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                hideModal('twoFactorModal');

                // Show recovery codes
                if (data.recovery_codes) {
                    showNewRecoveryCodes(data.recovery_codes);
                }

                if (typeof Swal !== 'undefined') {
                    Swal.fire('Success!', 'Two-factor authentication enabled successfully!', 'success')
                        .then(() => location.reload());
                } else {
                    alert('Two-factor authentication enabled successfully!');
                    location.reload();
                }
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error!', data.message || 'Invalid code. Please try again.', 'error');
                } else {
                    alert('Error: ' + (data.message || 'Invalid code. Please try again.'));
                }
            }
        })
        .catch(error => {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error!', 'Network error occurred.', 'error');
            } else {
                alert('Network error occurred.');
            }
        });
    }

    function disableTwoFactor() {
        const confirmAction = () => {
            fetch('{{ route("dashboard.two-factor.disable") }}', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Disabled!', 'Two-factor authentication has been disabled.', 'success')
                            .then(() => location.reload());
                    } else {
                        alert('Two-factor authentication has been disabled.');
                        location.reload();
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Error!', data.message || 'Something went wrong.', 'error');
                    } else {
                        alert('Error: ' + (data.message || 'Something went wrong.'));
                    }
                }
            })
            .catch(error => {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error!', 'Network error occurred.', 'error');
                } else {
                    alert('Network error occurred.');
                }
            });
        };

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Are you sure?',
                text: "This will disable two-factor authentication on your account.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, disable it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    confirmAction();
                }
            });
        } else {
            if (confirm("Are you sure you want to disable two-factor authentication on your account?")) {
                confirmAction();
            }
        }
    }

    function showRecoveryCodes() {
        fetch('{{ route("dashboard.two-factor.recovery-codes") }}', {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayRecoveryCodes(data.recovery_codes);
                showModal('recoveryCodesModal');
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error!', data.message || 'Failed to fetch recovery codes.', 'error');
                } else {
                    alert('Error: ' + (data.message || 'Failed to fetch recovery codes.'));
                }
            }
        })
        .catch(error => {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error!', 'Network error occurred.', 'error');
            } else {
                alert('Network error occurred.');
            }
        });
    }

    function regenerateRecoveryCodes() {
        const confirmAction = () => {
            fetch('{{ route("dashboard.two-factor.recovery-codes") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    displayRecoveryCodes(data.recovery_codes);
                    showModal('recoveryCodesModal');
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Success!', 'New recovery codes generated.', 'success');
                    } else {
                        alert('New recovery codes generated.');
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Error!', data.message || 'Failed to regenerate codes.', 'error');
                    } else {
                        alert('Error: ' + (data.message || 'Failed to regenerate codes.'));
                    }
                }
            })
            .catch(error => {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error!', 'Network error occurred.', 'error');
                } else {
                    alert('Network error occurred.');
                }
            });
        };

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Regenerate Recovery Codes?',
                text: "This will invalidate your current recovery codes and generate new ones.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, regenerate!'
            }).then((result) => {
                if (result.isConfirmed) {
                    confirmAction();
                }
            });
        } else {
            if (confirm("Regenerate Recovery Codes? This will invalidate your current recovery codes and generate new ones.")) {
                confirmAction();
            }
        }
    }

    function displayRecoveryCodes(codes) {
        const container = document.getElementById('recovery-codes-container');
        let html = '<div class="row">';

        codes.forEach(code => {
            html += `<div class="col-md-6 mb-2">
                    <code class="bg-light p-2 d-block">${code}</code>
                </div>`;
        });

        html += '</div>';
        container.innerHTML = html;
    }

    function showNewRecoveryCodes(codes) {
        displayRecoveryCodes(codes);
        showModal('recoveryCodesModal');
    }

    function downloadRecoveryCodes() {
        const codes = Array.from(document.querySelectorAll('#recovery-codes-container code'))
            .map(code => code.textContent);

        const content = `Two-Factor Authentication Recovery Codes\n` +
            `Generated on: ${new Date().toLocaleString()}\n\n` +
            `These recovery codes can be used to access your account if you lose access to your two-factor authentication device.\n\n` +
            codes.map(code => `• ${code}`).join('\n') +
            `\n\nStore these codes in a secure location. Each code can only be used once.`;

        const blob = new Blob([content], { type: 'text/plain' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'recovery-codes.txt';
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);
    }

    // Logout Functions
    function logout() {
        document.getElementById('logout-form').submit();
    }

    function logoutOtherDevices() {
        const confirmAction = () => {
            fetch('{{ route("dashboard.profile.logout-other-devices") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Success!', 'Logged out from all other devices.', 'success');
                    } else {
                        alert('Logged out from all other devices.');
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Error!', data.message || 'Something went wrong.', 'error');
                    } else {
                        alert('Error: ' + (data.message || 'Something went wrong.'));
                    }
                }
            })
            .catch(error => {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error!', 'Network error occurred.', 'error');
                } else {
                    alert('Network error occurred.');
                }
            });
        };

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Logout from all devices?',
                text: "This will logout from all other devices except this one.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, logout all!'
            }).then((result) => {
                if (result.isConfirmed) {
                    confirmAction();
                }
            });
        } else {
            if (confirm("Logout from all devices? This will logout from all other devices except this one.")) {
                confirmAction();
            }
        }
    }

    // Delete Account Function
    function deleteAccount() {
        const password = document.getElementById('delete_password').value;

        if (!password) {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error!', 'Please enter your password.', 'error');
            } else {
                alert('Please enter your password.');
            }
            return;
        }

        fetch('{{ route("dashboard.profile.delete") }}', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ password: password })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Account Deleted!', 'Your account has been permanently deleted.', 'success')
                        .then(() => window.location.href = '/');
                } else {
                    alert('Account Deleted! Your account has been permanently deleted.');
                    window.location.href = '/';
                }
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Error!', data.message || 'Something went wrong.', 'error');
                } else {
                    alert('Error: ' + (data.message || 'Something went wrong.'));
                }
            }
        })
        .catch(error => {
            if (typeof Swal !== 'undefined') {
                Swal.fire('Error!', 'Network error occurred.', 'error');
            } else {
                alert('Network error occurred.');
            }
        });
    }

    // File input label update
    document.querySelector('.custom-file-input').addEventListener('change', function (e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : 'Choose file';
        const nextSibling = e.target.nextElementSibling;
        nextSibling.innerText = fileName;
    });
    </script>

@endpush