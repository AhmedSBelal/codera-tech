{{-- <!-- resources/views/dashboard/courses/index.blade.php -->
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
    <a href="{{ route('dashboard.courses.trashed') }}" class="btn btn-ghost-secondary">
        <i class="ti ti-trash me-2"></i>{{ __('dashboard.courses.index.trashed_courses') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards mb-3">
    <!-- ════════════════════════════════════════════════════
         Statistics Cards
    ════════════════════════════════════════════════════ -->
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
                            <i class="ti ti-book"></i>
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
                            <i class="ti ti-world"></i>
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
                            <i class="ti ti-building"></i>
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
                            <i class="ti ti-device-laptop"></i>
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
            <i class="ti ti-mood-sad display-4 text-muted"></i>
        </x-slot:emptyIcon>

        <x-slot:emptyAction>
            <a href="{{ route('dashboard.courses.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-2"></i>{{ __('dashboard.courses.index.create_first_course') }}
            </a>
        </x-slot:emptyAction>

        @foreach($courses as $course)
            <tr>
                <!-- Title -->
                <td>
                    <div class="d-flex py-1 align-items-center">
                        <span class="avatar me-2"
                            style="background-image: url({{ $course->avatar ? Storage::url($course->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($course->title) . '&background=random' }})"></span>
                        <div class="flex-fill">
                            <div class="font-weight-medium">{{ $course->title }}</div>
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
                            $badgeClass = match($deliveryMode->mode) {
                                'online' => 'bg-blue-lt text-blue',
                                'offline' => 'bg-orange-lt text-orange',
                                'hybrid' => 'bg-purple-lt text-purple',
                                'workshop' => 'bg-teal-lt text-teal',
                                default => 'bg-secondary-lt text-secondary',
                            };
                        @endphp
                        <span class="badge me-1 {{ $badgeClass }}">
                            {{ __('dashboard.courses.index.' . $deliveryMode->mode) }}
                        </span>
                    @endforeach
                </td>

                <!-- Price -->
                <td class="fw-bold">{{ number_format($course->default_price, 2) }} <small class="text-muted">EGP</small></td>

                <!-- ════════════════════════════════════════════════════
                     Status (ألوان هادئة)
                ═══════════════════════════════════════════════════ -->
                <td>
                    <form action="{{ route('dashboard.courses.toggle-status', $course->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-ghost-secondary" title="{{ __('dashboard.courses.index.click_to_toggle') }}">
                            @if($course->is_active)
                                <span class="badge bg-green-lt text-green">
                                    <i class="ti ti-circle-check me-1"></i>
                                    {{ __('dashboard.courses.index.active') }}
                                </span>
                            @else
                                <span class="badge bg-secondary-lt text-secondary">
                                    <i class="ti ti-circle-x me-1"></i>
                                    {{ __('dashboard.courses.index.inactive') }}
                                </span>
                            @endif
                        </button>
                    </form>
                </td>

                <!-- Created At -->
                <td>
                    <span class="text-muted">{{ $course->created_at->format('Y-m-d') }}</span>
                    <br>
                    <small class="text-muted">{{ $course->created_at->diffForHumans() }}</small>
                </td>

                <!-- ════════════════════════════════════════════════════
                     Actions (Smart inline / dropdown like leads)
                ════════════════════════════════════════════════════ -->
                <td>
                    @php
                        /* ── Collect available actions for this course ──────── */
                        $actions = [];

                        // 1) View — always available
                        $actions[] = [
                            'key'  => 'view',
                            'type' => 'link',
                            'url'  => route('dashboard.courses.show', $course->id),
                            'class' => 'btn btn-sm btn-icon btn-ghost-secondary',
                            'title' => __('dashboard.courses.index.view'),
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" /></svg>',
                        ];

                        // 2) Edit — always available
                        $actions[] = [
                            'key'  => 'edit',
                            'type' => 'link',
                            'url'  => route('dashboard.courses.edit', $course->id),
                            'class' => 'btn btn-sm btn-icon btn-ghost-primary',
                            'title' => __('dashboard.courses.index.edit'),
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" /><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" /><path d="M16 5l3 3" /></svg>',
                        ];

                        // 3) Toggle Status — always available
                        $actions[] = [
                            'key'  => 'toggle',
                            'type' => 'form',
                            'url'  => route('dashboard.courses.toggle-status', $course->id),
                            'method' => 'POST',
                            'class' => 'btn btn-sm btn-icon btn-ghost-secondary',
                            'title' => $course->is_active ? __('dashboard.courses.index.deactivate') : __('dashboard.courses.index.activate'),
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M8 12l2 2l4 -4" /></svg>',
                        ];

                        // 4) Delete — always available
                        $actions[] = [
                            'key'  => 'delete',
                            'type' => 'button',
                            'class' => 'btn btn-sm btn-icon btn-ghost-danger delete-btn',
                            'title' => __('dashboard.courses.index.delete'),
                            'data-url' => route('dashboard.courses.destroy', $course->id),
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0" /><path d="M10 11l0 6" /><path d="M14 11l0 6" /><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" /><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" /></svg>',
                        ];

                        /* ── Threshold: if total actions > 3 → use dropdown ─ */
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

                        <!-- ── Inline buttons ──────────────────────────── -->
                        @foreach($inlineActions as $action)
                            @if($action['type'] === 'link')
                                <a href="{{ $action['url'] }}"
                                   class="{{ $action['class'] }}"
                                   title="{{ $action['title'] }}"
                                   aria-label="{{ $action['title'] }} {{ $course->title }}">
                                    {!! $action['icon'] !!}
                                </a>
                            @elseif($action['type'] === 'form')
                                <form action="{{ $action['url'] }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit"
                                            class="{{ $action['class'] }}"
                                            title="{{ $action['title'] }}"
                                            aria-label="{{ $action['title'] }} {{ $course->title }}">
                                        {!! $action['icon'] !!}
                                    </button>
                                </form>
                            @elseif($action['type'] === 'button')
                                <button type="button"
                                        class="{{ $action['class'] }}"
                                        title="{{ $action['title'] }}"
                                        aria-label="{{ $action['title'] }} {{ $course->title }}"
                                        data-url="{{ $action['data-url'] }}">
                                    {!! $action['icon'] !!}
                                </button>
                            @endif
                        @endforeach

                        <!-- ── Dropdown for remaining actions ──────────── -->
                        @if($useDropdown)
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                        data-bs-toggle="dropdown" aria-expanded="false"
                                        title="{{ __('dashboard.courses.index.more_actions') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                        <path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                        <path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                    </svg>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end">
                                    @foreach($dropdownActions as $action)
                                        @if($action['key'] === 'toggle')
                                            <form action="{{ $action['url'] }}" method="POST" class="d-block">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                                        <path d="M8 12l2 2l4 -4" />
                                                    </svg>
                                                    {{ $course->is_active ? __('dashboard.courses.index.deactivate') : __('dashboard.courses.index.activate') }}
                                                </button>
                                            </form>
                                        @elseif($action['key'] === 'delete')
                                            <div class="dropdown-divider"></div>
                                            <button type="button" class="dropdown-item text-danger delete-btn" data-url="{{ $action['data-url'] }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M4 7l16 0" />
                                                    <path d="M10 11l0 6" />
                                                    <path d="M14 11l0 6" />
                                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                </svg>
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
@endpush --}}



<!-- resources/views/dashboard/courses/index.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.courses.index.courses'))
@section('page-pretitle', __('dashboard.courses.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.courses.create') }}" class="btn btn-primary">
        <x-icon name="plus" class="icon me-2" />
        {{ __('dashboard.courses.index.create_course') }}
    </a>
    <a href="{{ route('dashboard.courses.trashed') }}" class="btn btn-ghost-secondary">
        <x-icon name="trash" class="icon me-2" />
        {{ __('dashboard.courses.index.trashed_courses') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards mb-3">
    {{-- ════════════════════════════════════════════════════
         Statistics Cards
    ════════════════════════════════════════════════════ --}}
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
            <a href="{{ route('dashboard.courses.create') }}" class="btn btn-primary">
                <x-icon name="plus" class="icon me-2" />
                {{ __('dashboard.courses.index.create_first_course') }}
            </a>
        </x-slot:emptyAction>

        @foreach($courses as $course)
            <tr>
                <!-- Title -->
                <td>
                    <div class="d-flex py-1 align-items-center">
                        <span class="avatar me-2"
                            style="background-image: url({{ $course->avatar ? Storage::url($course->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($course->title) . '&background=random' }})"></span>
                        <div class="flex-fill">
                            <div class="font-weight-medium">{{ $course->title }}</div>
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

                {{-- ════════════════════════════════════════════════════
                     Status (ألوان هادئة)
                ═══════════════════════════════════════════════════ --}}
                <td>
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
                </td>

                <!-- Created At -->
                <td>
                    <span class="text-muted">{{ $course->created_at->format('Y-m-d') }}</span>
                    <br>
                    <small class="text-muted">{{ $course->created_at->diffForHumans() }}</small>
                </td>

                {{-- ════════════════════════════════════════════════════
                     Actions (Smart inline / dropdown like leads)
                ════════════════════════════════════════════════════ --}}
                <td>
                    @php
                        /* ── Collect available actions for this course ──────── */
                        $actions = [];

                        // 1) View — always available
                        $actions[] = [
                            'key'  => 'view',
                            'type' => 'link',
                            'url'  => route('dashboard.courses.show', $course->id),
                            'class' => 'btn btn-sm btn-icon btn-ghost-secondary',
                            'title' => __('dashboard.courses.index.view'),
                            'icon' => 'eye',
                        ];

                        // 2) Edit — always available
                        $actions[] = [
                            'key'  => 'edit',
                            'type' => 'link',
                            'url'  => route('dashboard.courses.edit', $course->id),
                            'class' => 'btn btn-sm btn-icon btn-ghost-primary',
                            'title' => __('dashboard.courses.index.edit'),
                            'icon' => 'edit',
                        ];

                        // 3) Toggle Status — always available
                        $actions[] = [
                            'key'  => 'toggle',
                            'type' => 'form',
                            'url'  => route('dashboard.courses.toggle-status', $course->id),
                            'method' => 'POST',
                            'class' => 'btn btn-sm btn-icon btn-ghost-secondary',
                            'title' => $course->is_active ? __('dashboard.courses.index.deactivate') : __('dashboard.courses.index.activate'),
                            'icon' => $course->is_active ? 'toggle-off' : 'toggle-on',
                        ];

                        // 4) Delete — always available
                        $actions[] = [
                            'key'  => 'delete',
                            'type' => 'button',
                            'class' => 'btn btn-sm btn-icon btn-ghost-danger delete-btn',
                            'title' => __('dashboard.courses.index.delete'),
                            'data-url' => route('dashboard.courses.destroy', $course->id),
                            'icon' => 'trash',
                        ];

                        /* ── Threshold: if total actions > 3 → use dropdown ─ */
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

                        {{-- ── Inline buttons ──────────────────────────── --}}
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

                        {{-- ── Dropdown for remaining actions ──────────── --}}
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