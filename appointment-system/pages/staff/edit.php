<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireLogin();

$staffModel = new Staff();
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$existing = $staffModel->find($id);
if (!$existing) {
    set_flash('danger', 'Staff member not found.');
    redirect(APP_URL . '/pages/staff/index.php');
}

$errors = [];
$formData = $existing;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $formData = [
        'full_name'     => clean($_POST['full_name'] ?? ''),
        'phone'         => clean($_POST['phone'] ?? ''),
        'email'         => clean($_POST['email'] ?? ''),
        'position'      => clean($_POST['position'] ?? ''),
        'working_hours' => clean($_POST['working_hours'] ?? ''),
        'status'        => clean($_POST['status'] ?? 'active'),
    ];

    if ($formData['full_name'] === '') $errors[] = 'Employee name is required.';
    if ($formData['phone'] !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $formData['phone'])) $errors[] = 'Please enter a valid phone number.';
    if ($formData['email'] !== '' && !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';

    if (!$errors) {
        $staffModel->update($id, $formData);
        log_activity(Auth::id(), 'Updated staff member #' . $id);
        set_flash('success', 'Staff member updated successfully.');
        redirect(APP_URL . '/pages/staff/index.php');
    }
}

$pageTitle = 'Edit Staff';
$activeMenu = 'staff';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="mb-4">
  <a href="<?= e(APP_URL) ?>/pages/staff/index.php" class="text-muted small"><i class="fa-solid fa-arrow-left me-1"></i>Back to staff</a>
  <h1 class="h4 font-display mt-2 mb-0">Edit Staff Member</h1>
</div>
<div class="card">
  <div class="card-body">
    <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0 small"><?php foreach ($errors as $e0): ?><li><?= e($e0) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" class="needs-validation js-loading" novalidate>
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) $id ?>">
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Employee Name *</label><input type="text" name="full_name" class="form-control" required value="<?= e($formData['full_name']) ?>"></div>
        <div class="col-md-6"><label class="form-label">Position</label><input type="text" name="position" class="form-control" value="<?= e($formData['position']) ?>"></div>
        <div class="col-md-6"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" data-validate="phone" value="<?= e($formData['phone']) ?>"></div>
        <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" data-validate="email" value="<?= e($formData['email']) ?>"></div>
        <div class="col-md-8"><label class="form-label">Working Hours</label><input type="text" name="working_hours" class="form-control" value="<?= e($formData['working_hours']) ?>"></div>
        <div class="col-md-4"><label class="form-label">Status</label>
          <select name="status" class="form-select">
            <option value="active" <?= $formData['status'] === 'active' ? 'selected' : '' ?>>Active</option>
            <option value="inactive" <?= $formData['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
          </select>
        </div>
      </div>
      <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary text-white"><i class="fa-solid fa-check me-1"></i>Update Staff Member</button>
        <a href="<?= e(APP_URL) ?>/pages/staff/index.php" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
