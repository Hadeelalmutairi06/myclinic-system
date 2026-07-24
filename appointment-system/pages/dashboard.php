<?php
require_once __DIR__ . '/../config/config.php';
Auth::requireLogin();

$apptModel = new Appointment();
$stats = $apptModel->stats();

// Trend data: last 7 days counts (fill gaps with 0)
$dailyRaw = $apptModel->dailyCounts(6);
$dailyMap = [];
foreach ($dailyRaw as $row) { $dailyMap[$row['d']] = (int) $row['c']; }
$trendLabels = [];
$trendValues = [];
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i day"));
    $trendLabels[] = date('D', strtotime($d));
    $trendValues[] = $dailyMap[$d] ?? 0;
}

// Status breakdown for doughnut
$statusRaw = $apptModel->statusBreakdown();
$statusMap = ['Pending' => 0, 'Confirmed' => 0, 'Completed' => 0, 'Cancelled' => 0];
foreach ($statusRaw as $row) { $statusMap[$row['status']] = (int) $row['c']; }

$dashboardData = [
    'trend'  => ['labels' => $trendLabels, 'values' => $trendValues],
    'status' => ['labels' => array_keys($statusMap), 'values' => array_values($statusMap)],
];

// Recent appointments (latest 6)
$recent = $apptModel->list(['limit' => 6, 'offset' => 0, 'sort' => 'created_at', 'dir' => 'desc']);

$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
  <div>
    <h1 class="h4 font-display mb-1">Welcome back, <?= e(explode(' ', Auth::user()['full_name'])[0]) ?> 👋</h1>
    <p class="text-muted mb-0 small">Here's what's happening with your appointments today.</p>
  </div>
  <a href="<?= e(APP_URL) ?>/pages/appointments/add.php" class="btn btn-primary text-white">
    <i class="fa-solid fa-plus me-1"></i> New Appointment
  </a>
</div>

<!-- Stat cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-4 col-xl">
    <div class="stat-card">
      <div class="stat-icon bg-primary-soft"><i class="fa-solid fa-calendar-days"></i></div>
      <div class="stat-value mono-num"><?= (int) $stats['total'] ?></div>
      <div class="stat-label">Total Appointments</div>
    </div>
  </div>
  <div class="col-6 col-lg-4 col-xl">
    <div class="stat-card">
      <div class="stat-icon bg-accent-soft"><i class="fa-solid fa-calendar-day"></i></div>
      <div class="stat-value mono-num"><?= (int) $stats['today'] ?></div>
      <div class="stat-label">Today's Appointments</div>
    </div>
  </div>
  <div class="col-6 col-lg-4 col-xl">
    <div class="stat-card">
      <div class="stat-icon bg-warning-soft"><i class="fa-solid fa-hourglass-half"></i></div>
      <div class="stat-value mono-num"><?= (int) $stats['upcoming'] ?></div>
      <div class="stat-label">Upcoming</div>
    </div>
  </div>
  <div class="col-6 col-lg-4 col-xl">
    <div class="stat-card">
      <div class="stat-icon bg-success-soft"><i class="fa-solid fa-circle-check"></i></div>
      <div class="stat-value mono-num"><?= (int) $stats['completed'] ?></div>
      <div class="stat-label">Completed</div>
    </div>
  </div>
  <div class="col-6 col-lg-4 col-xl">
    <div class="stat-card">
      <div class="stat-icon bg-danger-soft"><i class="fa-solid fa-circle-xmark"></i></div>
      <div class="stat-value mono-num"><?= (int) $stats['cancelled'] ?></div>
      <div class="stat-label">Cancelled</div>
    </div>
  </div>
</div>

<!-- Charts -->
<div class="row g-3 mb-4">
  <div class="col-lg-8">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Appointment Trend <span class="text-muted fw-normal">· last 7 days</span></span>
      </div>
      <div class="card-body">
        <div style="height:260px;"><canvas id="trendChart"></canvas></div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header">Status Breakdown</div>
      <div class="card-body">
        <div style="height:260px;"><canvas id="statusChart"></canvas></div>
      </div>
    </div>
  </div>
</div>

<!-- Recent appointments -->
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span>Recent Appointments</span>
    <a href="<?= e(APP_URL) ?>/pages/appointments/index.php" class="small">View all <i class="fa-solid fa-arrow-right ms-1"></i></a>
  </div>
  <div class="table-responsive">
    <table class="table table-modern mb-0">
      <thead>
        <tr>
          <th>Customer</th><th>Service</th><th>Staff</th><th>Date &amp; Time</th><th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$recent): ?>
          <tr><td colspan="5" class="text-center text-muted py-4">No appointments yet.</td></tr>
        <?php endif; ?>
        <?php foreach ($recent as $a): ?>
        <tr>
          <td>
            <div class="fw-semibold"><?= e($a['customer_name']) ?></div>
            <div class="small text-muted"><?= e($a['phone']) ?></div>
          </td>
          <td><?= e($a['service_name']) ?></td>
          <td><?= e($a['staff_name']) ?></td>
          <td><?= e(format_date($a['appointment_date'])) ?> · <?= e(format_time($a['appointment_time'])) ?></td>
          <td><span class="badge-status <?= status_badge_class($a['status']) ?>"><?= e($a['status']) ?></span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php
$extraScripts = '<script>window.dashboardData = ' . json_encode($dashboardData) . ';</script>'
  . '<script src="' . e(APP_URL) . '/assets/js/charts.js"></script>';
require_once __DIR__ . '/../includes/footer.php';
?>
