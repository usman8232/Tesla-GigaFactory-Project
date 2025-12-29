<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    header('Location: /tgf/dashboard_router.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = cleanInput((string)($_POST['full_name'] ?? ''));
    $username = cleanInput((string)($_POST['username'] ?? ''));
    $email = cleanInput((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    if ($fullName === '' || $username === '' || $email === '' || $password === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        try {
            $stmt = $conn->prepare('SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1');
            $stmt->execute([$username, $email]);
            $exists = $stmt->fetch();

            if ($exists) {
                $error = 'Username or email already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare('INSERT INTO users (username, email, password, full_name, role, is_active) VALUES (?, ?, ?, ?, ?, 1)');
                $stmt->execute([$username, $email, $hash, $fullName, 'operator']);

                flashSet('success', 'Account created successfully. Please login.');
                header('Location: /tgf/login.php');
                exit();
            }
        } catch (Throwable $e) {
            $error = 'Signup failed. Please ensure the database is installed.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo pageTitle('Signup'); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/tgf/assets/css/style.css">
</head>
<body>
  <div class="container py-5" style="max-width: 920px;">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-5">
        <div class="card card-soft h-100">
          <div class="card-body p-4">
            <div class="badge badge-tesla mb-3">Create Account</div>
            <h2 class="fw-bold mb-2">Tesla GFMS</h2>
            <p class="text-muted mb-4">Signup for an operator account to access the system.</p>
            <div class="mini-card p-3 mb-2">
              <div class="fw-bold">Already have an account?</div>
              <div class="text-muted">Login and continue to dashboard.</div>
              <div class="mt-2"><a class="btn btn-outline-dark" href="/tgf/login.php">Go to Login</a></div>
            </div>
            <div class="mini-card p-3">
              <div class="fw-bold">Need setup?</div>
              <div class="text-muted">If DB isn't installed, run installer first.</div>
              <div class="mt-2"><a class="btn btn-outline-dark" href="/tgf/install.php">Open Installer</a></div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="card card-soft h-100">
          <div class="card-body p-4">
            <h3 class="fw-bold mb-3">Signup</h3>

            <?php if (!empty($error)): ?>
              <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post" class="row g-3">
              <div class="col-12">
                <label class="form-label">Full Name</label>
                <input class="form-control" name="full_name" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Username</label>
                <input class="form-control" name="username" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input class="form-control" type="email" name="email" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Password</label>
                <input class="form-control" type="password" name="password" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Confirm Password</label>
                <input class="form-control" type="password" name="confirm_password" required>
              </div>
              <div class="col-12 d-flex gap-2 justify-content-end">
                <a class="btn btn-outline-dark" href="/tgf/">Back</a>
                <button class="btn btn-tesla" type="submit">Create Account</button>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
