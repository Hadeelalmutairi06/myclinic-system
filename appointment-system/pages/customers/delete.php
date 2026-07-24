<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireLogin();
verify_csrf();

$id = (int) ($_GET['id'] ?? 0);
$customerModel = new Customer();

if ($customerModel->find($id)) {
    $customerModel->delete($id);
    log_activity(Auth::id(), 'Deleted customer #' . $id);
    set_flash('success', 'Customer deleted. Their past appointments are preserved for records.');
} else {
    set_flash('danger', 'Customer not found.');
}

redirect(APP_URL . '/pages/customers/index.php');
