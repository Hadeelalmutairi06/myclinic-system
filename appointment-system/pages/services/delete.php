<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireLogin();
verify_csrf();

$id = (int) ($_GET['id'] ?? 0);
$serviceModel = new Service();

if ($serviceModel->inUse($id)) {
    set_flash('danger', 'This service cannot be deleted because it has existing appointments. Mark it inactive instead.');
} elseif ($serviceModel->find($id)) {
    $serviceModel->delete($id);
    log_activity(Auth::id(), 'Deleted service #' . $id);
    set_flash('success', 'Service deleted.');
} else {
    set_flash('danger', 'Service not found.');
}

redirect(APP_URL . '/pages/services/index.php');
