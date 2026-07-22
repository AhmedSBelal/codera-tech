{{-- resources/views/dashboard/invoices/show.blade.php --}}
@extends('layouts.app')

@section('page-title', $invoice->invoice_number)
@section('page-pretitle', __('dashboard.invoices.index.invoice_details'))

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.invoices.print', $invoice) }}" target="_blank" class="btn btn-primary">
        <i class="ti ti-printer me-2"></i>{{ __('dashboard.invoices.index.print') }}
    </a>
    @if($invoice->status !== 'paid' && $invoice->status !== 'cancelled')
        <a href="{{ route('dashboard.invoices.edit', $invoice) }}" class="btn btn-warning">
            <i class="ti ti-edit me-2"></i>{{ __('dashboard.invoices.index.edit') }}
        </a>
    @endif
@endsection

@section('content')
<div class="row">
    <!-- Invoice Info -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.invoices.index.invoice_info') }}</h3>
                @php
                    $statusColors = [
                        'pending' => 'bg-warning-lt text-warning',
                        'partial' => 'bg-info-lt text-info',
                        'paid' => 'bg-success-lt text-success',
                        'overdue' => 'bg-danger-lt text-danger',
                        'cancelled' => 'bg-secondary-lt text-secondary',
                    ];
                @endphp
                <span class="badge {{ $statusColors[$invoice->status] }} ms-auto">
                    {{ __('dashboard.invoices.index.' . $invoice->status) }}
                </span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <dl>
                            <dt>{{ __('dashboard.invoices.index.invoice_number') }}</dt>
                            <dd>{{ $invoice->invoice_number }}</dd>

                            <dt>{{ __('dashboard.invoices.index.issued_at') }}</dt>
                            <dd>{{ $invoice->issued_at->format('Y-m-d H:i') }}</dd>

                            @if($invoice->due_date)
                                <dt>{{ __('dashboard.invoices.index.due_date') }}</dt>
                                <dd>{{ $invoice->due_date->format('Y-m-d') }}</dd>
                            @endif

                            <dt>{{ __('dashboard.invoices.index.issued_by') }}</dt>
                            <dd>{{ $invoice->issuer->name ?? '-' }}</dd>
                        </dl>
                    </div>
                    <div class="col-md-6">
                        <dl>
                            <dt>{{ __('dashboard.invoices.index.student') }}</dt>
                            <dd>{{ $invoice->groupMember->student->name ?? '-' }}</dd>

                            <dt>{{ __('dashboard.invoices.index.email') }}</dt>
                            <dd>{{ $invoice->groupMember->student->email ?? '-' }}</dd>

                            <dt>{{ __('dashboard.invoices.index.phone') }}</dt>
                            <dd>{{ $invoice->groupMember->student->phone ?? '-' }}</dd>

                            <dt>{{ __('dashboard.invoices.index.course') }}</dt>
                            <dd>{{ $invoice->groupMember->group->course->title ?? '-' }}</dd>
                        </dl>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-4">
                        <div class="text-muted small">{{ __('dashboard.invoices.index.subtotal') }}</div>
                        <div class="h3">{{ number_format($invoice->subtotal, 2) }} EGP</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">{{ __('dashboard.invoices.index.discount') }}</div>
                        <div class="h3 text-danger">- {{ number_format($invoice->discount_amount, 2) }} EGP</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">{{ __('dashboard.invoices.index.total') }}</div>
                        <div class="h3 text-primary">{{ number_format($invoice->total_amount, 2) }} EGP</div>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-4">
                        <div class="text-muted small">{{ __('dashboard.invoices.index.paid') }}</div>
                        <div class="h3 text-success">{{ number_format($invoice->paid_amount, 2) }} EGP</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">{{ __('dashboard.invoices.index.remaining') }}</div>
                        <div class="h3 text-danger">{{ number_format($invoice->remaining_amount, 2) }} EGP</div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-muted small">{{ __('dashboard.invoices.index.percentage_paid') }}</div>
                        <div class="h3">
                            @php
                                $percentage = $invoice->total_amount > 0 
                                    ? ($invoice->paid_amount / $invoice->total_amount) * 100 
                                    : 0;
                            @endphp
                            {{ number_format($percentage, 1) }}%
                        </div>
                        <div class="progress mt-2" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                </div>

                @if($invoice->notes)
                    <hr>
                    <div>
                        <strong>{{ __('dashboard.invoices.index.notes') }}:</strong>
                        <p class="text-muted mb-0">{{ $invoice->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Payments List -->
        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.invoices.index.payments_history') }}</h3>
                @if($invoice->status !== 'paid' && $invoice->status !== 'cancelled')
                    <button type="button" class="btn btn-primary btn-sm ms-auto" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                        <i class="ti ti-plus me-1"></i>{{ __('dashboard.invoices.index.add_payment') }}
                    </button>
                @endif
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>{{ __('dashboard.invoices.index.payment_date') }}</th>
                            <th>{{ __('dashboard.invoices.index.amount') }}</th>
                            <th>{{ __('dashboard.invoices.index.payment_method') }}</th>
                            <th>{{ __('dashboard.invoices.index.received_by') }}</th>
                            <th>{{ __('dashboard.invoices.index.notes') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                            <tr>
                                <td>{{ $payment->payment_date->format('Y-m-d') }}</td>
                                <td class="text-success font-weight-medium">{{ number_format($payment->amount, 2) }} EGP</td>
                                <td>{{ $payment->payment_method }}</td>
                                <td>{{ $payment->receiver->name ?? '-' }}</td>
                                <td>{{ $payment->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    {{ __('dashboard.invoices.index.no_payments_yet') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Student & Group Info -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.invoices.index.group_info') }}</h3>
            </div>
            <div class="card-body">
                <dl>
                    <dt>{{ __('dashboard.invoices.index.group') }}</dt>
                    <dd>{{ $invoice->groupMember->group->code ?? '-' }}</dd>

                    <dt>{{ __('dashboard.invoices.index.branch') }}</dt>
                    <dd>{{ $invoice->groupMember->group->branch->name ?? '-' }}</dd>

                    <dt>{{ __('dashboard.invoices.index.delivery_mode') }}</dt>
                    <dd>{{ $invoice->groupMember->group->delivery_mode ?? '-' }}</dd>

                    @if($invoice->installment)
                        <dt>{{ __('dashboard.invoices.index.installment') }}</dt>
                        <dd>#{{ $invoice->installment->installment_number }} - {{ number_format($invoice->installment->due_amount, 2) }} EGP</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</div>

<!-- Add Payment Modal -->
@if($invoice->status !== 'paid' && $invoice->status !== 'cancelled')
<div class="modal modal-blur fade" id="addPaymentModal" tabindex="-1">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <form action="{{ route('dashboard.invoices.payments.store', $invoice) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('dashboard.invoices.index.add_payment') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        {{ __('dashboard.invoices.index.remaining_to_pay') }}: 
                        <strong>{{ number_format($invoice->remaining_amount, 2) }} EGP</strong>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.invoices.index.amount') }} <span class="text-danger">*</span></label>
                        <input type="number" name="amount" class="form-control" step="0.01" min="0.01" max="{{ $invoice->remaining_amount }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.invoices.index.payment_date') }} <span class="text-danger">*</span></label>
                        <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.invoices.index.payment_method') }} <span class="text-danger">*</span></label>
                        <select name="payment_method" class="form-select" required>
                            <option value="cash">{{ __('dashboard.invoices.index.cash') }}</option>
                            <option value="bank_transfer">{{ __('dashboard.invoices.index.bank_transfer') }}</option>
                            <option value="wallet">{{ __('dashboard.invoices.index.wallet') }}</option>
                            <option value="credit_card">{{ __('dashboard.invoices.index.credit_card') }}</option>
                            <option value="check">{{ __('dashboard.invoices.index.check') }}</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.invoices.index.transaction_id') }}</label>
                        <input type="text" name="transaction_id" class="form-control" placeholder="{{ __('dashboard.invoices.index.transaction_id_placeholder') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.invoices.index.notes') }}</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('dashboard.invoices.index.cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('dashboard.invoices.index.save_payment') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection