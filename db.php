<?php
declare(strict_types=1);

$host    = 'localhost';
$db      = 'ecommerce';
$user    = 'root'; // update to match your local credentials
$pass    = '';     // update to match your local credentials
$charset = 'utf8mb4';

$dsn = "mysql:host={$host};dbname={$db};charset={$charset}";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    $dbWasCreated = false;
} catch (PDOException $e) {
    if (stripos($e->getMessage(), 'Unknown database') !== false) {
        $serverDsn = "mysql:host={$host};charset={$charset}";
        $serverPdo = new PDO($serverDsn, $user, $pass, $options);
        $serverPdo->exec("CREATE DATABASE IF NOT EXISTS `{$db}` CHARACTER SET {$charset} COLLATE {$charset}_unicode_ci");
        $pdo = new PDO($dsn, $user, $pass, $options);
        $dbWasCreated = true;
    } else {
        die('Database connection failed: ' . $e->getMessage());
    }
}

require_once __DIR__ . '/includes/schema.php';
// Pass whether the database itself was just created so seeding only runs on fresh DBs
initializeDatabase($pdo, $dbWasCreated ?? false);
