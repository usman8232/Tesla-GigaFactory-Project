<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../includes/functions.php';
requireAnyRole(['admin', 'manager']);

$title = 'Add Employee';
$active = 'hr';

try {
    $departments = $conn->query("SELECT id, name FROM departments ORDER BY name ASC")->fetchAll();
} catch (Throwable $e) {
    $departments = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = cleanInput((string)($_POST['employee_code'] ?? ''));
    $first = cleanInput((string)($_POST['first_name'] ?? ''));
    $last = cleanInput((string)($_POST['last_name'] ?? ''));
    $email = cleanInput((string)($_POST['email'] ?? ''));
    $phone = cleanInput((string)($_POST['phone'] ?? ''));
    $deptId = (int)($_POST['department_id'] ?? 0);
    $position = cleanInput((string)($_POST['position'] ?? ''));
    $hire = cleanInput((string)($_POST['hire_date'] ?? ''));
    $salary = ($_POST['salary'] ?? '') !== '' ? (float)$_POST['salary'] : null;
    $status = cleanInput((string)($_POST['status'] ?? 'active'));

    if ($code === '' || $first === '' || $last === '' || $email === '' || $hire === '') {
        $error = 'Employee code, name, email, and hire date are required.';
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO employees (employee_code, first_name, last_name, email, phone, department_id, position, hire_date, salary, status)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $code,
                $first,
                $last,
                $email,
                $phone !== '' ? $phone : null,
                $deptId > 0 ? $deptId : null,
                $position !== '' ? $position : null,
                $hire,
                $salary,
                $status,
            ]);
            flashSet('success', 'Employee created.');
            header('Location: list.php');
            exit();
        } catch (Throwable $e) {
            $error = 'Failed to create employee. Employee code must be unique and database must be installed.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo pageTitle('Add Employee'); ?></title>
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
            <div class="col-md-4">
              <label class="form-label">Employee Code</label>
              <input class="form-control" name="employee_code" placeholder="EMP-0001" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">First Name</label>
              <input class="form-control" name="first_name" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Last Name</label>
              <input class="form-control" name="last_name" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Email</label>
              <input class="form-control" type="email" name="email" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Phone</label>
              <input class="form-control" name="phone">
            </div>
            <div class="col-md-6">
              <label class="form-label">Department</label>
              <select class="form-select" name="department_id">
                <option value="">(optional)</option>
                <?php foreach ($departments as $d): ?>
                  <option value="<?php echo (int)$d['id']; ?>"><?php echo htmlspecialchars($d['name']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Position</label>
              <input class="form-control" name="position" placeholder="Supervisor">
            </div>
            <div class="col-md-4">
              <label class="form-label">Hire Date</label>
              <input class="form-control" type="date" name="hire_date" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Salary</label>
              <input class="form-control" type="number" step="0.01" min="0" name="salary">
            </div>
            <div class="col-md-4">
              <label class="form-label">Status</label>
              <select class="form-select" name="status">
                <option value="active" selected>active</option>
                <option value="on_leave">on_leave</option>
                <option value="inactive">inactive</option>
              </select>
            </div>
            <div class="col-12 d-flex gap-2 justify-content-end">
              <a class="btn btn-outline-dark" href="list.php">Cancel</a>
              <button class="btn btn-tesla" type="submit">Create Employee</button>
            </div>
          </form>
        </div>
      </div>

    </main>
  </div>
</body>
</html>
