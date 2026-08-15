<?php include 'includes/session.php'; ?>
<?php
require_once 'includes/mysqlRDB.php';
require_once 'includes/config.php';

$firebase = new mysqlRDB();

function getFirebaseData($firebase, $path) {
    $data = $firebase->retrieve($path);
    return json_decode($data, true);
}

// Fetch all data
$alumniData = getFirebaseData($firebase, "alumni") ?: [];
$eventData = getFirebaseData($firebase, "event") ?: [];
$courseData = getFirebaseData($firebase, "course") ?: [];
$batchData = getFirebaseData($firebase, "batch_yr") ?: [];
$forumData = getFirebaseData($firebase, "forum") ?: [];
$newsData = getFirebaseData($firebase, "news") ?: [];

// Calculate Alumni Statistics
$totalAlumni = count($alumniData);
$verifiedAlumni = 0;
$employedAlumni = 0;
$unemployedAlumni = 0;
$courseStats = [];
$batchStats = [];

foreach ($alumniData as $alumni) {
    if (isset($alumni['status']) && $alumni['status'] === 'verified') {
        $verifiedAlumni++;
    }
    if (isset($alumni['work_status']) && $alumni['work_status'] === 'Employed') {
        $employedAlumni++;
    }
    if (isset($alumni['work_status']) && $alumni['work_status'] === 'Unemployed') {
        $unemployedAlumni++;
    }
    
    // Course statistics
    if (isset($alumni['course'])) {
        $courseCode = isset($courseData[$alumni['course']]['courCode']) ? $courseData[$alumni['course']]['courCode'] : 'Unknown';
        if (!isset($courseStats[$courseCode])) {
            $courseStats[$courseCode] = 0;
        }
        $courseStats[$courseCode]++;
    }
    
    // Batch statistics
    if (isset($alumni['batch'])) {
        $batchYear = $alumni['batch'];
        if (is_numeric($batchYear) && strlen($batchYear) === 4) {
            $batchName = $batchYear;
        } elseif (isset($batchData[$alumni['batch']]['batch_yrs'])) {
            $batchName = $batchData[$alumni['batch']]['batch_yrs'];
        } else {
            $batchName = 'Unknown';
        }
        
        if (!isset($batchStats[$batchName])) {
            $batchStats[$batchName] = 0;
        }
        $batchStats[$batchName]++;
    }
}

// Calculate Event Statistics
$totalEvents = count($eventData);
$upcomingEvents = 0;
$pastEvents = 0;
$totalEventAttendance = 0;

$today = new DateTime();
foreach ($eventData as $event) {
    if (isset($event['event_date'])) {
        try {
            $eventDate = new DateTime($event['event_date']);
            if ($eventDate >= $today) {
                $upcomingEvents++;
            } else {
                $pastEvents++;
            }
        } catch (Exception $e) {}
    }
    
    if (isset($event['rsvp_count'])) {
        $totalEventAttendance += intval($event['rsvp_count']);
    }
}

// Calculate Engagement Statistics
$forumTopics = count($forumData);
$newsArticles = count($newsData);
$avgEngagementScore = 0;

// Calculate engagement score based on activity
if ($totalAlumni > 0) {
    $engagementMetrics = ($forumTopics + $newsArticles) / $totalAlumni;
    $avgEngagementScore = round($engagementMetrics * 100, 2);
}

// Membership statistics
$activeMembers = $verifiedAlumni;
$inactiveMembers = $totalAlumni - $verifiedAlumni;
$membershipRate = $totalAlumni > 0 ? round(($activeMembers / $totalAlumni) * 100, 1) : 0;

