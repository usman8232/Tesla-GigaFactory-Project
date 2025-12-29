<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$conn = $database->connect();

if ($conn === null) {
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    if (strpos($script, '/tgf/install.php') === false && php_sapi_name() !== 'cli' && file_exists(__DIR__ . '/../install.php')) {
        header('Location: /tgf/install.php');
        exit();
    }
}

function hasDbConnection(): bool {
    global $conn;
    return $conn !== null;
}

function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: /tgf/login.php');
        exit();
    }
}

function currentUserId(): ?int {
    return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
}

function currentUserRole(): ?string {
    return isset($_SESSION['role']) ? (string)$_SESSION['role'] : null;
}

function cleanInput(string $data): string {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function flashSet(string $key, string $message): void {
    $_SESSION['flash'][$key] = $message;
}

function flashGet(string $key): ?string {
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }
    $msg = (string)$_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);
    return $msg;
}

function logAction(int $userId, string $action, string $details = ''): void {
    global $conn;
    try {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $stmt = $conn->prepare('INSERT INTO system_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)');
        $stmt->execute([$userId, $action, $details, $ip]);
    } catch (Throwable $e) {
    }
}

function pageTitle(string $title): string {
    return $title . ' | Tesla GFMS';
}

function formatDate(?string $date): string {
    if ($date === null || $date === '') {
        return 'N/A';
    }
    $ts = strtotime($date);
    if ($ts === false) {
        return 'N/A';
    }
    return date('M d, Y', $ts);
}

function formatCurrency($amount): string {
    $val = is_numeric($amount) ? (float)$amount : 0.0;
    return '$' . number_format($val, 2);
}

function dashboardStats(): array {
    global $conn;

    $stats = [
        'employees' => 0,
        'active_orders' => 0,
        'low_stock' => 0,
        'pending_quality' => 0,
    ];

    try {
        $stats['employees'] = (int)$conn->query("SELECT COUNT(*) AS c FROM employees WHERE status = 'active'")->fetch()['c'];
        $stats['active_orders'] = (int)$conn->query("SELECT COUNT(*) AS c FROM production_orders WHERE status IN ('pending','in_progress')")->fetch()['c'];
        $stats['low_stock'] = (int)$conn->query("SELECT COUNT(*) AS c FROM inventory WHERE current_stock <= minimum_stock")->fetch()['c'];
        $stats['pending_quality'] = (int)$conn->query("SELECT COUNT(*) AS c FROM quality_checks WHERE status = 'pending'")->fetch()['c'];
    } catch (Throwable $e) {
    }

    return $stats;
}

function requireAnyRole(array $roles): void {
    requireLogin();
    $role = currentUserRole();
    if ($role === null || !in_array($role, $roles, true)) {
        header('Location: /tgf/unauthorized.php');
        exit();
    }
}
?>
