<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../includes/functions.php';
requireAnyRole(['admin', 'manager', 'operator']);

$title = 'Inventory Items';
$active = 'inventory';

try {
    $stmt = $conn->query("SELECT id, item_code, name, category, current_stock, minimum_stock, unit, supplier FROM inventory ORDER BY id DESC");
    $items = $stmt->fetchAll();
} catch (Throwable $e) {
    $items = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo pageTitle('Inventory'); ?></title>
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
        <div class="text-muted">Track materials, parts, and stock levels.</div>
        <a class="btn btn-tesla" href="add.php">Add Item</a>
      </div>

      <div class="table-card">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Category</th>
                <th class="text-end">Stock</th>
                <th class="text-end">Min</th>
                <th>Supplier</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!$items): ?>
                <tr><td colspan="7" class="text-center text-muted p-4">No items found. Run <code>/tgf/install.php</code> if needed.</td></tr>
              <?php else: ?>
                <?php foreach ($items as $it): ?>
                  <?php $low = ((int)$it['current_stock'] <= (int)$it['minimum_stock']); ?>
                  <tr>
                    <td class="fw-semibold"><?php echo htmlspecialchars($it['item_code']); ?></td>
                    <td><?php echo htmlspecialchars($it['name']); ?></td>
                    <td><?php echo htmlspecialchars($it['category'] ?? ''); ?></td>
                    <td class="text-end"><?php echo (int)$it['current_stock']; ?> <?php echo htmlspecialchars($it['unit']); ?></td>
                    <td class="text-end"><?php echo (int)$it['minimum_stock']; ?></td>
                    <td><?php echo htmlspecialchars($it['supplier'] ?? ''); ?></td>
                    <td>
                      <?php if ($low): ?>
                        <span class="badge text-bg-danger">Low</span>
                      <?php else: ?>
                        <span class="badge text-bg-success">OK</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>
</body>
</html>
