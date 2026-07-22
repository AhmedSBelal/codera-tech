{{-- resources/views/dashboard/expenses/show.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.expenses.index.expense_details'))
@section('page-pretitle', $expense->description)

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.expenses.edit', $expense) }}" class="btn btn-warning">
        <i class="ti ti-edit me-2"></i>{{ __('dashboard.expenses.index.edit') }}
    </a>
    <a href="{{ route('dashboard.expenses.index') }}" class="btn btn-secondary">
        <i class="ti ti-arrow-left me-2"></i>{{ __('dashboard.expenses.index.back') }}
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.expenses.index.expense_info') }}</h3>
                <span class="badge bg-danger-lt ms-auto">{{ number_format($expense->amount, 2) }} EGP</span>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">{{ __('dashboard.expenses.index.description') }}</dt>
                    <dd class="col-sm-8">{{ $expense->description }}</dd>

                    <dt class="col-sm-4">{{ __('dashboard.expenses.index.amount') }}</dt>
                    <dd class="col-sm-8 fw-bold text-danger">{{ number_format($expense->amount, 2) }} EGP</dd>

                    <dt class="col-sm-4">{{ __('dashboard.expenses.index.date') }}</dt>
                    <dd class="col-sm-8">{{ $expense->expense_date->format('Y-m-d') }}</dd>

                    <dt class="col-sm-4">{{ __('dashboard.expenses.index.category') }}</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-primary-lt">
                            {{ __('dashboard.expenses.index.category_' . $expense->category) }}
                        </span>
                    </dd>

                    <dt class="col-sm-4">{{ __('dashboard.expenses.index.branch') }}</dt>
                    <dd class="col-sm-8">{{ $expense->branch->name ?? '-' }}</dd>

                    <dt class="col-sm-4">{{ __('dashboard.expenses.index.recurring') }}</dt>
                    <dd class="col-sm-8">
                        @if($expense->is_recurring)
                            <span class="badge bg-warning-lt">
                                <i class="ti ti-refresh me-1"></i>{{ __('dashboard.expenses.index.yes') }}
                            </span>
                        @else
                            <span class="text-muted">{{ __('dashboard.expenses.index.no') }}</span>
                        @endif
                    </dd>

                    <dt class="col-sm-4">{{ __('dashboard.expenses.index.created_by') }}</dt>
                    <dd class="col-sm-8">{{ $expense->creator->name ?? '-' }}</dd>

                    <dt class="col-sm-4">{{ __('dashboard.expenses.index.created_at') }}</dt>
                    <dd class="col-sm-8">{{ $expense->created_at->format('Y-m-d H:i') }}</dd>
                </dl>

                @if($expense->course || $expense->group || $expense->campaign)
                    <hr>
                    <h5 class="mb-3">{{ __('dashboard.expenses.index.linked_to') }}</h5>
                    <div class="row">
                        @if($expense->course)
                            <div class="col-md-4">
                                <div class="card bg-blue-lt">
                                    <div class="card-body">
                                        <div class="text-muted small">{{ __('dashboard.expenses.index.course') }}</div>
                                        <div class="fw-bold">
                                            <a href="{{ route('dashboard.courses.show', $expense->course) }}" class="text-reset">
                                                {{ $expense->course->title }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($expense->group)
                            <div class="col-md-4">
                                <div class="card bg-purple-lt">
                                    <div class="card-body">
                                        <div class="text-muted small">{{ __('dashboard.expenses.index.group') }}</div>
                                        <div class="fw-bold">
                                            <a href="{{ route('dashboard.groups.show', $expense->group) }}" class="text-reset">
                                                {{ $expense->group->code }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($expense->campaign)
                            <div class="col-md-4">
                                <div class="card bg-orange-lt">
                                    <div class="card-body">
                                        <div class="text-muted small">{{ __('dashboard.expenses.index.campaign') }}</div>
                                        <div class="fw-bold">
                                            <a href="{{ route('dashboard.marketing-campaigns.show', $expense->campaign) }}" class="text-reset">
                                                {{ $expense->campaign->name }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection