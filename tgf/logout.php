<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

if (isset($_SESSION['user_id'])) {
    logAction((int)$_SESSION['user_id'], 'Logout', 'User logged out');
}

session_destroy();
header('Location: /tgf/login.php');
exit();
