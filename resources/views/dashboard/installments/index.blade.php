<!-- resources/views/dashboard/installments/index.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.installment.index.installments'))
@section('page-pretitle', __('dashboard.installment.index.financial_management'))

@section('page-header')
  <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <!-- -->
@endsection

@section('content')
  <!-- ═══ Stats Cards ═══ -->
  <div class="row row-deck row-cards mb-3">
    <div class="col-md-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-grow-1">
              <div class="text-truncate">{{ __('dashboard.installment.index.payment_rate') ?? 'Payment Rate' }}</div>
              <div class="h1 mb-0 text-primary">{{ $stats['payment_rate'] }}%</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-primary-lt text-primary">
                <x-icon name="percentage" class="icon" />
              </div>
            </div>
          </div>
          <div class="mt-2 text-muted small">
            {{ $stats['paid'] }} / {{ $stats['total'] }} {{ __('dashboard.installment.index.paid') }}
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-grow-1">
              <div class="text-truncate">{{ __('dashboard.installment.index.total_collected') ?? 'Total Collected' }}
              </div>
              <div class="h1 mb-0 text-success">{{ number_format($stats['total_collected'], 2) }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-success-lt text-success">
                <x-icon name="cash" class="icon" />
              </div>
            </div>
          </div>
          <div class="mt-2 text-muted small">EGP</div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-grow-1">
              <div class="text-truncate">{{ __('dashboard.installment.index.total_outstanding') ?? 'Outstanding' }}</div>
              <div class="h1 mb-0 text-info">{{ number_format($stats['total_outstanding'], 2) }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-info-lt text-info">
                <x-icon name="wallet" class="icon" />
              </div>
            </div>
          </div>
          <div class="mt-2 text-muted small">EGP</div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-grow-1">
              <div class="text-truncate">{{ __('dashboard.installment.index.overdue') }}</div>
              <div class="h1 mb-0 text-danger">{{ $stats['overdue'] }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-danger-lt text-danger">
                <x-icon name="alert-triangle" class="icon" />
              </div>
            </div>
          </div>
          <div class="mt-2 text-muted small">
            {{ __('dashboard.installment.index.out_of') ?? 'out of' }} {{ $stats['total'] }}
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ═══ Filters ═══ -->
  <x-table-filter :action="route('dashboard.installments.index')"
    :search-placeholder="__('dashboard.installment.index.Search...')">
    <div class="col-md-3">
      <label class="form-label">{{ __('dashboard.installment.index.status') }}</label>
      <select name="status" class="form-select">
        <option value="">{{ __('dashboard.installment.index.all') }}</option>
        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
          {{ __('dashboard.installment.index.pending') }}
        </option>
        <option value="partially_paid" {{ request('status') == 'partially_paid' ? 'selected' : '' }}>
          {{ __('dashboard.installment.index.partially_paid') ?? 'Partially Paid' }}
        </option>
        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>
          {{ __('dashboard.installment.index.paid') }}
        </option>
        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>
          {{ __('dashboard.installment.index.overdue') }}
        </option>
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label">{{ __('dashboard.installment.index.group') }}</label>
      <select name="group_id" class="form-select">
        <option value="">{{ __('dashboard.installment.index.all_groups') }}</option>
        @foreach($groups as $group)
          <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>{{ $group->code }}
          </option>
        @endforeach
      </select>
    </div>
  </x-table-filter>

  <!-- ═══ Installments Table ═══ -->
  <div class="row row-deck row-cards mb-3">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <x-icon name="cash" class="icon me-2" />
            {{ __('dashboard.installment.index.installments_list') }}
          </h3>
        </div>

        <x-data-table id="installments-table" :show-checkboxes="false" :has-rows="$installments->isNotEmpty()"
          :empty-title="__('dashboard.installment.index.no_installments_found')"
          :empty-subtitle="__('dashboard.installment.index.try_adjusting_filters')" :empty-colspan="8">
          <x-slot:header>
            <th>{{ __('dashboard.installment.index.student_name') }}</th>
            <th>{{ __('dashboard.installment.index.group') }}</th>
            <th class="text-center">{{ __('dashboard.installment.index.installment_number') }}</th>
            <th>{{ __('dashboard.installment.index.due_amount') }}</th>
            <th>{{ __('dashboard.installment.index.status') }}</th>
            <th>{{ __('dashboard.installment.index.due_date') }}</th>
            <th>{{ __('dashboard.installment.index.paid_date') }}</th>
            <th class="w-1">{{ __('dashboard.installment.index.actions') }}</th>
          </x-slot:header>

          <x-slot:emptyIcon>
            <x-icon name="cash" class="icon icon-4x text-muted" />
          </x-slot:emptyIcon>

          <x-slot:emptyAction>
            <a href="{{ route('dashboard.installments.index') }}" class="btn btn-primary">
              <x-icon name="refresh" class="icon me-2" />
              {{ __('dashboard.installment.index.reset') }}
            </a>
          </x-slot:emptyAction>

          @foreach($installments as $installment)
            @php
              // ✅ استخدام الـ Enum مباشرة
              $installmentStatus = $installment->status instanceof \App\Enums\InstallmentStatus
                ? $installment->status
                : \App\Enums\InstallmentStatus::tryFrom($installment->status->value ?? $installment->status);

              // كل الدفعات المسجلة على القسط ده
              $paymentsPayload = collect($installment->payments ?? [])->map(function ($p) {
                return [
                  'amount' => number_format($p->amount, 2),
                  'method' => $p->payment_method->value ?? $p->payment_method,
                  'date' => optional($p->payment_date)->format('d M Y'),
                  'transaction_id' => $p->transaction_id,
                  'notes' => $p->notes,
                ];
              });
            @endphp
            <tr>
              <td>
                @if($installment->groupMember?->student)
                  <div class="d-flex align-items-center">
                    <span class="avatar avatar-sm me-2 bg-secondary-lt text-secondary">
                      <x-icon name="user" class="icon" />
                    </span>
                    <div>
                      <div class="fw-bold">{{ $installment->groupMember->student->name }}</div>
                      <small class="text-muted">{{ $installment->groupMember?->student?->email ?? '' }}</small>
                    </div>
                  </div>
                @else
                  <span class="text-muted">{{ __('dashboard.installment.index.student_deleted') }}</span>
                @endif
              </td>

              <td>
                @if($installment->groupMember?->group)
                  <span class="badge bg-azure-lt text-azure">{{ $installment->groupMember->group->code }}</span>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>

              <td class="text-center">
                <span class="badge bg-primary-lt text-primary">#{{ $installment->installment_number }}</span>
              </td>

              <td class="fw-bold">
                {{ number_format($installment->due_amount, 2) }} <small class="text-muted">EGP</small>
              </td>

              <td>
                <!-- ✅ استخدام الـ Enum methods -->
                @if($installmentStatus)
                  <span class="badge bg-{{ $installmentStatus->color() }}-lt text-{{ $installmentStatus->color() }}">
                    <x-icon name="{{ $installmentStatus->icon() }}" class="icon icon-sm me-1" />
                    {{ $installmentStatus->label() }}
                  </span>

                  <!-- عرض المبلغ المدفوع لو Partially Paid -->
                  @if($installmentStatus === \App\Enums\InstallmentStatus::PartiallyPaid)
                    <div class="mt-1">
                      <small class="text-muted">
                        {{ number_format($installment->paid_amount, 2) }} / {{ number_format($installment->due_amount, 2) }}
                      </small>
                    </div>
                  @endif
                @else
                  <span class="badge bg-secondary-lt text-secondary">
                    <x-icon name="help-circle" class="icon icon-sm me-1" />
                    {{ ucfirst($installment->status->value ?? $installment->status) }}
                  </span>
                @endif
              </td>

              <td>
                @if($installment->due_date)
                  <div class="text-nowrap">
                    <x-icon name="calendar" class="icon icon-sm me-1 text-muted" />
                    {{ $installment->due_date->format('Y-m-d') }}
                  </div>
                  @if($installment->due_date->isPast() && $installmentStatus !== \App\Enums\InstallmentStatus::PAID)
                    <small class="text-danger">{{ $installment->due_date->diffForHumans() }}</small>
                  @else
                    <small class="text-muted">{{ $installment->due_date->diffForHumans() }}</small>
                  @endif
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>

              <td>
                @if($installment->paid_at)
                  <div class="text-nowrap">
                    <x-icon name="calendar-check" class="icon icon-sm me-1 text-success" />
                    {{ $installment->paid_at->format('Y-m-d') }}
                  </div>
                  <small class="text-muted">{{ $installment->paid_at->diffForHumans() }}</small>
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>

              <td>
                @php
                  $canView = auth()->user()->can(\App\Enums\Permission::VIEW_INSTALLMENTS->value);
                  $canEdit = auth()->user()->can(\App\Enums\Permission::EDIT_INSTALLMENTS->value);
                  $hasAnyAction = $canView || $canEdit;
                @endphp

                <div class="btn-list flex-nowrap">

                  @unless($hasAnyAction)
                    <span class="text-muted">—</span>
                  @endunless

                  <!-- View Button (Modal) -->
                  @if($canView)
                    <button type="button" class="btn btn-sm btn-icon btn-ghost-secondary view-installment-btn"
                      data-student-name="{{ $installment->groupMember->student->name ?? '-' }}"
                      data-student-email="{{ $installment->groupMember->student->email ?? '' }}"
                      data-group-name="{{ $installment->groupMember->group->code ?? '-' }}"
                      data-installment-number="{{ $installment->installment_number }}"
                      data-due-amount="{{ number_format($installment->due_amount, 2) }}"
                      data-paid-amount="{{ number_format($installment->paid_amount, 2) }}"
                      data-remaining-amount="{{ number_format($installment->remaining_amount, 2) }}"
                      data-status="{{ $installmentStatus?->value ?? '' }}"
                      data-due-date="{{ optional($installment->due_date)->format('d M Y') ?? '-' }}"
                      data-paid-date="{{ optional($installment->paid_at)->format('d M Y - H:i') ?? '-' }}"
                      data-payments="{{ $paymentsPayload->toJson() }}"
                      title="{{ __('dashboard.installment.index.view_details') }}">
                      <x-icon name="eye" class="icon" />
                    </button>
                  @endif

                  <!-- Add Payment Button (Modal) -->
                  @if($canEdit && $installmentStatus !== \App\Enums\InstallmentStatus::PAID)
                    <button type="button" class="btn btn-sm btn-icon btn-ghost-primary add-payment-btn"
                      data-id="{{ $installment->id }}" data-remaining-amount="{{ (float) $installment->remaining_amount }}"
                      data-remaining-amount-formatted="{{ number_format($installment->remaining_amount, 2) }}"
                      title="{{ __('dashboard.installment.index.add_payment') ?? 'Add Payment' }}">
                      <x-icon name="cash-banknote" class="icon" />
                    </button>
                  @endif
                </div>
              </td>
            </tr>
          @endforeach

        </x-data-table>

        <x-pagination :paginator="$installments" />
      </div>
    </div>
  </div>

  <!-- ════════════════════════════════════════════════════
                View Installment Modal
            ════════════════════════════════════════════════════ -->
  @can(\App\Enums\Permission::VIEW_INSTALLMENTS->value)
    <div class="modal modal-blur fade" id="view-installment-modal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">
              <x-icon name="eye" class="icon me-2" />
              {{ __('dashboard.installment.index.installment_details') ?? 'Installment Details' }}
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <!-- Student Info -->
            <div class="d-flex align-items-center mb-4 p-3 bg-light-lt rounded">
              <div class="avatar avatar-lg me-3 bg-primary-lt text-primary">
                <x-icon name="user" class="icon" />
              </div>
              <div>
                <h5 class="mb-1" id="view-student-name">-</h5>
                <div class="text-muted" id="view-student-email">-</div>
                <span class="badge bg-azure-lt text-azure mt-1" id="view-group-name">-</span>
              </div>
            </div>

            <!-- Amounts -->
            <div class="row g-3 mb-4">
              <div class="col-md-4">
                <div class="p-3 bg-light-lt rounded">
                  <div class="text-muted small mb-1">{{ __('dashboard.installment.index.due_amount') }}</div>
                  <div class="fw-bold" id="view-due-amount">0</div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="p-3 bg-light-lt rounded">
                  <div class="text-muted small mb-1">{{ __('dashboard.installment.index.paid_amount') ?? 'Paid' }}</div>
                  <div class="fw-bold text-success" id="view-paid-amount">0</div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="p-3 bg-light-lt rounded">
                  <div class="text-muted small mb-1">{{ __('dashboard.installment.index.remaining_amount') ?? 'Remaining' }}
                  </div>
                  <div class="fw-bold text-danger" id="view-remaining-amount">0</div>
                </div>
              </div>
            </div>

            <!-- Status -->
            <div class="mb-4">
              <div class="text-muted small mb-2">{{ __('dashboard.installment.index.status') }}</div>
              <div id="view-status"></div>
            </div>

            <!-- Payments History -->
            <div class="mb-4">
              <div class="text-muted small mb-2">
                {{ __('dashboard.installment.index.payments_history') ?? 'Payments History' }}
              </div>
              <div class="table-responsive">
                <table class="table table-sm table-vcenter">
                  <thead>
                    <tr>
                      <th>{{ __('dashboard.installment.index.paid_date') }}</th>
                      <th>{{ __('dashboard.installment.index.due_amount') }}</th>
                      <th>{{ __('dashboard.installment.index.payment_method') ?? 'Method' }}</th>
                      <th>{{ __('dashboard.installment.index.transaction_id') ?? 'Transaction ID' }}</th>
                      <th>{{ __('dashboard.installment.index.notes') ?? 'Notes' }}</th>
                    </tr>
                  </thead>
                  <tbody id="view-payments-body">
                    <tr>
                      <td colspan="5" class="text-center text-muted">-</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Dates -->
            <div class="row border-top pt-3">
              <div class="col-md-6">
                <div class="text-muted small">{{ __('dashboard.installment.index.due_date') }}</div>
                <div class="fw-bold" id="view-due-date">-</div>
              </div>
              <div class="col-md-6">
                <div class="text-muted small">{{ __('dashboard.installment.index.paid_date') }}</div>
                <div class="fw-bold" id="view-paid-date">-</div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">
              {{ __('dashboard.installment.index.close') ?? 'Close' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  @endcan

  <!-- ════════════════════════════════════════════════════
                Add Payment Modal
            ════════════════════════════════════════════════════ -->
  @can(\App\Enums\Permission::EDIT_INSTALLMENTS->value)
    <div class="modal modal-blur fade" id="add-payment-modal" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <form id="add-payment-form" method="POST" action="#">
            @csrf
            @method('PATCH')
            <div class="modal-header">
              <h5 class="modal-title">
                <x-icon name="cash-banknote" class="icon me-2" />
                {{ __('dashboard.installment.index.add_payment') ?? 'Add Payment' }}
              </h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <input type="hidden" id="paymentInstallmentId" name="installment_id">

              <div class="alert alert-info" role="alert">
                {{ __('dashboard.installment.index.remaining_amount') ?? 'Remaining amount' }}:
                <strong id="remainingAmountLabel">0</strong> EGP
              </div>

              <div class="mb-3">
                <label for="amount" class="form-label required">
                  {{ __('dashboard.installment.index.amount_paid') ?? 'Amount Paid' }}
                </label>
                <input type="number" step="0.01" min="0.01" class="form-control" id="amount" name="amount" required>
                <div class="form-text">
                  {{ __('dashboard.installment.index.partial_payment_hint') ?? 'You can enter a partial amount if the student is paying in parts.' }}
                </div>
              </div>

              <div class="mb-3">
                <label for="payment_method" class="form-label required">
                  {{ __('dashboard.installment.index.payment_method') ?? 'Payment Method' }}
                </label>
                <select class="form-select" id="payment_method" name="payment_method" required>
                  <option value="">{{ __('dashboard.installment.index.select_method') ?? 'Select a method' }}</option>
                  @foreach(\App\Enums\PaymentMethod::cases() as $method)
                    <option value="{{ $method->value }}">
                      {{ $method->label() }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="payment_date" class="form-label required">
                    {{ __('dashboard.installment.index.payment_date') ?? 'Payment Date' }}
                  </label>
                  <input type="date" class="form-control" id="payment_date" name="payment_date" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="transaction_id" class="form-label">
                    {{ __('dashboard.installment.index.transaction_id') ?? 'Transaction ID' }}
                  </label>
                  <input type="text" class="form-control" id="transaction_id" name="transaction_id">
                </div>
              </div>

              <div class="mb-3">
                <label for="payment_notes" class="form-label">
                  {{ __('dashboard.installment.index.notes') ?? 'Notes' }}
                </label>
                <textarea class="form-control" id="payment_notes" name="notes" rows="3"></textarea>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-ghost-secondary" data-bs-dismiss="modal">
                {{ __('dashboard.installment.index.cancel') }}
              </button>
              <button type="submit" class="btn btn-primary">
                <x-icon name="check" class="icon me-2" />
                {{ __('dashboard.installment.index.save_payment') ?? 'Save Payment' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  @endcan

  <!-- Hidden trigger buttons -->
  @can(\App\Enums\Permission::VIEW_INSTALLMENTS->value)
    <button type="button" class="d-none" id="viewInstallmentModalTrigger" data-bs-toggle="modal"
      data-bs-target="#view-installment-modal"></button>
  @endcan

  @can(\App\Enums\Permission::EDIT_INSTALLMENTS->value)
    <button type="button" class="d-none" id="addPaymentModalTrigger" data-bs-toggle="modal"
      data-bs-target="#add-payment-modal"></button>
  @endcan
@endsection

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function () {

      const statusColors = {
        pending: 'warning',
        paid: 'success',
        overdue: 'danger',
        partially_paid: 'info',
      };
      const statusLabels = {
        pending: '{{ __("dashboard.installment.index.pending") }}',
        paid: '{{ __("dashboard.installment.index.paid") }}',
        overdue: '{{ __("dashboard.installment.index.overdue") }}',
        partially_paid: '{{ __("dashboard.installment.index.partially_paid") ?? "Partially Paid" }}',
      };

      // ════════════════════════════════════════════════════
      // View Installment Modal
      // ════════════════════════════════════════════════════
      document.querySelectorAll('.view-installment-btn').forEach(btn => {
        btn.addEventListener('click', function () {
          document.getElementById('view-student-name').textContent = this.dataset.studentName;
          document.getElementById('view-student-email').textContent = this.dataset.studentEmail;
          document.getElementById('view-group-name').textContent = this.dataset.groupName;

          document.getElementById('view-due-amount').textContent = `${this.dataset.dueAmount} EGP`;
          document.getElementById('view-paid-amount').textContent = `${this.dataset.paidAmount} EGP`;
          document.getElementById('view-remaining-amount').textContent = `${this.dataset.remainingAmount} EGP`;

          const status = this.dataset.status;
          const color = statusColors[status] || 'secondary';
          const label = statusLabels[status] || status;
          document.getElementById('view-status').innerHTML =
            `<span class="badge bg-${color}-lt text-${color}">${label}</span>`;

          document.getElementById('view-due-date').textContent = this.dataset.dueDate || '-';
          document.getElementById('view-paid-date').textContent = this.dataset.paidDate || '-';

          // Payments history table
          let payments = [];
          try {
            payments = JSON.parse(this.dataset.payments || '[]');
          } catch (e) {
            payments = [];
          }

          const tbody = document.getElementById('view-payments-body');
          if (payments.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">-</td></tr>';
          } else {
            tbody.innerHTML = payments.map(p => `
                    <tr>
                      <td>${p.date || '-'}</td>
                      <td>${p.amount} EGP</td>
                      <td>${p.method || '-'}</td>
                      <td>${p.transaction_id || '-'}</td>
                      <td>${p.notes || '-'}</td>
                    </tr>
                  `).join('');
          }

          document.getElementById('viewInstallmentModalTrigger').click();
        });
      });

      // ════════════════════════════════════════════════════
      // Add Payment Modal
      // ════════════════════════════════════════════════════
      const addPaymentForm = document.getElementById('add-payment-form');
      const amountInput = document.getElementById('amount');

      document.querySelectorAll('.add-payment-btn').forEach(btn => {
        btn.addEventListener('click', function () {
          const installmentId = this.dataset.id;
          const remaining = this.dataset.remainingAmount;
          const remainingFormatted = this.dataset.remainingAmountFormatted;

          document.getElementById('paymentInstallmentId').value = installmentId;
          document.getElementById('remainingAmountLabel').textContent = remainingFormatted;

          amountInput.max = remaining;
          amountInput.value = '';

          document.getElementById('payment_method').value = '';
          document.getElementById('transaction_id').value = '';
          document.getElementById('payment_notes').value = '';
          document.getElementById('payment_date').value = new Date().toISOString().split('T')[0];

          addPaymentForm.action =
            `{{ route('dashboard.installments.add-payment', ':id') }}`.replace(':id', installmentId);

          document.getElementById('addPaymentModalTrigger').click();
        });
      });

      addPaymentForm?.addEventListener('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);

        fetch(this.action, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-HTTP-Method-Override': 'PATCH',
            'Accept': 'application/json',
          },
          body: formData
        })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              Swal.fire({
                icon: 'success',
                title: '{{ __("dashboard.installment.index.success") ?? "Success" }}',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
              }).then(() => {
                location.reload();
              });
            } else {
              Swal.fire({
                icon: 'error',
                title: '{{ __("dashboard.installment.index.Error") ?? "Error" }}',
                text: data.message
              });
            }
          })
          .catch(() => {
            Swal.fire({
              icon: 'error',
              title: '{{ __("dashboard.installment.index.Error") ?? "Error" }}',
              text: '{{ __("dashboard.installment.index.Something went wrong") ?? "Something went wrong. Please try again." }}'
            });
          });
      });
    });
  </script>
@endpush