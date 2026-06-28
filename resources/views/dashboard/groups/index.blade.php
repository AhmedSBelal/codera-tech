{{-- dashboard.groups.index --}}
@extends('layouts.app')

@section('page-title', __('dashboard.groups.index.groups'))
@section('page-pretitle', __('dashboard.groups.index.management'))
@section('page-title', __('dashboard.groups.index.groups'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.groups.create') }}" class="btn btn-primary">
        <i class="ti ti-plus me-2"></i>{{ __('dashboard.groups.index.create_group') }}
    </a>
    <a href="{{ route('dashboard.groups.trashed') }}" class="btn btn-secondary">
        <i class="ti ti-trash me-2"></i>{{ __('dashboard.groups.index.trashed_groups') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.groups.index.groups_list') }}</h3>
                <div class="card-actions">
                    <div class="dropdown">
                        <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="ti ti-dots-vertical"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a href="#" class="dropdown-item" onclick="exportGroups()">
                                <i class="ti ti-download me-2"></i>{{ __('dashboard.groups.index.export') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body border-bottom py-3">
                <div class="d-flex">
                    <div class="text-muted">
                        {{ __('dashboard.groups.index.show') }}
                        <div class="mx-2 d-inline-block">
                            <select class="form-select form-select-sm" id="per-page-select">
                                <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15</option>
                                <option value="30" {{ request('per_page', 15) == 30 ? 'selected' : '' }}>30</option>
                                <option value="50" {{ request('per_page', 15) == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page', 15) == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                        {{ __('dashboard.groups.index.entries') }}
                    </div>
                    <div class="ms-auto text-muted">
                        {{ __('dashboard.groups.index.search') }}:
                        <div class="ms-2 d-inline-block">
                            <input type="text" class="form-control form-control-sm" id="search-input" value="{{ request('search') }}" placeholder="{{ __('dashboard.groups.index.search_placeholder') }}">
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th class="w-1"><input class="form-check-input m-0 align-middle" type="checkbox" id="select-all"></th>
                            <th>{{ __('dashboard.groups.index.group_code') }}</th>
                            <th>{{ __('dashboard.groups.index.course') }}</th>
                            <th>{{ __('dashboard.groups.index.branch') }}</th>
                            <th>{{ __('dashboard.groups.index.instructor') }}</th>
                            <th>{{ __('dashboard.groups.index.delivery_mode') }}</th>
                            <th>{{ __('dashboard.groups.index.members') }}</th>
                            <th>{{ __('dashboard.groups.index.status') }}</th>
                            <th>{{ __('dashboard.groups.index.start_date') }}</th>
                            <th class="w-1">{{ __('dashboard.groups.index.actions') }}</th>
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
                                    <div>{{ $group->branch->name ?? '-' }}</div>
                                </td>
                                <td>
                                    @if($group->instructor)
                                        <div>{{ $group->instructor->name }}</div>
                                    @else
                                        <span class="text-muted">{{ __('dashboard.groups.index.not_assigned') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge 
                                        @if($group->delivery_mode == 'online') bg-blue @elseif($group->delivery_mode == 'offline') bg-orange @else bg-purple @endif">
                                        <i class="ti ti-{{ $group->delivery_mode == 'online' ? 'world' : ($group->delivery_mode == 'offline' ? 'building' : 'device-laptop') }} me-1"></i>
                                        {{ $group->delivery_mode }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="me-2">{{ $group->activeMembers()->count() }}/{{ $group->capacity }}</div>
                                        <div class="progress progress-sm" style="width: 60px;">
                                            <div class="progress-bar" style="width: {{ ($group->activeMembers()->count() / $group->capacity) * 100 }}%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge 
                                        @if($group->status == 'active') bg-green @elseif($group->status == 'planned') bg-blue @elseif($group->status == 'completed') bg-teal @elseif($group->status == 'cancelled') bg-red @else bg-orange @endif">
                                        {{ $group->status }}
                                    </span>
                                </td>
                                <td>
                                    <div>{{ $group->start_date->format('Y-m-d') }}</div>
                                    @if($group->end_date)
                                        <div class="text-muted">{{ $group->end_date->format('Y-m-d') }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        <a href="{{ route('dashboard.groups.show', $group->id) }}" class="btn btn-sm btn-primary" title="{{ __('dashboard.groups.index.view') }}">
                                            <i class="ti ti-eye me-1"></i>{{ __('dashboard.groups.index.view') }}
                                        </a>
                                        <a href="{{ route('dashboard.groups.edit', $group->id) }}" class="btn btn-sm btn-secondary" title="{{ __('dashboard.groups.index.edit') }}">
                                            <i class="ti ti-edit me-1"></i>{{ __('dashboard.groups.index.edit') }}
                                        </a>
                                        <div class="dropdown">
                                            <button class="btn btn-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ti ti-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('dashboard.groups.members', $group->id) }}">
                                                        <i class="ti ti-users me-2"></i>{{ __('dashboard.groups.index.manage_members') }}
                                                    </a>
                                                </li>
                                                <li>
                                                    <a class="dropdown-item" href="{{ route('dashboard.groups.schedules', $group->id) }}">
                                                        <i class="ti ti-calendar me-2"></i>{{ __('dashboard.groups.index.manage_schedules') }}
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <form action="{{ route('dashboard.groups.toggle-status', $group->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="dropdown-item text-{{ $group->status == 'active' ? 'warning' : 'success' }}">
                                                            <i class="ti ti-toggle-{{ $group->status == 'active' ? 'off' : 'on' }} me-2"></i>
                                                            {{ $group->status == 'active' ? __('dashboard.groups.index.deactivate') : __('dashboard.groups.index.activate') }}
                                                        </button>
                                                    </form>
                                                </li>
                                                <li>
                                                    <form action="{{ route('dashboard.groups.destroy', $group->id) }}" method="POST" class="d-inline" onsubmit="return confirmDelete()">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger">
                                                            <i class="ti ti-trash me-2"></i>{{ __('dashboard.groups.index.delete') }}
                                                        </button>
                                                    </form>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <i class="ti ti-group display-4 text-muted"></i>
                                    <p class="mt-2 text-muted">{{ __('dashboard.groups.index.no_groups_found') }}</p>
                                    <a href="{{ route('dashboard.groups.create') }}" class="btn btn-primary">
                                        <i class="ti ti-plus me-2"></i>{{ __('dashboard.groups.index.create_first_group') }}
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-muted">{{ __('dashboard.groups.index.showing', ['from' => $groups->firstItem(), 'to' => $groups->lastItem(), 'total' => $groups->total()]) }}</p>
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
        // Per page selection
        document.getElementById('per-page-select')?.addEventListener('change', function() {
            const url = new URL(window.location);
            url.searchParams.set('per_page', this.value);
            window.location = url.toString();
        });

        // Search functionality
        document.getElementById('search-input')?.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                const url = new URL(window.location);
                if (this.value) {
                    url.searchParams.set('search', this.value);
                } else {
                    url.searchParams.delete('search');
                }
                window.location = url.toString();
            }
        });

        // Delete confirmation
        function confirmDelete() {
            return confirm('{{ __("dashboard.groups.index.delete_confirm") }}');
        }

        // Export function
        {{--function exportGroups() {
            window.location.href = '{{ route("dashboard.groups.export") }}';
        }--}}

        // Select all functionality
        document.getElementById('select-all')?.addEventListener('change', function(e) {
            const checkboxes = document.querySelectorAll('tbody input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                checkbox.checked = e.target.checked;
            });
        });
    </script>
@endpush