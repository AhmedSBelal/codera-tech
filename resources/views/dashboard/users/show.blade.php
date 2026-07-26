{{-- <!-- resources/views/dashboard/users/show.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.users.show.page_title', ['name' => $user->name]))
@section('page-pretitle', __('dashboard.users.show.page_pretitle'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  @can('update', $user)
    <a href="{{ route('dashboard.users.edit', $user) }}" class="btn btn-primary">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
        <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
        <path d="M16 5l3 3" />
      </svg>
      {{ __('dashboard.users.show.edit_button') }}
    </a>
  @endcan
  
  <a href="{{ route('dashboard.users.index') }}" class="btn">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M9 11l-4 4l4 4m-4 -4h11a4 4 0 0 0 0 -8h-1" />
    </svg>
    {{ __('dashboard.users.show.back_button') }}
  </a>
@endsection

@section('content')
  <div class="row row-cards">
    <!-- User Profile Card -->
    <div class="col-lg-4">
      <div class="card">
        <div class="card-body text-center">
          <div class="mb-3">
            @if($user->avatar)
              <span class="avatar avatar-xl rounded" style="background-image: url({{ Storage::url($user->avatar) }})"></span>
            @else
              <span class="avatar avatar-xl rounded">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
            @endif
          </div>
          
          <h3 class="m-0 mb-1">{{ $user->name }}</h3>
          <div class="text-secondary mb-3">{{ $user->email }}</div>
          
          <div class="mb-3">
            @if($user->is_active)
              <span class="badge bg-success-lt">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                  <path d="M5 12l5 5l10 -10" />
                </svg>
                {{ __('dashboard.users.show.status_active') }}
              </span>
            @else
              <span class="badge bg-danger-lt">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-x" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                  <path d="M18 6l-12 12" />
                  <path d="M6 6l12 12" />
                </svg>
                {{ __('dashboard.users.show.status_inactive') }}
              </span>
            @endif
            
            @if($user->email_verified_at)
              <span class="badge bg-success-lt">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-mail-check" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                  <path d="M11 19h-6a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v6" />
                  <path d="M3 7l9 6l9 -6" />
                  <path d="M15 19l2 2l4 -4" />
                </svg>
                {{ __('dashboard.users.show.verified') }}
              </span>
            @else
              <span class="badge bg-warning-lt">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-mail-x" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                  <path d="M13.5 19h-8.5a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v6" />
                  <path d="M3 7l9 6l9 -6" />
                  <path d="M22 22l-5 -5" />
                  <path d="M17 22l5 -5" />
                </svg>
                {{ __('dashboard.users.show.unverified') }}
              </span>
            @endif
          </div>
          
          @if($user->phone)
            <div class="mb-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1 text-secondary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2a16 16 0 0 1 -15 -15a2 2 0 0 1 2 -2" />
              </svg>
              <span class="text-secondary">{{ $user->phone }}</span>
            </div>
          @endif
          
          <div class="text-secondary">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
              <path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" />
              <path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" />
            </svg>
            {{ $user->address ?? __('dashboard.users.show.no_address') }}
          </div>
        </div>
        
        <div class="card-footer">
          <div class="row">
            <div class="col">
              <div class="text-secondary small">{{ __('dashboard.users.show.joined') }}</div>
              <div class="fw-bold">{{ $user->created_at->format('d M, Y') }}</div>
            </div>
            <div class="col">
              <div class="text-secondary small">{{ __('dashboard.users.show.last_update') }}</div>
              <div class="fw-bold">{{ $user->updated_at->diffForHumans() }}</div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Quick Actions Card -->
      @can('update', $user)
        <div class="card mt-3">
          <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.users.show.quick_actions') }}</h3>
          </div>
          <div class="list-group list-group-flush">
            @if(!$user->email_verified_at)
              <form action="{{ route('dashboard.users.resend-verification', $user) }}" method="POST" class="list-group-item list-group-item-action p-0">
                @csrf
                <button type="submit" class="btn btn-ghost-secondary w-100 text-start">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-primary" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                    <path d="M3 7l9 6l9 -6" />
                  </svg>
                  {{ __('dashboard.users.show.resend_verification') }}
                </button>
              </form>
            @endif
            
            @if($user->id !== auth()->id())
              <form action="{{ route('dashboard.users.toggle-status', $user) }}" method="POST" class="list-group-item list-group-item-action p-0">
                @csrf
                <button type="submit" class="btn btn-ghost-secondary w-100 text-start">
                  @if($user->is_active)
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-warning" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                      <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                      <path d="M3 3l18 18" />
                    </svg>
                    {{ __('dashboard.users.show.deactivate_account') }}
                  @else
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                      <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                    </svg>
                    {{ __('dashboard.users.show.activate_account') }}
                  @endif
                </button>
              </form>
            @endif
            !-- Staff Profile Action -->
            <a href="{{ route('dashboard.users.staff-profile.show', $user) }}" class="list-group-item list-group-item-action">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2 text-info" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M3 21v-4a4 4 0 0 1 4 -4h5a4 4 0 0 1 4 4v4"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                <path d="M12 3a4 4 0 1 0 0 8a4 4 0 0 0 0 -8z"/>
                <path d="M21 21v-4a4 4 0 0 0 -3 -3.85"/>
              </svg>
              {{ $user->staffProfile ? __('dashboard.users.show.edit_staff_profile') : __('dashboard.users.show.create_staff_profile') }}
            </a>
          </div>
        </div>
      @endcan
    </div>
    
    <!-- User Details -->
    <div class="col-lg-8">
      <!-- Basic Information -->
      <div class="card mb-3">
        <div class="card-header">
          <h3 class="card-title">{{ __('dashboard.users.show.basic_info_title') }}</h3>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-secondary small">{{ __('dashboard.users.show.full_name') }}</label>
                <div class="fw-bold">{{ $user->name }}</div>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-secondary small">{{ __('dashboard.users.show.email') }}</label>
                <div class="fw-bold">{{ $user->email }}</div>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-secondary small">{{ __('dashboard.users.show.phone') }}</label>
                <div class="fw-bold">{{ $user->phone ?? '—' }}</div>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-secondary small">{{ __('dashboard.users.show.address') }}</label>
                <div class="fw-bold">{{ $user->address ?? '—' }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Roles & Permissions -->
      <div class="card mb-3">
        <div class="card-header">
          <h3 class="card-title">{{ __('dashboard.users.show.roles_permissions_title') }}</h3>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label text-secondary small">{{ __('dashboard.users.show.roles') }}</label>
              <div>
                @forelse($user->roles as $role)
                  <span class="badge bg-primary-lt me-1 mb-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-shield" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                    </svg>
                    {{ $role->label ?? $role->name }}
                  </span>
                @empty
                  <span class="text-secondary">{{ __('dashboard.users.show.no_roles') }}</span>
                @endforelse
              </div>
            </div>
            
            <div class="col-12">
              <label class="form-label text-secondary small">{{ __('dashboard.users.show.direct_permissions') }}</label>
              <div>
                @forelse($user->permissions as $permission)
                  <span class="badge bg-info-lt me-1 mb-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-key" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M16.555 3.843l3.602 3.602a2.877 2.877 0 0 1 0 4.069l-2.643 2.643a2.877 2.877 0 0 1 -4.069 0l-.301 -.301l-6.558 6.558a2 2 0 0 1 -1.239 .578l-.175 .008h-1.172a1 1 0 0 1 -.993 -.883l-.007 -.117v-1.172a2 2 0 0 1 .467 -1.284l.119 -.13l.414 -.414h2v-2h2v-2l2.144 -2.144l-.301 -.301a2.877 2.877 0 0 1 0 -4.069l2.643 -2.643a2.877 2.877 0 0 1 4.069 0z" />
                      <path d="M15 9h.01" />
                    </svg>
                    {{ $permission->label ?? $permission->name }}
                  </span>
                @empty
                  <span class="text-secondary">{{ __('dashboard.users.show.no_permissions') }}</span>
                @endforelse
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Branches -->
      <div class="card mb-3">
        <div class="card-header">
          <h3 class="card-title">{{ __('dashboard.users.show.branches_title') }}</h3>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label text-secondary small">{{ __('dashboard.users.show.branches') }}</label>
              <div>
                @forelse($user->branches as $branch)
                  <span class="badge bg-secondary-lt me-1 mb-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-building" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                      <path d="M3 21l18 0" />
                      <path d="M5 21v-14l8 -7v21" />
                      <path d="M19 21v-10l-6 -4" />
                    </svg>
                    {{ $branch->name }}
                  </span>
                @empty
                  <span class="text-secondary">{{ __('dashboard.users.show.no_branches') }}</span>
                @endforelse
              </div>
            </div>
          </div>
        </div>
      </div>

            <!-- Staff Profile -->
      <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h3 class="card-title">{{ __('dashboard.users.show.staff_profile_title') }}</h3>
          <div class="card-actions">
            <a href="{{ route('dashboard.users.staff-profile.show', $user) }}" class="btn btn-sm btn-primary">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                <path d="M16 5l3 3"/>
              </svg>
              {{ $user->staffProfile ? __('dashboard.users.show.edit_profile') : __('dashboard.users.show.create_profile') }}
            </a>
          </div>
        </div>
        <div class="card-body">
          @if($user->staffProfile)
            <div class="row g-3">
              <!-- Job Title -->
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-secondary small">{{ __('dashboard.users.show.job_title') }}</label>
                  <div class="fw-bold">
                    {{ $user->staffProfile->job_title ?: '—' }}
                    @if($user->staffProfile->getTranslation('job_title', 'en'))
                      <span class="text-secondary">({{ $user->staffProfile->getTranslation('job_title', 'en') }})</span>
                    @endif
                  </div>
                </div>
              </div>
              
              <!-- Hire Date -->
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-secondary small">{{ __('dashboard.users.show.hire_date') }}</label>
                  <div class="fw-bold">{{ $user->staffProfile->hire_date?->format('d M, Y') ?: '—' }}</div>
                </div>
              </div>
              
              <!-- Biography -->
              <div class="col-12">
                <div class="mb-3">
                  <label class="form-label text-secondary small">{{ __('dashboard.users.show.biography') }}</label>
                  <div class="fw-bold">
                    @if($user->staffProfile->bio)
                      <div class="mb-2">
                        <strong>{{ __('dashboard.users.show.arabic') }}:</strong> {{ $user->staffProfile->bio }}
                      </div>
                      @if($user->staffProfile->getTranslation('bio', 'en'))
                        <div>
                          <strong>{{ __('dashboard.users.show.english') }}:</strong> {{ $user->staffProfile->getTranslation('bio', 'en') }}
                        </div>
                      @endif
                    @else
                      —
                    @endif
                  </div>
                </div>
              </div>
              
              <!-- Skills -->
              <div class="col-12">
                <div class="mb-3">
                  <label class="form-label text-secondary small">{{ __('dashboard.users.show.skills') }}</label>
                  <div>
                    @if($user->staffProfile->skills && count($user->staffProfile->skills) > 0)
                      <div class="d-flex flex-wrap gap-1">
                        @foreach($user->staffProfile->skills as $skill)
                          <span class="badge bg-primary-lt">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                              <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                              <path d="M9 12l2 2l4 -4"/>
                              <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3"/>
                            </svg>
                            {{ $skill }}
                          </span>
                        @endforeach
                      </div>
                    @else
                      <span class="text-secondary">—</span>
                    @endif
                  </div>
                </div>
              </div>
              
              <!-- Administrative Settings -->
              <div class="col-12">
                <div class="border-top pt-3">
                  <h5 class="text-muted mb-3">{{ __('dashboard.users.show.administrative_settings') }}</h5>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label class="form-label text-secondary small">{{ __('dashboard.users.show.public_status') }}</label>
                        <div>
                          @if($user->staffProfile->is_public)
                            <span class="badge bg-success-lt">
                              <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                              </svg>
                              {{ __('dashboard.users.show.public') }}
                            </span>
                          @else
                            <span class="badge bg-secondary-lt">
                              <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                                <path d="M3 3l18 18"/>
                              </svg>
                              {{ __('dashboard.users.show.private') }}
                            </span>
                          @endif
                        </div>
                      </div>
                    </div>
                    
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label class="form-label text-secondary small">{{ __('dashboard.users.show.display_order') }}</label>
                        <div class="fw-bold">{{ $user->staffProfile->public_order ?? 0 }}</div>
                      </div>
                    </div>
                  </div>
                  
                  @if($user->staffProfile->salary_notes)
                    <div class="row">
                      <div class="col-12">
                        <div class="mb-3">
                          <label class="form-label text-secondary small">{{ __('dashboard.users.show.salary_notes') }}</label>
                          <div class="fw-bold text-warning">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                              <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                              <path d="M12 9v2m0 4v.01"/>
                              <path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75"/>
                            </svg>
                            {{ $user->staffProfile->salary_notes }}
                          </div>
                        </div>
                      </div>
                    </div>
                  @endif
                </div>
              </div>
            </div>
          @else
            <div class="text-center py-4">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon text-muted mb-3" width="48" height="48" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M3 21v-4a4 4 0 0 1 4 -4h5a4 4 0 0 1 4 4v4"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                <path d="M12 3a4 4 0 1 0 0 8a4 4 0 0 0 0 -8z"/>
                <path d="M21 21v-4a4 4 0 0 0 -3 -3.85"/>
              </svg>
              <h5 class="text-muted">{{ __('dashboard.users.show.no_staff_profile') }}</h5>
              <p class="text-secondary">{{ __('dashboard.users.show.no_staff_profile_message') }}</p>
              <a href="{{ route('dashboard.users.staff-profile.show', $user) }}" class="btn btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                  <path d="M12 5l0 14"/>
                  <path d="M5 12l14 0"/>
                </svg>
                {{ __('dashboard.users.show.create_staff_profile') }}
              </a>
            </div>
          @endif
        </div>
      </div>

      
      <!-- Audit Information -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ __('dashboard.users.show.audit_title') }}</h3>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-secondary small">{{ __('dashboard.users.show.created_at') }}</label>
                <div class="fw-bold">
                  {{ $user->created_at->format('d M, Y - H:i') }}
                  <span class="text-secondary">({{ $user->created_at->diffForHumans() }})</span>
                </div>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-secondary small">{{ __('dashboard.users.show.created_by') }}</label>
                <div class="fw-bold">
                  @if($user->creator)
                    <a href="{{ route('dashboard.users.show', $user->creator) }}" class="text-decoration-none">
                      {{ $user->creator->name }}
                    </a>
                  @else
                    <span class="text-secondary">—</span>
                  @endif
                </div>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-secondary small">{{ __('dashboard.users.show.updated_at') }}</label>
                <div class="fw-bold">
                  {{ $user->updated_at->format('d M, Y - H:i') }}
                  <span class="text-secondary">({{ $user->updated_at->diffForHumans() }})</span>
                </div>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-secondary small">{{ __('dashboard.users.show.updated_by') }}</label>
                <div class="fw-bold">
                  @if($user->updater)
                    <a href="{{ route('dashboard.users.show', $user->updater) }}" class="text-decoration-none">
                      {{ $user->updater->name }}
                    </a>
                  @else
                    <span class="text-secondary">—</span>
                  @endif
                </div>
              </div>
            </div>
            
            @if($user->email_verified_at)
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-secondary small">{{ __('dashboard.users.show.verified_at') }}</label>
                  <div class="fw-bold">
                    {{ $user->email_verified_at->format('d M, Y - H:i') }}
                    <span class="text-secondary">({{ $user->email_verified_at->diffForHumans() }})</span>
                  </div>
                </div>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Handle toggle status form submission with AJAX (optional enhancement)
      const toggleStatusForm = document.querySelector('form[action*="toggle-status"]');
      if (toggleStatusForm) {
        toggleStatusForm.addEventListener('submit', function(e) {
          // You can add AJAX handling here if needed
          // For now, it will work with standard form submission
        });
      }
    });
  </script>
@endpush --}}

