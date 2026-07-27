{{-- resources/views/dashboard/statistics/index.blade.php --}}
@extends('layouts.app')

@section('page-title', __('dashboard.index.statistics'))
@section('page-pretitle', __('dashboard.index.overview'))
@section('page-header', true)

@section('content')
<div class="row row-deck row-cards">

  <!-- ======================= بطاقات سريعة - Groups ======================= -->
  <div class="col-12">
    <div class="row row-cards">
      <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
          <div class="card-body">
            <div class="text-secondary">{{ __('dashboard.index.total_groups') }}</div>
            <div class="h1 mb-0">{{ number_format($groups['total']) }}</div>
            <div class="text-secondary">{{ $groups['avg_per_month'] }} {{ __('dashboard.index.groups_per_month_avg') }}</div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
          <div class="card-body">
            <div class="text-secondary">{{ __('dashboard.index.online_offline_hybrid') }}</div>
            <div class="h2 mb-0">{{ $groups['online'] }} / {{ $groups['offline'] }} / {{ $groups['hybrid'] }}</div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
          <div class="card-body">
            <div class="text-secondary">{{ __('dashboard.index.avg_members_per_group') }}</div>
            <div class="h1 mb-0">{{ $groups['avg_members_per_group'] }}</div>
            <div class="text-secondary">
              {{ __('dashboard.index.biggest_group', ['count' => $groups['biggest_group']->members_count ?? 0]) }}
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
          <div class="card-body">
            <div class="text-secondary">{{ __('dashboard.index.capacity_utilization') }}</div>
            <div class="h1 mb-0">{{ $groups['capacity_utilization'] }}%</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ======================= توزيع نوع الجروب + حالة الجروبات ======================= -->
  <div class="col-lg-4">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title">{{ __('dashboard.index.groups_by_type') }}</h3>
        <div id="chart-delivery-mode"></div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title">{{ __('dashboard.index.groups_by_status') }}</h3>
        <div id="chart-group-status"></div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title">{{ __('dashboard.index.new_groups_monthly') }}</h3>
        <div id="chart-groups-trend"></div>
      </div>
    </div>
  </div>

  <!-- ======================= الكورسات ======================= -->
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header"><h3 class="card-title">{{ __('dashboard.index.top_earning_courses') }}</h3></div>
      <div class="card-body">
        <div id="chart-top-courses"></div>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card">
      <div class="card-header"><h3 class="card-title">{{ __('dashboard.index.most_popular_courses') }}</h3></div>
      <div class="card-body">
        <table class="table table-vcenter card-table">
          <thead>
            <tr><th>{{ __('dashboard.index.course') }}</th><th class="text-end">{{ __('dashboard.index.students_count') }}</th></tr>
          </thead>
          <tbody>
            @forelse($courses['most_popular'] as $c)
              <tr>
                <td>{{ $c->slug }}</td>
                <td class="text-end">{{ $c->students_count }}</td>
              </tr>
            @empty
              <tr><td colspan="2" class="text-secondary text-center">{{ __('dashboard.index.no_data') }}</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ======================= الطلاب: الأعمار ======================= -->
  <div class="col-lg-6">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title">{{ __('dashboard.index.age_distribution', ['avg' => $students['avg_age']]) }}</h3>
        <div id="chart-age-buckets"></div>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title">{{ __('dashboard.index.new_students_monthly') }}</h3>
        <div id="chart-students-trend"></div>
      </div>
    </div>
  </div>

  <!-- ======================= Leads ======================= -->
  <div class="col-sm-6 col-lg-3">
    <div class="card card-sm">
      <div class="card-body">
        <div class="text-secondary">{{ __('dashboard.index.total_leads') }}</div>
        <div class="h1 mb-0">{{ number_format($leads['total']) }}</div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-3">
    <div class="card card-sm">
      <div class="card-body">
        <div class="text-secondary">{{ __('dashboard.index.conversion_rate') }}</div>
        <div class="h1 mb-0">{{ $leads['conversion_rate'] }}%</div>
        <div class="text-secondary">{{ __('dashboard.index.converted_to_students', ['count' => $leads['converted']]) }}</div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-3">
    <div class="card card-sm">
      <div class="card-body">
        <div class="text-secondary">{{ __('dashboard.index.total_revenue') }}</div>
        <div class="h1 mb-0">{{ number_format($financial['total_revenue'], 0) }}</div>
        <div class="text-secondary">{{ __('dashboard.index.revenue_this_month', ['amount' => number_format($financial['revenue_this_month'], 0)]) }}</div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-3">
    <div class="card card-sm">
      <div class="card-body">
        <div class="text-secondary">{{ __('dashboard.index.outstanding_overdue') }}</div>
        <div class="h1 mb-0">{{ number_format($financial['outstanding'], 0) }}</div>
        <div class="text-secondary">{{ __('dashboard.index.overdue_installments', ['count' => $financial['overdue_installments']]) }}</div>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title">{{ __('dashboard.index.leads_by_status') }}</h3>
        <div id="chart-leads-status"></div>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title">{{ __('dashboard.index.leads_by_source') }}</h3>
        <div id="chart-leads-source"></div>
      </div>
    </div>
  </div>

  <!-- ======================= الإيرادات ======================= -->
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title">{{ __('dashboard.index.monthly_revenue') }}</h3>
        <div id="chart-revenue-trend"></div>
      </div>
    </div>
  </div>

  <!-- ======================= الحضور والفروع ======================= -->
  <div class="col-lg-6">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title">{{ __('dashboard.index.attendance_rate', ['rate' => $attendance['attendance_rate']]) }}</h3>
        <div id="chart-attendance"></div>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title">{{ __('dashboard.index.groups_by_branch') }}</h3>
        <div id="chart-branches"></div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('js')
