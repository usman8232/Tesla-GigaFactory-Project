<?php
declare(strict_types=1);

require_once __DIR__ . '/../../includes/functions.php';
requireAnyRole(['admin', 'manager']);

$title = 'Reports & Analytics';
$active = 'reports';

$start = isset($_GET['start']) ? cleanInput((string)$_GET['start']) : date('Y-m-d', strtotime('-30 days'));
$end = isset($_GET['end']) ? cleanInput((string)$_GET['end']) : date('Y-m-d');

$kpi = [
    'orders_total' => 0,
    'orders_completed' => 0,
    'orders_in_progress' => 0,
    'low_stock' => 0,
    'qc_pass' => 0,
    'qc_fail' => 0,
];

$ordersByStatus = [];
$ordersTrendLabels = [];
$ordersTrendValues = [];
$inventoryTopLow = [];

try {
    $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM production_orders WHERE created_at BETWEEN ? AND DATE_ADD(?, INTERVAL 1 DAY)");
    $stmt->execute([$start, $end]);
    $kpi['orders_total'] = (int)$stmt->fetch()['c'];

    $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM production_orders WHERE status='completed' AND created_at BETWEEN ? AND DATE_ADD(?, INTERVAL 1 DAY)");
    $stmt->execute([$start, $end]);
    $kpi['orders_completed'] = (int)$stmt->fetch()['c'];

    $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM production_orders WHERE status='in_progress' AND created_at BETWEEN ? AND DATE_ADD(?, INTERVAL 1 DAY)");
    $stmt->execute([$start, $end]);
    $kpi['orders_in_progress'] = (int)$stmt->fetch()['c'];

    $stmt = $conn->query("SELECT COUNT(*) AS c FROM inventory WHERE current_stock <= minimum_stock");
    $kpi['low_stock'] = (int)$stmt->fetch()['c'];

    $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM quality_checks WHERE status='pass' AND check_date BETWEEN ? AND DATE_ADD(?, INTERVAL 1 DAY)");
    $stmt->execute([$start, $end]);
    $kpi['qc_pass'] = (int)$stmt->fetch()['c'];

    $stmt = $conn->prepare("SELECT COUNT(*) AS c FROM quality_checks WHERE status='fail' AND check_date BETWEEN ? AND DATE_ADD(?, INTERVAL 1 DAY)");
    $stmt->execute([$start, $end]);
    $kpi['qc_fail'] = (int)$stmt->fetch()['c'];

    $stmt = $conn->prepare("SELECT status, COUNT(*) AS c FROM production_orders WHERE created_at BETWEEN ? AND DATE_ADD(?, INTERVAL 1 DAY) GROUP BY status");
    $stmt->execute([$start, $end]);
    $ordersByStatus = $stmt->fetchAll();

    $stmt = $conn->prepare("SELECT DATE(created_at) AS d, COUNT(*) AS c FROM production_orders WHERE created_at BETWEEN ? AND DATE_ADD(?, INTERVAL 1 DAY) GROUP BY DATE(created_at) ORDER BY d ASC");
    $stmt->execute([$start, $end]);
    $trend = $stmt->fetchAll();
    foreach ($trend as $t) {
        $ordersTrendLabels[] = $t['d'];
        $ordersTrendValues[] = (int)$t['c'];
    }

    $stmt = $conn->query("SELECT item_code, name, current_stock, minimum_stock FROM inventory WHERE current_stock <= minimum_stock ORDER BY (minimum_stock-current_stock) DESC LIMIT 7");
    $inventoryTopLow = $stmt->fetchAll();
} catch (Throwable $e) {
}

