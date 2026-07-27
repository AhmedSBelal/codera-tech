{{-- resources/views/dashboard/groups/schedules/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.groups.schedules.index.title'))
@section('page-pretitle', __('dashboard.groups.schedules.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    @can(\App\Enums\Permission::CREATE_GROUP_SCHEDULES->value)
        <a href="{{ route('dashboard.group-schedules.create') }}" class="btn btn-primary">
            <x-icon name="plus" class="icon me-2" />
            {{ __('dashboard.groups.schedules.index.add_new') }}
        </a>
    @endcan
@endsection

@section('content')
    <div class="row row-deck row-cards">
        <div class="col-12">
            <div class="card">

                <x-table-filter :action="route('dashboard.group-schedules.index')"
                    :search-placeholder="__('dashboard.groups.schedules.index.search_schedules')">

                    <div class="col-md-2">
                        <label for="group_id" class="form-label">{{ __('dashboard.groups.group-schedule.index.group') }}</label>
                        <select name="group_id" class="form-select tbl-filter-autosubmit">
                            <option value="">{{ __('dashboard.groups.schedules.index.all_groups') }}</option>
                            @foreach(\App\Models\Group::all() as $group)
                                <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>
                                    {{ $group->name ?: $group->code }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="day_of_week" class="form-label">{{ __('dashboard.groups.group-schedule.index.day_of_week') }}</label>
                        <select name="day_of_week" class="form-select tbl-filter-autosubmit">
                            <option value="all">{{ __('dashboard.groups.schedules.index.all_days') }}</option>
                            <option value="0" {{ request('day_of_week') == '0' ? 'selected' : '' }}>{{ __('dashboard.groups.schedules.index.sunday') }}</option>
                            <option value="1" {{ request('day_of_week') == '1' ? 'selected' : '' }}>{{ __('dashboard.groups.schedules.index.monday') }}</option>
                            <option value="2" {{ request('day_of_week') == '2' ? 'selected' : '' }}>{{ __('dashboard.groups.schedules.index.tuesday') }}</option>
                            <option value="3" {{ request('day_of_week') == '3' ? 'selected' : '' }}>{{ __('dashboard.groups.schedules.index.wednesday') }}</option>
                            <option value="4" {{ request('day_of_week') == '4' ? 'selected' : '' }}>{{ __('dashboard.groups.schedules.index.thursday') }}</option>
                            <option value="5" {{ request('day_of_week') == '5' ? 'selected' : '' }}>{{ __('dashboard.groups.schedules.index.friday') }}</option>
                            <option value="6" {{ request('day_of_week') == '6' ? 'selected' : '' }}>{{ __('dashboard.groups.schedules.index.saturday') }}</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="delivery_mode" class="form-label">{{ __('dashboard.groups.group-schedule.index.delivery_mode') }}</label>
                        <select name="delivery_mode" class="form-select tbl-filter-autosubmit">
                            <option value="">{{ __('dashboard.groups.schedules.index.all_modes') }}</option>
                            <option value="online" {{ request('delivery_mode') == 'online' ? 'selected' : '' }}>{{ __('dashboard.groups.schedules.index.online') }}</option>
                            <option value="offline" {{ request('delivery_mode') == 'offline' ? 'selected' : '' }}>{{ __('dashboard.groups.schedules.index.offline') }}</option>
                        </select>
                    </div>
                </x-table-filter>

                <x-data-table
                    id="schedules-table"
                    :show-checkboxes="false"
                    :has-rows="$schedules->isNotEmpty()"
                    :empty-title="__('dashboard.groups.schedules.index.no_schedules_found')"
                    :empty-colspan="6"
                >
                    <x-slot:header>
                        <th>{{ __('dashboard.groups.schedules.index.group') }}</th>
                        <th>{{ __('dashboard.groups.schedules.index.day') }}</th>
                        <th>{{ __('dashboard.groups.schedules.index.time') }}</th>
                        <th>{{ __('dashboard.groups.schedules.index.duration') }}</th>
                        <th>{{ __('dashboard.groups.schedules.index.location') }}</th>
                        <th class="w-1">{{ __('dashboard.groups.index.actions') }}</th>
                    </x-slot:header>

                    <x-slot:emptyIcon>
                        <x-icon name="calendar-off" class="icon icon-4x text-muted" />
                    </x-slot:emptyIcon>

                    <x-slot:emptyAction>
                        @can(\App\Enums\Permission::CREATE_GROUP_SCHEDULES->value)
                            <a href="{{ route('dashboard.group-schedules.create') }}" class="btn btn-primary">
                                <x-icon name="plus" class="icon me-2" />
                                {{ __('dashboard.groups.schedules.index.add_first_schedule') }}
                            </a>
                        @endcan
                    </x-slot:emptyAction>

                    @foreach($schedules as $schedule)
                        <tr>
                            <td>
                                <div>
                                    <div class="font-weight-medium">
                                        {{ $schedule->group->name ?: $schedule->group->code }}
                                    </div>
                                    <div class="text-muted">{{ $schedule->group->course->title ?? '' }}</div>
                                </div>
                            </td>
                            <td>
                                {{ __('dashboard.groups.schedules.index.day_' . $schedule->day_of_week) }}
                            </td>
                            <td>
                                {{ $schedule->start_time }} - {{ $schedule->end_time }}
                            </td>
                            <td>
                                {{ $schedule->duration_in_minutes }}
                                {{ __('dashboard.groups.schedules.index.minutes') }}
                            </td>
                            <td>
                                @if($schedule->room)
                                    <div class="d-flex align-items-center">
                                        <x-icon name="building" class="icon me-2 text-muted" />
                                        <span>{{ $schedule->room }}</span>
                                    </div>
                                @endif
                                @if($schedule->online_link)
                                    <div class="d-flex align-items-center">
                                        <x-icon name="world" class="icon me-2 text-muted" />
                                        <a href="{{ $schedule->online_link }}" target="_blank">
                                            {{ __('dashboard.groups.schedules.index.online') }}
                                        </a>
                                    </div>
                                @endif
                            </td>

                            <!-- Actions (smart inline / dropdown based on count) -->
                            <td>
                                @php
                                    /* ── Check permissions ──────────────────────────── */
                                    $canView = auth()->user()->can(\App\Enums\Permission::VIEW_GROUP_SCHEDULES->value);
                                    $canEdit = auth()->user()->can(\App\Enums\Permission::EDIT_GROUP_SCHEDULES->value);
                                    $canDelete = auth()->user()->can(\App\Enums\Permission::DELETE_GROUP_SCHEDULES->value);

                                    /* ── Collect available actions for this schedule ──────── */
                                    $actions = [];

                                    // 1) View
                                    if ($canView) {
                                        $actions[] = [
                                            'key'  => 'view',
                                            'html' => '<a href="' . e(route('dashboard.group-schedules.show', $schedule->id)) . '"
                                                        class="btn btn-sm btn-icon btn-primary"
                                                        title="' . e(__('dashboard.groups.schedules.index.view')) . '">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                                            <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                                                        </svg>
                                                    </a>',
                                        ];
                                    }

                                    // 2) Edit
                                    if ($canEdit) {
                                        $actions[] = [
                                            'key'  => 'edit',
                                            'html' => '<a href="' . e(route('dashboard.group-schedules.edit', $schedule->id)) . '"
                                                    class="btn btn-sm btn-icon btn-outline-primary"
                                                    title="' . e(__('dashboard.groups.schedules.index.edit')) . '">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                        <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                                                        <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                                                        <path d="M16 5l3 3"/>
                                                    </svg>
                                                </a>',
                                        ];
                                    }

                                    // 3) Delete
                                    if ($canDelete) {
                                        $actions[] = [
                                            'key'  => 'delete',
                                            'html' => '<form action="' . e(route('dashboard.group-schedules.destroy', $schedule->id)) . '" method="POST" class="delete-form d-inline">
                                                    ' . csrf_field() . method_field('DELETE') . '
                                                    <button type="submit"
                                                            class="btn btn-sm btn-icon btn-outline-danger"
                                                            title="' . e(__('dashboard.groups.schedules.index.delete')) . '">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                            <path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/>
                                                            <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                                            <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                                        </svg>
                                                    </button>
                                                </form>',
                                        ];
                                    }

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

                                    @if(count($actions) === 0)
                                        <span class="text-muted">—</span>
                                    @endif

                                    {{-- ── Inline buttons ──────────────────────────── --}}
                                    @foreach($inlineActions as $action)
                                        {!! $action['html'] !!}
                                    @endforeach

                                    {{-- ── Dropdown for remaining actions ──────────── --}}
                                    @if($useDropdown)
                                        <div class="dropdown">
                                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle"
                                                    data-bs-toggle="dropdown" aria-expanded="false"
                                                    title="{{ __('dashboard.groups.schedules.index.more_actions') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                                    <path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                                    <path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0"/>
                                                </svg>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-end">
                                                @foreach($dropdownActions as $action)
                                                    @if($action['key'] === 'view')
                                                        <a class="dropdown-item" href="{{ route('dashboard.group-schedules.show', $schedule->id) }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                                                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6"/>
                                                            </svg>
                                                            {{ __('dashboard.groups.schedules.index.view') }}
                                                        </a>
                                                    @elseif($action['key'] === 'edit')
                                                        <a class="dropdown-item" href="{{ route('dashboard.group-schedules.edit', $schedule->id) }}">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/>
                                                                <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/>
                                                                <path d="M16 5l3 3"/>
                                                            </svg>
                                                            {{ __('dashboard.groups.schedules.index.edit') }}
                                                        </a>
                                                    @elseif($action['key'] === 'delete')
                                                        <div class="dropdown-divider"></div>
                                                        <form action="{{ route('dashboard.group-schedules.destroy', $schedule->id) }}" method="POST" class="delete-form d-block">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                                    <path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/>
                                                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/>
                                                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/>
                                                                </svg>
                                                                {{ __('dashboard.groups.schedules.index.delete') }}
                                                            </button>
                                                        </form>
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

                <x-pagination :paginator="$schedules" />

            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('success')) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: urlParams.get('success'),
                    timer: 3000,
                    showConfirmButton: false
                });
            }
            if (urlParams.get('error')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: urlParams.get('error'),
                    timer: 3000,
                    showConfirmButton: false
                });
            }

            document.querySelectorAll('.delete-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: '{{ __("dashboard.groups.schedules.index.delete_confirm_title") }}',
                        text: '{{ __("dashboard.groups.schedules.index.delete_confirm") }}',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: '{{ __("dashboard.groups.schedules.index.delete_confirm_button") }}',
                        cancelButtonText: '{{ __("dashboard.groups.schedules.index.cancel") }}'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endpush