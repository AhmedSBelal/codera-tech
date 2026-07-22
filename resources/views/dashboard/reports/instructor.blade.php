{{-- resources/views/dashboard/reports/instructor.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.reports.index.instructor_report') . ' - ' . $instructor->name)
@section('page-pretitle', __('dashboard.reports.index.reports'))

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.reports.dashboard') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.reports.index.back') }}
    </a>
@endsection

@section('content')
<!-- Date Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('dashboard.reports.instructor', $instructor) }}" method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">{{ __('dashboard.reports.index.date_from') }}</label>
                <input type="date" name="date_from" class="form-control" value="{{ $startDate instanceof \Carbon\Carbon ? $startDate->format('Y-m-d') : $startDate }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">{{ __('dashboard.reports.index.date_to') }}</label>
                <input type="date" name="date_to" class="form-control" value="{{ $endDate instanceof \Carbon\Carbon ? $endDate->format('Y-m-d') : $endDate }}">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-filter me-2"></i>{{ __('dashboard.reports.index.apply') }}
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Instructor Info -->
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-center">
            <span class="avatar avatar-lg me-3" style="background-image: url({{ $instructor->avatar ?? asset('images/default-avatar.png') }})"></span>
            <div>
                <h3 class="mb-0">{{ $instructor->name }}</h3>
                <p class="text-muted mb-0">{{ $instructor->email }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Statistics -->
<div class="row mb-4">
    <div class="col-sm-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.reports.index.active_groups') }}</div>
                <div class="h1 mb-0">{{ $stats['groups_count'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.reports.index.pending_amount') }}</div>
                <div class="h1 mb-0 text-warning">{{ number_format($stats['pending_amount'], 2) }} EGP</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.reports.index.paid_amount') }}</div>
                <div class="h1 mb-0 text-success">{{ number_format($stats['paid_amount'], 2) }} EGP</div>
            </div>
        </div>
    </div>
</div>

<!-- Payments History -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.reports.index.payments_history') }}</h3>
    </div>
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>{{ __('dashboard.reports.index.date') }}</th>
                    <th>{{ __('dashboard.reports.index.group') }}</th>
                    <th>{{ __('dashboard.reports.index.course') }}</th>
                    <th>{{ __('dashboard.reports.index.amount') }}</th>
                    <th>{{ __('dashboard.reports.index.method') }}</th>
                    <th>{{ __('dashboard.reports.index.status') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>{{ $payment->payment_date->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ route('dashboard.groups.show', $payment->group) }}" class="text-reset">
                                {{ $payment->group->code }}
                            </a>
                        </td>
                        <td>{{ $payment->group->course->title }}</td>
                        <td class="fw-bold">{{ number_format($payment->amount, 2) }} EGP</td>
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
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            {{ __('dashboard.reports.index.no_payments') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($payments->hasPages())
        <div class="card-footer">
            {{ $payments->links() }}
        </div>
    @endif
</div>
@endsection