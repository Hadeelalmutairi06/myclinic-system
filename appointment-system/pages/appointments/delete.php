<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireLogin();
verify_csrf();

$id = (int) ($_GET['id'] ?? 0);
$apptModel = new Appointment();
$appt = $apptModel->find($id);

if ($appt) {
    $apptModel->delete($id);
    log_activity(Auth::id(), 'Deleted appointment for ' . $appt['customer_name']);
    set_flash('success', 'Appointment deleted.');
} else {
    set_flash('danger', 'Appointment not found.');
}

redirect(APP_URL . '/pages/appointments/index.php');
