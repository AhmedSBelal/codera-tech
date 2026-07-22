{{-- resources/views/dashboard/expenses/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.expenses.index.title'))
@section('page-pretitle', __('dashboard.expenses.index.management'))

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.expenses.create') }}" class="btn btn-primary">
        <i class="ti ti-plus me-2"></i>{{ __('dashboard.expenses.index.add_expense') }}
    </a>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-sm-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.expenses.index.total_expenses') }}</div>
                <div class="h1 mb-0">{{ $expenses->total() }}</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.expenses.index.total_amount') }}</div>
                <div class="h1 mb-0 text-danger">{{ number_format($totalAmount, 2) }} EGP</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.expenses.index.average') }}</div>
                <div class="h1 mb-0">
                    {{ $expenses->total() > 0 ? number_format($totalAmount / $expenses->total(), 2) : 0 }} EGP
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.expenses.index.expenses_list') }}</h3>
    </div>

    <x-table-filter
        :action="route('dashboard.expenses.index')"
        :search-placeholder="__('dashboard.expenses.index.search_expenses')"
    >
        <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.expenses.index.category') }}</label>
            <select name="category" class="form-select">
                <option value="">{{ __('dashboard.expenses.index.all_categories') }}</option>
                @foreach($categories as $category)
                    <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>
                        {{ __('dashboard.expenses.index.category_' . $category) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.expenses.index.branch') }}</label>
            <select name="branch_id" class="form-select">
                <option value="">{{ __('dashboard.expenses.index.all_branches') }}</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ request('branch_id') == $branch->id ? 'selected' : '' }}>
                        {{ $branch->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.expenses.index.date_from') }}</label>
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        </div>

        <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.expenses.index.date_to') }}</label>
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
        </div>
    </x-table-filter>

    <x-data-table
        id="expenses-table"
        :show-checkboxes="false"
        :has-rows="$expenses->isNotEmpty()"
        :empty-title="__('dashboard.expenses.index.no_expenses_found')"
        :empty-colspan="8"
    >
        <x-slot:header>
            <th>{{ __('dashboard.expenses.index.date') }}</th>
            <th>{{ __('dashboard.expenses.index.description') }}</th>
            <th>{{ __('dashboard.expenses.index.category') }}</th>
            <th>{{ __('dashboard.expenses.index.linked_to') }}</th>
            <th>{{ __('dashboard.expenses.index.amount') }}</th>
            <th>{{ __('dashboard.expenses.index.created_by') }}</th>
            <th>{{ __('dashboard.expenses.index.recurring') }}</th>
            <th class="w-1">{{ __('dashboard.expenses.index.actions') }}</th>
        </x-slot:header>

        <x-slot:emptyIcon>
            <i class="ti ti-receipt display-4 text-muted"></i>
        </x-slot:emptyIcon>

        <x-slot:emptyAction>
            <a href="{{ route('dashboard.expenses.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-2"></i>{{ __('dashboard.expenses.index.add_first_expense') }}
            </a>
        </x-slot:emptyAction>

        @foreach($expenses as $expense)
            <tr>
                <td>{{ $expense->expense_date->format('Y-m-d') }}</td>
                <td>
                    <div class="font-weight-medium">{{ $expense->description }}</div>
                    @if($expense->branch)
                        <div class="text-muted small">{{ $expense->branch->name }}</div>
                    @endif
                </td>
                <td>
                    <span class="badge bg-primary-lt">
                        {{ __('dashboard.expenses.index.category_' . $expense->category) }}
                    </span>
                </td>
                <td>
                    @if($expense->course)
                        <span class="badge bg-blue-lt">
                            <i class="ti ti-book me-1"></i>{{ $expense->course->title }}
                        </span>
                    @elseif($expense->group)
                        <span class="badge bg-purple-lt">
                            <i class="ti ti-users me-1"></i>{{ $expense->group->code }}
                        </span>
                    @elseif($expense->campaign)
                        <span class="badge bg-orange-lt">
                            <i class="ti ti-megaphone me-1"></i>{{ $expense->campaign->name }}
                        </span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td class="fw-bold text-danger">{{ number_format($expense->amount, 2) }} EGP</td>
                <td>{{ $expense->creator->name ?? '-' }}</td>
                <td>
                    @if($expense->is_recurring)
                        <span class="badge bg-warning-lt">
                            <i class="ti ti-refresh me-1"></i>{{ __('dashboard.expenses.index.yes') }}
                        </span>
                    @else
                        <span class="text-muted">{{ __('dashboard.expenses.index.no') }}</span>
                    @endif
                </td>
                <td>
                    <div class="btn-list flex-nowrap">
                        <a href="{{ route('dashboard.expenses.show', $expense) }}" 
                           class="btn btn-sm btn-icon btn-ghost-primary" 
                           title="{{ __('dashboard.expenses.index.view') }}">
                            <i class="ti ti-eye"></i>
                        </a>
                        <a href="{{ route('dashboard.expenses.edit', $expense) }}" 
                           class="btn btn-sm btn-icon btn-ghost-warning" 
                           title="{{ __('dashboard.expenses.index.edit') }}">
                            <i class="ti ti-edit"></i>
                        </a>
                        <form action="{{ route('dashboard.expenses.destroy', $expense) }}" 
                              method="POST" class="d-inline delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-icon btn-ghost-danger"
                                    title="{{ __('dashboard.expenses.index.delete') }}">
                                <i class="ti ti-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </x-data-table>

    <x-pagination :paginator="$expenses" />
</div>
@endsection

@push('js')
<script>
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: '{{ __("dashboard.expenses.index.delete_confirm_title") }}',
            text: '{{ __("dashboard.expenses.index.delete_confirm") }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '{{ __("dashboard.expenses.index.yes_delete") }}',
            cancelButtonText: '{{ __("dashboard.expenses.index.cancel") }}'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>
@endpush