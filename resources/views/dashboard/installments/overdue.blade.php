{{-- resources/views/dashboard/installments/overdue.blade.php --}}
@extends('layouts.app')

@section('page-title', __('Overdue Installments'))
@section('page-pretitle', __('Financial Management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.installments.index') }}" class="btn">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M5 12l5 5l10 -10" />
    </svg>
    {{ __('Back to Installments') }}
  </a>
  <button type="button" class="btn btn-primary" id="sendRemindersBtn">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
      <path d="M3 7l9 6l9 -6" />
    </svg>
    {{ __('Send Reminders') }}
  </button>
  <button type="button" class="btn btn-warning" id="markAllAsPaidBtn">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
      <path d="M12 3a9 9 0 1 0 9 9" />
      <path d="M12 12v9" />
      <path d="M10 12h4" />
      <path d="M12 10v4" />
    </svg>
    {{ __('Mark All as Paid') }}
  </button>
@endsection

@push('css')
<style>
  .modal-backdrop {
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1040;
    width: 100vw;
    height: 100vh;
    background-color: #000;
    opacity: 0.5;
  }

  .modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      z-index: 1050;
      width: 100%;
      height: 100%;
      overflow-x: hidden;
      overflow-y: auto;
      outline: 0;
  }

  .modal.show {
      display: block;
  }

  .modal-dialog {
      position: relative;
      width: auto;
      margin: 0.5rem;
      pointer-events: none;
  }

  .modal.fade .modal-dialog {
      transition: transform 0.3s ease-out;
      transform: translate(0, -50px);
  }

  .modal.show .modal-dialog {
      transform: none;
  }

  .modal-content {
      position: relative;
      display: flex;
      flex-direction: column;
      width: 100%;
      pointer-events: auto;
      background-color: #fff;
      background-clip: padding-box;
      border: 1px solid rgba(0, 0, 0, 0.2);
      border-radius: 0.3rem;
      outline: 0;
  }

  .modal-backdrop.fade {
      opacity: 0;
  }

  .modal-backdrop.show {
      opacity: 0.5;
  }
  
  .error-list {
    max-height: 200px;
    overflow-y: auto;
    margin-top: 10px;
  }
  
  .error-item {
    padding: 8px;
    margin-bottom: 5px;
    background-color: #f8d7da;
    border-radius: 4px;
    font-size: 14px;
  }
