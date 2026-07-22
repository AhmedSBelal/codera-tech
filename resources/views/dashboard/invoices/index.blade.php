{{-- resources/views/dashboard/invoices/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.invoices.index.title'))
@section('page-pretitle', __('dashboard.invoices.index.management'))

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.invoices.create') }}" class="btn btn-primary">
        <i class="ti ti-plus me-2"></i>{{ __('dashboard.invoices.index.create_invoice') }}
    </a>
@endsection

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.invoices.index.total_invoices') }}</div>
                <div class="h1 mb-0">{{ number_format($stats['total']) }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.invoices.index.total_amount') }}</div>
                <div class="h1 mb-0">{{ number_format($stats['total_amount'], 2) }} EGP</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.invoices.index.paid_amount') }}</div>
                <div class="h1 mb-0 text-success">{{ number_format($stats['paid_amount'], 2) }} EGP</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.invoices.index.remaining_amount') }}</div>
                <div class="h1 mb-0 text-danger">{{ number_format($stats['remaining_amount'], 2) }} EGP</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.invoices.index.invoices_list') }}</h3>
    </div>

    <x-table-filter
        :action="route('dashboard.invoices.index')"
        :search-placeholder="__('dashboard.invoices.index.search_invoices')"
    >
        <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.invoices.index.status') }}</label>
            <select name="status" class="form-select">
                <option value="">{{ __('dashboard.invoices.index.all_status') }}</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>{{ __('dashboard.invoices.index.pending') }}</option>
                <option value="partial" {{ request('status') === 'partial' ? 'selected' : '' }}>{{ __('dashboard.invoices.index.partial') }}</option>
                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>{{ __('dashboard.invoices.index.paid') }}</option>
                <option value="overdue" {{ request('status') === 'overdue' ? 'selected' : '' }}>{{ __('dashboard.invoices.index.overdue') }}</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>{{ __('dashboard.invoices.index.cancelled') }}</option>
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.invoices.index.date_from') }}</label>
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>

        <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.invoices.index.date_to') }}</label>
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
    </x-table-filter>

    <x-data-table
        id="invoices-table"
        :show-checkboxes="false"
        :has-rows="$invoices->isNotEmpty()"
        :empty-title="__('dashboard.invoices.index.no_invoices_found')"
        :empty-colspan="8"
    >
        <x-slot:header>
            <th>{{ __('dashboard.invoices.index.invoice_number') }}</th>
            <th>{{ __('dashboard.invoices.index.student') }}</th>
            <th>{{ __('dashboard.invoices.index.course') }}</th>
            <th>{{ __('dashboard.invoices.index.total_amount') }}</th>
            <th>{{ __('dashboard.invoices.index.paid_amount') }}</th>
            <th>{{ __('dashboard.invoices.index.status') }}</th>
            <th>{{ __('dashboard.invoices.index.issued_at') }}</th>
            <th class="w-1">{{ __('dashboard.invoices.index.actions') }}</th>
        </x-slot:header>

        <x-slot:emptyIcon>
            <i class="ti ti-file-invoice display-4 text-muted"></i>
        </x-slot:emptyIcon>

        <x-slot:emptyAction>
            <a href="{{ route('dashboard.invoices.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-2"></i>{{ __('dashboard.invoices.index.create_first_invoice') }}
            </a>
        </x-slot:emptyAction>

        @foreach($invoices as $invoice)
            <tr>
                <td>
                    <a href="{{ route('dashboard.invoices.show', $invoice) }}" class="text-reset text-decoration-none font-weight-medium">
                        {{ $invoice->invoice_number }}
                    </a>
                </td>
                <td>
                    <div class="font-weight-medium">{{ $invoice->groupMember->student->name ?? '-' }}</div>
                    <div class="text-muted small">{{ $invoice->groupMember->student->email ?? '' }}</div>
                </td>
                <td>
                    <div>{{ $invoice->groupMember->group->course->title ?? '-' }}</div>
                    <div class="text-muted small">{{ $invoice->groupMember->group->branch->name ?? '' }}</div>
                </td>
                <td>
                    <div class="font-weight-medium">{{ number_format($invoice->total_amount, 2) }} EGP</div>
                </td>
                <td>
                    <div class="text-success font-weight-medium">{{ number_format($invoice->paid_amount, 2) }} EGP</div>
                    @if($invoice->remaining_amount > 0)
                        <div class="text-danger small">متبقي: {{ number_format($invoice->remaining_amount, 2) }}</div>
                    @endif
                </td>
                <td>
                    @php
                        $statusColors = [
                            'pending' => 'bg-warning-lt text-warning',
                            'partial' => 'bg-info-lt text-info',
                            'paid' => 'bg-success-lt text-success',
                            'overdue' => 'bg-danger-lt text-danger',
                            'cancelled' => 'bg-secondary-lt text-secondary',
                        ];
                        $statusLabels = [
                            'pending' => __('dashboard.invoices.index.pending'),
                            'partial' => __('dashboard.invoices.index.partial'),
                            'paid' => __('dashboard.invoices.index.paid'),
                            'overdue' => __('dashboard.invoices.index.overdue'),
                            'cancelled' => __('dashboard.invoices.index.cancelled'),
                        ];
                    @endphp
                    <span class="badge {{ $statusColors[$invoice->status] ?? 'bg-secondary-lt' }}">
                        {{ $statusLabels[$invoice->status] ?? $invoice->status }}
                    </span>
                </td>
                <td>
                    <div>{{ $invoice->issued_at->format('Y-m-d') }}</div>
                    @if($invoice->due_date)
                        <div class="text-muted small">يستحق: {{ $invoice->due_date->format('Y-m-d') }}</div>
                    @endif
                </td>
                <td>
                    <div class="btn-list flex-nowrap">
                        <a href="{{ route('dashboard.invoices.show', $invoice) }}" 
                           class="btn btn-sm btn-icon btn-ghost-primary" 
                           title="{{ __('dashboard.invoices.index.view') }}">
                            <i class="ti ti-eye"></i>
                        </a>
                        <a href="{{ route('dashboard.invoices.print', $invoice) }}" 
                           target="_blank"
                           class="btn btn-sm btn-icon btn-ghost-secondary" 
                           title="{{ __('dashboard.invoices.index.print') }}">
                            <i class="ti ti-printer"></i>
                        </a>
                        @if($invoice->status !== 'paid' && $invoice->status !== 'cancelled')
                            <a href="{{ route('dashboard.invoices.edit', $invoice) }}" 
                               class="btn btn-sm btn-icon btn-ghost-warning" 
                               title="{{ __('dashboard.invoices.index.edit') }}">
                                <i class="ti ti-edit"></i>
                            </a>
                        @endif
                    </div>
                </td>
            </tr>
        @endforeach
    </x-data-table>

    <x-pagination :paginator="$invoices" />
</div>
@endsection