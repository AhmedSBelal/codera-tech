{{-- dashboard.groups.show --}}
@extends('layouts.app')

@section('page-title', $group->name ?: $group->code)
@section('page-pretitle', __('dashboard.groups.show.groups'))
@section('page-title', $group->name ?: $group->code)

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.groups.edit', $group->id) }}" class="btn btn-primary">
        <i class="ti ti-edit me-2"></i>{{ __('dashboard.groups.show.edit_group') }}
    </a>
    <div class="dropdown page-actions-dropdown">
        <button class="btn dropdown-toggle align-text-top" onclick="toggleDropdown('actions-dropdown')">{{ __('dashboard.groups.show.actions') }}</button>
        <div class="dropdown-menu" id="actions-dropdown">
            <a href="{{ route('dashboard.groups.members', $group->id) }}" class="dropdown-item">
                <i class="ti ti-users me-2"></i>{{ __('dashboard.groups.show.view_members') }}
            </a>
            <a href="{{ route('dashboard.groups.schedules', $group->id) }}" class="dropdown-item">
                <i class="ti ti-calendar me-2"></i>{{ __('dashboard.groups.show.view_schedules') }}
            </a>
            <div class="dropdown-divider"></div>
            <form action="{{ route('dashboard.groups.toggle-status', $group->id) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="dropdown-item">
                    <i class="ti ti-toggle-{{ $group->status == 'active' ? 'off' : 'on' }} me-2"></i>
                    {{ $group->status == 'active' ? __('dashboard.groups.show.deactivate') : __('dashboard.groups.show.activate') }}
                </button>
            </form>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item text-danger" href="#" onclick="confirmDelete('{{ route('dashboard.groups.destroy', $group->id) }}')">
                <i class="ti ti-trash me-2"></i>{{ __('dashboard.groups.show.delete_group') }}
            </a>
        </div>
    </div>
    <a href="{{ route('dashboard.groups.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.groups.show.back_to_groups') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <!-- Group Header Card -->
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-xl me-4" style="background-image: url({{ asset('defaults/images/group-placeholder.jpg') }})"></div>
                            <div>
                                <h2 class="mb-1">{{ $group->name }}</h2>
                                <p class="text-muted mb-2">{{ $group->getTranslation('description', app()->getLocale()) }}</p>
                                <div class="d-flex gap-2">
                                    <span class="badge 
                                        @if($group->status == 'active') bg-green @elseif($group->status == 'planned') bg-blue @elseif($group->status == 'completed') bg-teal @elseif($group->status == 'cancelled') bg-red @else bg-orange @endif">
                                        {{ $group->status_label }}
                                    </span>
                                    <span class="badge 
                                        @if($group->delivery_mode == 'online') bg-blue @elseif($group->delivery_mode == 'offline') bg-orange @else bg-purple @endif">
                                        <i class="ti ti-{{ $group->delivery_mode == 'online' ? 'world' : ($group->delivery_mode == 'offline' ? 'building' : 'device-laptop') }} me-1"></i>
                                        {{ $group->delivery_mode_label }}
                                    </span>
                                    <span class="badge bg-azure">
                                        <i class="ti ti-hash me-1"></i>{{ $group->code }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="d-flex flex-column align-items-md-end">
                            <div class="d-flex gap-2 mb-3">
                                <a href="{{ route('dashboard.groups.members', $group->id) }}" class="btn btn-primary">
                                    <i class="ti ti-users me-1"></i>{{ __('dashboard.groups.show.manage_members') }}
                                </a>
                                <a href="{{ route('dashboard.groups.schedules', $group->id) }}" class="btn btn-outline-primary">
                                    <i class="ti ti-calendar me-1"></i>{{ __('dashboard.groups.show.manage_schedules') }}
                                </a>
                            </div>
                            <button type="button" class="btn btn-outline-secondary" onclick="enrollStudent()">
                                <i class="ti ti-user-plus me-1"></i>{{ __('dashboard.groups.show.enroll_student') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="text-truncate">{{ __('dashboard.groups.show.active_members') }}</div>
                        <div class="h1 mb-0">{{ $group->activeMembers()->count() }}</div>
                    </div>
                    <div class="ms-3">
                        <div class="avatar avatar-md bg-blue-lt">
                            <i class="ti ti-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="text-truncate">{{ __('dashboard.groups.show.available_spots') }}</div>
                        <div class="h1 mb-1">{{ $group->capacity_remaining }}</div>
                    </div>
                    <div class="ms-3">
                        <div class="avatar avatar-md bg-green-lt">
                            <i class="ti ti-user-plus"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="progress progress-sm">
                        <div class="progress-bar bg-primary" style="width: {{ ($group->activeMembers()->count() / $group->capacity) * 100 }}%"></div>
                    </div>
                    <div class="text-muted mt-1">{{ __('dashboard.groups.show.capacity_usage') }}: {{ round(($group->activeMembers()->count() / $group->capacity) * 100) }}%</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <div class="avatar avatar-md bg-orange-lt">
                            <i class="ti ti-book"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="text-truncate">{{ __('dashboard.groups.show.course') }}</div>
                        <div class="text-truncate fw-bold" title="{{ $group->course->getTranslation('title', app()->getLocale()) }}">
                            {{ Str::limit($group->course->getTranslation('title', app()->getLocale()), 30) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <div class="avatar avatar-md bg-purple-lt">
                            <i class="ti ti-user"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="text-truncate">{{ __('dashboard.groups.show.instructor') }}</div>
                        <div class="text-truncate fw-bold" title="@if($group->instructor){{ $group->instructor->name }}@else{{ __('dashboard.groups.show.not_assigned') }}@endif">
                            @if($group->instructor)
                                {{ Str::limit($group->instructor->name, 25) }}
                            @else
                                {{ __('dashboard.groups.show.not_assigned') }}
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Group Details Tabs -->
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs">
                    <li class="nav-item">
                        <a href="#overview-tab" class="nav-link active" onclick="showTab('overview-tab')">
                            <i class="ti ti-info-circle me-2"></i>{{ __('dashboard.groups.show.overview') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#members-tab" class="nav-link" onclick="showTab('members-tab')">
                            <i class="ti ti-users me-2"></i>{{ __('dashboard.groups.show.members') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#schedules-tab" class="nav-link" onclick="showTab('schedules-tab')">
                            <i class="ti ti-calendar me-2"></i>{{ __('dashboard.groups.show.schedules') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#materials-tab" class="nav-link" onclick="showTab('materials-tab')">
                            <i class="ti ti-file-text me-2"></i>{{ __('dashboard.groups.show.materials') }}
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <!-- Overview Tab -->
                    <div class="tab-pane active show" id="overview-tab">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="mb-3">{{ __('dashboard.groups.show.basic_information') }}</h4>
                                <div class="table-responsive">
                                    <table class="table table-vcenter">
                                        <tbody>
                                            <tr>
                                                <td class="w-50">{{ __('dashboard.groups.show.group_code') }}</td>
                                                <td class="text-break">{{ $group->code }}</td>
                                            </tr>
                                            <tr>
                                                <td>{{ __('dashboard.groups.show.branch') }}</td>
                                                <td>{{ $group->branch->name }}</td>
                                            </tr>
                                            <tr>
                                                <td>{{ __('dashboard.groups.show.capacity') }}</td>
                                                <td>{{ $group->activeMembers()->count() }}/{{ $group->capacity }}</td>
                                            </tr>
                                            <tr>
                                                <td>{{ __('dashboard.groups.show.start_date') }}</td>
                                                <td>{{ $group->start_date->format('Y-m-d') }}</td>
                                            </tr>
                                            <tr>
                                                <td>{{ __('dashboard.groups.show.end_date') }}</td>
                                                <td>
                                                    @if($group->end_date)
                                                        {{ $group->end_date->format('Y-m-d') }}
                                                    @else
                                                        {{ __('dashboard.groups.show.not_set') }}
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h4 class="mb-3">{{ __('dashboard.groups.show.next_schedule') }}</h4>
                                @php
                                    $nextSchedule = $group->getNextSchedule();
                                @endphp
                                @if($nextSchedule)
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="fw-bold">{{ $nextSchedule->day_name }}</div>
                                                    <div class="text-muted">{{ $nextSchedule->time_range }}</div>
                                                    @if($nextSchedule->room)
                                                        <div class="text-muted">{{ __('dashboard.groups.show.room') }}: {{ $nextSchedule->room }}</div>
                                                    @endif
                                                    @if($nextSchedule->online_link)
                                                        <div class="text-muted">{{ __('dashboard.groups.show.online') }}</div>
                                                    @endif
                                                </div>
                                                <i class="ti ti-calendar-event text-muted ms-3"></i>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <i class="ti ti-calendar-off display-4 text-muted"></i>
                                            <p class="mt-2 text-muted">{{ __('dashboard.groups.show.no_upcoming_schedule') }}</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- Members Tab -->
                    <div class="tab-pane" id="members-tab">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="m-0">{{ __('dashboard.groups.show.group_members') }}</h4>
                            <button type="button" class="btn btn-primary btn-sm" onclick="enrollStudent()">
                                <i class="ti ti-user-plus me-1"></i>{{ __('dashboard.groups.show.enroll_student') }}
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-vcenter">
                                <thead>
                                    <tr>
                                        <th>{{ __('dashboard.groups.show.student_name') }}</th>
                                        <th>{{ __('dashboard.groups.show.status') }}</th>
                                        <th>{{ __('dashboard.groups.show.joined_at') }}</th>
                                        <th class="w-1"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($group->activeMembers as $member)
                                        <tr>
                                            <td>
                                                <div class="d-flex py-1 align-items-center">
                                                    <span class="avatar me-2" style="background-image: url({{ asset('defaults/images/student-placeholder.jpg') }})"></span>
                                                    <div>{{ $member->student->name ?? '-' }}</div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-green">{{ $member->status_label ?? '-' }}</span>
                                            </td>
                                            <td>{{ $member->joined_at->format('Y-m-d') ?? '-' }}</td>
                                            <td>
                                                <div class="btn-list flex-nowrap">
                                                    <a href="{{ route('dashboard.group-members.show', $member->id) }}" 
                                                    class="btn btn-sm btn-outline-primary"
                                                    title="{{ __('dashboard.groups.show.view_member_details') }}"
                                                    data-bs-toggle="tooltip" 
                                                    data-bs-placement="top">
                                                        <i class="ti ti-eye me-1"></i>
                                                        {{ __('dashboard.groups.show.view') }}
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-4">
                                                <i class="ti ti-users display-4 text-muted"></i>
                                                <p class="mt-2 text-muted">{{ __('dashboard.groups.show.no_members') }}</p>
                                                <button type="button" class="btn btn-primary" onclick="enrollStudent()">
                                                    <i class="ti ti-user-plus me-2"></i>{{ __('dashboard.groups.show.enroll_first_student') }}
                                                </button>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if($group->activeMembers()->count() > 5)
                            <div class="text-center mt-3">
                                <a href="{{ route('dashboard.groups.members', $group->id) }}" class="btn btn-outline-primary">
                                    {{ __('dashboard.groups.show.view_all_members') }}
                                </a>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Schedules Tab -->
                    <div class="tab-pane" id="schedules-tab">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="m-0">{{ __('dashboard.groups.show.group_schedules') }}</h4>
                            <a href="{{ route('dashboard.groups.schedules', $group->id) }}" class="btn btn-primary btn-sm">
                                <i class="ti ti-calendar-plus me-1"></i>{{ __('dashboard.groups.show.manage_schedules') }}
                            </a>
                        </div>
                        @php
                            $schedules = $group->schedules()->orderBy('day_of_week')->get();
                        @endphp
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
                                                        <i class="ti ti-building me-2 text-muted"></i>
                                                        <span>{{ __('dashboard.groups.show.room') }}: {{ $schedule->room }}</span>
                                                    </div>
                                                @endif
                                                @if($schedule->online_link)
                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="ti ti-world me-2 text-muted"></i>
                                                        <a href="{{ $schedule->online_link }}" target="_blank">{{ __('dashboard.groups.show.online_link') }}</a>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <i class="ti ti-calendar-off display-1 text-muted"></i>
                                <p class="mt-2 text-muted">{{ __('dashboard.groups.show.no_schedules') }}</p>
                                <a href="{{ route('dashboard.groups.schedules', $group->id) }}" class="btn btn-primary">
                                    <i class="ti ti-calendar-plus me-2"></i>{{ __('dashboard.groups.show.add_first_schedule') }}
                                </a>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Materials Tab -->
                    <div class="tab-pane" id="materials-tab">
                        <h4 class="mb-3">{{ __('dashboard.groups.show.notes_and_materials') }}</h4>
                        @if($group->getTranslation('notes', app()->getLocale()) || $group->getTranslation('materials', app()->getLocale()))
                            @if($group->getTranslation('notes', app()->getLocale()))
                                <div class="mb-4">
                                    <h5>{{ __('dashboard.groups.show.notes') }}</h5>
                                    <div class="card">
                                        <div class="card-body">
                                            <p>{{ $group->getTranslation('notes', app()->getLocale()) }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            @if($group->getTranslation('materials', app()->getLocale()))
                                <div class="mb-4">
                                    <h5>{{ __('dashboard.groups.show.materials') }}</h5>
                                    <div class="card">
                                        <div class="card-body">
                                            <p>{{ $group->getTranslation('materials', app()->getLocale()) }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @else
                            <div class="text-center py-8">
                                <i class="ti ti-file-off display-1 text-muted"></i>
                                <p class="mt-2 text-muted">{{ __('dashboard.groups.show.no_materials') }}</p>
                                <a href="{{ route('dashboard.groups.edit', $group->id) }}" class="btn btn-primary">
                                    <i class="ti ti-edit me-2"></i>{{ __('dashboard.groups.show.add_materials') }}
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Enroll Student Modal -->
<div class="modal fade" id="enrollStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('dashboard.groups.show.enroll_student') }}</h5>
                <button type="button" class="btn-close" onclick="closeModal()"></button>
            </div>
            <form action="{{ route('dashboard.groups.enroll', $group->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="student_id" class="form-label">{{ __('dashboard.groups.show.select_student') }}</label>
                        <select class="form-select" id="student_id" name="student_id" required>
                            <option value="">{{ __('dashboard.groups.show.choose_student') }}</option>
                            @php
                                $enrolledStudentIds = $group->members()->pluck('student_id')->toArray();
                                $availableStudents = \App\Models\Student::whereNotIn('id', $enrolledStudentIds)->get();
                            @endphp
                            @foreach($availableStudents as $student)
                                <option value="{{ $student->id }}">{{ $student->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">{{ __('dashboard.groups.show.status') }}</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active">{{ __('dashboard.groups.show.active') }}</option>
                            <option value="suspended">{{ __('dashboard.groups.show.suspended') }}</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">{{ __('dashboard.groups.show.cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('dashboard.groups.show.enroll') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
// Tab functionality
function showTab(tabId) {
    // Prevent default link behavior
    event.preventDefault();
    
    // Hide all tabs
    const tabs = document.querySelectorAll('.tab-pane');
    tabs.forEach(tab => {
        tab.classList.remove('active', 'show');
    });
    
    // Remove active class from all nav links
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.classList.remove('active');
    });
    
    // Show selected tab
    const selectedTab = document.getElementById(tabId);
    if (selectedTab) {
        selectedTab.classList.add('active', 'show');
    }
    
    // Add active class to clicked nav link
    event.target.classList.add('active');
}

// Dropdown functionality - specific to page actions dropdown
function toggleDropdown(dropdownId) {
    const dropdown = document.getElementById(dropdownId);
    
    // Close all other page-actions dropdowns
    const pageActionsDropdowns = document.querySelectorAll('.page-actions-dropdown .dropdown-menu');
    pageActionsDropdowns.forEach(d => {
        if (d.id !== dropdownId) {
            d.style.display = 'none';
        }
    });
    
    // Toggle current dropdown
    if (dropdown.style.display === 'block') {
        dropdown.style.display = 'none';
    } else {
        dropdown.style.display = 'block';
    }
    
    // Stop event propagation to prevent conflicts
    event.stopPropagation();
}

// Close dropdowns when clicking outside - only for page-actions dropdowns
document.addEventListener('click', function(event) {
    // Check if click is outside any page-actions dropdown
    const isClickInsidePageActions = event.target.closest('.page-actions-dropdown');
    
    if (!isClickInsidePageActions) {
        const pageActionsDropdowns = document.querySelectorAll('.page-actions-dropdown .dropdown-menu');
        pageActionsDropdowns.forEach(dropdown => {
            dropdown.style.display = 'none';
        });
    }
});

// Delete confirmation
function confirmDelete(url) {
    if (confirm('{{ __("dashboard.groups.show.delete_confirm") }}')) {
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
}

// Modal functionality
function enrollStudent() {
    const modal = document.getElementById('enrollStudentModal');
    
    // Show the modal
    modal.style.display = 'block';
    modal.classList.add('show');
    document.body.classList.add('modal-open');
    
    // Create backdrop
    let backdrop = document.createElement('div');
    backdrop.className = 'modal-backdrop fade show';
    backdrop.id = 'modal-backdrop';
    document.body.appendChild(backdrop);
    
    // Handle backdrop click
    backdrop.onclick = function() {
        closeModal();
    };
}

// Close modal function
function closeModal() {
    const modal = document.getElementById('enrollStudentModal');
    const backdrop = document.getElementById('modal-backdrop');
    
    modal.style.display = 'none';
    modal.classList.remove('show');
    document.body.classList.remove('modal-open');
    
    if (backdrop) {
        backdrop.remove();
    }
}

// Initialize with overview tab
document.addEventListener('DOMContentLoaded', function() {
    // Overview tab is already active by default
});
</script>
@endpush