</style>
@endpush

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">{{ __('Overdue Installments') }}</h3>
        <div class="card-actions">
          <div class="input-group">
            <input type="text" class="form-control" id="searchInput" placeholder="{{ __('Search by student name or group...') }}">
            <button class="btn" type="button" id="searchBtn">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                <path d="M21 21l-6 -6" />
              </svg>
            </button>
          </div>
        </div>
      </div>
      
      <div class="table-responsive">
        <table class="table table-vcenter table-hover">
          <thead>
            <tr>
              <th style="width: 40px;">
                <input type="checkbox" class="form-check-input m-0 align-middle" id="selectAll">
              </th>
              <th>{{ __('Student Name') }}</th>
              <th>{{ __('Contact Info') }}</th>
              <th>{{ __('Group') }}</th>
              <th>{{ __('Installment') }}</th>
              <th>{{ __('Due Amount') }}</th>
              <th>{{ __('Due On Lecture') }}</th>
              <th>{{ __('Days Overdue') }}</th>
              <th class="w-1">{{ __('Actions') }}</th>
            </tr>
          </thead>
          <tbody id="installmentsTableBody">
            @forelse ($overdueInstallments as $installment)
              <tr data-id="{{ $installment->id }}" data-group-member-id="{{ $installment->group_member_id }}" data-amount="{{ $installment->due_amount }}">
                <td>
                  <input type="checkbox" class="form-check-input m-0 align-middle installment-checkbox" value="{{ $installment->id }}">
                </td>
                <td>
                  <div class="d-flex py-1 align-items-center">
                    <span class="avatar me-2" style="background-image: url({{ $installment->groupMember->student->avatar_url ?? asset('defaults/images/user-default.png') }})"></span>
                    <div class="flex-fill">
                      <div class="font-weight-medium">{{ $installment->groupMember->student->name }}</div>
                      <div class="text-muted">{{ $installment->groupMember->student->email }}</div>
                    </div>
                  </div>
                </td>
                <td>
                  <div class="text-muted">
                    @if($installment->groupMember->student->phone)
                      <div class="d-flex align-items-center text-truncate">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                          <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                          <path d="M5 4h4l2 5l-2.5 1.5a11 11 0 0 0 5 5l1.5 -2.5l5 2v4a2 2 0 0 1 -2 2h-4a2 2 0 0 1 -2 -2v-4a2 2 0 0 1 2 -2" />
                        </svg>
                        {{ $installment->groupMember->student->phone }}
                      </div>
                    @endif
                    @if($installment->groupMember->student->email)
                      <div class="d-flex align-items-center text-truncate">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon me-1" width="16" height="16" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                          <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                          <rect x="3" y="5" width="18" height="14" rx="2" />
                          <polyline points="3 7 12 13 21 7" />
                        </svg>
                        {{ $installment->groupMember->student->email }}
                      </div>
                    @endif
                  </div>
                </td>
                <td>{{ $installment->groupMember->group->name }}</td>
                <td>
                  <span class="badge bg-red">{{ __('Installment') }} {{ $installment->installment_number }}</span>
                </td>
                <td class="text-end">{{ number_format($installment->due_amount, 2) }}</td>
                <td>{{ __('Lecture') }} {{ $installment->due_on_lecture_number }}</td>
                <td>
                  <span class="badge bg-red">
                    {{ $installment->created_at->diffInDays(now()) }} {{ __('days') }}
                  </span>
                </td>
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
                    <button type="button" class="btn btn-icon btn-sm btn-success" onclick="openMarkAsPaidModal({{ $installment->id }})" title="{{ __('Mark as Paid') }}">
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M7 12l5 5l10 -10" />
                      </svg>
                    </button>
                    <button type="button" class="btn btn-icon btn-sm btn-primary" onclick="openSendReminderModal({{ $installment->id }})" title="{{ __('Send Reminder') }}">
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M3 7a2 2 0 0 1 2 -2h14a2 2 0 0 1 2 2v10a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-10z" />
                        <path d="M3 7l9 6l9 -6" />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="9" class="text-center py-4">
                  <div class="empty">
                    <div class="empty-img">
                      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="64" height="64" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                        <path d="M12 2l3 9l8 2l-8 2l-3 9l-3 -9l-8 -2l8 -2z" />
                      </svg>
                    </div>
                    <p class="empty-title">{{ __('No overdue installments') }}</p>
                    <p class="empty-subtitle text-muted">
                      {{ __('All installments are up to date!') }}
                    </p>
                  </div>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      
      <div class="card-footer d-flex align-items-center">
        <div class="me-auto">
          <span class="text-muted">{{ __('Total overdue') }}: <span class="badge bg-red">{{ $overdueInstallments->count() }}</span></span>
          <span class="text-muted ms-3">{{ __('Total amount') }}: <span class="text-danger fw-bold">{{ number_format($overdueInstallments->sum('due_amount'), 2) }}</span></span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Send Reminder Modal -->
