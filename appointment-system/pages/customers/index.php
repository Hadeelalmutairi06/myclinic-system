<?php
require_once __DIR__ . '/../../config/config.php';
Auth::requireLogin();

$customerModel = new Customer();
$search = clean($_GET['search'] ?? '');
$customers = $customerModel->all($search);

$pageTitle = 'Customers';
$activeMenu = 'customers';
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-4">
  <div>
    <h1 class="h4 font-display mb-1">Customers</h1>
    <p class="text-muted mb-0 small"><?= count($customers) ?> customer<?= count($customers) === 1 ? '' : 's' ?></p>
  </div>
  <a href="<?= e(APP_URL) ?>/pages/customers/add.php" class="btn btn-primary text-white"><i class="fa-solid fa-plus me-1"></i>Add Customer</a>
</div>

<div class="card mb-3">
  <div class="card-body">
    <form method="get" class="row g-2">
      <div class="col-md-6">
        <input type="text" name="search" class="form-control" placeholder="Search by name, phone or email…" value="<?= e($search) ?>">
      </div>
      <div class="col-md-2"><button class="btn btn-primary text-white w-100" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button></div>
    </form>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-modern mb-0">
      <thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>Address</th><th class="text-end">Actions</th></tr></thead>
      <tbody>
        <?php if (!$customers): ?><tr><td colspan="5" class="text-center text-muted py-5">No customers found.</td></tr><?php endif; ?>
        <?php foreach ($customers as $c): ?>
        <tr>
          <td class="fw-semibold"><?= e($c['full_name']) ?></td>
          <td><?= e($c['phone']) ?></td>
          <td><?= e($c['email'] ?: '—') ?></td>
          <td><?= e($c['address'] ?: '—') ?></td>
          <td class="text-end">
            <a href="<?= e(APP_URL) ?>/pages/customers/edit.php?id=<?= (int) $c['id'] ?>" class="icon-btn" title="Edit"><i class="fa-solid fa-pen"></i></a>
            <a href="<?= e(APP_URL) ?>/pages/customers/delete.php?id=<?= (int) $c['id'] ?>&csrf_token=<?= e(csrf_token()) ?>"
               class="icon-btn text-danger" title="Delete" data-confirm="Delete customer '<?= e($c['full_name']) ?>'?"><i class="fa-solid fa-trash"></i></a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
