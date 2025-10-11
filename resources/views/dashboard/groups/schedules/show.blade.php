{{-- dashboard.groups.schedules.show --}}
@extends('layouts.app')

@section('page-title', __('dashboard.groups.schedules.show.schedule_details'))
@section('page-pretitle', __('dashboard.groups.schedules.show.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.group-schedules.edit', $schedule->id) }}" class="btn btn-primary">
        <i class="ti ti-edit me-2"></i>{{ __('dashboard.groups.schedules.show.edit') }}
    </a>
    <div class="dropdown">
        <button class="btn dropdown-toggle" onclick="toggleDropdown()">
            {{ __('dashboard.groups.schedules.show.actions') }}
        </button>
        <div class="dropdown-menu" id="actions-dropdown">
            <button type="button" class="dropdown-item" onclick="showNextOccurrence()">
                <i class="ti ti-calendar-event me-2"></i>{{ __('dashboard.groups.schedules.show.next_occurrence') }}
            </button>
            <button type="button" class="dropdown-item" onclick="showPreviousOccurrence()">
                <i class="ti ti-calendar me-2"></i>{{ __('dashboard.groups.schedules.show.previous_occurrence') }}
            </button>
            <div class="dropdown-divider"></div>
            <button type="button" class="dropdown-item text-danger" onclick="confirmDelete('{{ $schedule->id }}')">
                <i class="ti ti-trash me-2"></i>{{ __('dashboard.groups.schedules.show.delete') }}
            </button>
        </div>
    </div>
    <a href="{{ route('dashboard.group-schedules.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.groups.schedules.show.back') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.groups.schedules.show.schedule_information') }}</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="mb-3">{{ __('dashboard.groups.schedules.show.basic_details') }}</h4>
                        <table class="table table-vcenter">
                            <tbody>
                                <tr>
                                    <td class="w-50">{{ __('dashboard.groups.schedules.show.group') }}</td>
                                    <td>
                                        <a href="{{ route('dashboard.groups.show', $schedule->group->id) }}">
                                            {{ $schedule->group->name ?: $schedule->group->code }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ __('dashboard.groups.schedules.show.course') }}</td>
                                    <td>{{ $schedule->group->course->title ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td>{{ __('dashboard.groups.schedules.show.day_of_week') }}</td>
                                    <td>{{ __('dashboard.groups.schedules.show.day_' . $schedule->day_of_week) }}</td>
                                </tr>
                                <tr>
                                    <td>{{ __('dashboard.groups.schedules.show.time') }}</td>
                                    <td>{{ $schedule->start_time }} - {{ $schedule->end_time }}</td>
                                </tr>
                                <tr>
                                    <td>{{ __('dashboard.groups.schedules.show.duration') }}</td>
                                    <td>{{ $schedule->duration_in_minutes }} {{ __('dashboard.groups.schedules.show.minutes') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h4 class="mb-3">{{ __('dashboard.groups.schedules.show.location_details') }}</h4>
                        @if($schedule->room)
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.groups.schedules.show.room') }}</label>
                                <div class="form-control-plaintext">
                                    <i class="ti ti-building me-2 text-muted"></i>
                                    {{ $schedule->room }}
                                </div>
                            </div>
                        @endif
                        @if($schedule->online_link)
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.groups.schedules.show.online_link') }}</label>
                                <div class="form-control-plaintext">
                                    <i class="ti ti-world me-2 text-muted"></i>
                                    <a href="{{ $schedule->online_link }}" target="_blank">{{ __('dashboard.groups.schedules.show.join_online') }}</a>
                                </div>
                            </div>
                        @endif
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.groups.schedules.show.delivery_mode') }}</label>
                            <div class="form-control-plaintext">
                                @if($schedule->group->delivery_mode === 'online')
                                    <span class="badge bg-blue">{{ __('dashboard.groups.schedules.show.online') }}</span>
                                @elseif($schedule->group->delivery_mode === 'offline')
                                    <span class="badge bg-orange">{{ __('dashboard.groups.schedules.show.offline') }}</span>
                                @else
                                    <span class="badge bg-purple">{{ __('dashboard.groups.schedules.show.hybrid') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.groups.schedules.show.upcoming_sessions') }}</h3>
            </div>
            <div class="card-body">
                <div id="next-occurrence" class="mb-3">
                    <h5>{{ __('dashboard.groups.schedules.show.next_session') }}</h5>
                    <div class="text-center py-4">
                        <div class="spinner-border spinner-border-sm" role="status">
                            <span class="visually-hidden">{{ __('dashboard.groups.schedules.show.loading') }}</span>
                        </div>
                    </div>
                </div>
                <div id="previous-occurrence" class="mb-3">
                    <h5>{{ __('dashboard.groups.schedules.show.previous_session') }}</h5>
                    <div class="text-center py-4">
                        <div class="spinner-border spinner-border-sm" role="status">
                            <span class="visually-hidden">{{ __('dashboard.groups.schedules.show.loading') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<!-- Make sure SweetAlert2 is loaded -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Store route URLs
const deleteRouteTemplate = '{{ route("dashboard.group-schedules.destroy", ":id") }}';
const nextOccurrenceUrl = '{{ route("dashboard.group-schedules.next-occurrence", $schedule->id) }}';
const previousOccurrenceUrl = '{{ route("dashboard.group-schedules.previous-occurrence", $schedule->id) }}';

// Toggle dropdown without Bootstrap
function toggleDropdown() {
    const dropdown = document.getElementById('actions-dropdown');
    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    const dropdown = document.getElementById('actions-dropdown');
    const button = event.target.closest('.dropdown-toggle');
    
    if (!button && !dropdown.contains(event.target)) {
        dropdown.style.display = 'none';
    }
});

document.addEventListener('DOMContentLoaded', function() {
    // Load next occurrence on page load
    loadNextOccurrence();
    
    // Load previous occurrence on page load
    loadPreviousOccurrence();
});

// Load next occurrence
function loadNextOccurrence() {
    const nextDiv = document.getElementById('next-occurrence');
    nextDiv.innerHTML = `
        <h5>{{ __('dashboard.groups.schedules.show.next_session') }}</h5>
        <div class="text-center py-4">
            <div class="spinner-border spinner-border-sm" role="status">
                <span class="visually-hidden">{{ __('dashboard.groups.schedules.show.loading') }}</span>
            </div>
        </div>
    `;
    
    fetch(nextOccurrenceUrl, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            const date = new Date(data.data.datetime);
            nextDiv.innerHTML = `
                <h5>{{ __('dashboard.groups.schedules.show.next_session') }}</h5>
                <div class="text-center">
                    <div class="h4 mb-1">${date.toLocaleDateString()}</div>
                    <div class="text-muted">${date.toLocaleTimeString()}</div>
                </div>
            `;
        } else {
            nextDiv.innerHTML = `
                <h5>{{ __('dashboard.groups.schedules.show.next_session') }}</h5>
                <div class="text-center text-muted">
                    {{ __('dashboard.groups.schedules.show.no_upcoming_sessions') }}
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error fetching next occurrence:', error);
        nextDiv.innerHTML = `
            <h5>{{ __('dashboard.groups.schedules.show.next_session') }}</h5>
            <div class="text-center text-muted">
                {{ __('dashboard.groups.schedules.show.error_loading') }}
            </div>
        `;
    });
}

// Load previous occurrence
function loadPreviousOccurrence() {
    const prevDiv = document.getElementById('previous-occurrence');
    prevDiv.innerHTML = `
        <h5>{{ __('dashboard.groups.schedules.show.previous_session') }}</h5>
        <div class="text-center py-4">
            <div class="spinner-border spinner-border-sm" role="status">
                <span class="visually-hidden">{{ __('dashboard.groups.schedules.show.loading') }}</span>
            </div>
        </div>
    `;
    
    fetch(previousOccurrenceUrl, {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            const date = new Date(data.data.datetime);
            prevDiv.innerHTML = `
                <h5>{{ __('dashboard.groups.schedules.show.previous_session') }}</h5>
                <div class="text-center">
                    <div class="h4 mb-1">${date.toLocaleDateString()}</div>
                    <div class="text-muted">${date.toLocaleTimeString()}</div>
                </div>
            `;
        } else {
            prevDiv.innerHTML = `
                <h5>{{ __('dashboard.groups.schedules.show.previous_session') }}</h5>
                <div class="text-center text-muted">
                    {{ __('dashboard.groups.schedules.show.no_previous_sessions') }}
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error fetching previous occurrence:', error);
        prevDiv.innerHTML = `
            <h5>{{ __('dashboard.groups.schedules.show.previous_session') }}</h5>
            <div class="text-center text-muted">
                {{ __('dashboard.groups.schedules.show.error_loading') }}
            </div>
        `;
    });
}

// Show next occurrence (for dropdown menu)
function showNextOccurrence() {
    toggleDropdown(); // Close dropdown
    loadNextOccurrence(); // Reload the data
    
    // Scroll to the next occurrence section
    document.getElementById('next-occurrence').scrollIntoView({ 
        behavior: 'smooth', 
        block: 'center' 
    });
}

// Show previous occurrence (for dropdown menu)
function showPreviousOccurrence() {
    toggleDropdown(); // Close dropdown
    loadPreviousOccurrence(); // Reload the data
    
    // Scroll to the previous occurrence section
    document.getElementById('previous-occurrence').scrollIntoView({ 
        behavior: 'smooth', 
        block: 'center' 
    });
}

// Delete confirmation with SweetAlert2
function confirmDelete(scheduleId) {
    event.preventDefault();
    
    Swal.fire({
        title: '{{ __("dashboard.groups.schedules.show.delete_confirm_title") }}',
        text: '{{ __("dashboard.groups.schedules.show.delete_confirm") }}',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '{{ __("dashboard.groups.schedules.show.delete") }}',
        cancelButtonText: '{{ __("dashboard.groups.schedules.show.cancel") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            // Create a form and submit it
            const form = document.createElement('form');
            form.method = 'POST';
            // Use the route template and replace the placeholder
            form.action = deleteRouteTemplate.replace(':id', scheduleId);
            
            // Add CSRF token
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            // Add method field
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            form.appendChild(methodField);
            
            // Submit form
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Check for success/error messages in URL
window.addEventListener('load', function() {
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