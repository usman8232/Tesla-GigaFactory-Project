<?php
declare(strict_types=1);

// One-time installer: creates DB + tables + seeds an admin user.

$host = 'localhost';
$dbName = 'tesla_gfms';
$user = 'root';
$pass = '';

$schemaPath = __DIR__ . '/sql/schema.sql';

function splitSqlStatements(string $sql): array {
    $statements = [];
    $buffer = '';
    $inString = false;
    $stringChar = '';

    $len = strlen($sql);
    for ($i = 0; $i < $len; $i++) {
        $ch = $sql[$i];
        $next = $i + 1 < $len ? $sql[$i + 1] : '';

        if (!$inString && $ch === '-' && $next === '-') {
            while ($i < $len && $sql[$i] !== "\n") {
                $i++;
            }
            continue;
        }

        if (!$inString && $ch === '#') {
            while ($i < $len && $sql[$i] !== "\n") {
                $i++;
            }
            continue;
        }

        if ($ch === '\'' || $ch === '"') {
            if ($inString && $ch === $stringChar) {
                $escaped = $i > 0 && $sql[$i - 1] === '\\';
                if (!$escaped) {
                    $inString = false;
                    $stringChar = '';
                }
            } elseif (!$inString) {
                $inString = true;
                $stringChar = $ch;
            }
        }

        if (!$inString && $ch === ';') {
            $stmt = trim($buffer);
            if ($stmt !== '') {
                $statements[] = $stmt;
            }
            $buffer = '';
            continue;
        }

        $buffer .= $ch;
    }

    $stmt = trim($buffer);
    if ($stmt !== '') {
        $statements[] = $stmt;
    }

    return $statements;
}

try {
    if (!file_exists($schemaPath)) {
        throw new RuntimeException('schema.sql not found at: ' . $schemaPath);
    }

    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $sql = file_get_contents($schemaPath);
    $statements = splitSqlStatements($sql);

    foreach ($statements as $stmt) {
        $pdo->exec($stmt);
    }

    $pdoDb = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Seed admin user if missing
    $adminUsername = 'admin';
    $adminEmail = 'admin@tesla.gfms';
    $adminName = 'System Administrator';
    $adminPass = 'admin';

    $stmt = $pdoDb->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$adminUsername]);
    $exists = $stmt->fetch();

    if (!$exists) {
        $hash = password_hash($adminPass, PASSWORD_DEFAULT);
        $stmt = $pdoDb->prepare('INSERT INTO users (username, email, password, full_name, role, is_active) VALUES (?, ?, ?, ?, ?, 1)');
        $stmt->execute([$adminUsername, $adminEmail, $hash, $adminName, 'admin']);
    }

    echo '<h3>Install complete</h3>';
    echo '<p>Database: <b>' . htmlspecialchars($dbName) . '</b></p>';
    echo '<p>Login: <b>admin</b> / <b>admin</b></p>';
    echo '<p><a href="/tgf/login.php">Go to Login</a></p>';
    echo '<p><small>After installing, you can delete <code>install.php</code> for safety.</small></p>';
} catch (Throwable $e) {
    http_response_code(500);
    echo '<h3>Install failed</h3>';
    echo '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>';
}
