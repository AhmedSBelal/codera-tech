<!-- resources/views/dashboard/marketing-campaigns/index.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.campaigns.index.title'))
@section('page-pretitle', __('dashboard.campaigns.index.management'))

@section('page-header')
    <!-- This ensures the section has content -->
@endsection

@section('page-actions')
    @can(\App\Enums\Permission::CREATE_MARKETING_CAMPAIGNS->value)
        <a href="{{ route('dashboard.marketing-campaigns.create') }}" class="btn btn-primary">
            <x-icon name="plus" class="icon me-2" />
            {{ __('dashboard.campaigns.index.create_campaign') }}
        </a>
    @endcan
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
        <div class="col-md-3">
            <label class="form-label">{{ __('dashboard.campaigns.index.status') }}</label>
            <select name="status" class="form-select">
                <option value="">{{ __('dashboard.campaigns.index.all_status') }}</option>
                @foreach(\App\Enums\MarketingCampaignStatus::cases() as $status)
                    <option value="{{ $status->value }}" {{ request('status') === $status->value ? 'selected' : '' }}>
                        {{ $status->label() }}
                    </option>
                @endforeach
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
            <x-icon name="megaphone" class="icon icon-4x text-muted" />
        </x-slot:emptyIcon>

        <x-slot:emptyAction>
            @can(\App\Enums\Permission::CREATE_MARKETING_CAMPAIGNS->value)
                <a href="{{ route('dashboard.marketing-campaigns.create') }}" class="btn btn-primary">
                    <x-icon name="plus" class="icon me-2" />
                    {{ __('dashboard.campaigns.index.create_first_campaign') }}
                </a>
            @endcan
        </x-slot:emptyAction>

        @foreach($campaigns as $campaign)
            <tr>
                <td>
                    @can(\App\Enums\Permission::VIEW_MARKETING_CAMPAIGNS->value)
                        <a href="{{ route('dashboard.marketing-campaigns.show', $campaign) }}" class="text-reset text-decoration-none">
                            <div class="font-weight-medium">{{ $campaign->name }}</div>
                            <div class="text-muted small">
                                {{ $campaign->start_date->format('Y-m-d') }}
                                @if($campaign->end_date)
                                    → {{ $campaign->end_date->format('Y-m-d') }}
                                @endif
                            </div>
                        </a>
                    @else
                        <div class="font-weight-medium">{{ $campaign->name }}</div>
                    @endcan
                </td>
                
                <td>{{ $campaign->course?->title ?? '-' }}</td>
                <td>{{ $campaign->branch?->name ?? '-' }}</td>
                
                <td class="fw-bold">{{ number_format($campaign->budget, 2) }} EGP</td>
                
                {{-- ✅ استخدام total_spent المحسوبة مسبقاً في الـ Controller بدلاً من sum داخل الحلقة --}}
                <td class="text-danger">{{ number_format($campaign->total_spent ?? 0, 2) }} EGP</td>
                
                {{-- ✅ استخدام expenses_count المحسوبة مسبقاً --}}
                <td>
                    <span class="badge bg-blue-lt">{{ $campaign->expenses_count }}</span>
                </td>
                
                <td>
                    {{-- ✅ استخدام دوال الـ Enum مباشرة بدلاً من المصفوفة اليدوية --}}
                    <span class="badge bg-{{ $campaign->status->color() }}-lt text-{{ $campaign->status->color() }}">
                        <x-icon name="{{ $campaign->status->icon() }}" class="icon icon-sm me-1" />
                        {{ $campaign->status->label() }}
                    </span>
                </td>
                
                <td>
                    <div class="btn-list flex-nowrap">
                        @can(\App\Enums\Permission::VIEW_MARKETING_CAMPAIGNS->value)
                            <a href="{{ route('dashboard.marketing-campaigns.show', $campaign) }}" 
                               class="btn btn-sm btn-icon btn-ghost-primary" 
                               title="{{ __('dashboard.campaigns.index.view') }}">
                                <x-icon name="eye" class="icon" />
                            </a>
                        @endcan

                        @can(\App\Enums\Permission::EDIT_MARKETING_CAMPAIGNS->value)
                            <a href="{{ route('dashboard.marketing-campaigns.edit', $campaign) }}" 
                               class="btn btn-sm btn-icon btn-ghost-warning" 
                               title="{{ __('dashboard.campaigns.index.edit') }}">
                                <x-icon name="edit" class="icon" />
                            </a>
                        @endcan

                        @can(\App\Enums\Permission::DELETE_MARKETING_CAMPAIGNS->value)
                            <form action="{{ route('dashboard.marketing-campaigns.destroy', $campaign) }}" 
                                  method="POST" class="d-inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-icon btn-ghost-danger"
                                        title="{{ __('dashboard.campaigns.index.delete') }}">
                                    <x-icon name="trash" class="icon" />
                                </button>
                            </form>
                        @endcan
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
document.addEventListener('DOMContentLoaded', function () {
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
                cancelButtonText: '{{ __("dashboard.campaigns.index.cancel") }}',
                reverseButtons: true,
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
});
</script>
@endpush