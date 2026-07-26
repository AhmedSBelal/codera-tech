<!-- resource/views/dashboard/profile/index.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.profile.index.page_title'))
@section('page-pretitle', __('dashboard.profile.index.page_pretitle'))
@section('page-header', true)

@push('css')
  <style>
    .avatar-upload {
        position: relative;
        display: inline-block;
    }

    .avatar-upload .avatar-upload-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s;
        border-radius: 50%;
        cursor: pointer;
    }

    .avatar-upload:hover .avatar-upload-overlay {
        opacity: 1;
    }

    .qr-code-container {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 2rem;
        background: #f8f9fa;
        border-radius: 0.5rem;
        margin: 1rem 0;
    }

    .recovery-codes {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 0.5rem;
        padding: 1rem;
        font-family: 'Courier New', monospace;
        font-size: 0.875rem;
    }

    .recovery-code {
        display: block;
        padding: 0.25rem 0;
        border-bottom: 1px solid #e9ecef;
    }

    .recovery-code:last-child {
        border-bottom: none;
    }
  </style>
@endpush

@section('content')
  <div class="row">
      <div class="col-md-3">
          <!-- Profile Navigation -->
          <div class="card">
              <div class="card-body">
                  <div class="d-flex flex-column align-items-center text-center p-3">
                      <div class="avatar-upload">
                          @if(auth()->user()->avatar)
                              <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="avatar avatar-xl mb-3">
                          @else
                              <span class="avatar avatar-xl mb-3 bg-primary-lt text-primary">{{ substr(auth()->user()->name, 0, 2) }}</span>
                          @endif
                          <div class="avatar-upload-overlay" onclick="document.getElementById('avatar-input').click()">
                              <x-icon name="camera" class="icon text-white" />
                          </div>
                          <input type="file" id="avatar-input" accept="image/*" style="display: none">
                      </div>
                      <h5 class="mb-1">{{ auth()->user()->name }}</h5>
                      <p class="text-secondary mb-3">{{ auth()->user()->email }}</p>
                      @if(auth()->user()->roles->count() > 0)
                          <span class="badge bg-primary-lt text-primary">{{ auth()->user()->roles->first()->name }}</span>
                      @endif
                  </div>
                  
                  <div class="list-group list-group-transparent">
                      <a href="#profile-info" class="list-group-item list-group-item-action active" data-bs-toggle="tab">
                          <x-icon name="user" class="icon me-2" />
                          {{ __('dashboard.profile.index.profile_information') }}
                      </a>
                      <a href="#security" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                          <x-icon name="lock" class="icon me-2" />
                          {{ __('dashboard.profile.index.security') }}
                      </a>
                      <a href="#two-factor" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                          <x-icon name="shield" class="icon me-2" />
                          {{ __('dashboard.profile.index.two_factor_authentication') }}
                          @if(auth()->user()->two_factor_secret)
                              <span class="badge bg-success-lt text-success ms-auto">{{ __('dashboard.profile.index.enabled') }}</span>
                          @endif
                      </a>
                      <a href="#sessions" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                          <x-icon name="device-laptop" class="icon me-2" />
                          {{ __('dashboard.profile.index.active_sessions') }}
                      </a>
                      <a href="#staff-profile" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                          <x-icon name="users" class="icon me-2" />
                          {{ __('dashboard.profile.index.staff_profile') }}
                      </a>
                      <a href="#danger-zone" class="list-group-item list-group-item-action text-danger" data-bs-toggle="tab">
                          <x-icon name="alert-triangle" class="icon me-2" />
                          {{ __('dashboard.profile.index.danger_zone') }}
                      </a>
                  </div>
              </div>
          </div>
      </div>
      
      <div class="col-md-9">
          <div class="tab-content">
              <!-- Profile Information Tab -->
              <div class="tab-pane fade show active" id="profile-info">
                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">
                              <x-icon name="user" class="icon me-2" />
                              {{ __('dashboard.profile.index.profile_information') }}
                          </h3>
                          <div class="card-actions">
                              <button type="button" class="btn btn-primary" onclick="updateProfile()">
                                  <x-icon name="check" class="icon me-2" />
                                  {{ __('dashboard.profile.index.update_profile') }}
                              </button>
                          </div>
                      </div>
                      <div class="card-body">
                          <form id="profile-form">
                              @csrf
                              @method('PUT')
                              <div class="row">
                                  <div class="col-md-6">
                                      <div class="mb-3">
                                          <label class="form-label">{{ __('dashboard.profile.index.full_name') }}</label>
                                          <input type="text" class="form-control" name="name" value="{{ auth()->user()->name }}" required>
                                      </div>
                                  </div>
                                  <div class="col-md-6">
                                      <div class="mb-3">
                                          <label class="form-label">{{ __('dashboard.profile.index.email_address') }}</label>
                                          <input type="email" class="form-control" name="email" value="{{ auth()->user()->email }}" required>
                                      </div>
                                  </div>
                              </div>
                              <div class="row">
                                  <div class="col-md-6">
                                      <div class="mb-3">
                                          <label class="form-label">{{ __('dashboard.profile.index.phone_number') }}</label>
                                          <input type="text" class="form-control" name="phone" value="{{ auth()->user()->phone }}">
                                      </div>
                                  </div>
                              </div>
                              <div class="mb-3">
                                  <label class="form-label">{{ __('dashboard.profile.index.member_since') }}</label>
                                  <input type="text" class="form-control" value="{{ auth()->user()->created_at->format('F j, Y') }}" disabled>
                              </div>
                          </form>
                      </div>
                  </div>
              </div>

              <!-- Security Tab -->
              <div class="tab-pane fade" id="security">
                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">
                              <x-icon name="lock" class="icon me-2" />
                              {{ __('dashboard.profile.index.change_password') }}
                          </h3>
                      </div>
                      <div class="card-body">
                          <form id="password-form">
                              @csrf
                              @method('PUT')
                              <div class="mb-3">
                                  <label class="form-label">{{ __('dashboard.profile.index.current_password') }}</label>
                                  <input type="password" class="form-control" name="current_password" required>
                              </div>
                              <div class="mb-3">
                                  <label class="form-label">{{ __('dashboard.profile.index.new_password') }}</label>
                                  <input type="password" class="form-control" name="password" required>
                              </div>
                              <div class="mb-3">
                                  <label class="form-label">{{ __('dashboard.profile.index.confirm_new_password') }}</label>
                                  <input type="password" class="form-control" name="password_confirmation" required>
                              </div>
                              <button type="button" class="btn btn-primary" onclick="updatePassword()">
                                  <x-icon name="check" class="icon me-2" />
                                  {{ __('dashboard.profile.index.update_password') }}
                              </button>
                          </form>
                      </div>
                  </div>
              </div>

              <!-- Two-Factor Authentication Tab -->
              <div class="tab-pane fade" id="two-factor">
                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">
                              <x-icon name="shield" class="icon me-2" />
                              {{ __('dashboard.profile.index.two_factor_authentication') }}
                          </h3>
                      </div>
                      <div class="card-body">
                          @if(auth()->user()->two_factor_secret)
                              <!-- 2FA is enabled -->
                              <div class="alert alert-success">
                                  <div class="d-flex">
                                      <div>
                                          <x-icon name="check" class="icon alert-icon" />
                                      </div>
                                      <div>
                                          <h4>{{ __('dashboard.profile.index.two_factor_enabled') }}</h4>
                                          <div class="text-secondary">{{ __('dashboard.profile.index.two_factor_enabled_message') }}</div>
                                      </div>
                                  </div>
                              </div>
                              
                              <div class="row">
                                  <div class="col-md-6">
                                      <button type="button" class="btn btn-outline-primary w-100 mb-2" onclick="showRecoveryCodes()">
                                          <x-icon name="calendar" class="icon me-2" />
                                          {{ __('dashboard.profile.index.show_recovery_codes') }}
                                      </button>
                                  </div>
                                  <div class="col-md-6">
                                      <button type="button" class="btn btn-outline-warning w-100 mb-2" onclick="regenerateRecoveryCodes()">
                                          <x-icon name="refresh" class="icon me-2" />
                                          {{ __('dashboard.profile.index.regenerate_recovery_codes') }}
                                      </button>
                                  </div>
                              </div>
                              
                              <hr>
                              
                              <button type="button" class="btn btn-danger" onclick="disableTwoFactor()">
                                  <x-icon name="shield-off" class="icon me-2" />
                                  {{ __('dashboard.profile.index.disable_two_factor') }}
                              </button>
                          @else
                              <!-- 2FA is not enabled -->
                              <div class="alert alert-info">
                                  <div class="d-flex">
                                      <div>
                                          <x-icon name="info-circle" class="icon alert-icon" />
                                      </div>
                                      <div>
                                          <h4>{{ __('dashboard.profile.index.two_factor_not_enabled') }}</h4>
                                          <div class="text-secondary">{{ __('dashboard.profile.index.two_factor_not_enabled_message') }}</div>
                                      </div>
                                  </div>
                              </div>
                              
                              <button type="button" class="btn btn-primary" onclick="enableTwoFactor()">
                                  <x-icon name="shield" class="icon me-2" />
                                  {{ __('dashboard.profile.index.enable_two_factor') }}
                              </button>
                          @endif
                          
                          <!-- Recovery Codes Display -->
                          <div id="recovery-codes-section" style="display: none;" class="mt-4">
                              <h5>{{ __('dashboard.profile.index.recovery_codes') }}</h5>
                              <div class="alert alert-warning">
                                  <strong>{{ __('dashboard.profile.index.recovery_codes_warning') }}</strong>
                              </div>
                              <div class="recovery-codes" id="recovery-codes-list"></div>
                              <div class="mt-3">
                                  <button type="button" class="btn btn-outline-primary" onclick="downloadRecoveryCodes()">
                                      <x-icon name="download" class="icon me-2" />
                                      {{ __('dashboard.profile.index.download_recovery_codes') }}
                                  </button>
                                  <button type="button" class="btn btn-outline-secondary" onclick="copyRecoveryCodes()">
                                      <x-icon name="copy" class="icon me-2" />
                                      {{ __('dashboard.profile.index.copy_recovery_codes') }}
                                  </button>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>

              <!-- Active Sessions Tab -->
              <div class="tab-pane fade" id="sessions">
                  <div class="card">
                      <div class="card-header">
                          <h3 class="card-title">
                              <x-icon name="device-laptop" class="icon me-2" />
                              {{ __('dashboard.profile.index.active_sessions') }}
                          </h3>
                          <div class="card-actions">
                              <button type="button" class="btn btn-warning" onclick="logoutOtherDevices()">
                                  <x-icon name="log-out" class="icon me-2" />
                                  {{ __('dashboard.profile.index.logout_other_devices') }}
                              </button>
                          </div>
                      </div>
                      <div class="card-body">
                          <div class="alert alert-info">
                              <div class="d-flex">
                                  <div>
                                      <x-icon name="info-circle" class="icon alert-icon" />
                                  </div>
                                  <div>
                                      {{ __('dashboard.profile.index.sessions_info') }}
                                  </div>
                              </div>
                          </div>
                          
                          <div class="divide-y">
                              <div class="row align-items-center py-3">
                                  <div class="col-auto">
                                      <x-icon name="device-laptop" class="icon text-success" />
                                  </div>
                                  <div class="col">
                                      <div class="text-truncate">
                                          <strong>{{ __('dashboard.profile.index.this_device') }}</strong>
                                          <span class="badge bg-success-lt text-success ms-2">{{ __('dashboard.profile.index.current') }}</span>
                                      </div>
                                      <div class="text-secondary">{{ request()->userAgent() }}</div>
                                  </div>
                                  <div class="col-auto">
                                      <div class="text-secondary">{{ __('dashboard.profile.index.active_now') }}</div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>

              <!-- Staff Profile Tab -->
                <div class="tab-pane fade" id="staff-profile">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <x-icon name="users" class="icon me-2" />
                                {{ __('dashboard.profile.index.my_staff_profile') }}
                            </h3>
                            <div class="card-actions">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staff-profile-modal">
                                    <x-icon name="edit" class="icon me-2" />
                                    {{ __('dashboard.profile.index.edit_my_profile') }}
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            @if(auth()->user()->staffProfile)
                                <!-- User Editable Section -->
                                <div class="mb-4">
                                    <h5 class="text-muted mb-3">{{ __('dashboard.profile.index.my_information') }}</h5>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label text-muted">{{ __('dashboard.profile.index.job_title') }}</label>
                                                <div class="form-control-plaintext">{{ auth()->user()->staffProfile->job_title ?: __('dashboard.profile.index.not_specified') }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label text-muted">{{ __('dashboard.profile.index.hire_date') }}</label>
                                                <div class="form-control-plaintext">{{ auth()->user()->staffProfile->hire_date?->format('Y-m-d') ?: __('dashboard.profile.index.not_specified') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label text-muted">{{ __('dashboard.profile.index.bio') }}</label>
                                        <div class="form-control-plaintext">{{ auth()->user()->staffProfile->bio ?: __('dashboard.profile.index.not_specified') }}</div>
                                    </div>
                                    
                                    @if(auth()->user()->staffProfile->skills && count(auth()->user()->staffProfile->skills) > 0)
                                        <div class="mb-3">
                                            <label class="form-label text-muted">{{ __('dashboard.profile.index.skills') }}</label>
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach(auth()->user()->staffProfile->skills as $skill)
                                                    <span class="badge bg-primary-lt text-primary">{{ $skill }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Admin Only Section -->
                                <div class="border-top pt-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <h5 class="text-muted mb-0">{{ __('dashboard.profile.index.administrative_settings') }}</h5>
                                        <span class="badge bg-warning-lt text-warning ms-2">
                                            <x-icon name="shield" class="icon icon-sm me-1" />
                                            {{ __('dashboard.profile.index.admin_only') }}
                                        </span>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label text-muted">{{ __('dashboard.profile.index.public_status') }}</label>
                                                <div class="form-control-plaintext">
                                                    @if(auth()->user()->staffProfile->is_public)
                                                        <span class="badge bg-success-lt text-success">{{ __('dashboard.profile.index.public') }}</span>
                                                    @else
                                                        <span class="badge bg-secondary-lt text-secondary">{{ __('dashboard.profile.index.private') }}</span>
                                                    @endif
                                                    <small class="text-muted d-block mt-1">{{ __('dashboard.profile.index.admin_controlled') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label text-muted">{{ __('dashboard.profile.index.public_order') }}</label>
                                                <div class="form-control-plaintext">
                                                    {{ auth()->user()->staffProfile->public_order ?: 0 }}
                                                    <small class="text-muted d-block mt-1">{{ __('dashboard.profile.index.admin_controlled') }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    @if(auth()->user()->staffProfile->salary_notes)
                                        <div class="mb-3">
                                            <label class="form-label text-muted">{{ __('dashboard.profile.index.salary_notes') }}</label>
                                            <div class="form-control-plaintext">
                                                {{ auth()->user()->staffProfile->salary_notes }}
                                                <small class="text-muted d-block mt-1">{{ __('dashboard.profile.index.admin_controlled') }}</small>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <x-icon name="users" class="icon icon-4x text-muted mb-3" />
                                    <h5 class="text-muted">{{ __('dashboard.profile.index.no_staff_profile') }}</h5>
                                    <p class="text-muted">{{ __('dashboard.profile.index.create_profile_message') }}</p>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staff-profile-modal">
                                        <x-icon name="plus" class="icon me-2" />
                                        {{ __('dashboard.profile.index.create_my_profile') }}
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

              <!-- Danger Zone Tab -->
              <div class="tab-pane fade" id="danger-zone">
                  <div class="card border-danger">
                      <div class="card-header bg-danger text-white">
                          <h3 class="card-title">
                              <x-icon name="alert-triangle" class="icon me-2" />
                              {{ __('dashboard.profile.index.danger_zone') }}
                          </h3>
                      </div>
                      <div class="card-body">
                          <div class="alert alert-danger">
                              <div class="d-flex">
                                  <div>
                                      <x-icon name="alert-triangle" class="icon alert-icon" />
                                  </div>
                                  <div>
                                      <h4>{{ __('dashboard.profile.index.delete_account') }}</h4>
                                      <div class="text-secondary">
                                          {{ __('dashboard.profile.index.delete_account_warning') }}
                                      </div>
                                  </div>
                              </div>
                          </div>
                          
                          <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete-account-modal">
                              <x-icon name="trash" class="icon me-2" />
                              {{ __('dashboard.profile.index.delete_account') }}
                          </button>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>

  <!-- Modals -->
  <!-- Two-Factor Setup Modal -->
  <div class="modal modal-blur fade" id="two-factor-modal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title">{{ __('dashboard.profile.index.setup_two_factor') }}</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('dashboard.profile.index.close') }}"></button>
              </div>
              <div class="modal-body">
                  <div id="two-factor-setup-step1">
                      <h6>{{ __('dashboard.profile.index.step_1_scan_qr') }}</h6>
                      <p>{{ __('dashboard.profile.index.scan_qr_message') }}</p>
                      <div id="qr-code-container" class="qr-code-container"></div>
                      <p class="text-secondary">{{ __('dashboard.profile.index.setup_key_message') }}</p>
                      <div class="input-group">
                          <input type="text" id="setup-key" class="form-control" readonly>
                          <button class="btn btn-outline-secondary" type="button" onclick="copySetupKey()">{{ __('dashboard.profile.index.copy_setup_key') }}</button>
                      </div>
                  </div>
                  
                  <div id="two-factor-setup-step2" style="display: none;">
                      <h6>{{ __('dashboard.profile.index.step_2_verify') }}</h6>
                      <p>{{ __('dashboard.profile.index.verify_setup_message') }}</p>
                      <form id="confirm-two-factor-form">
                          @csrf
                          <div class="mb-3">
                              <input type="text" class="form-control text-center" name="code" placeholder="000000" maxlength="6" required>
                          </div>
                          <button type="button" class="btn btn-primary" onclick="confirmTwoFactor()">
                              <x-icon name="check" class="icon me-2" />
                              {{ __('dashboard.profile.index.confirm_setup') }}
                          </button>
                      </form>
                  </div>
                  
                  <div id="two-factor-success" style="display: none;">
                      <div class="alert alert-success">
                          <h5>{{ __('dashboard.profile.index.two_factor_success') }}</h5>
                          <p>{{ __('dashboard.profile.index.recovery_codes') }}</p>
                          <div class="recovery-codes" id="initial-recovery-codes"></div>
                          <div class="mt-3">
                              <button type="button" class="btn btn-outline-primary" onclick="downloadInitialRecoveryCodes()">
                                  <x-icon name="download" class="icon me-2" />
                                  {{ __('dashboard.profile.index.download_recovery_codes') }}
                              </button>
                              <button type="button" class="btn btn-outline-secondary" onclick="copyInitialRecoveryCodes()">
                                  <x-icon name="copy" class="icon me-2" />
                                  {{ __('dashboard.profile.index.copy_recovery_codes') }}
                              </button>
                          </div>
                      </div>
                  </div>
              </div>
              <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('dashboard.profile.index.close') }}</button>
              </div>
          </div>
      </div>
  </div>

   <!-- Staff Profile Modal -->
  <div class="modal modal-blur fade" id="staff-profile-modal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title">{{ __('dashboard.profile.index.edit_my_staff_profile') }}</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('dashboard.profile.index.close') }}"></button>
              </div>
              <div class="modal-body">
                  <div class="alert alert-info">
                      <x-icon name="info-circle" class="icon alert-icon" />
                      <div>
                          <strong>{{ __('dashboard.profile.index.note') }}:</strong> {{ __('dashboard.profile.index.profile_update_note') }}
                      </div>
                  </div>
                  
                  <form id="staff-profile-form">
                      @csrf
                      @method('PUT')
                      <div class="row">
                          <div class="col-md-6">
                              <div class="mb-3">
                                  <label class="form-label">{{ __('dashboard.profile.index.job_title_ar') }} *</label>
                                  <input type="text" class="form-control" name="job_title_ar" value="{{ auth()->user()->staffProfile?->getTranslation('job_title', 'ar') }}" required>
                              </div>
                          </div>
                          <div class="col-md-6">
                              <div class="mb-3">
                                  <label class="form-label">{{ __('dashboard.profile.index.job_title_en') }}</label>
                                  <input type="text" class="form-control" name="job_title_en" value="{{ auth()->user()->staffProfile?->getTranslation('job_title', 'en') }}">
                              </div>
                          </div>
                      </div>
                      
                      <div class="mb-3">
                          <label class="form-label">{{ __('dashboard.profile.index.bio_ar') }} *</label>
                          <textarea class="form-control" name="bio_ar" rows="4" required>{{ auth()->user()->staffProfile?->getTranslation('bio', 'ar') }}</textarea>
                      </div>
                      
                      <div class="mb-3">
                          <label class="form-label">{{ __('dashboard.profile.index.bio_en') }}</label>
                          <textarea class="form-control" name="bio_en" rows="4">{{ auth()->user()->staffProfile?->getTranslation('bio', 'en') }}</textarea>
                      </div>
                      
                      <div class="mb-3">
                          <label class="form-label">{{ __('dashboard.profile.index.skills') }}</label>
                          <input type="text" class="form-control" name="skills" value="{{ auth()->user()->staffProfile?->skills ? implode(', ', auth()->user()->staffProfile->skills) : '' }}" placeholder="{{ __('dashboard.profile.index.skills_placeholder') }}">
                          <div class="form-text">{{ __('dashboard.profile.index.skills_help') }}</div>
                      </div>
                      
                      <div class="mb-3">
                          <label class="form-label">{{ __('dashboard.profile.index.hire_date') }}</label>
                          <input type="date" class="form-control" name="hire_date" value="{{ auth()->user()->staffProfile?->hire_date?->format('Y-m-d') }}">
                      </div>
                  </form>
              </div>
              <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('dashboard.profile.index.cancel') }}</button>
                  <button type="button" class="btn btn-primary" onclick="updateStaffProfile()">
                      <x-icon name="check" class="icon me-2" />
                      {{ __('dashboard.profile.index.update_my_profile') }}
                  </button>
              </div>
          </div>
      </div>
  </div>

  <!-- Delete Account Modal -->
  <div class="modal modal-blur fade" id="delete-account-modal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-sm" role="document">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title">{{ __('dashboard.profile.index.delete_account') }}</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('dashboard.profile.index.close') }}"></button>
              </div>
              <div class="modal-body">
                  <p>{{ __('dashboard.profile.index.delete_account_warning') }}</p>
                  <form id="delete-account-form">
                      @csrf
                      @method('DELETE')
                      <div class="mb-3">
                          <label class="form-label">{{ __('dashboard.profile.index.confirm_password') }}</label>
                          <input type="password" class="form-control" name="password" required>
                      </div>
                  </form>
              </div>
              <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('dashboard.profile.index.cancel') }}</button>
                  <button type="button" class="btn btn-danger" onclick="deleteAccount()">
                      {{ __('dashboard.profile.index.yes_delete_account') }}
                  </button>
              </div>
          </div>
      </div>
  </div>
