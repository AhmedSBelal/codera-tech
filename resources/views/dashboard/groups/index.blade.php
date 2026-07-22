{{-- dashboard.groups.index --}}
@extends('layouts.app')

@section('page-title', __('dashboard.groups.index.groups'))
@section('page-pretitle', __('dashboard.groups.index.management'))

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

            <x-table-filter
                :action="route('dashboard.groups.index')"
                :search-placeholder="__('dashboard.groups.index.search_groups')"
            >
            </x-table-filter>

            <!-- ════════════════════════════════════════════════════
                 DATA TABLE
                 · id              → used by JS to target this table
                 · show-checkboxes → false (no bulk actions needed)
                 · has-rows        → false triggers the empty state
                 · empty-colspan   → must equal total column count (10)
            ════════════════════════════════════════════════════ -->
            <x-data-table
                id="groups-table"
                :show-checkboxes="false"
                :has-rows="$groups->isNotEmpty()"
                :empty-title="__('dashboard.groups.index.no_groups_found')"
                :empty-colspan="10"
            >
                <!-- ── Header ──────────────────────────────────── -->
                <x-slot:header>
                    <th>{{ __('dashboard.groups.index.group_code') }}</th>
                    <th>{{ __('dashboard.groups.index.course') }}</th>
                    <th>{{ __('dashboard.groups.index.branch') }}</th>
                    <th>{{ __('dashboard.groups.index.instructor') }}</th>
                    <th>{{ __('dashboard.groups.index.delivery_mode') }}</th>
                    <th>{{ __('dashboard.groups.index.members') }}</th>
                    <th>{{ __('dashboard.groups.index.status') }}</th>
                    <th>{{ __('dashboard.groups.index.start_date') }}</th>
                    <th class="w-1">{{ __('dashboard.groups.index.actions') }}</th>
                </x-slot:header>

                <!-- ── Empty-state icon ────────────────────────── -->
                <x-slot:emptyIcon>
                    <i class="ti ti-group display-4 text-muted"></i>
                </x-slot:emptyIcon>

                <!-- ── Empty-state action ──────────────────────── -->
                <x-slot:emptyAction>
                    <a href="{{ route('dashboard.groups.create') }}" class="btn btn-primary">
                        <i class="ti ti-plus me-2"></i>{{ __('dashboard.groups.index.create_first_group') }}
                    </a>
                </x-slot:emptyAction>

                <!-- ── Rows ────────────────────────────────────── -->
                @foreach($groups as $group)
                    <tr>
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
                                            <a class="dropdown-item" href="{{ route('dashboard.groups.members.index', $group->id) }}">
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
                                            <form action="{{ route('dashboard.groups.destroy', $group->id) }}" method="POST" class="d-inline delete-form">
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
                @endforeach
            </x-data-table>

            <x-pagination :paginator="$groups" />
        </div>
    </div>
</div>
@endsection

@push('js')
    <script>
        // Delete confirmation with SweetAlert
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                Swal.fire({
                    title: '{{ __("dashboard.groups.index.delete_confirm") }}',
                    text: '{{ __("dashboard.groups.index.delete_confirm") }}',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: '{{ __("dashboard.groups.index.yes_delete") }}',
                    cancelButtonText: '{{ __("dashboard.groups.index.cancel") }}'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Export function
        {{-- function exportGroups() {
            window.location.href = '{{ route("dashboard.groups.export") }}';
        } --}}
    </script>
@endpush