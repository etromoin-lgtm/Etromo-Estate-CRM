<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden');
}
// ============================================================
//  etromo — Server Diagnostic
//  TEMPORARY FILE — DELETE AFTER DIAGNOSIS
//  Upload to public_html/diag.php and visit it once.
// ============================================================

// Show ALL errors on screen for diagnosis
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo '<pre style="font-family:monospace;padding:20px;background:#111;color:#0f0;">';
echo "=== etromo Server Diagnostic ===\n\n";

// 1. PHP version
echo "PHP Version:       " . PHP_VERSION . "\n";
echo "Required: 8.1+     " . (version_compare(PHP_VERSION, '8.1.0') >= 0 ? "OK" : "FAIL - upgrade PHP!") . "\n\n";

// 2. .env file readable?
$envFile = __DIR__ . '/.env';
echo ".env exists:       " . (file_exists($envFile) ? "YES" : "NO - UPLOAD .env FILE!") . "\n";
echo ".env readable:     " . (is_readable($envFile) ? "YES" : "NO - chmod 644") . "\n\n";

// 3. Parse .env
$envVars = [];
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (strpos(trim($line), '#') === 0 || strpos($line, '=') === false)
            continue;
        [$k, $v] = explode('=', $line, 2);
        $envVars[trim($k)] = trim(trim($v), '"\'');
    }
    echo "DB_HOST:           " . ($envVars['DB_HOST'] ?? '(empty)') . "\n";
    echo "DB_NAME:           " . ($envVars['DB_NAME'] ?? '(empty)') . "\n";
    echo "DB_USER:           " . ($envVars['DB_USER'] ?? '(empty)') . "\n";
    echo "DB_PASS set:       " . (!empty($envVars['DB_PASS']) ? "YES" : "NO") . "\n";
    echo "APP_DEBUG:         " . ($envVars['APP_DEBUG'] ?? '(empty)') . "\n";
    echo "REDIS_SESSION:     " . ($envVars['REDIS_SESSION'] ?? '(empty)') . "\n\n";
}

// 4. Database connection test
echo "=== Database Test ===\n";
$dbHost = $envVars['DB_HOST'] ?? 'localhost';
$dbName = $envVars['DB_NAME'] ?? '';
$dbUser = $envVars['DB_USER'] ?? '';
$dbPass = $envVars['DB_PASS'] ?? '';
try {
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 5,
    ]);
    echo "DB Connection:     OK - Connected to $dbName\n";
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables found:      " . count($tables) . "\n";
    echo "Tables:            " . implode(', ', array_slice($tables, 0, 10)) . "\n\n";
} catch (PDOException $e) {
    echo "DB Connection:     FAILED\n";
    echo "Error:             " . $e->getMessage() . "\n\n";
}

// 5. Required extensions
echo "=== PHP Extensions ===\n";
$required = ['pdo', 'pdo_mysql', 'json', 'mbstring', 'openssl', 'session', 'fileinfo'];
foreach ($required as $ext) {
    echo str_pad($ext . ':', 20) . (extension_loaded($ext) ? "OK" : "MISSING!") . "\n";
}
$optional = ['redis', 'imagick', 'gd', 'zip', 'curl'];
echo "\nOptional extensions:\n";
foreach ($optional as $ext) {
    echo str_pad($ext . ':', 20) . (extension_loaded($ext) ? "available" : "not installed (ok)") . "\n";
}

// 6. Directory permissions
echo "\n=== Directory Permissions ===\n";
$dirs = ['uploads', 'logs', 'frontend/assets', 'backend', 'database'];
foreach ($dirs as $dir) {
    $path = __DIR__ . '/' . $dir;
    $exists = is_dir($path);
    $writable = $exists && is_writable($path);
    echo str_pad($dir . ':', 25) . ($exists ? "exists" : "MISSING") . " | " . ($writable ? "writable" : ($exists ? "read-only" : "N/A")) . "\n";
}

// 7. Key files
echo "\n=== Key Files ===\n";
$files = ['index.php', '.htaccess', '.user.ini', 'backend/config/app.php', 'backend/config/database.php', 'backend/routes/web.php'];
foreach ($files as $file) {
    $path = __DIR__ . '/' . $file;
    echo str_pad($file . ':', 35) . (file_exists($path) ? "OK" : "MISSING!") . "\n";
}

// 8. PHP error log location
echo "\n=== Error Log ===\n";
echo "error_log setting: " . ini_get('error_log') . "\n";
$logFile = __DIR__ . '/logs/php_errors.log';
if (file_exists($logFile)) {
    $lines = file($logFile);
    $last5 = array_slice($lines, -5);
    echo "Last 5 log lines:\n";
    foreach ($last5 as $l)
        echo "  " . $l;
} else {
    echo "No log file yet at: $logFile\n";
}

echo "\n\n=== DONE — DELETE THIS FILE AFTER READING ===\n";
echo '</pre>';