@endsection

@push('js')
  <script>
    // CSRF Token
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let recoveryCodesData = [];

    // Profile Functions
    function updateProfile() {
        const form = document.getElementById('profile-form');
        const formData = new FormData(form);
        
        // Add avatar if selected
        const avatarInput = document.getElementById('avatar-input');
        if (avatarInput.files.length > 0) {
            formData.append('avatar', avatarInput.files[0]);
        }
        
        fetch('{{ route("dashboard.profile.update") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-HTTP-Method-Override': 'PUT'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: '{{ __('dashboard.profile.index.success') }}',
                    text: data.message,
                    timer: 3000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __('dashboard.profile.index.error') }}',
                    text: data.message
                });
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: '{{ __('dashboard.profile.index.error') }}',
                text: '{{ __('dashboard.profile.index.something_went_wrong') }}'
            });
        });
    }

    function updatePassword() {
        const form = document.getElementById('password-form');
        const formData = new FormData(form);
        
        fetch('{{ route("dashboard.profile.password.update") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-HTTP-Method-Override': 'PUT'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: '{{ __('dashboard.profile.index.success') }}',
                    text: data.message,
                    timer: 3000,
                    showConfirmButton: false
                });
                form.reset();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __('dashboard.profile.index.error') }}',
                    text: data.message
                });
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: '{{ __('dashboard.profile.index.error') }}',
                text: '{{ __('dashboard.profile.index.something_went_wrong') }}'
            });
        });
    }

    // Two-Factor Authentication Functions
    function enableTwoFactor() {
        fetch('{{ route("dashboard.profile.two-factor.enable") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('qr-code-container').innerHTML = data.qr_code;
                document.getElementById('setup-key').value = data.setup_key;
                document.getElementById('two-factor-setup-step1').style.display = 'block';
                document.getElementById('two-factor-setup-step2').style.display = 'block';
                
                const modalElement = document.getElementById('two-factor-modal');
                
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    const modal = new bootstrap.Modal(modalElement);
                    modal.show();
                } else if (typeof $ !== 'undefined' && $.fn.modal) {
                    $('#two-factor-modal').modal('show');
                } else {
                    modalElement.style.display = 'block';
                    modalElement.classList.add('show');
                    modalElement.setAttribute('aria-modal', 'true');
                    modalElement.setAttribute('role', 'dialog');
                    modalElement.removeAttribute('aria-hidden');
                    
                    const backdrop = document.createElement('div');
                    backdrop.className = 'modal-backdrop fade show';
                    backdrop.id = 'two-factor-modal-backdrop';
                    document.body.appendChild(backdrop);
                    document.body.classList.add('modal-open');
                    
                    const closeButtons = modalElement.querySelectorAll('[data-bs-dismiss="modal"]');
                    closeButtons.forEach(btn => {
                        btn.addEventListener('click', () => closeTwoFactorModal());
                    });
                    
                    backdrop.addEventListener('click', () => closeTwoFactorModal());
                }
            } else {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __('dashboard.profile.index.error') }}',
                    text: data.message
                });
            }
        });
    }

    function closeTwoFactorModal() {
        const modalElement = document.getElementById('two-factor-modal');
        const backdrop = document.getElementById('two-factor-modal-backdrop');
        
        modalElement.style.display = 'none';
        modalElement.classList.remove('show');
        modalElement.setAttribute('aria-hidden', 'true');
        modalElement.removeAttribute('aria-modal');
        modalElement.removeAttribute('role');
        
        if (backdrop) {
            backdrop.remove();
        }
        document.body.classList.remove('modal-open');
    }

    function confirmTwoFactor() {
        const form = document.getElementById('confirm-two-factor-form');
        const formData = new FormData(form);
        
        fetch('{{ route("dashboard.profile.two-factor.confirm") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('two-factor-setup-step1').style.display = 'none';
                document.getElementById('two-factor-setup-step2').style.display = 'none';
                document.getElementById('two-factor-success').style.display = 'block';
                
                const recoveryCodesHtml = data.recovery_codes.map(code => 
                    `<span class="recovery-code">${code}</span>`
                ).join('');
                document.getElementById('initial-recovery-codes').innerHTML = recoveryCodesHtml;
                recoveryCodesData = data.recovery_codes;
                
                setTimeout(() => {
                    location.reload();
                }, 5000);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __('dashboard.profile.index.error') }}',
                    text: data.message
                });
            }
        });
    }

    function disableTwoFactor() {
        Swal.fire({
            title: '{{ __('dashboard.profile.index.are_you_sure') }}',
            text: '{{ __('dashboard.profile.index.disable_two_factor_confirm') }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '{{ __('dashboard.profile.index.yes_disable_it') }}',
            cancelButtonText: '{{ __('dashboard.profile.index.cancel') }}'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("dashboard.profile.two-factor.disable") }}', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '{{ __('dashboard.profile.index.success') }}',
                            text: data.message,
                            timer: 3000,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: '{{ __('dashboard.profile.index.error') }}',
                            text: data.message
                        });
                    }
                });
            }
        });
    }

    function showRecoveryCodes() {
        fetch('{{ route("dashboard.profile.two-factor.recovery-codes") }}', {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const recoveryCodesHtml = data.recovery_codes.map(code => 
                    `<span class="recovery-code">${code}</span>`
                ).join('');
                document.getElementById('recovery-codes-list').innerHTML = recoveryCodesHtml;
                document.getElementById('recovery-codes-section').style.display = 'block';
                recoveryCodesData = data.recovery_codes;
            } else {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __('dashboard.profile.index.error') }}',
                    text: data.message
                });
            }
        });
    }

    function regenerateRecoveryCodes() {
        Swal.fire({
            title: '{{ __('dashboard.profile.index.are_you_sure') }}',
            text: '{{ __('dashboard.profile.index.regenerate_codes_confirm') }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '{{ __('dashboard.profile.index.yes_regenerate') }}',
            cancelButtonText: '{{ __('dashboard.profile.index.cancel') }}'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("dashboard.profile.two-factor.recovery-codes.regenerate") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const recoveryCodesHtml = data.recovery_codes.map(code => 
                            `<span class="recovery-code">${code}</span>`
                        ).join('');
                        document.getElementById('recovery-codes-list').innerHTML = recoveryCodesHtml;
                        document.getElementById('recovery-codes-section').style.display = 'block';
                        recoveryCodesData = data.recovery_codes;
                        
                        Swal.fire({
                            icon: 'success',
                            title: '{{ __('dashboard.profile.index.success') }}',
                            text: data.message
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: '{{ __('dashboard.profile.index.error') }}',
                            text: data.message
                        });
                    }
                });
            }
        });
    }

    function copySetupKey() {
        const setupKey = document.getElementById('setup-key');
        setupKey.select();
        document.execCommand('copy');
        
        Swal.fire({
            icon: 'success',
            title: '{{ __('dashboard.profile.index.copied') }}',
            text: '{{ __('dashboard.profile.index.setup_key_copied') }}',
            timer: 2000,
            showConfirmButton: false
        });
    }

    function copyRecoveryCodes() {
        const codes = recoveryCodesData.join('\n');
        navigator.clipboard.writeText(codes).then(() => {
            Swal.fire({
                icon: 'success',
                title: '{{ __('dashboard.profile.index.copied') }}',
                text: '{{ __('dashboard.profile.index.recovery_codes_copied') }}',
                timer: 2000,
                showConfirmButton: false
            });
        });
    }

    function copyInitialRecoveryCodes() {
        const codes = recoveryCodesData.join('\n');
        navigator.clipboard.writeText(codes).then(() => {
            Swal.fire({
                icon: 'success',
                title: '{{ __('dashboard.profile.index.copied') }}',
                text: '{{ __('dashboard.profile.index.recovery_codes_copied') }}',
                timer: 2000,
                showConfirmButton: false
            });
        });
    }

    function downloadRecoveryCodes() {
        const codes = recoveryCodesData.join('\n');
        const blob = new Blob([codes], { type: 'text/plain' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'recovery-codes.txt';
        a.click();
        window.URL.revokeObjectURL(url);
    }

    function downloadInitialRecoveryCodes() {
        downloadRecoveryCodes();
    }

    function logoutOtherDevices() {
        Swal.fire({
            title: '{{ __('dashboard.profile.index.are_you_sure') }}',
            text: '{{ __('dashboard.profile.index.logout_other_devices_confirm') }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: '{{ __('dashboard.profile.index.yes_logout_other_devices') }}',
            cancelButtonText: '{{ __('dashboard.profile.index.cancel') }}'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("dashboard.profile.logout-other-devices") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '{{ __('dashboard.profile.index.success') }}',
                            text: data.message
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: '{{ __('dashboard.profile.index.error') }}',
                            text: data.message
                        });
                    }
                });
            }
        });
    }

    function deleteAccount() {
        const form = document.getElementById('delete-account-form');
        const formData = new FormData(form);
        
        fetch('{{ route("dashboard.profile.delete") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-HTTP-Method-Override': 'DELETE'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: '{{ __('dashboard.profile.index.account_deleted') }}',
                    text: data.message,
                    timer: 3000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = '/';
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __('dashboard.profile.index.error') }}',
                    text: data.message
                });
            }
        });
    }

    function updateStaffProfile() {
        const form = document.getElementById('staff-profile-form');
        const formData = new FormData(form);
        
        const skillsInput = formData.get('skills');
        let skillsArray = [];
        
        if (skillsInput && skillsInput.trim()) {
            skillsArray = skillsInput.split(',')
                .map(skill => skill.trim())
                .filter(skill => skill.length > 0);
        }
        
        formData.delete('skills');
        formData.append('skills', JSON.stringify(skillsArray));
        
        fetch('{{ route("dashboard.profile.staff-profile.update") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-HTTP-Method-Override': 'PUT'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: '{{ __('dashboard.profile.index.profile_updated') }}',
                    text: data.message,
                    timer: 3000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __('dashboard.profile.index.error') }}',
                    text: data.message
                });
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: '{{ __('dashboard.profile.index.error') }}',
                text: '{{ __('dashboard.profile.index.something_went_wrong') }}'
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const staffProfileModal = document.getElementById('staff-profile-modal');
        if (staffProfileModal) {
            staffProfileModal.addEventListener('hidden.bs.modal', function () {
                const form = document.getElementById('staff-profile-form');
                if (form) {
                    form.reset();
                }
            });
        }
    });

    document.getElementById('avatar-input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const avatarImg = document.querySelector('.avatar-upload img, .avatar-upload .avatar');
                if (avatarImg.tagName === 'IMG') {
                    avatarImg.src = e.target.result;
                } else {
                    const newImg = document.createElement('img');
                    newImg.src = e.target.result;
                    newImg.className = 'avatar avatar-xl mb-3';
                    newImg.alt = '{{ auth()->user()->name }}';
                    avatarImg.parentNode.replaceChild(newImg, avatarImg);
                }
            };
            reader.readAsDataURL(file);
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        const tabLinks = document.querySelectorAll('[data-bs-toggle="tab"]');
        tabLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                tabLinks.forEach(tab => tab.classList.remove('active'));
                document.querySelectorAll('.tab-pane').forEach(pane => {
                    pane.classList.remove('show', 'active');
                });
                
                this.classList.add('active');
                
                const targetId = this.getAttribute('href').substring(1);
                const targetPane = document.getElementById(targetId);
                if (targetPane) {
                    targetPane.classList.add('show', 'active');
                }
            });
        });
    });
  </script>
@endpush