<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireLogin();

$serviceModel = new Service();
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$existing = $serviceModel->find($id);
if (!$existing) {
    set_flash('danger', 'Service not found.');
    redirect(APP_URL . '/pages/services/index.php');
}

$errors = [];
$formData = $existing;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $formData = [
        'name'             => clean($_POST['name'] ?? ''),
        'duration_minutes' => (int) ($_POST['duration_minutes'] ?? 0),
        'price'            => (float) ($_POST['price'] ?? 0),
        'description'      => clean($_POST['description'] ?? ''),
        'status'           => clean($_POST['status'] ?? 'active'),
    ];

    if ($formData['name'] === '') $errors[] = 'Service name is required.';
    if ($formData['duration_minutes'] <= 0) $errors[] = 'Duration must be a positive number of minutes.';
    if ($formData['price'] < 0) $errors[] = 'Price cannot be negative.';

    if (!$errors) {
        $serviceModel->update($id, $formData);
        log_activity(Auth::id(), 'Updated service #' . $id);
        set_flash('success', 'Service updated successfully.');
        redirect(APP_URL . '/pages/services/index.php');
    }
}

$pageTitle = 'Edit Service';
$activeMenu = 'services';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="mb-4">
  <a href="<?= e(APP_URL) ?>/pages/services/index.php" class="text-muted small"><i class="fa-solid fa-arrow-left me-1"></i>Back to services</a>
  <h1 class="h4 font-display mt-2 mb-0">Edit Service</h1>
</div>

<div class="card">
  <div class="card-body">
    <?php if ($errors): ?>
      <div class="alert alert-danger"><ul class="mb-0 small"><?php foreach ($errors as $e0): ?><li><?= e($e0) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form method="post" class="needs-validation js-loading" novalidate>
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) $id ?>">
      <div class="row g-3">
        <div class="col-md-8">
          <label class="form-label">Service Name *</label>
          <input type="text" name="name" class="form-control" required value="<?= e($formData['name']) ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <option value="active" <?= $formData['status'] === 'active' ? 'selected' : '' ?>>Active</option>
            <option value="inactive" <?= $formData['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">Duration (minutes) *</label>
          <input type="number" min="1" name="duration_minutes" class="form-control" required data-validate="number-positive" value="<?= e((string)$formData['duration_minutes']) ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Price *</label>
          <input type="number" step="0.01" min="0" name="price" class="form-control" required data-validate="number-positive" value="<?= e((string)$formData['price']) ?>">
        </div>
        <div class="col-12">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control" rows="3"><?= e($formData['description']) ?></textarea>
        </div>
      </div>
      <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary text-white"><i class="fa-solid fa-check me-1"></i>Update Service</button>
        <a href="<?= e(APP_URL) ?>/pages/services/index.php" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
