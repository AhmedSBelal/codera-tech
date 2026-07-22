{{-- resources/views/dashboard/invoices/edit.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.invoices.index.edit_invoice'))
@section('page-pretitle', $invoice->invoice_number)

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.invoices.show', $invoice) }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.invoices.index.back') }}
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.invoices.index.edit_invoice') }}</h3>
                <span class="badge bg-primary-lt ms-auto">{{ $invoice->invoice_number }}</span>
            </div>
            <form action="{{ route('dashboard.invoices.update', $invoice) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="ti ti-info-circle me-2"></i>
                        <strong>{{ __('dashboard.invoices.index.student') }}:</strong> 
                        {{ $invoice->groupMember->student->name ?? '-' }} - 
                        {{ $invoice->groupMember->group->course->title ?? '-' }}
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('dashboard.invoices.index.subtotal') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="subtotal" id="subtotal" class="form-control @error('subtotal') is-invalid @enderror" 
                                       step="0.01" min="0" value="{{ old('subtotal', $invoice->subtotal) }}" required>
                                <span class="input-group-text">EGP</span>
                            </div>
                            @error('subtotal')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('dashboard.invoices.index.discount_amount') }}</label>
                            <div class="input-group">
                                <input type="number" name="discount_amount" id="discount_amount" class="form-control @error('discount_amount') is-invalid @enderror" 
                                       step="0.01" min="0" value="{{ old('discount_amount', $invoice->discount_amount) }}">
                                <span class="input-group-text">EGP</span>
                            </div>
                            @error('discount_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="alert alert-info">
                        <div class="d-flex justify-content-between mb-1">
                            <span>{{ __('dashboard.invoices.index.already_paid') }}:</span>
                            <strong>{{ number_format($invoice->paid_amount, 2) }} EGP</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <strong>{{ __('dashboard.invoices.index.total') }}:</strong>
                            <strong id="total-amount">{{ number_format($invoice->total_amount, 2) }} EGP</strong>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.invoices.index.due_date') }}</label>
                        <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" 
                               value="{{ old('due_date', $invoice->due_date?->format('Y-m-d')) }}">
                        @error('due_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.invoices.index.notes') }}</label>
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                                  rows="3">{{ old('notes', $invoice->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-check me-2"></i>{{ __('dashboard.invoices.index.update') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
function calculateTotal() {
    const subtotal = parseFloat(document.getElementById('subtotal').value) || 0;
    const discount = parseFloat(document.getElementById('discount_amount').value) || 0;
    const total = Math.max(0, subtotal - discount);
    document.getElementById('total-amount').textContent = total.toFixed(2) + ' EGP';
}

document.getElementById('subtotal').addEventListener('input', calculateTotal);
document.getElementById('discount_amount').addEventListener('input', calculateTotal);
</script>
@endpush