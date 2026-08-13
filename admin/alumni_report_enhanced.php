<?php include 'includes/session.php'; ?>
<?php
require_once 'includes/mysqlRDB.php';
require_once 'includes/config.php';

$firebase = new mysqlRDB();

function getFirebaseData($firebase, $path) {
    $data = $firebase->retrieve($path);
    return json_decode($data, true);
}

// Fetch data
$alumniData = getFirebaseData($firebase, "alumni") ?: [];
$courseData = getFirebaseData($firebase, "course") ?: [];
$batchData = getFirebaseData($firebase, "batch_yr") ?: [];

// Filter parameters
$filterCourse = isset($_GET['course']) ? htmlspecialchars($_GET['course']) : '';
$filterBatch = isset($_GET['batch']) ? htmlspecialchars($_GET['batch']) : '';
$filterStatus = isset($_GET['status']) ? htmlspecialchars($_GET['status']) : '';
$filterWorkStatus = isset($_GET['work_status']) ? htmlspecialchars($_GET['work_status']) : '';

// Build report data
$reportData = [];
$courseStats = [];
$batchStats = [];
$statusStats = [];
$workStatusStats = [];

foreach ($alumniData as $id => $alumni) {
    // Apply filters
    if ($filterCourse && (isset($alumni['course']) ? $alumni['course'] : '') !== $filterCourse) continue;
    if ($filterBatch && (isset($alumni['batch']) ? $alumni['batch'] : '') !== $filterBatch) continue;
    if ($filterStatus && (isset($alumni['status']) ? $alumni['status'] : '') !== $filterStatus) continue;
    if ($filterWorkStatus && (isset($alumni['work_status']) ? $alumni['work_status'] : '') !== $filterWorkStatus) continue;
    
    $courseName = isset($alumni['course']) && isset($courseData[$alumni['course']]['courCode']) 
        ? $courseData[$alumni['course']]['courCode'] 
        : 'Unknown';
    
    $batchYear = isset($alumni['batch']) 
        ? (is_numeric($alumni['batch']) && strlen($alumni['batch']) === 4 
            ? $alumni['batch'] 
            : (isset($batchData[$alumni['batch']]['batch_yrs']) ? $batchData[$alumni['batch']]['batch_yrs'] : 'Unknown'))
        : 'Unknown';
    
    $status = isset($alumni['status']) ? $alumni['status'] : 'Not Verified';
    $workStatus = isset($alumni['work_status']) ? $alumni['work_status'] : 'Not Specified';
    
    $reportData[] = [
        'id' => $id,
        'name' => (isset($alumni['firstname']) ? $alumni['firstname'] : '') . ' ' . (isset($alumni['lastname']) ? $alumni['lastname'] : ''),
        'email' => isset($alumni['email']) ? $alumni['email'] : 'N/A',
        'course' => $courseName,
        'batch' => $batchYear,
        'status' => $status,
        'workStatus' => $workStatus,
        'contact' => isset($alumni['contactnumber']) ? $alumni['contactnumber'] : 'N/A',
        'gender' => isset($alumni['gender']) ? $alumni['gender'] : 'N/A'
    ];
    
    // Statistics
    if (!isset($courseStats[$courseName])) $courseStats[$courseName] = 0;
    $courseStats[$courseName]++;
    
    if (!isset($batchStats[$batchYear])) $batchStats[$batchYear] = 0;
    $batchStats[$batchYear]++;
    
    if (!isset($statusStats[$status])) $statusStats[$status] = 0;
    $statusStats[$status]++;
    
    if (!isset($workStatusStats[$workStatus])) $workStatusStats[$workStatus] = 0;
    $workStatusStats[$workStatus]++;
}

