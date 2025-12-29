<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

requireLogin();

// Simple router (can be expanded later)
header('Location: /tgf/dashboard.php');
exit();
