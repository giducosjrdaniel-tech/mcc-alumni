<?php
// fetch_alumni.php
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Include FirebaseRDB class
    require_once 'includes/mysqlRDB.php';

    require_once 'includes/config.php'; // Include your config file
    $firebase = new mysqlRDB();

    // Retrieve specific alumni data
    $job = $firebase->retrieve("deleted_job/$id");
    $job = json_decode($job, true);

    // Output alumni data as JSON
    echo json_encode($job);
}
?>
