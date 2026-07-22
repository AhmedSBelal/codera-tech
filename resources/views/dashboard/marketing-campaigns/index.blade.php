{{-- resources/views/dashboard/marketing-campaigns/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.campaigns.index.title'))
@section('page-pretitle', __('dashboard.campaigns.index.management'))

@section('page-header')
@endsection

@section('page-actions')
    <a href="{{ route('dashboard.marketing-campaigns.create') }}" class="btn btn-primary">
        <i class="ti ti-plus me-2"></i>{{ __('dashboard.campaigns.index.create_campaign') }}
    </a>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.campaigns.index.campaigns_list') }}</h3>
    </div>

    <x-table-filter
        :action="route('dashboard.marketing-campaigns.index')"
        :search-placeholder="__('dashboard.campaigns.index.search_campaigns')"
    >
        <div class="col-md-2">
            <label class="form-label">{{ __('dashboard.campaigns.index.status') }}</label>
            <select name="status" class="form-select">
                <option value="">{{ __('dashboard.campaigns.index.all_status') }}</option>
                <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>{{ __('dashboard.campaigns.index.draft') }}</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('dashboard.campaigns.index.active') }}</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>{{ __('dashboard.campaigns.index.completed') }}</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>{{ __('dashboard.campaigns.index.cancelled') }}</option>
            </select>
        </div>
    </x-table-filter>

    <x-data-table
        id="campaigns-table"
        :show-checkboxes="false"
        :has-rows="$campaigns->isNotEmpty()"
        :empty-title="__('dashboard.campaigns.index.no_campaigns_found')"
        :empty-colspan="8"
    >
        <x-slot:header>
            <th>{{ __('dashboard.campaigns.index.name') }}</th>
            <th>{{ __('dashboard.campaigns.index.course') }}</th>
            <th>{{ __('dashboard.campaigns.index.branch') }}</th>
            <th>{{ __('dashboard.campaigns.index.budget') }}</th>
            <th>{{ __('dashboard.campaigns.index.spent') }}</th>
            <th>{{ __('dashboard.campaigns.index.expenses') }}</th>
            <th>{{ __('dashboard.campaigns.index.status') }}</th>
            <th class="w-1">{{ __('dashboard.campaigns.index.actions') }}</th>
        </x-slot:header>

        <x-slot:emptyIcon>
            <i class="ti ti-megaphone display-4 text-muted"></i>
        </x-slot:emptyIcon>

        <x-slot:emptyAction>
            <a href="{{ route('dashboard.marketing-campaigns.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-2"></i>{{ __('dashboard.campaigns.index.create_first_campaign') }}
            </a>
        </x-slot:emptyAction>

        @foreach($campaigns as $campaign)
            <tr>
                <td>
                    <a href="{{ route('dashboard.marketing-campaigns.show', $campaign) }}" class="text-reset text-decoration-none">
                        <div class="font-weight-medium">{{ $campaign->name }}</div>
                        <div class="text-muted small">
                            {{ $campaign->start_date->format('Y-m-d') }}
                            @if($campaign->end_date)
                                → {{ $campaign->end_date->format('Y-m-d') }}
                            @endif
                        </div>
                    </a>
                </td>
                <td>{{ $campaign->course->title ?? '-' }}</td>
                <td>{{ $campaign->branch->name ?? '-' }}</td>
                <td class="fw-bold">{{ number_format($campaign->budget, 2) }} EGP</td>
                <td class="text-danger">{{ number_format($campaign->expenses->sum('amount'), 2) }} EGP</td>
                <td>
                    <span class="badge bg-blue-lt">{{ $campaign->expenses_count }}</span>
                </td>
                <td>
                    @php
                        $statusColors = [
                            'draft' => 'bg-secondary-lt',
                            'active' => 'bg-success-lt',
                            'completed' => 'bg-blue-lt',
                            'cancelled' => 'bg-danger-lt',
                        ];
                    @endphp
                    <span class="badge {{ $statusColors[$campaign->status] ?? 'bg-secondary-lt' }}">
                        {{ __('dashboard.campaigns.index.' . $campaign->status) }}
                    </span>
                </td>
                <td>
                    <div class="btn-list flex-nowrap">
                        <a href="{{ route('dashboard.marketing-campaigns.show', $campaign) }}" 
                           class="btn btn-sm btn-icon btn-ghost-primary" 
                           title="{{ __('dashboard.campaigns.index.view') }}">
                            <i class="ti ti-eye"></i>
                        </a>
                        <a href="{{ route('dashboard.marketing-campaigns.edit', $campaign) }}" 
                           class="btn btn-sm btn-icon btn-ghost-warning" 
                           title="{{ __('dashboard.campaigns.index.edit') }}">
                            <i class="ti ti-edit"></i>
                        </a>
                        <form action="{{ route('dashboard.marketing-campaigns.destroy', $campaign) }}" 
                              method="POST" class="d-inline delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-icon btn-ghost-danger"
                                    title="{{ __('dashboard.campaigns.index.delete') }}">
                                <i class="ti ti-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </x-data-table>

    <x-pagination :paginator="$campaigns" />
</div>
@endsection

@push('js')
<script>
document.querySelectorAll('.delete-form').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: '{{ __("dashboard.campaigns.index.delete_confirm_title") }}',
            text: '{{ __("dashboard.campaigns.index.delete_confirm") }}',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '{{ __("dashboard.campaigns.index.yes_delete") }}',
            cancelButtonText: '{{ __("dashboard.campaigns.index.cancel") }}'
        }).then((result) => {
            if (result.isConfirmed) form.submit();
        });
    });
});
</script>
@endpush