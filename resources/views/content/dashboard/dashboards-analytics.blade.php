
@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Analytics')

@section('vendor-style')
@vite('resources/assets/vendor/libs/apex-charts/apex-charts.scss')
@endsection

@section('vendor-script')
@vite('resources/assets/vendor/libs/apex-charts/apexcharts.js')

@endsection

@section('page-script')
@vite('resources/assets/js/dashboards-analytics.js')
@endsection

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<div class="row">
  <div class="col-12 mb-6 order-0">
    <div class="card">
      <div class="d-flex align-items-start row">
        <div class="col-sm-7">
          <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
              {{ session('success') }}
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif
            <h5 class="card-title text-primary-edit mb-3">
              Welcome {{ Auth::user()->name }}! 🎉
            </h5>
            <p class="mb-6">Welcome to your dashboard.</p>
          </div>
        </div>
        <div class="col-sm-5 text-center text-sm-left">
          <div class="card-body pb-0 px-0 px-md-6">
            <img src="{{ asset('assets/img/illustrations/man-with-laptop.png') }}" height="175" class="scaleX-n1-rtl" alt="View Badge User">
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Tabs for Time Periods -->
  <div class="col-12 mb-4">
    <ul class="nav nav-tabs" id="analyticsTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="daily-tab" data-bs-toggle="tab" data-bs-target="#daily" type="button" role="tab" aria-controls="daily" aria-selected="true">Daily</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="weekly-tab" data-bs-toggle="tab" data-bs-target="#weekly" type="button" role="tab" aria-controls="weekly" aria-selected="false">Weekly</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="monthly-tab" data-bs-toggle="tab" data-bs-target="#monthly" type="button" role="tab" aria-controls="monthly" aria-selected="false">Monthly</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="yearly-tab" data-bs-toggle="tab" data-bs-target="#yearly" type="button" role="tab" aria-controls="yearly" aria-selected="false">Yearly</button>
      </li>
    </ul>

    <div class="tab-content" id="analyticsTabsContent">
      <!-- Daily Tab -->
      <div class="tab-pane fade show active" id="daily" role="tabpanel" aria-labelledby="daily-tab">
        <div class="row">
          <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
              <div class="card-header bg-dark text-white">Appointments (Last 7 Days)</div>
              <div class="card-body">
                <canvas id="appointmentsDailyChart" height="200"></canvas>
              </div>
            </div>
          </div>
          <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
              <div class="card-header bg-dark text-white">Service Charges (Last 7 Days)</div>
              <div class="card-body">
                <canvas id="serviceChargesDailyChart" height="200"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Weekly Tab -->
      <div class="tab-pane fade" id="weekly" role="tabpanel" aria-labelledby="weekly-tab">
        <div class="row">
          <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
              <div class="card-header bg-dark text-white">Appointments (Last 4 Weeks)</div>
              <div class="card-body">
                <canvas id="appointmentsWeeklyChart" height="200"></canvas>
              </div>
            </div>
          </div>
          <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
              <div class="card-header bg-dark text-white">Service Charges (Last 4 Weeks)</div>
              <div class="card-body">
                <canvas id="serviceChargesWeeklyChart" height="200"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Monthly Tab -->
      <div class="tab-pane fade" id="monthly" role="tabpanel" aria-labelledby="monthly-tab">
        <div class="row">
          <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
              <div class="card-header bg-dark text-white">Appointments (Last 6 Months)</div>
              <div class="card-body">
                <canvas id="appointmentsMonthlyChart" height="200"></canvas>
              </div>
            </div>
          </div>
          <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
              <div class="card-header bg-dark text-white">Service Charges (Last 6 Months)</div>
              <div class="card-body">
                <canvas id="serviceChargesMonthlyChart" height="200"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Yearly Tab -->
      <div class="tab-pane fade" id="yearly" role="tabpanel" aria-labelledby="yearly-tab">
        <div class="row">
          <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
              <div class="card-header bg-dark text-white">Appointments (Last 3 Years)</div>
              <div class="card-body">
                <canvas id="appointmentsYearlyChart" height="200"></canvas>
              </div>
            </div>
          </div>
          <div class="col-md-6 mb-4">
            <div class="card shadow-sm">
              <div class="card-header bg-dark text-white">Service Charges (Last 3 Years)</div>
              <div class="card-body">
                <canvas id="serviceChargesYearlyChart" height="200"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  // Data from Blade to JavaScript
  const appointmentsByDay = @json($appointmentsByDay);
  const appointmentsByWeek = @json($appointmentsByWeek);
  const appointmentsByMonth = @json($appointmentsByMonth);
  const appointmentsByYear = @json($appointmentsByYear);
  const serviceChargesByDay = @json($serviceChargesByDay);
  const serviceChargesByWeek = @json($serviceChargesByWeek);
  const serviceChargesByMonth = @json($serviceChargesByMonth);
  const serviceChargesByYear = @json($serviceChargesByYear);

  // Function to create a chart
  function createChart(canvasId, labels, data, label, backgroundColor, yAxisTitle) {
    new Chart(document.getElementById(canvasId), {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: label,
          data: data,
          backgroundColor: backgroundColor,
          borderColor: backgroundColor,
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true,
            title: {
              display: true,
              text: yAxisTitle
            }
          },
          x: {
            title: {
              display: true,
              text: 'Time Period'
            }
          }
        },
        plugins: {
          legend: {
            display: true,
            position: 'top'
          }
        }
      }
    });
  }

  // Daily Charts
  const dailyLabels = Object.keys(appointmentsByDay).map(day => {
    const date = new Date(day);
    return date.toLocaleString('default', { month: 'short', day: 'numeric' });
  });
  createChart(
    'appointmentsDailyChart',
    dailyLabels,
    Object.values(appointmentsByDay),
    'Appointments',
    '#cd8e33',
    'Number of Appointments'
  );
  createChart(
    'serviceChargesDailyChart',
    dailyLabels,
    Object.values(serviceChargesByDay),
    'Service Charges ($)',
    '#f5e17f',
    'Total Service Charges ($)'
  );

  // Weekly Charts
  const weeklyLabels = Object.keys(appointmentsByWeek).map(week => {
    // Use regex to extract year and week number more reliably
    const match = week.match(/^(\d{4})-W(\d{1,2})$/);
    if (match) {
      const year = match[1];
      const weekNum = match[2];
      return `Week ${weekNum}, ${year}`;
    }
    return week; // Fallback to original key if parsing fails
  });
  createChart(
    'appointmentsWeeklyChart',
    weeklyLabels,
    Object.values(appointmentsByWeek),
    'Appointments',
    '#cd8e33',
    'Number of Appointments'
  );
  createChart(
    'serviceChargesWeeklyChart',
    weeklyLabels,
    Object.values(serviceChargesByWeek),
    'Service Charges ($)',
    '#f5e17f',
    'Total Service Charges ($)'
  );

  // Monthly Charts
  const monthlyLabels = Object.keys(appointmentsByMonth).map(month => {
    const date = new Date(month + '-01');
    return date.toLocaleString('default', { month: 'short', year: 'numeric' });
  });
  createChart(
    'appointmentsMonthlyChart',
    monthlyLabels,
    Object.values(appointmentsByMonth),
    'Appointments',
    '#cd8e33',
    'Number of Appointments'
  );
  createChart(
    'serviceChargesMonthlyChart',
    monthlyLabels,
    Object.values(serviceChargesByMonth),
    'Service Charges ($)',
    '#f5e17f',
    'Total Service Charges ($)'
  );

  // Yearly Charts
  const yearlyLabels = Object.keys(appointmentsByYear);
  createChart(
    'appointmentsYearlyChart',
    yearlyLabels,
    Object.values(appointmentsByYear),
    'Appointments',
    '#cd8e33',
    'Number of Appointments'
  );
  createChart(
    'serviceChargesYearlyChart',
    yearlyLabels,
    Object.values(serviceChargesByYear),
    'Service Charges ($)',
    '#f5e17f',
    'Total Service Charges ($)'
  );


</script>
@endsection
