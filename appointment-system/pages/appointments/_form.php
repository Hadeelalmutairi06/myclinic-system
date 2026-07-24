<?php
/**
 * Shared form fields for appointment add/edit.
 * Expects: $formData (array), $services (array), $staffList (array), $errors (array)
 */
$formData = $formData ?? [];
$val = fn($key, $default = '') => e($formData[$key] ?? $default);
?>
<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul class="mb-0 small">
      <?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Customer Name *</label>
    <input type="text" name="customer_name" class="form-control" required data-validate="text" value="<?= $val('customer_name') ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">Phone Number *</label>
    <input type="text" name="phone" class="form-control" required data-validate="phone" value="<?= $val('phone') ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" data-validate="email" value="<?= $val('email') ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">Service *</label>
    <select name="service_id" class="form-select" required>
      <option value="">Select a service…</option>
      <?php foreach ($services as $s): ?>
        <option value="<?= (int) $s['id'] ?>" <?= (string) ($formData['service_id'] ?? '') === (string) $s['id'] ? 'selected' : '' ?>>
          <?= e($s['name']) ?> — <?= e(format_money($s['price'])) ?> (<?= (int) $s['duration_minutes'] ?> min)
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-6">
    <label class="form-label">Staff Member *</label>
    <select name="staff_id" class="form-select" required>
      <option value="">Select staff…</option>
      <?php foreach ($staffList as $st): ?>
        <option value="<?= (int) $st['id'] ?>" <?= (string) ($formData['staff_id'] ?? '') === (string) $st['id'] ? 'selected' : '' ?>>
          <?= e($st['full_name']) ?><?= $st['position'] ? ' — ' . e($st['position']) : '' ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-3">
    <label class="form-label">Appointment Date *</label>
    <input type="date" name="appointment_date" class="form-control" required data-validate="future-date" value="<?= $val('appointment_date') ?>">
  </div>
  <div class="col-md-3">
    <label class="form-label">Appointment Time *</label>
    <input type="time" name="appointment_time" class="form-control" required value="<?= $val('appointment_time') ?>">
  </div>
  <div class="col-md-6">
    <label class="form-label">Status</label>
    <select name="status" class="form-select">
      <?php foreach (['Pending','Confirmed','Completed','Cancelled'] as $s): ?>
        <option value="<?= e($s) ?>" <?= ($formData['status'] ?? 'Pending') === $s ? 'selected' : '' ?>><?= e($s) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-12">
    <label class="form-label">Notes</label>
    <textarea name="notes" class="form-control" rows="3" placeholder="Optional notes about this appointment…"><?= $val('notes') ?></textarea>
  </div>
</div>
