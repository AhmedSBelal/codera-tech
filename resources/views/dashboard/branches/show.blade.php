{{-- dashboard.branches.show --}}
@extends('layouts.app')

@section('page-title', $branch->getTranslation('name'))
@section('page-pretitle', __('dashboard.branches.show.branch_details'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.branches.index') }}" class="btn btn-secondary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M5 12l14 0" />
      <path d="M5 12l6 6" />
      <path d="M5 12l6 -6" />
    </svg>
    {{ __('dashboard.branches.show.back_to_list') }}
  </a>
  <a href="{{ route('dashboard.branches.edit', $branch) }}" class="btn btn-primary">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
      <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
      <path d="M16 5l3 3" />
    </svg>
    {{ __('dashboard.branches.show.edit') }}
  </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
  <!-- Branch Information Card -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.branches.show.branch_information') }}</h3>
        <div class="ms-auto">
          @if($branch->is_active)
            <span class="badge bg-success">{{ __('dashboard.branches.show.active') }}</span>
          @else
            <span class="badge bg-danger">{{ __('dashboard.branches.show.inactive') }}</span>
          @endif
        </div>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label text-muted">{{ __('dashboard.branches.show.name_ar') }}</label>
            <div class="fw-bold">{{ $branch->getTranslation('name', 'ar') }}</div>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label text-muted">{{ __('dashboard.branches.show.name_en') }}</label>
            <div class="fw-bold">{{ $branch->getTranslation('name', 'en') ?? '-' }}</div>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label text-muted">{{ __('dashboard.branches.show.phone') }}</label>
            <div class="fw-bold">
              @if($branch->phone)
                <a href="tel:{{ $branch->phone }}">{{ $branch->phone }}</a>
              @else
                -
              @endif
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label text-muted">{{ __('dashboard.branches.show.email') }}</label>
            <div class="fw-bold">
              @if($branch->email)
                <a href="mailto:{{ $branch->email }}">{{ $branch->email }}</a>
              @else
                -
              @endif
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label text-muted">{{ __('dashboard.branches.show.address_ar') }}</label>
            <div class="fw-bold">{{ $branch->getTranslation('address', 'ar') ?? '-' }}</div>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label text-muted">{{ __('dashboard.branches.show.address_en') }}</label>
            <div class="fw-bold">{{ $branch->getTranslation('address', 'en') ?? '-' }}</div>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label text-muted">{{ __('dashboard.branches.show.created_at') }}</label>
            <div class="fw-bold">{{ $branch->created_at->format('Y-m-d H:i') }}</div>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label text-muted">{{ __('dashboard.branches.show.updated_at') }}</label>
            <div class="fw-bold">{{ $branch->updated_at->format('Y-m-d H:i') }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Statistics Card -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.branches.show.statistics') }}</h3>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-12 mb-3">
            <div class="d-flex align-items-center">
              <div class="subheader">{{ __('dashboard.branches.show.total_students') }}</div>
              <div class="ms-auto">
                <span class="badge badge-outline text-blue">{{ $branch->students->count() }}</span>
              </div>
            </div>
          </div>
          <div class="col-12 mb-3">
            <div class="d-flex align-items-center">
              <div class="subheader">{{ __('dashboard.branches.show.total_groups') }}</div>
              <div class="ms-auto">
                <span class="badge badge-outline text-green">{{ $branch->groups->count() }}</span>
              </div>
            </div>
          </div>
          <div class="col-12 mb-3">
            <div class="d-flex align-items-center">
              <div class="subheader">{{ __('dashboard.branches.show.total_enrollments') }}</div>
              <div class="ms-auto">
                <span class="badge badge-outline text-purple">{{ $branch->enrollments ? $branch->enrollments->count() : '' }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions Card -->
    <div class="card mt-3">
      <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.branches.show.quick_actions') }}</h3>
      </div>
      <div class="list-group list-group-flush">
        <a href="{{ route('dashboard.branches.edit', $branch) }}" class="list-group-item list-group-item-action">
          <div class="row align-items-center">
            <div class="col-auto">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon text-warning" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                <path d="M16 5l3 3" />
              </svg>
            </div>
            <div class="col text-truncate">
              <span class="text-reset d-block">{{ __('dashboard.branches.show.edit_branch') }}</span>
              <div class="text-muted text-truncate mt-n1">{{ __('dashboard.branches.show.update_branch_info') }}</div>
            </div>
          </div>
        </a>
        <form action="{{ route('dashboard.branches.toggle-status', $branch) }}" method="POST">
          @csrf
          <button type="submit" class="list-group-item list-group-item-action">
            <div class="row align-items-center">
              <div class="col-auto">
                @if($branch->is_active)
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon text-danger" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                    <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                    <path d="M3 3l18 18" />
                  </svg>
                @else
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon text-success" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                    <path d="M12 12m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                    <path d="M22 12c-2.667 4.667 -6 7 -10 7s-7.333 -2.333 -10 -7c2.667 -4.667 6 -7 10 -7s7.333 2.333 10 7" />
                  </svg>
                @endif
              </div>
              <div class="col text-truncate">
                <span class="text-reset d-block">
                  @if($branch->is_active)
                    {{ __('dashboard.branches.show.deactivate_branch') }}
                  @else
                    {{ __('dashboard.branches.show.activate_branch') }}
                  @endif
                </span>
                <div class="text-muted text-truncate mt-n1">{{ __('dashboard.branches.show.change_branch_status') }}</div>
              </div>
            </div>
          </button>
        </form>
        <form action="{{ route('dashboard.branches.destroy', $branch) }}" method="POST" class="delete-form">
          @csrf
          @method('DELETE')
          <button type="submit" class="list-group-item list-group-item-action delete-btn">
            <div class="row align-items-center">
              <div class="col-auto">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon text-danger" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                  <path d="M4 7l16 0" />
                  <path d="M10 11l0 6" />
                  <path d="M14 11l0 6" />
                  <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                  <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                </svg>
              </div>
              <div class="col text-truncate">
                <span class="text-reset d-block">{{ __('dashboard.branches.show.delete_branch') }}</span>
                <div class="text-muted text-truncate mt-n1">{{ __('dashboard.branches.show.permanently_delete_branch') }}</div>
              </div>
            </div>
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('js')
<script>
  // Delete confirmation
  document.querySelector('.delete-btn').addEventListener('click', function(e) {
    e.preventDefault();
    const form = this.closest('.delete-form');
    
    Swal.fire({
      title: '{{ __("dashboard.branches.show.are_you_sure") }}',
      text: '{{ __("dashboard.branches.show.cannot_revert") }}',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#d33',
      cancelButtonColor: '#3085d6',
      confirmButtonText: '{{ __("dashboard.branches.show.yes_delete") }}',
      cancelButtonText: '{{ __("dashboard.branches.show.cancel") }}'
    }).then((result) => {
      if (result.isConfirmed) {
        form.submit();
      }
    });
  });
</script>
@endpush