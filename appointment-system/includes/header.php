<?php
/**
 * Header include.
 * Expects (optionally) $pageTitle and $activeMenu to be set by the including page.
 */
$pageTitle  = $pageTitle ?? 'Dashboard';
$activeMenu = $activeMenu ?? '';
$currentUser = Auth::user();
$clinicName = get_setting('clinic_name', APP_NAME);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title><?= e($pageTitle) ?> · <?= e($clinicName) ?></title>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<!-- Custom design system -->
<link rel="stylesheet" href="<?= e(APP_URL) ?>/assets/css/style.css">
</head>
<body>
<div class="app-shell">

  <div class="sidebar-backdrop"></div>
  <?php include __DIR__ . '/sidebar.php'; ?>

  <div class="main-wrap">
    <header class="topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="icon-btn sidebar-toggle-btn d-lg-none" type="button" aria-label="Toggle menu">
          <i class="fa-solid fa-bars"></i>
        </button>
        <form class="search-box d-none d-md-block" action="<?= e(APP_URL) ?>/pages/appointments/index.php" method="get">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" name="search" placeholder="Search appointments…" value="<?= e($_GET['search'] ?? '') ?>">
        </form>
      </div>
      <div class="d-flex align-items-center gap-2">
        <button class="icon-btn theme-toggle-btn" type="button" title="Toggle dark mode">
          <i class="theme-toggle-icon fa-solid fa-moon"></i>
        </button>
        <div class="dropdown">
          <button class="icon-btn" type="button" data-bs-toggle="dropdown" title="Notifications">
            <i class="fa-solid fa-bell"></i>
            <span class="notif-dot"></span>
          </button>
          <ul class="dropdown-menu dropdown-menu-end p-2" style="width:280px;">
            <li class="px-2 py-1 text-muted small fw-semibold">NOTIFICATIONS</li>
            <li><a class="dropdown-item rounded small py-2" href="#"><i class="fa-solid fa-calendar-check text-primary me-2"></i>You have appointments today</a></li>
            <li><a class="dropdown-item rounded small py-2" href="#"><i class="fa-solid fa-clock text-warning me-2"></i>Some appointments are still pending</a></li>
          </ul>
        </div>
        <div class="dropdown">
          <button class="d-flex align-items-center gap-2 btn p-0 border-0 bg-transparent" data-bs-toggle="dropdown">
            <span class="avatar-circle"><?= e(strtoupper(substr($currentUser['full_name'] ?? 'U', 0, 1))) ?></span>
            <span class="d-none d-md-inline small fw-semibold"><?= e($currentUser['full_name'] ?? '') ?></span>
            <i class="fa-solid fa-chevron-down small text-muted d-none d-md-inline"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><span class="dropdown-item-text small text-muted">Role: <?= e(ucfirst($currentUser['role'] ?? '')) ?></span></li>
            <li><hr class="dropdown-divider"></li>
            <?php if (Auth::isAdmin()): ?>
            <li><a class="dropdown-item" href="<?= e(APP_URL) ?>/pages/settings.php"><i class="fa-solid fa-gear me-2"></i>Settings</a></li>
            <?php endif; ?>
            <li><a class="dropdown-item text-danger" href="<?= e(APP_URL) ?>/logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a></li>
          </ul>
        </div>
      </div>
    </header>

    <main class="page-body">
      <?php $flashes = get_flashes(); ?>
      <div id="flashHolder" class="d-none">
        <?php foreach ($flashes as $f): ?>
          <div class="flash-item" data-type="<?= e($f['type']) ?>" data-message="<?= e($f['message']) ?>"></div>
        <?php endforeach; ?>
      </div>
