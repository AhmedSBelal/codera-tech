{{-- resources/views/dashboard/groups/members/edit.blade.php --}}
{{-- @extends('layouts.app')

@section('page-pretitle', $group->code)
@section('page-title', __('dashboard.groups.members.edit.edit_enrollment'))

@section('page-header')
    <!--  -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.groups.members.show', [$group, $member]) }}" class="btn btn-ghost-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.groups.members.edit.back_to_details') }}
    </a>
@endsection

@section('content')
<form action="{{ route('dashboard.groups.members.update', [$group, $member]) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row row-cards">
        <div class="col-lg-8">
            <!-- ════════════════════════════════════════════════════
                Enrollment Details
            ════════════════════════════════════════════════════ -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="ti ti-user-edit me-2"></i>
                        {{ __('dashboard.groups.members.edit.enrollment_details') }}
                    </h3>
                </div>
                <div class="card-body">
                    <!-- Student Info -->
                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.groups.members.edit.student') }}</label>
                        <div class="d-flex align-items-center p-3 bg-primary-lt rounded">
                            <span class="avatar avatar-md me-3" 
                                  style="background-image: url({{ $member->student->avatar ?? asset('defaults/images/user-placeholder.jpg') }})"></span>
                            <div class="flex-grow-1">
                                <div class="fw-bold">{{ $member->student->name ?? '-' }}</div>
                                <small class="text-muted">{{ $member->student->email ?? '' }}</small>
                            </div>
                        </div>
                        <div class="form-hint mt-2">
                            <i class="ti ti-info-circle me-1"></i>
                            {{ __('dashboard.groups.members.edit.student_not_editable') }}
                        </div>
                    </div>

                    <div class="row g-3">
                        <!-- Joined At -->
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.groups.members.edit.joined_at') }}</label>
                            <input type="date" name="joined_at"
                                class="form-control @error('joined_at') is-invalid @enderror"
                                value="{{ old('joined_at', $member->joined_at->format('Y-m-d')) }}" required>
                            @error('joined_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.groups.members.edit.status') }}</label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                @foreach(\App\Enums\GroupMemberStatus::cases() as $status)
                                    <option value="{{ $status->value }}" {{ old('status', $member->status->value ?? $member->status) === $status->value ? 'selected' : '' }}>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="mb-3 mt-3">
                        <label class="form-label">{{ __('dashboard.groups.members.edit.notes') }}</label>
                        <textarea name="notes" rows="3" 
                            class="form-control @error('notes') is-invalid @enderror"
                            placeholder="{{ __('dashboard.groups.members.edit.notes_placeholder') }}">{{ old('notes', $member->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- ════════════════════════════════════════════════════
                Pricing
            ═══════════════════════════════════════════════════ -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="ti ti-coin me-2"></i>
                        {{ __('dashboard.groups.members.edit.pricing') }}
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="ti ti-info-circle me-2"></i>
                        {{ __('dashboard.groups.members.edit.discount_edit_warning') }}
                    </div>

                    <div class="row g-3">
                        <!-- Current Total Cost -->
                        <div class="col-md-4">
                            <label class="form-label">{{ __('dashboard.groups.members.edit.current_total_cost') }}</label>
                            <div class="input-group">
                                <input type="text" class="form-control bg-primary-lt" 
                                       value="{{ number_format($member->total_cost, 2) }}" disabled>
                                <span class="input-group-text">EGP</span>
                            </div>
                        </div>

                        <!-- Already Paid -->
                        <div class="col-md-4">
                            <label class="form-label">{{ __('dashboard.groups.members.edit.already_paid') }}</label>
                            <div class="input-group">
                                <input type="text" class="form-control bg-primary-lt text-success fw-bold" 
                                       value="{{ number_format($paidAmount, 2) }}" disabled>
                                <span class="input-group-text">EGP</span>
                            </div>
                        </div>

                        <!-- Discount Amount -->
                        <div class="col-md-4">
                            <label class="form-label">{{ __('dashboard.groups.members.edit.discount_amount') }}</label>
                            <div class="input-group">
                                <input type="number" min="0" step="0.01" name="discount_amount"
                                    class="form-control @error('discount_amount') is-invalid @enderror"
                                    value="{{ old('discount_amount', $member->discount_amount) }}"
                                    placeholder="0.00">
                                <span class="input-group-text">EGP</span>
                            </div>
                            @error('discount_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger mt-3">
                            <i class="ti ti-alert-circle me-2"></i>
                            {{ session('error') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- ════════════════════════════════════════════════════
            Sidebar - Installments
        ════════════════════════════════════════════════════ -->
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 1rem;">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="ti ti-calendar-stats me-2"></i>
                        {{ __('dashboard.groups.members.edit.current_installments') }}
                    </h3>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($member->installments as $installment)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm bg-{{ $installment->status->color() }}-lt text-{{ $installment->status->color() }} me-2">
                                        <i class="ti ti-{{ $installment->status->icon() }}"></i>
                                    </div>
                                    <div>
                                        <div class="fw-medium">#{{ $installment->installment_number }}</div>
                                        <div class="text-muted small">
                                            <i class="ti ti-calendar me-1"></i>
                                            {{ $installment->due_date?->format('Y-m-d') ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold">{{ number_format($installment->due_amount, 2) }} <small class="text-muted">EGP</small></div>
                                    {!! $installment->status->badge() !!}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="list-group-item text-center text-muted py-4">
                            <i class="ti ti-calendar-off display-4"></i>
                            <p class="mt-2 mb-0">{{ __('dashboard.groups.members.edit.no_installments') }}</p>
                        </div>
                    @endforelse
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="ti ti-device-floppy me-2"></i>
                        {{ __('dashboard.groups.members.edit.save_changes') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection --}}



{{-- resources/views/dashboard/groups/members/edit.blade.php --}}
@extends('layouts.app')

@section('page-pretitle', $group->code)
@section('page-title', __('dashboard.groups.members.edit.edit_enrollment'))

@section('page-header')
    <!--  -->
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.groups.members.show', [$group->id, $member->id]) }}" class="btn btn-ghost-secondary">
        <x-icon name="arrow-left" class="icon me-2" />
        {{ __('dashboard.groups.members.edit.back_to_details') }}
    </a>
@endsection

@section('content')
<form action="{{ route('dashboard.groups.members.update', [$group->id, $member->id]) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row row-cards">
        <div class="col-lg-8">
            {{-- ════════════════════════════════════════════════════
                Enrollment Details
            ════════════════════════════════════════════════════ --}}
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <x-icon name="edit" class="icon me-2" />
                        {{ __('dashboard.groups.members.edit.enrollment_details') }}
                    </h3>
                </div>
                <div class="card-body">
                    {{-- Student Info --}}
                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.groups.members.edit.student') }}</label>
                        <div class="d-flex align-items-center p-3 bg-light-lt rounded">
                            <span class="avatar avatar-md bg-secondary-lt text-secondary me-3">
                                <x-icon name="user" class="icon" />
                            </span>
                            <div class="flex-grow-1">
                                <div class="fw-bold">{{ $member->student->name ?? '-' }}</div>
                                <small class="text-muted">{{ $member->student->email ?? '' }}</small>
                            </div>
                        </div>
                        <div class="form-hint mt-2">
                            <x-icon name="info-circle" class="icon icon-sm me-1" />
                            {{ __('dashboard.groups.members.edit.student_not_editable') }}
                        </div>
                    </div>

                    <div class="row g-3">
                        {{-- Joined At --}}
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.groups.members.edit.joined_at') }}</label>
                            <input type="date" name="joined_at"
                                class="form-control @error('joined_at') is-invalid @enderror"
                                value="{{ old('joined_at', $member->joined_at->format('Y-m-d')) }}" required>
                            @error('joined_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="col-md-6">
                            <label class="form-label required">{{ __('dashboard.groups.members.edit.status') }}</label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                @foreach(\App\Enums\GroupMemberStatus::cases() as $status)
                                    <option value="{{ $status->value }}" {{ old('status', $member->status->value ?? $member->status) === $status->value ? 'selected' : '' }}>
                                        {{ $status->label() }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Notes --}}
                    <div class="mb-3 mt-3">
                        <label class="form-label">{{ __('dashboard.groups.members.edit.notes') }}</label>
                        <textarea name="notes" rows="3" 
                            class="form-control @error('notes') is-invalid @enderror"
                            placeholder="{{ __('dashboard.groups.members.edit.notes_placeholder') }}">{{ old('notes', $member->notes) }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ════════════════════════════════════════════════════
                Pricing
            ═══════════════════════════════════════════════════ --}}
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <x-icon name="coin" class="icon me-2" />
                        {{ __('dashboard.groups.members.edit.pricing') }}
                    </h3>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <x-icon name="info-circle" class="icon me-2" />
                        {{ __('dashboard.groups.members.edit.discount_edit_warning') }}
                    </div>

                    <div class="row g-3">
                        {{-- Current Total Cost --}}
                        <div class="col-md-4">
                            <label class="form-label">{{ __('dashboard.groups.members.edit.current_total_cost') }}</label>
                            <div class="input-group">
                                <input type="text" class="form-control bg-light-lt" 
                                       value="{{ number_format($member->total_cost, 2) }}" disabled>
                                <span class="input-group-text">EGP</span>
                            </div>
                        </div>

                        {{-- Already Paid --}}
                        <div class="col-md-4">
                            <label class="form-label">{{ __('dashboard.groups.members.edit.already_paid') }}</label>
                            <div class="input-group">
                                <input type="text" class="form-control bg-light-lt text-success fw-bold" 
                                       value="{{ number_format($paidAmount, 2) }}" disabled>
                                <span class="input-group-text">EGP</span>
                            </div>
                        </div>

                        {{-- Discount Amount --}}
                        <div class="col-md-4">
                            <label class="form-label">{{ __('dashboard.groups.members.edit.discount_amount') }}</label>
                            <div class="input-group">
                                <input type="number" min="0" step="0.01" name="discount_amount"
                                    class="form-control @error('discount_amount') is-invalid @enderror"
                                    value="{{ old('discount_amount', $member->discount_amount) }}"
                                    placeholder="0.00">
                                <span class="input-group-text">EGP</span>
                            </div>
                            @error('discount_amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger mt-3">
                            <x-icon name="alert-circle" class="icon me-2" />
                            {{ session('error') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ════════════════════════════════════════════════════
            Sidebar - Installments
        ════════════════════════════════════════════════════ --}}
        <div class="col-lg-4">
            <div class="card sticky-top" style="top: 1rem;">
                <div class="card-header">
                    <h3 class="card-title">
                        <x-icon name="calendar-stats" class="icon me-2" />
                        {{ __('dashboard.groups.members.edit.current_installments') }}
                    </h3>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($member->installments as $installment)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm bg-{{ $installment->status->color() }}-lt text-{{ $installment->status->color() }} me-2">
                                        <x-icon name="{{ $installment->status->icon() }}" class="icon" />
                                    </div>
                                    <div>
                                        <div class="fw-medium">#{{ $installment->installment_number }}</div>
                                        <div class="text-muted small">
                                            <x-icon name="calendar" class="icon icon-sm me-1" />
                                            {{ $installment->due_date?->format('Y-m-d') ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold">{{ number_format($installment->due_amount, 2) }} <small class="text-muted">EGP</small></div>
                                    {!! $installment->status->badge() !!}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="list-group-item text-center text-muted py-4">
                            <x-icon name="calendar-off" class="icon icon-4x" />
                            <p class="mt-2 mb-0">{{ __('dashboard.groups.members.edit.no_installments') }}</p>
                        </div>
                    @endforelse
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary w-100">
                        <x-icon name="save" class="icon me-2" />
                        {{ __('dashboard.groups.members.edit.save_changes') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection