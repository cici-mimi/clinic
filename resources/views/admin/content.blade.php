<style>
  .statistic-block {
  padding-left: 12px;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.border-users {
  border-left: 4px solid #4e73df; /* Blue */
}

.border-appointments {
  border-left: 4px solid #1cc88a; /* Green */
}

.border-todays-users {
  border-left: 4px solid #36b9cc; /* Teal */
}

.border-todays-appointments {
  border-left: 4px solid #f6c23e; /* Yellow */
}

.border-pending {
  border-left: 4px solid #e74a3b; /* Red */
}
</style>


<div class="page-content">
  <div class="page-header">
    <div class="container-fluid">
      <h2 class="h5 no-margin-bottom">Dashboard</h2>
    </div>
  </div>

  <!-- Statistics Row -->
  <section class="py-3">
    <div class="container-fluid">
      <div class="row g-3">

        <!-- Total Users -->
        <div class="col-md-2 col-sm-6">
          <div class="statistic-block block shadow-sm rounded border-users">
            <div class="progress-details d-flex align-items-end justify-content-between">
              <div class="title"><div class="icon"><i class="icon-user-1"></i></div><strong>Total Users</strong></div>
              <div class="number dashtext-1">{{ $user }}</div>
            </div>
          </div>
        </div>

        <!-- Total Appointments -->
        <div class="col-md-2 col-sm-6">
          <div class="statistic-block block shadow-sm rounded border-appointments">
            <div class="progress-details d-flex align-items-end justify-content-between">
              <div class="title"><div class="icon"><i class="icon-contract"></i></div><strong>Total Appointments</strong></div>
              <div class="number dashtext-2">{{ $appointment }}</div>
            </div>
          </div>
        </div>

        <!-- Today's Users -->
        <div class="col-md-2 col-sm-6">
          <div class="statistic-block block shadow-sm rounded border-todays-users">
            <div class="progress-details d-flex align-items-end justify-content-between">
              <div class="title"><div class="icon"><i class="icon-paper-and-pencil"></i></div><strong>Today's Users</strong></div>
              <div class="number dashtext-3">{{ $todays_users }}</div>
            </div>
          </div>
        </div>

        <!-- Today's Appointments -->
        <div class="col-md-2 col-sm-6">
          <div class="statistic-block block shadow-sm rounded border-todays-appointments">
            <div class="progress-details d-flex align-items-end justify-content-between">
              <div class="title"><div class="icon"><i class="icon-writing-whiteboard"></i></div><strong>Today's Appointments</strong></div>
              <div class="number dashtext-4">{{ $todays_appointments }}</div>
            </div>
          </div>
        </div>

        <!-- Pending Appointments -->
        <div class="col-md-2 col-sm-6">
          <div class="statistic-block block shadow-sm rounded border-pending">
            <div class="progress-details d-flex align-items-end justify-content-between">
              <div class="title"><div class="icon"><i class="icon-clock"></i></div><strong>Pending</strong></div>
              <div class="number dashtext-5">{{ $pending }}</div>
            </div>
          </div>
        </div>

        {{-- <!-- Today's Logbook Entries -->
        <div class="col-md-2 col-sm-6">
          <div class="statistic-block block shadow-sm rounded">
            <div class="progress-details d-flex align-items-end justify-content-between">
              <div class="title"><div class="icon"><i class="icon-list"></i></div><strong>Today's Logbook</strong></div>
              <div class="number dashtext-6" id="logbookToday">—</div>
            </div>
          </div>
        </div> --}}

      </div>
    </div>
  </section>

  <!-- Charts Section -->
  <section class="py-4">
    <div class="container-fluid">
      <div class="row g-4">

        <!-- System Overview Chart -->
        <div class="col-lg-12">
          <div class="bar-chart block shadow-sm rounded p-3">
            <h4 class="mb-3">System Overview</h4>
            <canvas id="dashboardBarChart"></canvas>
          </div>
        </div>

        <!-- Weekly Users & Appointments Chart -->
        <div class="col-lg-12">
          <div class="bar-chart block shadow-sm rounded p-3">
            <h4 class="mb-3">Weekly Users & Appointments</h4>
            <canvas id="weeklyChart"></canvas>
          </div>
        </div>

        <!-- Logbook Entries Chart -->
        {{-- <div class="col-lg-12">
          <div class="bar-chart block shadow-sm rounded p-3">
            <h4 class="mb-3">Logbook Entries This Week</h4>
            <canvas id="logbookChart"></canvas>
          </div>
        </div> --}}

      </div>
    </div>
  </section>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  new Chart(document.getElementById('dashboardBarChart').getContext('2d'), {
    type: 'bar',
    data: {
      labels: ['Total Users', 'Total Appointments', "Today's Users", "Today's Appointments"],// sa x axis na labels
      datasets: [{
        label: 'Counts',
        data: [{{ $user }}, {{ $appointment }}, {{ $todays_users }}, {{ $todays_appointments }}],
        backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e']
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
        title: { display: true, text: 'System Statistics' }
      },
      scales: {
        y: { beginAtZero: true, ticks: { precision: 0 } }
      }
    }
  });

  const weekLabels = @json(array_map(function($date) {
    return \Carbon\Carbon::parse($date)->format('D');
  }, $dates));

  
  new Chart(document.getElementById('weeklyChart').getContext('2d'), {
    type: 'line',
    data: {
      labels: weekLabels,
      datasets: [
        {
          label: 'Users',
          data: @json($user_counts),
          borderColor: '#4e73df',
          backgroundColor: 'rgba(78, 115, 223, 0.2)',
          tension: 0.3,
          fill: true
        },
        {
          label: 'Appointments',
          data: @json($counts),
          borderColor: '#1cc88a',
          backgroundColor: 'rgba(28, 200, 138, 0.2)',
          tension: 0.3,
          fill: true
        }
      ]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'top' },
        title: { display: true, text: 'Users & Appointments Last 7 Days' }
      },
      scales: {
        y: { beginAtZero: true, ticks: { precision: 0 } }
      }
    }
  });

  // Logbook Chart + Today's Count
  fetch('/admin/logbook-stats')
    .then(res => res.json())
    .then(data => {
      document.getElementById('logbookToday').textContent = data.today;
      console.log("Logbook Chart Data:", data); // 👈 Add this line
      const labels = data.weekDates.map(date => {
        const d = new Date(date);
        return d.toLocaleDateString('en-US', { weekday: 'short' });
      });

      new Chart(document.getElementById('logbookChart').getContext('2d'), {
        type: 'bar',
        data: {
          labels: labels,
          datasets: [{
            label: 'Logbook Entries',
            data: data.logbookCounts,
            backgroundColor: '#6ec1e4',
            borderRadius: 5
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: { display: false },
            title: { display: true, text: 'Logbook Entries This Week' }
          },
          scales: {
            y: { beginAtZero: true, ticks: { precision: 0 } }
          }
        }
      });
    });
</script>