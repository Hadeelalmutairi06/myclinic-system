<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireLogin();

$apptModel = new Appointment();

$filters = [
    'search'     => clean($_GET['search'] ?? ''),
    'status'     => clean($_GET['status'] ?? ''),
    'date'       => clean($_GET['date'] ?? ''),
    'date_range' => clean($_GET['range'] ?? ''),
    'sort'       => clean($_GET['sort'] ?? 'appointment_date'),
    'dir'        => clean($_GET['dir'] ?? 'desc'),
];

$totalRows = $apptModel->count($filters);
[$offset, $perPage, $page, $totalPages] = paginate($totalRows, 10);
$filters['offset'] = $offset;
$filters['limit'] = $perPage;

$appointments = $apptModel->list($filters);

$pageTitle = 'Appointments';
$activeMenu = 'appointments';
require_once __DIR__ . '/../../includes/header.php';

function qs(array $override = []): string
{
    $params = array_merge($_GET, $override);
    return '?' . http_build_query(array_filter($params, fn($v) => $v !== '' && $v !== null));
}
?>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
  <div>
    <h1 class="h4 font-display mb-1">Appointments</h1>
    <p class="text-muted mb-0 small"><?= (int) $totalRows ?> total appointment<?= $totalRows === 1 ? '' : 's' ?></p>
  </div>
  <div class="d-flex gap-2 flex-wrap">
    <div class="dropdown">
      <button class="btn btn-outline-secondary" type="button" data-bs-toggle="dropdown"><i class="fa-solid fa-file-export me-1"></i>Export</button>
      <ul class="dropdown-menu dropdown-menu-end">
        <li><a class="dropdown-item" href="<?= e(APP_URL) ?>/pages/export.php?type=csv<?= e(qs()) !== '?' ? '&' . http_build_query($_GET) : '' ?>"><i class="fa-solid fa-file-csv me-2"></i>CSV</a></li>
        <li><a class="dropdown-item" href="<?= e(APP_URL) ?>/pages/export.php?type=excel<?= e(qs()) !== '?' ? '&' . http_build_query($_GET) : '' ?>"><i class="fa-solid fa-file-excel me-2"></i>Excel</a></li>
        <li><a class="dropdown-item" href="<?= e(APP_URL) ?>/pages/export.php?type=pdf<?= e(qs()) !== '?' ? '&' . http_build_query($_GET) : '' ?>"><i class="fa-solid fa-file-pdf me-2"></i>PDF</a></li>
      </ul>
    </div>
    <a href="<?= e(APP_URL) ?>/pages/appointments/add.php" class="btn btn-primary text-white"><i class="fa-solid fa-plus me-1"></i>New Appointment</a>
  </div>
</div>

<!-- Search + filters -->
<div class="card mb-3">
  <div class="card-body">
    <form method="get" class="row g-2 align-items-end">
      <div class="col-md-4">
        <label class="form-label">Search</label>
        <input type="text" name="search" class="form-control" placeholder="Name, phone, email, service…" value="<?= e($filters['search']) ?>">
      </div>
      <div class="col-md-2">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
          <option value="">All</option>
          <?php foreach (['Pending','Confirmed','Completed','Cancelled'] as $s): ?>
            <option value="<?= e($s) ?>" <?= $filters['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label">Date</label>
        <input type="date" name="date" class="form-control" value="<?= e($filters['date']) ?>">
      </div>
      <div class="col-md-2">
        <button class="btn btn-primary text-white w-100" type="submit"><i class="fa-solid fa-filter me-1"></i>Apply</button>
      </div>
      <div class="col-md-2">
        <a href="<?= e(APP_URL) ?>/pages/appointments/index.php" class="btn btn-outline-secondary w-100">Reset</a>
      </div>
    </form>

    <div class="d-flex gap-2 flex-wrap mt-3">
      <a class="filter-chip <?= $filters['date_range']==='today'?'active':'' ?>" href="<?= e(qs(['range'=>'today'])) ?>">Today</a>
      <a class="filter-chip <?= $filters['date_range']==='week'?'active':'' ?>" href="<?= e(qs(['range'=>'week'])) ?>">This Week</a>
      <a class="filter-chip <?= $filters['date_range']==='month'?'active':'' ?>" href="<?= e(qs(['range'=>'month'])) ?>">This Month</a>
      <a class="filter-chip <?= $filters['status']==='Pending'?'active':'' ?>" href="<?= e(qs(['status'=>'Pending'])) ?>">Pending</a>
      <a class="filter-chip <?= $filters['status']==='Completed'?'active':'' ?>" href="<?= e(qs(['status'=>'Completed'])) ?>">Completed</a>
      <a class="filter-chip <?= $filters['status']==='Cancelled'?'active':'' ?>" href="<?= e(qs(['status'=>'Cancelled'])) ?>">Cancelled</a>
    </div>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-modern mb-0">
      <thead>
        <tr>
          <th data-sort-link="customer_name">Customer <i class="fa-solid fa-sort small"></i></th>
          <th>Contact</th>
          <th>Service</th>
          <th>Staff</th>
          <th data-sort-link="appointment_date">Date &amp; Time <i class="fa-solid fa-sort small"></i></th>
          <th data-sort-link="status">Status <i class="fa-solid fa-sort small"></i></th>
          <th class="text-end">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$appointments): ?>
          <tr><td colspan="7" class="text-center text-muted py-5"><i class="fa-solid fa-calendar-xmark fa-2x mb-2 d-block"></i>No appointments found.</td></tr>
        <?php endif; ?>
        <?php foreach ($appointments as $a): ?>
        <tr>
          <td class="fw-semibold"><?= e($a['customer_name']) ?></td>
          <td>
            <div class="small"><i class="fa-solid fa-phone me-1 text-muted"></i><?= e($a['phone']) ?></div>
            <?php if ($a['email']): ?><div class="small text-muted"><i class="fa-solid fa-envelope me-1"></i><?= e($a['email']) ?></div><?php endif; ?>
          </td>
          <td><?= e($a['service_name']) ?></td>
          <td><?= e($a['staff_name']) ?></td>
          <td><?= e(format_date($a['appointment_date'])) ?><br><span class="text-muted small"><?= e(format_time($a['appointment_time'])) ?></span></td>
          <td><span class="badge-status <?= status_badge_class($a['status']) ?>"><?= e($a['status']) ?></span></td>
          <td class="text-end">
            <a href="<?= e(APP_URL) ?>/pages/appointments/view.php?id=<?= (int) $a['id'] ?>" class="icon-btn" title="View"><i class="fa-solid fa-eye"></i></a>
            <a href="<?= e(APP_URL) ?>/pages/appointments/edit.php?id=<?= (int) $a['id'] ?>" class="icon-btn" title="Edit"><i class="fa-solid fa-pen"></i></a>
            <a href="<?= e(APP_URL) ?>/pages/appointments/delete.php?id=<?= (int) $a['id'] ?>&csrf_token=<?= e(csrf_token()) ?>"
               class="icon-btn text-danger" title="Delete"
               data-confirm="Delete the appointment for <?= e($a['customer_name']) ?>? This cannot be undone.">
              <i class="fa-solid fa-trash"></i>
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($totalPages > 1): ?>
<nav class="mt-3">
  <ul class="pagination justify-content-center">
    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
      <li class="page-item <?= $p === $page ? 'active' : '' ?>">
        <a class="page-link" href="<?= e(qs(['page' => $p])) ?>"><?= $p ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
