<?php
require_once __DIR__ . '/../config/config.php';
Auth::requireLogin();

// التحقق من الفترة وضمان أنها نص صريح دائماً وليست Null
$period = in_array($_GET['period'] ?? 'daily', ['daily','weekly','monthly'], true) ? $_GET['period'] : 'daily';

$reportModel = new Report();

// حماية إضافية: إجبار المتغير على أن يكون نصاً عند إرساله للدالة لمنع الـ TypeError
$report = $reportModel->summary((string)$period);
$byService = $reportModel->byService($report['start'], $report['end']);

$pageTitle = 'Reports';
$activeMenu = 'reports';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
  <div>
    <h1 class="h4 font-display mb-1">Reports</h1>
    <p class="text-muted mb-0 small"><?= e(format_date($report['start'])) ?> — <?= e(format_date($report['end'])) ?></p>
  </div>
  <div class="d-flex gap-2">
    <a href="?period=daily" class="filter-chip <?= $period==='daily'?'active':'' ?>">Daily</a>
    <a href="?period=weekly" class="filter-chip <?= $period==='weekly'?'active':'' ?>">Weekly</a>
    <a href="?period=monthly" class="filter-chip <?= $period==='monthly'?'active':'' ?>">Monthly</a>
    <a href="<?= e(APP_URL) ?>/pages/export.php?type=pdf&date_from=<?= e($report['start']) ?>&date_to=<?= e($report['end']) ?>" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-file-pdf me-1"></i>Export PDF</a>
  </div>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-icon bg-primary-soft"><i class="fa-solid fa-calendar-check"></i></div><div class="stat-value mono-num"><?= (int) $report['totals']['count'] ?></div><div class="stat-label">Appointments</div></div></div>
  <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-icon bg-success-soft"><i class="fa-solid fa-sack-dollar"></i></div><div class="stat-value mono-num"><?= e(format_money($report['totals']['revenue'])) ?></div><div class="stat-label">Revenue (Completed)</div></div></div>
  <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-icon bg-warning-soft"><i class="fa-solid fa-hourglass-half"></i></div><div class="stat-value mono-num"><?= (int) ($report['totals']['pending'] ?? 0) ?></div><div class="stat-label">Pending</div></div></div>
  <div class="col-6 col-lg-3"><div class="stat-card"><div class="stat-icon bg-danger-soft"><i class="fa-solid fa-circle-xmark"></i></div><div class="stat-value mono-num"><?= (int) ($report['totals']['cancelled'] ?? 0) ?></div><div class="stat-label">Cancelled</div></div></div>
</div>

<div class="row g-3">
  <div class="col-lg-5">
    <div class="card h-100">
      <div class="card-header">Revenue by Service</div>
      <div class="table-responsive">
        <table class="table table-modern mb-0">
          <thead><tr><th>Service</th><th class="text-end">Bookings</th><th class="text-end">Revenue</th></tr></thead>
          <tbody>
            <?php if (!$byService): ?><tr><td colspan="3" class="text-center text-muted py-4">No data for this period.</td></tr><?php endif; ?>
            <?php foreach ($byService as $bs): ?>
            <tr>
              <td><?= e($bs['name']) ?></td>
              <td class="text-end mono-num"><?= (int) $bs['total'] ?></td>
              <td class="text-end mono-num"><?= e(format_money($bs['revenue'])) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="card h-100">
      <div class="card-header">Appointment Log</div>
      <div class="table-responsive">
        <table class="table table-modern mb-0">
          <thead><tr><th>Date</th><th>Customer</th><th>Service</th><th>Status</th></tr></thead>
          <tbody>
            <?php if (!$report['rows']): ?><tr><td colspan="4" class="text-center text-muted py-4">No appointments in this period.</td></tr><?php endif; ?>
            <?php foreach ($report['rows'] as $r): ?>
            <tr>
              <td><?= e(format_date($r['appointment_date'])) ?></td>
              <td><?= e($r['customer_name']) ?></td>
              <td><?= e($r['service_name']) ?></td>
              <td><span class="badge-status <?= status_badge_class($r['status']) ?>"><?= e($r['status']) ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>