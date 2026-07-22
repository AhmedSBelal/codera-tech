{{-- resources/views/dashboard/instructor-payments/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.instructor_payments.index.title'))
@section('page-pretitle', __('dashboard.instructor_payments.index.management'))

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.instructor-payments.create') }}" class="btn btn-primary">
        <i class="ti ti-plus me-2"></i>{{ __('dashboard.instructor_payments.index.create_payment') }}
    </a>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-sm-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.instructor_payments.index.total_payments') }}</div>
                <div class="h1 mb-0">{{ $stats['total'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.instructor_payments.index.pending_amount') }}</div>
                <div class="h1 mb-0 text-warning">{{ number_format($stats['pending_amount'], 2) }} EGP</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.instructor_payments.index.paid_amount') }}</div>
                <div class="h1 mb-0 text-success">{{ number_format($stats['paid_amount'], 2) }} EGP</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.instructor_payments.index.payments_list') }}</h3>
    </div>

    <x-table-filter
        :action="route('dashboard.instructor-payments.index')"
        :search-placeholder="__('dashboard.instructor_payments.index.search_instructors')"
    >
        <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.instructor_payments.index.status') }}</label>
            <select name="status" class="form-select">
                <option value="">{{ __('dashboard.instructor_payments.index.all_status') }}</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>{{ __('dashboard.instructor_payments.index.pending') }}</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>{{ __('dashboard.instructor_payments.index.approved') }}</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>{{ __('dashboard.instructor_payments.index.paid') }}</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>{{ __('dashboard.instructor_payments.index.rejected') }}</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.instructor_payments.index.date_from') }}</label>
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>

        <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.instructor_payments.index.date_to') }}</label>
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
    </x-table-filter>

    <x-data-table
        id="instructor-payments-table"
        :show-checkboxes="false"
        :has-rows="$payments->isNotEmpty()"
        :empty-title="__('dashboard.instructor_payments.index.no_payments_found')"
        :empty-colspan="8"
    >
        <x-slot:header>
            <th>{{ __('dashboard.instructor_payments.index.instructor') }}</th>
            <th>{{ __('dashboard.instructor_payments.index.group') }}</th>
            <th>{{ __('dashboard.instructor_payments.index.course') }}</th>
            <th>{{ __('dashboard.instructor_payments.index.amount') }}</th>
            <th>{{ __('dashboard.instructor_payments.index.payment_date') }}</th>
            <th>{{ __('dashboard.instructor_payments.index.method') }}</th>
            <th>{{ __('dashboard.instructor_payments.index.status') }}</th>
            <th class="w-1">{{ __('dashboard.instructor_payments.index.actions') }}</th>
        </x-slot:header>

        <x-slot:emptyIcon>
            <i class="ti ti-wallet display-4 text-muted"></i>
        </x-slot:emptyIcon>

        <x-slot:emptyAction>
            <a href="{{ route('dashboard.instructor-payments.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-2"></i>{{ __('dashboard.instructor_payments.index.create_first_payment') }}
            </a>
        </x-slot:emptyAction>

        @foreach($payments as $payment)
            <tr>
                <td>
                    <div class="font-weight-medium">{{ $payment->instructor->name }}</div>
                    <div class="text-muted small">{{ $payment->branch->name }}</div>
                </td>
                <td>
                    <a href="{{ route('dashboard.groups.show', $payment->group) }}" class="text-reset">
                        {{ $payment->group->code }}
                    </a>
                </td>
                <td>{{ $payment->group->course->title }}</td>
                <td class="fw-bold">{{ number_format($payment->amount, 2) }} EGP</td>
                <td>{{ $payment->payment_date->format('Y-m-d') }}</td>
                <td>
                    <span class="badge bg-primary-lt">{{ $payment->payment_method }}</span>
                </td>
                <td>
                    @php
                        $statusColors = [
                            'pending' => 'bg-warning-lt text-warning',
                            'approved' => 'bg-info-lt text-info',
                            'paid' => 'bg-success-lt text-success',
                            'rejected' => 'bg-danger-lt text-danger',
                        ];
                    @endphp
                    <span class="badge {{ $statusColors[$payment->status] ?? 'bg-secondary-lt' }}">
                        {{ __('dashboard.instructor_payments.index.' . $payment->status) }}
                    </span>
                </td>
                <td>
                    <div class="btn-list flex-nowrap">
                        @if($payment->status === 'pending')
                            <form action="{{ route('dashboard.instructor-payments.approve', $payment) }}" 
                                  method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-icon btn-ghost-success"
                                        title="{{ __('dashboard.instructor_payments.index.approve') }}">
                                    <i class="ti ti-check"></i>
                                </button>
                            </form>
                        @endif
                        @if($payment->status === 'approved')
                            <form action="{{ route('dashboard.instructor-payments.pay', $payment) }}" 
                                  method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-icon btn-ghost-primary"
                                        title="{{ __('dashboard.instructor_payments.index.mark_paid') }}">
                                    <i class="ti ti-cash"></i>
                                </button>
                            </form>
                        @endif
                        @if($payment->status !== 'paid')
                            <form action="{{ route('dashboard.instructor-payments.destroy', $payment) }}" 
                                  method="POST" class="d-inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-icon btn-ghost-danger"
                                        title="{{ __('dashboard.instructor_payments.index.delete') }}">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @endforeach
    </x-data-table>

    <x-pagination :paginator="$payments" />
</div>
@endsection

@push('js')
<script>
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: '{{ __("dashboard.instructor_payments.index.delete_confirm_title") }}',
            text: '{{ __("dashboard.instructor_payments.index.delete_confirm") }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '{{ __("dashboard.instructor_payments.index.yes_delete") }}',
            cancelButtonText: '{{ __("dashboard.instructor_payments.index.cancel") }}'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>
@endpush