{{-- resources/views/dashboard/installments/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('Installments'))
@section('page-pretitle', __('Financial Management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.installments.overdue') }}" class="btn btn-danger me-2">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
      <path d="M12 3c7.2 0 9 1.66 9 5c0 1.97 -1.46 3.5 -3.62 4.46" />
      <path d="M12 3c-7.2 0 -9 1.66 -9 5c0 1.97 1.46 3.5 3.62 4.46" />
      <path d="M12 12v9" />
    </svg>
    {{ __('Overdue Installments') }}
    @if ($overdueCount > 0)
      <span class="badge bg-red ms-1">{{ $overdueCount }}</span>
    @endif
  </a>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">{{ __('Installments List') }}</h3>
        <div class="card-actions">
          <div class="dropdown">
            <a href="#" class="btn-action dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 12m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                <path d="M12 19m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                <path d="M12 5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
              </svg>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
              <a href="{{ route('dashboard.installments.index', ['export' => 'csv']) }}" class="dropdown-item">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                  <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                  <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                </svg>
                {{ __('Export to CSV') }}
              </a>
              <a href="{{ route('dashboard.installments.index', ['export' => 'pdf']) }}" class="dropdown-item">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon dropdown-item-icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                  <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                  <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                </svg>
                {{ __('Export to PDF') }}
              </a>
            </div>
          </div>
        </div>
      </div>
      
      <div class="card-body border-bottom py-3">
        <div class="d-flex">
          <div class="text-muted">
            {{ __('Show') }}
            <div class="mx-2 d-inline-block">
              <select class="form-select form-select-sm" id="perPage">
                <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                <option value="25" {{ request('per_page', 10) == 25 ? 'selected' : '' }}>25</option>
                <option value="50" {{ request('per_page', 10) == 50 ? 'selected' : '' }}>50</option>
                <option value="100" {{ request('per_page', 10) == 100 ? 'selected' : '' }}>100</option>
              </select>
            </div>
            {{ __('entries') }}
          </div>
          <div class="ms-auto text-muted">
            {{ __('Search') }}:
            <div class="ms-2 d-inline-block">
              <input type="text" class="form-control form-control-sm" id="searchInput" value="{{ request('search') }}" placeholder="{{ __('Search...') }}">
            </div>
          </div>
        </div>
      </div>
      
      <div class="card-body border-bottom py-3">
        <div class="row g-2 align-items-center">
          <div class="col-md-3">
            <label class="form-label">{{ __('Status') }}</label>
            <select class="form-select" id="statusFilter">
              <option value="">{{ __('All') }}</option>
              <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>{{ __('Pending') }}</option>
              <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>{{ __('Paid') }}</option>
              <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>{{ __('Overdue') }}</option>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">{{ __('Group') }}</label>
            <select class="form-select" id="groupFilter">
              <option value="">{{ __('All Groups') }}</option>
              @foreach($groups as $group)
                <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>{{ $group->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-label">{{ __('Due Date From') }}</label>
            <input type="date" class="form-control" id="dueDateFrom" value="{{ request('due_date_from') }}">
          </div>
          <div class="col-md-3">
            <label class="form-label">{{ __('Due Date To') }}</label>
            <input type="date" class="form-control" id="dueDateTo" value="{{ request('due_date_to') }}">
          </div>
        </div>
        <div class="row mt-3">
          <div class="col-12">
            <button type="button" id="applyFilters" class="btn btn-primary">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 12l5 5l10 -10" />
              </svg>
              {{ __('Apply Filters') }}
            </button>
            <a href="{{ route('dashboard.installments.index') }}" class="btn btn-secondary">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M18 6l-12 12" />
                <path d="M6 6l12 12" />
              </svg>
              {{ __('Reset') }}
            </a>
          </div>
        </div>
      </div>
      
      <div class="table-responsive">
        <table class="table table-vcenter table-hover">
          <thead>
            <tr>
              <th>{{ __('Student Name') }}</th>
              <th>{{ __('Group') }}</th>
              <th>{{ __('Installment Number') }}</th>
              <th>{{ __('Due Amount') }}</th>
              <th>{{ __('Status') }}</th>
              <th>{{ __('Due Date') }}</th>
              <th>{{ __('Paid Date') }}</th>
              <th class="w-1">{{ __('Actions') }}</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($installments as $installment)
              <tr>
                <td>{{ $installment->groupMember->student->name }}</td>
                <td>{{ $installment->groupMember->group->name }}</td>
                <td>{{ $installment->installment_number }}</td>
                <td>{{ number_format($installment->due_amount, 2) }}</td>
                <td>
                  <span class="badge 
                    @switch($installment->status->value)
                      @case('pending')
                        bg-yellow
                        @break
                      @case('paid')
                        bg-green
                        @break
                      @case('overdue')
                        bg-red
                        @break
                    @endswitch
                  ">
                    {{ $installment->status->label() }}
                  </span>
                </td>
                <td>{{ $installment->due_date ? $installment->due_date->format('Y-m-d') : '-' }}</td>
                <td>{{ $installment->paid_at ? $installment->paid_at->format('Y-m-d') : '-' }}</td>
                <td>
                  <div class="btn-list flex-nowrap">
                    <a href="{{ route('dashboard.installments.show', $installment->id) }}" class="btn btn-icon btn-sm" title="{{ __('View Details') }}">
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                        <path d="M12 3c7.2 0 9 1.66 9 5c0 1.97 -1.46 3.5 -3.62 4.46" />
                        <path d="M12 3c-7.2 0 -9 1.66 -9 5c0 1.97 1.46 3.5 3.62 4.46" />
                        <path d="M12 12v9" />
                      </svg>
                    </a>
                    @if ($installment->status !== 'paid')
                      <button type="button" class="btn btn-icon btn-sm" data-bs-toggle="modal" data-bs-target="#updateStatusModal" data-id="{{ $installment->id }}" data-status="{{ $installment->status }}" title="{{ __('Update Status') }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                          <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                          <path d="M10 12h4" />
                          <path d="M12 10v4" />
                          <path d="M12 3a9 9 0 1 0 9 9" />
                        </svg>
                      </button>
                    @endif
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center py-4">
                  <div class="empty">
                    <div class="empty-img"><img src="{{ asset('tabler/dist/illustrations/undraw-empty.svg') }}" height="128" alt="">
                    </div>
                    <p class="empty-title">{{ __('No installments found') }}</p>
                    <p class="empty-subtitle text-muted">
                      {{ __('Try adjusting your search or filter criteria') }}
                    </p>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      
      <div class="card-footer d-flex align-items-center">
        <p class="m-0 text-muted">
          {{ __('Showing') }} <span>{{ $installments->firstItem() }}</span> {{ __('to') }} <span>{{ $installments->lastItem() }}</span> {{ __('of') }} <span>{{ $installments->total() }}</span> {{ __('entries') }}
        </p>
        <ul class="pagination m-0 ms-auto">
          {{ $installments->links() }}
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- Update Status Modal -->
<div class="modal fade" id="updateStatusModal" tabindex="-1" aria-labelledby="updateStatusModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="updateStatusModalLabel">{{ __('Update Installment Status') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="updateStatusForm" action="#" method="POST">
          @csrf
          @method('PATCH')  <!-- Add this line -->
          <div class="modal-body">
              <input type="hidden" id="installmentId" name="installment_id">
              <div class="mb-3">
                  <label for="status" class="form-label">{{ __('Status') }}</label>
                  <select class="form-select" id="status" name="status" required>
                      <option value="pending">{{ __('Pending') }}</option>
                      <option value="paid">{{ __('Paid') }}</option>
                      <option value="overdue">{{ __('Overdue') }}</option>
                  </select>
              </div>
              <div class="mb-3" id="paidAtField" style="display: none;">
                  <label for="paid_at" class="form-label">{{ __('Paid Date') }}</label>
                  <input type="date" class="form-control" id="paid_at" name="paid_at">
              </div>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
              <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
          </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Handle status filter change
  document.getElementById('statusFilter').addEventListener('change', function() {
    applyFilters();
  });
  
  // Handle group filter change
  document.getElementById('groupFilter').addEventListener('change', function() {
    applyFilters();
  });
  
  // Handle search input
  document.getElementById('searchInput').addEventListener('keyup', function(e) {
    if (e.key === 'Enter') {
      applyFilters();
    }
  });
  
  // Handle per page change
  document.getElementById('perPage').addEventListener('change', function() {
    applyFilters();
  });
  
  // Apply filters button
  document.getElementById('applyFilters').addEventListener('click', function() {
    applyFilters();
  });
  
  // Function to apply filters
  function applyFilters() {
    const status = document.getElementById('statusFilter').value;
    const groupId = document.getElementById('groupFilter').value;
    const search = document.getElementById('searchInput').value;
    const perPage = document.getElementById('perPage').value;
    const dueDateFrom = document.getElementById('dueDateFrom').value;
    const dueDateTo = document.getElementById('dueDateTo').value;
    
    const params = new URLSearchParams();
    
    if (status) params.append('status', status);
    if (groupId) params.append('group_id', groupId);
    if (search) params.append('search', search);
    if (perPage) params.append('per_page', perPage);
    if (dueDateFrom) params.append('due_date_from', dueDateFrom);
    if (dueDateTo) params.append('due_date_to', dueDateTo);
    
    window.location.href = `{{ route('dashboard.installments.index') }}?${params.toString()}`;
  }
  
  // Update Status Modal
  const updateStatusModal = document.getElementById('updateStatusModal');
  const updateStatusForm = document.getElementById('updateStatusForm');
  const statusSelect = document.getElementById('status');
  const paidAtField = document.getElementById('paidAtField');
  
  // When modal is shown, set the form action and populate fields
  updateStatusModal.addEventListener('show.bs.modal', function(event) {
      const button = event.relatedTarget;
      const installmentId = button.getAttribute('data-id');
      const currentStatus = button.getAttribute('data-status');
      
      document.getElementById('installmentId').value = installmentId;
      statusSelect.value = currentStatus;
      
      // Show/hide paid date field based on status
      if (currentStatus === 'paid') {
          paidAtField.style.display = 'block';
          document.getElementById('paid_at').value = new Date().toISOString().split('T')[0];
      } else {
          paidAtField.style.display = 'none';
      }
      
      // Set form action
      updateStatusForm.action = `{{ route('dashboard.installments.update-status', ':id') }}`.replace(':id', installmentId);
  });
  
  
  // Alternative approach using event delegation if the above doesn't work
  document.addEventListener('click', function(e) {
      if (e.target.hasAttribute('data-bs-toggle') && e.target.getAttribute('data-bs-toggle') === 'modal' && 
          e.target.getAttribute('data-bs-target') === '#updateStatusModal') {
          
          const installmentId = e.target.getAttribute('data-id');
          const currentStatus = e.target.getAttribute('data-status');
          
          document.getElementById('installmentId').value = installmentId;
          statusSelect.value = currentStatus;
          
          // Show/hide paid date field based on status
          if (currentStatus === 'paid') {
              paidAtField.style.display = 'block';
              document.getElementById('paid_at').value = new Date().toISOString().split('T')[0];
          } else {
              paidAtField.style.display = 'none';
          }
          
          // Set form action
          updateStatusForm.action = `{{ route('dashboard.installments.update-status', ':id') }}`.replace(':id', installmentId);
      }
  });
  
  // Handle form submission
  updateStatusForm.addEventListener('submit', function(e) {
      e.preventDefault();
      
      const formData = new FormData(this);
      const installmentId = document.getElementById('installmentId').value;
      
      fetch(`{{ route('dashboard.installments.update-status', ':id') }}`.replace(':id', installmentId), {
          method: 'POST',
          headers: {
              'X-CSRF-TOKEN': '{{ csrf_token() }}',
              'Content-Type': 'application/json',
              'Accept': 'application/json',
          },
          body: JSON.stringify(Object.fromEntries(formData))
      })
      .then(response => response.json())
      .then(data => {
          if (data.message) {
              // Close modal
              const modal = document.getElementById('updateStatusModal');
              modal.classList.remove('show');
              modal.style.display = 'none';
              document.body.classList.remove('modal-open');
              
              // Remove backdrop
              const backdrop = document.querySelector('.modal-backdrop');
              if (backdrop) {
                  backdrop.remove();
              }
              
              // Show success message
              Swal.fire({
                  icon: 'success',
                  title: '{{ __("Success") }}',
                  text: data.message,
                  toast: true,
                  position: 'top-end',
                  showConfirmButton: false,
                  timer: 3000,
                  timerProgressBar: true
              });
              
              // Reload page after a short delay
              setTimeout(() => {
                  window.location.reload();
              }, 1500);
          } else {
              // Show error message
              Swal.fire({
                  icon: 'error',
                  title: '{{ __("Error") }}',
                  text: '{{ __("Something went wrong. Please try again.") }}',
                  confirmButtonText: '{{ __("OK") }}'
              });
          }
      })
      .catch(error => {
          console.error('Error:', error);
          Swal.fire({
              icon: 'error',
              title: '{{ __("Error") }}',
              text: '{{ __("Something went wrong. Please try again.") }}',
              confirmButtonText: '{{ __("OK") }}'
          });
      });
  });
});
</script>
@endpush