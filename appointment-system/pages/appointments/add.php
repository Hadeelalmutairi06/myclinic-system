<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireLogin();

$apptModel = new Appointment();
$services = (new Service())->all(true);
$staffList = (new Staff())->all(true);

$errors = [];
$formData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $formData = [
        'customer_name'    => clean($_POST['customer_name'] ?? ''),
        'phone'            => clean($_POST['phone'] ?? ''),
        'email'            => clean($_POST['email'] ?? ''),
        'service_id'       => (int) ($_POST['service_id'] ?? 0),
        'staff_id'         => (int) ($_POST['staff_id'] ?? 0),
        'appointment_date' => clean($_POST['appointment_date'] ?? ''),
        'appointment_time' => clean($_POST['appointment_time'] ?? ''),
        'status'           => clean($_POST['status'] ?? 'Pending'),
        'notes'            => clean($_POST['notes'] ?? ''),
    ];

    // ---- Server-side validation (mirrors client-side rules) ----
    if ($formData['customer_name'] === '') $errors[] = 'Customer name is required.';
    if ($formData['phone'] === '' || !preg_match('/^[0-9+\-\s()]{7,20}$/', $formData['phone'])) $errors[] = 'A valid phone number is required.';
    if ($formData['email'] !== '' && !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
    if ($formData['service_id'] <= 0) $errors[] = 'Please select a service.';
    if ($formData['staff_id'] <= 0) $errors[] = 'Please select a staff member.';
    if ($formData['appointment_date'] === '' || !DateTime::createFromFormat('Y-m-d', $formData['appointment_date'])) $errors[] = 'A valid appointment date is required.';
    if ($formData['appointment_time'] === '') $errors[] = 'Appointment time is required.';
    if (!in_array($formData['status'], ['Pending','Confirmed','Completed','Cancelled'], true)) $errors[] = 'Invalid status.';

    if (!$errors) {
        $apptModel->create(array_merge($formData, ['created_by' => Auth::id()]));
        log_activity(Auth::id(), 'Created appointment for ' . $formData['customer_name']);
        set_flash('success', 'Appointment created successfully.');
        redirect(APP_URL . '/pages/appointments/index.php');
    }
}

$pageTitle = 'New Appointment';
$activeMenu = 'appointments';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="mb-4">
  <a href="<?= e(APP_URL) ?>/pages/appointments/index.php" class="text-muted small"><i class="fa-solid fa-arrow-left me-1"></i>Back to appointments</a>
  <h1 class="h4 font-display mt-2 mb-0">New Appointment</h1>
</div>

<div class="card">
  <div class="card-body">
    <form method="post" class="needs-validation js-loading" novalidate>
      <?= csrf_field() ?>
      <?php require __DIR__ . '/_form.php'; ?>
      <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-primary text-white"><i class="fa-solid fa-check me-1"></i>Save Appointment</button>
        <a href="<?= e(APP_URL) ?>/pages/appointments/index.php" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
