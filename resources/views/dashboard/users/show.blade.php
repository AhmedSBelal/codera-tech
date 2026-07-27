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
@endpush --}}


<!-- resources/views/dashboard/users/show.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.users.show.page_title', ['name' => $user->name]))
@section('page-pretitle', __('dashboard.users.show.page_pretitle'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  @can(\App\Enums\Permission::EDIT_USERS->value)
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
      <div class="card mt-3">
        <div class="card-header">
          <h3 class="card-title">{{ __('dashboard.users.show.quick_actions') }}</h3>
        </div>
        <div class="list-group list-group-flush">
          @if(!$user->email_verified_at)
            @can(\App\Enums\Permission::RESEND_USER_VERIFICATION->value)
              <form action="{{ route('dashboard.users.resend-verification', $user) }}" method="POST" class="list-group-item list-group-item-action p-0">
                @csrf
                <button type="submit" class="btn btn-ghost-secondary w-100 text-start">
                  <x-icon name="mail" class="icon me-2 text-primary" />
                  {{ __('dashboard.users.show.resend_verification') }}
                </button>
              </form>
            @endcan
          @endif
          
          @if($user->id !== auth()->id())
            @can(\App\Enums\Permission::EDIT_USERS->value)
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
            @endcan
          @endif
          
          <!-- Staff Profile Action -->
          @can(\App\Enums\Permission::MANAGE_STAFF_PROFILES->value)
            <a href="{{ route('dashboard.users.staff-profile.show', $user) }}" class="list-group-item list-group-item-action">
              <x-icon name="users" class="icon me-2 text-info" />
              {{ $user->staffProfile ? __('dashboard.users.show.edit_staff_profile') : __('dashboard.users.show.create_staff_profile') }}
            </a>
          @endcan
        </div>
      </div>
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
          @can(\App\Enums\Permission::MANAGE_STAFF_PROFILES->value)
            <div class="card-actions">
              <a href="{{ route('dashboard.users.staff-profile.show', $user) }}" class="btn btn-sm btn-primary">
                <x-icon name="edit" class="icon me-1" />
                {{ $user->staffProfile ? __('dashboard.users.show.edit_profile') : __('dashboard.users.show.create_profile') }}
              </a>
            </div>
          @endcan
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
              @can(\App\Enums\Permission::MANAGE_STAFF_PROFILES->value)
                <a href="{{ route('dashboard.users.staff-profile.show', $user) }}" class="btn btn-primary">
                  <x-icon name="plus" class="icon me-1" />
                  {{ __('dashboard.users.show.create_staff_profile') }}
                </a>
              @endcan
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
    const toggleStatusForm = document.querySelector('form[action*="toggle-status"]');
    
    if (toggleStatusForm) {
        toggleStatusForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const button = form.querySelector('button');
            const isActive = button.querySelector('[name="toggle-on"]') !== null;
            
            // SweetAlert2 Confirmation
            Swal.fire({
                title: isActive 
                    ? '{{ __("dashboard.users.show.deactivate_confirm_title") }}'
                    : '{{ __("dashboard.users.show.activate_confirm_title") }}',
                text: isActive 
                    ? '{{ __("dashboard.users.show.deactivate_confirm_text") }}'
                    : '{{ __("dashboard.users.show.activate_confirm_text") }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: isActive ? '#f59f00' : '#2fb344',
                cancelButtonColor: '#6c757d',
                confirmButtonText: isActive 
                    ? '{{ __("dashboard.users.show.yes_deactivate") }}'
                    : '{{ __("dashboard.users.show.yes_activate") }}',
                cancelButtonText: '{{ __("dashboard.users.show.cancel") }}',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: '{{ __("dashboard.users.show.processing") }}',
                        text: '{{ __("dashboard.users.show.please_wait") }}',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    // Submit via AJAX
                    fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: new FormData(form)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Show success toast
                            Swal.fire({
                                icon: 'success',
                                title: data.toast?.title || '{{ __("dashboard.users.show.success") }}',
                                text: data.toast?.text || data.message,
                                timer: 3000,
                                showConfirmButton: false,
                                position: 'top-end',
                                toast: true
                            }).then(() => {
                                // Reload page after success
                                window.location.reload();
                            });
                        } else {
                            // Show error
                            Swal.fire({
                                icon: 'error',
                                title: data.toast?.title || '{{ __("dashboard.users.show.error") }}',
                                text: data.toast?.text || data.message || '{{ __("dashboard.users.show.something_went_wrong") }}',
                                position: 'top-end',
                                toast: true,
                                timer: 4000,
                                showConfirmButton: false
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: '{{ __("dashboard.users.show.error") }}',
                            text: '{{ __("dashboard.users.show.something_went_wrong") }}',
                            position: 'top-end',
                            toast: true,
                            timer: 4000,
                            showConfirmButton: false
                        });
                    });
                }
            });
        });
    }
});
</script>
@endpush