<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../includes/functions.php';
requireAnyRole(['admin', 'manager', 'operator']);

$title = 'Quality Checks';
$active = 'quality';

try {
    $stmt = $conn->query("SELECT qc.id, qc.check_date, qc.status, qc.defects_found, qc.notes, po.order_number
                          FROM quality_checks qc
                          JOIN production_orders po ON po.id = qc.production_order_id
                          ORDER BY qc.id DESC");
    $checks = $stmt->fetchAll();
} catch (Throwable $e) {
    $checks = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo pageTitle('Quality Checks'); ?></title>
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
        <div class="text-muted">Record inspections and defects for each production order.</div>
        <a class="btn btn-tesla" href="add.php">Add Check</a>
      </div>

      <div class="table-card">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Order #</th>
                <th>Date</th>
                <th>Status</th>
                <th class="text-end">Defects</th>
                <th>Notes</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!$checks): ?>
                <tr><td colspan="5" class="text-center text-muted p-4">No checks found. Create an order first, then add a quality check.</td></tr>
              <?php else: ?>
                <?php foreach ($checks as $c): ?>
                  <tr>
                    <td class="fw-semibold"><?php echo htmlspecialchars($c['order_number']); ?></td>
                    <td><?php echo htmlspecialchars($c['check_date']); ?></td>
                    <td>
                      <?php
                        $st = (string)$c['status'];
                        $badge = $st === 'pass' ? 'success' : ($st === 'fail' ? 'danger' : 'secondary');
                      ?>
                      <span class="badge text-bg-<?php echo $badge; ?>"><?php echo htmlspecialchars($st); ?></span>
                    </td>
                    <td class="text-end"><?php echo (int)$c['defects_found']; ?></td>
                    <td class="text-truncate" style="max-width:360px"><?php echo htmlspecialchars((string)($c['notes'] ?? '')); ?></td>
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
