<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireLogin();

$customerModel = new Customer();
$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$existing = $customerModel->find($id);
if (!$existing) {
    set_flash('danger', 'Customer not found.');
    redirect(APP_URL . '/pages/customers/index.php');
}

$errors = [];
$formData = $existing;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $formData = [
        'full_name' => clean($_POST['full_name'] ?? ''),
        'phone'     => clean($_POST['phone'] ?? ''),
        'email'     => clean($_POST['email'] ?? ''),
        'address'   => clean($_POST['address'] ?? ''),
        'notes'     => clean($_POST['notes'] ?? ''),
    ];

    if ($formData['full_name'] === '') $errors[] = 'Customer name is required.';
    if ($formData['phone'] === '' || !preg_match('/^[0-9+\-\s()]{7,20}$/', $formData['phone'])) $errors[] = 'A valid phone number is required.';
    if ($formData['email'] !== '' && !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';

    if (!$errors) {
        $customerModel->update($id, $formData);
        log_activity(Auth::id(), 'Updated customer #' . $id);
        set_flash('success', 'Customer updated successfully.');
        redirect(APP_URL . '/pages/customers/index.php');
    }
}

$pageTitle = 'Edit Customer';
$activeMenu = 'customers';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="mb-4">
  <a href="<?= e(APP_URL) ?>/pages/customers/index.php" class="text-muted small"><i class="fa-solid fa-arrow-left me-1"></i>Back to customers</a>
  <h1 class="h4 font-display mt-2 mb-0">Edit Customer</h1>
</div>
<div class="card">
  <div class="card-body">
    <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0 small"><?php foreach ($errors as $e0): ?><li><?= e($e0) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" class="needs-validation js-loading" novalidate>
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int) $id ?>">
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Name *</label><input type="text" name="full_name" class="form-control" required value="<?= e($formData['full_name']) ?>"></div>
        <div class="col-md-6"><label class="form-label">Phone *</label><input type="text" name="phone" class="form-control" required data-validate="phone" value="<?= e($formData['phone']) ?>"></div>
        <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control" data-validate="email" value="<?= e($formData['email']) ?>"></div>
        <div class="col-md-6"><label class="form-label">Address</label><input type="text" name="address" class="form-control" value="<?= e($formData['address']) ?>"></div>
        <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="3"><?= e($formData['notes']) ?></textarea></div>
      </div>
      <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary text-white"><i class="fa-solid fa-check me-1"></i>Update Customer</button>
        <a href="<?= e(APP_URL) ?>/pages/customers/index.php" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
