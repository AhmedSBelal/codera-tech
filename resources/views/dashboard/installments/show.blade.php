{{-- resources/views/dashboard/installments/show.blade.php --}}
@extends('layouts.app')

@section('page-title', __('Installment Details'))
@section('page-pretitle', __('Financial Management'))

@section('page-header')
  <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <a href="{{ route('dashboard.installments.index') }}" class="btn">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
      stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path stroke="none" d="M0 0h24v24H0z" fill="none" />
      <path d="M5 12l5 5l10 -10" />
    </svg>
    {{ __('Back to Installments') }}
  </a>
  @if ($installment->status !== \App\Enums\InstallmentStatus::PAID)
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
        stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
        <path d="M12 5v14" />
        <path d="M5 12h14" />
      </svg>
      {{ __('Add Payment') }}
    </button>
    <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#updateStatusModal">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
        stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
        <path d="M10 12h4" />
        <path d="M12 10v4" />
        <path d="M12 3a9 9 0 1 0 9 9" />
      </svg>
      {{ __('Update Status') }}
    </button>
  @endif
@endsection

@section('content')
  <div class="row">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ __('Installment Details') }}</h3>
        </div>
        <div class="card-body">
          <div class="datagrid">
            <div class="datagrid-item">
              <div class="datagrid-title">{{ __('Installment Number') }}</div>
              <div class="datagrid-content">{{ $installment->installment_number }}</div>
            </div>
            <div class="datagrid-item">
              <div class="datagrid-title">{{ __('Due Amount') }}</div>
              <div class="datagrid-content">{{ number_format($installment->due_amount, 2) }}</div>
            </div>
            <div class="datagrid-item">
              <div class="datagrid-title">{{ __('Due On Lecture') }}</div>
              <div class="datagrid-content">
                {{ $installment->due_on_lecture_number ? __('Lecture') . ' ' . $installment->due_on_lecture_number : '-' }}
              </div>
            </div>
            <div class="datagrid-item">
              <div class="datagrid-title">{{ __('Due Date') }}</div>
              <div class="datagrid-content">{{ $installment->due_date ? $installment->due_date->format('Y-m-d') : '-' }}
              </div>
            </div>
            <div class="datagrid-item">
              <div class="datagrid-title">{{ __('Status') }}</div>
              <div class="datagrid-content">
                <span class="badge {{ $installment->status->badgeColor() }}">
                  {{ $installment->status->label() }}
                </span>
              </div>
            </div>
            <div class="datagrid-item">
              <div class="datagrid-title">{{ __('Paid Date') }}</div>
              <div class="datagrid-content">{{ $installment->paid_at ? $installment->paid_at->format('Y-m-d') : '-' }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ __('Quick Actions') }}</h3>
        </div>
        <div class="card-body">
          <div class="d-grid gap-2">
            @if ($installment->status !== \App\Enums\InstallmentStatus::PAID)
              <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                  stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                  <path d="M12 5v14" />
                  <path d="M5 12h14" />
                </svg>
                {{ __('Add Payment') }}
              </button>
              <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#updateStatusModal">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                  stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                  <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                  <path d="M10 12h4" />
                  <path d="M12 10v4" />
                  <path d="M12 3a9 9 0 1 0 9 9" />
                </svg>
                {{ __('Update Status') }}
              </button>
            @endif
            <a href="{{ route('dashboard.payments.create', ['installment_id' => $installment->id]) }}"
              class="btn btn-outline-primary">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M12 5v14" />
                <path d="M5 12h14" />
              </svg>
              {{ __('Create New Payment') }}
            </a>
            <a href="{{ route('dashboard.group-members.show', $installment->groupMember->id) }}"
              class="btn btn-outline-secondary">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
                stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                <path d="M12 3c7.2 0 9 1.66 9 5c0 1.97 -1.46 3.5 -3.62 4.46" />
                <path d="M12 3c-7.2 0 -9 1.66 -9 5c0 1.97 1.46 3.5 3.62 4.46" />
                <path d="M12 12v9" />
              </svg>
              {{ __('View Student Details') }}
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row mt-3">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ __('Student Information') }}</h3>
        </div>
        <div class="card-body">
          <div class="datagrid">
            <div class="datagrid-item">
              <div class="datagrid-title">{{ __('Name') }}</div>
              <div class="datagrid-content">{{ $installment->groupMember->student->name }}</div>
            </div>
            <div class="datagrid-item">
              <div class="datagrid-title">{{ __('Email') }}</div>
              <div class="datagrid-content">{{ $installment->groupMember->student->email }}</div>
            </div>
            <div class="datagrid-item">
              <div class="datagrid-title">{{ __('Phone') }}</div>
              <div class="datagrid-content">{{ $installment->groupMember->student->phone ?? '-' }}</div>
            </div>
            <div class="datagrid-item">
              <div class="datagrid-title">{{ __('Joined Date') }}</div>
              <div class="datagrid-content">{{ $installment->groupMember->joined_at->format('Y-m-d') }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">{{ __('Group Information') }}</h3>
        </div>
        <div class="card-body">
          <div class="datagrid">
            <div class="datagrid-item">
              <div class="datagrid-title">{{ __('Group Name') }}</div>
              <div class="datagrid-content">{{ $installment->groupMember->group->name }}</div>
            </div>
            <div class="datagrid-item">
              <div class="datagrid-title">{{ __('Course') }}</div>
              <div class="datagrid-content">{{ $installment->groupMember->group->course->title }}</div>
            </div>
            <div class="datagrid-item">
              <div class="datagrid-title">{{ __('Branch') }}</div>
              <div class="datagrid-content">{{ $installment->groupMember->group->branch->name }}</div>
            </div>
            <div class="datagrid-item">
              <div class="datagrid-title">{{ __('Instructor') }}</div>
              <div class="datagrid-content">{{ $installment->groupMember->group->instructor->name ?? '-' }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  @if ($installment->payment)
    <div class="row mt-3">
      <div class="col-12">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">{{ __('Payment Details') }}</h3>
          </div>
          <div class="card-body">
            <div class="datagrid">
              <div class="datagrid-item">
                <div class="datagrid-title">{{ __('Payment ID') }}</div>
                <div class="datagrid-content">#{{ $installment->payment->id }}</div>
              </div>
              <div class="datagrid-item">
                <div class="datagrid-title">{{ __('Amount') }}</div>
                <div class="datagrid-content">{{ number_format($installment->payment->amount, 2) }}</div>
              </div>
              <div class="datagrid-item">
                <div class="datagrid-title">{{ __('Payment Date') }}</div>
                <div class="datagrid-content">{{ $installment->payment->payment_date->format('Y-m-d') }}</div>
              </div>
              <div class="datagrid-item">
                <div class="datagrid-title">{{ __('Payment Method') }}</div>
                <div class="datagrid-content">{{ $installment->payment->payment_method }}</div>
              </div>
              <div class="datagrid-item">
                <div class="datagrid-title">{{ __('Transaction ID') }}</div>
                <div class="datagrid-content">{{ $installment->payment->transaction_id ?? '-' }}</div>
              </div>
              <div class="datagrid-item">
                <div class="datagrid-title">{{ __('Notes') }}</div>
                <div class="datagrid-content">{{ $installment->payment->notes ?? '-' }}</div>
              </div>
              <div class="datagrid-item">
                <div class="datagrid-title">{{ __('Received By') }}</div>
                <div class="datagrid-content">{{ $installment->payment->receivedByUser->name ?? '-' }}</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endif

  <!-- Update Status Modal -->
  <div class="modal fade" id="updateStatusModal" tabindex="-1" aria-labelledby="updateStatusModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="updateStatusModalLabel">{{ __('Update Installment Status') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="updateStatusForm" action="{{ route('dashboard.installments.update-status', $installment->id) }}"
          method="POST">
          @csrf
          @method('PATCH')
          <div class="modal-body">
            <div class="mb-3">
              <label for="status" class="form-label">{{ __('Status') }}</label>
              <select class="form-select" id="status" name="status" required>
                <option value="pending" {{ $installment->status->value === 'pending' ? 'selected' : '' }}>
                  {{ __('Pending') }}
                </option>
                <option value="paid" {{ $installment->status->value === 'paid' ? 'selected' : '' }}>{{ __('Paid') }}
                </option>
                <option value="overdue" {{ $installment->status->value === 'overdue' ? 'selected' : '' }}>
                  {{ __('Overdue') }}
                </option>
              </select>
            </div>
            <div class="mb-3" id="paidAtField" style="display: none;">
              <label for="paid_at" class="form-label">{{ __('Paid Date') }}</label>
              <input type="date" class="form-control" id="paid_at" name="paid_at"
                value="{{ $installment->paid_at ? $installment->paid_at->format('Y-m-d') : now()->format('Y-m-d') }}">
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

  <!-- Add Payment Modal -->
  <div class="modal fade" id="addPaymentModal" tabindex="-1" aria-labelledby="addPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="addPaymentModalLabel">{{ __('Add Payment') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="addPaymentForm" action="{{ route('dashboard.payments.store') }}" method="POST">
          @csrf
          <div class="modal-body">
            <input type="hidden" name="group_member_id" value="{{ $installment->group_member_id }}">
            <input type="hidden" name="installment_id" value="{{ $installment->id }}">
            <div class="mb-3">
              <label for="amount" class="form-label">{{ __('Amount') }}</label>
              <input type="number" step="0.01" class="form-control" id="amount" name="amount"
                value="{{ $installment->due_amount }}" required>
            </div>
            <div class="mb-3">
              <label for="payment_date" class="form-label">{{ __('Payment Date') }}</label>
              <input type="date" class="form-control" id="payment_date" name="payment_date"
                value="{{ now()->format('Y-m-d') }}" required>
            </div>
            <div class="mb-3">
              <label for="payment_method" class="form-label">{{ __('Payment Method') }}</label>
              <select class="form-select" id="payment_method" name="payment_method" required>
                <option value="cash">{{ __('Cash') }}</option>
                <option value="bank_transfer">{{ __('Bank Transfer') }}</option>
                <option value="credit_card">{{ __('Credit Card') }}</option>
                <option value="online_payment">{{ __('Online Payment') }}</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="transaction_id" class="form-label">{{ __('Transaction ID') }}</label>
              <input type="text" class="form-control" id="transaction_id" name="transaction_id">
            </div>
            <div class="mb-3">
              <label for="notes" class="form-label">{{ __('Notes') }}</label>
              <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
            <button type="submit" class="btn btn-primary">{{ __('Add Payment') }}</button>
          </div>
        </form>
      </div>
    </div>
  </div>
@endsection

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Update Status Modal
      const updateStatusModal = document.getElementById('updateStatusModal');
      const statusSelect = document.getElementById('status');
      const paidAtField = document.getElementById('paidAtField');

      // Handle status change in modal
      statusSelect.addEventListener('change', function () {
        if (this.value === 'paid') {
          paidAtField.style.display = 'block';
        } else {
          paidAtField.style.display = 'none';
        }
      });

      // Initialize paid at field visibility based on current status
      if (statusSelect.value === 'paid') {
        paidAtField.style.display = 'block';
      }

      // Handle update status form submission
      document.getElementById('updateStatusForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch(this.action, {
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
              const modal = bootstrap.Modal.getInstance(updateStatusModal);
              modal.hide();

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

      // Handle add payment form submission
      document.getElementById('addPaymentForm').addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch(this.action, {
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
            if (data.id) {
              // Close modal
              const modal = bootstrap.Modal.getInstance(document.getElementById('addPaymentModal'));
              modal.hide();

              // Show success message
              Swal.fire({
                icon: 'success',
                title: '{{ __("Success") }}',
                text: '{{ __("Payment added successfully") }}',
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