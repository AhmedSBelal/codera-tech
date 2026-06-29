{{-- dashboard.groups.members --}}
@extends('layouts.app')

@section('page-title', __('dashboard.groups.members.group_members'))
@section('page-pretitle', __('dashboard.groups.members.groups'))
@section('page-title', __('dashboard.groups.members.group_members'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    <button type="button" class="btn btn-primary" onclick="enrollStudent()">
        <i class="ti ti-user-plus me-2"></i>{{ __('dashboard.groups.members.enroll_student') }}
    </button>
    <a href="{{ route('dashboard.groups.show', $group->id) }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.groups.members.back_to_group') }}
    </a>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.groups.members.members_of') }}: {{ $group->name ?: $group->code }}</h3>
                <div class="card-actions">
                    <div class="btn-group">
                        <button type="button" class="btn btn-sm" id="filter-active" onclick="filterMembers('active')">
                            {{ __('dashboard.groups.members.active') }}
                        </button>
                        <button type="button" class="btn btn-sm" id="filter-all" onclick="filterMembers('all')">
                            {{ __('dashboard.groups.members.all') }}
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body border-bottom py-3">
                <div class="d-flex">
                    <div class="text-muted">
                        {{ __('dashboard.groups.members.showing') }} {{ $members->firstItem() }} {{ __('dashboard.groups.members.to') }} {{ $members->lastItem() }} {{ __('dashboard.groups.members.of') }} {{ $members->total() }} {{ __('dashboard.groups.members.members') }}
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                    <thead>
                        <tr>
                            <th>{{ __('dashboard.groups.members.student') }}</th>
                            <th>{{ __('dashboard.groups.members.status') }}</th>
                            <th>{{ __('dashboard.groups.members.joined_at') }}</th>
                            <th>{{ __('dashboard.groups.members.left_at') }}</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $member)
                            <tr data-status="{{ $member->status }}">
                                <td>
                                    <div class="d-flex py-1 align-items-center">
                                        <span class="avatar me-2" style="background-image: url({{ asset('defaults/images/student-placeholder.jpg') }})"></span>
                                        <div class="flex-fill">
                                            <div class="font-weight-medium">{{ $member->student->name ?? '' }}</div>
                                            <div class="text-muted">{{ $member->student->email ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge 
                                        @if($member->status == 'active') bg-green @elseif($member->status == 'left') bg-red @elseif($member->status == 'completed') bg-teal @else bg-orange @endif">
                                        {{ $member->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-muted">{{ $member->joined_at->format('Y-m-d H:i') }}</span>
                                </td>
                                <td>
                                    @if($member->left_at)
                                        <span class="text-muted">{{ $member->left_at->format('Y-m-d H:i') }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-list flex-nowrap">
                                        @if($member->status == 'active')
                                            <form action="{{ route('dashboard.groups.remove-student', [$group->id, $member->student_id]) }}" method="POST" class="d-inline" id="remove-form-{{ $member->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-outline-danger" 
                                                        title="{{ __('dashboard.groups.members.remove') }}"
                                                        onclick="confirmRemove(event, '{{ $member->id }}')">
                                                    <i class="ti ti-user-minus me-1"></i>
                                                    {{ __('dashboard.groups.members.remove') }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="ti ti-users display-4 text-muted"></i>
                                    <p class="mt-2 text-muted">{{ __('dashboard.groups.members.no_members_found') }}</p>
                                    <button type="button" class="btn btn-primary" onclick="enrollStudent()">
                                        <i class="ti ti-user-plus me-2"></i>{{ __('dashboard.groups.members.enroll_first_student') }}
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer d-flex align-items-center">
                <p class="m-0 text-muted">{{ __('dashboard.groups.members.showing') }} <span>{{ $members->firstItem() }}</span> {{ __('dashboard.groups.members.to') }} <span>{{ $members->lastItem() }}</span> {{ __('dashboard.groups.members.of') }} <span>{{ $members->total() }}</span> {{ __('dashboard.groups.members.members') }}</p>
                <ul class="pagination m-0 ms-auto">
                    {{ $members->links() }}
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Enroll Student Modal -->
<div class="modal fade" id="enrollStudentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('dashboard.groups.members.enroll_student') }}</h5>
                <button type="button" class="btn-close" onclick="closeModal()"></button>
            </div>
            <form action="{{ route('dashboard.groups.enroll', $group->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="student_id" class="form-label">{{ __('dashboard.groups.members.select_student') }}</label>
                        <select class="form-select" id="student_id" name="student_id" required>
                            <option value="">{{ __('dashboard.groups.members.choose_student') }}</option>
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
                        <label for="status" class="form-label">{{ __('dashboard.groups.members.status') }}</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active">{{ __('dashboard.groups.members.active') }}</option>
                            <option value="suspended">{{ __('dashboard.groups.members.suspended') }}</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">{{ __('dashboard.groups.members.cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('dashboard.groups.members.enroll') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<!-- Make sure SweetAlert2 is loaded -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Filter members
function filterMembers(status) {
    const rows = document.querySelectorAll('tbody tr[data-status]');
    const activeBtn = document.getElementById('filter-active');
    const allBtn = document.getElementById('filter-all');
    
    if (status === 'active') {
        activeBtn.classList.add('active');
        allBtn.classList.remove('active');
        
        rows.forEach(row => {
            if (row.dataset.status === 'active') {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    } else {
        allBtn.classList.add('active');
        activeBtn.classList.remove('active');
        
        rows.forEach(row => {
            row.style.display = '';
        });
    }
}

// Remove confirmation with SweetAlert2
function confirmRemove(event, memberId) {
    event.preventDefault();
    
    Swal.fire({
        title: '{{ __("dashboard.groups.members.remove_confirm_title") }}',
        text: '{{ __("dashboard.groups.members.remove_confirm") }}',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: '{{ __("dashboard.groups.members.remove_confirm_button") }}',
        cancelButtonText: '{{ __("dashboard.groups.members.cancel") }}'
    }).then((result) => {
        if (result.isConfirmed) {
            // Submit the form
            document.getElementById('remove-form-' + memberId).submit();
        }
    });
}

// Enroll student modal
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

// Initialize with active filter
document.addEventListener('DOMContentLoaded', function() {
    filterMembers('active');
});
</script>
@endpush