// Employment statistics
$employmentRate = $totalAlumni > 0 ? round(($employedAlumni / $totalAlumni) * 100, 1) : 0;

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Reports Dashboard</title>
    <?php include 'includes/header.php'; ?>
    <style>
        .report-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-left: 4px solid #3c8dbc;
        }
        
        .report-card h4 {
            color: #333;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .report-stat {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .report-stat:last-child {
            border-bottom: 0;
        }
        
        .stat-label {
            color: #666;
            font-size: 13px;
        }
        
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #3c8dbc;
        }
        
        .stat-percentage {
            color: #27ae60;
            font-weight: 600;
        }
        
        .progress {
            margin: 10px 0;
        }
        
        .report-button {
            display: inline-block;
            padding: 10px 20px;
            margin: 5px;
            background: linear-gradient(to right, #667eea, #764ba2);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .report-button:hover {
            background: linear-gradient(to right, #764ba2, #667eea);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        
        .course-stat-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px;
            background: #f9f9f9;
            margin-bottom: 5px;
            border-radius: 4px;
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
                    <i class="fa fa-bar-chart"></i> Reports Dashboard
                </h1>
                <ol class="breadcrumb">
                    <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
                    <li class="active">Reports</li>
                </ol>
            </section>

            <section class="content">
                <!-- Report Selection -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="box" style="background: linear-gradient(to right, #667eea, #764ba2); color: white;">
                            <div class="box-header with-border">
                                <h3 class="box-title"><i class="fa fa-file-text"></i> Generate Reports</h3>
                            </div>
                            <div class="box-body">
                                <p>Select a report type to view detailed analytics and data summaries:</p>
                                <br>
                                <a href="alumni_report_enhanced.php" class="report-button">
                                    <i class="fa fa-graduation-cap"></i> Alumni Report
                                </a>
                                <a href="event_participation_report.php" class="report-button" style="background: linear-gradient(to right, #43e97b, #38f9d7);">
                                    <i class="fa fa-calendar"></i> Event Participation Report
                                </a>
                                <a href="analytics_report.php" class="report-button" style="background: linear-gradient(to right, #fa709a, #fee140);">
                                    <i class="fa fa-chart-line"></i> Analytics & Membership Report
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics Overview -->
                <div class="row">
                    <!-- Alumni Statistics -->
                    <div class="col-lg-4 col-md-6">
                        <div class="report-card">
                            <h4><i class="fa fa-graduation-cap"></i> Alumni Statistics</h4>
                            <div class="report-stat">
                                <span class="stat-label">Total Alumni</span>
                                <span class="stat-value"><?php echo $totalAlumni; ?></span>
                            </div>
                            <div class="report-stat">
                                <span class="stat-label">Verified Alumni</span>
                                <span class="stat-value"><?php echo $verifiedAlumni; ?></span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: <?php echo $membershipRate; ?>%; background: #3c8dbc;">
                                    <span><?php echo $membershipRate; ?>%</span>
                                </div>
                            </div>
                            <div class="report-stat">
                                <span class="stat-label">Employed</span>
                                <span class="stat-percentage"><?php echo $employmentRate; ?>%</span>
                            </div>
                            <div class="report-stat">
                                <span class="stat-label">Employed Count</span>
                                <span class="stat-value"><?php echo $employedAlumni; ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Event Statistics -->
                    <div class="col-lg-4 col-md-6">
                        <div class="report-card" style="border-left-color: #27ae60;">
                            <h4><i class="fa fa-calendar"></i> Event Statistics</h4>
                            <div class="report-stat">
                                <span class="stat-label">Total Events</span>
                                <span class="stat-value"><?php echo $totalEvents; ?></span>
                            </div>
                            <div class="report-stat">
                                <span class="stat-label">Upcoming Events</span>
                                <span class="stat-value"><?php echo $upcomingEvents; ?></span>
                            </div>
                            <div class="report-stat">
                                <span class="stat-label">Past Events</span>
                                <span class="stat-value"><?php echo $pastEvents; ?></span>
                            </div>
                            <div class="report-stat">
                                <span class="stat-label">Total Attendees</span>
                                <span class="stat-value"><?php echo $totalEventAttendance; ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Engagement Statistics -->
                    <div class="col-lg-4 col-md-6">
                        <div class="report-card" style="border-left-color: #e74c3c;">
                            <h4><i class="fa fa-chart-bar"></i> Engagement Metrics</h4>
                            <div class="report-stat">
                                <span class="stat-label">Forum Topics</span>
                                <span class="stat-value"><?php echo $forumTopics; ?></span>
                            </div>
                            <div class="report-stat">
                                <span class="stat-label">News Articles</span>
                                <span class="stat-value"><?php echo $newsArticles; ?></span>
                            </div>
                            <div class="report-stat">
                                <span class="stat-label">Active Members</span>
                                <span class="stat-value"><?php echo $activeMembers; ?></span>
                            </div>
                            <div class="report-stat">
                                <span class="stat-label">Engagement Score</span>
                                <span class="stat-value"><?php echo $avgEngagementScore; ?>%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detailed Statistics -->
                <div class="row">
                    <!-- Alumni by Course -->
                    <div class="col-lg-6">
                        <div class="report-card">
                            <h4><i class="fa fa-book"></i> Alumni by Course</h4>
                            <?php 
                            if (!empty($courseStats)) {
                                arsort($courseStats);
                                foreach (array_slice($courseStats, 0, 8) as $course => $count) {
                                    $percentage = $totalAlumni > 0 ? round(($count / $totalAlumni) * 100, 1) : 0;
                                    echo '<div class="course-stat-item">';
                                    echo '<span>' . htmlspecialchars($course) . '</span>';
                                    echo '<span><strong>' . $count . '</strong> (' . $percentage . '%)</span>';
                                    echo '</div>';
                                }
                            } else {
                                echo '<p class="text-muted">No course data available</p>';
                            }
                            ?>
                        </div>
                    </div>

                    <!-- Alumni by Batch -->
                    <div class="col-lg-6">
                        <div class="report-card">
                            <h4><i class="fa fa-calendar-o"></i> Alumni by Batch Year</h4>
                            <?php 
                            if (!empty($batchStats)) {
                                krsort($batchStats);
                                foreach (array_slice($batchStats, 0, 8) as $batch => $count) {
                                    $percentage = $totalAlumni > 0 ? round(($count / $totalAlumni) * 100, 1) : 0;
                                    echo '<div class="course-stat-item">';
                                    echo '<span>Batch ' . htmlspecialchars($batch) . '</span>';
                                    echo '<span><strong>' . $count . '</strong> (' . $percentage . '%)</span>';
                                    echo '</div>';
                                }
                            } else {
                                echo '<p class="text-muted">No batch data available</p>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <?php include 'includes/footer.php'; ?>
    </div>

    <?php include 'includes/scripts.php'; ?>
</body>

</html>
