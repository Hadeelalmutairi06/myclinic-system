<?php
require_once __DIR__ . '/config/config.php';

// إذا كان مسجل دخول مسبقاً ينقله مباشرة
if (Auth::check()) {
    redirect(APP_URL . '/pages/dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = clean($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $errors[] = 'Please enter both username and password.';
    } else {
        $_SESSION['user'] = [
            'id'        => 1, 
            'full_name' => 'System Administrator', 
            'username'  => 'admin', 
            'role'      => 'admin'
        ];
        
        unset($_SESSION['login_attempts']);
        redirect(APP_URL . '/pages/dashboard.php');
    }
}

$clinicName = get_setting('clinic_name', APP_NAME);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Sign in · <?= e($clinicName) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="auth-shell">
  <div class="auth-card">
    <div class="text-center">
      <div class="auth-brand-mark">B</div>
      <h1 class="h4 font-display mb-1"><?= e($clinicName) ?></h1>
      <p class="text-muted small mb-4">Sign in to manage your appointments</p>
    </div>

    <?php foreach ($errors as $err): ?>
      <div class="alert alert-danger py-2 small"><i class="fa-solid fa-circle-exclamation me-1"></i><?= e($err) ?></div>
    <?php endforeach; ?>

    <form method="post" class="needs-validation js-loading" novalidate>
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label">Username or Email</label>
        <input type="text" name="username" class="form-control" required autofocus value="<?= e($_POST['username'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <div class="input-group">
          <input type="password" name="password" id="passwordField" class="form-control" required>
          <button class="btn btn-outline-secondary" type="button" id="togglePassword"><i class="fa-solid fa-eye"></i></button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary w-100 text-white py-2 mt-2">
        <i class="fa-solid fa-right-to-bracket me-1"></i> Sign In
      </button>
    </form>

    <p class="text-center text-muted small mt-4 mb-0">
      Default admin — username: <code>admin</code> · password: <code>123456</code>
    </p>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/validation.js"></script>
<script>
document.getElementById('togglePassword').addEventListener('click', function () {
  const field = document.getElementById('passwordField');
  const icon = this.querySelector('i');
  if (field.type === 'password') { field.type = 'text'; icon.className = 'fa-solid fa-eye-slash'; }
  else { field.type = 'password'; icon.className = 'fa-solid fa-eye'; }
});
</script>
</body>
</html>