<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireLogin();
verify_csrf();

$id = (int) ($_GET['id'] ?? 0);
$staffModel = new Staff();

if ($staffModel->inUse($id)) {
    set_flash('danger', 'This staff member cannot be deleted because they have existing appointments. Mark them inactive instead.');
} elseif ($staffModel->find($id)) {
    $staffModel->delete($id);
    log_activity(Auth::id(), 'Deleted staff member #' . $id);
    set_flash('success', 'Staff member deleted.');
} else {
    set_flash('danger', 'Staff member not found.');
}

redirect(APP_URL . '/pages/staff/index.php');
