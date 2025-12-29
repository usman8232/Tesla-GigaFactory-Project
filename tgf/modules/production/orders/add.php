<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../includes/functions.php';
requireAnyRole(['admin', 'manager', 'operator']);

$title = 'Add Production Order';
$active = 'production';

try {
    $products = $conn->query("SELECT id, name FROM products ORDER BY name ASC")->fetchAll();
    $lines = $conn->query("SELECT id, name FROM production_lines ORDER BY name ASC")->fetchAll();
} catch (Throwable $e) {
    $products = [];
    $lines = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = (int)($_POST['product_id'] ?? 0);
    $qty = (int)($_POST['quantity_ordered'] ?? 0);
    $priority = cleanInput((string)($_POST['priority'] ?? 'medium'));
    $due = cleanInput((string)($_POST['due_date'] ?? ''));
    $lineId = (int)($_POST['production_line_id'] ?? 0);

    if ($productId <= 0 || $qty <= 0) {
        $error = 'Please select a product and enter a valid quantity.';
    } else {
        $orderNumber = 'ORD-' . date('Y') . '-' . str_pad((string)random_int(1, 9999), 4, '0', STR_PAD_LEFT);
        try {
            $stmt = $conn->prepare("INSERT INTO production_orders (order_number, product_id, quantity_ordered, priority, status, production_line_id, due_date, created_by)
                                    VALUES (?, ?, ?, ?, 'pending', ?, ?, ?)");
            $stmt->execute([
                $orderNumber,
                $productId,
                $qty,
                $priority,
                $lineId > 0 ? $lineId : null,
                $due !== '' ? $due : null,
                currentUserId(),
            ]);
            flashSet('success', 'Production order created.');
            header('Location: list.php');
            exit();
        } catch (Throwable $e) {
            $error = 'Failed to create order. Make sure database is installed.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo pageTitle('Add Production Order'); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/tgf/assets/css/style.css">
</head>
<body>
  <div class="app-shell">
    <?php include __DIR__ . '/../../../includes/partials/sidebar.php'; ?>
    <main class="main">
      <?php include __DIR__ . '/../../../includes/partials/topbar.php'; ?>

      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <div class="card card-soft">
        <div class="card-body p-4">
          <form method="post" class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Product</label>
              <select class="form-select" name="product_id" required>
                <option value="">Select product</option>
                <?php foreach ($products as $p): ?>
                  <option value="<?php echo (int)$p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Quantity</label>
              <input class="form-control" type="number" min="1" name="quantity_ordered" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Priority</label>
              <select class="form-select" name="priority">
                <option value="low">low</option>
                <option value="medium" selected>medium</option>
                <option value="high">high</option>
                <option value="urgent">urgent</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Production Line</label>
              <select class="form-select" name="production_line_id">
                <option value="">(optional)</option>
                <?php foreach ($lines as $l): ?>
                  <option value="<?php echo (int)$l['id']; ?>"><?php echo htmlspecialchars($l['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Due Date</label>
              <input class="form-control" type="date" name="due_date">
            </div>
            <div class="col-12 d-flex gap-2 justify-content-end">
              <a class="btn btn-outline-dark" href="list.php">Cancel</a>
              <button class="btn btn-tesla" type="submit">Create Order</button>
            </div>
          </form>
        </div>
      </div>

    </main>
  </div>
</body>
</html>
