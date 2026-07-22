@extends('layouts.app')

@section('page-pretitle', $group->code)
@section('page-title', __('dashboard.groups.members.edit_enrollment'))

@section('page-actions')
    <a href="{{ route('dashboard.groups.members.show', [$group, $member]) }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.groups.members.back_to_details') }}
    </a>
@endsection

@section('content')
<form action="{{ route('dashboard.groups.members.update', [$group, $member]) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row row-cards">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.groups.members.enrollment_details') }}</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.groups.members.student') }}</label>
                        <input type="text" class="form-control" value="{{ $member->student->name ?? '-' }} — {{ $member->student->email ?? '' }}" disabled>
                        <div class="form-hint">{{ __('dashboard.groups.members.student_not_editable') }}</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.groups.members.joined_at') }}</label>
                            <input type="date" name="joined_at"
                                class="form-control @error('joined_at') is-invalid @enderror"
                                value="{{ old('joined_at', $member->joined_at->format('Y-m-d')) }}" required>
                            @error('joined_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.groups.members.status') }}</label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                @foreach(['active', 'left', 'suspended', 'completed'] as $status)
                                    <option value="{{ $status }}" {{ old('status', $member->status) === $status ? 'selected' : '' }}>
                                        {{ __('dashboard.groups.members.status_options.' . $status) }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label class="form-label">{{ __('dashboard.groups.members.notes') }}</label>
                        <textarea name="notes" rows="3" class="form-control">{{ old('notes', $member->notes) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.groups.members.pricing') }}</h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-warning">
                        <i class="ti ti-alert-triangle me-2"></i>
                        {{ __('dashboard.groups.members.discount_edit_warning') }}
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">{{ __('dashboard.groups.members.current_total_cost') }}</label>
                            <input type="text" class="form-control" value="{{ number_format($member->total_cost, 2) }}" disabled>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('dashboard.groups.members.already_paid') }}</label>
                            <input type="text" class="form-control" value="{{ number_format($paidAmount, 2) }}" disabled>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('dashboard.groups.members.discount_amount') }}</label>
                            <input type="number" min="0" step="0.01" name="discount_amount"
                                class="form-control @error('discount_amount') is-invalid @enderror"
                                value="{{ old('discount_amount', $member->discount_amount) }}">
                            @error('discount_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    @if(session('error'))
                        <div class="text-danger small mt-2">{{ session('error') }}</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 1rem;">
                <div class="card-header">
                    <h3 class="card-title">{{ __('dashboard.groups.members.current_installments') }}</h3>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($member->installments as $installment)
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-medium">#{{ $installment->installment_number }}</div>
                                <div class="text-muted small">{{ $installment->due_date?->format('Y-m-d') ?? '-' }}</div>
                            </div>
                            <div class="text-end">
                                <div>{{ number_format($installment->due_amount, 2) }}</div>
                                <span class="badge {{ $installment->status->value === 'paid' ? 'bg-green' : 'bg-orange' }}">
                                    {{ __('dashboard.groups.members.installment_status.' . $installment->status->value) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="list-group-item text-muted">{{ __('dashboard.groups.members.no_installments') }}</div>
                    @endforelse
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary w-100">
                        {{ __('dashboard.groups.members.save_changes') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection