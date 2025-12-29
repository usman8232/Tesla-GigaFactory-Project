<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';
requireLogin();

$stats = dashboardStats();

$title = 'Dashboard';
$active = 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo pageTitle('Dashboard'); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/tgf/assets/css/style.css">
</head>
<body>
  <div class="app-shell">
    <?php include __DIR__ . '/includes/partials/sidebar.php'; ?>

    <main class="main">
      <?php include __DIR__ . '/includes/partials/topbar.php'; ?>

      <?php $success = flashGet('success'); ?>
      <?php $error = flashGet('error'); ?>
      <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <div class="row g-3 mb-4">
        <div class="col-md-3">
          <div class="kpi">
            <div class="label">Active Employees</div>
            <div class="value"><?php echo (int)$stats['employees']; ?></div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="kpi">
            <div class="label">Active Orders</div>
            <div class="value"><?php echo (int)$stats['active_orders']; ?></div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="kpi">
            <div class="label">Low Stock Items</div>
            <div class="value"><?php echo (int)$stats['low_stock']; ?></div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="kpi">
            <div class="label">Pending Quality Checks</div>
            <div class="value"><?php echo (int)$stats['pending_quality']; ?></div>
          </div>
        </div>
      </div>

      <div class="row g-3">
        <div class="col-lg-6">
          <div class="table-card">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
              <div style="font-weight:800;">Recent Production Orders</div>
              <a class="btn btn-sm btn-tesla" href="/tgf/modules/production/orders/list.php">View</a>
            </div>
            <div class="table-responsive">
              <table class="table table-hover">
                <thead class="table-light">
                  <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th>Status</th>
                    <th>Due</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  try {
                    $stmt = $conn->query("SELECT po.order_number, p.name AS product_name, po.status, po.due_date FROM production_orders po JOIN products p ON p.id = po.product_id ORDER BY po.id DESC LIMIT 5");
                    $rows = $stmt->fetchAll();
                  } catch (Throwable $e) {
                    $rows = [];
                  }
                  ?>
                  <?php if (!$rows): ?>
                    <tr><td colspan="4" class="text-center text-muted p-4">No data yet. Run <code>/tgf/install.php</code> first.</td></tr>
                  <?php else: ?>
                    <?php foreach ($rows as $r): ?>
                      <tr>
                        <td><?php echo htmlspecialchars($r['order_number']); ?></td>
                        <td><?php echo htmlspecialchars($r['product_name']); ?></td>
                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($r['status']); ?></span></td>
                        <td><?php echo htmlspecialchars($r['due_date'] ?? ''); ?></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="table-card">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
              <div style="font-weight:800;">Low Stock Inventory</div>
              <a class="btn btn-sm btn-tesla" href="/tgf/modules/inventory/items/list.php">View</a>
            </div>
            <div class="table-responsive">
              <table class="table table-hover">
                <thead class="table-light">
                  <tr>
                    <th>Item</th>
                    <th>Stock</th>
                    <th>Min</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  try {
                    $stmt = $conn->query("SELECT name, current_stock, minimum_stock FROM inventory WHERE current_stock <= minimum_stock ORDER BY (minimum_stock-current_stock) DESC LIMIT 5");
                    $inv = $stmt->fetchAll();
                  } catch (Throwable $e) {
                    $inv = [];
                  }
                  ?>
                  <?php if (!$inv): ?>
                    <tr><td colspan="3" class="text-center text-muted p-4">No low-stock items found.</td></tr>
                  <?php else: ?>
                    <?php foreach ($inv as $i): ?>
                      <tr>
                        <td><?php echo htmlspecialchars($i['name']); ?></td>
                        <td><?php echo (int)$i['current_stock']; ?></td>
                        <td><?php echo (int)$i['minimum_stock']; ?></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
