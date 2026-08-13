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
$eventData = getFirebaseData($firebase, "event") ?: [];
$alumniData = getFirebaseData($firebase, "alumni") ?: [];

// Calculate event statistics
$totalEvents = count($eventData);
$eventStats = [];
$upcomingEvents = [];
$pastEvents = [];
$totalAttendees = 0;

$today = new DateTime();

foreach ($eventData as $eventId => $event) {
    $eventTitle = isset($event['event_title']) ? $event['event_title'] : 'Untitled Event';
    $eventDate = isset($event['event_date']) ? $event['event_date'] : 'N/A';
    $eventLocation = isset($event['event_location']) ? $event['event_location'] : 'TBA';
    $rsvpCount = isset($event['rsvp_count']) ? intval($event['rsvp_count']) : 0;
    
    $totalAttendees += $rsvpCount;
    
    $eventStats[] = [
        'id' => $eventId,
        'title' => $eventTitle,
        'date' => $eventDate,
        'location' => $eventLocation,
        'rsvp' => $rsvpCount,
        'description' => isset($event['event_description']) ? substr($event['event_description'], 0, 100) : 'N/A'
    ];
    
    // Separate upcoming and past events
    try {
        $eventDateTime = new DateTime($eventDate);
        if ($eventDateTime >= $today) {
            $upcomingEvents[] = [
                'title' => $eventTitle,
                'date' => $eventDate,
                'rsvp' => $rsvpCount
            ];
        } else {
            $pastEvents[] = [
                'title' => $eventTitle,
                'date' => $eventDate,
                'rsvp' => $rsvpCount
            ];
        }
    } catch (Exception $e) {}
}

// Sort events by RSVP count
usort($eventStats, function($a, $b) {
    return $b['rsvp'] - $a['rsvp'];
});

