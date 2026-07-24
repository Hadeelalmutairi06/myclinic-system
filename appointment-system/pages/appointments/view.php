<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireLogin();

$apptModel = new Appointment();
$id = (int) ($_GET['id'] ?? 0);
$a = $apptModel->find($id);
if (!$a) {
    set_flash('danger', 'Appointment not found.');
    redirect(APP_URL . '/pages/appointments/index.php');
}

$pageTitle = 'Appointment Details';
$activeMenu = 'appointments';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="mb-4">
  <a href="<?= e(APP_URL) ?>/pages/appointments/index.php" class="text-muted small"><i class="fa-solid fa-arrow-left me-1"></i>Back to appointments</a>
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mt-2">
    <h1 class="h4 font-display mb-0">Appointment #<?= (int) $a['id'] ?></h1>
    <span class="badge-status <?= status_badge_class($a['status']) ?> fs-6"><?= e($a['status']) ?></span>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card mb-3">
      <div class="card-header">Appointment Information</div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6"><div class="text-muted small">Service</div><div class="fw-semibold"><?= e($a['service_name']) ?></div></div>
          <div class="col-md-6"><div class="text-muted small">Staff Member</div><div class="fw-semibold"><?= e($a['staff_name']) ?></div></div>
          <div class="col-md-6"><div class="text-muted small">Date</div><div class="fw-semibold"><?= e(format_date($a['appointment_date'])) ?></div></div>
          <div class="col-md-6"><div class="text-muted small">Time</div><div class="fw-semibold"><?= e(format_time($a['appointment_time'])) ?></div></div>
          <div class="col-md-6"><div class="text-muted small">Price</div><div class="fw-semibold"><?= e(format_money($a['service_price'])) ?></div></div>
          <div class="col-12"><div class="text-muted small">Notes</div><div><?= nl2br(e($a['notes'] ?: '—')) ?></div></div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card mb-3">
      <div class="card-header">Customer</div>
      <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-3">
          <span class="avatar-circle" style="background:linear-gradient(135deg,var(--primary),var(--primary-dk));color:#fff;"><?= e(strtoupper(substr($a['customer_name'],0,1))) ?></span>
          <div class="fw-semibold"><?= e($a['customer_name']) ?></div>
        </div>
        <div class="small text-muted mb-1"><i class="fa-solid fa-phone me-2"></i><?= e($a['phone']) ?></div>
        <?php if ($a['email']): ?><div class="small text-muted"><i class="fa-solid fa-envelope me-2"></i><?= e($a['email']) ?></div><?php endif; ?>
      </div>
    </div>
    <div class="d-grid gap-2">
      <a href="<?= e(APP_URL) ?>/pages/appointments/edit.php?id=<?= (int) $a['id'] ?>" class="btn btn-primary text-white"><i class="fa-solid fa-pen me-1"></i>Edit Appointment</a>
      <a href="<?= e(APP_URL) ?>/pages/appointments/delete.php?id=<?= (int) $a['id'] ?>&csrf_token=<?= e(csrf_token()) ?>"
         class="btn btn-outline-danger" data-confirm="Delete this appointment? This cannot be undone.">
        <i class="fa-solid fa-trash me-1"></i>Delete Appointment
      </a>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
