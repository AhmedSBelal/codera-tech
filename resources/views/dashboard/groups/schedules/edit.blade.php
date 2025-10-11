{{-- dashboard.groups.schedules.edit --}}
@extends('layouts.app')

@section('page-title', __('dashboard.groups.schedules.edit.title'))
@section('page-pretitle', __('dashboard.groups.schedules.edit.management'))

@section('page-actions')
    <a href="{{ route('dashboard.group-schedules.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.groups.schedules.edit.back') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.groups.schedules.edit.edit_schedule') }}</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('dashboard.group-schedules.update', $schedule->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="group_id" class="form-label">{{ __('dashboard.groups.schedules.edit.group') }}</label>
                        <select class="form-select" id="group_id" name="group_id" required>
                            <option value="">{{ __('dashboard.groups.schedules.edit.select_group') }}</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}" {{ old('group_id', $schedule->group_id) == $group->id ? 'selected' : '' }}>
                                    {{ $group->name ?: $group->code }}
                                </option>
                            @endforeach
                        </select>
                        @error('group_id')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="day_of_week" class="form-label">{{ __('dashboard.groups.schedules.edit.day_of_week') }}</label>
                        <select class="form-select" id="day_of_week" name="day_of_week" required>
                            <option value="">{{ __('dashboard.groups.schedules.edit.select_day') }}</option>
                            <option value="0" {{ old('day_of_week', $schedule->day_of_week) == '0' ? 'selected' : '' }}>{{ __('dashboard.groups.schedules.edit.sunday') }}</option>
                            <option value="1" {{ old('day_of_week', $schedule->day_of_week) == '1' ? 'selected' : '' }}>{{ __('dashboard.groups.schedules.edit.monday') }}</option>
                            <option value="2" {{ old('day_of_week', $schedule->day_of_week) == '2' ? 'selected' : '' }}>{{ __('dashboard.groups.schedules.edit.tuesday') }}</option>
                            <option value="3" {{ old('day_of_week', $schedule->day_of_week) == '3' ? 'selected' : '' }}>{{ __('dashboard.groups.schedules.edit.wednesday') }}</option>
                            <option value="4" {{ old('day_of_week', $schedule->day_of_week) == '4' ? 'selected' : '' }}>{{ __('dashboard.groups.schedules.edit.thursday') }}</option>
                            <option value="5" {{ old('day_of_week', $schedule->day_of_week) == '5' ? 'selected' : '' }}>{{ __('dashboard.groups.schedules.edit.friday') }}</option>
                            <option value="6" {{ old('day_of_week', $schedule->day_of_week) == '6' ? 'selected' : '' }}>{{ __('dashboard.groups.schedules.edit.saturday') }}</option>
                        </select>
                        @error('day_of_week')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_time" class="form-label">{{ __('dashboard.groups.schedules.edit.start_time') }}</label>
                            <input type="time" class="form-control" id="start_time" name="start_time" value="{{ old('start_time', $schedule->start_time) }}" required>
                            @error('start_time')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_time" class="form-label">{{ __('dashboard.groups.schedules.edit.end_time') }}</label>
                            <input type="time" class="form-control" id="end_time" name="end_time" value="{{ old('end_time', $schedule->end_time) }}" required>
                            @error('end_time')
                                <div class="form-text text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="room" class="form-label">{{ __('dashboard.groups.schedules.edit.room') }}</label>
                        <input type="text" class="form-control" id="room" name="room" value="{{ old('room', $schedule->room) }}" placeholder="{{ __('dashboard.groups.schedules.edit.room_placeholder') }}">
                        @error('room')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="online_link" class="form-label">{{ __('dashboard.groups.schedules.edit.online_link') }}</label>
                        <input type="url" class="form-control" id="online_link" name="online_link" value="{{ old('online_link', $schedule->online_link) }}" placeholder="{{ __('dashboard.groups.schedules.edit.online_link_placeholder') }}">
                        @error('online_link')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('dashboard.group-schedules.index') }}" class="btn btn-secondary me-2">
                            {{ __('dashboard.groups.schedules.edit.cancel') }}
                        </a>
                        <button type="submit" class="btn btn-primary">
                            {{ __('dashboard.groups.schedules.edit.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.groups.schedules.edit.help') }}</h3>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h5>{{ __('dashboard.groups.schedules.edit.delivery_mode_note') }}</h5>
                    <p class="text-muted">{{ __('dashboard.groups.schedules.edit.delivery_mode_description') }}</p>
                </div>
                
                <div class="mb-3">
                    <h5>{{ __('dashboard.groups.schedules.edit.time_conflict_note') }}</h5>
                    <p class="text-muted">{{ __('dashboard.groups.schedules.edit.time_conflict_description') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show/hide room and online_link fields based on group delivery mode
    const groupSelect = document.getElementById('group_id');
    const roomField = document.getElementById('room').closest('.mb-3');
    const onlineLinkField = document.getElementById('online_link').closest('.mb-3');
    
    function updateDeliveryModeFields() {
        const groupId = groupSelect.value;
        if (groupId) {
            fetch(`/api/groups/${groupId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.delivery_mode === 'online') {
                        roomField.style.display = 'none';
                        onlineLinkField.style.display = 'block';
                        document.getElementById('online_link').setAttribute('required', 'required');
                        document.getElementById('room').removeAttribute('required');
                    } else if (data.delivery_mode === 'offline') {
                        roomField.style.display = 'block';
                        onlineLinkField.style.display = 'none';
                        document.getElementById('room').setAttribute('required', 'required');
                        document.getElementById('online_link').removeAttribute('required');
                    } else {
                        roomField.style.display = 'block';
                        onlineLinkField.style.display = 'block';
                        document.getElementById('room').removeAttribute('required');
                        document.getElementById('online_link').removeAttribute('required');
                    }
                });
        } else {
            roomField.style.display = 'block';
            onlineLinkField.style.display = 'block';
            document.getElementById('room').removeAttribute('required');
            document.getElementById('online_link').removeAttribute('required');
        }
    }
    
    groupSelect.addEventListener('change', updateDeliveryModeFields);
    // Initialize on page load
    updateDeliveryModeFields();
});
</script>
@endpush