<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$title = 'Unauthorized';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo pageTitle('Unauthorized'); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/tgf/assets/css/style.css">
</head>
<body>
  <div class="container py-5">
    <div class="card card-soft">
      <div class="card-body p-4">
        <h3 class="mb-2">Access denied</h3>
        <p class="text-muted mb-4">You don't have permission to view this page.</p>
        <div class="d-flex gap-2">
          <a class="btn btn-tesla" href="/tgf/dashboard_router.php">Back to Dashboard</a>
          <a class="btn btn-outline-dark" href="/tgf/logout.php">Logout</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
