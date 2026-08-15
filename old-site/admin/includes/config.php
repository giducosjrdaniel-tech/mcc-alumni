<?php
/**
 * Legacy admin-console configuration.
 *
 * Real credentials live in config.local.php, which is gitignored. That file is
 * loaded first; everything it does not set falls back to a CHANGEME
 * placeholder below, so this file stays safe to commit.
 *
 * To run the legacy admin console, copy the keys you need into config.local.php.
 */

if (is_file(__DIR__ . '/config.local.php')) {
    require_once __DIR__ . '/config.local.php';
}

// Email configuration
defined('EMAIL_USERNAME') || define('EMAIL_USERNAME', 'CHANGEME@example.com');
defined('EMAIL_PASSWORD') || define('EMAIL_PASSWORD', 'CHANGEME');

// reCAPTCHA configuration
defined('RECAPTCHA_SECRET_KEY') || define('RECAPTCHA_SECRET_KEY', 'CHANGEME');

// Firebase configuration
$databaseURL  = $databaseURL  ?? 'https://CHANGEME-default-rtdb.firebaseio.com/';
$adminNodeKey = $adminNodeKey ?? 'CHANGEME';

//Layer for Logs
$layer_one = $layer_one ?? 'CHANGEME';
$layer_two = $layer_two ?? 'CHANGEME';

// Infobip API configuration
defined('INFOBIP_API_KEY') || define('INFOBIP_API_KEY', 'CHANGEME');
defined('INFOBIP_BASE_URL') || define('INFOBIP_BASE_URL', 'https://CHANGEME.api.infobip.com');
defined('INFOBIP_SENDER') || define('INFOBIP_SENDER', 'AdminPanel');

// MySQL configuration
$mysqlHost     = $mysqlHost     ?? 'localhost';
$mysqlUsername = $mysqlUsername ?? 'root';
$mysqlPassword = $mysqlPassword ?? '';
$mysqlDatabase = $mysqlDatabase ?? 'mccakumnitracker';

// Function to get MySQL connection
function getMySQLConnection() {
    global $mysqlHost, $mysqlUsername, $mysqlPassword, $mysqlDatabase;
    $conn = new mysqli($mysqlHost, $mysqlUsername, $mysqlPassword, $mysqlDatabase);
    if ($conn->connect_error) {
        error_log("MySQL Connection failed: " . $conn->connect_error);
        return false;
    }
    return $conn;
}
