<!-- resources/views/dashboard/installments/index.blade.php -->
@extends('layouts.app')

@section('page-title', __('dashboard.installment.index.installments'))
@section('page-pretitle', __('dashboard.installment.index.financial_management'))

@section('page-header')
  <!-- This ensures the section has content -->
@endsection

@section('page-actions')
  <!-- -->
@endsection

@section('content')
  <!-- ═══ Stats Cards ═══ -->
  <div class="row row-deck row-cards mb-3">
    <div class="col-md-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-grow-1">
              <div class="text-truncate">{{ __('dashboard.installment.index.payment_rate') ?? 'Payment Rate' }}</div>
              <div class="h1 mb-0 text-primary">{{ $stats['payment_rate'] }}%</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-primary-lt text-primary">
                <x-icon name="percentage" class="icon" />
              </div>
            </div>
          </div>
          <div class="mt-2 text-muted small">
            {{ $stats['paid'] }} / {{ $stats['total'] }} {{ __('dashboard.installment.index.paid') }}
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-grow-1">
              <div class="text-truncate">{{ __('dashboard.installment.index.total_collected') ?? 'Total Collected' }}
              </div>
              <div class="h1 mb-0 text-success">{{ number_format($stats['total_collected'], 2) }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-success-lt text-success">
                <x-icon name="cash" class="icon" />
              </div>
            </div>
          </div>
          <div class="mt-2 text-muted small">EGP</div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-grow-1">
              <div class="text-truncate">{{ __('dashboard.installment.index.total_outstanding') ?? 'Outstanding' }}</div>
              <div class="h1 mb-0 text-info">{{ number_format($stats['total_outstanding'], 2) }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-info-lt text-info">
                <x-icon name="wallet" class="icon" />
              </div>
            </div>
          </div>
          <div class="mt-2 text-muted small">EGP</div>
        </div>
      </div>
    </div>

    <div class="col-md-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center">
            <div class="flex-grow-1">
              <div class="text-truncate">{{ __('dashboard.installment.index.overdue') }}</div>
              <div class="h1 mb-0 text-danger">{{ $stats['overdue'] }}</div>
            </div>
            <div class="ms-3">
              <div class="avatar avatar-md bg-danger-lt text-danger">
                <x-icon name="alert-triangle" class="icon" />
              </div>
            </div>
          </div>
          <div class="mt-2 text-muted small">
            {{ __('dashboard.installment.index.out_of') ?? 'out of' }} {{ $stats['total'] }}
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ═══ Filters ═══ -->
  <x-table-filter :action="route('dashboard.installments.index')"
    :search-placeholder="__('dashboard.installment.index.Search...')">
    <div class="col-md-3">
      <label class="form-label">{{ __('dashboard.installment.index.status') }}</label>
      <select name="status" class="form-select">
        <option value="">{{ __('dashboard.installment.index.all') }}</option>
        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
          {{ __('dashboard.installment.index.pending') }}
        </option>
        <option value="partially_paid" {{ request('status') == 'partially_paid' ? 'selected' : '' }}>
          {{ __('dashboard.installment.index.partially_paid') ?? 'Partially Paid' }}
        </option>
        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>
          {{ __('dashboard.installment.index.paid') }}
        </option>
        <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>
          {{ __('dashboard.installment.index.overdue') }}
        </option>
      </select>
    </div>

    <div class="col-md-3">
      <label class="form-label">{{ __('dashboard.installment.index.group') }}</label>
      <select name="group_id" class="form-select">
        <option value="">{{ __('dashboard.installment.index.all_groups') }}</option>
        @foreach($groups as $group)
          <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>{{ $group->code }}
          </option>
        @endforeach
      </select>
    </div>
  </x-table-filter>

  <!-- ═══ Installments Table ═══ -->
  <div class="row row-deck row-cards mb-3">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">
            <x-icon name="cash" class="icon me-2" />
            {{ __('dashboard.installment.index.installments_list') }}
          </h3>
        </div>

        <x-installments-table :installments="$installments" :show-student="true" />

        <x-pagination :paginator="$installments" />
      </div>
    </div>
  </div>

  @include('dashboard.installments.partials._modals_and_scripts')

@endsection

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', function () {

      const statusColors = {
        pending: 'warning',
        paid: 'success',
        overdue: 'danger',
        partially_paid: 'info',
      };
      const statusLabels = {
        pending: '{{ __("dashboard.installment.index.pending") }}',
        paid: '{{ __("dashboard.installment.index.paid") }}',
        overdue: '{{ __("dashboard.installment.index.overdue") }}',
        partially_paid: '{{ __("dashboard.installment.index.partially_paid") ?? "Partially Paid" }}',
      };

    });
  </script>
@endpush