<div class="modal fade" id="sendReminderModal" tabindex="-1" aria-labelledby="sendReminderModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="sendReminderModalLabel">{{ __('Send Payment Reminder') }}</h5>
        <button type="button" class="btn-close" onclick="hideModal('sendReminderModal')" aria-label="Close"></button>
      </div>
      <form id="sendReminderForm">
        @csrf
        <input type="hidden" id="reminderInstallmentIds" name="installment_ids">
        <div class="modal-body">
          <div class="mb-3">
            <label for="reminderMethod" class="form-label">{{ __('Reminder Method') }}</label>
            <select class="form-select" id="reminderMethod" name="reminder_method" required>
              <option value="email">{{ __('Email') }}</option>
              <option value="sms">{{ __('SMS') }}</option>
              <option value="both">{{ __('Both Email and SMS') }}</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="reminderMessage" class="form-label">{{ __('Custom Message (Optional)') }}</label>
            <textarea class="form-control" id="reminderMessage" name="message" rows="4" placeholder="{{ __('Leave empty to use default message') }}"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="hideModal('sendReminderModal')">{{ __('Cancel') }}</button>
          <button type="submit" class="btn btn-primary">{{ __('Send Reminder') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Mark as Paid Modal -->
<div class="modal fade" id="markAsPaidModal" tabindex="-1" aria-labelledby="markAsPaidModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="markAsPaidModalLabel">{{ __('Mark as Paid') }}</h5>
        <button type="button" class="btn-close" onclick="hideModal('markAsPaidModal')" aria-label="Close"></button>
      </div>
      <form id="markAsPaidForm">
        @csrf
        <input type="hidden" id="paidInstallmentIds" name="installment_ids">
        <div class="modal-body">
          <div class="mb-3">
            <label for="paymentDate" class="form-label">{{ __('Payment Date') }}</label>
            <input type="date" class="form-control" id="paymentDate" name="payment_date" value="{{ now()->format('Y-m-d') }}" required>
          </div>
          <div class="mb-3">
            <label for="paymentMethod" class="form-label">{{ __('Payment Method') }}</label>
            <select class="form-select" id="paymentMethod" name="payment_method" required>
              <option value="cash">{{ __('Cash') }}</option>
              <option value="bank_transfer">{{ __('Bank Transfer') }}</option>
              <option value="credit_card">{{ __('Credit Card') }}</option>
              <option value="online_payment">{{ __('Online Payment') }}</option>
            </select>
          </div>
          <div class="mb-3">
            <label for="paymentNotes" class="form-label">{{ __('Notes') }}</label>
            <textarea class="form-control" id="paymentNotes" name="notes" rows="3"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" onclick="hideModal('markAsPaidModal')">{{ __('Cancel') }}</button>
          <button type="submit" class="btn btn-success">{{ __('Mark as Paid') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('js')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modal functions using pure JavaScript
    function showModal(modalId) {
        const modal = document.getElementById(modalId);
        const backdrop = document.createElement('div');
        backdrop.className = 'modal-backdrop fade show';
        backdrop.id = 'modal-backdrop';
        
        // Add backdrop to body
        document.body.appendChild(backdrop);
        
        // Show modal
        modal.style.display = 'block';
        modal.classList.add('show');
        document.body.classList.add('modal-open');
        
        // Handle backdrop click
        backdrop.addEventListener('click', function() {
            hideModal(modalId);
        });
        
        // Handle escape key
        document.addEventListener('keydown', handleEscapeKey);
    }
    
    function hideModal(modalId) {
        const modal = document.getElementById(modalId);
        const backdrop = document.getElementById('modal-backdrop');
        
        // Hide modal
        modal.style.display = 'none';
        modal.classList.remove('show');
        document.body.classList.remove('modal-open');
        
        // Remove backdrop
        if (backdrop) {
            backdrop.remove();
        }
        
        // Remove escape key listener
        document.removeEventListener('keydown', handleEscapeKey);
    }
    
    function handleEscapeKey(e) {
        if (e.key === 'Escape') {
            const openModal = document.querySelector('.modal.show');
            if (openModal) {
                hideModal(openModal.id);
            }
        }
    }
    
    // Select all functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const installmentCheckboxes = document.querySelectorAll('.installment-checkbox');
    
    selectAllCheckbox.addEventListener('change', function() {
        installmentCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });
    
    // Update select all checkbox when individual checkboxes change
    installmentCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const allChecked = Array.from(installmentCheckboxes).every(cb => cb.checked);
            const someChecked = Array.from(installmentCheckboxes).some(cb => cb.checked);
            selectAllCheckbox.checked = allChecked;
            selectAllCheckbox.indeterminate = someChecked && !allChecked;
        });
    });
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchBtn');
    
    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase();
        const rows = document.querySelectorAll('#installmentsTableBody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    }
    
    searchBtn.addEventListener('click', performSearch);
    searchInput.addEventListener('keyup', function(e) {
        if (e.key === 'Enter') {
            performSearch();
        }
    });
    
    // Send reminders functionality
    const sendReminderForm = document.getElementById('sendReminderForm');
    
    document.getElementById('sendRemindersBtn').addEventListener('click', function() {
        const selectedIds = getSelectedInstallmentIds();
        if (selectedIds.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: '{{ __("No Selection") }}',
                text: '{{ __("Please select at least one installment to send reminders.") }}',
                confirmButtonText: '{{ __("OK") }}'
            });
            return;
        }
        document.getElementById('reminderInstallmentIds').value = selectedIds.join(',');
        showModal('sendReminderModal');
    });
    
    window.openSendReminderModal = function(installmentId) {
        document.getElementById('reminderInstallmentIds').value = installmentId;
        showModal('sendReminderModal');
    };
    
    sendReminderForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const installmentIds = document.getElementById('reminderInstallmentIds').value.split(',');
        const reminderMethod = document.getElementById('reminderMethod').value;
        const reminderMessage = document.getElementById('reminderMessage').value;
        
        const requestData = {
            installment_ids: installmentIds,
            reminder_method: reminderMethod,
            message: reminderMessage
        };
        
        fetch('{{ route('dashboard.installments.send-reminder') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify(requestData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                hideModal('sendReminderModal');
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
            } else {
                // Create error details HTML if there are errors
                let errorHtml = '';
                if (data.errors && data.errors.length > 0) {
                    errorHtml = '<div class="error-list">';
                    data.errors.forEach(error => {
                        errorHtml += `<div class="error-item">${error}</div>`;
                    });
                    errorHtml += '</div>';
                }
                
                Swal.fire({
                    icon: 'error',
                    title: '{{ __("Error") }}',
                    html: `
                        <p>${data.message || '{{ __("Something went wrong") }}'}</p>
                        ${errorHtml}
                    `,
                    confirmButtonText: '{{ __("OK") }}',
                    width: errorHtml ? '600px' : 'auto'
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
    
    // Mark as paid functionality
    const markAsPaidForm = document.getElementById('markAsPaidForm');
    
    document.getElementById('markAllAsPaidBtn').addEventListener('click', function() {
        const selectedIds = getSelectedInstallmentIds();
        if (selectedIds.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: '{{ __("No Selection") }}',
                text: '{{ __("Please select at least one installment to mark as paid.") }}',
                confirmButtonText: '{{ __("OK") }}'
            });
            return;
        }
        document.getElementById('paidInstallmentIds').value = selectedIds.join(',');
        showModal('markAsPaidModal');
    });
    
    window.openMarkAsPaidModal = function(installmentId) {
        document.getElementById('paidInstallmentIds').value = installmentId;
        showModal('markAsPaidModal');
    };
    
    markAsPaidForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const installmentIds = formData.get('installment_ids').split(',');
        
        // Create payments for each installment
        const promises = installmentIds.map(id => {
            const row = document.querySelector(`tr[data-id="${id}"]`);
            const paymentData = {
                group_member_id: row.dataset.groupMemberId,
                installment_id: id,
                amount: row.dataset.amount,
                payment_date: formData.get('payment_date'),
                payment_method: formData.get('payment_method'),
                notes: formData.get('notes'),
                received_by: {{ auth()->id() }}
            };
            
            return fetch('{{ route('dashboard.payments.store') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify(paymentData)
            });
        });
        
        Promise.all(promises)
        .then(responses => Promise.all(responses.map(r => r.json())))
        .then(results => {
            hideModal('markAsPaidModal');
            Swal.fire({
                icon: 'success',
                title: '{{ __("Success") }}',
                text: '{{ __("Installments marked as paid successfully") }}',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
            
            setTimeout(() => {
                window.location.reload();
            }, 1500);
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
    
    // Helper function to get selected installment IDs
    function getSelectedInstallmentIds() {
        const checkboxes = document.querySelectorAll('.installment-checkbox:checked');
        return Array.from(checkboxes).map(cb => cb.value);
    }
    
    // Make hideModal globally accessible for onclick handlers
    window.hideModal = hideModal;
});
</script>
@endpush