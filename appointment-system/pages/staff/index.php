<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireLogin();

$staffModel = new Staff();
$staffList = $staffModel->all();

$pageTitle = 'Staff';
$activeMenu = 'staff';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
  <div>
    <h1 class="h4 font-display mb-1">Staff Members</h1>
    <p class="text-muted mb-0 small"><?= count($staffList) ?> team member<?= count($staffList) === 1 ? '' : 's' ?></p>
  </div>
  <a href="<?= e(APP_URL) ?>/pages/staff/add.php" class="btn btn-primary text-white"><i class="fa-solid fa-plus me-1"></i>Add Staff</a>
</div>

<div class="row g-3">
  <?php if (!$staffList): ?>
    <div class="col-12"><div class="card"><div class="card-body text-center text-muted py-5">No staff members yet.</div></div></div>
  <?php endif; ?>
  <?php foreach ($staffList as $st): ?>
  <div class="col-md-6 col-xl-4">
    <div class="card h-100">
      <div class="card-body">
        <div class="d-flex align-items-center gap-3 mb-3">
          <span class="avatar-circle" style="width:48px;height:48px;font-size:1.1rem;background:linear-gradient(135deg,var(--primary),var(--primary-dk));color:#fff;"><?= e(strtoupper(substr($st['full_name'],0,1))) ?></span>
          <div>
            <div class="fw-semibold"><?= e($st['full_name']) ?></div>
            <div class="small text-muted"><?= e($st['position'] ?: '—') ?></div>
          </div>
          <span class="badge-status <?= $st['status'] === 'active' ? 'badge-completed' : 'badge-cancelled' ?> ms-auto"><?= e(ucfirst($st['status'])) ?></span>
        </div>
        <div class="small text-muted mb-1"><i class="fa-solid fa-phone me-2"></i><?= e($st['phone'] ?: '—') ?></div>
        <div class="small text-muted mb-1"><i class="fa-solid fa-envelope me-2"></i><?= e($st['email'] ?: '—') ?></div>
        <div class="small text-muted mb-3"><i class="fa-solid fa-clock me-2"></i><?= e($st['working_hours'] ?: '—') ?></div>
        <div class="d-flex gap-2">
          <a href="<?= e(APP_URL) ?>/pages/staff/edit.php?id=<?= (int) $st['id'] ?>" class="btn btn-sm btn-outline-secondary flex-grow-1"><i class="fa-solid fa-pen me-1"></i>Edit</a>
          <a href="<?= e(APP_URL) ?>/pages/staff/delete.php?id=<?= (int) $st['id'] ?>&csrf_token=<?= e(csrf_token()) ?>"
             class="btn btn-sm btn-outline-danger" data-confirm="Delete staff member '<?= e($st['full_name']) ?>'?"><i class="fa-solid fa-trash"></i></a>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
