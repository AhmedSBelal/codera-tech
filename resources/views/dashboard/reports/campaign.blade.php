{{-- resources/views/dashboard/reports/campaign.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.reports.index.campaign_report') . ' - ' . $campaign->name)
@section('page-pretitle', __('dashboard.reports.index.reports'))

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.marketing-campaigns.show', $campaign) }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.reports.index.back') }}
    </a>
@endsection

@section('content')
<!-- Campaign Info -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h3 class="mb-0">{{ $campaign->name }}</h3>
                <p class="text-muted mb-0">
                    {{ $campaign->start_date->format('Y-m-d') }}
                    @if($campaign->end_date)
                        → {{ $campaign->end_date->format('Y-m-d') }}
                    @endif
                </p>
            </div>
            <div class="col-md-6 text-md-end">
                @php
                    $statusColors = [
                        'draft' => 'bg-secondary',
                        'active' => 'bg-success',
                        'completed' => 'bg-blue',
                        'cancelled' => 'bg-danger',
                    ];
                @endphp
                <span class="badge {{ $statusColors[$campaign->status] ?? 'bg-secondary' }}">
                    {{ __('dashboard.campaigns.index.' . $campaign->status) }}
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
                <div class="subheader">{{ __('dashboard.reports.index.budget') }}</div>
                <div class="h1 mb-0">{{ number_format($stats['budget'], 2) }} EGP</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.reports.index.spent') }}</div>
                <div class="h1 mb-0 text-danger">{{ number_format($stats['total_spent'], 2) }} EGP</div>
            </div>
        </div>
    </div>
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
                <div class="subheader">{{ __('dashboard.reports.index.roi') }}</div>
                <div class="h1 mb-0 {{ $stats['roi_percentage'] >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ $stats['roi_percentage'] }}%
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
                <h3 class="card-title">{{ __('dashboard.reports.index.campaign_performance') }}</h3>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.reports.index.students_acquired') }}</div>
                        <div class="datagrid-content">{{ $stats['students_acquired'] }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.reports.index.cost_per_student') }}</div>
                        <div class="datagrid-content">{{ number_format($stats['cost_per_student'], 2) }} EGP</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.reports.index.net_profit') }}</div>
                        <div class="datagrid-content {{ $stats['net_profit'] >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($stats['net_profit'], 2) }} EGP
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.reports.index.remaining_budget') }}</div>
                        <div class="datagrid-content">{{ number_format($stats['remaining_budget'], 2) }} EGP</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.reports.index.budget_usage') }}</h3>
            </div>
            <div class="card-body">
                @php
                    $budgetUsed = $campaign->budget > 0 
                        ? ($stats['total_spent'] / $campaign->budget) * 100 
                        : 0;
                @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>{{ __('dashboard.reports.index.budget_consumed') }}</span>
                        <span class="fw-bold {{ $budgetUsed > 100 ? 'text-danger' : ($budgetUsed > 80 ? 'text-warning' : 'text-success') }}">
                            {{ number_format($budgetUsed, 1) }}%
                        </span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar {{ $budgetUsed > 100 ? 'bg-danger' : ($budgetUsed > 80 ? 'bg-warning' : 'bg-success') }}" 
                             style="width: {{ min(100, $budgetUsed) }}%"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span>{{ __('dashboard.reports.index.revenue_vs_spent') }}</span>
                        <span class="fw-bold text-success">
                            @php
                                $revenueRatio = $stats['total_spent'] > 0 
                                    ? ($stats['revenue'] / $stats['total_spent']) * 100 
                                    : 0;
                            @endphp
                            {{ number_format($revenueRatio, 1) }}%
                        </span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" style="width: {{ min(100, $revenueRatio) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection