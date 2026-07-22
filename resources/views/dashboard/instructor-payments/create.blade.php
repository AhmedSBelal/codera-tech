{{-- resources/views/dashboard/instructor-payments/create.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.instructor_payments.index.create_payment'))
@section('page-pretitle', __('dashboard.instructor_payments.index.management'))

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.instructor-payments.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.instructor_payments.index.back') }}
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.instructor_payments.index.create_payment') }}</h3>
            </div>
            <form action="{{ route('dashboard.instructor-payments.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.instructor_payments.index.group') }} <span class="text-danger">*</span></label>
                        <select name="group_id" id="group_id" class="form-select @error('group_id') is-invalid @enderror" required>
                            <option value="">{{ __('dashboard.instructor_payments.index.select_group') }}</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}" 
                                        data-instructor="{{ $group->instructor->name ?? '' }}"
                                        data-branch="{{ $group->branch->name ?? '' }}"
                                        data-payment-type="{{ $group->instructor_payment_type ?? '' }}"
                                        data-payment-value="{{ $group->instructor_payment_value ?? 0 }}"
                                        {{ old('group_id') == $group->id ? 'selected' : '' }}>
                                    {{ $group->code }} - {{ $group->course->title }} ({{ $group->instructor->name ?? 'بدون مدرس' }})
                                </option>
                            @endforeach
                        </select>
                        @error('group_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-info" id="group-info" style="display: none;">
                        <strong>{{ __('dashboard.instructor_payments.index.instructor') }}:</strong> 
                        <span id="instructor-name"></span><br>
                        <strong>{{ __('dashboard.instructor_payments.index.branch') }}:</strong> 
                        <span id="branch-name"></span><br>
                        <strong>{{ __('dashboard.instructor_payments.index.payment_type') }}:</strong> 
                        <span id="payment-type"></span>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('dashboard.instructor_payments.index.amount') }} <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" 
                                       value="{{ old('amount') }}" step="0.01" min="0.01" required>
                                <span class="input-group-text">EGP</span>
                            </div>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">{{ __('dashboard.instructor_payments.index.payment_date') }} <span class="text-danger">*</span></label>
                            <input type="date" name="payment_date" class="form-control @error('payment_date') is-invalid @enderror" 
                                   value="{{ old('payment_date', date('Y-m-d')) }}" required>
                            @error('payment_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.instructor_payments.index.payment_method') }} <span class="text-danger">*</span></label>
                        <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                            <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>{{ __('dashboard.instructor_payments.index.cash') }}</option>
                            <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>{{ __('dashboard.instructor_payments.index.bank_transfer') }}</option>
                            <option value="wallet" {{ old('payment_method') === 'wallet' ? 'selected' : '' }}>{{ __('dashboard.instructor_payments.index.wallet') }}</option>
                        </select>
                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.instructor_payments.index.reference_number') }}</label>
                        <input type="text" name="reference_number" class="form-control @error('reference_number') is-invalid @enderror" 
                               value="{{ old('reference_number') }}" placeholder="{{ __('dashboard.instructor_payments.index.reference_placeholder') }}">
                        @error('reference_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.instructor_payments.index.notes') }}</label>
                        <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                                  rows="3">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-check me-2"></i>{{ __('dashboard.instructor_payments.index.create') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
document.getElementById('group_id').addEventListener('change', function() {
    const option = this.options[this.selectedIndex];
    const groupInfo = document.getElementById('group-info');
    
    if (this.value) {
        document.getElementById('instructor-name').textContent = option.dataset.instructor;
        document.getElementById('branch-name').textContent = option.dataset.branch;
        document.getElementById('payment-type').textContent = option.dataset.paymentType || '-';
        groupInfo.style.display = 'block';
    } else {
        groupInfo.style.display = 'none';
    }
});
</script>
@endpush