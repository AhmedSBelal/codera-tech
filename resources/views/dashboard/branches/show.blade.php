{{-- resources/views/dashboard/branches/show.blade.php --}}
@extends('layouts.app')

@section('page-title', $branch->getTranslation('name'))
@section('page-pretitle', __('dashboard.branches.show.branch_details'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.branches.index') }}" class="btn btn-ghost-secondary">
    <x-icon name="arrow-left" class="icon me-2" />
    {{ __('dashboard.branches.show.back_to_list') }}
  </a>
  <a href="{{ route('dashboard.branches.edit', $branch) }}" class="btn btn-primary">
    <x-icon name="edit" class="icon me-2" />
    {{ __('dashboard.branches.show.edit') }}
  </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
  {{-- ════════════════════════════════════════════════════
       Branch Header Card
  ════════════════════════════════════════════════════ --}}
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-auto">
            <div class="avatar avatar-lg bg-primary-lt text-primary">
              <x-icon name="building" class="icon" style="width: 32px; height: 32px;" />
            </div>
          </div>
          <div class="col">
            <div class="d-flex align-items-center mb-2">
              <h2 class="page-title mb-0">{{ $branch->getTranslation('name', 'ar') }}</h2>
              <div class="ms-3">
                @if($branch->is_active)
                  <span class="badge bg-green-lt text-green">
                    <x-icon name="circle-check" class="icon icon-sm me-1" />
                    {{ __('dashboard.branches.show.active') }}
                  </span>
                @else
                  <span class="badge bg-secondary-lt text-secondary">
                    <x-icon name="circle-x" class="icon icon-sm me-1" />
                    {{ __('dashboard.branches.show.inactive') }}
                  </span>
                @endif
              </div>
            </div>
            @if($branch->getTranslation('name', 'en'))
              <div class="text-muted">{{ $branch->getTranslation('name', 'en') }}</div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ════════════════════════════════════════════════════
       Statistics Cards
  ════════════════════════════════════════════════════ --}}
  <div class="col-sm-6 col-lg-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="flex-grow-1">
            <div class="text-truncate text-muted small">{{ __('dashboard.branches.show.total_students') }}</div>
            <div class="h1 mb-0 text-primary">{{ $branch->students->count() }}</div>
          </div>
          <div class="ms-3">
            <div class="avatar avatar-md bg-primary-lt text-primary">
              <x-icon name="users" class="icon" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-lg-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="flex-grow-1">
            <div class="text-truncate text-muted small">{{ __('dashboard.branches.show.total_groups') }}</div>
            <div class="h1 mb-0 text-success">{{ $branch->groups->count() }}</div>
          </div>
          <div class="ms-3">
            <div class="avatar avatar-md bg-success-lt text-success">
              <x-icon name="target" class="icon" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-sm-6 col-lg-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center">
          <div class="flex-grow-1">
            <div class="text-truncate text-muted small">{{ __('dashboard.branches.show.total_enrollments') }}</div>
            <div class="h1 mb-0 text-info">{{ $branch->enrollments ? $branch->enrollments->count() : 0 }}</div>
          </div>
          <div class="ms-3">
            <div class="avatar avatar-md bg-info-lt text-info">
              <x-icon name="check" class="icon" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ════════════════════════════════════════════════════
       Branch Information Card
  ════════════════════════════════════════════════════ --}}
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          <x-icon name="info-circle" class="icon me-2" />
          {{ __('dashboard.branches.show.branch_information') }}
        </h3>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <div class="d-flex align-items-start p-3 bg-light-lt rounded">
              <div class="avatar avatar-md bg-primary-lt text-primary me-3">
                <x-icon name="user" class="icon" />
              </div>
              <div class="flex-grow-1">
                <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.branches.show.name_ar') }}</div>
                <div class="fw-bold mt-1">{{ $branch->getTranslation('name', 'ar') }}</div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex align-items-start p-3 bg-light-lt rounded">
              <div class="avatar avatar-md bg-secondary-lt text-secondary me-3">
                <x-icon name="tag" class="icon" />
              </div>
              <div class="flex-grow-1">
                <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.branches.show.name_en') }}</div>
                <div class="fw-bold mt-1">{{ $branch->getTranslation('name', 'en') ?? '-' }}</div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex align-items-start p-3 bg-light-lt rounded">
              <div class="avatar avatar-md bg-success-lt text-success me-3">
                <x-icon name="phone" class="icon" />
              </div>
              <div class="flex-grow-1">
                <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.branches.show.phone') }}</div>
                <div class="fw-bold mt-1">
                  @if($branch->phone)
                    <a href="tel:{{ $branch->phone }}" class="text-decoration-none">{{ $branch->phone }}</a>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex align-items-start p-3 bg-light-lt rounded">
              <div class="avatar avatar-md bg-info-lt text-info me-3">
                <x-icon name="mail" class="icon" />
              </div>
              <div class="flex-grow-1">
                <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.branches.show.email') }}</div>
                <div class="fw-bold mt-1">
                  @if($branch->email)
                    <a href="mailto:{{ $branch->email }}" class="text-decoration-none">{{ $branch->email }}</a>
                  @else
                    <span class="text-muted">-</span>
                  @endif
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex align-items-start p-3 bg-light-lt rounded">
              <div class="avatar avatar-md bg-warning-lt text-warning me-3">
                <x-icon name="map-pin" class="icon" />
              </div>
              <div class="flex-grow-1">
                <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.branches.show.address_ar') }}</div>
                <div class="fw-bold mt-1">{{ $branch->getTranslation('address', 'ar') ?? '-' }}</div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex align-items-start p-3 bg-light-lt rounded">
              <div class="avatar avatar-md bg-warning-lt text-warning me-3">
                <x-icon name="map-pin" class="icon" />
              </div>
              <div class="flex-grow-1">
                <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.branches.show.address_en') }}</div>
                <div class="fw-bold mt-1">{{ $branch->getTranslation('address', 'en') ?? '-' }}</div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex align-items-start p-3 bg-light-lt rounded">
              <div class="avatar avatar-md bg-purple-lt text-purple me-3">
                <x-icon name="clock" class="icon" />
              </div>
              <div class="flex-grow-1">
                <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.branches.show.created_at') }}</div>
                <div class="fw-bold mt-1">{{ $branch->created_at->format('Y-m-d H:i') }}</div>
                <small class="text-muted">{{ $branch->created_at->diffForHumans() }}</small>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex align-items-start p-3 bg-light-lt rounded">
              <div class="avatar avatar-md bg-purple-lt text-purple me-3">
                <x-icon name="history" class="icon" />
              </div>
              <div class="flex-grow-1">
                <div class="text-muted small text-uppercase fw-bold">{{ __('dashboard.branches.show.updated_at') }}</div>
                <div class="fw-bold mt-1">{{ $branch->updated_at->format('Y-m-d H:i') }}</div>
                <small class="text-muted">{{ $branch->updated_at->diffForHumans() }}</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ════════════════════════════════════════════════════
       Quick Actions Card
  ════════════════════════════════════════════════════ --}}
  <div class="col-lg-4">
    <div class="card sticky-top" style="top: 1rem;">
      <div class="card-header">
        <h3 class="card-title">
          <x-icon name="bolt" class="icon me-2" />
          {{ __('dashboard.branches.show.quick_actions') }}
        </h3>
      </div>
      <div class="list-group list-group-flush">
        <a href="{{ route('dashboard.branches.edit', $branch) }}" class="list-group-item list-group-item-action">
          <div class="d-flex align-items-center">
            <div class="avatar avatar-sm bg-primary-lt text-primary me-3">
              <x-icon name="edit" class="icon" />
            </div>
            <div class="flex-grow-1">
              <div class="fw-medium">{{ __('dashboard.branches.show.edit_branch') }}</div>
              <div class="text-muted small">{{ __('dashboard.branches.show.update_branch_info') }}</div>
            </div>
          </div>
        </a>
        <form action="{{ route('dashboard.branches.toggle-status', $branch) }}" method="POST">
          @csrf
          <button type="submit" class="list-group-item list-group-item-action w-100">
            <div class="d-flex align-items-center">
              <div class="avatar avatar-sm {{ $branch->is_active ? 'bg-warning-lt text-warning' : 'bg-success-lt text-success' }} me-3">
                @if($branch->is_active)
                  <x-icon name="toggle-off" class="icon" />
                @else
                  <x-icon name="toggle-on" class="icon" />
                @endif
              </div>
              <div class="flex-grow-1 text-start">
                <div class="fw-medium">
                  @if($branch->is_active)
                    {{ __('dashboard.branches.show.deactivate_branch') }}
                  @else
                    {{ __('dashboard.branches.show.activate_branch') }}
                  @endif
                </div>
                <div class="text-muted small">{{ __('dashboard.branches.show.change_branch_status') }}</div>
              </div>
            </div>
          </button>
        </form>
        <form action="{{ route('dashboard.branches.destroy', $branch) }}" method="POST" class="delete-form">
          @csrf
          @method('DELETE')
          <button type="submit" class="list-group-item list-group-item-action w-100 delete-btn">
            <div class="d-flex align-items-center">
              <div class="avatar avatar-sm bg-danger-lt text-danger me-3">
                <x-icon name="trash" class="icon" />
              </div>
              <div class="flex-grow-1 text-start">
                <div class="fw-medium text-danger">{{ __('dashboard.branches.show.delete_branch') }}</div>
                <div class="text-muted small">{{ __('dashboard.branches.show.permanently_delete_branch') }}</div>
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