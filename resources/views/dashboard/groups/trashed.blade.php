{{-- dashboard.groups.trashed --}}
@extends('layouts.app')

@section('page-title', __('dashboard.groups.trashed.trashed_groups'))
@section('page-pretitle', __('dashboard.groups.trashed.groups'))
@section('page-title', __('dashboard.groups.trashed.trashed_groups'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <button type="button" class="btn btn-outline-danger" onclick="confirmEmptyTrash()">
        <i class="ti ti-trash me-2"></i>{{ __('dashboard.groups.trashed.empty_trash') }}
    </button>
    <a href="{{ route('dashboard.groups.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.groups.trashed.back_to_groups') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.groups.trashed.trashed_groups') }}</h3>
                <div class="card-actions">
                    <span class="badge bg-danger">{{ $groups->total() }} {{ __('dashboard.groups.trashed.deleted_groups') }}</span>
                </div>
            </div>
            <div class="card-body border-bottom py-3">
                <div class="d-flex">
                    <div class="text-muted">
                        {{ __('dashboard.groups.trashed.showing') }} {{ $groups->firstItem() }} {{ __('dashboard.groups.trashed.to') }} {{ $groups->lastItem() }} {{ __('dashboard.groups.trashed.of') }} {{ $groups->total() }} {{ __('dashboard.groups.trashed.deleted_entries') }}
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th class="w-1"><input class="form-check-input m-0 align-middle" type="checkbox" id="select-all"></th>
                            <th>{{ __('dashboard.groups.trashed.group_code') }}</th>
                            <th>{{ __('dashboard.groups.trashed.course') }}</th>
                            <th>{{ __('dashboard.groups.trashed.branch') }}</th>
                            <th>{{ __('dashboard.groups.trashed.deleted_at') }}</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($groups as $group)
                            <tr>
                                <td><input class="form-check-input m-0 align-middle" type="checkbox" value="{{ $group->id }}"></td>
                                <td>
                                    <div class="d-flex py-1 align-items-center">
                                        <span class="avatar me-2" style="background-image: url({{ asset('defaults/images/group-placeholder.jpg') }})"></span>
                                        <div class="flex-fill">
                                            <div class="font-weight-medium">{{ $group->code }}</div>
                                            <div class="text-muted">{{ $group->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div>{{ $group->course->getTranslation('title', app()->getLocale()) }}</div>
                                </td>
                                <td>
                                    <div>{{ $group->branch->name }}</div>
                                </td>
                                <td>
                                    <span class="text-muted">{{ $group->deleted_at->format('Y-m-d H:i') }}</span>
                                </td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <form action="{{ route('dashboard.groups.restore', $group->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="{{ __('dashboard.groups.trashed.restore') }}">
                                                <i class="ti ti-refresh"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('dashboard.groups.force-delete', $group->id) }}" method="POST" class="d-inline" onsubmit="return confirmForceDelete()">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="{{ __('dashboard.groups.trashed.force_delete') }}">
                                                <i class="ti ti-trash-x"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="ti ti-trash-x display-4 text-muted"></i>
                                    <p class="mt-2 text-muted">{{ __('dashboard.groups.trashed.no_trashed_groups_found') }}</p>
                                    <a href="{{ route('dashboard.groups.index') }}" class="btn btn-primary">
                                        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.groups.trashed.back_to_groups') }}
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-muted">{{ __('dashboard.groups.trashed.showing') }} <span>{{ $groups->firstItem() }}</span> {{ __('dashboard.groups.trashed.to') }} <span>{{ $groups->lastItem() }}</span> {{ __('dashboard.groups.trashed.of') }} <span>{{ $groups->total() }}</span> {{ __('dashboard.groups.trashed.deleted_entries') }}</p>
                <ul class="pagination m-0 ms-auto">
                    {{ $groups->links() }}
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
// Select all functionality
document.getElementById('select-all')?.addEventListener('change', function(e) {
    const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = e.target.checked;
    });
});

// Force delete confirmation
function confirmForceDelete() {
    return confirm('{{ __("dashboard.groups.trashed.force_delete_warning") }}');
}

// Empty trash confirmation
function confirmEmptyTrash() {
    if (confirm('{{ __("dashboard.groups.trashed.empty_trash_warning") }}')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route('dashboard.groups.empty-trash') }}';
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = csrfToken;
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        form.appendChild(csrfInput);
        form.appendChild(methodInput);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endpush