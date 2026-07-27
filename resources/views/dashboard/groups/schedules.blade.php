{{-- resources/views/dashboard/groups/schedules.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.groups.schedules.group_schedules'))
@section('page-pretitle', __('dashboard.groups.schedules.groups'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    @can(\App\Enums\Permission::CREATE_GROUP_SCHEDULES->value)
        <button type="button" class="btn btn-primary" onclick="addSchedule()">
            <x-icon name="plus" class="icon me-2" />
            {{ __('dashboard.groups.schedules.add_schedule') }}
        </button>
    @endcan
    <a href="{{ route('dashboard.groups.show', $group->id) }}" class="btn btn-secondary">
        <x-icon name="arrow-left" class="icon me-2" />
        {{ __('dashboard.groups.schedules.back_to_group') }}
    </a>
@endsection

@section('content')
    <div class="row row-deck row-cards">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.groups.schedules.schedules_for') }}:
                        {{ $group->name ?: $group->code }}</h3>
                </div>
                <div class="card-body">
                    @if($schedules->count() > 0)
                        <div class="timeline timeline-simplify">
                            @foreach($schedules as $schedule)
                                <div class="timeline-item">
                                    <div class="timeline-point timeline-point-primary"></div>
                                    <div class="timeline-content">
                                        <div class="timeline-time">{{ $schedule->day_name }}</div>
                                        <div class="timeline-title">{{ $schedule->time_range }}</div>
                                        <div class="timeline-body">
                                            @if($schedule->room)
                                                <div class="d-flex align-items-center mb-2">
                                                    <x-icon name="building" class="icon me-2 text-muted" />
                                                    <span>{{ __('dashboard.groups.schedules.room') }}: {{ $schedule->room }}</span>
                                                </div>
                                            @endif
                                            @if($schedule->online_link)
                                                <div class="d-flex align-items-center mb-2">
                                                    <x-icon name="world" class="icon me-2 text-muted" />
                                                    <a href="{{ $schedule->online_link }}"
                                                        target="_blank">{{ __('dashboard.groups.schedules.online_link') }}</a>
                                                </div>
                                            @endif
                                            <div class="d-flex align-items-center">
                                                <x-icon name="clock" class="icon me-2 text-muted" />
                                                <span>{{ __('dashboard.groups.schedules.duration') }}:
                                                    {{ $schedule->duration_in_minutes }}
                                                    {{ __('dashboard.groups.schedules.minutes') }}</span>
                                            </div>
                                        </div>
                                        <div class="timeline-footer">
                                            <div class="btn-list">
                                                @can(\App\Enums\Permission::EDIT_GROUP_SCHEDULES->value)
                                                    <button type="button" class="btn btn-sm"
                                                        onclick="editSchedule({{ $schedule->id }})">
                                                        <x-icon name="edit" class="icon me-1" />
                                                        {{ __('dashboard.groups.schedules.edit1') }}
                                                    </button>
                                                @endcan

                                                @can(\App\Enums\Permission::DELETE_GROUP_SCHEDULES->value)
                                                    <form action="{{ route('dashboard.group-schedules.destroy', $schedule->id) }}"
                                                        method="POST" class="d-inline" id="delete-form-{{ $schedule->id }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-sm btn-danger"
                                                            onclick="confirmDelete(event, '{{ $schedule->id }}')">
                                                            <x-icon name="trash" class="icon me-1" />
                                                            {{ __('dashboard.groups.schedules.delete') }}
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <x-icon name="calendar-off" class="icon icon-4x text-muted" style="width:96px;height:96px" />
                            <p class="mt-2 text-muted">{{ __('dashboard.groups.schedules.no_schedules_found') }}</p>
                            @can(\App\Enums\Permission::CREATE_GROUP_SCHEDULES->value)
                                <button type="button" class="btn btn-primary" onclick="addSchedule()">
                                    <x-icon name="plus" class="icon me-2" />
                                    {{ __('dashboard.groups.schedules.add_first_schedule') }}
                                </button>
                            @endcan
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @canany([\App\Enums\Permission::CREATE_GROUP_SCHEDULES->value, \App\Enums\Permission::EDIT_GROUP_SCHEDULES->value])
        <div class="modal fade" id="scheduleModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="scheduleModalTitle">{{ __('dashboard.groups.schedules.add_schedule') }}</h5>
                        <button type="button" class="btn-close" onclick="closeModal()"></button>
                    </div>
                    <form id="scheduleForm" method="POST">
                        @csrf
                        <div class="modal-body">
                            <input type="hidden" id="schedule_id" name="schedule_id">
                            <input type="hidden" name="group_id" value="{{ $group->id }}">

                            <div class="mb-3">
                                <label for="day_of_week"
                                    class="form-label">{{ __('dashboard.groups.schedules.day_of_week') }}</label>
                                <select class="form-select" id="day_of_week" name="day_of_week" required>
                                    <option value="">{{ __('dashboard.groups.schedules.select_day') }}</option>
                                    <option value="0">{{ __('dashboard.groups.schedules.sunday') }}</option>
                                    <option value="1">{{ __('dashboard.groups.schedules.monday') }}</option>
                                    <option value="2">{{ __('dashboard.groups.schedules.tuesday') }}</option>
                                    <option value="3">{{ __('dashboard.groups.schedules.wednesday') }}</option>
                                    <option value="4">{{ __('dashboard.groups.schedules.thursday') }}</option>
                                    <option value="5">{{ __('dashboard.groups.schedules.friday') }}</option>
                                    <option value="6">{{ __('dashboard.groups.schedules.saturday') }}</option>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="start_time"
                                        class="form-label">{{ __('dashboard.groups.schedules.start_time') }}</label>
                                    <input type="time" class="form-control" id="start_time" name="start_time" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="end_time"
                                        class="form-label">{{ __('dashboard.groups.schedules.end_time') }}</label>
                                    <input type="time" class="form-control" id="end_time" name="end_time" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="room" class="form-label">{{ __('dashboard.groups.schedules.room') }}</label>
                                <input type="text" class="form-control" id="room" name="room"
                                    placeholder="{{ __('dashboard.groups.schedules.room_placeholder') }}">
                            </div>

                            <div class="mb-3">
                                <label for="online_link"
                                    class="form-label">{{ __('dashboard.groups.schedules.online_link') }}</label>
                                <input type="url" class="form-control" id="online_link" name="online_link"
                                    placeholder="{{ __('dashboard.groups.schedules.online_link_placeholder') }}">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                onclick="closeModal()">{{ __('dashboard.groups.schedules.cancel') }}</button>
                            <button type="submit" class="btn btn-primary">{{ __('dashboard.groups.schedules.save') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endcanany
@endsection

@push('js')
    <script>
        const storeUrl = '{{ route("dashboard.group-schedules.store") }}';
        const updateUrlTemplate = '{{ route("dashboard.group-schedules.update", ":id") }}';
        const getScheduleUrlTemplate = '{{ route("dashboard.group-schedules.show", ":id") }}';

        function addSchedule() {
            document.getElementById('scheduleModalTitle').textContent = '{{ __("dashboard.groups.schedules.add_schedule") }}';
            document.getElementById('scheduleForm').action = storeUrl;
            document.getElementById('scheduleForm').reset();
            document.getElementById('schedule_id').value = '';

            const methodField = document.getElementById('_method');
            if (methodField) methodField.remove();

            showModal();
        }

        function editSchedule(id) {
            document.getElementById('scheduleModalTitle').textContent = '{{ __("dashboard.groups.schedules.edit_schedule") }}';
            document.getElementById('scheduleForm').action = updateUrlTemplate.replace(':id', id);
            document.getElementById('schedule_id').value = id;

            let methodField = document.getElementById('_method');
            if (!methodField) {
                methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.id = '_method';
                methodField.value = 'PUT';
                document.getElementById('scheduleForm').appendChild(methodField);
            } else {
                methodField.value = 'PUT';
            }

            const url = getScheduleUrlTemplate.replace(':id', id);
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch(url, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                }
            })
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    return response.json();
                })
                .then(data => {
                    document.getElementById('day_of_week').value = data.data.day_of_week;
                    document.getElementById('start_time').value = data.data.start_time;
                    document.getElementById('end_time').value = data.data.end_time;
                    document.getElementById('room').value = data.data.room || '';
                    document.getElementById('online_link').value = data.data.online_link || '';
                    showModal();
                })
                .catch(error => {
                    console.error('Error fetching schedule data:', error);
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load schedule data. Please try again.' });
                });
        }

        function confirmDelete(event, scheduleId) {
            event.preventDefault();
            Swal.fire({
                title: '{{ __("dashboard.groups.schedules.delete_confirm_title") }}',
                text: '{{ __("dashboard.groups.schedules.delete_confirm") }}',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: '{{ __("dashboard.groups.schedules.delete_confirm_button") }}',
                cancelButtonText: '{{ __("dashboard.groups.schedules.cancel") }}'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + scheduleId).submit();
                }
            });
        }

        function showModal() {
            const modal = document.getElementById('scheduleModal');
            modal.style.display = 'block';
            modal.classList.add('show');
            document.body.classList.add('modal-open');

            let backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fade show';
            backdrop.id = 'modal-backdrop';
            document.body.appendChild(backdrop);
            backdrop.onclick = closeModal;
        }

        function closeModal() {
            const modal = document.getElementById('scheduleModal');
            const backdrop = document.getElementById('modal-backdrop');
            modal.style.display = 'none';
            modal.classList.remove('show');
            document.body.classList.remove('modal-open');
            if (backdrop) backdrop.remove();
        }

        document.getElementById('scheduleForm')?.addEventListener('submit', function (e) {
            e.preventDefault();

            const startTime = document.getElementById('start_time').value;
            const endTime = document.getElementById('end_time').value;

            if (startTime >= endTime) {
                Swal.fire({
                    icon: 'error',
                    title: '{{ __("dashboard.groups.schedules.time_error") }}',
                    text: '{{ __("dashboard.groups.schedules.end_time_after_start") }}'
                });
                return;
            }

            const formData = new FormData(this);
            const formAction = this.action;

            Swal.fire({
                title: 'Please wait...',
                html: 'Saving schedule data',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            fetch(formAction, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(data => { throw new Error(data.message || 'An error occurred'); });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success', title: 'Success', text: data.message,
                            timer: 1500, showConfirmButton: false
                        }).then(() => {
                            closeModal();
                            window.location.reload();
                        });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: data.message || 'An error occurred' });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({ icon: 'error', title: 'Error', text: error.message || 'An error occurred while saving the schedule' });
                });
        });
    </script>
@endpush