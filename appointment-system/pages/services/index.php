<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireLogin();

$serviceModel = new Service();
$services = $serviceModel->all();

$pageTitle = 'Services';
$activeMenu = 'services';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
  <div>
    <h1 class="h4 font-display mb-1">Services</h1>
    <p class="text-muted mb-0 small"><?= count($services) ?> service<?= count($services) === 1 ? '' : 's' ?> configured</p>
  </div>
  <a href="<?= e(APP_URL) ?>/pages/services/add.php" class="btn btn-primary text-white"><i class="fa-solid fa-plus me-1"></i>Add Service</a>
</div>

<div class="row g-3">
  <?php if (!$services): ?>
    <div class="col-12"><div class="card"><div class="card-body text-center text-muted py-5">No services yet. Add your first one.</div></div></div>
  <?php endif; ?>
  <?php foreach ($services as $s): ?>
  <div class="col-md-6 col-xl-4">
    <div class="card h-100">
      <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <h5 class="font-display mb-0"><?= e($s['name']) ?></h5>
          <span class="badge-status <?= $s['status'] === 'active' ? 'badge-completed' : 'badge-cancelled' ?>"><?= e(ucfirst($s['status'])) ?></span>
        </div>
        <p class="text-muted small flex-grow-1"><?= e($s['description'] ?: 'No description provided.') ?></p>
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="small text-muted"><i class="fa-solid fa-clock me-1"></i><?= (int) $s['duration_minutes'] ?> min</div>
          <div class="fw-bold mono-num text-primary"><?= e(format_money($s['price'])) ?></div>
        </div>
        <div class="d-flex gap-2">
          <a href="<?= e(APP_URL) ?>/pages/services/edit.php?id=<?= (int) $s['id'] ?>" class="btn btn-sm btn-outline-secondary flex-grow-1"><i class="fa-solid fa-pen me-1"></i>Edit</a>
          <a href="<?= e(APP_URL) ?>/pages/services/delete.php?id=<?= (int) $s['id'] ?>&csrf_token=<?= e(csrf_token()) ?>"
             class="btn btn-sm btn-outline-danger" data-confirm="Delete the service '<?= e($s['name']) ?>'?"><i class="fa-solid fa-trash"></i></a>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
