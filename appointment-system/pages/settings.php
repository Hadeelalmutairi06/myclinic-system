<?php
require_once __DIR__ . '/../config/config.php';
Auth::requireAdmin();

$db = Database::getConnection();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $clinicName = clean($_POST['clinic_name'] ?? '');
    $timezone = clean($_POST['timezone'] ?? 'UTC');
    $businessHours = clean($_POST['business_hours'] ?? '');
    $currencySymbol = clean($_POST['currency_symbol'] ?? '$');

    if ($clinicName === '') $errors[] = 'Clinic name is required.';
    if (!in_array($timezone, timezone_identifiers_list(), true)) $errors[] = 'Please choose a valid time zone.';

    $logoPath = get_setting('logo');
    if (!empty($_FILES['logo']['name'])) {
        $allowed = ['image/png', 'image/jpeg', 'image/webp', 'image/svg+xml'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['logo']['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, $allowed, true)) {
            $errors[] = 'Logo must be a PNG, JPG, WEBP, or SVG image.';
        } elseif ($_FILES['logo']['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Logo must be smaller than 2MB.';
        } else {
            $ext = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
            $safeName = 'logo_' . bin2hex(random_bytes(6)) . '.' . preg_replace('/[^a-zA-Z0-9]/', '', $ext);
            $destDir = __DIR__ . '/../uploads/';
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $destDir . $safeName)) {
                $logoPath = 'uploads/' . $safeName;
            } else {
                $errors[] = 'Failed to upload the logo. Please check folder permissions.';
            }
        }
    }

    if (!$errors) {
        $upsert = $db->prepare(
            'INSERT INTO settings (setting_key, setting_value) VALUES (:k, :v)
             ON DUPLICATE KEY UPDATE setting_value = :v2'
        );
        foreach ([
            'clinic_name'     => $clinicName,
            'logo'            => $logoPath,
            'timezone'        => $timezone,
            'business_hours'  => $businessHours,
            'currency_symbol' => $currencySymbol,
        ] as $k => $v) {
            $upsert->execute(['k' => $k, 'v' => $v, 'v2' => $v]);
        }
        log_activity(Auth::id(), 'Updated system settings');
        set_flash('success', 'Settings saved successfully.');
        redirect(APP_URL . '/pages/settings.php');
    }
}

$pageTitle = 'Settings';
$activeMenu = 'settings';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="mb-4">
  <h1 class="h4 font-display mb-1">Settings</h1>
  <p class="text-muted mb-0 small">Configure your clinic's identity and preferences.</p>
</div>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-body">
        <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0 small"><?php foreach ($errors as $e0): ?><li><?= e($e0) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data" class="needs-validation js-loading" novalidate>
          <?= csrf_field() ?>
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label">Clinic / Business Name *</label>
              <input type="text" name="clinic_name" class="form-control" required value="<?= e(get_setting('clinic_name')) ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Currency Symbol</label>
              <input type="text" name="currency_symbol" class="form-control" value="<?= e(get_setting('currency_symbol', '$')) ?>">
            </div>
            <div class="col-md-6">
              <label class="form-label">Time Zone</label>
              <select name="timezone" class="form-select">
                <?php foreach (['UTC','America/New_York','America/Chicago','America/Los_Angeles','Europe/London','Europe/Paris','Asia/Dubai','Asia/Kolkata','Asia/Singapore','Australia/Sydney'] as $tz): ?>
                  <option value="<?= e($tz) ?>" <?= get_setting('timezone') === $tz ? 'selected' : '' ?>><?= e($tz) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Business Hours</label>
              <input type="text" name="business_hours" class="form-control" placeholder="e.g. Mon-Sat 09:00 - 18:00" value="<?= e(get_setting('business_hours')) ?>">
            </div>
            <div class="col-12">
              <label class="form-label">Logo</label>
              <input type="file" name="logo" class="form-control" accept="image/*">
              
              <!-- فحص ذكي للوجو قبل عرضه لتجنب الأيقونة المكسورة وحفظ المظهر الاحترافي للمشتري -->
              <div class="mt-2">
                <?php 
                $savedLogo = get_setting('logo');
                if (!empty($savedLogo) && file_exists(__DIR__ . '/../' . $savedLogo)): 
                ?>
                  <img src="<?= e(APP_URL . '/' . $savedLogo) ?>" style="max-height:60px; border-radius: 8px; border: 1px solid #e2e8f0; padding: 4px;" alt="Current logo">
                <?php else: ?>
                  <div style="font-size: 13px; color: #64748b; background: #f1f5f9; padding: 8px 14px; border-radius: 8px; display: inline-flex; align-items: center; gap: 6px; border: 1px dashed #cbd5e1;">
                     <i class="fa-solid fa-image text-muted"></i> No logo uploaded yet
                  </div>
                <?php endif; ?>
              </div>

            </div>
          </div>
          <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary text-white"><i class="fa-solid fa-check me-1"></i>Save Settings</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card">
      <div class="card-header">System Info</div>
      <div class="card-body small">
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">PHP Version</span><span class="fw-semibold"><?= e(PHP_VERSION) ?></span></div>
        <div class="d-flex justify-content-between mb-2"><span class="text-muted">App URL</span><span class="fw-semibold text-truncate ms-2"><?= e(APP_URL) ?></span></div>
        <div class="d-flex justify-content-between"><span class="text-muted">Logged in as</span><span class="fw-semibold"><?= e(Auth::user()['username'] ?? 'Admin') ?></span></div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>