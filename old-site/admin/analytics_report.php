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
$eventData = getFirebaseData($firebase, "event") ?: [];
$forumData = getFirebaseData($firebase, "forum") ?: [];
$newsData = getFirebaseData($firebase, "news") ?: [];
$courseData = getFirebaseData($firebase, "course") ?: [];

// Calculate membership analytics
$totalAlumni = count($alumniData);
$verifiedAlumni = 0;
$unverifiedAlumni = 0;
$activeMembers = 0;
$employedAlumni = 0;
$unemployedAlumni = 0;
$unknownStatus = 0;

$genderStats = ['Male' => 0, 'Female' => 0, 'Other' => 0];
$workFieldStats = [];

foreach ($alumniData as $alumni) {
    // Verification status
    if (isset($alumni['status']) && $alumni['status'] === 'verified') {
        $verifiedAlumni++;
        $activeMembers++;
    } else {
        $unverifiedAlumni++;
    }
    
    // Employment status
    if (isset($alumni['work_status'])) {
        if ($alumni['work_status'] === 'Employed') {
            $employedAlumni++;
        } elseif ($alumni['work_status'] === 'Unemployed') {
            $unemployedAlumni++;
        } else {
            $unknownStatus++;
        }
    }
    
    // Gender
    if (isset($alumni['gender'])) {
        if ($alumni['gender'] === 'Male') {
            $genderStats['Male']++;
        } elseif ($alumni['gender'] === 'Female') {
            $genderStats['Female']++;
        } else {
            $genderStats['Other']++;
        }
    }
    
    // Work field
    if (isset($alumni['field_of_work']) && !empty($alumni['field_of_work'])) {
        $field = $alumni['field_of_work'];
        if (!isset($workFieldStats[$field])) {
            $workFieldStats[$field] = 0;
        }
        $workFieldStats[$field]++;
    }
}

// Calculate engagement metrics
$totalEvents = count($eventData);
$totalForumTopics = count($forumData);
$totalNewsArticles = count($newsData);

$totalEngagement = $totalForumTopics + $totalNewsArticles;
$engagementPerAlumni = $totalAlumni > 0 ? round($totalEngagement / $totalAlumni, 2) : 0;

// Membership rates
$membershipRate = $totalAlumni > 0 ? round(($verifiedAlumni / $totalAlumni) * 100, 1) : 0;
$employmentRate = ($verifiedAlumni + $employedAlumni) > 0 ? round(($employedAlumni / ($verifiedAlumni + $employedAlumni)) * 100, 1) : 0;

// Top fields of work
arsort($workFieldStats);
$topFields = array_slice($workFieldStats, 0, 10);

