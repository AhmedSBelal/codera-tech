{{-- resources/views/dashboard/reports/branch.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.reports.index.branch_report') . ' - ' . $branch->name)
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
        <form action="{{ route('dashboard.reports.branch', $branch) }}" method="GET" class="row g-3">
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

<!-- Branch Info -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h3 class="mb-0">{{ $branch->name }}</h3>
                <p class="text-muted mb-0">{{ $branch->address ?? '' }}</p>
            </div>
            <div class="col-md-6 text-md-end">
                <span class="badge {{ $branch->is_active ? 'bg-success' : 'bg-secondary' }} me-2">
                    {{ $branch->is_active ? __('dashboard.reports.index.active') : __('dashboard.reports.index.inactive') }}
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Statistics -->
<div class="row mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.reports.index.revenue') }}</div>
                <div class="h1 mb-0 text-success">{{ number_format($stats['revenue'], 2) }} EGP</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.reports.index.expenses') }}</div>
                <div class="h1 mb-0 text-danger">{{ number_format($stats['expenses'], 2) }} EGP</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.reports.index.instructor_payments') }}</div>
                <div class="h1 mb-0 text-warning">{{ number_format($stats['instructor_payments'], 2) }} EGP</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.reports.index.net_profit') }}</div>
                <div class="h1 mb-0 {{ $stats['net_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ number_format($stats['net_profit'], 2) }} EGP
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Details -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.reports.index.branch_stats') }}</h3>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.reports.index.active_students') }}</div>
                        <div class="datagrid-content">{{ $stats['students_count'] }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.reports.index.active_courses') }}</div>
                        <div class="datagrid-content">{{ $stats['courses_count'] }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.reports.index.profit_margin') }}</div>
                        <div class="datagrid-content">
                            @php
                                $margin = $stats['revenue'] > 0 
                                    ? ($stats['net_profit'] / $stats['revenue']) * 100 
                                    : 0;
                            @endphp
                            <span class="{{ $margin >= 0 ? 'text-success' : 'text-danger' }}">
                                {{ number_format($margin, 1) }}%
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.reports.index.expenses_breakdown') }}</h3>
            </div>
            <div class="card-body">
                @php
                    $totalOut = $stats['expenses'] + $stats['instructor_payments'];
                    $expensesRatio = $stats['revenue'] > 0 ? ($stats['expenses'] / $stats['revenue']) * 100 : 0;
                    $instructorRatio = $stats['revenue'] > 0 ? ($stats['instructor_payments'] / $stats['revenue']) * 100 : 0;
                @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>{{ __('dashboard.reports.index.operational_expenses') }}</span>
                        <span class="fw-bold text-danger">{{ number_format($expensesRatio, 1) }}%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-danger" style="width: {{ min(100, $expensesRatio) }}%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>{{ __('dashboard.reports.index.instructor_payments') }}</span>
                        <span class="fw-bold text-warning">{{ number_format($instructorRatio, 1) }}%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-warning" style="width: {{ min(100, $instructorRatio) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection