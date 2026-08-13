<?php
define('EMAIL_USERNAME', 'montgomeryaurelia06@gmail.com');
define('EMAIL_PASSWORD', 'meqh okly xqfj uldi');

$databaseURL = "https://mccnians-bc4f4-default-rtdb.firebaseio.com/";

$adminNodeKey = '-MyUniqueID12345ABCDEFGHIJKLMnoPQRSTUvWxYz';

//Layer for Logs
$layer_one = 'e71736c971c3451ae162fb330fada675b20a0b6b5f2091263f9f810613a0d3f7';
$layer_two = '09be13863632c8b3810c5bb1444ac1a9502110b8d89956ba069f767f4cb2afea';

// MySQL configuration
$mysqlHost = "localhost";
$mysqlUsername = "root";
$mysqlPassword = "";
$mysqlDatabase = "mcc_alumni";
$mysqlPort = 3306;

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

