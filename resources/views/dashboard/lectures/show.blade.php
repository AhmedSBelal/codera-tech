{{-- dashboard.lectures.show --}}
@extends('layouts.app')

@section('page-title', __('dashboard.lectures.show.lecture_details'))
@section('page-pretitle', __('dashboard.lectures.show.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.lectures.edit', $lecture->id) }}" class="btn btn-primary">
        <i class="ti ti-edit me-2"></i>{{ __('dashboard.lectures.show.edit') }}
    </a>
    <div class="dropdown">
        <button class="btn dropdown-toggle" onclick="toggleDropdown()">
            {{ __('dashboard.lectures.show.actions') }}
        </button>
        <div class="dropdown-menu" id="actions-dropdown">
            @if(!$lecture->delivered)
                <form action="{{ route('dashboard.lectures.mark-delivered', $lecture->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="dropdown-item" onclick="return confirmMarkDelivered()">
                        <i class="ti ti-check me-2"></i>{{ __('dashboard.lectures.show.mark_delivered') }}
                    </button>
                </form>
            @endif
            <div class="dropdown-divider"></div>
            <button type="button" class="dropdown-item text-danger" onclick="confirmDelete('{{ $lecture->id }}')">
                <i class="ti ti-trash me-2"></i>{{ __('dashboard.lectures.show.delete') }}
            </button>
        </div>
    </div>
    <a href="{{ route('dashboard.lectures.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.lectures.show.back') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.lectures.show.lecture_information') }}</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4 class="mb-3">{{ __('dashboard.lectures.show.basic_details') }}</h4>
                        <table class="table table-vcenter">
                            <tbody>
                                <tr>
                                    <td class="w-50">{{ __('dashboard.lectures.show.group') }}</td>
                                    <td>
                                        <a href="{{ route('dashboard.groups.show', $lecture->group->id) }}">
                                            {{ $lecture->group->name ?: $lecture->group->code }}
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>{{ __('dashboard.lectures.show.course') }}</td>
                                    <td>{{ $lecture->group->course->title ?? '' }}</td>
                                </tr>
                                <tr>
                                    <td>{{ __('dashboard.lectures.show.lecture_number') }}</td>
                                    <td>{{ __('dashboard.lectures.show.lecture') }} {{ $lecture->lecture_number }}</td>
                                </tr>
                                <tr>
                                    <td>{{ __('dashboard.lectures.show.date') }}</td>
                                    <td>{{ $lecture->date->format('l, F d, Y') }}</td>
                                </tr>
                                <tr>
                                    <td>{{ __('dashboard.lectures.show.time') }}</td>
                                    <td>{{ $lecture->time_range }}</td>
                                </tr>
                                <tr>
                                    <td>{{ __('dashboard.lectures.show.duration') }}</td>
                                    <td>{{ $lecture->duration_in_minutes }} {{ __('dashboard.lectures.show.minutes') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h4 class="mb-3">{{ __('dashboard.lectures.show.additional_details') }}</h4>
                        @if($lecture->instructor)
                            <div class="mb-3">
                                <label class="form-label">{{ __('dashboard.lectures.show.instructor') }}</label>
                                <div class="form-control-plaintext">
                                    <div class="d-flex align-items-center">
                                        <span class="avatar avatar-sm me-2" style="background-image: url({{ $lecture->instructor->avatar ?? asset('images/default-avatar.png') }})"></span>
                                        <span>{{ $lecture->instructor->name }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.lectures.show.status') }}</label>
                            <div class="form-control-plaintext">
                                @if($lecture->delivered)
                                    <span class="badge bg-green">{{ __('dashboard.lectures.show.delivered') }}</span>
                                @elseif($lecture->date->isPast())
                                    <span class="badge bg-red">{{ __('dashboard.lectures.show.missed') }}</span>
                                @else
                                    <span class="badge bg-blue">{{ __('dashboard.lectures.show.upcoming') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.lectures.show.created_by') }}</label>
                            <div class="form-control-plaintext">
                                @if($lecture->creator)
                                    {{ $lecture->creator->name }}
                                @else
                                    <span class="text-muted">{{ __('dashboard.lectures.show.system') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">{{ __('dashboard.lectures.show.updated_by') }}</label>
                            <div class="form-control-plaintext">
                                @if($lecture->updater)
                                    {{ $lecture->updater->name }}
                                @else
                                    <span class="text-muted">{{ __('dashboard.lectures.show.never_updated') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                @if($lecture->topics_covered)
                    <div class="mt-4">
                        <h4 class="mb-3">{{ __('dashboard.lectures.show.topics_covered') }}</h4>
                        <div class="card">
                            <div class="card-body">
                                <p>{{ $lecture->topics_covered }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.lectures.show.timeline') }}</h3>
            </div>
            <div class="card-body">
                <div class="timeline timeline-simplify">
                    <div class="timeline-item">
                        <div class="timeline-point timeline-point-primary"></div>
                        <div class="timeline-content">
                            <div class="timeline-time">{{ $lecture->created_at->format('M d, Y H:i') }}</div>
                            <div class="timeline-title">{{ __('dashboard.lectures.show.created') }}</div>
                            @if($lecture->creator)
                                <div class="timeline-body text-muted">{{ __('dashboard.lectures.show.created_by') }} {{ $lecture->creator->name }}</div>
                            @endif
                        </div>
                    </div>
                    @if($lecture->updated_at != $lecture->created_at)
                        <div class="timeline-item">
                            <div class="timeline-point timeline-point-warning"></div>
                            <div class="timeline-content">
                                <div class="timeline-time">{{ $lecture->updated_at->format('M d, Y H:i') }}</div>
                                <div class="timeline-title">{{ __('dashboard.lectures.show.updated') }}</div>
                                @if($lecture->updater)
                                    <div class="timeline-body text-muted">{{ __('dashboard.lectures.show.updated_by') }} {{ $lecture->updater->name }}</div>
                                @endif
                            </div>
                        </div>
                    @endif
                    @if($lecture->delivered)
                        <div class="timeline-item">
                            <div class="timeline-point timeline-point-success"></div>
                            <div class="timeline-content">
                                <div class="timeline-time">{{ $lecture->updated_at->format('M d, Y H:i') }}</div>
                                <div class="timeline-title">{{ __('dashboard.lectures.show.marked_delivered') }}</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
// Store the delete route URL template
const deleteRouteTemplate = '{{ route("dashboard.lectures.destroy", ":id") }}';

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

// Delete confirmation with SweetAlert2
function confirmDelete(lectureId) {
    event.preventDefault();
    
    Swal.fire({
        title: '{{ __("dashboard.lectures.show.delete_confirm_title") }}',
        text: '{{ __("dashboard.lectures.show.delete_confirm") }}',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '{{ __("dashboard.lectures.show.delete") }}',
        cancelButtonText: '{{ __("dashboard.lectures.show.cancel") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            // Create a form and submit it
            const form = document.createElement('form');
            form.method = 'POST';
            // Use the route template and replace the placeholder
            form.action = deleteRouteTemplate.replace(':id', lectureId);
            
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

// Mark as delivered confirmation
function confirmMarkDelivered() {
    return confirm('{{ __("dashboard.lectures.show.mark_delivered_confirm") }}');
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