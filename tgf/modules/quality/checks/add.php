<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../includes/functions.php';
requireAnyRole(['admin', 'manager', 'operator']);

$title = 'Add Quality Check';
$active = 'quality';

try {
    $orders = $conn->query("SELECT id, order_number FROM production_orders ORDER BY id DESC")->fetchAll();
} catch (Throwable $e) {
    $orders = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderId = (int)($_POST['production_order_id'] ?? 0);
    $status = cleanInput((string)($_POST['status'] ?? 'pending'));
    $defects = (int)($_POST['defects_found'] ?? 0);
    $notes = cleanInput((string)($_POST['notes'] ?? ''));

    if ($orderId <= 0) {
        $error = 'Please select a production order.';
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO quality_checks (production_order_id, status, defects_found, notes) VALUES (?, ?, ?, ?)");
            $stmt->execute([$orderId, $status, $defects, $notes !== '' ? $notes : null]);
            flashSet('success', 'Quality check recorded.');
            header('Location: list.php');
            exit();
        } catch (Throwable $e) {
            $error = 'Failed to record check. Ensure database is installed.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo pageTitle('Add Quality Check'); ?></title>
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
              <label class="form-label">Production Order</label>
              <select class="form-select" name="production_order_id" required>
                <option value="">Select order</option>
                <?php foreach ($orders as $o): ?>
                  <option value="<?php echo (int)$o['id']; ?>"><?php echo htmlspecialchars($o['order_number']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Status</label>
              <select class="form-select" name="status">
                <option value="pending" selected>pending</option>
                <option value="pass">pass</option>
                <option value="fail">fail</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label">Defects Found</label>
              <input class="form-control" type="number" min="0" name="defects_found" value="0">
            </div>
            <div class="col-12">
              <label class="form-label">Notes</label>
              <textarea class="form-control" name="notes" rows="4" placeholder="Inspection notes..."></textarea>
            </div>
            <div class="col-12 d-flex gap-2 justify-content-end">
              <a class="btn btn-outline-dark" href="list.php">Cancel</a>
              <button class="btn btn-tesla" type="submit">Save Check</button>
            </div>
          </form>
        </div>
      </div>

    </main>
  </div>
</body>
</html>
