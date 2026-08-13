<?php
// fetch_survey.php

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Include FirebaseRDB class
    require_once 'includes/mysqlRDB.php';
    require_once 'includes/config.php';

    // Instantiate FirebaseRDB object
    $firebase = new mysqlRDB();

    // Retrieve specific survey data
    $survey = $firebase->retrieve("deleted_survey_set/$id");
    $survey = json_decode($survey, true);

    // Output survey data as JSON
    echo json_encode($survey);
}
?>