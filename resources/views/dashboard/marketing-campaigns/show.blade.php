{{-- resources/views/dashboard/marketing-campaigns/show.blade.php --}}
@extends('layouts.app')

@section('page-title', $marketingCampaign->name)
@section('page-pretitle', __('dashboard.campaigns.index.campaign_details'))

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.marketing-campaigns.edit', $marketingCampaign) }}" class="btn btn-warning">
        <i class="ti ti-edit me-2"></i>{{ __('dashboard.campaigns.index.edit') }}
    </a>
    <a href="{{ route('dashboard.marketing-campaigns.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.campaigns.index.back') }}
    </a>
@endsection

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.campaigns.index.budget') }}</div>
                <div class="h1 mb-0">{{ number_format($marketingCampaign->budget, 2) }} EGP</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.campaigns.index.spent') }}</div>
                <div class="h1 mb-0 text-danger">{{ number_format($stats['total_spent'], 2) }} EGP</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.campaigns.index.remaining') }}</div>
                <div class="h1 mb-0 text-success">{{ number_format($stats['remaining_budget'], 2) }} EGP</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.campaigns.index.roi') }}</div>
                <div class="h1 mb-0 {{ $stats['roi_percentage'] >= 0 ? 'text-success' : 'text-danger' }}">
                    {{ $stats['roi_percentage'] }}%
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Campaign Info -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.campaigns.index.campaign_info') }}</h3>
            </div>
            <div class="card-body">
                <dl>
                    <dt>{{ __('dashboard.campaigns.index.name') }}</dt>
                    <dd class="fw-bold">{{ $marketingCampaign->name }}</dd>

                    <dt>{{ __('dashboard.campaigns.index.status') }}</dt>
                    <dd>
                        @php
                            $statusColors = [
                                'draft' => 'bg-secondary',
                                'active' => 'bg-success',
                                'completed' => 'bg-blue',
                                'cancelled' => 'bg-danger',
                            ];
                        @endphp
                        <span class="badge {{ $statusColors[$marketingCampaign->status] ?? 'bg-secondary' }}">
                            {{ __('dashboard.campaigns.index.' . $marketingCampaign->status) }}
                        </span>
                    </dd>

                    <dt>{{ __('dashboard.campaigns.index.start_date') }}</dt>
                    <dd>{{ $marketingCampaign->start_date->format('Y-m-d') }}</dd>

                    @if($marketingCampaign->end_date)
                        <dt>{{ __('dashboard.campaigns.index.end_date') }}</dt>
                        <dd>{{ $marketingCampaign->end_date->format('Y-m-d') }}</dd>
                    @endif

                    @if($marketingCampaign->course)
                        <dt>{{ __('dashboard.campaigns.index.course') }}</dt>
                        <dd>{{ $marketingCampaign->course->title }}</dd>
                    @endif

                    @if($marketingCampaign->branch)
                        <dt>{{ __('dashboard.campaigns.index.branch') }}</dt>
                        <dd>{{ $marketingCampaign->branch->name }}</dd>
                    @endif

                    @if($marketingCampaign->description)
                        <dt>{{ __('dashboard.campaigns.index.description') }}</dt>
                        <dd>{{ $marketingCampaign->description }}</dd>
                    @endif
                </dl>
            </div>
        </div>

        <!-- ROI Stats -->
        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.campaigns.index.performance') }}</h3>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.campaigns.index.students_acquired') }}</div>
                        <div class="datagrid-content">{{ $stats['students_count'] }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.campaigns.index.revenue') }}</div>
                        <div class="datagrid-content text-success">{{ number_format($stats['revenue'], 2) }} EGP</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.campaigns.index.net_profit') }}</div>
                        <div class="datagrid-content {{ $stats['revenue'] - $stats['total_spent'] >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($stats['revenue'] - $stats['total_spent'], 2) }} EGP
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.campaigns.index.cost_per_student') }}</div>
                        <div class="datagrid-content">
                            {{ $stats['students_count'] > 0 ? number_format($stats['total_spent'] / $stats['students_count'], 2) : 0 }} EGP
                        </div>
                    </div>
                </div>

                <div class="progress mt-3" style="height: 10px;">
                    @php
                        $budgetUsed = $marketingCampaign->budget > 0 
                            ? ($stats['total_spent'] / $marketingCampaign->budget) * 100 
                            : 0;
                    @endphp
                    <div class="progress-bar {{ $budgetUsed > 100 ? 'bg-danger' : ($budgetUsed > 80 ? 'bg-warning' : 'bg-success') }}" 
                         style="width: {{ min(100, $budgetUsed) }}%">
                        {{ number_format($budgetUsed, 1) }}%
                    </div>
                </div>
                <small class="text-muted">{{ __('dashboard.campaigns.index.budget_usage') }}</small>
            </div>
        </div>
    </div>

    <!-- Expenses -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.campaigns.index.expenses') }}</h3>
                <div class="card-actions">
                    <a href="{{ route('dashboard.expenses.create', ['campaign_id' => $marketingCampaign->id]) }}" 
                       class="btn btn-primary btn-sm">
                        <i class="ti ti-plus me-1"></i>{{ __('dashboard.campaigns.index.add_expense') }}
                    </a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>{{ __('dashboard.campaigns.index.date') }}</th>
                            <th>{{ __('dashboard.campaigns.index.description') }}</th>
                            <th>{{ __('dashboard.campaigns.index.category') }}</th>
                            <th>{{ __('dashboard.campaigns.index.amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($marketingCampaign->expenses as $expense)
                            <tr>
                                <td>{{ $expense->expense_date->format('Y-m-d') }}</td>
                                <td>{{ $expense->description }}</td>
                                <td>
                                    <span class="badge bg-primary-lt">
                                        {{ __('dashboard.expenses.index.category_' . $expense->category) }}
                                    </span>
                                </td>
                                <td class="fw-bold text-danger">{{ number_format($expense->amount, 2) }} EGP</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    {{ __('dashboard.campaigns.index.no_expenses') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($marketingCampaign->expenses->isNotEmpty())
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">{{ __('dashboard.campaigns.index.total') }}:</td>
                                <td class="fw-bold text-danger">{{ number_format($marketingCampaign->expenses->sum('amount'), 2) }} EGP</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection