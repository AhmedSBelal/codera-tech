{{-- dashboard.courses.index --}}
@extends('layouts.app')

@section('page-title', __('dashboard.courses.index.courses'))
@section('page-pretitle', __('dashboard.courses.index.management'))
@section('page-title', __('dashboard.courses.index.courses'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.courses.create') }}" class="btn btn-primary">
        <i class="ti ti-plus me-2"></i>{{ __('dashboard.courses.index.create_course') }}
    </a>
    <a href="{{ route('dashboard.courses.trashed') }}" class="btn btn-secondary">
        <i class="ti ti-trash me-2"></i>{{ __('dashboard.courses.index.trashed_courses') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <!-- Statistics Cards -->
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">{{ __('dashboard.courses.index.total_courses') }}</div>
                    <div class="ms-auto lh-1">
                        <div class="dropdown">
                            <a class="dropdown-toggle text-muted" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{ __('dashboard.courses.index.last_7_days') }}</a>
                        </div>
                    </div>
                </div>
                <div class="h1 mb-3">{{ $courses->total() }}</div>
                <div class="d-flex mb-2">
                    <div>{{ __('dashboard.courses.index.active') }}: {{ $courses->where('is_active', true)->count() }}</div>
                    <div class="ms-auto">
                        <span class="text-green">
                            <i class="ti ti-trending-up"></i>
                            {{ $courses->where('is_active', true)->count() > 0 ? round(($courses->where('is_active', true)->count() / $courses->total()) * 100, 1) : 0 }}%
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">{{ __('dashboard.courses.index.online_courses') }}</div>
                    <div class="ms-auto lh-1">
                        <i class="ti ti-world text-blue"></i>
                    </div>
                </div>
                <div class="h1 mb-3">{{ $courses->filter(function($course) { return in_array('online', json_decode($course->delivery_modes)); })->count() }}</div>
                <div class="d-flex mb-2">
                    <div>{{ __('dashboard.courses.index.delivery_mode') }}</div>
                    <div class="ms-auto">
                        <span class="text-blue">{{ __('dashboard.courses.index.online') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">{{ __('dashboard.courses.index.offline_courses') }}</div>
                    <div class="ms-auto lh-1">
                        <i class="ti ti-building text-orange"></i>
                    </div>
                </div>
                <div class="h1 mb-3">{{ $courses->filter(function($course) { return in_array('offline', json_decode($course->delivery_modes)); })->count() }}</div>
                <div class="d-flex mb-2">
                    <div>{{ __('dashboard.courses.index.delivery_mode') }}</div>
                    <div class="ms-auto">
                        <span class="text-orange">{{ __('dashboard.courses.index.offline') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">{{ __('dashboard.courses.index.hybrid_courses') }}</div>
                    <div class="ms-auto lh-1">
                        <i class="ti ti-device-laptop text-purple"></i>
                    </div>
                </div>
                <div class="h1 mb-3">{{ $courses->filter(function($course) { return in_array('hybrid', json_decode($course->delivery_modes)); })->count() }}</div>
                <div class="d-flex mb-2">
                    <div>{{ __('dashboard.courses.index.delivery_mode') }}</div>
                    <div class="ms-auto">
                        <span class="text-purple">{{ __('dashboard.courses.index.hybrid') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters Card -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.courses.index.filters') }}</h3>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('dashboard.courses.index') }}" class="row g-3">
            <!-- Search -->
            <div class="col-md-4">
                <label for="search" class="form-label">{{ __('dashboard.courses.index.search') }}</label>
                <div class="input-icon">
                    <span class="input-icon-addon">
                        <i class="ti ti-search"></i>
                    </span>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="{{ __('dashboard.courses.index.search_by_title') }}">
                </div>
            </div>
            
            <!-- Status Filter -->
            <div class="col-md-2">
                <label for="is_active" class="form-label">{{ __('dashboard.courses.index.status') }}</label>
                <select class="form-select" id="is_active" name="is_active">
                    <option value="">{{ __('dashboard.courses.index.all') }}</option>
                    <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>{{ __('dashboard.courses.index.active') }}</option>
                    <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>{{ __('dashboard.courses.index.inactive') }}</option>
                </select>
            </div>
            
            <!-- Delivery Mode Filter -->
            <div class="col-md-2">
                <label for="delivery_mode" class="form-label">{{ __('dashboard.courses.index.delivery_mode') }}</label>
                <select class="form-select" id="delivery_mode" name="delivery_mode">
                    <option value="">{{ __('dashboard.courses.index.all') }}</option>
                    <option value="online" {{ request('delivery_mode') == 'online' ? 'selected' : '' }}>{{ __('dashboard.courses.index.online') }}</option>
                    <option value="offline" {{ request('delivery_mode') == 'offline' ? 'selected' : '' }}>{{ __('dashboard.courses.index.offline') }}</option>
                    <option value="hybrid" {{ request('delivery_mode') == 'hybrid' ? 'selected' : '' }}>{{ __('dashboard.courses.index.hybrid') }}</option>
                </select>
            </div>
            
            <!-- Sort By -->
            <div class="col-md-2">
                <label for="sort_by" class="form-label">{{ __('dashboard.courses.index.sort_by') }}</label>
                <select class="form-select" id="sort_by" name="sort_by">
                    <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>{{ __('dashboard.courses.index.created_at') }}</option>
                    <option value="updated_at" {{ request('sort_by') == 'updated_at' ? 'selected' : '' }}>{{ __('dashboard.courses.index.updated_at') }}</option>
                    <option value="default_price" {{ request('sort_by') == 'default_price' ? 'selected' : '' }}>{{ __('dashboard.courses.index.price') }}</option>
                </select>
            </div>
            
            <!-- Sort Order -->
            <div class="col-md-2">
                <label for="sort_order" class="form-label">{{ __('dashboard.courses.index.order') }}</label>
                <select class="form-select" id="sort_order" name="sort_order">
                    <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>{{ __('dashboard.courses.index.descending') }}</option>
                    <option value="asc" {{ request('sort_order') == 'asc' ? 'selected' : '' }}>{{ __('dashboard.courses.index.ascending') }}</option>
                </select>
            </div>
            
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-search me-2"></i>{{ __('dashboard.courses.index.search') }}
                </button>
                <a href="{{ route('dashboard.courses.index') }}" class="btn btn-secondary">
                    <i class="ti ti-x me-2"></i>{{ __('dashboard.courses.index.clear') }}
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Courses Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.courses.index.courses_list') }}</h3>
        <div class="card-actions">
            <span class="badge bg-primary">{{ $courses->total() }} {{ __('dashboard.courses.index.courses') }}</span>
        </div>
    </div>
    <div class="card-body border-bottom py-3">
        <div class="d-flex">
            <div class="text-muted">
                {{ __('dashboard.courses.index.showing') }} {{ $courses->firstItem() }} {{ __('dashboard.courses.index.to') }} {{ $courses->lastItem() }} {{ __('dashboard.courses.index.of') }} {{ $courses->total() }} {{ __('dashboard.courses.index.entries') }}
            </div>
            <div class="ms-auto text-muted">
                {{ __('dashboard.courses.index.search') }}: 
                <div class="ms-2 d-inline-block">
                    <input type="text" class="form-control form-control-sm" id="table-search" placeholder="{{ __('dashboard.courses.index.search') }}...">
                </div>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap datatable">
            <thead>
                <tr>
                    <th class="w-1"><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select all"></th>
                    <th>{{ __('dashboard.courses.index.title') }}</th>
                    <th>{{ __('dashboard.courses.index.slug') }}</th>
                    <th>{{ __('dashboard.courses.index.delivery_modes') }}</th>
                    <th>{{ __('dashboard.courses.index.price') }}</th>
                    <th>{{ __('dashboard.courses.index.status') }}</th>
                    <th>{{ __('dashboard.courses.index.created_at') }}</th>
                    <th class="w-1"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $course)
                    <tr>
                        <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select course"></td>
                        <td>
                            <div class="d-flex py-1 align-items-center">
                                <span class="avatar me-2" style="background-image: url({{ asset('defaults/images/course-placeholder.jpg') }})"></span>
                                <div class="flex-fill">
                                    <div class="font-weight-medium">{{ $course->title }}</div>
                                    <div class="text-muted">{{ Str::limit($course->description, 50) }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="text-muted">{{ $course->slug }}</span></td>
                        <td>
                            @foreach(json_decode($course->delivery_modes) as $mode)
                                <span class="badge me-1 
                                    @if($mode == 'online') bg-blue @elseif($mode == 'offline') bg-orange @else bg-purple @endif">
                                    {{ __('dashboard.courses.index.' . $mode) }}
                                </span>
                            @endforeach
                        </td>
                        <td>{{ number_format($course->default_price, 2) }}</td>
                        <td>
                            @if($course->is_active)
                                <span class="badge bg-success">{{ __('dashboard.courses.index.active') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('dashboard.courses.index.inactive') }}</span>
                            @endif
                        </td>
                        <td>{{ $course->created_at->format('Y-m-d') }}</td>
                        <td>
                            <div class="btn-list flex-nowrap">
                                <div class="dropdown">
                                    <button class="btn dropdown-toggle align-text-top" data-bs-toggle="dropdown">{{ __('dashboard.courses.index.actions') }}</button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('dashboard.courses.show', $course->id) }}">
                                            <i class="ti ti-eye me-2"></i>{{ __('dashboard.courses.index.view') }}
                                        </a>
                                        <a class="dropdown-item" href="{{ route('dashboard.courses.edit', $course->id) }}">
                                            <i class="ti ti-edit me-2"></i>{{ __('dashboard.courses.index.edit') }}
                                        </a>
                                        <form action="{{ route('dashboard.courses.toggle-status', $course->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="ti ti-toggle-{{ $course->is_active ? 'off' : 'on' }} me-2"></i>
                                                {{ $course->is_active ? __('dashboard.courses.index.deactivate') : __('dashboard.courses.index.activate') }}
                                            </button>
                                        </form>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item text-danger" href="#" onclick="confirmDelete('{{ route('dashboard.courses.destroy', $course->id) }}')">
                                            <i class="ti ti-trash me-2"></i>{{ __('dashboard.courses.index.delete') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="ti ti-mood-sad display-4 text-muted"></i>
                            <p class="mt-2 text-muted">{{ __('dashboard.courses.index.no_courses_found') }}</p>
                            <a href="{{ route('dashboard.courses.create') }}" class="btn btn-primary">
                                <i class="ti ti-plus me-2"></i>{{ __('dashboard.courses.index.create_first_course') }}
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer d-flex align-items-center">
        <p class="m-0 text-muted">{{ __('dashboard.courses.index.showing') }} <span>{{ $courses->firstItem() }}</span> {{ __('dashboard.courses.index.to') }} <span>{{ $courses->lastItem() }}</span> {{ __('dashboard.courses.index.of') }} <span>{{ $courses->total() }}</span> {{ __('dashboard.courses.index.entries') }}</p>
        <ul class="pagination m-0 ms-auto">
            {{ $courses->links() }}
        </ul>
    </div>
</div>
@endsection

@push('js')
<script>
// Table search functionality
document.getElementById('table-search')?.addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

// Delete confirmation
function confirmDelete(url) {
    Swal.fire({
        title: '{{ __("dashboard.courses.index.are_you_sure") }}',
        text: "{{ __("dashboard.courses.index.delete_course_warning") }}",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '{{ __("dashboard.courses.index.yes_delete") }}',
        cancelButtonText: '{{ __("dashboard.courses.index.cancel") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = url;
            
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

// Select all functionality
document.querySelector('thead input[type="checkbox"]')?.addEventListener('change', function(e) {
    const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = e.target.checked;
    });
});
</script>
@endpush