{{-- dashboard.index --}}
@extends('layouts.app')

@section('page-title', __('Dashboard'))
@section('page-pretitle', __('Overview'))

@section('page-header', true)

@section('page-actions')
  <span class="d-none d-sm-inline">
    <a href="#" class="btn">
      {{ __('New view') }}
    </a>
  </span>
  <a href="#" class="btn btn-primary d-none d-sm-inline-block" data-bs-toggle="modal" data-bs-target="#modal-report">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path d="M12 5l0 14" />
      <path d="M5 12l14 0" />
    </svg>
    {{ __('Create new report') }}
  </a>
  <a href="#" class="btn btn-primary d-sm-none btn-icon" data-bs-toggle="modal" data-bs-target="#modal-report" aria-label="{{ __('Create new report') }}">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
      <path d="M12 5l0 14" />
      <path d="M5 12l14 0" />
    </svg>
  </a>
@endsection

@push('page-styles')
<link href="{{ asset('tabler/dist/dist/libs/jsvectormap/dist/jsvectormap.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="row row-deck row-cards">
  <!-- Stats Cards -->
  <div class="col-12">
    <div class="row row-cards">
      <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-auto">
                <span class="bg-primary text-white avatar">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
                  </svg>
                </span>
              </div>
              <div class="col">
                <div class="font-weight-medium">
                  {{ number_format($totalUsers ?? 0) }} {{ __('Users') }}
                </div>
                <div class="text-secondary">
                  {{ $newUsersThisWeek ?? 0 }} {{ __('new this week') }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-auto">
                <span class="bg-green text-white avatar">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                    <path d="M2 6l10 6l10-6"/>
                  </svg>
                </span>
              </div>
              <div class="col">
                <div class="font-weight-medium">
                  {{ number_format($totalEmails ?? 0) }} {{ __('Emails') }}
                </div>
                <div class="text-secondary">
                  {{ $emailsSentToday ?? 0 }} {{ __('sent today') }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-auto">
                <span class="bg-yellow text-white avatar">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 8l4 0l0 -3l0 0a4.5 4.5 0 0 1 9 0l0 0l0 3l4 0"/>
                    <path d="M8 12l0 9"/>
                    <path d="M16 12l0 9"/>
                    <path d="M7 16l10 0"/>
                  </svg>
                </span>
              </div>
              <div class="col">
                <div class="font-weight-medium">
                  {{ number_format($totalTemplates ?? 0) }} {{ __('Templates') }}
                </div>
                <div class="text-secondary">
                  {{ $activeTemplates ?? 0 }} {{ __('active') }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-sm-6 col-lg-3">
        <div class="card card-sm">
          <div class="card-body">
            <div class="row align-items-center">
              <div class="col-auto">
                <span class="bg-red text-white avatar">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/>
                    <path d="M12 7v5l3 3"/>
                  </svg>
                </span>
              </div>
              <div class="col">
                <div class="font-weight-medium">
                  {{ number_format($pendingTasks ?? 0) }} {{ __('Pending') }}
                </div>
                <div class="text-secondary">
                  {{ $completedToday ?? 0 }} {{ __('completed today') }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Charts Row -->
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title">{{ __('Traffic overview') }}</h3>
        <div id="chart-visitors"></div>
      </div>
    </div>
  </div>
  
  <div class="col-lg-4">
    <div class="card">
      <div class="card-body">
        <h3 class="card-title">{{ __('Active Users') }}</h3>
        <div id="chart-active-users-3"></div>
        <div class="text-center mt-3">
          <div class="text-h3 text-primary">78%</div>
          <div class="text-secondary">{{ __('Active users') }}</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent Activity -->
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">{{ __('Recent Users') }}</h3>
      </div>
      <div class="card-body">
        @if(isset($recentUsers) && $recentUsers->count() > 0)
        <div class="divide-y">
          @foreach($recentUsers as $user)
          <div class="row align-items-center py-2">
            <div class="col-auto">
              @if($user->profile_photo_path)
                <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="avatar">
              @else
                <span class="avatar">{{ substr($user->name, 0, 2) }}</span>
              @endif
            </div>
            <div class="col">
              <div class="text-truncate">
                <strong>{{ $user->name }}</strong>
              </div>
              <div class="text-secondary">{{ $user->email }}</div>
            </div>
            <div class="col-auto">
              <span class="badge bg-{{ $user->email_verified_at ? 'green' : 'red' }}">
                {{ $user->email_verified_at ? __('Active') : __('Inactive') }}
              </span>
            </div>
          </div>
          @endforeach
        </div>
        @else
        <div class="empty">
          <div class="empty-icon">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="9" cy="7" r="4"/>
              <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
              <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
            </svg>
          </div>
          <p class="empty-title">{{ __('No users found') }}</p>
          <p class="empty-subtitle text-secondary">
            {{ __('Get started by creating your first user') }}
          </p>
          @can('create users')
          <div class="empty-action">
            <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
              </svg>
              {{ __('Add your first user') }}
            </a>
          </div>
          @endcan
        </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Quick Actions -->
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">{{ __('Quick Actions') }}</h3>
      </div>
      <div class="card-body">
        <div class="row g-2">
          @can('create users')
          <div class="col-6">
            <a href="{{ route('dashboard.users.create') }}" class="btn btn-outline-primary w-100">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="7" r="4"/>
                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85"/>
              </svg>
              {{ __('Add User') }}
            </a>
          </div>
          @endcan
          
          @can('manage emails')
          <div class="col-6">
            <a href="{{ route('dashboard.emails.create') }}" class="btn btn-outline-success w-100">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="4" width="20" height="16" rx="2"/>
                <path d="M2 6l10 6l10-6"/>
              </svg>
              {{ __('Send Email') }}
            </a>
          </div>
          @endcan
          
          @can('manage email-templates')
          <div class="col-6">
            <a href="{{ route('dashboard.email-templates.create') }}" class="btn btn-outline-info w-100">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 8l4 0l0 -3l0 0a4.5 4.5 0 0 1 9 0l0 0l0 3l4 0"/>
                <path d="M8 12l0 9"/>
                <path d="M16 12l0 9"/>
                <path d="M7 16l10 0"/>
              </svg>
              {{ __('New Template') }}
            </a>
          </div>
          @endcan
          
          <div class="col-6">
            <a href="{{ route('dashboard.profile.show') }}" class="btn btn-outline-secondary w-100">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon me-2" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z"/>
                <circle cx="12" cy="12" r="3"/>
              </svg>
              {{ __('Settings') }}
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Sample Modal -->
<div class="modal modal-blur fade" id="modal-report" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">{{ __('New report') }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Close') }}"></button>
      </div>
      <form method="POST" action="#">
        @csrf
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">{{ __('Name') }}</label>
            <input type="text" class="form-control" name="name" placeholder="{{ __('Your report name') }}" required />
          </div>
          <div class="mb-3">
            <label class="form-label">{{ __('Report type') }}</label>
            <div class="form-selectgroup-boxes row">
              <div class="col-lg-6">
                <label class="form-selectgroup-item">
                  <input type="radio" name="report-type" value="simple" class="form-selectgroup-input" checked />
                  <span class="form-selectgroup-label d-flex align-items-center p-3">
                    <span class="me-3">
                      <span class="form-selectgroup-check"></span>
                    </span>
                    <span class="form-selectgroup-label-content">
                      <span class="form-selectgroup-title strong mb-1">{{ __('Simple') }}</span>
                      <span class="d-block text-secondary">{{ __('Provide only basic data needed for the report') }}</span>
                    </span>
                  </span>
                </label>
              </div>
              <div class="col-lg-6">
                <label class="form-selectgroup-item">
                  <input type="radio" name="report-type" value="advanced" class="form-selectgroup-input" />
                  <span class="form-selectgroup-label d-flex align-items-center p-3">
                    <span class="me-3">
                      <span class="form-selectgroup-check"></span>
                    </span>
                    <span class="form-selectgroup-label-content">
                      <span class="form-selectgroup-title strong mb-1">{{ __('Advanced') }}</span>
                      <span class="d-block text-secondary">{{ __('Insert charts and additional advanced analyses') }}</span>
                    </span>
                  </span>
                </label>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</a>
          <button type="submit" class="btn btn-primary ms-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 5l0 14" />
              <path d="M5 12l14 0" />
            </svg>
            {{ __('Create new report') }}
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('tabler/dist/dist/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
<script src="{{ asset('tabler/dist/dist/libs/jsvectormap/dist/jsvectormap.min.js') }}"></script>
<script src="{{ asset('tabler/dist/dist/libs/jsvectormap/dist/maps/world.js') }}"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
  // Visitors Chart
  if (document.getElementById("chart-visitors")) {
    window.ApexCharts && new ApexCharts(document.getElementById("chart-visitors"), {
      chart: {
        type: "line",
        fontFamily: "inherit",
        height: 200,
        sparkline: { enabled: true },
        animations: { enabled: false },
      },
      stroke: {
        width: [2, 1],
        dashArray: [0, 3],
        lineCap: "round",
        curve: "smooth",
      },
      series: [
        {
          name: "{{ __('Visitors') }}",
          data: [7687, 7543, 7545, 7543, 7635, 8140, 7810, 8315, 8379, 8441],
        }
      ],
      tooltip: { theme: document.documentElement.getAttribute('data-bs-theme') || "light" },
      colors: ["var(--tblr-primary)"],
      legend: { show: false },
    }).render();
  }

  // Active Users Chart
  if (document.getElementById("chart-active-users-3")) {
    window.ApexCharts && new ApexCharts(document.getElementById("chart-active-users-3"), {
      chart: {
        type: "radialBar",
        fontFamily: "inherit",
        height: 192,
        sparkline: { enabled: true },
        animations: { enabled: false },
      },
      plotOptions: {
        radialBar: {
          startAngle: -120,
          endAngle: 120,
          hollow: {
            margin: 16,
            size: "50%",
          },
          dataLabels: {
            show: true,
            value: {
              offsetY: -8,
              fontSize: "24px",
            },
          },
        },
      },
      series: [{{ $activeUsersPercentage ?? 78 }}],
      colors: ["var(--tblr-primary)"],
      legend: { show: false },
    }).render();
  }
});
</script>
@endpush