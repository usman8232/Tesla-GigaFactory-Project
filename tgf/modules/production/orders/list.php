<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../includes/functions.php';
requireAnyRole(['admin', 'manager', 'operator']);

$title = 'Production Orders';
$active = 'production';

try {
    $stmt = $conn->query("SELECT po.id, po.order_number, p.name AS product_name, po.quantity_ordered, po.status, po.priority, po.due_date
                          FROM production_orders po
                          JOIN products p ON p.id = po.product_id
                          ORDER BY po.id DESC");
    $orders = $stmt->fetchAll();
} catch (Throwable $e) {
    $orders = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo pageTitle('Production Orders'); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/tgf/assets/css/style.css">
</head>
<body>
  <div class="app-shell">
    <?php include __DIR__ . '/../../../includes/partials/sidebar.php'; ?>
    <main class="main">
      <?php include __DIR__ . '/../../../includes/partials/topbar.php'; ?>

      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="text-muted">Manage and track production orders.</div>
        <a class="btn btn-tesla" href="add.php">Add Order</a>
      </div>

      <div class="table-card">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Order #</th>
                <th>Product</th>
                <th>Qty</th>
                <th>Priority</th>
                <th>Status</th>
                <th>Due</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!$orders): ?>
                <tr>
                  <td colspan="6" class="text-center text-muted p-4">
                    No orders found. If this is a fresh setup, run <code>/tgf/install.php</code>.
                  </td>
                </tr>
              <?php else: ?>
                <?php foreach ($orders as $o): ?>
                  <tr>
                    <td class="fw-semibold"><?php echo htmlspecialchars($o['order_number']); ?></td>
                    <td><?php echo htmlspecialchars($o['product_name']); ?></td>
                    <td><?php echo (int)$o['quantity_ordered']; ?></td>
                    <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($o['priority']); ?></span></td>
                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($o['status']); ?></span></td>
                    <td><?php echo htmlspecialchars($o['due_date'] ?? ''); ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
