<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$title = 'Modules Hub';
$active = 'modules';

$role = currentUserRole();
$canViewAdminManager = $role !== null && in_array($role, ['admin', 'manager'], true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo pageTitle('Modules Hub'); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/tgf/assets/css/style.css">
</head>
<body>
  <div class="app-shell">
    <?php include __DIR__ . '/../includes/partials/sidebar.php'; ?>
    <main class="main">
      <?php include __DIR__ . '/../includes/partials/topbar.php'; ?>

      <div class="row g-3">
        <div class="col-md-6 col-lg-4">
          <div class="card card-soft h-100">
            <div class="card-body p-4">
              <div class="icon-pill">P</div>
              <h5 class="mt-3">Production</h5>
              <p class="text-muted mb-3">Create and track production orders.</p>
              <div class="d-flex gap-2">
                <a class="btn btn-sm btn-tesla" href="/tgf/modules/production/orders/list.php">Open</a>
                <a class="btn btn-sm btn-outline-dark" href="/tgf/modules/production/orders/add.php">Add Order</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4">
          <div class="card card-soft h-100">
            <div class="card-body p-4">
              <div class="icon-pill">I</div>
              <h5 class="mt-3">Inventory</h5>
              <p class="text-muted mb-3">Manage stock levels and suppliers.</p>
              <div class="d-flex gap-2">
                <a class="btn btn-sm btn-tesla" href="/tgf/modules/inventory/items/list.php">Open</a>
                <a class="btn btn-sm btn-outline-dark" href="/tgf/modules/inventory/items/add.php">Add Item</a>
              </div>
            </div>
          </div>
        </div>

        <?php if ($canViewAdminManager): ?>
          <div class="col-md-6 col-lg-4">
            <div class="card card-soft h-100">
              <div class="card-body p-4">
                <div class="icon-pill">H</div>
                <h5 class="mt-3">HR</h5>
                <p class="text-muted mb-3">Employee directory and management.</p>
                <div class="d-flex gap-2">
                  <a class="btn btn-sm btn-tesla" href="/tgf/modules/hr/employees/list.php">Open</a>
                  <a class="btn btn-sm btn-outline-dark" href="/tgf/modules/hr/employees/add.php">Add Employee</a>
                </div>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <div class="col-md-6 col-lg-6">
          <div class="card card-soft h-100">
            <div class="card-body p-4">
              <div class="icon-pill">Q</div>
              <h5 class="mt-3">Quality</h5>
              <p class="text-muted mb-3">Record inspections and defects for orders.</p>
              <div class="d-flex gap-2">
                <a class="btn btn-sm btn-tesla" href="/tgf/modules/quality/checks/list.php">Open</a>
                <a class="btn btn-sm btn-outline-dark" href="/tgf/modules/quality/checks/add.php">Add Check</a>
              </div>
            </div>
          </div>
        </div>

        <?php if ($canViewAdminManager): ?>
          <div class="col-md-6 col-lg-6">
            <div class="card card-soft h-100">
              <div class="card-body p-4">
                <div class="icon-pill">R</div>
                <h5 class="mt-3">Reports</h5>
                <p class="text-muted mb-3">KPIs, charts, and CSV exports.</p>
                <div class="d-flex gap-2">
                  <a class="btn btn-sm btn-tesla" href="/tgf/modules/reports/index.php">Open</a>
                  <a class="btn btn-sm btn-outline-dark" href="/tgf/modules/reports/export.php?type=orders">Export Orders</a>
                </div>
              </div>
            </div>
          </div>
        <?php endif; ?>

      </div>

      <div class="mt-4 text-muted" style="font-size:.9rem;">
        UI prototypes (static HTML) are available at <code>/tgf/ui/</code>.
      </div>
    </main>
  </div>
</body>
</html>
