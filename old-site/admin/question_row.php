<?php
require_once 'includes/mysqlRDB.php';

require_once 'includes/config.php'; // Include your config file
$firebase = new mysqlRDB();
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $question = $firebase->retrieve("questions/$id");
    echo $question;
} else {
    echo json_encode(['error' => 'Invalid request']);
}
?>
