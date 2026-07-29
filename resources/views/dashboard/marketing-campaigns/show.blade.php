{{-- resources/views/dashboard/marketing-campaigns/show.blade.php --}}
@extends('layouts.app')

@section('page-title', $marketingCampaign->name)
@section('page-pretitle', __('dashboard.campaigns.show.campaign_details'))


@section('page-header')
<!-- -->
@endsection

@section('page-actions')
    @can(\App\Enums\Permission::EDIT_MARKETING_CAMPAIGNS->value)
        <a href="{{ route('dashboard.marketing-campaigns.edit', $marketingCampaign) }}" class="btn btn-warning">
            <x-icon name="edit" class="icon me-2" />{{ __('dashboard.campaigns.show.edit') }}
        </a>
    @endcan
    <a href="{{ route('dashboard.marketing-campaigns.index') }}" class="btn btn-secondary">
        <x-icon name="arrow-left" class="icon me-2" />{{ __('dashboard.campaigns.show.back') }}
    </a>
@endsection

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.campaigns.show.budget') }}</div>
                <div class="h1 mb-0">{{ number_format($marketingCampaign->budget, 2) }} EGP</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.campaigns.show.spent') }}</div>
                <div class="h1 mb-0 text-danger">{{ number_format($stats['total_spent'], 2) }} EGP</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.campaigns.show.remaining') }}</div>
                <div class="h1 mb-0 text-success">{{ number_format($stats['remaining_budget'], 2) }} EGP</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.campaigns.show.roi') }}</div>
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
                <h3 class="card-title">{{ __('dashboard.campaigns.show.campaign_info') }}</h3>
            </div>
            <div class="card-body">
                <dl>
                    <dt>{{ __('dashboard.campaigns.show.name') }}</dt>
                    <dd class="fw-bold">{{ $marketingCampaign->name }}</dd>

                    <dt>{{ __('dashboard.campaigns.show.status') }}</dt>
                    <dd>
                        {{-- ✅ استخدام الـ Enum مباشرة بدلاً من المصفوفة اليدوية --}}
                        <span class="badge bg-{{ $marketingCampaign->status->color() }}-lt text-{{ $marketingCampaign->status->color() }}">
                            <x-icon name="{{ $marketingCampaign->status->icon() }}" class="icon icon-sm me-1" />
                            {{ $marketingCampaign->status->label() }}
                        </span>
                    </dd>

                    <dt>{{ __('dashboard.campaigns.show.start_date') }}</dt>
                    <dd>{{ $marketingCampaign->start_date->format('Y-m-d') }}</dd>

                    @if($marketingCampaign->end_date)
                        <dt>{{ __('dashboard.campaigns.show.end_date') }}</dt>
                        <dd>{{ $marketingCampaign->end_date->format('Y-m-d') }}</dd>
                    @endif

                    {{-- ✅ استخدام Null Safe Operator (?->) لتجنب الأخطاء --}}
                    @if($marketingCampaign->course)
                        <dt>{{ __('dashboard.campaigns.show.course') }}</dt>
                        <dd>{{ $marketingCampaign->course->title ?? '-' }}</dd>
                    @endif

                    @if($marketingCampaign->branch)
                        <dt>{{ __('dashboard.campaigns.show.branch') }}</dt>
                        <dd>{{ $marketingCampaign->branch->name ?? '-' }}</dd>
                    @endif

                    @if($marketingCampaign->description)
                        <dt>{{ __('dashboard.campaigns.show.description') }}</dt>
                        <dd class="text-muted">{{ $marketingCampaign->description }}</dd>
                    @endif
                </dl>
            </div>
        </div>

        <!-- ROI Stats -->
        <div class="card mt-3">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.campaigns.show.performance') }}</h3>
            </div>
            <div class="card-body">
                <div class="datagrid">
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.campaigns.show.students_acquired') }}</div>
                        <div class="datagrid-content fw-bold">{{ $stats['students_count'] }}</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.campaigns.show.revenue') }}</div>
                        <div class="datagrid-content text-success fw-bold">{{ number_format($stats['revenue'], 2) }} EGP</div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.campaigns.show.net_profit') }}</div>
                        @php $netProfit = $stats['revenue'] - $stats['total_spent']; @endphp
                        <div class="datagrid-content fw-bold {{ $netProfit >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($netProfit, 2) }} EGP
                        </div>
                    </div>
                    <div class="datagrid-item">
                        <div class="datagrid-title">{{ __('dashboard.campaigns.show.cost_per_student') }}</div>
                        <div class="datagrid-content">
                            {{ $stats['students_count'] > 0 ? number_format($stats['total_spent'] / $stats['students_count'], 2) : '0.00' }} EGP
                        </div>
                    </div>
                </div>

                <div class="progress mt-4" style="height: 8px;">
                    @php
                        $budgetUsed = $marketingCampaign->budget > 0 
                            ? ($stats['total_spent'] / $marketingCampaign->budget) * 100 
                            : 0;
                    @endphp
                    <div class="progress-bar {{ $budgetUsed > 100 ? 'bg-danger' : ($budgetUsed > 80 ? 'bg-warning' : 'bg-success') }}" 
                         style="width: {{ min(100, $budgetUsed) }}%">
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-1">
                    <small class="text-muted">{{ __('dashboard.campaigns.show.budget_usage') }}</small>
                    <small class="fw-bold">{{ number_format($budgetUsed, 1) }}%</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Expenses -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.campaigns.show.expenses') }}</h3>
                <div class="card-actions">
                    @can(\App\Enums\Permission::CREATE_EXPENSES->value) {{-- تأكد من اسم الصلاحية --}}
                        <a href="{{ route('dashboard.expenses.create', ['campaign_id' => $marketingCampaign->id]) }}" 
                           class="btn btn-primary btn-sm">
                            <x-icon name="plus" class="icon me-1" />{{ __('dashboard.campaigns.show.add_expense') }}
                        </a>
                    @endcan
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>{{ __('dashboard.campaigns.show.date') }}</th>
                            <th>{{ __('dashboard.campaigns.show.description') }}</th>
                            <th>{{ __('dashboard.campaigns.show.category') }}</th>
                            <th class="text-end">{{ __('dashboard.campaigns.show.amount') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($marketingCampaign->expenses as $expense)
                            <tr>
                                <td class="text-nowrap">{{ $expense->expense_date->format('Y-m-d') }}</td>
                                <td>{{ Str::limit($expense->description, 50) }}</td>
                                <td>
                                    <span class="badge bg-primary-lt">
                                        {{ __('dashboard.expenses.show.category_' . $expense->category) }}
                                    </span>
                                </td>
                                <td class="text-end fw-bold text-danger">{{ number_format($expense->amount, 2) }} EGP</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <x-icon name="receipt-off" class="icon icon-2x mb-2" />
                                    <br>{{ __('dashboard.campaigns.show.no_expenses') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($marketingCampaign->expenses->isNotEmpty())
                        <tfoot>
                            <tr class="table-active">
                                <td colspan="3" class="text-end fw-bold">{{ __('dashboard.campaigns.show.total') }}:</td>
                                {{-- ✅ استخدام المتغير المحسوب مسبقاً بدلاً من إعادة الحساب --}}
                                <td class="text-end fw-bold text-danger">{{ number_format($stats['total_spent'], 2) }} EGP</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection