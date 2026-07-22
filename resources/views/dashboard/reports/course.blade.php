{{-- resources/views/dashboard/reports/course.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.reports.index.course_report') . ' - ' . $course->title)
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
        <form action="{{ route('dashboard.reports.course', $course) }}" method="GET" class="row g-3">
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

<!-- Course Info -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h3 class="mb-0">{{ $course->title }}</h3>
                <p class="text-muted mb-0">{{ $course->slug }}</p>
            </div>
            <div class="col-md-6 text-md-end">
                <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }} me-2">
                    {{ $course->is_active ? __('dashboard.reports.index.active') : __('dashboard.reports.index.inactive') }}
                </span>
                <span class="badge bg-primary-lt">{{ $stats['groups_count'] }} {{ __('dashboard.reports.index.groups') }}</span>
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
                <div class="subheader">{{ __('dashboard.reports.index.direct_expenses') }}</div>
                <div class="h1 mb-0 text-danger">{{ number_format($stats['direct_expenses'], 2) }} EGP</div>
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
                <h3 class="card-title">{{ __('dashboard.reports.index.students_stats') }}</h3>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.reports.index.active_students') }}</div>
                        <div class="datagrid-content">{{ $stats['students_count'] }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.reports.index.profit_per_student') }}</div>
                        <div class="datagrid-content {{ $stats['profit_per_student'] >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($stats['profit_per_student'], 2) }} EGP
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.reports.index.revenue_per_student') }}</div>
                        <div class="datagrid-content">
                            {{ $stats['students_count'] > 0 ? number_format($stats['revenue'] / $stats['students_count'], 2) : 0 }} EGP
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.reports.index.profitability') }}</h3>
            </div>
            <div class="card-body">
                @php
                    $profitMargin = $stats['revenue'] > 0 
                        ? ($stats['net_profit'] / $stats['revenue']) * 100 
                        : 0;
                @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>{{ __('dashboard.reports.index.profit_margin') }}</span>
                        <span class="fw-bold {{ $profitMargin >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($profitMargin, 1) }}%
                        </span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar {{ $profitMargin >= 0 ? 'bg-success' : 'bg-danger' }}" 
                             style="width: {{ min(100, abs($profitMargin)) }}%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>{{ __('dashboard.reports.index.expenses_ratio') }}</span>
                        <span class="fw-bold text-danger">
                            @php
                                $expensesRatio = $stats['revenue'] > 0 
                                    ? ($stats['total_expenses'] / $stats['revenue']) * 100 
                                    : 0;
                            @endphp
                            {{ number_format($expensesRatio, 1) }}%
                        </span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-danger" style="width: {{ min(100, $expensesRatio) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection