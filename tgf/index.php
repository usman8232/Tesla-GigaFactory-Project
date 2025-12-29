 <?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: /tgf/dashboard_router.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tesla Gigafactory Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/tgf/assets/css/style.css">
</head>
<body>
    <div class="landing-hero">
        <div class="hero-content">
            <div class="badge badge-tesla mb-3">University Project</div>
            <h1 class="display-5 fw-bold mb-2"><span class="tesla-red">TESLA</span> Gigafactory</h1>
            <p class="text-muted mb-4">Management System (TGFMS)</p>
            <p class="lead mb-4">Streamline production, inventory, HR, and quality checks in one dashboard.</p>
            <div class="d-flex gap-2 justify-content-center">
                <a href="/tgf/login.php" class="btn btn-tesla btn-lg">Sign In</a>
                <a href="#features" class="btn btn-outline-dark btn-lg">Explore</a>
            </div>
        </div>
    </div>

    <section id="features" class="container py-5">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card card-soft h-100">
                    <div class="card-body">
                        <div class="icon-pill">P</div>
                        <h5 class="mt-3">Production</h5>
                        <p class="text-muted mb-0">Track orders, lines, and status updates.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-soft h-100">
                    <div class="card-body">
                        <div class="icon-pill">I</div>
                        <h5 class="mt-3">Inventory</h5>
                        <p class="text-muted mb-0">Low stock alerts and material tracking.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-soft h-100">
                    <div class="card-body">
                        <div class="icon-pill">H</div>
                        <h5 class="mt-3">HR</h5>
                        <p class="text-muted mb-0">Manage employees and departments.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card card-soft h-100">
                    <div class="card-body">
                        <div class="icon-pill">Q</div>
                        <h5 class="mt-3">Quality</h5>
                        <p class="text-muted mb-0">Record inspections and defects.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