// Calculate summary
$totalFiltered = count($reportData);
$maleCount = array_sum(array_map(function($r) { return $r['gender'] === 'Male' ? 1 : 0; }, $reportData));
$femaleCount = array_sum(array_map(function($r) { return $r['gender'] === 'Female' ? 1 : 0; }, $reportData));

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Alumni Report</title>
    <?php include 'includes/header.php'; ?>
    <style>
        .filter-section {
            background: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .report-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .report-table th {
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        
        .report-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
        }
        
        .report-table tr:hover {
            background: #f5f5f5;
        }
        
        .summary-card {
            background: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .summary-stat {
            display: inline-block;
            margin-right: 30px;
        }
        
        .summary-stat label {
            display: block;
            font-size: 12px;
            color: #999;
            margin-bottom: 5px;
        }
        
        .summary-stat .value {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }
        
        .export-btn {
            padding: 10px 20px;
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        
        .export-btn:hover {
            background: linear-gradient(to right, #764ba2, #667eea);
        }
    </style>
</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/navbar.php'; ?>
        <?php include 'includes/menubar.php'; ?>

        <div class="content-wrapper">
            <section class="content-header box-header-background box-padding">
                <h1>
                    <i class="fa fa-graduation-cap"></i> Alumni Report
                </h1>
                <ol class="breadcrumb">
                    <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
                    <li><a href="reports_dashboard.php">Reports</a></li>
                    <li class="active">Alumni Report</li>
                </ol>
            </section>

            <section class="content">
                <!-- Filters -->
                <div class="filter-section">
                    <h4><i class="fa fa-filter"></i> Filter Results</h4>
                    <form method="GET" class="form-inline">
                        <div class="form-group" style="margin-right: 15px;">
                            <label>Course:</label>
                            <select name="course" class="form-control" style="margin-left: 10px;">
                                <option value="">All Courses</option>
                                <?php 
                                foreach ($courseData as $courseId => $course) {
                                    $courseCode = isset($course['courCode']) ? $course['courCode'] : 'Unknown';
                                    $selected = $filterCourse === $courseId ? 'selected' : '';
                                    echo '<option value="' . htmlspecialchars($courseId) . '" ' . $selected . '>' . htmlspecialchars($courseCode) . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="form-group" style="margin-right: 15px;">
                            <label>Batch:</label>
                            <select name="batch" class="form-control" style="margin-left: 10px;">
                                <option value="">All Batches</option>
                                <?php 
                                foreach ($batchData as $batchId => $batch) {
                                    $batchYear = isset($batch['batch_yrs']) ? $batch['batch_yrs'] : 'Unknown';
                                    $selected = $filterBatch === $batchId ? 'selected' : '';
                                    echo '<option value="' . htmlspecialchars($batchId) . '" ' . $selected . '>Batch ' . htmlspecialchars($batchYear) . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="form-group" style="margin-right: 15px;">
                            <label>Status:</label>
                            <select name="status" class="form-control" style="margin-left: 10px;">
                                <option value="">All</option>
                                <option value="verified" <?php echo $filterStatus === 'verified' ? 'selected' : ''; ?>>Verified</option>
                                <option value="not_verified" <?php echo $filterStatus === 'not_verified' ? 'selected' : ''; ?>>Not Verified</option>
                            </select>
                        </div>
                        
                        <div class="form-group" style="margin-right: 15px;">
                            <label>Work Status:</label>
                            <select name="work_status" class="form-control" style="margin-left: 10px;">
                                <option value="">All</option>
                                <option value="Employed" <?php echo $filterWorkStatus === 'Employed' ? 'selected' : ''; ?>>Employed</option>
                                <option value="Unemployed" <?php echo $filterWorkStatus === 'Unemployed' ? 'selected' : ''; ?>>Unemployed</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary" style="margin-left: 10px;">
                            <i class="fa fa-search"></i> Apply Filters
                        </button>
                        <a href="alumni_report_enhanced.php" class="btn btn-default" style="margin-left: 5px;">
                            <i class="fa fa-redo"></i> Reset
                        </a>
                    </form>
                </div>

                <!-- Summary -->
                <div class="summary-card">
                    <h4>Report Summary</h4>
                    <div class="summary-stat">
                        <label>Total Records</label>
                        <div class="value"><?php echo $totalFiltered; ?></div>
                    </div>
                    <div class="summary-stat">
                        <label>Male</label>
                        <div class="value"><?php echo $maleCount; ?></div>
                    </div>
                    <div class="summary-stat">
                        <label>Female</label>
                        <div class="value"><?php echo $femaleCount; ?></div>
                    </div>
                    <div class="summary-stat">
                        <label>Unique Courses</label>
                        <div class="value"><?php echo count($courseStats); ?></div>
                    </div>
                    <div class="summary-stat">
                        <label>Unique Batches</label>
                        <div class="value"><?php echo count($batchStats); ?></div>
                    </div>
                    <br>
                    <button class="export-btn" onclick="window.print()">
                        <i class="fa fa-print"></i> Print Report
                    </button>
                </div>

                <!-- Data Table -->
                <div class="box">
                    <div class="box-header with-border" style="background: linear-gradient(to right, #667eea, #764ba2); color: white;">
                        <h3 class="box-title">Alumni Details</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="report-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Course</th>
                                    <th>Batch</th>
                                    <th>Status</th>
                                    <th>Work Status</th>
                                    <th>Contact</th>
                                    <th>Gender</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                if ($totalFiltered > 0) {
                                    foreach ($reportData as $row) {
                                        echo '<tr>';
                                        echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['email']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['course']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['batch']) . '</td>';
                                        echo '<td><span class="label label-' . ($row['status'] === 'verified' ? 'success' : 'danger') . '">' . htmlspecialchars($row['status']) . '</span></td>';
                                        echo '<td>' . htmlspecialchars($row['workStatus']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['contact']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['gender']) . '</td>';
                                        echo '</tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="8" class="text-center">No records found</td></tr>';
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>

        <?php include 'includes/footer.php'; ?>
    </div>

    <?php include 'includes/scripts.php'; ?>
</body>

</html>