// Calculate growth indicators
$activePercentage = $totalAlumni > 0 ? round(($activeMembers / $totalAlumni) * 100, 1) : 0;
$malePercentage = $totalAlumni > 0 ? round(($genderStats['Male'] / $totalAlumni) * 100, 1) : 0;
$femalePercentage = $totalAlumni > 0 ? round(($genderStats['Female'] / $totalAlumni) * 100, 1) : 0;

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Analytics & Membership Report</title>
    <?php include 'includes/header.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .analytics-card {
            background: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #fa709a;
        }
        
        .card-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            font-size: 14px;
            text-transform: uppercase;
        }
        
        .stat-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .stat-row:last-child {
            border-bottom: 0;
        }
        
        .stat-label {
            color: #666;
            font-size: 13px;
        }
        
        .stat-value {
            font-size: 18px;
            font-weight: bold;
            color: #fa709a;
        }
        
        .stat-percentage {
            color: #27ae60;
            font-weight: 600;
        }
        
        .progress {
            height: 8px;
            background: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 10px;
        }
        
        .progress-bar {
            height: 100%;
            background: linear-gradient(to right, #43e97b, #38f9d7);
        }
        
        .chart-container {
            position: relative;
            height: 400px;
            margin-bottom: 30px;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .field-item {
            background: #f9f9f9;
            padding: 10px;
            margin-bottom: 8px;
            border-radius: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .field-name {
            flex: 1;
            color: #333;
            font-size: 13px;
        }
        
        .field-count {
            background: #fa709a;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 12px;
        }
        
        .engagement-metric {
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 15px;
        }
        
        .engagement-metric .label {
            font-size: 12px;
            color: #999;
            margin-bottom: 10px;
        }
        
        .engagement-metric .value {
            font-size: 32px;
            font-weight: bold;
            color: #fa709a;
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
                    <i class="fa fa-bar-chart"></i> Analytics & Membership Report
                </h1>
                <ol class="breadcrumb">
                    <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
                    <li><a href="reports_dashboard.php">Reports</a></li>
                    <li class="active">Analytics & Membership</li>
                </ol>
            </section>

            <section class="content">
                <!-- Key Metrics Row -->
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="engagement-metric">
                            <div class="label">Total Alumni</div>
                            <div class="value"><?php echo $totalAlumni; ?></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="engagement-metric">
                            <div class="label">Active Members</div>
                            <div class="value"><?php echo $activeMembers; ?></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="engagement-metric">
                            <div class="label">Engagement Score</div>
                            <div class="value"><?php echo $engagementPerAlumni; ?></div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="engagement-metric">
                            <div class="label">Employment Rate</div>
                            <div class="value"><?php echo $employmentRate; ?>%</div>
                        </div>
                    </div>
                </div>

                <!-- Main Analytics Cards -->
                <div class="metrics-grid">
                    <!-- Membership Status -->
                    <div class="analytics-card">
                        <div class="card-title">Membership Status</div>
                        <div class="stat-row">
                            <span class="stat-label">Verified Members</span>
                            <span class="stat-value"><?php echo $verifiedAlumni; ?></span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">Unverified Members</span>
                            <span class="stat-value"><?php echo $unverifiedAlumni; ?></span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">Membership Rate</span>
                            <span class="stat-percentage"><?php echo $membershipRate; ?>%</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar" style="width: <?php echo $membershipRate; ?>%;"></div>
                        </div>
                    </div>

                    <!-- Employment Statistics -->
                    <div class="analytics-card" style="border-left-color: #27ae60;">
                        <div class="card-title">Employment Status</div>
                        <div class="stat-row">
                            <span class="stat-label">Employed</span>
                            <span class="stat-value"><?php echo $employedAlumni; ?></span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">Unemployed</span>
                            <span class="stat-value"><?php echo $unemployedAlumni; ?></span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">Unknown Status</span>
                            <span class="stat-value"><?php echo $unknownStatus; ?></span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">Employment Rate</span>
                            <span class="stat-percentage"><?php echo $employmentRate; ?>%</span>
                        </div>
                    </div>

                    <!-- Engagement Activity -->
                    <div class="analytics-card" style="border-left-color: #3498db;">
                        <div class="card-title">Engagement Activity</div>
                        <div class="stat-row">
                            <span class="stat-label">Forum Topics</span>
                            <span class="stat-value"><?php echo $totalForumTopics; ?></span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">News Articles</span>
                            <span class="stat-value"><?php echo $totalNewsArticles; ?></span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">Total Events</span>
                            <span class="stat-value"><?php echo $totalEvents; ?></span>
                        </div>
                        <div class="stat-row">
                            <span class="stat-label">Avg Engagement</span>
                            <span class="stat-value"><?php echo $engagementPerAlumni; ?></span>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="chart-container">
                            <canvas id="membershipChart"></canvas>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="chart-container">
                            <canvas id="employmentChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-6">
                        <div class="chart-container">
                            <canvas id="genderChart"></canvas>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="chart-container">
                            <canvas id="engagementChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Top Fields of Work -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="analytics-card">
                            <div class="card-title">Top Fields of Work</div>
                            <?php 
                            if (!empty($topFields)) {
                                foreach ($topFields as $field => $count) {
                                    $percentage = $totalAlumni > 0 ? round(($count / $totalAlumni) * 100, 1) : 0;
                                    echo '<div class="field-item">';
                                    echo '<div class="field-name">' . htmlspecialchars($field) . '</div>';
                                    echo '<div class="field-count">' . $count . ' (' . $percentage . '%)</div>';
                                    echo '</div>';
                                }
                            } else {
                                echo '<p class="text-muted">No field of work data available</p>';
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
    
    <script>
        // Membership Status Chart
        const membershipCtx = document.getElementById('membershipChart').getContext('2d');
        const membershipChart = new Chart(membershipCtx, {
            type: 'doughnut',
            data: {
                labels: ['Verified', 'Unverified'],
                datasets: [{
                    data: [<?php echo $verifiedAlumni; ?>, <?php echo $unverifiedAlumni; ?>],
                    backgroundColor: ['#43e97b', '#e0e0e0']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        // Employment Status Chart
        const employmentCtx = document.getElementById('employmentChart').getContext('2d');
        const employmentChart = new Chart(employmentCtx, {
            type: 'pie',
            data: {
                labels: ['Employed', 'Unemployed', 'Unknown'],
                datasets: [{
                    data: [<?php echo $employedAlumni; ?>, <?php echo $unemployedAlumni; ?>, <?php echo $unknownStatus; ?>],
                    backgroundColor: ['#27ae60', '#e74c3c', '#95a5a6']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });

        // Gender Distribution Chart
        const genderCtx = document.getElementById('genderChart').getContext('2d');
        const genderChart = new Chart(genderCtx, {
            type: 'bar',
            data: {
                labels: ['Male', 'Female', 'Other'],
                datasets: [{
                    label: 'Count',
                    data: [<?php echo $genderStats['Male']; ?>, <?php echo $genderStats['Female']; ?>, <?php echo $genderStats['Other']; ?>],
                    backgroundColor: ['#3498db', '#fa709a', '#f39c12']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // Engagement Activity Chart
        const engagementCtx = document.getElementById('engagementChart').getContext('2d');
        const engagementChart = new Chart(engagementCtx, {
            type: 'radar',
            data: {
                labels: ['Forum', 'News', 'Events'],
                datasets: [{
                    label: 'Activity Count',
                    data: [<?php echo $totalForumTopics; ?>, <?php echo $totalNewsArticles; ?>, <?php echo $totalEvents; ?>],
                    borderColor: '#fa709a',
                    backgroundColor: 'rgba(250, 112, 154, 0.1)',
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true }
                }
            }
        });
    </script>
</body>

</html>
