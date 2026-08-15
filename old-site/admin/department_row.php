<?php
require_once 'includes/mysqlRDB.php';
require_once 'includes/config.php';

$firebase = new mysqlRDB();
$dataDepartmentts = $firebase->retrieve("departments");
$dataDepartmentts = json_decode($dataDepartmentts, true);

echo json_encode($dataDepartmentts);
?>