$statusLabels = [];
$statusCounts = [];
foreach ($ordersByStatus as $row) {
    $statusLabels[] = $row['status'];
    $statusCounts[] = (int)$row['c'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo pageTitle('Reports'); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/tgf/assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <div class="app-shell">
    <?php include __DIR__ . '/../../includes/partials/sidebar.php'; ?>

    <main class="main">
      <?php include __DIR__ . '/../../includes/partials/topbar.php'; ?>

      <div class="card card-soft mb-4">
        <div class="card-body p-3">
          <form class="row g-2 align-items-end" method="get">
            <div class="col-md-4">
              <label class="form-label">Start date</label>
              <input class="form-control" type="date" name="start" value="<?php echo htmlspecialchars($start); ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">End date</label>
              <input class="form-control" type="date" name="end" value="<?php echo htmlspecialchars($end); ?>">
            </div>
            <div class="col-md-4 d-flex gap-2">
              <button class="btn btn-tesla w-100" type="submit">Apply</button>
              <a class="btn btn-outline-dark w-100" href="index.php">Reset</a>
            </div>
          </form>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="kpi"><div class="label">Orders (period)</div><div class="value"><?php echo (int)$kpi['orders_total']; ?></div></div></div>
        <div class="col-md-3"><div class="kpi"><div class="label">Completed</div><div class="value"><?php echo (int)$kpi['orders_completed']; ?></div></div></div>
        <div class="col-md-3"><div class="kpi"><div class="label">In Progress</div><div class="value"><?php echo (int)$kpi['orders_in_progress']; ?></div></div></div>
        <div class="col-md-3"><div class="kpi"><div class="label">Low Stock Items</div><div class="value"><?php echo (int)$kpi['low_stock']; ?></div></div></div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-lg-6">
          <div class="table-card">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
              <div style="font-weight:800;">Orders by Status</div>
              <a class="btn btn-sm btn-outline-dark" href="export.php?type=orders&start=<?php echo urlencode($start); ?>&end=<?php echo urlencode($end); ?>">Export CSV</a>
            </div>
            <div class="p-3">
              <canvas id="statusChart" height="140"></canvas>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="table-card">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
              <div style="font-weight:800;">Orders Trend</div>
              <span class="badge bg-light text-dark border">Daily</span>
            </div>
            <div class="p-3">
              <canvas id="trendChart" height="140"></canvas>
            </div>
          </div>
        </div>
      </div>

      <div class="row g-3">
        <div class="col-lg-7">
          <div class="table-card">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
              <div style="font-weight:800;">Low Stock Watchlist</div>
              <a class="btn btn-sm btn-outline-dark" href="export.php?type=low_stock">Export CSV</a>
            </div>
            <div class="table-responsive">
              <table class="table table-hover align-middle">
                <thead class="table-light">
                  <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th class="text-end">Stock</th>
                    <th class="text-end">Min</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!$inventoryTopLow): ?>
                    <tr><td colspan="4" class="text-center text-muted p-4">No low-stock items found.</td></tr>
                  <?php else: ?>
                    <?php foreach ($inventoryTopLow as $it): ?>
                      <tr>
                        <td class="fw-semibold"><?php echo htmlspecialchars($it['item_code']); ?></td>
                        <td><?php echo htmlspecialchars($it['name']); ?></td>
                        <td class="text-end"><?php echo (int)$it['current_stock']; ?></td>
                        <td class="text-end"><?php echo (int)$it['minimum_stock']; ?></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="table-card">
            <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
              <div style="font-weight:800;">Quality Summary (period)</div>
              <a class="btn btn-sm btn-outline-dark" href="export.php?type=quality&start=<?php echo urlencode($start); ?>&end=<?php echo urlencode($end); ?>">Export CSV</a>
            </div>
            <div class="p-3">
              <div class="row g-3">
                <div class="col-6"><div class="kpi"><div class="label">Pass</div><div class="value"><?php echo (int)$kpi['qc_pass']; ?></div></div></div>
                <div class="col-6"><div class="kpi"><div class="label">Fail</div><div class="value"><?php echo (int)$kpi['qc_fail']; ?></div></div></div>
              </div>
              <div class="mt-3 text-muted" style="font-size:.9rem;">Tip: run more quality checks to see richer analytics.</div>
            </div>
          </div>
        </div>
      </div>

    </main>
  </div>

  <script>
    const statusLabels = <?php echo json_encode($statusLabels); ?>;
    const statusCounts = <?php echo json_encode($statusCounts); ?>;
    const trendLabels = <?php echo json_encode($ordersTrendLabels); ?>;
    const trendValues = <?php echo json_encode($ordersTrendValues); ?>;

    const sctx = document.getElementById('statusChart');
    new Chart(sctx, {
      type: 'doughnut',
      data: {
        labels: statusLabels,
        datasets: [{
          data: statusCounts,
          backgroundColor: ['#6b7280','#e82127','#f59e0b','#22c55e','#0ea5e9']
        }]
      },
      options: {
        plugins: { legend: { position: 'bottom' } }
      }
    });

    const tctx = document.getElementById('trendChart');
    new Chart(tctx, {
      type: 'line',
      data: {
        labels: trendLabels,
        datasets: [{
          label: 'Orders',
          data: trendValues,
          borderColor: '#e82127',
          backgroundColor: 'rgba(232,33,39,.12)',
          fill: true,
          tension: 0.35,
          pointRadius: 2
        }]
      },
      options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,.06)' } }, x: { grid: { display: false } } }
      }
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