// Calculate participation rate
$avgParticipation = $totalEvents > 0 ? round($totalAttendees / $totalEvents, 1) : 0;
$totalAlumni = count($alumniData);
$participationPercentage = $totalAlumni > 0 ? round(($totalAttendees / ($totalAlumni * $totalEvents)) * 100, 1) : 0;

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Event Participation Report</title>
    <?php include 'includes/header.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .event-stat-card {
            background: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border-left: 4px solid #3498db;
        }
        
        .event-stat {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        
        .event-stat:last-child {
            border-bottom: 0;
        }
        
        .event-item {
            background: white;
            padding: 15px;
            margin-bottom: 10px;
            border-left: 4px solid #3498db;
            border-radius: 3px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .event-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        
        .event-details {
            font-size: 13px;
            color: #666;
            margin: 5px 0;
        }
        
        .rsvp-badge {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
        }
        
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .summary-item {
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .summary-item h3 {
            margin: 0;
            font-size: 14px;
            color: #999;
        }
        
        .summary-item .value {
            font-size: 32px;
            font-weight: bold;
            color: #3498db;
            margin: 10px 0 0 0;
        }
        
        .table-responsive {
            background: white;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .event-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .event-table th {
            background: linear-gradient(to right, #43e97b, #38f9d7);
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: 600;
        }
        
        .event-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
        }
        
        .event-table tr:hover {
            background: #f5f5f5;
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
    </style>
</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/navbar.php'; ?>
        <?php include 'includes/menubar.php'; ?>

        <div class="content-wrapper">
            <section class="content-header box-header-background box-padding">
                <h1>
                    <i class="fa fa-calendar"></i> Event Participation Report
                </h1>
                <ol class="breadcrumb">
                    <li><a href="home.php"><i class="fa fa-home"></i> Home</a></li>
                    <li><a href="reports_dashboard.php">Reports</a></li>
                    <li class="active">Event Participation</li>
                </ol>
            </section>

            <section class="content">
                <!-- Summary Cards -->
                <div class="summary-grid">
                    <div class="summary-item">
                        <h3>Total Events</h3>
                        <div class="value"><?php echo $totalEvents; ?></div>
                    </div>
                    <div class="summary-item">
                        <h3>Total Attendees</h3>
                        <div class="value"><?php echo $totalAttendees; ?></div>
                    </div>
                    <div class="summary-item">
                        <h3>Avg Participation</h3>
                        <div class="value"><?php echo $avgParticipation; ?></div>
                    </div>
                    <div class="summary-item">
                        <h3>Upcoming Events</h3>
                        <div class="value"><?php echo count($upcomingEvents); ?></div>
                    </div>
                </div>

                <!-- Charts -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="chart-container">
                            <canvas id="participationChart"></canvas>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="chart-container">
                            <canvas id="attendanceChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Events -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="box">
                            <div class="box-header with-border" style="background: linear-gradient(to right, #43e97b, #38f9d7); color: white;">
                                <h3 class="box-title"><i class="fa fa-calendar-plus-o"></i> Upcoming Events</h3>
                            </div>
                            <div class="box-body">
                                <?php 
                                if (!empty($upcomingEvents)) {
                                    foreach (array_slice($upcomingEvents, 0, 10) as $event) {
                                        echo '<div class="event-item">';
                                        echo '<div class="event-title">' . htmlspecialchars($event['title']) . '</div>';
                                        echo '<div class="event-details"><i class="fa fa-calendar"></i> ' . date('M d, Y', strtotime($event['date'])) . '</div>';
                                        echo '<span class="rsvp-badge"><i class="fa fa-users"></i> ' . $event['rsvp'] . ' Attendees</span>';
                                        echo '</div>';
                                    }
                                } else {
                                    echo '<p class="text-muted">No upcoming events</p>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>

                    <!-- Past Events -->
                    <div class="col-lg-6">
                        <div class="box">
                            <div class="box-header with-border" style="background: linear-gradient(to right, #667eea, #764ba2); color: white;">
                                <h3 class="box-title"><i class="fa fa-history"></i> Past Events</h3>
                            </div>
                            <div class="box-body">
                                <?php 
                                if (!empty($pastEvents)) {
                                    foreach (array_slice($pastEvents, 0, 10) as $event) {
                                        echo '<div class="event-item" style="border-left-color: #667eea;">';
                                        echo '<div class="event-title">' . htmlspecialchars($event['title']) . '</div>';
                                        echo '<div class="event-details"><i class="fa fa-calendar"></i> ' . date('M d, Y', strtotime($event['date'])) . '</div>';
                                        echo '<span class="rsvp-badge" style="background: #667eea;"><i class="fa fa-users"></i> ' . $event['rsvp'] . ' Attended</span>';
                                        echo '</div>';
                                    }
                                } else {
                                    echo '<p class="text-muted">No past events</p>';
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- All Events Table -->
                <div class="box">
                    <div class="box-header with-border" style="background: linear-gradient(to right, #fa709a, #fee140); color: white;">
                        <h3 class="box-title">All Events - Participation Summary</h3>
                    </div>
                    <div class="box-body table-responsive">
                        <table class="event-table">
                            <thead>
                                <tr>
                                    <th>Event Title</th>
                                    <th>Date</th>
                                    <th>Location</th>
                                    <th>RSVP Count</th>
                                    <th>Participation Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                if (!empty($eventStats)) {
                                    foreach ($eventStats as $event) {
                                        $rate = $totalAlumni > 0 ? round(($event['rsvp'] / $totalAlumni) * 100, 1) : 0;
                                        echo '<tr>';
                                        echo '<td>' . htmlspecialchars($event['title']) . '</td>';
                                        echo '<td>' . date('M d, Y', strtotime($event['date'])) . '</td>';
                                        echo '<td>' . htmlspecialchars($event['location']) . '</td>';
                                        echo '<td><span class="badge" style="background: #3498db;">' . $event['rsvp'] . '</span></td>';
                                        echo '<td>' . $rate . '%</td>';
                                        echo '</tr>';
                                    }
                                } else {
                                    echo '<tr><td colspan="5" class="text-center">No events found</td></tr>';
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
    
    <script>
        // Participation Chart
        const participationCtx = document.getElementById('participationChart').getContext('2d');
        const participationChart = new Chart(participationCtx, {
            type: 'doughnut',
            data: {
                labels: ['Attended', 'Not Attended'],
                datasets: [{
                    data: [<?php echo $totalAttendees; ?>, Math.max(0, <?php echo $totalAlumni * $totalEvents; ?> - <?php echo $totalAttendees; ?>)],
                    backgroundColor: ['#43e97b', '#e0e0e0']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Attendance Chart (Top Events)
        const topEvents = <?php echo json_encode(array_slice($eventStats, 0, 5)); ?>;
        const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
        const attendanceChart = new Chart(attendanceCtx, {
            type: 'bar',
            data: {
                labels: topEvents.map(e => e.title.substring(0, 20)),
                datasets: [{
                    label: 'Attendees',
                    data: topEvents.map(e => e.rsvp),
                    backgroundColor: '#43e97b'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</body>

</html>
