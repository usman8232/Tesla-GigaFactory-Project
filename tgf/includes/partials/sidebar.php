<?php
$active = $active ?? '';
$role = currentUserRole();
$canViewAdminManager = $role !== null && in_array($role, ['admin', 'manager'], true);
?>
<aside class="sidebar">
  <div class="brand">
    <div class="brand-badge">TG</div>
    <div>
      <div style="line-height:1.1">Tesla GFMS</div>
      <div style="font-size:.8rem;color:#9ca3af;">Gigafactory Ops</div>
    </div>
  </div>

  <div class="nav-section">Main</div>
  <a class="nav-link <?php echo $active === 'dashboard' ? 'active' : ''; ?>" href="/tgf/dashboard_router.php">Dashboard</a>
  <a class="nav-link <?php echo $active === 'modules' ? 'active' : ''; ?>" href="/tgf/modules/index.php">Modules Hub</a>

  <div class="nav-section">Modules</div>
  <a class="nav-link <?php echo $active === 'production' ? 'active' : ''; ?>" href="/tgf/modules/production/orders/list.php">Production</a>
  <a class="nav-link <?php echo $active === 'inventory' ? 'active' : ''; ?>" href="/tgf/modules/inventory/items/list.php">Inventory</a>
  <?php if ($canViewAdminManager): ?>
    <a class="nav-link <?php echo $active === 'hr' ? 'active' : ''; ?>" href="/tgf/modules/hr/employees/list.php">HR</a>
  <?php endif; ?>
  <a class="nav-link <?php echo $active === 'quality' ? 'active' : ''; ?>" href="/tgf/modules/quality/checks/list.php">Quality</a>
  <?php if ($canViewAdminManager): ?>
    <a class="nav-link <?php echo $active === 'reports' ? 'active' : ''; ?>" href="/tgf/modules/reports/index.php">Reports</a>
  <?php endif; ?>

  <div class="nav-section">Account</div>
  <a class="nav-link" href="/tgf/logout.php">Logout</a>
</aside>
