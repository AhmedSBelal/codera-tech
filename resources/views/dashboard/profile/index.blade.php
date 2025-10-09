{{-- dashboard.profile.index --}}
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
                              <span class="avatar avatar-xl mb-3">{{ substr(auth()->user()->name, 0, 2) }}</span>
                          @endif
                          <div class="avatar-upload-overlay" onclick="document.getElementById('avatar-input').click()">
                              <svg xmlns="http://www.w3.org/2000/svg" class="icon text-white" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                  <circle cx="12" cy="12" r="3"/>
                                  <path d="M12 1a4 4 0 0 1 4 4l1.086 .5a1 1 0 0 0 .748 0l2.166 -1.5a1 1 0 0 1 1.5 .866v12.268a1 1 0 0 1 -1.5 .866l-2.166 -1.5a1 1 0 0 0 -.748 0l-1.086 .5a4 4 0 0 1 -8 0l-1.086 -.5a1 1 0 0 0 -.748 0l-2.166 1.5a1 1 0 0 1 -1.5 -.866v-12.268a1 1 0 0 1 1.5 -.866l2.166 1.5a1 1 0 0 0 .748 0l1.086 -.5a4 4 0 0 1 4 -4z"/>
                              </svg>
                          </div>
                          <input type="file" id="avatar-input" accept="image/*" style="display: none">
                      </div>
                      <h5 class="mb-1">{{ auth()->user()->name }}</h5>
                      <p class="text-secondary mb-3">{{ auth()->user()->email }}</p>
                      @if(auth()->user()->roles->count() > 0)
                          <span class="badge bg-primary">{{ auth()->user()->roles->first()->name }}</span>
                      @endif
                  </div>
                  
                  <div class="list-group list-group-transparent">
                      <a href="#profile-info" class="list-group-item list-group-item-action active" data-bs-toggle="tab">
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                              <circle cx="12" cy="7" r="4"/>
                              <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                          </svg>
                          {{ __('dashboard.profile.index.profile_information') }}
                      </a>
                      <a href="#security" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                              <rect x="3" y="11" width="18" height="10" rx="2" ry="2"/>
                              <circle cx="12" cy="16" r="1"/>
                              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                          </svg>
                          {{ __('dashboard.profile.index.security') }}
                      </a>
                      <a href="#two-factor" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                              <rect x="5" y="11" width="14" height="10" rx="2" ry="2"/>
                              <circle cx="12" cy="16" r="1"/>
                              <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                          </svg>
                          {{ __('dashboard.profile.index.two_factor_authentication') }}
                          @if(auth()->user()->two_factor_secret)
                              <span class="badge bg-green ms-auto">{{ __('dashboard.profile.index.enabled') }}</span>
                          @endif
                      </a>
                      <a href="#sessions" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                              <rect x="4" y="4" width="16" height="16" rx="2"/>
                              <rect x="9" y="9" width="6" height="6"/>
                              <line x1="9" y1="1" x2="9" y2="4"/>
                              <line x1="15" y1="1" x2="15" y2="4"/>
                              <line x1="9" y1="20" x2="9" y2="23"/>
                              <line x1="15" y1="20" x2="15" y2="23"/>
                              <line x1="20" y1="9" x2="23" y2="9"/>
                              <line x1="20" y1="14" x2="23" y2="14"/>
                              <line x1="1" y1="9" x2="4" y2="9"/>
                              <line x1="1" y1="14" x2="4" y2="14"/>
                          </svg>
                          {{ __('dashboard.profile.index.active_sessions') }}
                      </a>
                      <a href="#staff-profile" class="list-group-item list-group-item-action" data-bs-toggle="tab">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                            <path d="M3 21v-4a4 4 0 0 1 4 -4h5a4 4 0 0 1 4 4v4"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            <path d="M12 3a4 4 0 1 0 0 8a4 4 0 0 0 0 -8z"/>
                            <path d="M21 21v-4a4 4 0 0 0 -3 -3.85"/>
                        </svg>
                        {{ __('dashboard.profile.index.staff_profile') }}
                      </a>
                      <a href="#danger-zone" class="list-group-item list-group-item-action text-danger" data-bs-toggle="tab">
                          <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                              <path d="M10.24 3.957l-8.422 14.06a1.989 1.989 0 0 0 1.7 2.983h16.845a1.989 1.989 0 0 0 1.7 -2.983l-8.423 -14.06a1.989 1.989 0 0 0 -3.4 0z"/>
                              <path d="M12 9v4"/>
                              <path d="M12 17h.01"/>
                          </svg>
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
                          <h3 class="card-title">{{ __('dashboard.profile.index.profile_information') }}</h3>
                          <div class="card-actions">
                              <button type="button" class="btn btn-primary" onclick="updateProfile()">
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
                          <h3 class="card-title">{{ __('dashboard.profile.index.change_password') }}</h3>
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
                          <h3 class="card-title">{{ __('dashboard.profile.index.two_factor_authentication') }}</h3>
                      </div>
                      <div class="card-body">
                          @if(auth()->user()->two_factor_secret)
                              <!-- 2FA is enabled -->
                              <div class="alert alert-success">
                                  <div class="d-flex">
                                      <div>
                                          <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                              <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                              <path d="M5 12l5 5l10 -10"/>
                                          </svg>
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
                                          <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                              <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                              <line x1="16" y1="2" x2="16" y2="6"/>
                                              <line x1="8" y1="2" x2="8" y2="6"/>
                                              <line x1="3" y1="10" x2="21" y2="10"/>
                                          </svg>
                                          {{ __('dashboard.profile.index.show_recovery_codes') }}
                                      </button>
                                  </div>
                                  <div class="col-md-6">
                                      <button type="button" class="btn btn-outline-warning w-100 mb-2" onclick="regenerateRecoveryCodes()">
                                          <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                              <path d="M19.95 11a8 8 0 1 0 -.5 4m.5 5v-5h-5"/>
                                          </svg>
                                          {{ __('dashboard.profile.index.regenerate_recovery_codes') }}
                                      </button>
                                  </div>
                              </div>
                              
                              <hr>
                              
                              <button type="button" class="btn btn-danger" onclick="disableTwoFactor()">
                                  <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                      <path d="M3 3l18 18"/>
                                      <path d="M13 13a3 3 0 1 0 -4 -4"/>
                                      <path d="M6.45 6.45l-.4 .55l5.95 5.95v.05a2 2 0 0 0 2.5 1.5l.5 -.5"/>
                                      <path d="M10 10l-2 2"/>
                                      <path d="M14 14l2 -2"/>
                                  </svg>
                                  {{ __('dashboard.profile.index.disable_two_factor') }}
                              </button>
                          @else
                              <!-- 2FA is not enabled -->
                              <div class="alert alert-info">
                                  <div class="d-flex">
                                      <div>
                                          <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                              <circle cx="12" cy="12" r="9"/>
                                              <path d="M12 8l0 4l4 0"/>
                                          </svg>
                                      </div>
                                      <div>
                                          <h4>{{ __('dashboard.profile.index.two_factor_not_enabled') }}</h4>
                                          <div class="text-secondary">{{ __('dashboard.profile.index.two_factor_not_enabled_message') }}</div>
                                      </div>
                                  </div>
                              </div>
                              
                              <button type="button" class="btn btn-primary" onclick="enableTwoFactor()">
                                  <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                      <rect x="5" y="11" width="14" height="10" rx="2" ry="2"/>
                                      <circle cx="12" cy="16" r="1"/>
                                      <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                                  </svg>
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
                                      <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                          <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"/>
                                          <polyline points="7,11 12,16 17,11"/>
                                          <line x1="12" y1="4" x2="12" y2="16"/>
                                      </svg>
                                      {{ __('dashboard.profile.index.download_recovery_codes') }}
                                  </button>
                                  <button type="button" class="btn btn-outline-secondary" onclick="copyRecoveryCodes()">
                                      <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                          <rect x="9" y="9" width="13" height="13" rx="2" ry="2"/>
                                          <path d="M5 15H4a2 2 0 0 1 -2 -2V4a2 2 0 0 1 2 -2h9a2 2 0 0 1 2 2v1"/>
                                      </svg>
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
                          <h3 class="card-title">{{ __('dashboard.profile.index.active_sessions') }}</h3>
                          <div class="card-actions">
                              <button type="button" class="btn btn-warning" onclick="logoutOtherDevices()">
                                  {{ __('dashboard.profile.index.logout_other_devices') }}
                              </button>
                          </div>
                      </div>
                      <div class="card-body">
                          <div class="alert alert-info">
                              <div class="d-flex">
                                  <div>
                                      <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                          <circle cx="12" cy="12" r="9"/>
                                          <path d="M12 8l0 4l4 0"/>
                                      </svg>
                                  </div>
                                  <div>
                                      {{ __('dashboard.profile.index.sessions_info') }}
                                  </div>
                              </div>
                          </div>
                          
                          <div class="divide-y">
                              <div class="row align-items-center py-3">
                                  <div class="col-auto">
                                      <svg xmlns="http://www.w3.org/2000/svg" class="icon text-green" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                          <rect x="4" y="4" width="16" height="16" rx="2"/>
                                          <rect x="9" y="9" width="6" height="6"/>
                                          <line x1="9" y1="1" x2="9" y2="4"/>
                                          <line x1="15" y1="1" x2="15" y2="4"/>
                                          <line x1="9" y1="20" x2="9" y2="23"/>
                                          <line x1="15" y1="20" x2="15" y2="23"/>
                                          <line x1="20" y1="9" x2="23" y2="9"/>
                                          <line x1="20" y1="14" x2="23" y2="14"/>
                                          <line x1="1" y1="9" x2="4" y2="9"/>
                                          <line x1="1" y1="14" x2="4" y2="14"/>
                                      </svg>
                                  </div>
                                  <div class="col">
                                      <div class="text-truncate">
                                          <strong>{{ __('dashboard.profile.index.this_device') }}</strong>
                                          <span class="badge bg-green ms-2">{{ __('dashboard.profile.index.current') }}</span>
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
                            <h3 class="card-title">{{ __('dashboard.profile.index.my_staff_profile') }}</h3>
                            <div class="card-actions">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staff-profile-modal">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M9 7h6a2 2 0 0 1 2 2v9a2 2 0 0 1 -2 2H9a2 2 0 0 1 -2 -2V9a2 2 0 0 1 2 -2"/>
                                        <path d="M9 7V5a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v2"/>
                                        <path d="M9 12h6"/>
                                        <path d="M9 16h6"/>
                                    </svg>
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
                                                    <span class="badge bg-primary">{{ $skill }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Admin Only Section -->
                                <div class="border-top pt-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <h5 class="text-muted mb-0">{{ __('dashboard.profile.index.administrative_settings') }}</h5>
                                        <span class="badge bg-warning ms-2">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12 9a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                                <path d="M12 11l0 7"/>
                                                <path d="M8 11v-1h5"/>
                                                <path d="M16 7v4"/>
                                                <path d="M8 7v4"/>
                                                <path d="M11 18h2"/>
                                            </svg>
                                            {{ __('dashboard.profile.index.admin_only') }}
                                        </span>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label text-muted">{{ __('dashboard.profile.index.public_status') }}</label>
                                                <div class="form-control-plaintext">
                                                    @if(auth()->user()->staffProfile->is_public)
                                                        <span class="badge bg-success">{{ __('dashboard.profile.index.public') }}</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ __('dashboard.profile.index.private') }}</span>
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
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted mb-3" width="48" height="48" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M3 21v-4a4 4 0 0 1 4 -4h5a4 4 0 0 1 4 4v4"/>
                                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                                        <path d="M12 3a4 4 0 1 0 0 8a4 4 0 0 0 0 -8z"/>
                                        <path d="M21 21v-4a4 4 0 0 0 -3 -3.85"/>
                                    </svg>
                                    <h5 class="text-muted">{{ __('dashboard.profile.index.no_staff_profile') }}</h5>
                                    <p class="text-muted">{{ __('dashboard.profile.index.create_profile_message') }}</p>
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staff-profile-modal">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                            <path d="M12 5l0 14"/>
                                            <path d="M5 12l14 0"/>
                                        </svg>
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
                          <h3 class="card-title">{{ __('dashboard.profile.index.danger_zone') }}</h3>
                      </div>
                      <div class="card-body">
                          <div class="alert alert-danger">
                              <div class="d-flex">
                                  <div>
                                      <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                          <path d="M10.24 3.957l-8.422 14.06a1.989 1.989 0 0 0 1.7 2.983h16.845a1.989 1.989 0 0 0 1.7 -2.983l-8.423 -14.06a1.989 1.989 0 0 0 -3.4 0z"/>
                                          <path d="M12 9v4"/>
                                          <path d="M12 17h.01"/>
                                      </svg>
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
                              <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                  <path d="M4 7l16 0"/>
                                  <path d="M10 11l0 6"/>
                                  <path d="M14 11l0 6"/>
                                  <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                  <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                              </svg>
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
                                  {{ __('dashboard.profile.index.download_recovery_codes') }}
                              </button>
                              <button type="button" class="btn btn-outline-secondary" onclick="copyInitialRecoveryCodes()">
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
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon alert-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                          <circle cx="12" cy="12" r="9"/>
                          <path d="M12 8l0 4l4 0"/>
                      </svg>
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
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                          <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                          <path d="M5 12l5 5l10 -10"/>
                      </svg>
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
                
                // Try different approaches to show the modal
                const modalElement = document.getElementById('two-factor-modal');
                
                // Method 1: Try using bootstrap if available
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    const modal = new bootstrap.Modal(modalElement);
                    modal.show();
                }
                // Method 2: Try using jQuery if available
                else if (typeof $ !== 'undefined' && $.fn.modal) {
                    $('#two-factor-modal').modal('show');
                }
                // Method 3: Manual show using CSS classes (fallback)
                else {
                    modalElement.style.display = 'block';
                    modalElement.classList.add('show');
                    modalElement.setAttribute('aria-modal', 'true');
                    modalElement.setAttribute('role', 'dialog');
                    modalElement.removeAttribute('aria-hidden');
                    
                    // Add backdrop
                    const backdrop = document.createElement('div');
                    backdrop.className = 'modal-backdrop fade show';
                    backdrop.id = 'two-factor-modal-backdrop';
                    document.body.appendChild(backdrop);
                    document.body.classList.add('modal-open');
                    
                    // Close modal when clicking outside or on close button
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

    // Helper function to close modal manually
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
                
                // Display recovery codes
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

    // Helper Functions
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

         // Staff Profile Functions
        function updateStaffProfile() {
            const form = document.getElementById('staff-profile-form');
            const formData = new FormData(form);
            
            // Process skills input - Convert to array properly
            const skillsInput = formData.get('skills');
            let skillsArray = [];
            
            if (skillsInput && skillsInput.trim()) {
                skillsArray = skillsInput.split(',')
                    .map(skill => skill.trim())
                    .filter(skill => skill.length > 0);
            }
            
            // Remove the original skills field and add as array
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

    // Reset staff profile form when modal is hidden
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

    // Avatar upload preview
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

    // Tab handling
    document.addEventListener('DOMContentLoaded', function() {
        // Handle tab switching
        const tabLinks = document.querySelectorAll('[data-bs-toggle="tab"]');
        tabLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Remove active class from all tabs and content
                tabLinks.forEach(tab => tab.classList.remove('active'));
                document.querySelectorAll('.tab-pane').forEach(pane => {
                    pane.classList.remove('show', 'active');
                });
                
                // Add active class to clicked tab
                this.classList.add('active');
                
                // Show corresponding content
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