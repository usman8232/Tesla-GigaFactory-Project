<?php
$title = $title ?? 'Dashboard';
?>
<div class="topbar mb-4">
  <div>
    <div style="font-weight:900;font-size:1.1rem;"><?php echo htmlspecialchars($title); ?></div>
    <div style="color:#6b7280;font-size:.9rem;">Welcome, <?php echo htmlspecialchars($_SESSION['full_name'] ?? 'User'); ?></div>
  </div>
  <div class="d-flex align-items-center gap-2">
    <span class="badge bg-light text-dark border">Role: <?php echo htmlspecialchars($_SESSION['role'] ?? ''); ?></span>
  </div>
</div>
