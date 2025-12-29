<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../includes/functions.php';
requireAnyRole(['admin', 'manager']);

$title = 'Employees';
$active = 'hr';

try {
    $stmt = $conn->query("SELECT e.id, e.employee_code, e.first_name, e.last_name, e.email, e.phone, e.position, e.status, d.name AS department
                          FROM employees e
                          LEFT JOIN departments d ON d.id = e.department_id
                          ORDER BY e.id DESC");
    $employees = $stmt->fetchAll();
} catch (Throwable $e) {
    $employees = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo pageTitle('Employees'); ?></title>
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
        <div class="text-muted">Manage employee records and department assignments.</div>
        <a class="btn btn-tesla" href="add.php">Add Employee</a>
      </div>

      <div class="table-card">
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Code</th>
                <th>Name</th>
                <th>Department</th>
                <th>Position</th>
                <th>Email</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!$employees): ?>
                <tr><td colspan="6" class="text-center text-muted p-4">No employees found. Run <code>/tgf/install.php</code> if needed.</td></tr>
              <?php else: ?>
                <?php foreach ($employees as $e): ?>
                  <tr>
                    <td class="fw-semibold"><?php echo htmlspecialchars($e['employee_code']); ?></td>
                    <td><?php echo htmlspecialchars($e['first_name'] . ' ' . $e['last_name']); ?></td>
                    <td><?php echo htmlspecialchars($e['department'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($e['position'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($e['email']); ?></td>
                    <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($e['status']); ?></span></td>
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
