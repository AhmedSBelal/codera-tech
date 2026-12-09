{{-- resources/views/dashboard/reports/dashboard.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.reports.index.financial_dashboard'))
@section('page-pretitle', __('dashboard.reports.index.reports'))

@section('page-header')
@endsection

@section('content')
<!-- Date Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('dashboard.reports.dashboard') }}" method="GET" class="row g-3">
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

<!-- Statistics -->
<div class="row mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.reports.index.total_revenue') }}</div>
                <div class="h1 mb-0 text-success">{{ number_format($stats['revenue'], 2) }} EGP</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card">
            <div class="card-body">
                <div class="subheader">{{ __('dashboard.reports.index.total_expenses') }}</div>
                <div class="h1 mb-0 text-danger">{{ number_format($stats['expenses'], 2) }} EGP</div>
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

<!-- Quick Stats -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">{{ __('dashboard.reports.index.active_students') }}</div>
                </div>
                <div class="h1 mb-0">{{ $stats['students_count'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">{{ __('dashboard.reports.index.active_courses') }}</div>
                </div>
                <div class="h1 mb-0">{{ $stats['courses_count'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="subheader">{{ __('dashboard.reports.index.active_branches') }}</div>
                </div>
                <div class="h1 mb-0">{{ $stats['branches_count'] }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Daily Revenue Chart -->
<div class="card mb-4">
    <div class="card-header">
        <h3 class="card-title">{{ __('dashboard.reports.index.daily_revenue') }}</h3>
    </div>
    <div class="card-body">
        <div id="chart-daily-revenue" style="height: 300px;"></div>
    </div>
</div>

<!-- Quick Links -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.reports.index.course_reports') }}</h3>
            </div>
            <div class="list-group list-group-flush">
                @foreach(\App\Models\Course::where('is_active', true)->limit(5)->get() as $course)
                    <a href="{{ route('dashboard.reports.course', $course) }}" class="list-group-item list-group-item-action">
                        <div class="d-flex align-items-center">
                            <i class="ti ti-book me-2 text-primary"></i>
                            <div class="flex-fill">{{ $course->title }}</div>
                            <i class="ti ti-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }} text-muted"></i>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ __('dashboard.reports.index.branch_reports') }}</h3>
            </div>
            <div class="list-group list-group-flush">
                @foreach(\App\Models\Branch::where('is_active', true)->limit(5)->get() as $branch)
                    <a href="{{ route('dashboard.reports.branch', $branch) }}" class="list-group-item list-group-item-action">
                        <div class="d-flex align-items-center">
                            <i class="ti ti-building me-2 text-primary"></i>
                            <div class="flex-fill">{{ $branch->name }}</div>
                            <i class="ti ti-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }} text-muted"></i>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
const dailyRevenue = @json($dailyRevenue);

const options = {
    series: [{
        name: '{{ __("dashboard.reports.index.revenue") }}',
        data: dailyRevenue.map(d => d.total)
    }],
    chart: {
        type: 'area',
        height: 300,
        toolbar: { show: false }
    },
    colors: ['#40c057'],
    dataLabels: { enabled: false },
    stroke: { curve: 'smooth', width: 2 },
    fill: {
        type: 'gradient',
        gradient: { shadeIntensity: 1, opacityFrom: 0.7, opacityTo: 0.1, stops: [0, 100] }
    },
    xaxis: {
        categories: dailyRevenue.map(d => d.date),
        labels: { rotate: -45 }
    },
    yaxis: {
        labels: {
            formatter: val => val.toFixed(0) + ' EGP'
        }
    },
    tooltip: {
        y: {
            formatter: val => val.toFixed(2) + ' EGP'
        }
    }
};

const chart = new ApexCharts(document.querySelector("#chart-daily-revenue"), options);
chart.render();
</script>
@endpush

