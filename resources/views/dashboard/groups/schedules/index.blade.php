{{-- dashboard.groups.schedules.index --}}
@extends('layouts.app')

@section('page-title', __('dashboard.groups.schedules.index.title'))
@section('page-pretitle', __('dashboard.groups.schedules.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.group-schedules.create') }}" class="btn btn-primary">
        <i class="ti ti-plus me-2"></i>{{ __('dashboard.groups.schedules.index.add_new') }}
    </a>
@endsection

@section('content')
    <div class="row row-deck row-cards">
        <div class="col-12">
            <div class="card">

                <x-table-filter :action="route('dashboard.group-schedules.index')"
                    :search-placeholder="__('dashboard.users.index.search_users')">

                    <div class="col-md-2">
                        <label for="group_id" class="form-label">{{ __('dashboard.groups.group-schedule.index.group') }}</label>
                        <select name="group_id" class="form-select me-2" onchange="this.form.submit()">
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
                        <select name="day_of_week" class="form-select me-2" onchange="this.form.submit()">
                            <option value="all">{{ __('dashboard.groups.schedules.index.all_days') }}</option>
                            <option value="0" {{ request('day_of_week') == '0' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.schedules.index.sunday') }}</option>
                            <option value="1" {{ request('day_of_week') == '1' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.schedules.index.monday') }}</option>
                            <option value="2" {{ request('day_of_week') == '2' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.schedules.index.tuesday') }}</option>
                            <option value="3" {{ request('day_of_week') == '3' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.schedules.index.wednesday') }}</option>
                            <option value="4" {{ request('day_of_week') == '4' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.schedules.index.thursday') }}</option>
                            <option value="5" {{ request('day_of_week') == '5' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.schedules.index.friday') }}</option>
                            <option value="6" {{ request('day_of_week') == '6' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.schedules.index.saturday') }}</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label for="delivery_mode" class="form-label">{{ __('dashboard.groups.group-schedule.index.delivery_mode') }}</label>
                        <select name="delivery_mode" class="form-select" onchange="this.form.submit()">
                            <option value="">{{ __('dashboard.groups.schedules.index.all_modes') }}</option>
                            <option value="online" {{ request('delivery_mode') == 'online' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.schedules.index.online') }}
                            </option>
                            <option value="offline" {{ request('delivery_mode') == 'offline' ? 'selected' : '' }}>
                                {{ __('dashboard.groups.schedules.index.offline') }}
                            </option>
                        </select>  
                    </div>
                    

                </x-table-filter>

                <div class="table-responsive">
                    <table class="table card-table table-vcenter text-nowrap datatable">
                        <thead>
                            <tr>
                                <th>{{ __('dashboard.groups.schedules.index.group') }}</th>
                                <th>{{ __('dashboard.groups.schedules.index.day') }}</th>
                                <th>{{ __('dashboard.groups.schedules.index.time') }}</th>
                                <th>{{ __('dashboard.groups.schedules.index.duration') }}</th>
                                <th>{{ __('dashboard.groups.schedules.index.location') }}</th>
                                <th class="w-1"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($schedules as $schedule)
                                <tr>
                                    <td>
                                        <div>
                                            <div class="font-weight-medium">
                                                {{ $schedule->group->name ?: $schedule->group->code }}</div>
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
                                                <i class="ti ti-building me-2 text-muted"></i>
                                                <span>{{ $schedule->room }}</span>
                                            </div>
                                        @endif
                                        @if($schedule->online_link)
                                            <div class="d-flex align-items-center">
                                                <i class="ti ti-world me-2 text-muted"></i>
                                                <a href="{{ $schedule->online_link }}"
                                                    target="_blank">{{ __('dashboard.groups.schedules.index.online') }}</a>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-list flex-nowrap">
                                            <a href="{{ route('dashboard.group-schedules.show', $schedule->id) }}"
                                                class="btn btn-sm btn-outline-primary"
                                                title="{{ __('dashboard.groups.schedules.index.view') }}">
                                                <i class="ti ti-eye me-1"></i>
                                                <span>{{ __('dashboard.groups.schedules.index.view') }}</span>
                                            </a>
                                            <a href="{{ route('dashboard.group-schedules.edit', $schedule->id) }}"
                                                class="btn btn-sm btn-outline-secondary"
                                                title="{{ __('dashboard.groups.schedules.index.edit') }}">
                                                <i class="ti ti-edit me-1"></i>
                                                <span>{{ __('dashboard.groups.schedules.index.edit') }}</span>
                                            </a>
                                            <form action="{{ route('dashboard.group-schedules.destroy', $schedule->id) }}"
                                                method="POST" class="d-inline" id="delete-form-{{ $schedule->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                    title="{{ __('dashboard.groups.schedules.index.delete') }}"
                                                    onclick="confirmDelete(event, '{{ $schedule->id }}')">
                                                    <i class="ti ti-trash me-1"></i>
                                                    <span>{{ __('dashboard.groups.schedules.index.delete') }}</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="ti ti-calendar-off display-4 text-muted"></i>
                                        <p class="mt-2 text-muted">
                                            {{ __('dashboard.groups.schedules.index.no_schedules_found') }}</p>
                                        <a href="{{ route('dashboard.group-schedules.create') }}" class="btn btn-primary">
                                            <i
                                                class="ti ti-plus me-2"></i>{{ __('dashboard.groups.schedules.index.add_first_schedule') }}
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <x-pagination :paginator="$schedules" />

            </div>
        </div>
    </div>
@endsection

@push('js')
    <!-- Make sure SweetAlert2 is loaded -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Delete confirmation with SweetAlert2
        function confirmDelete(event, scheduleId) {
            event.preventDefault();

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
                    // Submit the form
                    document.getElementById('delete-form-' + scheduleId).submit();
                }
            });
        }

        // Add AJAX delete functionality for better UX
        document.addEventListener('DOMContentLoaded', function () {
            // Check if we have a success message in the URL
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
        });
    </script>
@endpush