<!-- resources/views/dashboard/users/show.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.users.show.page_title', ['name' => $user->name]))
@section('page-pretitle', __('dashboard.users.show.page_pretitle'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  @can('update', $user)
    <a href="{{ route('dashboard.users.edit', $user) }}" class="btn btn-primary">
      <x-icon name="edit" class="icon me-2" />
      {{ __('dashboard.users.show.edit_button') }}
    </a>
  @endcan
  
  <a href="{{ route('dashboard.users.index') }}" class="btn btn-ghost-secondary">
    <x-icon name="arrow-left" class="icon me-2" />
    {{ __('dashboard.users.show.back_button') }}
  </a>
@endsection

@section('content')
  <div class="row row-cards">
    <!-- User Profile Card -->
    <div class="col-lg-4">
      <div class="card">
        <div class="card-body text-center">
          <div class="mb-3">
            @if($user->avatar)
              <span class="avatar avatar-xl rounded" style="background-image: url({{ Storage::url($user->avatar) }})"></span>
            @else
              <span class="avatar avatar-xl rounded bg-primary-lt text-primary">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
            @endif
          </div>
          
          <h3 class="m-0 mb-1">{{ $user->name }}</h3>
          <div class="text-secondary mb-3">{{ $user->email }}</div>
          
          <div class="mb-3">
            @if($user->is_active)
              <span class="badge bg-success-lt text-success">
                <x-icon name="check" class="icon icon-sm me-1" />
                {{ __('dashboard.users.show.status_active') }}
              </span>
            @else
              <span class="badge bg-danger-lt text-danger">
                <x-icon name="x" class="icon icon-sm me-1" />
                {{ __('dashboard.users.show.status_inactive') }}
              </span>
            @endif
            
            @if($user->email_verified_at)
              <span class="badge bg-success-lt text-success">
                <x-icon name="mail" class="icon icon-sm me-1" />
                {{ __('dashboard.users.show.verified') }}
              </span>
            @else
              <span class="badge bg-warning-lt text-warning">
                <x-icon name="mail" class="icon icon-sm me-1" />
                {{ __('dashboard.users.show.unverified') }}
              </span>
            @endif
          </div>
          
          @if($user->phone)
            <div class="mb-2">
              <x-icon name="phone" class="icon icon-sm me-1 text-secondary" />
              <span class="text-secondary">{{ $user->phone }}</span>
            </div>
          @endif
          
          <div class="text-secondary">
            <x-icon name="map-pin" class="icon icon-sm me-1" />
            {{ $user->address ?? __('dashboard.users.show.no_address') }}
          </div>
        </div>
        
        <div class="card-footer">
          <div class="row">
            <div class="col">
              <div class="text-secondary small">{{ __('dashboard.users.show.joined') }}</div>
              <div class="fw-bold">{{ $user->created_at->format('d M, Y') }}</div>
            </div>
            <div class="col">
              <div class="text-secondary small">{{ __('dashboard.users.show.last_update') }}</div>
              <div class="fw-bold">{{ $user->updated_at->diffForHumans() }}</div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Quick Actions Card -->
      @can('update', $user)
        <div class="card mt-3">
          <div class="card-header">
            <h3 class="card-title">{{ __('dashboard.users.show.quick_actions') }}</h3>
          </div>
          <div class="list-group list-group-flush">
            @if(!$user->email_verified_at)
              <form action="{{ route('dashboard.users.resend-verification', $user) }}" method="POST" class="list-group-item list-group-item-action p-0">
                @csrf
                <button type="submit" class="btn btn-ghost-secondary w-100 text-start">
                  <x-icon name="mail" class="icon me-2 text-primary" />
                  {{ __('dashboard.users.show.resend_verification') }}
                </button>
              </form>
            @endif
            
            @if($user->id !== auth()->id())
              <form action="{{ route('dashboard.users.toggle-status', $user) }}" method="POST" class="list-group-item list-group-item-action p-0">
                @csrf
                <button type="submit" class="btn btn-ghost-secondary w-100 text-start">
                  @if($user->is_active)
                    <x-icon name="toggle-off" class="icon me-2 text-warning" />
                    {{ __('dashboard.users.show.deactivate_account') }}
                  @else
                    <x-icon name="toggle-on" class="icon me-2 text-success" />
                    {{ __('dashboard.users.show.activate_account') }}
                  @endif
                </button>
              </form>
            @endif
            
            <!-- Staff Profile Action -->
            <a href="{{ route('dashboard.users.staff-profile.show', $user) }}" class="list-group-item list-group-item-action">
              <x-icon name="users" class="icon me-2 text-info" />
              {{ $user->staffProfile ? __('dashboard.users.show.edit_staff_profile') : __('dashboard.users.show.create_staff_profile') }}
            </a>
          </div>
        </div>
      @endcan
    </div>
    
    <!-- User Details -->
    <div class="col-lg-8">
      <!-- Basic Information -->
      <div class="card mb-3">
        <div class="card-header">
          <h3 class="card-title">
            <x-icon name="user" class="icon me-2" />
            {{ __('dashboard.users.show.basic_info_title') }}
          </h3>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-secondary small">{{ __('dashboard.users.show.full_name') }}</label>
                <div class="fw-bold">{{ $user->name }}</div>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-secondary small">{{ __('dashboard.users.show.email') }}</label>
                <div class="fw-bold">{{ $user->email }}</div>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-secondary small">{{ __('dashboard.users.show.phone') }}</label>
                <div class="fw-bold">{{ $user->phone ?? '—' }}</div>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-secondary small">{{ __('dashboard.users.show.address') }}</label>
                <div class="fw-bold">{{ $user->address ?? '—' }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Roles & Permissions -->
      <div class="card mb-3">
        <div class="card-header">
          <h3 class="card-title">
            <x-icon name="shield" class="icon me-2" />
            {{ __('dashboard.users.show.roles_permissions_title') }}
          </h3>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label text-secondary small">{{ __('dashboard.users.show.roles') }}</label>
              <div>
                @forelse($user->roles as $role)
                  <span class="badge bg-primary-lt text-primary me-1 mb-1">
                    <x-icon name="shield" class="icon icon-sm me-1" />
                    {{ $role->label ?? $role->name }}
                  </span>
                @empty
                  <span class="text-secondary">{{ __('dashboard.users.show.no_roles') }}</span>
                @endforelse
              </div>
            </div>
            
            <div class="col-12">
              <label class="form-label text-secondary small">{{ __('dashboard.users.show.direct_permissions') }}</label>
              <div>
                @forelse($user->permissions as $permission)
                  <span class="badge bg-info-lt text-info me-1 mb-1">
                    <x-icon name="key" class="icon icon-sm me-1" />
                    {{ $permission->label ?? $permission->name }}
                  </span>
                @empty
                  <span class="text-secondary">{{ __('dashboard.users.show.no_permissions') }}</span>
                @endforelse
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Branches -->
      <div class="card mb-3">
        <div class="card-header">
          <h3 class="card-title">
            <x-icon name="building" class="icon me-2" />
            {{ __('dashboard.users.show.branches_title') }}
          </h3>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label text-secondary small">{{ __('dashboard.users.show.branches') }}</label>
              <div>
                @forelse($user->branches as $branch)
                  <span class="badge bg-secondary-lt text-secondary me-1 mb-1">
                    <x-icon name="building" class="icon icon-sm me-1" />
                    {{ $branch->name }}
                  </span>
                @empty
                  <span class="text-secondary">{{ __('dashboard.users.show.no_branches') }}</span>
                @endforelse
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Staff Profile -->
      <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h3 class="card-title">
            <x-icon name="users" class="icon me-2" />
            {{ __('dashboard.users.show.staff_profile_title') }}
          </h3>
          <div class="card-actions">
            <a href="{{ route('dashboard.users.staff-profile.show', $user) }}" class="btn btn-sm btn-primary">
              <x-icon name="edit" class="icon me-1" />
              {{ $user->staffProfile ? __('dashboard.users.show.edit_profile') : __('dashboard.users.show.create_profile') }}
            </a>
          </div>
        </div>
        <div class="card-body">
          @if($user->staffProfile)
            <div class="row g-3">
              <!-- Job Title -->
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-secondary small">{{ __('dashboard.users.show.job_title') }}</label>
                  <div class="fw-bold">
                    {{ $user->staffProfile->job_title ?: '—' }}
                    @if($user->staffProfile->getTranslation('job_title', 'en'))
                      <span class="text-secondary">({{ $user->staffProfile->getTranslation('job_title', 'en') }})</span>
                    @endif
                  </div>
                </div>
              </div>
              
              <!-- Hire Date -->
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-secondary small">{{ __('dashboard.users.show.hire_date') }}</label>
                  <div class="fw-bold">{{ $user->staffProfile->hire_date?->format('d M, Y') ?: '—' }}</div>
                </div>
              </div>
              
              <!-- Biography -->
              <div class="col-12">
                <div class="mb-3">
                  <label class="form-label text-secondary small">{{ __('dashboard.users.show.biography') }}</label>
                  <div class="fw-bold">
                    @if($user->staffProfile->bio)
                      <div class="mb-2">
                        <strong>{{ __('dashboard.users.show.arabic') }}:</strong> {{ $user->staffProfile->bio }}
                      </div>
                      @if($user->staffProfile->getTranslation('bio', 'en'))
                        <div>
                          <strong>{{ __('dashboard.users.show.english') }}:</strong> {{ $user->staffProfile->getTranslation('bio', 'en') }}
                        </div>
                      @endif
                    @else
                      —
                    @endif
                  </div>
                </div>
              </div>
              
              <!-- Skills -->
              <div class="col-12">
                <div class="mb-3">
                  <label class="form-label text-secondary small">{{ __('dashboard.users.show.skills') }}</label>
                  <div>
                    @if($user->staffProfile->skills && count($user->staffProfile->skills) > 0)
                      <div class="d-flex flex-wrap gap-1">
                        @foreach($user->staffProfile->skills as $skill)
                          <span class="badge bg-primary-lt text-primary">
                            <x-icon name="check" class="icon icon-sm me-1" />
                            {{ $skill }}
                          </span>
                        @endforeach
                      </div>
                    @else
                      <span class="text-secondary">—</span>
                    @endif
                  </div>
                </div>
              </div>
              
              <!-- Administrative Settings -->
              <div class="col-12">
                <div class="border-top pt-3">
                  <h5 class="text-muted mb-3">{{ __('dashboard.users.show.administrative_settings') }}</h5>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label class="form-label text-secondary small">{{ __('dashboard.users.show.public_status') }}</label>
                        <div>
                          @if($user->staffProfile->is_public)
                            <span class="badge bg-success-lt text-success">
                              <x-icon name="eye" class="icon icon-sm me-1" />
                              {{ __('dashboard.users.show.public') }}
                            </span>
                          @else
                            <span class="badge bg-secondary-lt text-secondary">
                              <x-icon name="eye-off" class="icon icon-sm me-1" />
                              {{ __('dashboard.users.show.private') }}
                            </span>
                          @endif
                        </div>
                      </div>
                    </div>
                    
                    <div class="col-md-6">
                      <div class="mb-3">
                        <label class="form-label text-secondary small">{{ __('dashboard.users.show.display_order') }}</label>
                        <div class="fw-bold">{{ $user->staffProfile->public_order ?? 0 }}</div>
                      </div>
                    </div>
                  </div>
                  
                  @if($user->staffProfile->salary_notes)
                    <div class="row">
                      <div class="col-12">
                        <div class="mb-3">
                          <label class="form-label text-secondary small">{{ __('dashboard.users.show.salary_notes') }}</label>
                          <div class="fw-bold text-warning">
                            <x-icon name="alert-triangle" class="icon icon-sm me-1" />
                            {{ $user->staffProfile->salary_notes }}
                          </div>
                        </div>
                      </div>
                    </div>
                  @endif
                </div>
              </div>
            </div>
          @else
            <div class="text-center py-4">
              <x-icon name="user-off" class="icon icon-4x text-muted mb-3" />
              <h5 class="text-muted">{{ __('dashboard.users.show.no_staff_profile') }}</h5>
              <p class="text-secondary">{{ __('dashboard.users.show.no_staff_profile_message') }}</p>
              <a href="{{ route('dashboard.users.staff-profile.show', $user) }}" class="btn btn-primary">
                <x-icon name="plus" class="icon me-1" />
                {{ __('dashboard.users.show.create_staff_profile') }}
              </a>
            </div>
          @endif
        </div>
      </div>

      <!-- Audit Information -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <x-icon name="clock" class="icon me-2" />
            {{ __('dashboard.users.show.audit_title') }}
          </h3>
        </div>
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-secondary small">{{ __('dashboard.users.show.created_at') }}</label>
                <div class="fw-bold">
                  {{ $user->created_at->format('d M, Y - H:i') }}
                  <span class="text-secondary">({{ $user->created_at->diffForHumans() }})</span>
                </div>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-secondary small">{{ __('dashboard.users.show.created_by') }}</label>
                <div class="fw-bold">
                  @if($user->creator)
                    <a href="{{ route('dashboard.users.show', $user->creator) }}" class="text-decoration-none">
                      {{ $user->creator->name }}
                    </a>
                  @else
                    <span class="text-secondary">—</span>
                  @endif
                </div>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-secondary small">{{ __('dashboard.users.show.updated_at') }}</label>
                <div class="fw-bold">
                  {{ $user->updated_at->format('d M, Y - H:i') }}
                  <span class="text-secondary">({{ $user->updated_at->diffForHumans() }})</span>
                </div>
              </div>
            </div>
            
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label text-secondary small">{{ __('dashboard.users.show.updated_by') }}</label>
                <div class="fw-bold">
                  @if($user->updater)
                    <a href="{{ route('dashboard.users.show', $user->updater) }}" class="text-decoration-none">
                      {{ $user->updater->name }}
                    </a>
                  @else
                    <span class="text-secondary">—</span>
                  @endif
                </div>
              </div>
            </div>
            
            @if($user->email_verified_at)
              <div class="col-md-6">
                <div class="mb-3">
                  <label class="form-label text-secondary small">{{ __('dashboard.users.show.verified_at') }}</label>
                  <div class="fw-bold">
                    {{ $user->email_verified_at->format('d M, Y - H:i') }}
                    <span class="text-secondary">({{ $user->email_verified_at->diffForHumans() }})</span>
                  </div>
                </div>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Handle toggle status form submission with AJAX (optional enhancement)
      const toggleStatusForm = document.querySelector('form[action*="toggle-status"]');
      if (toggleStatusForm) {
        toggleStatusForm.addEventListener('submit', function(e) {
          // You can add AJAX handling here if needed
          // For now, it will work with standard form submission
        });
      }
    });
  </script>
@endpush