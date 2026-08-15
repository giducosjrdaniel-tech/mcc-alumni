<?php
/**
 * Legacy public-site configuration.
 *
 * Real credentials live in config.local.php, which is gitignored. That file is
 * loaded first; everything it does not set falls back to a CHANGEME
 * placeholder below, so this file stays safe to commit.
 *
 * To run the legacy site, copy the keys you need into config.local.php.
 */

if (is_file(__DIR__ . '/config.local.php')) {
    require_once __DIR__ . '/config.local.php';
}

// --- Email -----------------------------------------------------------------
defined('EMAIL_USERNAME') || define('EMAIL_USERNAME', 'CHANGEME@example.com');
defined('EMAIL_PASSWORD') || define('EMAIL_PASSWORD', 'CHANGEME');

// --- Firebase --------------------------------------------------------------
$databaseURL  = $databaseURL  ?? 'https://CHANGEME-default-rtdb.firebaseio.com/';
$adminNodeKey = $adminNodeKey ?? 'CHANGEME';

//Layer for Logs
$layer_one = $layer_one ?? 'CHANGEME';
$layer_two = $layer_two ?? 'CHANGEME';

// MySQL configuration
$mysqlHost     = $mysqlHost     ?? 'localhost';
$mysqlUsername = $mysqlUsername ?? 'root';
$mysqlPassword = $mysqlPassword ?? '';
$mysqlDatabase = $mysqlDatabase ?? 'mcc_alumni';
$mysqlPort     = $mysqlPort     ?? 3306;

// Function to get MySQL connection
function getMySQLConnection() {
    global $mysqlHost, $mysqlUsername, $mysqlPassword, $mysqlDatabase, $mysqlPort;
    $conn = new mysqli($mysqlHost, $mysqlUsername, $mysqlPassword, $mysqlDatabase, $mysqlPort);
    if ($conn->connect_error) {
        error_log("MySQL Connection failed: " . $conn->connect_error);
        die("Connection Error: " . $conn->connect_error);
    }
    $conn->set_charset("utf8mb4");
    return $conn;
}
