{{-- dashboard.courses.index --}}
@extends('layouts.app')

@section('page-title', __('dashboard.courses.index.courses'))
@section('page-pretitle', __('dashboard.courses.index.management'))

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
                <!-- Updated to use relationship -->
                <div class="h1 mb-3">{{ $courses->filter(fn($c) => $c->deliveryModes->contains('mode', 'online'))->count() }}</div>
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
                <!-- Updated to use relationship -->
                <div class="h1 mb-3">{{ $courses->filter(fn($c) => $c->deliveryModes->contains('mode', 'offline'))->count() }}</div>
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
                <!-- Updated to use relationship -->
                <div class="h1 mb-3">{{ $courses->filter(fn($c) => $c->deliveryModes->contains('mode', 'hybrid'))->count() }}</div>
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
<br>

<!-- Courses Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.courses.index.courses_list') }}</h3>
        <div class="card-actions">
            <span class="badge bg-primary">{{ $courses->total() }} {{ __('dashboard.courses.index.courses') }}</span>
        </div>
    </div>

    <!-- Filters -->
    <x-table-filter
        :action="route('dashboard.courses.index')"
        :search-placeholder="__('dashboard.courses.index.search_courses')"
    >
        <!-- Status -->
        <div class="col-md-2">
            <label for="status" class="form-label">{{ __('dashboard.courses.index.status') }}</label>
            <select name="status" class="form-select">
                <option value="">{{ __('dashboard.roles.index.all_status') }}</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>{{ __('dashboard.courses.index.active') }}</option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>{{ __('dashboard.courses.index.inactive') }}</option>
            </select>
        </div>
        
        <!-- Delivery Mode Filter (NEW) -->
        <div class="col-md-2">
            <label for="delivery_mode" class="form-label">{{ __('dashboard.courses.index.delivery_mode') }}</label>
            <select name="delivery_mode" class="form-select">
                <option value="">{{ __('dashboard.courses.index.all') }}</option>
                <option value="online" {{ request('delivery_mode') === 'online' ? 'selected' : '' }}>{{ __('dashboard.courses.index.online') }}</option>
                <option value="offline" {{ request('delivery_mode') === 'offline' ? 'selected' : '' }}>{{ __('dashboard.courses.index.offline') }}</option>
                <option value="hybrid" {{ request('delivery_mode') === 'hybrid' ? 'selected' : '' }}>{{ __('dashboard.courses.index.hybrid') }}</option>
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
    </x-table-filter>

    <!-- ════════════════════════════════════════════════════
         DATA TABLE
         · id              → used by JS to target this table
         · has-rows        → false triggers the empty state
         · empty-colspan   → must equal total column count
                             (checkbox col + 7 data cols = 8)
    ════════════════════════════════════════════════════ -->
    <x-data-table
        id="courses-table"
        :has-rows="$courses->isNotEmpty()"
        :empty-title="__('dashboard.courses.index.no_courses_found')"
        :empty-colspan="8"
        :showCheckboxes="false"
        :selected-text="__('dashboard.courses.index.selected')"
    >
        <!-- ── Header ──────────────────────────────────── -->
        <x-slot:header>
            <th>{{ __('dashboard.courses.index.title') }}</th>
            <th>{{ __('dashboard.courses.index.slug') }}</th>
            <th>{{ __('dashboard.courses.index.delivery_modes') }}</th>
            <th>{{ __('dashboard.courses.index.price') }}</th>
            <th>{{ __('dashboard.courses.index.status') }}</th>
            <th>{{ __('dashboard.courses.index.created_at') }}</th>
            <th class="w-1">{{ __('dashboard.courses.index.actions') }}</th>
        </x-slot:header>

        <!-- ── Empty-state icon ────────────────────────── -->
        <x-slot:emptyIcon>
            <i class="ti ti-mood-sad display-4 text-muted"></i>
        </x-slot:emptyIcon>

        <!-- ── Empty-state action ──────────────────────── -->
        <x-slot:emptyAction>
            <a href="{{ route('dashboard.courses.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-2"></i>{{ __('dashboard.courses.index.create_first_course') }}
            </a>
        </x-slot:emptyAction>

        <!-- ── Rows ────────────────────────────────────── -->
        @foreach($courses as $course)
            <tr>
                <!-- Checkbox: class="row-checkbox" + data-id are required by the component -->
                {{-- <td>
                    <input type="checkbox"
                           class="form-check-input row-checkbox"
                           data-id="{{ $course->id }}">
                </td> --}}

                <!-- Title -->
                <td>
                    <div class="d-flex py-1 align-items-center">
                        <span class="avatar me-2"
                            style="background-image: url({{ $course->avatar ? Storage::url($course->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($course->title) . '&background=random' }})"></span>
                        <div class="flex-fill">
                            <div class="font-weight-medium">{{ $course->title }}</div>
                            <div class="text-muted">{{ Str::limit($course->description, 50) }}</div>
                        </div>
                    </div>
                </td>

                <!-- Slug -->
                <td><span class="text-muted">{{ $course->slug }}</span></td>

                <!-- Delivery Modes (UPDATED to use relationship) -->
                <td>
                    @foreach($course->deliveryModes as $deliveryMode)
                        @php
                            $badgeClass = match($deliveryMode->mode) {
                                'online' => 'bg-blue',
                                'offline' => 'bg-orange',
                                'hybrid' => 'bg-purple',
                                'workshop' => 'bg-teal',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <span class="badge me-1 {{ $badgeClass }}">
                            {{ __('dashboard.courses.index.' . $deliveryMode->mode) }}
                        </span>
                    @endforeach
                </td>

                <!-- Price -->
                <td>{{ number_format($course->default_price, 2) }}</td>

                <!-- Status -->
                <td>
                    @if($course->is_active)
                        <span class="badge bg-success">{{ __('dashboard.courses.index.active') }}</span>
                    @else
                        <span class="badge bg-secondary">{{ __('dashboard.courses.index.inactive') }}</span>
                    @endif
                </td>

                <!-- Created At -->
                <td>{{ $course->created_at->format('Y-m-d') }}</td>

                <!-- Actions -->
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
                                <a class="dropdown-item text-danger" href="#" onclick="confirmDelete('{{ route('dashboard.courses.destroy', $course->id) }}'); return false;">
                                    <i class="ti ti-trash me-2"></i>{{ __('dashboard.courses.index.delete') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
        @endforeach
    </x-data-table>

    <x-pagination :paginator="$courses" />
</div>
@endsection

@push('js')
<script>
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
</script>
@endpush