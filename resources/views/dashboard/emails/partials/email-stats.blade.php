{{-- resources/views/dashboard/emails/partials/email-stats.blade.php --}}
<div class="row">
  <div class="col-lg-3 col-6">
      <div class="small-box bg-info">
          <div class="inner">
              <h3>{{ $stats['total'] ?? 0 }}</h3>
              <p>Total Emails</p>
          </div>
          <div class="icon">
              <i class="fas fa-envelope"></i>
          </div>
          <a href="{{ route('dashboard.emails.index') }}" class="small-box-footer">
              More info <i class="fas fa-arrow-circle-right"></i>
          </a>
      </div>
  </div>

  <div class="col-lg-3 col-6">
      <div class="small-box bg-success">
          <div class="inner">
              <h3>{{ $stats['sent'] ?? 0 }}</h3>
              <p>Sent Successfully</p>
          </div>
          <div class="icon">
              <i class="fas fa-check-circle"></i>
          </div>
          <a href="{{ route('dashboard.emails.index', ['status' => 'sent']) }}" class="small-box-footer">
              More info <i class="fas fa-arrow-circle-right"></i>
          </a>
      </div>
  </div>

  <div class="col-lg-3 col-6">
      <div class="small-box bg-warning">
          <div class="inner">
              <h3>{{ $stats['scheduled'] ?? 0 }}</h3>
              <p>Scheduled</p>
          </div>
          <div class="icon">
              <i class="fas fa-clock"></i>
          </div>
          <a href="{{ route('dashboard.emails.index', ['status' => 'scheduled']) }}" class="small-box-footer">
              More info <i class="fas fa-arrow-circle-right"></i>
          </a>
      </div>
  </div>

  <div class="col-lg-3 col-6">
      <div class="small-box bg-danger">
          <div class="inner">
              <h3>{{ $stats['failed'] ?? 0 }}</h3>
              <p>Failed</p>
          </div>
          <div class="icon">
              <i class="fas fa-exclamation-triangle"></i>
          </div>
          <a href="{{ route('dashboard.emails.index', ['status' => 'failed']) }}" class="small-box-footer">
              More info <i class="fas fa-arrow-circle-right"></i>
          </a>
      </div>
  </div>
</div>

<!-- Additional Stats Cards -->
<div class="row">
  <div class="col-md-6">
      <div class="card">
          <div class="card-header">
              <h3 class="card-title">
                  <i class="fas fa-chart-pie"></i> Email Status Overview
              </h3>
          </div>
          <div class="card-body">
              <canvas id="emailStatusChart" width="400" height="200"></canvas>
          </div>
      </div>
  </div>

  <div class="col-md-6">
      <div class="card">
          <div class="card-header">
              <h3 class="card-title">
                  <i class="fas fa-calendar-alt"></i> This Month's Activity
              </h3>
          </div>
          <div class="card-body">
              <div class="row">
                  <div class="col-6 text-center">
                      <div class="progress-group">
                          <span class="progress-text">Emails Sent</span>
                          <span class="float-right"><b>{{ $stats['sent'] ?? 0 }}</b></span>
                          <div class="progress progress-sm">
                              @php
                                  $total = ($stats['total'] ?? 0);
                                  $sent = ($stats['sent'] ?? 0);
                                  $percentage = $total > 0 ? round(($sent / $total) * 100) : 0;
                              @endphp
                              <div class="progress-bar bg-success" style="width: {{ $percentage }}%"></div>
                          </div>
                      </div>
                  </div>
                  <div class="col-6 text-center">
                      <div class="progress-group">
                          <span class="progress-text">Success Rate</span>
                          <span class="float-right"><b>{{ $percentage }}%</b></span>
                          <div class="progress progress-sm">
                              <div class="progress-bar bg-info" style="width: {{ $percentage }}%"></div>
                          </div>
                      </div>
                  </div>
              </div>

              <div class="row mt-3">
                  <div class="col-12">
                      <div class="info-box bg-light">
                          <span class="info-box-icon"><i class="fas fa-draft2digital"></i></span>
                          <div class="info-box-content">
                              <span class="info-box-text">Draft Emails</span>
                              <span class="info-box-number">{{ $stats['draft'] ?? 0 }}</span>
                              <div class="progress">
                                  <div class="progress-bar" style="width: 100%"></div>
                              </div>
                              <span class="progress-description">
                                  <a href="{{ route('dashboard.emails.index', ['status' => 'draft']) }}">
                                      View all drafts
                                  </a>
                              </span>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
</div>

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Email Status Pie Chart
    const ctx = document.getElementById('emailStatusChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Sent', 'Failed', 'Scheduled', 'Pending', 'Draft'],
            datasets: [{
                data: [
                    {{ $stats['sent'] ?? 0 }},
                    {{ $stats['failed'] ?? 0 }},
                    {{ $stats['scheduled'] ?? 0 }},
                    {{ $stats['pending'] ?? 0 }},
                    {{ $stats['draft'] ?? 0 }}
                ],
                backgroundColor: [
                    '#28a745',
                    '#dc3545',
                    '#ffc107',
                    '#17a2b8',
                    '#6c757d'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
  });
</script>
@endpush