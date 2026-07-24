<?php
/** Sidebar navigation. Relies on $activeMenu set by the calling page. */
$navItems = [
    ['key' => 'dashboard',    'label' => 'Dashboard',    'icon' => 'fa-gauge-high',   'href' => '/pages/dashboard.php'],
    ['key' => 'appointments', 'label' => 'Appointments', 'icon' => 'fa-calendar-check','href' => '/pages/appointments/index.php'],
    ['key' => 'calendar',     'label' => 'Calendar',     'icon' => 'fa-calendar-days','href' => '/pages/calendar.php'],
    ['key' => 'customers',    'label' => 'Customers',    'icon' => 'fa-users',        'href' => '/pages/customers/index.php'],
    ['key' => 'services',     'label' => 'Services',     'icon' => 'fa-briefcase-medical', 'href' => '/pages/services/index.php'],
    ['key' => 'staff',        'label' => 'Staff',        'icon' => 'fa-user-tie',     'href' => '/pages/staff/index.php'],
    ['key' => 'reports',      'label' => 'Reports',      'icon' => 'fa-chart-line',   'href' => '/pages/reports.php'],
];
?>
<aside class="sidebar">
  <div class="sidebar-brand">
    <div class="brand-mark">B</div>
    <div class="brand-text"><?= e($clinicName) ?><small>Booking Suite</small></div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-label">Main</div>
    <?php foreach ($navItems as $item): ?>
      <a class="nav-link <?= $activeMenu === $item['key'] ? 'active' : '' ?>" href="<?= e(APP_URL . $item['href']) ?>">
        <i class="fa-solid <?= e($item['icon']) ?>"></i> <?= e($item['label']) ?>
      </a>
    <?php endforeach; ?>

    <?php if (Auth::isAdmin()): ?>
    <div class="nav-section-label">Administration</div>
    <a class="nav-link <?= $activeMenu === 'settings' ? 'active' : '' ?>" href="<?= e(APP_URL) ?>/pages/settings.php">
      <i class="fa-solid fa-gear"></i> Settings
    </a>
    <?php endif; ?>
  </nav>

  <div class="sidebar-footer">
    <div class="user-chip">
      <span class="avatar-circle"><?= e(strtoupper(substr($currentUser['full_name'] ?? 'U', 0, 1))) ?></span>
      <div class="flex-grow-1" style="min-width:0;">
        <div class="small fw-semibold text-white text-truncate"><?= e($currentUser['full_name'] ?? '') ?></div>
        <div class="small text-truncate" style="color:rgba(234,240,255,.55)"><?= e(ucfirst($currentUser['role'] ?? '')) ?></div>
      </div>
      <a href="<?= e(APP_URL) ?>/logout.php" class="text-white-50" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></a>
    </div>
  </div>
</aside>
