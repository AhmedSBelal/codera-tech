<!-- resources/views/dashboard/courses/index.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.courses.index.courses'))
@section('page-pretitle', __('dashboard.courses.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    @can(\App\Enums\Permission::CREATE_COURSES->value)
        <a href="{{ route('dashboard.courses.create') }}" class="btn btn-primary">
            <x-icon name="plus" class="icon me-2" />
            {{ __('dashboard.courses.index.create_course') }}
        </a>
    @endcan
    
    {{-- @can(\App\Enums\Permission::VIEW_COURSES->value)
        <a href="{{ route('dashboard.courses.trashed') }}" class="btn btn-ghost-secondary">
            <x-icon name="trash" class="icon me-2" />
            {{ __('dashboard.courses.index.trashed_courses') }}
        </a>
    @endcan --}}
@endsection

@section('content')
<div class="row row-deck row-cards mb-3">
    <!-- Statistics Cards -->
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="text-truncate text-muted small">{{ __('dashboard.courses.index.total_courses') }}</div>
                        <div class="h1 mb-0 text-primary">{{ $courses->total() }}</div>
                    </div>
                    <div class="ms-3">
                        <div class="avatar avatar-md bg-primary-lt text-primary">
                            <x-icon name="book" class="icon" />
                        </div>
                    </div>
                </div>
                <div class="mt-2 text-muted small">
                    {{ __('dashboard.courses.index.active') }}: 
                    <span class="text-success fw-bold">{{ $courses->where('is_active', true)->count() }}</span>
                    <span class="ms-1">
                        ({{ $courses->total() > 0 ? round(($courses->where('is_active', true)->count() / $courses->total()) * 100, 1) : 0 }}%)
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="text-truncate text-muted small">{{ __('dashboard.courses.index.online_courses') }}</div>
                        <div class="h1 mb-0 text-info">{{ $courses->filter(fn($c) => $c->deliveryModes->contains('mode', 'online'))->count() }}</div>
                    </div>
                    <div class="ms-3">
                        <div class="avatar avatar-md bg-info-lt text-info">
                            <x-icon name="world" class="icon" />
                        </div>
                    </div>
                </div>
                <div class="mt-2 text-muted small">
                    {{ __('dashboard.courses.index.delivery_mode') }}: 
                    <span class="text-info">{{ __('dashboard.courses.index.online') }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="text-truncate text-muted small">{{ __('dashboard.courses.index.offline_courses') }}</div>
                        <div class="h1 mb-0 text-warning">{{ $courses->filter(fn($c) => $c->deliveryModes->contains('mode', 'offline'))->count() }}</div>
                    </div>
                    <div class="ms-3">
                        <div class="avatar avatar-md bg-warning-lt text-warning">
                            <x-icon name="building" class="icon" />
                        </div>
                    </div>
                </div>
                <div class="mt-2 text-muted small">
                    {{ __('dashboard.courses.index.delivery_mode') }}: 
                    <span class="text-warning">{{ __('dashboard.courses.index.offline') }}</span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="text-truncate text-muted small">{{ __('dashboard.courses.index.hybrid_courses') }}</div>
                        <div class="h1 mb-0 text-purple">{{ $courses->filter(fn($c) => $c->deliveryModes->contains('mode', 'hybrid'))->count() }}</div>
                    </div>
                    <div class="ms-3">
                        <div class="avatar avatar-md bg-purple-lt text-purple">
                            <x-icon name="device-laptop" class="icon" />
                        </div>
                    </div>
                </div>
                <div class="mt-2 text-muted small">
                    {{ __('dashboard.courses.index.delivery_mode') }}: 
                    <span class="text-purple">{{ __('dashboard.courses.index.hybrid') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Courses Table -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.courses.index.courses_list') }}</h3>
        <div class="card-actions">
            <span class="badge bg-primary-lt text-primary">{{ $courses->total() }} {{ __('dashboard.courses.index.courses') }}</span>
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
        
        <!-- Delivery Mode Filter -->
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

    <x-data-table
        id="courses-table"
        :has-rows="$courses->isNotEmpty()"
        :empty-title="__('dashboard.courses.index.no_courses_found')"
        :empty-colspan="7"
        :showCheckboxes="false"
        :selected-text="__('dashboard.courses.index.selected')"
    >
        <x-slot:header>
            <th>{{ __('dashboard.courses.index.title') }}</th>
            <th>{{ __('dashboard.courses.index.slug') }}</th>
            <th>{{ __('dashboard.courses.index.delivery_modes') }}</th>
            <th>{{ __('dashboard.courses.index.price') }}</th>
            <th>{{ __('dashboard.courses.index.status') }}</th>
            <th>{{ __('dashboard.courses.index.created_at') }}</th>
            <th class="w-1">{{ __('dashboard.courses.index.actions') }}</th>
        </x-slot:header>

        <x-slot:emptyIcon>
            <x-icon name="mood-sad" class="icon icon-4x text-muted" />
        </x-slot:emptyIcon>

        <x-slot:emptyAction>
            @can(\App\Enums\Permission::CREATE_COURSES->value)
                <a href="{{ route('dashboard.courses.create') }}" class="btn btn-primary">
                    <x-icon name="plus" class="icon me-2" />
                    {{ __('dashboard.courses.index.create_first_course') }}
                </a>
            @endcan
        </x-slot:emptyAction>

        @foreach($courses as $course)
            <tr>
                <!-- Title -->
                <td>
                    <div class="d-flex py-1 align-items-center">
                        <span class="avatar me-2"
                            style="background-image: url({{ $course->avatar ? Storage::url($course->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($course->title) . '&background=random' }})"></span>
                        <div class="flex-fill">
                            @can(\App\Enums\Permission::VIEW_COURSES->value)
                                <a href="{{ route('dashboard.courses.show', $course->id) }}" class="text-reset text-decoration-none">
                                    <div class="font-weight-medium">{{ $course->title }}</div>
                                </a>
                            @else
                                <div class="font-weight-medium">{{ $course->title }}</div>
                            @endcan
                            <div class="text-muted small">{{ Str::limit($course->description, 50) }}</div>
                        </div>
                    </div>
                </td>

                <!-- Slug -->
                <td><code class="text-primary small">{{ $course->slug }}</code></td>

                <!-- Delivery Modes -->
                <td>
                    @foreach($course->deliveryModes as $deliveryMode)
                        @php
                            $deliveryIcons = [
                                'online' => 'world',
                                'offline' => 'building',
                                'hybrid' => 'device-laptop',
                                'workshop' => 'calendar-event',
                            ];
                            $badgeClass = match($deliveryMode->mode) {
                                'online' => 'bg-blue-lt text-blue',
                                'offline' => 'bg-orange-lt text-orange',
                                'hybrid' => 'bg-purple-lt text-purple',
                                'workshop' => 'bg-teal-lt text-teal',
                                default => 'bg-secondary-lt text-secondary',
                            };
                            $icon = $deliveryIcons[$deliveryMode->mode] ?? 'circle';
                        @endphp
                        <span class="badge me-1 {{ $badgeClass }}">
                            <x-icon name="{{ $icon }}" class="icon icon-sm me-1" />
                            {{ __('dashboard.courses.index.' . $deliveryMode->mode) }}
                        </span>
                    @endforeach
                </td>

                <!-- Price -->
                <td class="fw-bold">{{ number_format($course->default_price, 2) }} <small class="text-muted">EGP</small></td>

                <!-- Status -->
                <td>
                    @can(\App\Enums\Permission::TOGGLE_COURSE_STATUS->value)
                        <form action="{{ route('dashboard.courses.toggle-status', $course->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-ghost-secondary" title="{{ __('dashboard.courses.index.click_to_toggle') }}">
                                @if($course->is_active)
                                    <span class="badge bg-green-lt text-green">
                                        <x-icon name="circle-check" class="icon icon-sm me-1" />
                                        {{ __('dashboard.courses.index.active') }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary-lt text-secondary">
                                        <x-icon name="circle-x" class="icon icon-sm me-1" />
                                        {{ __('dashboard.courses.index.inactive') }}
                                    </span>
                                @endif
                            </button>
                        </form>
                    @else
                        @if($course->is_active)
                            <span class="badge bg-green-lt text-green">
                                <x-icon name="circle-check" class="icon icon-sm me-1" />
                                {{ __('dashboard.courses.index.active') }}
                            </span>
                        @else
                            <span class="badge bg-secondary-lt text-secondary">
                                <x-icon name="circle-x" class="icon icon-sm me-1" />
                                {{ __('dashboard.courses.index.inactive') }}
                            </span>
                        @endif
                    @endcan
                </td>

                <!-- Created At -->
                <td>
                    <span class="text-muted">{{ $course->created_at->format('Y-m-d') }}</span>
                    <br>
                    <small class="text-muted">{{ $course->created_at->diffForHumans() }}</small>
                </td>

                <!-- Actions -->
                <td>
                    @php
                        $actions = [];

                        // View action
                        $actions[] = [
                            'key'  => 'view',
                            'type' => 'link',
                            'url'  => route('dashboard.courses.show', $course->id),
                            'class' => 'btn btn-sm btn-icon btn-ghost-secondary',
                            'title' => __('dashboard.courses.index.view'),
                            'icon' => 'eye',
                            'permission' => \App\Enums\Permission::VIEW_COURSES->value,
                        ];

                        // Edit action
                        $actions[] = [
                            'key'  => 'edit',
                            'type' => 'link',
                            'url'  => route('dashboard.courses.edit', $course->id),
                            'class' => 'btn btn-sm btn-icon btn-ghost-primary',
                            'title' => __('dashboard.courses.index.edit'),
                            'icon' => 'edit',
                            'permission' => \App\Enums\Permission::EDIT_COURSES->value,
                        ];

                        // Toggle Status action
                        $actions[] = [
                            'key'  => 'toggle',
                            'type' => 'form',
                            'url'  => route('dashboard.courses.toggle-status', $course->id),
                            'method' => 'POST',
                            'class' => 'btn btn-sm btn-icon btn-ghost-secondary',
                            'title' => $course->is_active ? __('dashboard.courses.index.deactivate') : __('dashboard.courses.index.activate'),
                            'icon' => $course->is_active ? 'toggle-off' : 'toggle-on',
                            'permission' => \App\Enums\Permission::TOGGLE_COURSE_STATUS->value,
                        ];

                        // Delete action
                        $actions[] = [
                            'key'  => 'delete',
                            'type' => 'button',
                            'class' => 'btn btn-sm btn-icon btn-ghost-danger delete-btn',
                            'title' => __('dashboard.courses.index.delete'),
                            'data-url' => route('dashboard.courses.destroy', $course->id),
                            'icon' => 'trash',
                            'permission' => \App\Enums\Permission::DELETE_COURSES->value,
                        ];

                        // Filter actions based on permissions
                        $actions = array_filter($actions, function ($action) {
                            return auth()->user()->can($action['permission']);
                        });
                        $actions = array_values($actions);

                        // Threshold for dropdown
                        $threshold   = 3;
                        $total       = count($actions);
                        $useDropdown = $total > $threshold;

                        if ($useDropdown) {
                            $inlineActions   = array_slice($actions, 0, 2);
                            $dropdownActions = array_slice($actions, 2);
                        } else {
                            $inlineActions   = $actions;
                            $dropdownActions = [];
                        }
                    @endphp

                    <div class="btn-list flex-nowrap">

                        @if(count($actions) === 0)
                            <span class="text-muted">—</span>
                        @endif

                        <!-- Inline buttons -->
                        @foreach($inlineActions as $action)
                            @if($action['type'] === 'link')
                                <a href="{{ $action['url'] }}"
                                   class="{{ $action['class'] }}"
                                   title="{{ $action['title'] }}"
                                   aria-label="{{ $action['title'] }} {{ $course->title }}">
                                    <x-icon name="{{ $action['icon'] }}" class="icon" />
                                </a>
                            @elseif($action['type'] === 'form')
                                <form action="{{ $action['url'] }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit"
                                            class="{{ $action['class'] }}"
                                            title="{{ $action['title'] }}"
                                            aria-label="{{ $action['title'] }} {{ $course->title }}">
                                        <x-icon name="{{ $action['icon'] }}" class="icon" />
                                    </button>
                                </form>
                            @elseif($action['type'] === 'button')
                                <button type="button"
                                        class="{{ $action['class'] }}"
                                        title="{{ $action['title'] }}"
                                        aria-label="{{ $action['title'] }} {{ $course->title }}"
                                        data-url="{{ $action['data-url'] }}">
                                    <x-icon name="{{ $action['icon'] }}" class="icon" />
                                </button>
                            @endif
                        @endforeach

                        <!-- Dropdown for remaining actions -->
                        @if($useDropdown)
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                        data-bs-toggle="dropdown" aria-expanded="false"
                                        title="{{ __('dashboard.courses.index.more_actions') }}">
                                    <x-icon name="dots-vertical" class="icon" />
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    @foreach($dropdownActions as $action)
                                        @if($action['key'] === 'toggle')
                                            <form action="{{ $action['url'] }}" method="POST" class="d-block">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <x-icon name="{{ $action['icon'] }}" class="icon me-2" />
                                                    {{ $course->is_active ? __('dashboard.courses.index.deactivate') : __('dashboard.courses.index.activate') }}
                                                </button>
                                            </form>
                                        @elseif($action['key'] === 'delete')
                                            <div class="dropdown-divider"></div>
                                            <button type="button" class="dropdown-item text-danger delete-btn" data-url="{{ $action['data-url'] }}">
                                                <x-icon name="{{ $action['icon'] }}" class="icon me-2" />
                                                {{ __('dashboard.courses.index.delete') }}
                                            </button>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif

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
// Delete confirmation for all delete buttons
document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const url = this.getAttribute('data-url');
        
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
    });
});
</script>
@endpush