<script src="{{ asset('tabler/dist/dist/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const theme = document.documentElement.getAttribute('data-bs-theme') || "light";

  function renderDonut(elId, labels, series, colors) {
    const el = document.getElementById(elId);
    if (!el || !window.ApexCharts) return;
    new ApexCharts(el, {
      chart: { type: "donut", height: 260, fontFamily: "inherit" },
      labels: labels,
      series: series,
      colors: colors,
      legend: { position: "bottom" },
      tooltip: { theme: theme },
    }).render();
  }

  function renderBar(elId, categories, series, horizontal = false) {
    const el = document.getElementById(elId);
    if (!el || !window.ApexCharts) return;
    new ApexCharts(el, {
      chart: { type: "bar", height: 260, fontFamily: "inherit", toolbar: { show: false } },
      plotOptions: { bar: { horizontal: horizontal, borderRadius: 4 } },
      xaxis: { categories: categories },
      series: series,
      colors: ["var(--tblr-primary)"],
      tooltip: { theme: theme },
      legend: { show: false },
    }).render();
  }

  function renderLine(elId, categories, series) {
    const el = document.getElementById(elId);
    if (!el || !window.ApexCharts) return;
    new ApexCharts(el, {
      chart: { type: "line", height: 260, fontFamily: "inherit", toolbar: { show: false } },
      stroke: { width: 2, curve: "smooth" },
      xaxis: { categories: categories },
      series: series,
      colors: ["var(--tblr-primary)"],
      tooltip: { theme: theme },
    }).render();
  }

  // ------- Groups: delivery mode -------
  renderDonut(
    "chart-delivery-mode",
    ["{{ __('dashboard.index.online') }}", "{{ __('dashboard.index.offline') }}", "{{ __('dashboard.index.hybrid') }}"],
    [{{ $groups['online'] }}, {{ $groups['offline'] }}, {{ $groups['hybrid'] }}],
    ["var(--tblr-primary)", "var(--tblr-green)", "var(--tblr-yellow)"]
  );

  // ------- Groups: status -------
  renderDonut(
    "chart-group-status",
    {!! json_encode($groups['by_status']->keys()) !!},
    {!! json_encode($groups['by_status']->values()) !!},
    ["var(--tblr-primary)", "var(--tblr-green)", "var(--tblr-red)", "var(--tblr-yellow)", "var(--tblr-azure)"]
  );

  // ------- Groups: monthly trend -------
  renderLine(
    "chart-groups-trend",
    {!! json_encode($groups['per_month_trend']->keys()) !!},
    [{ name: "{{ __('dashboard.index.groups_chart') }}", data: {!! json_encode($groups['per_month_trend']->values()) !!} }]
  );

  // ------- Courses: top earning -------
  renderBar(
    "chart-top-courses",
    {!! json_encode($courses['top_earning']->pluck('slug')) !!},
    [{ name: "{{ __('dashboard.index.revenue_chart') }}", data: {!! json_encode($courses['top_earning']->pluck('revenue')) !!} }],
    true
  );

  // ------- Students: age buckets -------
  renderBar(
    "chart-age-buckets",
    {!! json_encode(array_keys($students['age_buckets'])) !!},
    [{ name: "{{ __('dashboard.index.students') }}", data: {!! json_encode(array_values($students['age_buckets'])) !!} }]
  );

  // ------- Students: new per month -------
  renderLine(
    "chart-students-trend",
    {!! json_encode($students['new_per_month']->keys()) !!},
    [{ name: "{{ __('dashboard.index.students_chart') }}", data: {!! json_encode($students['new_per_month']->values()) !!} }]
  );

  // ------- Leads: status / source -------
  renderDonut(
    "chart-leads-status",
    {!! json_encode($leads['by_status']->keys()) !!},
    {!! json_encode($leads['by_status']->values()) !!},
    ["var(--tblr-primary)", "var(--tblr-green)", "var(--tblr-red)", "var(--tblr-yellow)", "var(--tblr-azure)"]
  );
  renderDonut(
    "chart-leads-source",
    {!! json_encode($leads['by_source']->keys()) !!},
    {!! json_encode($leads['by_source']->values()) !!},
    ["var(--tblr-primary)", "var(--tblr-green)", "var(--tblr-red)", "var(--tblr-yellow)", "var(--tblr-azure)"]
  );

  // ------- Revenue trend -------
  renderLine(
    "chart-revenue-trend",
    {!! json_encode($financial['monthly_trend']->keys()) !!},
    [{ name: "{{ __('dashboard.index.revenue_chart') }}", data: {!! json_encode($financial['monthly_trend']->values()) !!} }]
  );

  // ------- Attendance -------
  renderDonut(
    "chart-attendance",
    ["{{ __('dashboard.index.present') }}", "{{ __('dashboard.index.late') }}", "{{ __('dashboard.index.absent') }}"],
    [{{ $attendance['present'] }}, {{ $attendance['late'] }}, {{ $attendance['absent'] }}],
    ["var(--tblr-green)", "var(--tblr-yellow)", "var(--tblr-red)"]
  );

  // ------- Branches -------
  renderBar(
    "chart-branches",
    {!! json_encode(array_column($branches, 'slug')) !!},
    [{ name: "{{ __('dashboard.index.groups_chart') }}", data: {!! json_encode(array_column($branches, 'groups_count')) !!} }]
  );
});
</script>
@endpush