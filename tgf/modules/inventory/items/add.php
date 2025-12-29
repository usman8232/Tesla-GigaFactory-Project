<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../includes/functions.php';
requireAnyRole(['admin', 'manager', 'operator']);

$title = 'Add Inventory Item';
$active = 'inventory';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemCode = cleanInput((string)($_POST['item_code'] ?? ''));
    $name = cleanInput((string)($_POST['name'] ?? ''));
    $category = cleanInput((string)($_POST['category'] ?? ''));
    $stock = (int)($_POST['current_stock'] ?? 0);
    $min = (int)($_POST['minimum_stock'] ?? 10);
    $unit = cleanInput((string)($_POST['unit'] ?? 'pcs'));
    $unitCost = ($_POST['unit_cost'] ?? '') !== '' ? (float)$_POST['unit_cost'] : null;
    $supplier = cleanInput((string)($_POST['supplier'] ?? ''));

    if ($itemCode === '' || $name === '') {
        $error = 'Item code and name are required.';
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO inventory (item_code, name, category, current_stock, minimum_stock, unit, unit_cost, supplier, last_restocked)
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $itemCode,
                $name,
                $category !== '' ? $category : null,
                $stock,
                $min,
                $unit,
                $unitCost,
                $supplier !== '' ? $supplier : null,
                date('Y-m-d'),
            ]);
            flashSet('success', 'Inventory item created.');
            header('Location: list.php');
            exit();
        } catch (Throwable $e) {
            $error = 'Failed to create item. Item code must be unique and database must be installed.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo pageTitle('Add Inventory'); ?></title>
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
              <label class="form-label">Item Code</label>
              <input class="form-control" name="item_code" placeholder="LITH-001" required>
            </div>
            <div class="col-md-8">
              <label class="form-label">Name</label>
              <input class="form-control" name="name" placeholder="Lithium-Ion Cells" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Category</label>
              <input class="form-control" name="category" placeholder="Raw Materials">
            </div>
            <div class="col-md-3">
              <label class="form-label">Current Stock</label>
              <input class="form-control" type="number" min="0" name="current_stock" value="0">
            </div>
            <div class="col-md-3">
              <label class="form-label">Minimum Stock</label>
              <input class="form-control" type="number" min="0" name="minimum_stock" value="10">
            </div>
            <div class="col-md-4">
              <label class="form-label">Unit</label>
              <input class="form-control" name="unit" value="pcs">
            </div>
            <div class="col-md-4">
              <label class="form-label">Unit Cost</label>
              <input class="form-control" type="number" step="0.01" min="0" name="unit_cost" placeholder="5.50">
            </div>
            <div class="col-md-4">
              <label class="form-label">Supplier</label>
              <input class="form-control" name="supplier" placeholder="Panasonic">
            </div>
            <div class="col-12 d-flex gap-2 justify-content-end">
              <a class="btn btn-outline-dark" href="list.php">Cancel</a>
              <button class="btn btn-tesla" type="submit">Create Item</button>
            </div>
          </form>
        </div>
      </div>

    </main>
  </div>
</body>
</html>
