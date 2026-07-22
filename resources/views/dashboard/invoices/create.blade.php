{{-- resources/views/dashboard/invoices/create.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.invoices.index.create_invoice'))
@section('page-pretitle', __('dashboard.invoices.index.management'))

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.invoices.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.invoices.index.back') }}
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.invoices.index.create_invoice') }}</h3>
            </div>
            <form action="{{ route('dashboard.invoices.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.invoices.index.student_membership') }} <span class="text-danger">*</span></label>
                        <select name="group_member_id" id="group_member_id" class="form-select @error('group_member_id') is-invalid @enderror" required>
                            <option value="">{{ __('dashboard.invoices.index.select_student') }}</option>
                            @foreach($groupMembers as $member)
                                <option value="{{ $member->id }}" 
                                        data-total-cost="{{ $member->total_cost }}"
                                        data-discount="{{ $member->discount_amount }}"
                                        {{ old('group_member_id') == $member->id ? 'selected' : '' }}>
                                    {{ $member->student->name }} - {{ $member->group->course->title }} ({{ $member->group->branch->name }})
                                </option>
                            @endforeach
                        </select>
                        @error('group_member_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3" id="installment-wrapper" style="display: none;">
                        <label class="form-label">{{ __('dashboard.invoices.index.installment') }}</label>
                        <select name="installment_id" id="installment_id" class="form-select">
                            <option value="">{{ __('dashboard.invoices.index.full_payment') }}</option>
                        </select>
                        <small class="text-muted">{{ __('dashboard.invoices.index.installment_help') }}</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('dashboard.invoices.index.subtotal') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="subtotal" id="subtotal" class="form-control @error('subtotal') is-invalid @enderror" 
                                       step="0.01" min="0" value="{{ old('subtotal') }}" required>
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
                                       step="0.01" min="0" value="{{ old('discount_amount', 0) }}">
                                <span class="input-group-text">EGP</span>
                            </div>
                            @error('discount_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="alert alert-info" id="total-display">
                        <strong>{{ __('dashboard.invoices.index.total') }}:</strong> 
                        <span id="total-amount">0.00</span> EGP
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.invoices.index.due_date') }}</label>
                        <input type="date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" 
                               value="{{ old('due_date') }}">
                        @error('due_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.invoices.index.language') }}</label>
                        <select name="language" class="form-select">
                            <option value="ar" {{ old('language', 'ar') == 'ar' ? 'selected' : '' }}>العربية</option>
                            <option value="en" {{ old('language') == 'en' ? 'selected' : '' }}>English</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.invoices.index.notes') }}</label>
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                                  rows="3">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-check me-2"></i>{{ __('dashboard.invoices.index.create') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
const groupMembers = @json($groupMembers->map(fn($m) => [
    'id' => $m->id,
    'total_cost' => (float) $m->total_cost,
    'discount_amount' => (float) $m->discount_amount,
    'installments' => $m->installments->map(fn($i) => [
        'id' => $i->id,
        'number' => $i->installment_number,
        'amount' => (float) $i->due_amount,
        'status' => $i->status,
    ]),
]));

function calculateTotal() {
    const subtotal = parseFloat(document.getElementById('subtotal').value) || 0;
    const discount = parseFloat(document.getElementById('discount_amount').value) || 0;
    const total = Math.max(0, subtotal - discount);
    document.getElementById('total-amount').textContent = total.toFixed(2);
}

document.getElementById('subtotal').addEventListener('input', calculateTotal);
document.getElementById('discount_amount').addEventListener('input', calculateTotal);

document.getElementById('group_member_id').addEventListener('change', function() {
    const memberId = this.value;
    const member = groupMembers.find(m => m.id == memberId);
    
    if (member) {
        document.getElementById('subtotal').value = member.total_cost;
        document.getElementById('discount_amount').value = member.discount_amount;
        calculateTotal();

        // Show installments if available
        const installmentWrapper = document.getElementById('installment-wrapper');
        const installmentSelect = document.getElementById('installment_id');
        
        if (member.installments && member.installments.length > 0) {
            installmentWrapper.style.display = 'block';
            installmentSelect.innerHTML = '<option value="">{{ __("dashboard.invoices.index.full_payment") }}</option>';
            member.installments.forEach(inst => {
                if (inst.status !== 'paid') {
                    const option = document.createElement('option');
                    option.value = inst.id;
                    option.textContent = `#${inst.number} - ${inst.amount.toFixed(2)} EGP`;
                    installmentSelect.appendChild(option);
                }
            });
        } else {
            installmentWrapper.style.display = 'none';
        }
    }
});

// Auto-fill if selected from URL
@if($selectedMember)
    document.getElementById('group_member_id').value = '{{ $selectedMember->id }}';
    document.getElementById('group_member_id').dispatchEvent(new Event('change'));
@endif
</script>
@endpush