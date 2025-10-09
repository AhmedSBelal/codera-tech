{{-- dashboard.courses.trashed --}}
@extends('layouts.app')

@section('page-title', __('dashboard.courses.trashed.trashed_courses'))
@section('page-pretitle', __('dashboard.courses.trashed.courses'))
@section('page-title', __('dashboard.courses.trashed.trashed_courses'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <button type="button" class="btn btn-outline-danger" onclick="confirmEmptyTrash()">
        <i class="ti ti-trash me-2"></i>{{ __('dashboard.courses.trashed.empty_trash') }}
    </button>
    <a href="{{ route('dashboard.courses.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.courses.trashed.back_to_courses') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex align-items-center">
                    <div>
                        <h3 class="card-title">{{ __('dashboard.courses.trashed.trashed_courses') }}</h3>
                        <p class="card-subtitle">{{ __('dashboard.courses.trashed.trashed_courses_subtitle') }}</p>
                    </div>
                    <div class="ms-auto">
                        <div class="btn-list">
                            <div class="input-group">
                                <input type="text" class="form-control" id="search-input" placeholder="{{ __('dashboard.courses.trashed.search_placeholder') }}">
                                <button class="btn" type="button">
                                    <i class="ti ti-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body border-bottom py-3">
                <div class="d-flex align-items-center">
                    <div class="text-muted">
                        {{ __('dashboard.courses.trashed.showing') }} 
                        <span class="text-primary fw-bold">{{ $courses->firstItem() }}</span> {{ __('dashboard.courses.trashed.to') }} 
                        <span class="text-primary fw-bold">{{ $courses->lastItem() }}</span> {{ __('dashboard.courses.trashed.of') }} 
                        <span class="text-primary fw-bold">{{ $courses->total() }}</span> {{ __('dashboard.courses.trashed.deleted_entries') }}
                    </div>
                    <div class="ms-auto">
                        <div class="btn-group">
                            <button type="button" class="btn" id="select-all-btn">
                                <i class="ti ti-checkbox me-1"></i>{{ __('dashboard.courses.trashed.select_all') }}
                            </button>
                            <button type="button" class="btn" id="bulk-restore-btn" disabled>
                                <i class="ti ti-refresh me-1"></i>{{ __('dashboard.courses.trashed.bulk_restore') }}
                            </button>
                            <button type="button" class="btn" id="bulk-delete-btn" disabled>
                                <i class="ti ti-trash-x me-1"></i>{{ __('dashboard.courses.trashed.bulk_delete') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th class="w-1">
                                <input class="form-check-input m-0 align-middle" type="checkbox" id="select-all-checkbox">
                            </th>
                            <th>{{ __('dashboard.courses.trashed.title') }}</th>
                            <th>{{ __('dashboard.courses.trashed.slug') }}</th>
                            <th>{{ __('dashboard.courses.trashed.delivery_modes') }}</th>
                            <th>{{ __('dashboard.courses.trashed.price') }}</th>
                            <th>{{ __('dashboard.courses.trashed.deleted_at') }}</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($courses as $course)
                            <tr class="course-row" data-id="{{ $course->id }}">
                                <td>
                                    <input class="form-check-input m-0 align-middle course-checkbox" type="checkbox" value="{{ $course->id }}">
                                </td>
                                <td>
                                    <div class="d-flex py-1 align-items-center">
                                        <div class="avatar avatar-md me-3" style="background-image: url({{ asset('defaults/images/course-placeholder.jpg') }})"></div>
                                        <div class="flex-fill">
                                            <div class="font-weight-medium">{{ $course->getTranslation('title', app()->getLocale()) }}</div>
                                            <div class="text-muted">{{ Str::limit($course->getTranslation('short_description', app()->getLocale()), 50) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-muted font-monospace">{{ $course->slug }}</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach(json_decode($course->delivery_modes) as $mode)
                                            <span class="badge 
                                                @if($mode == 'online') bg-azure @elseif($mode == 'offline') bg-orange @else bg-purple @endif">
                                                <i class="ti ti-{{ $mode == 'online' ? 'world' : ($mode == 'offline' ? 'building' : 'device-laptop') }} me-1"></i>
                                                {{ __('dashboard.courses.trashed.' . $mode) }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <span class="text-primary fw-bold">${{ number_format($course->default_price, 2) }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="ti ti-calendar-event text-muted me-2"></i>
                                        <div>
                                            <div class="text-muted">{{ $course->deleted_at->format('Y-m-d') }}</div>
                                            <div class="text-muted">{{ $course->deleted_at->format('H:i') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <button type="button" class="btn btn-sm btn-icon btn-success restore-btn" data-id="{{ $course->id }}" title="{{ __('dashboard.courses.trashed.restore') }}">
                                            <i class="ti ti-refresh"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-icon btn-danger delete-btn" data-id="{{ $course->id }}" title="{{ __('dashboard.courses.trashed.force_delete') }}">
                                            <i class="ti ti-trash-x"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-8">
                                    <div class="empty">
                                        <div class="empty-img">
                                            <i class="ti ti-trash-x display-1 text-muted"></i>
                                        </div>
                                        <p class="empty-title">{{ __('dashboard.courses.trashed.no_trashed_courses_found') }}</p>
                                        <p class="empty-subtitle text-muted">
                                            {{ __('dashboard.courses.trashed.no_trashed_courses_subtitle') }}
                                        </p>
                                        <div class="empty-action">
                                            <a href="{{ route('dashboard.courses.index') }}" class="btn btn-primary">
                                                <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.courses.trashed.back_to_courses') }}
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-muted">
                    {{ __('dashboard.courses.trashed.showing') }} 
                    <span class="text-primary fw-bold">{{ $courses->firstItem() }}</span> {{ __('dashboard.courses.trashed.to') }} 
                    <span class="text-primary fw-bold">{{ $courses->lastItem() }}</span> {{ __('dashboard.courses.trashed.of') }} 
                    <span class="text-primary fw-bold">{{ $courses->total() }}</span> {{ __('dashboard.courses.trashed.deleted_entries') }}
                </p>
                <ul class="pagination m-0 ms-auto">
                    {{ $courses->links() }}
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="action-toast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <i class="ti ti-bell me-2"></i>
            <strong class="me-auto">{{ __('dashboard.courses.trashed.notification') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            <!-- Message will be inserted here -->
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
// Select all functionality
document.getElementById('select-all-checkbox')?.addEventListener('change', function(e) {
    const checkboxes = document.querySelectorAll('.course-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = e.target.checked;
    });
    updateBulkButtons();
});

// Individual checkbox change
document.querySelectorAll('.course-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', function() {
        updateBulkButtons();
        updateSelectAllCheckbox();
    });
});

// Update bulk buttons state
function updateBulkButtons() {
    const checkedBoxes = document.querySelectorAll('.course-checkbox:checked');
    const bulkRestoreBtn = document.getElementById('bulk-restore-btn');
    const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
    
    if (checkedBoxes.length > 0) {
        bulkRestoreBtn.disabled = false;
        bulkDeleteBtn.disabled = false;
    } else {
        bulkRestoreBtn.disabled = true;
        bulkDeleteBtn.disabled = true;
    }
}

// Update select all checkbox state
function updateSelectAllCheckbox() {
    const allCheckboxes = document.querySelectorAll('.course-checkbox');
    const checkedBoxes = document.querySelectorAll('.course-checkbox:checked');
    const selectAllCheckbox = document.getElementById('select-all-checkbox');
    
    if (checkedBoxes.length === 0) {
        selectAllCheckbox.indeterminate = false;
        selectAllCheckbox.checked = false;
    } else if (checkedBoxes.length === allCheckboxes.length) {
        selectAllCheckbox.indeterminate = false;
        selectAllCheckbox.checked = true;
    } else {
        selectAllCheckbox.indeterminate = true;
        selectAllCheckbox.checked = false;
    }
}

// Select all button
document.getElementById('select-all-btn')?.addEventListener('click', function() {
    const selectAllCheckbox = document.getElementById('select-all-checkbox');
    selectAllCheckbox.checked = !selectAllCheckbox.checked;
    selectAllCheckbox.dispatchEvent(new Event('change'));
});

// Bulk restore
document.getElementById('bulk-restore-btn')?.addEventListener('click', function() {
    const checkedBoxes = document.querySelectorAll('.course-checkbox:checked');
    const ids = Array.from(checkedBoxes).map(cb => cb.value);
    
    if (ids.length === 0) return;
    
    Swal.fire({
        title: '{{ __("dashboard.courses.trashed.bulk_restore_confirm") }}',
        html: `{{ __("dashboard.courses.trashed.bulk_restore_message") }} <strong>${ids.length}</strong> {{ __("dashboard.courses.trashed.courses") }}`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#206bc4',
        cancelButtonColor: '#d33',
        confirmButtonText: '{{ __("dashboard.courses.trashed.yes_restore") }}',
        cancelButtonText: '{{ __("dashboard.courses.trashed.cancel") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            bulkRestore(ids);
        }
    });
});

// Bulk delete
document.getElementById('bulk-delete-btn')?.addEventListener('click', function() {
    const checkedBoxes = document.querySelectorAll('.course-checkbox:checked');
    const ids = Array.from(checkedBoxes).map(cb => cb.value);
    
    if (ids.length === 0) return;
    
    Swal.fire({
        title: '{{ __("dashboard.courses.trashed.bulk_delete_confirm") }}',
        html: `{{ __("dashboard.courses.trashed.bulk_delete_message") }} <strong>${ids.length}</strong> {{ __("dashboard.courses.trashed.courses") }}`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '{{ __("dashboard.courses.trashed.yes_delete_permanently") }}',
        cancelButtonText: '{{ __("dashboard.courses.trashed.cancel") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            bulkDelete(ids);
        }
    });
});

// Individual restore
document.querySelectorAll('.restore-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        restoreCourse(id);
    });
});

// Individual delete
document.querySelectorAll('.delete-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        deleteCourse(id);
    });
});

// Restore course function
function restoreCourse(id) {
    Swal.fire({
        title: '{{ __("dashboard.courses.trashed.restore_confirm") }}',
        text: "{{ __("dashboard.courses.trashed.restore_message") }}",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#206bc4',
        cancelButtonColor: '#d33',
        confirmButtonText: '{{ __("dashboard.courses.trashed.yes_restore") }}',
        cancelButtonText: '{{ __("dashboard.courses.trashed.cancel") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `{{ route('dashboard.courses.restore', ':id') }}`.replace(':id', id);
            
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = csrfToken;
            
            form.appendChild(csrfInput);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Delete course function
function deleteCourse(id) {
    Swal.fire({
        title: '{{ __("dashboard.courses.trashed.delete_confirm") }}',
        text: "{{ __("dashboard.courses.trashed.delete_message") }}",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '{{ __("dashboard.courses.trashed.yes_delete_permanently") }}',
        cancelButtonText: '{{ __("dashboard.courses.trashed.cancel") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `{{ route('dashboard.courses.force-delete', ':id') }}`.replace(':id', id);
            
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
    });
}

// Bulk restore function
function bulkRestore(ids) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route('dashboard.courses.bulk-restore') }}';
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = csrfToken;
    
    ids.forEach(id => {
        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'ids[]';
        idInput.value = id;
        form.appendChild(idInput);
    });
    
    form.appendChild(csrfInput);
    document.body.appendChild(form);
    form.submit();
}

// Bulk delete function
function bulkDelete(ids) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route('dashboard.courses.bulk-delete') }}';
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = csrfToken;
    
    const methodInput = document.createElement('input');
    methodInput.type = 'hidden';
    methodInput.name = '_method';
    methodInput.value = 'DELETE';
    
    ids.forEach(id => {
        const idInput = document.createElement('input');
        idInput.type = 'hidden';
        idInput.name = 'ids[]';
        idInput.value = id;
        form.appendChild(idInput);
    });
    
    form.appendChild(csrfInput);
    form.appendChild(methodInput);
    document.body.appendChild(form);
    form.submit();
}

// Empty trash function
{{-- function confirmEmptyTrash() {
    Swal.fire({
        title: '{{ __("dashboard.courses.trashed.empty_trash_confirm") }}',
        text: "{{ __("dashboard.courses.trashed.empty_trash_message") }}",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '{{ __("dashboard.courses.trashed.yes_empty_trash") }}',
        cancelButtonText: '{{ __("dashboard.courses.trashed.cancel") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route('dashboard.courses.empty-trash') }}';
            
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
    });
} --}}

// Search functionality
document.getElementById('search-input')?.addEventListener('keyup', function(e) {
    if (e.key === 'Enter') {
        const searchTerm = this.value.toLowerCase();
        const rows = document.querySelectorAll('.course-row');
        
        rows.forEach(row => {
            const title = row.querySelector('.font-weight-medium').textContent.toLowerCase();
            const slug = row.querySelector('.font-monospace').textContent.toLowerCase();
            
            if (title.includes(searchTerm) || slug.includes(searchTerm)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
});

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endpush